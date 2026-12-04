<?php
// Scooter & motorcycle guide: brands, engine platforms, interchangeable parts, body panels, guides and VIN codes.
// All content comes from app/kb/*.php (see app/moto_kb.php). Read-only; nothing here writes to the database.
if (!defined('APP_ROOT')) { http_response_code(403); exit('Forbidden'); }
$sec = preg_replace('/[^a-z]/', '', (string)($_GET['s'] ?? 'home')) ?: 'home';
$id = preg_replace('/[^a-z0-9-]/', '', strtolower((string)($_GET['id'] ?? '')));
$q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 60);
$brands = moto_brands(); $plats = moto_platforms(); $guides = moto_guides();
if ($sec === 'brand' && !isset($brands[$id])) $sec = 'brands';
if ($sec === 'platform' && !isset($plats[$id])) $sec = 'platforms';
if ($sec === 'guide' && !isset($guides[$id])) $sec = 'guides';
$tab = ['brand' => 'brands', 'platform' => 'platforms', 'guide' => 'guides'][$sec] ?? $sec;
if (!isset(MOTO_SECTIONS[$tab])) { $sec = $tab = 'home'; }
$title = 'Scooter & moto guide';
$mine = !empty($veh['id']) ? moto_for_vehicle($veh) : ['brand' => null, 'model' => null, 'platform' => null];
$partsEase = ['easy' => ['Parts easy to find', 'tag-ok'], 'mixed' => ['Parts: mixed', 'tag-soon'], 'hard' => ['Parts hard to find', 'tag-red'], 'unknown' => ['Parts: not researched', '']];
$platLink = fn(string $pid) => isset($plats[$pid]) ? '<a href="' . url('kb', ['s' => 'platform', 'id' => $pid]) . '">' . h($plats[$pid]['short'] ?? $plats[$pid]['name']) . '</a>' : '';
$regions = ['us' => 'Sold in the United States', 'latam' => 'Sold in Latin America', 'both' => 'Sold in the US and Latin America', 'big' => 'Big brands (wide support elsewhere)'];
?>
<div class="head"><div><h1>Scooter &amp; moto guide</h1><p>Chinese-built scooters, mopeds and small motorcycles: who really builds them, which parts interchange, and how to keep them running. Every fact shows where it came from.</p></div></div>
<form method="get" class="mk-search"><input type="hidden" name="p" value="kb"><input type="search" name="q" value="<?= h($q) ?>" placeholder="Search a brand, model, engine code, belt size, VIN prefix…" aria-label="Search the guide"><button class="sm">Search</button></form>
<nav class="mk-tabs" aria-label="Guide sections"><?php foreach (MOTO_SECTIONS as $k => $l): ?><a href="<?= url('kb', $k === 'home' ? [] : ['s' => $k]) ?>" class="<?= $tab === $k && $q === '' ? 'on' : '' ?>"><?= h($l) ?></a><?php endforeach; ?></nav>

<?php if ($q !== ''): $res = moto_search($q); ?>
<div class="card"><h2>Results for “<?= h($q) ?>”</h2>
  <?php if (!$res): ?><p class="muted">Nothing found. Try an engine code (139QMB), a belt size (669-18-30), a brand, or the first three characters of a VIN.</p>
  <?php else: ?><ul class="plist"><?php foreach ($res as [$type, $t, $sub, $u]): ?><li><a href="<?= h($u) ?>"><span class="grow"><b><?= h($t) ?></b><small><?= h($sub) ?></small></span><span class="tag"><?= h($type) ?></span></a></li><?php endforeach; ?></ul><?php endif; ?>
</div>

<?php elseif ($sec === 'home'): ?>
<?php if ($mine['brand']): $b = $mine['brand']; ?>
<div class="card mk-mine"><h2>Your <?= h(trim(($veh['make'] ?? '') . ' ' . ($veh['model'] ?? ''))) ?></h2>
  <p><?= moto_txt(explode("\n", (string)($b['summary'] ?? ''))[0]) ?></p>
  <p><?php if ($mine['platform']): ?>Engine platform: <b><?= $platLink($mine['platform']['id']) ?></b>. <a href="<?= url('kb', ['s' => 'platform', 'id' => $mine['platform']['id']]) ?>#parts">See the parts that fit ›</a>
  <?php else: ?><span class="muted"><?= $mine['model'] ? 'This model is on file, but no source confirms which engine it uses' : 'We do not have this exact model on file' ?>, so we will not guess its engine. Check the code stamped on the engine case and look it up under <a href="<?= url('kb', ['s' => 'platforms']) ?>">Engines &amp; platforms</a>.</span><?php endif; ?></p>
  <a class="btn sm" href="<?= url('kb', ['s' => 'brand', 'id' => $b['id']]) ?>">About <?= h($b['name']) ?> ›</a>
