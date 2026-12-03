<?php
// All brands in the scooter & moto guide, lesser-supported makes first: US importer brands, then Latin American
// brands. The big Japanese and European makes are deliberately not profiled here (they have wide support elsewhere).
if (!defined('APP_ROOT')) { http_response_code(403); exit('Forbidden'); }
$all = [];
foreach (['brands_us', 'brands_latam'] as $f) {
    $p = __DIR__ . '/' . $f . '.php';
    if (is_file($p)) foreach ((array)(require $p) as $id => $b) if (!isset($all[$id])) $all[$id] = $b;
}
return $all;
