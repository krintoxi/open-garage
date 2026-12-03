<?php
// All guides: basics (how they work, faults, maintenance, industry), upgrades and the law, and the VIN guide.
if (!defined('APP_ROOT')) { http_response_code(403); exit('Forbidden'); }
$all = [];
foreach (['guides_basics', 'guides_upgrades', 'guides_vin'] as $f) {
    $p = __DIR__ . '/' . $f . '.php';
    if (is_file($p)) foreach ((array)(require $p) as $id => $g) if (!isset($all[$id])) $all[$id] = $g;
}
return $all;