</div>
<?php endif; ?>
<div class="grid g3">
  <?php foreach ([['brands', '🏷', count($brands) . ' brands, ' . array_sum(array_map(fn($b) => count($b['models'] ?? []), $brands)) . ' models', 'Who imports each brand, which factory builds it, and what each model really is underneath.'],
      ['platforms', '⚙', count($plats) . ' engine families', 'GY6, the Jog-type two-stroke, the Cub-type and CG-type engines: how to identify yours, with specs.'],
      ['parts', '🔩', array_sum(array_map(fn($f) => count($f['items'] ?? []), moto_parts())) . ' generic parts', 'Belts by size, carburetors, CDIs, plugs, rollers, bearings: what fits which engine, across brands.'],
      ['panels', '🛵', 'Body panels', 'Why panels are the hard part, which models share a body, and the ways around it.'],
      ['guides', '📘', count($guides) . ' guides', 'How these machines work, common faults, maintenance, big-bore kits and the legal side.'],
      ['vin', '🔎', count(moto_wmis()) . ' factory codes', 'What a Chinese VIN can and cannot tell you, and the factory codes we have verified.']] as [$k, $ico, $n, $d]): ?>
  <a class="card mk-tile" href="<?= url('kb', ['s' => $k]) ?>"><span class="mk-ico"><?= $ico ?></span><b><?= h(MOTO_SECTIONS[$k]) ?></b><small><?= h($n) ?></small><p><?= h($d) ?></p></a>
  <?php endforeach; ?>
</div>
<div class="card"><h2>How to read this guide</h2>
  <p>A wrong part or a wrong jet size costs money or an engine, so every fact carries a label:</p>
  <ul class="mk-legend"><?php foreach (MOTO_STATUS as $k => [$l, $d]): ?><li><?= moto_badge($k) ?> <?= h($d) ?></li><?php endforeach; ?></ul>
  <p class="muted">Measure the old part before ordering: the same model name is often built on different engines from year to year.</p>
</div>

<?php elseif ($sec === 'brands'): $by = []; foreach ($brands as $bid => $b) $by[$b['region'] ?? 'us'][$bid] = $b; ?>
<?php foreach ($regions as $rk => $rl): if (empty($by[$rk])) continue; ?>
<div class="card"><h2><?= h($rl) ?></h2>
  <div class="mk-brands"><?php foreach ($by[$rk] as $bid => $b): $pe = $partsEase[$b['parts'] ?? 'unknown'] ?? $partsEase['unknown']; ?>
    <a href="<?= url('kb', ['s' => 'brand', 'id' => $bid]) ?>"><b><?= h($b['name']) ?></b><small><?= h((string)($b['factory'] ?? '')) ?></small><span><em class="tag <?= $pe[1] ?>"><?= h($pe[0]) ?></em> <em class="tag"><?= count($b['models'] ?? []) ?> models</em></span></a>
  <?php endforeach; ?></div>
</div>
<?php endforeach; ?>

<?php elseif ($sec === 'brand'): $b = $brands[$id]; $pe = $partsEase[$b['parts'] ?? 'unknown'] ?? $partsEase['unknown']; ?>
<p><a href="<?= url('kb', ['s' => 'brands']) ?>">‹ All brands</a></p>
<div class="card"><h2><?= h($b['name']) ?> <?= moto_badge((string)($b['status'] ?? 'unverified')) ?></h2>
  <p><?= moto_txt((string)($b['summary'] ?? '')) ?></p>
  <table class="mk-facts">
    <?php foreach ([['Also written', implode(', ', $b['aliases'] ?? [])], ['Importer / owner', $b['importer'] ?? ''], ['Built by', $b['factory'] ?? ''], ['Official site', $b['site'] ?? '']] as [$l, $v]): if ((string)$v === '') continue; ?>
    <tr><th><?= h($l) ?></th><td><?= preg_match('#^https?://#', (string)$v) ? '<a href="' . h($v) . '" target="_blank" rel="noopener nofollow">' . h(parse_url($v, PHP_URL_HOST)) . '</a>' : h((string)$v) ?></td></tr>
    <?php endforeach; ?>
    <tr><th>Parts</th><td><em class="tag <?= $pe[1] ?>"><?= h($pe[0]) ?></em> <?= moto_txt((string)($b['parts_note'] ?? '')) ?></td></tr>
    <?php if (!empty($b['panels_note'])): ?><tr><th>Body panels</th><td><?= moto_txt((string)$b['panels_note']) ?></td></tr><?php endif; ?>
    <?php if (!empty($b['vin_note'])): ?><tr><th>VIN</th><td><?= moto_txt((string)$b['vin_note']) ?></td></tr><?php endif; ?>
  </table>
  <?= moto_src($b['src'] ?? []) ?>
