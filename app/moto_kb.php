<?php
// Scooter, moped and small-motorcycle knowledge base (Chinese-built machines sold in the US and Latin America).
// Reference data lives in app/kb/*.php as plain PHP arrays, like the OBD library, so it ships with the code and
// needs no database. Every record carries where it came from ('src') and how sure it is ('status'):
//   confirmed  = a primary source (maker, importer, regulator, parts catalogue), or two independent reputable ones
//   reported   = owners, mechanics or forum users report it; not confirmed by a primary source
//   unverified = we could not check it; shown so nobody mistakes it for fact
//   trade      = the experience of people who repair these machines for a living; an opinion, not a proven fact
//   field      = what we saw ourselves on a machine on our own bench, with photos (src may point at assets/kb/bench/)
if (!defined('APP_ROOT')) { http_response_code(403); exit('Forbidden'); }

const MOTO_STATUS = [
    'confirmed' => ['Confirmed', 'From the maker, importer, a regulator or a parts catalogue, or two independent reputable sources.'],
    'reported' => ['Reported by users', 'Owners or mechanics report it. Not confirmed by a primary source: check before you spend money.'],
    'unverified' => ['Unverified', 'We could not check this. Treat it as a lead, not a fact.'],
    'trade' => ['Trade experience', 'What people who repair these machines for a living say. An opinion from the trade, not a proven fact.'],
    'field' => ['Seen on our bench', 'What we saw ourselves on a scooter we worked on, with photos. One machine is one data point: a lead, not a rule.'],
];
/** Our own bench photos can be cited as a source. Only this folder and this file pattern count. */
function moto_bench_photo(string $u): bool { return (bool)preg_match('#^assets/kb/bench/[a-z0-9-]+\.jpg$#', $u); }
const MOTO_SECTIONS = [
    'home' => 'Start here', 'brands' => 'Brands & models', 'platforms' => 'Engines & platforms', 'parts' => 'Parts that interchange',
    'panels' => 'Body panels', 'guides' => 'Guides & upgrades', 'vin' => 'VIN decoding', 'sources' => 'Sources',
];

function moto_data(string $file): array {
    static $cache = [];
    if (!isset($cache[$file])) {
        $f = APP_ROOT . '/app/kb/' . $file . '.php';
        $cache[$file] = is_file($f) ? (array)(require $f) : [];
    }
    return $cache[$file];
}
function moto_brands(): array { return moto_data('brands'); }
function moto_platforms(): array { return moto_data('platforms'); }
function moto_parts(): array { return moto_data('parts'); }
function moto_guides(): array { return moto_data('guides'); }
function moto_wmis(): array { return moto_data('wmi'); }
function moto_panels(): array { return moto_data('panels'); }

function moto_norm(string $s): string { return preg_replace('/[^a-z0-9]/', '', strtolower($s)); }

/** A brand's name as it goes in the make list: no region tag ("Lifan (US)" -> "Lifan") and no second name ("Jonway / Jmstar"). */
function moto_pick_name(array $b): string {
    $p = (string)($b['pick'] ?? $b['name']);
    $p = preg_replace('~\s*\((US|Mexico|Argentina|Ecuador)\)\s*$~i', '', $p);
    return trim(explode(' / ', $p)[0]);
}
/** Every brand record a typed make could mean. Some names are two records: Lifan, Loncin, Keeway and Benelli sell different ranges in the US and Latin America. */
function moto_brands_for(string $make): array {
    $n = moto_norm($make); $out = [];
    if ($n === '') return $out;
    foreach (moto_brands() as $id => $b) {
        foreach (array_merge([$b['name'], $id, moto_pick_name($b), (string)($b['pick'] ?? '')], $b['aliases'] ?? []) as $a) if (moto_norm((string)$a) === $n) { $out[] = $b + ['id' => $id]; break; }
    }
    return $out;
}
/** The brand record for a make as a user would type it ("Tao Tao", "TAOTAO", "Italica"...), or null. With a model, the record that holds that model wins. */
function moto_brand_for(string $make, string $model = ''): ?array {
    $all = moto_brands_for($make);
    if ($model !== '') foreach ($all as $b) if (moto_model_for($b, $model)) return $b;
    return $all[0] ?? null;
}
/** The model record of a brand that best matches what the user typed, or null. Exact match first, then a contained name. */
function moto_model_for(array $brand, string $model): ?array {
    $n = moto_norm($model);
    if ($n === '') return null;
    // "Clash 200i", "Clash 200 EFI" and "Clash 200cc" are the same name written three ways.
    $loose = fn(string $x) => moto_norm(preg_replace('/(\d)\s*(efi|fi|i|cc)\b/i', '$1', $x));
    $nl = $loose($model);
    foreach ($brand['models'] ?? [] as $m) foreach (array_merge([$m['name']], $m['aliases'] ?? []) as $a) if (moto_norm((string)$a) === $n) return $m;
    foreach ($brand['models'] ?? [] as $m) foreach (array_merge([$m['name']], $m['aliases'] ?? []) as $a) if ($nl !== '' && $loose((string)$a) === $nl) return $m;
    // Last resort: one name contains the other ("Clash" for "Clash 200 EFI"). Never from a bare number or a very short
    // name, and never when two different models fit equally well: a wrong match would state the wrong engine.
    if (strlen($n) < 4 || ctype_digit($n)) return null;
    $inKey = []; $best = null; $bestLen = 0; $tie = false;
    foreach ($brand['models'] ?? [] as $i => $m) {
        foreach (array_merge([$m['name']], $m['aliases'] ?? []) as $a) {
            $k = moto_norm((string)$a);
            if (strlen($k) < 4 || ctype_digit($k)) continue;
            if (str_contains($k, $n)) $inKey[$i] = $m;
            if (str_contains($n, $k)) {
                if (strlen($k) > $bestLen) { $best = $i; $bestLen = strlen($k); $tie = false; }
                elseif (strlen($k) === $bestLen && $best !== $i) $tie = true;
            }
        }
    }
    if ($best !== null) return $tie ? null : $brand['models'][$best];
    return count($inKey) === 1 ? reset($inKey) : null;
}
/**
 * What the knowledge base knows about one vehicle: its brand, model and engine platform. The platform comes from the
 * model record when we have one; otherwise it is left empty instead of guessed from the engine size.
 */
