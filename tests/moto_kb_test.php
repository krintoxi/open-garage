<?php
// Smoke test for the scooter & moto guide data. Run: php tests/moto_kb_test.php   (exit code 0 = pass)
// Checks the shape of every record in app/kb/, that every fact carries a status and (unless it is trade experience)
// a source, that cross-references resolve, and that the lookups used by the wizard and the VIN decoder behave.
define('APP_ROOT', dirname(__DIR__));
function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url(string $p, array $qs = []): string { return 'index.php?' . http_build_query(['p' => $p] + $qs); }
require APP_ROOT . '/app/moto_kb.php';
$fail = 0; $n = 0;
$ok = function (bool $c, string $msg) use (&$fail, &$n) { $n++; if (!$c) { $fail++; echo "FAIL: $msg\n"; } };
$stOk = fn($s) => isset(MOTO_STATUS[$s]);
$srcOk = function ($src): bool {
    if (!is_array($src)) return false;
    foreach ($src as $s) {
        $u = is_array($s) ? ($s[1] ?? '') : $s;
        $bench = moto_bench_photo((string)$u) && is_file(APP_ROOT . '/' . $u);   // our own bench photo, must exist
        if (!$bench && !preg_match('#^https?://[^\s]+$#', (string)$u)) return false;
        if (is_array($s) && trim((string)$s[0]) === '') return false;
    }
    return true;
};
$needsSrc = fn(array $r) => ($r['status'] ?? '') !== 'trade';
$noHtml = function ($node, string $where) use (&$noHtml, $ok) {
    if (is_array($node)) { foreach ($node as $k => $v) if ($k !== 'src') $noHtml($v, $where); return; }
    if (is_string($node)) $ok(!preg_match('/<[a-z\/!]|\]\(http/i', $node), "$where: HTML or markdown link in text: " . mb_substr($node, 0, 60));
};

$plats = moto_platforms(); $brands = moto_brands(); $parts = moto_parts(); $guides = moto_guides(); $wmis = moto_wmis(); $panels = moto_panels();
$ok(count($plats) >= 5, 'platforms present'); $ok(count($parts) >= 5, 'part families present'); $ok(count($wmis) >= 100, 'WMI table present');