</div>
<div class="card" id="models"><h2>Models</h2>
  <?php if (empty($b['models'])): ?><p class="muted">No models on file yet.</p><?php else: ?>
  <div class="mk-scroll"><table><thead><tr><th>Model</th><th>Size</th><th>Style</th><th>Engine / platform</th><th>Really is / shares with</th><th></th></tr></thead><tbody>
    <?php foreach ($b['models'] as $m): ?>
    <tr><td><b><?= h($m['name']) ?></b><?= !empty($m['years']) ? '<br><small class="muted">' . h((string)$m['years']) . '</small>' : '' ?></td>
      <td><?= !empty($m['cc']) ? h((string)$m['cc']) . ' cc' : '' ?></td><td><?= h((string)($m['style'] ?? '')) ?></td>
      <td><?= !empty($m['engine']) ? '<span class="code">' . h((string)$m['engine']) . '</span> ' : '' ?><?= $platLink((string)($m['platform'] ?? '')) ?: (empty($m['engine']) ? '<span class="muted">not confirmed</span>' : '') ?></td>
      <td><?= moto_txt((string)($m['sisters'] ?? '')) ?></td>
      <td><?= moto_badge((string)($m['status'] ?? 'unverified')) ?><br><?= moto_src($m['src'] ?? ($b['src'] ?? [])) ?></td></tr>
    <?php endforeach; ?>
  </tbody></table></div>
  <p class="muted" style="font-size:13px">Importers change suppliers and engines without changing the name. Confirm the engine code stamped on your own engine case before ordering parts.</p>
  <?php endif; ?>
</div>

<?php elseif ($sec === 'platforms'): ?>
<div class="card"><h2>Engines &amp; platforms</h2><p>Most Chinese scooters and small motorcycles use one of a handful of engine families, each copied from a Japanese or Taiwanese design. Find the code stamped on your engine case (usually low on the left side, near the oil drain or the kick-starter), then open its page.</p>
  <div class="mk-scroll"><table><thead><tr><th>Family</th><th>Codes on the case</th><th>Derived from</th><th>Typical machines</th></tr></thead><tbody>
  <?php foreach ($plats as $pid => $p): ?><tr><td><a href="<?= url('kb', ['s' => 'platform', 'id' => $pid]) ?>"><b><?= h($p['name']) ?></b></a></td><td><?php foreach ($p['codes'] ?? [] as $c): ?><span class="code"><?= h($c) ?></span> <?php endforeach; ?></td><td><?= h((string)($p['derived'] ?? '')) ?></td><td><?= h((string)($p['typical'] ?? '')) ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
</div>

<?php elseif ($sec === 'platform'): $p = $plats[$id]; $pp = moto_parts_for($id); ?>
<p><a href="<?= url('kb', ['s' => 'platforms']) ?>">‹ All engines</a></p>
<div class="card"><h2><?= h($p['name']) ?> <?= moto_badge((string)($p['status'] ?? 'unverified')) ?></h2>
  <p><?php foreach ($p['codes'] ?? [] as $c): ?><span class="code"><?= h($c) ?></span> <?php endforeach; ?></p>
  <p><?= moto_txt((string)($p['summary'] ?? '')) ?></p>
  <?php if (!empty($p['identify'])): ?><h3>How to identify it</h3><p><?= moto_txt((string)$p['identify']) ?></p><?php endif; ?>
  <?= moto_src($p['src'] ?? []) ?>
</div>
<?php if (!empty($p['specs'])): ?><div class="card"><h2>Specs</h2>
  <div class="mk-scroll"><table><tbody><?php foreach ($p['specs'] as $s): ?><tr><th><?= h($s[0]) ?></th><td><?= moto_txt((string)$s[1]) ?></td><td><?= moto_badge((string)($s[2] ?? 'unverified')) ?> <?= moto_src($s[3] ?? []) ?></td></tr><?php endforeach; ?></tbody></table></div>
  <p class="muted" style="font-size:13px">Your owner's manual wins over this table when they differ.</p></div><?php endif; ?>