function moto_for_vehicle(array $v): array {
    $out = ['brand' => null, 'model' => null, 'platform' => null];
    if (!in_array($v['kind'] ?? '', ['scooter', 'motorcycle'], true)) return $out;
    $out['brand'] = moto_brand_for((string)($v['make'] ?? ''), (string)($v['model'] ?? ''));
    if ($out['brand']) $out['model'] = moto_model_for($out['brand'], (string)($v['model'] ?? ''));
    $pid = $out['model']['platform'] ?? '';
    if ($pid !== '' && isset(moto_platforms()[$pid])) $out['platform'] = moto_platforms()[$pid] + ['id' => $pid];
    return $out;
}
/** Parts (grouped by family) recorded as fitting a platform. */
function moto_parts_for(string $platformId): array {
    $out = [];
    foreach (moto_parts() as $fid => $fam) {
        $items = array_values(array_filter($fam['items'] ?? [], fn($i) => in_array($platformId, $i['fits'] ?? [], true)));
        if ($items) $out[$fid] = ['title' => $fam['title'], 'items' => $items];
    }
    return $out;
}
/** Makes for the Add-vehicle list: the knowledge-base brands, lesser-supported makes first, the big brands stay where they are. */
function moto_make_names(): array {
    $out = [];
    foreach (moto_brands() as $b) if (empty($b['hide_in_picker'])) $out[strtolower(moto_pick_name($b))] = moto_pick_name($b);
    return array_values($out);
}
/** Model names we hold for a make (for the wizard, where NHTSA's list is usually empty for importer brands). */
function moto_model_names(string $make): array {
    $out = [];
    foreach (moto_brands_for($make) as $b) foreach ($b['models'] ?? [] as $m) $out[] = (string)$m['name'];
    return array_values(array_unique($out));
}

/**
 * Who built a vehicle, from the first three VIN characters, for the Chinese (and a few Latin American) scooter and
 * motorcycle factories. A WMI names the FACTORY, not the brand on the bodywork: one factory sells under many importer
 * names, so this returns the factory and the brands known to come from it, never a model.
 */
function moto_wmi(string $vin): ?array {
    $vin = strtoupper($vin);
    $w = moto_wmis();
    $k = substr($vin, 0, 3);
    return isset($w[$k]) ? $w[$k] + ['wmi' => $k] : null;
}
/** One sentence for the VIN result box. */
function moto_wmi_sentence(array $w): string {
    $s = 'Built by ' . $w['maker'] . (!empty($w['city']) ? ' (' . $w['city'] . ')' : '') . '.';
    if (!empty($w['brands'])) $s .= ' Sold under names such as ' . implode(', ', $w['brands']) . '.';
    $s .= ' The VIN names the factory, not the importer brand or the model: read those off the bodywork and the frame label.';
    if (($w['status'] ?? '') !== 'confirmed') $s .= ' (This factory code is not confirmed by a registry.)';
    return $s;
}