foreach ($plats as $id => $p) {
    $ok((bool)preg_match('/^[a-z0-9-]+$/', (string)$id), "platform id $id");
    foreach (['name', 'codes', 'summary', 'status', 'src'] as $k) $ok(!empty($p[$k]), "platform $id has $k");
    $ok($stOk($p['status'] ?? ''), "platform $id status"); $ok($srcOk($p['src'] ?? null), "platform $id src");
    foreach ($p['specs'] ?? [] as $i => $s) { $ok(count($s) >= 3 && $stOk($s[2]), "platform $id spec $i status"); $ok($srcOk($s[3] ?? []), "platform $id spec $i src"); $ok($s[2] === 'unverified' || !empty($s[3]), "platform $id spec $i has a source"); }
    foreach ($p['traps'] ?? [] as $i => $t) { $ok($stOk($t[1] ?? ''), "platform $id trap $i status"); $ok(!empty($t[2]) && $srcOk($t[2]), "platform $id trap $i src"); }
    $noHtml($p, "platform $id");
}
foreach ($parts as $fid => $fam) {
    $ok(!empty($fam['title']) && !empty($fam['items']), "part family $fid");
    foreach ($fam['items'] as $i => $it) {
        $ok(!empty($it['part']) && $stOk($it['status'] ?? ''), "part $fid/$i part+status");
        $ok(!empty($it['src']) && $srcOk($it['src']), "part $fid/$i src");
        $ok(!empty($it['fits']), "part $fid/$i fits something");
        foreach ($it['fits'] ?? [] as $pid) $ok(isset($plats[$pid]), "part $fid/$i fits unknown platform $pid");
    }
    $noHtml($fam, "parts $fid");
}
$names = [];
foreach ($brands as $id => $b) {
    $ok((bool)preg_match('/^[a-z0-9-]+$/', (string)$id), "brand id $id");
    foreach (['name', 'region', 'summary', 'status'] as $k) $ok(!empty($b[$k]), "brand $id has $k");
    $ok(in_array($b['region'] ?? '', ['us', 'latam', 'both', 'big'], true), "brand $id region");
    $ok(in_array($b['parts'] ?? 'unknown', ['easy', 'mixed', 'hard', 'unknown'], true), "brand $id parts value");
    $ok($stOk($b['status'] ?? ''), "brand $id status"); $ok(!empty($b['src']) && $srcOk($b['src']), "brand $id src");
    $ok(($b['site'] ?? '') === '' || preg_match('#^https?://#', (string)$b['site']), "brand $id site is a URL");
    $k = moto_norm($b['name']); $ok(!isset($names[$k]), "brand name duplicated: {$b['name']}"); $names[$k] = 1;
    foreach ($b['models'] ?? [] as $i => $m) {
        $ok(!empty($m['name']), "brand $id model $i name"); $ok($stOk($m['status'] ?? ''), "brand $id model " . ($m['name'] ?? $i) . ' status');
        $ok(($m['platform'] ?? '') === '' || isset($plats[$m['platform']]), "brand $id model " . ($m['name'] ?? $i) . ' platform ' . ($m['platform'] ?? ''));
        $ok(!isset($m['src']) || $srcOk($m['src']), "brand $id model " . ($m['name'] ?? $i) . ' src');
        $ok(($m['cc'] ?? '') === '' || is_numeric($m['cc']), "brand $id model " . ($m['name'] ?? $i) . ' cc numeric');
    }
    $noHtml($b, "brand $id");
}
$checkSections = function (array $secs, string $where) use ($ok, $stOk, $srcOk, $noHtml) {
    foreach ($secs as $i => $s) {
        $ok(!empty($s['h']), "$where section $i heading");
        $ok(!isset($s['status']) || $stOk($s['status']), "$where section $i status");
        $ok(!isset($s['src']) || $srcOk($s['src']), "$where section $i src");
        $ok(!empty($s['p']) || !empty($s['steps']) || !empty($s['list']) || !empty($s['table']), "$where section $i has content");
        foreach ($s['list'] ?? [] as $j => $li) if (is_array($li)) { $ok($stOk($li[1] ?? ''), "$where section $i list $j status"); $ok($srcOk($li[2] ?? []), "$where section $i list $j src"); }
        foreach ($s['table'] ?? [] as $j => $tr) $ok(is_array($tr) && count($tr) === count($s['table'][0]), "$where section $i table row $j width");
        foreach ($s['img'] ?? [] as $j => $im) { $ok(is_array($im) && moto_bench_photo((string)($im[0] ?? '')) && is_file(APP_ROOT . '/' . $im[0]), "$where section $i image $j is a bench photo on disk"); $ok(trim((string)($im[1] ?? '')) !== '', "$where section $i image $j has a caption"); }
        $noHtml($s, "$where section $i");
    }
};
foreach ($guides as $id => $g) {
    $ok((bool)preg_match('/^[a-z0-9-]+$/', (string)$id), "guide id $id");
    foreach (['group', 'title', 'summary', 'sections'] as $k) $ok(!empty($g[$k]), "guide $id has $k");
    $checkSections($g['sections'] ?? [], "guide $id");
    $hasSrc = (bool)array_filter($g['sections'] ?? [], fn($s) => !empty($s['src']) || array_filter($s['list'] ?? [], fn($li) => is_array($li) && !empty($li[2])));
    $ok($hasSrc, "guide $id cites at least one source");
}
if ($panels) {
    $checkSections($panels['sections'] ?? [], 'panels');
    $ok(($panels['sections'][0]['status'] ?? '') === 'trade', 'panels: the first section is labelled trade experience');
    foreach ($panels['shells'] ?? [] as $i => $sh) { $ok(!empty($sh['style']) && !empty($sh['sold_as']) && $stOk($sh['status'] ?? ''), "panels shell $i"); $ok($srcOk($sh['src'] ?? []), "panels shell $i src"); }
}
foreach ($wmis as $k => $w) {
    $ok((bool)preg_match('/^[A-HJ-NPR-Z0-9]{3}$/', (string)$k), "WMI key $k");
    $ok(!empty($w['maker']) && $stOk($w['status'] ?? '') && $srcOk($w['src'] ?? null), "WMI $k record");
}