<?php if (!empty($p['traps'])): ?><div class="card"><h2>Traps</h2><ul><?php foreach ($p['traps'] as $t): ?><li><?= moto_txt((string)$t[0]) ?> <?= moto_badge((string)($t[1] ?? 'reported')) ?> <?= moto_src($t[2] ?? []) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="card" id="parts"><h2>Parts that fit</h2>
  <?php if (!$pp): ?><p class="muted">No parts on file for this engine yet.</p><?php endif; ?>
  <?php foreach ($pp as $fid => $fam): ?><h3><?= h($fam['title']) ?></h3>
  <div class="mk-scroll"><table><thead><tr><th>Part</th><th>Size / code</th><th>Notes</th><th></th></tr></thead><tbody><?php foreach ($fam['items'] as $i): ?>
    <tr><td><b><?= h($i['part']) ?></b></td><td><?= !empty($i['size']) ? '<span class="code">' . h((string)$i['size']) . '</span>' : '' ?></td><td><?= moto_txt((string)($i['note'] ?? '')) ?></td><td><?= moto_badge((string)($i['status'] ?? 'unverified')) ?><br><?= moto_src($i['src'] ?? []) ?></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endforeach; ?>
</div>
<?php $uses = []; foreach ($brands as $bid => $b) foreach ($b['models'] ?? [] as $m) if (($m['platform'] ?? '') === $id) $uses[$bid][] = $m['name']; if ($uses): ?>
<div class="card"><h2>Models on file with this engine</h2><ul class="mk-uses"><?php foreach ($uses as $bid => $ms): ?><li><a href="<?= url('kb', ['s' => 'brand', 'id' => $bid]) ?>"><b><?= h($brands[$bid]['name']) ?></b></a>: <?= h(implode(', ', $ms)) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<?php elseif ($sec === 'parts'): ?>
<div class="card"><h2>Parts that interchange</h2><p>These machines reuse the same generic parts across dozens of brand names. What decides fitment is the <b>engine family and a measurement</b>, not the badge. Measure or read the code off the old part before you order.</p></div>
<?php foreach (moto_parts() as $fid => $fam): ?>
<div class="card" id="<?= h($fid) ?>"><h2><?= h($fam['title']) ?></h2>
  <?php if (!empty($fam['intro'])): ?><p><?= moto_txt((string)$fam['intro']) ?></p><?php endif; ?>
  <div class="mk-scroll"><table><thead><tr><th>Part</th><th>Size / code</th><th>Fits</th><th>Notes</th><th></th></tr></thead><tbody><?php foreach ($fam['items'] ?? [] as $i): ?>
    <tr><td><b><?= h($i['part']) ?></b></td><td><?= !empty($i['size']) ? '<span class="code">' . h((string)$i['size']) . '</span>' : '' ?></td>
      <td><?= implode(', ', array_filter(array_map($platLink, $i['fits'] ?? []))) ?></td><td><?= moto_txt((string)($i['note'] ?? '')) ?></td><td><?= moto_badge((string)($i['status'] ?? 'unverified')) ?><br><?= moto_src($i['src'] ?? []) ?></td></tr>
  <?php endforeach; ?></tbody></table></div>
</div>
<?php endforeach; ?>

<?php elseif ($sec === 'panels'): $pn = moto_panels(); ?>
<?php foreach ($pn['sections'] ?? [] as $s): ?>
<div class="card"><h2><?= h($s['h']) ?> <?= !empty($s['status']) ? moto_badge((string)$s['status']) : '' ?></h2>
  <?php foreach ($s['p'] ?? [] as $para): ?><p><?= moto_txt((string)$para) ?></p><?php endforeach; ?>
  <?php if (!empty($s['list'])): ?><ul><?php foreach ($s['list'] as $li): ?><li><?= moto_txt((string)(is_array($li) ? $li[0] : $li)) ?><?= is_array($li) ? ' ' . moto_badge((string)($li[1] ?? 'unverified')) . ' ' . moto_src($li[2] ?? []) : '' ?></li><?php endforeach; ?></ul><?php endif; ?>
  <?php if (!empty($s['src'])) echo moto_src($s['src']); ?>