/** Search across brands, models, platforms, parts and guides. Returns [['type','title','sub','url'], ...]. */
function moto_search(string $q, int $limit = 40): array {
    $n = moto_norm($q); $out = [];
    if (strlen($n) < 2) return $out;
    $hit = fn(string ...$hay) => (bool)array_filter($hay, fn($x) => str_contains(moto_norm($x), $n));
    foreach (moto_brands() as $id => $b) {
        if ($hit($b['name'], implode(' ', $b['aliases'] ?? []), (string)($b['factory'] ?? ''), (string)($b['importer'] ?? ''))) $out[] = ['Brand', $b['name'], (string)($b['factory'] ?? ''), url('kb', ['s' => 'brand', 'id' => $id])];
        foreach ($b['models'] ?? [] as $m) if ($hit($m['name'], implode(' ', $m['aliases'] ?? []), (string)($m['engine'] ?? ''), (string)($m['code'] ?? ''))) $out[] = ['Model', $b['name'] . ' ' . $m['name'], trim(($m['cc'] ?? '') . ' cc ' . ($m['engine'] ?? '')), url('kb', ['s' => 'brand', 'id' => $id]) . '#models'];
    }
    foreach (moto_platforms() as $id => $p) if ($hit($p['name'], implode(' ', $p['codes'] ?? []), (string)($p['derived'] ?? ''))) $out[] = ['Engine', $p['name'], implode(', ', $p['codes'] ?? []), url('kb', ['s' => 'platform', 'id' => $id])];
    foreach (moto_parts() as $fid => $fam) foreach ($fam['items'] ?? [] as $i) if ($hit($i['part'], (string)($i['size'] ?? ''), $fam['title'])) $out[] = ['Part', $i['part'], (string)($i['size'] ?? ''), url('kb', ['s' => 'parts']) . '#' . $fid];
    foreach (moto_guides() as $id => $g) if ($hit($g['title'], (string)($g['summary'] ?? ''))) $out[] = ['Guide', $g['title'], (string)($g['summary'] ?? ''), url('kb', ['s' => 'guide', 'id' => $id])];
    foreach (moto_wmis() as $k => $w) if ($n === strtolower($k) || $hit($w['maker'])) $out[] = ['VIN code', $k . ' = ' . $w['maker'], implode(', ', $w['brands'] ?? []), url('kb', ['s' => 'vin']) . '#wmi'];
    return array_slice($out, 0, $limit);
}

/* ---------- rendering helpers ---------- */

/** Escaped text with **bold**, `code` and line breaks. Nothing else is interpreted. */
function moto_txt(string $s): string {
    $s = h($s);
    $s = preg_replace('/\*\*(.+?)\*\*/', '<b>$1</b>', $s);
    $s = preg_replace('/`(.+?)`/', '<span class="code">$1</span>', $s);
    return nl2br($s);
}
function moto_badge(string $status): string {
    $st = MOTO_STATUS[$status] ?? MOTO_STATUS['unverified'];
    return '<span class="mk-st mk-st-' . h(isset(MOTO_STATUS[$status]) ? $status : 'unverified') . '" title="' . h($st[1]) . '">' . h($st[0]) . '</span>';
}
/** Source links: [['Label', 'https://...'], ...] or plain URL strings. Only http(s) links are rendered. */
function moto_src(array $src): string {
    $a = [];
    foreach ($src as $s) {
        [$label, $u] = is_array($s) ? [$s[0], $s[1] ?? ''] : [parse_url((string)$s, PHP_URL_HOST) ?: 'source', (string)$s];
        if (moto_bench_photo((string)$u)) { $a[] = '<a href="' . h($u) . '" target="_blank">' . h((string)$label) . '</a>'; continue; }
        if (!preg_match('#^https?://#i', (string)$u)) { if ($label !== '') $a[] = h((string)$label); continue; }
        $a[] = '<a href="' . h($u) . '" target="_blank" rel="noopener nofollow">' . h((string)$label) . '</a>';
    }
    return $a ? '<span class="mk-src">Source: ' . implode(' · ', $a) . '</span>' : '<span class="mk-src">No source recorded</span>';
}
/** Every distinct source link used anywhere in the knowledge base, for the Sources page and the tests. */
function moto_all_sources(): array {
    $out = [];
    $walk = function ($node) use (&$walk, &$out) {
        if (!is_array($node)) return;
        foreach ($node as $k => $v) {
            if ($k === 'src' && is_array($v)) { foreach ($v as $s) { $u = is_array($s) ? ($s[1] ?? '') : $s; $l = is_array($s) ? $s[0] : (parse_url((string)$s, PHP_URL_HOST) ?: ''); if ($u && preg_match('#^https?://#i', (string)$u)) $out[(string)$u] = (string)$l; } }
            elseif (is_array($v)) $walk($v);
        }
    };
    foreach (['brands', 'platforms', 'parts', 'guides', 'wmi', 'panels'] as $f) $walk(moto_data($f));
    ksort($out);
    return $out;
}