// Behaviour
$w = moto_wmi('L9NTEACB5E1000001'); $ok($w && str_contains($w['maker'], 'Taotao'), 'L9N decodes to Zhejiang Taotao');
$ok(moto_wmi('1HGCM82633A004352') === null, 'a Honda car VIN is not claimed by the moto table');
$ok(moto_wmi('LZZ00000000000000') === null, 'an unknown Chinese WMI returns null (no guessing)');
$ok(str_contains(moto_wmi_sentence($w), 'factory'), 'WMI sentence explains factory vs brand');
$ok(moto_brand_for('') === null && moto_brand_for('Toyota') === null, 'unknown makes are not matched');
$ok(moto_for_vehicle(['kind' => 'car', 'make' => 'TaoTao', 'model' => 'x'])['brand'] === null, 'cars never get scooter data');
if (isset($brands['taotao'])) {
    foreach (['TaoTao', 'tao tao', 'TAOTAO'] as $mk) $ok((moto_brand_for($mk)['id'] ?? '') === 'taotao', "make '$mk' resolves to taotao");
    $ok(count(moto_model_names('Tao Tao')) > 0, 'TaoTao has models for the wizard');
    $ok(moto_for_vehicle(['kind' => 'scooter', 'make' => 'TaoTao', 'model' => 'Completely Unknown 9000'])['platform'] === null, 'an unknown model gets no guessed platform');
}
if (isset($brands['italika'])) $ok((moto_brand_for('Italika')['id'] ?? '') === 'italika', "'Italika' resolves to Italika (Mexico)");
if (isset($brands['italica-motors'])) foreach (['Italica', 'Italica Motors'] as $mk) $ok((moto_brand_for($mk)['id'] ?? '') === 'italica-motors', "'$mk' resolves to Italica Motors (US), not Italika");
$fv = fn($mk, $md) => moto_for_vehicle(['kind' => 'scooter', 'make' => $mk, 'model' => $md]);
foreach ($brands as $id => $b) foreach (['50', '150', '200', '250', 'x'] as $short) $ok($fv($b['name'], $short)['model'] === null || moto_norm((string)$fv($b['name'], $short)['model']['name']) === $short, "$id: a bare '$short' matches no model");
foreach (moto_make_names() as $p) { $ok(moto_brand_for($p) !== null, "picker name '$p' resolves to a brand"); $ok(!preg_match('~/|\\((US|Mexico|Argentina|Ecuador)\\)~', $p), "picker name '$p' is a plain make name"); }
if (isset($brands['wolf'])) $ok(($fv('Wolf', '50')['platform'] ?? null) === null, "Wolf '50' does not guess an engine");
if (isset($brands['italica-motors'])) { $r = $fv('Italica Motors', 'Bella 150'); $ok($r['model'] !== null && $r['platform'] === null, 'Italica Bella 150: model on file, engine not guessed'); }
if (isset($brands['lifan-us'], $brands['lifan'])) { $m1 = $brands['lifan']['models'][0]['name'] ?? ''; $ok($m1 === '' || in_array($m1, moto_model_names('Lifan'), true), "make 'Lifan' offers both regions' models"); }
if (isset($brands['vitacci'])) $ok((moto_for_vehicle(['kind' => 'scooter', 'make' => 'Vitacci', 'model' => 'Clash 200i'])['platform']['id'] ?? '') === 'gy6-161', "Vitacci 'Clash 200i' matches the Clash 200 EFI record");
if (isset($brands['vitacci'])) $ok((moto_brand_for('Pentora')['id'] ?? '') === 'vitacci', "'Pentora' resolves to Vitacci");
$ok(count(moto_search('669')) > 0, 'search finds the 669 belt'); $ok(moto_search('x') === [], 'one-letter search returns nothing');
$ok(count(moto_search('139QMB')) > 0, 'search finds the 139QMB engine');
$ok(moto_txt('<script>') === '&lt;script&gt;', 'text is escaped');
$ok(!str_contains(moto_src([['x', 'javascript:alert(1)']]), 'href'), 'non-http source links are not rendered as links');
$ok(count(moto_make_names()) === count(array_unique(moto_make_names())), 'make list has no duplicates');

// Bench case files: our own photos, published, so they must carry no camera metadata (EXIF can hold GPS position).
foreach (glob(APP_ROOT . '/assets/kb/bench/*') ?: [] as $file) {
    $ok((bool)preg_match('/^[a-z0-9-]+\.jpg$/', basename($file)), 'bench photo name ' . basename($file));
    $ok(!str_contains((string)file_get_contents($file, false, null, 0, 65536), "Exif\0\0"), 'bench photo ' . basename($file) . ' has no EXIF');
}
$ok(isset(MOTO_STATUS['field']), "'field' status exists");
$ok(!array_filter(array_keys(moto_all_sources()), fn($u) => !preg_match('#^https?://#', $u)), 'the Sources page lists web links only, not our photos');
$ok(moto_bench_photo('assets/kb/bench/spektra-blue-carb.jpg') && !moto_bench_photo('../config.local.php') && !moto_bench_photo('assets/kb/bench/x.jpg?y'), 'bench photo paths are strict');
if (isset($guides['bench-spektra-50'])) $ok(($guides['bench-spektra-50']['group'] ?? '') === 'From our bench', 'Spektra case file is filed under From our bench');
if (isset($brands['italica-motors'])) {
    $r = $fv('Italica', 'Spektra 50'); $ok(($r['model']['name'] ?? '') === 'Spektra 50' && isset($r['platform']) && $r['platform'] !== null, 'Italica Spektra 50: engine set from the stamp read on the crankcase');
    $ok(($fv('Italica Motors', 'Spektra 50cc')['model']['name'] ?? '') === 'Spektra 50', "'Spektra 50cc' finds the Spektra 50");
    $ok($fv('Italica', 'Spektra')['model'] === null, "a bare 'Spektra' does not pick the 50 or the 150");
}

echo ($fail ? "\n$fail of $n checks FAILED\n" : "OK: $n checks passed (" . count($brands) . ' brands, ' . array_sum(array_map(fn($b) => count($b['models'] ?? []), $brands)) . ' models, ' . count($plats) . ' engine families, ' . array_sum(array_map(fn($f) => count($f['items']), $parts)) . ' parts, ' . count($guides) . ' guides, ' . count($wmis) . ' factory codes, ' . count(moto_all_sources()) . " sources)\n");
exit($fail ? 1 : 0);