</div>
<?php endforeach; ?>
<?php if (!empty($pn['shells'])): ?><div class="card"><h2>Bodies shared across brands</h2><p>When a panel for your brand cannot be found, a scooter built on the same body under another name is the donor.</p>
  <div class="mk-scroll"><table><thead><tr><th>Body style</th><th>Factory code</th><th>Sold as</th><th></th></tr></thead><tbody><?php foreach ($pn['shells'] as $sh): ?>
  <tr><td><b><?= h($sh['style']) ?></b></td><td><?= !empty($sh['code']) ? '<span class="code">' . h((string)$sh['code']) . '</span>' : '' ?></td><td><?= moto_txt((string)$sh['sold_as']) ?></td><td><?= moto_badge((string)($sh['status'] ?? 'unverified')) ?><br><?= moto_src($sh['src'] ?? []) ?></td></tr>
  <?php endforeach; ?></tbody></table></div></div><?php endif; ?>

<?php elseif ($sec === 'guides'): $groups = []; foreach ($guides as $gid => $g) $groups[$g['group'] ?? 'Guides'][$gid] = $g; ?>
<?php foreach ($groups as $gl => $gs): ?><div class="card"><h2><?= h($gl) ?></h2><ul class="plist"><?php foreach ($gs as $gid => $g): ?>
  <li><a href="<?= url('kb', ['s' => 'guide', 'id' => $gid]) ?>"><span class="grow"><b><?= h($g['title']) ?></b><small><?= h((string)($g['summary'] ?? '')) ?></small></span><span>›</span></a></li>
<?php endforeach; ?></ul></div><?php endforeach; ?>

<?php elseif ($sec === 'guide'): $g = $guides[$id]; ?>
<p><a href="<?= url('kb', ['s' => 'guides']) ?>">‹ All guides</a></p>
<div class="card"><h2><?= h($g['title']) ?></h2><p><?= moto_txt((string)($g['summary'] ?? '')) ?></p>
  <?php if (!empty($g['warn'])): ?><div class="mk-warn"><?= moto_txt((string)$g['warn']) ?></div><?php endif; ?></div>
<?php foreach ($g['sections'] ?? [] as $s): ?>
<div class="card"><h2><?= h($s['h']) ?> <?= !empty($s['status']) ? moto_badge((string)$s['status']) : '' ?></h2>
  <?php foreach ($s['p'] ?? [] as $para): ?><p><?= moto_txt((string)$para) ?></p><?php endforeach; ?>
  <?php if (!empty($s['steps'])): ?><ol class="mk-steps"><?php foreach ($s['steps'] as $st): ?><li><?= moto_txt((string)$st) ?></li><?php endforeach; ?></ol><?php endif; ?>
  <?php if (!empty($s['list'])): ?><ul><?php foreach ($s['list'] as $li): ?><li><?= moto_txt((string)(is_array($li) ? $li[0] : $li)) ?><?= is_array($li) ? ' ' . moto_badge((string)($li[1] ?? 'unverified')) . ' ' . (($li[1] ?? '') === 'field' && empty($li[2]) ? '<span class="mk-src">Source: what the owner saw and felt on the scooter</span>' : moto_src($li[2] ?? [])) : '' ?></li><?php endforeach; ?></ul><?php endif; ?>
  <?php if (!empty($s['table'])): ?><div class="mk-scroll"><table><thead><tr><?php foreach ($s['table'][0] as $th): ?><th><?= h((string)$th) ?></th><?php endforeach; ?></tr></thead><tbody><?php foreach (array_slice($s['table'], 1) as $tr): ?><tr><?php foreach ($tr as $td): ?><td><?= moto_txt((string)$td) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
  <?php if (!empty($s['img'])): ?><div class="mk-figs"><?php foreach ($s['img'] as [$im, $cap]): if (!moto_bench_photo((string)$im)) continue; ?><figure><a href="<?= h($im) ?>" target="_blank"><img src="<?= h($im) ?>" alt="<?= h((string)$cap) ?>" loading="lazy"></a><figcaption><?= moto_txt((string)$cap) ?></figcaption></figure><?php endforeach; ?></div><?php endif; ?>
  <?php if (!empty($s['warn'])): ?><div class="mk-warn"><?= moto_txt((string)$s['warn']) ?></div><?php endif; ?>
  <?php if (!empty($s['src'])) echo moto_src($s['src']); ?>
</div>
<?php endforeach; ?>

<?php elseif ($sec === 'vin'): $vinIn = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)($_GET['vin'] ?? ''))); $vg = moto_guides()['vin'] ?? null; ?>
<div class="card"><h2>Check a VIN</h2>
  <form method="get" class="row"><input type="hidden" name="p" value="kb"><input type="hidden" name="s" value="vin"><input type="text" name="vin" value="<?= h($vinIn) ?>" maxlength="17" placeholder="17-character VIN, or just the first 3" autocapitalize="characters" style="flex:1;min-width:220px"><button class="primary sm">Check</button></form>
  <?php if (strlen($vinIn) >= 3): $w = moto_wmi($vinIn); ?>
    <?php if ($w): ?><p style="margin-top:12px"><span class="code big"><?= h($w['wmi']) ?></span> <?= moto_badge((string)($w['status'] ?? 'unverified')) ?></p><p><?= h(moto_wmi_sentence($w)) ?></p><?= moto_src($w['src'] ?? []) ?>
    <?php else: ?><p style="margin-top:12px" class="muted">“<?= h(substr($vinIn, 0, 3)) ?>” is not one of the scooter and motorcycle factory codes we have verified<?= $vinIn[0] === 'L' || $vinIn[0] === 'H' ? ' (the first letter does say it was built in China)' : '' ?>. We would rather say so than guess.</p><?php endif; ?>
    <?php if (strlen($vinIn) === 17): $yr = vin_year_guess($vinIn); ?><p class="muted">Position 10 (“<?= h($vinIn[9]) ?>”) is the model year<?= $yr ? ': most likely <b>' . $yr . '</b>' : '' ?>. For the full decode (model and engine size, when the factory filed them with NHTSA) add the vehicle with this VIN from the <a href="<?= url('garage') ?>#add">Garage</a> page.</p><?php endif; ?>
  <?php endif; ?>
</div>
<?php if ($vg): foreach ($vg['sections'] ?? [] as $s): ?>
<div class="card"><h2><?= h($s['h']) ?> <?= !empty($s['status']) ? moto_badge((string)$s['status']) : '' ?></h2>
  <?php foreach ($s['p'] ?? [] as $para): ?><p><?= moto_txt((string)$para) ?></p><?php endforeach; ?>
  <?php if (!empty($s['table'])): ?><div class="mk-scroll"><table><thead><tr><?php foreach ($s['table'][0] as $th): ?><th><?= h((string)$th) ?></th><?php endforeach; ?></tr></thead><tbody><?php foreach (array_slice($s['table'], 1) as $tr): ?><tr><?php foreach ($tr as $td): ?><td><?= moto_txt((string)$td) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
  <?php if (!empty($s['src'])) echo moto_src($s['src']); ?>
</div>
<?php endforeach; endif; ?>
<div class="card" id="wmi"><h2>Factory codes (first three VIN characters)</h2>
  <p class="muted">Each code was checked against the U.S. NHTSA manufacturer registry unless marked otherwise. A code names the factory; several importer brands share one factory.</p>
  <div class="mk-scroll"><table><thead><tr><th>Code</th><th>Factory</th><th>Brand names</th><th></th></tr></thead><tbody><?php foreach (moto_wmis() as $k => $w): ?>
  <tr><td><span class="code"><?= h((string)$k) ?></span></td><td><?= h($w['maker']) ?><?= !empty($w['city']) ? '<br><small class="muted">' . h((string)$w['city']) . '</small>' : '' ?></td><td><?= h(implode(', ', $w['brands'] ?? [])) ?></td><td><?= moto_badge((string)($w['status'] ?? 'unverified')) ?></td></tr>
  <?php endforeach; ?></tbody></table></div>
</div>

<?php elseif ($sec === 'sources'): $all = moto_all_sources(); $hosts = []; foreach ($all as $u => $l) $hosts[parse_url($u, PHP_URL_HOST) ?: 'other'][] = [$u, $l]; ksort($hosts); ?>
<div class="card"><h2>Sources</h2><p>The <?= count($all) ?> pages this guide cites, by site. Facts were written in our own words from these pages; none of their text, manuals or pictures is reproduced here.</p>
  <?php foreach ($hosts as $host => $list): ?><details><summary><?= h($host) ?> <span class="muted">(<?= count($list) ?>)</span></summary><ul><?php foreach ($list as [$u, $l]): ?><li><a href="<?= h($u) ?>" target="_blank" rel="noopener nofollow"><?= h($l ?: $u) ?></a></li><?php endforeach; ?></ul></details><?php endforeach; ?>
</div>
<?php endif; ?>
