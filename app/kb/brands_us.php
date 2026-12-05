<?php
// Chinese-made (and a few Taiwanese-made) scooter, moped and small-motorcycle brands sold in the United States.
// Researched 2026-12-02/03 from importer sites and U.S. NHTSA vPIC manufacturer records, written in our own words.
// An engine code and platform are set only where a cited page prints the code. Nothing is guessed from engine size.
if (!defined('APP_ROOT')) { http_response_code(403); exit('Forbidden'); }

// One model row. Options: aliases, style, engine, platform, code (factory code), sis (what it really is / shares with),
// t (tyres as printed), belt (drive belt as listed), src.
$m = function (string $name, $cc, string $status, array $o = []): array {
    $bits = [];
    if (!empty($o['code'])) $bits[] = 'Factory code ' . $o['code'] . '.';
    if (!empty($o['sis'])) $bits[] = $o['sis'];
    if (!empty($o['t'])) $bits[] = 'Tyres as printed: ' . $o['t'] . ' (check the sidewall).';
    if (!empty($o['belt'])) $bits[] = 'Drive belt listed by the importer: ' . $o['belt'] . ' (read the old belt before ordering).';
    $r = ['name' => $name, 'aliases' => $o['aliases'] ?? [], 'cc' => $cc, 'style' => $o['style'] ?? '', 'engine' => $o['engine'] ?? '',
        'platform' => $o['platform'] ?? '', 'years' => '', 'code' => $o['code'] ?? '', 'sisters' => implode(' ', $bits), 'status' => $status];
    if (!empty($o['src'])) $r['src'] = $o['src'];
    return $r;
};
// Several models that share everything but the name.
$names = function (array $list, string $status, array $o = []) use ($m): array {
    $out = [];
    foreach ($list as $k => $v) { [$n, $cc] = is_int($k) ? [$v, ''] : [$k, $v]; $out[] = $m((string)$n, $cc, $status, $o); }
    return $out;
};
$vp = fn(string $label, int $id) => ['NHTSA vPIC: ' . $label, 'https://vpic.nhtsa.dot.gov/mid/manufacturer/details/' . $id];

// ---- NHTSA factory and importer records
$vTao = $vp('Zhejiang Taotao Vehicles', 7414);
$vQianxin = $vp('Taizhou Qianxin Vehicle (Fengyuan)', 20511);
$vChite = $vp('Zhejiang Guangchuangxin (Chite)', 23733);
$vRiya = $vp('Zhejiang Riya Motorcycle', 7807);
$vZnen = $vp('Taizhou Zhongneng (Znen)', 9274);
$vDaixi = $vp('Huzhou Daixi Zhenhua', 7256);
$vAndes = $vp('Chongqing Andes Motorcycle', 18814);
$vSym = $vp('Sanyang Motor (SYM)', 9850);
$vHuanan = $vp('Guangzhou Huaye (ex Panyu Huanan)', 6658);
$vSenling = $vp('Zhejiang Senling Motorcycle', 6659);
$vChamwin = $vp('Chongqing D-Chamwin (ex Yinxiang)', 6877);
$vBintelli = $vp('Bintelli LLC', 6099);
$vJiajue = $vp('Zhejiang Jiajue', 7207);
$vLongjia = $vp('Ningbo Longjia', 9149);
$vLongjiaP = $vp('Ningbo Longjia Power Technology', 22874);
$vPgo = $vp('Motive Power Industry (PGO)', 1135);
$vShineray = $vp('Chongqing Shineray', 14236);
$vDongfang = $vp('Ningbo Dongfang Lingyun', 7300);
$vBaodiao = $vp('Jiangsu Baodiao Locomotive', 8876);
$vBoom = $vp('Boom International Holdings (USA)', 22999);
$vSunhou = $vp('Jiangsu Sunhou', 24033);
$vZhongxing = $vp('Jiangsu Zhongxing', 21257);
$vSenlong = $vp('Taizhou Senlong (Yiben)', 8890);
$vLiyang = $vp('Chongqing Liyang Hongben', 18570);
$vHaosen = $vp('Chongqing Haosen Motorcycle', 23171);
$vBashan = $vp('Chongqing Astronautic Bashan', 12293);
$vDalong = $vp('Jinan Dalong (Qingqi)', 12164);
$vLifan = $vp('Lifan Industry Group', 13239);
$vQj = $vp('Zhejiang Qianjiang Motorcycle', 10550);
$vJuneng = $vp('Juneng Motorcycle Technology', 1706);
$vRoketa = $vp('Roketa', 13499);
$vJonway = $vp('Zhejiang Jonway Motorcycle', 6691);
$vBaotian = $vp('China Baotian Motorcycle', 10195);
$vBaotianJm = $vp('Jiangmen Sino-HongKong Baotian', 13493);
$vWangye = $vp('Taizhou Wangye', 13728);
$vZongshen = $vp('Chongqing Zongshen', 13838);
$vCfmoto = $vp('Zhejiang CFMoto Power', 22051);
$vLoncin = $vp('Chongqing Loncin Motor', 7058);
$vMassimo = $vp('Massimo Motor Sports', 16015);
$vApollo = $vp('Zhejiang Apollo Sports Technology', 7434);
$vKandi = $vp('Kandi USA', 13414);
$vTank = $vp('Tank Sports', 9904);
$vRenzhong = $vp('Ren Zhong Motor', 24679);

// ---- Importer and seller pages
$taoHome = ['Tao Motor: official site', 'https://www.taomotor.com/'];
$taoContact = ['Tao Motor: contact page', 'https://taomotor.com/support/contact/'];
$taoParts = ['Tao Motor: parts and maintenance page', 'https://taomotor.com/parts-maintenance/'];
$partskit = ['Partskit: TaoTao parts diagrams by model', 'https://partskit.com/'];
$tt = fn(string $name, $cc, string $path, string $status = 'confirmed', array $o = []) => $m($name, $cc, $status, $o + ['src' => array_merge([['Tao Motor: ' . $name . ' page', 'https://taomotor.com/products/' . $path . '/']], $o['more'] ?? [$vTao])]);

$vitHome = ['Vitacci: official site', 'https://www.vitacci.com/'];
$vi = fn(string $name, $cc, string $path, string $status = 'confirmed', array $o = []) => $m($name, $cc, $status, $o + ['src' => [['Vitacci: ' . $name . ' page', 'https://www.vitacci.com/' . $path . '/']]]);
$FQ = 'is also a model name in the Fengyuan and Chite factory lists (name match only).';
$ATV = 'Four-wheel ATV, not a scooter. The scooter parts pages in this guide do not apply. "Pentora" is a model name in the Fengyuan and Chite factory lists (name match only).';
$mikilon = [['Bikez: Mikilon Pentora 150 (2023)', 'https://bikez.com/motorcycles/mikilon_pentora_150_2023.php'], ['CycleChaos: Mikilon Pentora 250', 'https://www.cyclechaos.com/wiki/Mikilon_Pentora_250']];
$pentoraNhtsa = ['NHTSA vPIC: manufacturer search for Pentora (no result)', 'https://vpic.nhtsa.dot.gov/api/vehicles/GetManufacturerDetails/pentora?format=json'];
$pentoraDealers = [['Arlington Power Sports: Vitacci Pentora UT 150 ATV', 'https://arlingtonpowersports.com/vitacci-pentora-ut-150cc-atv-single-cylinder-air-cooler-4-stroke-automatic-fully-assembled-and-tested'], ['BDX Performance: Pentora 150 Sport ATV', 'https://bdxperformance.com/products/pentora-150-sport-adult-atv']];

$iceHome = ['Ice Bear: official site', 'https://www.icebearatv.com/'];
$iceScoot = ['Ice Bear: scooters page', 'https://www.icebearatv.com/scooters'];
$iceContact = ['Ice Bear: contact page', 'https://www.icebearatv.com/contact-us'];
$IN = 'In the factory NHTSA record.';
$TRIKE = 'These codes are in the factory NHTSA record. Which code goes with which trike name is by list order only, so check the VIN plate.';
$INOT = 'Code as given by Ice Bear. It is newer than the factory NHTSA record (last updated 2015), so it is not listed there.';
$ice = fn(string $name, $cc, string $code, string $note, array $o = []) => $m($name, $cc, 'confirmed', $o + ['code' => $code, 'sis' => $note, 'style' => 'Scooter']);

$wolfHome = ['Wolf Brand Scooters: scooter range', 'https://wolfbrandscooters.com/scooters/'];
$qsp = ['Quality Scooter Parts: Wolf parts by model', 'https://qualityscooterparts.com'];
$WSPEC = 'Specs are from the Wolf product page. The factory is not confirmed:';
$wolf = fn(string $name, $cc, string $slug, array $o = []) => $m($name, $cc, 'unverified', $o + ['src' => [['Wolf: ' . $name . ' page', 'https://wolfbrandscooters.com/scooters/' . $slug . '/'], $qsp, $vZnen]]);
$W50 = ['engine' => 'QMB139 (parts-site label)', 'platform' => 'gy6-50'];
$W150 = ['engine' => 'GY6-157QMJ (parts-site label)', 'platform' => 'gy6-150'];

$lanceHome = ['Lance Powersports: official site', 'https://lancepowersports.com/'];
$lanceWiki = ['Wikipedia: Lance Powersports', 'https://en.wikipedia.org/wiki/Lance_Powersports'];
$znenWiki = ['Wikipedia: Znen', 'https://en.wikipedia.org/wiki/Znen'];
$FIDDLE = 'Same scooter as the SYM Fiddle family: NHTSA files it as the Fiddle II (50/125/150) and Fiddle III 200i.';
$lance = [$lanceHome, $vSym, $lanceWiki];

$bmsHome = ['BMS Motorsports: official site', 'https://www.bmsmotor.com'];
$bmsParts = ['BMS Motor Parts: official parts store', 'https://www.bmsmotorparts.com/index.php/'];
$bms = fn(string $name, $cc, string $slug, string $status, array $o = []) => $m($name, $cc, $status, $o + ['src' => [['BMS: ' . $name . ' page', 'https://www.bmsmotor.com/scooters/' . $slug], $vZnen]]);

$amigoHome = ['Amigo Motorsports: official site', 'https://www.amigomotorsports.com/'];
$binMopeds = ['Bintelli: mopeds page', 'https://www.bintelli.com/mopeds/'];
$swk = fn(string $label, string $path) => ['Scooterworks: ' . $label . ' engine diagram', 'https://www.scooterworks.com/pages/' . $path];
$venomParts = ['Venom Motorsports: parts by product', 'https://www.venommotorsportsusa.com/pages/parts-by-product'];
$venomAbout = ['Venom Motorsports: about us', 'https://www.venommotorsportsusa.com/pages/about-us'];
$venomX20 = ['Venom Motorsports: X20 / X21RS parts', 'https://www.venommotorsportsusa.com/collections/venom-x20-x21rs-125cc-replacement-parts-accessories'];
$xproParts = ['X-PRO: parts by bike', 'https://xprousa.com/collections/parts-by-bikes'];
$xproRoadster = ['X-PRO: Roadster 250 page', 'https://xprousa.com/products/free-shipping-x-pro-250-electronic-fuel-injection-street-motorcycle-with-6-speed-manual-transmission-electric-start-17-wheels-assembled-in-crate'];
$xproVader = ['X-PRO: Vader 125 page', 'https://xprousa.com/products/x-pro-125cc-vader-motorcycle-with-manual-transmission-electric-start-dual-headlights-big-12-wheels'];
$offroading = ['OffroadingPro: Hawk 250 article', 'https://offroadingpro.com/?p=3087'];
$ssrHome = ['SSR Motorsports: official site', 'https://www.ssrmotorsports.com/'];
$ssrAbout = ['SSR Motorsports: about us', 'https://www.ssrmotorsports.com/store/about_us.php'];
$keewayUs = ['Keeway America: about us', 'https://www.keewayamerica.com/about-us'];
$XNAME = 'X-PRO uses one trade name over more than one factory code. Read the code on the VIN plate before ordering.';

return [
    'taotao' => [
        'name' => 'TaoTao', 'aliases' => ['Tao Tao', 'Tao Motor', 'TaoTao USA', 'Tao Tao USA', 'Taotao Motor', 'Tao Motor Inc'],
        'pick' => 'TaoTao', 'region' => 'us',
        'importer' => 'Tao Motor Inc., Dallas, Texas',
        'factory' => 'Zhejiang Taotao Vehicles Co., Ltd. (Jinyun, Lishui, Zhejiang)',
        'site' => 'https://www.taomotor.com/',
        'parts' => 'easy',
        'parts_note' => 'The importer sends owners to Partskit, which has parts diagrams by model (Racer50, Blade 50, VIP, Pony 50, Quantum150, Lancer150, PMX150, EVO50, NewSpeed50). Generic GY6 sellers also carry parts. Three models were renamed, and their parts are still filed under the old names.',
        'vin_note' => 'A TaoTao VIN starts with **L9N**, the code of Zhejiang Taotao Vehicles in the NHTSA registry.',
        'summary' => 'TaoTao is the house brand of one factory, Zhejiang Taotao Vehicles (formerly Taotao Group), sold in the US by Tao Motor Inc. of Dallas. The same factory record also lists the makes Denago and Gotrax. **Renamed models:** Galaxy 150 is the old Lancer 150, Phoenix 150 is the old Quantum 150, and Pilot 150 is the old PMX 150 (Powermax). Parts diagrams still use the old names, so search parts under Lancer, Quantum or PMX. No page we read prints an engine code for any TaoTao model (Partskit only says "GY6-50" and "GY6-150"), so read the code on your own engine case before ordering engine parts.',
        'status' => 'confirmed', 'src' => [$taoHome, $taoContact, $taoParts, $partskit, $vTao],
        'models' => [
            $tt('Pony 50', 49, 'scooters/pony-50', 'confirmed', ['t' => '2.75-10 front and rear', 'sis' => 'Listed by the factory at NHTSA as Pony.']),
            $tt('Classic 50', 49, 'scooters/classic50', 'confirmed', ['t' => '2.75-10 front and rear', 'sis' => 'Listed by the factory at NHTSA as Classic.']),
            $tt('VIP', 49, 'scooters/vip', 'confirmed', ['aliases' => ['VIP 50'], 't' => '100/60-10, steel rims', 'sis' => 'Listed by the factory at NHTSA as VIP.']),
            $tt('New Speed 50', 50, 'scooters/newspeed50', 'confirmed', ['aliases' => ['NewSpeed50', 'NewSpeed 50'], 't' => '100/60-10, steel rims', 'sis' => 'Listed by the factory at NHTSA as New Speed.']),
            $tt('EVO 50', 49, 'scooters/evo50', 'confirmed', ['aliases' => ['EVO50'], 't' => '120/70-12 front and rear', 'sis' => 'Listed by the factory at NHTSA as EVO and EVO 50.']),
            $tt('Racer 50', 49, 'scooters/racer50', 'confirmed', ['aliases' => ['Racer50'], 'sis' => 'Listed by the factory at NHTSA as Racer and Racer 50. The page prints 80/90-17 front and 120/70-12 rear, which looks like a page error: read the tyre sidewall.']),
            $tt('Blade 50', 50, 'scooters/blade-50', 'confirmed', ['sis' => 'Listed by the factory at NHTSA as Blade.']),
            $tt('Galaxy 150', 149, 'scooters/lancer150', 'confirmed', ['aliases' => ['Lancer 150', 'Lancer150', 'Lancer', 'Galaxy'], 't' => '130/60-13 front and rear, alloy',
                'sis' => '**Renamed: this is the old Lancer 150.** The page address and the parts diagrams still say Lancer150, so search parts under Lancer. NHTSA lists both names.', 'more' => [$partskit, $vTao]]),
            $tt('Phoenix 150', 150, 'scooters/quantum150', 'confirmed', ['aliases' => ['Quantum 150', 'Quantum150', 'Quantum', 'Quantum Titan', 'Phoenix'], 't' => '130/60-13 front and rear',
                'sis' => '**Renamed: this is the old Quantum 150 (also called Titan).** Parts are filed under QUANTUM150. NHTSA lists Phoenix, Quantum150 and Quantum (Titan).', 'more' => [$partskit, $vTao]]),
            $tt('Pilot 150', 149.6, 'scooters/pmx150', 'confirmed', ['aliases' => ['PMX 150', 'PMX150', 'Powermax 150', 'Powermax', 'Pilot'], 't' => '120/70-12 front and rear',
                'sis' => '**Renamed: this is the old PMX 150 (Powermax).** Parts are filed under PMX150. NHTSA lists Pilot, Powermax (PMX) and Powermax 150.', 'more' => [$partskit, $vTao]]),
            $tt('Hellcat 125', 124, 'motorcycles/hellcat125', 'confirmed', ['style' => 'Small motorcycle, 4-speed manual, 12 inch wheels', 't' => '120/70-12 front and rear', 'sis' => 'Listed by the factory at NHTSA as Hellcat and Hellcat 125.']),
            $tt('Tank 200 EFI', 168.9, 'motorcycles/tank200', 'unverified', ['style' => 'Fuel injected', 't' => '120/70-12 front and rear',
                'sis' => 'Specs are from the Tao Motor page, which also calls it 175cc. The name is not in the TaoTao factory list at NHTSA, so the factory is not confirmed. Many factories register a model called Tank.']),
            $tt('Valiant 200 EFI', 168.9, 'motorcycles/valiant200', 'unverified', ['style' => 'Fuel injected', 't' => '110/80-14 front, 120/70-14 rear',
                'sis' => 'Specs are from the Tao Motor page. The name is not in the TaoTao factory list at NHTSA. Znen and EGL also register a model called Valiant, which proves nothing by itself.', 'more' => [$vTao, $vZnen]]),
            ...$names(['CY48 (A to E)', 'CY50 (A to E)', 'CY50-T3', 'CY125 (A to D)', 'CY150 (A to E)', 'ATM50-A', 'ATM50A1', 'ATM150-A'], 'confirmed',
                ['style' => 'Scooter (older factory code)', 'sis' => 'Factory model code in the NHTSA record. No engine code was found.', 'src' => [$vTao]]),
            ...$names(['Thunder', 'Paladin 150', 'Roman 150', 'Venus', 'Zummer', 'BWS50', 'Jet', 'Fastwind', 'Cruiser 50'], 'confirmed',
                ['style' => 'Scooter (older model name)', 'sis' => 'Older model name in the factory NHTSA record (Roman is also spelled Romen, Zummer also Zoomer). No specs or engine code were found.', 'src' => [$vTao]]),
        ],
    ],

    'vitacci' => [
        'name' => 'Vitacci', 'aliases' => ['Vitacci Motorcycles', 'Vitacci Motorcycles Inc', 'Pentora', 'Vitacci Pentora'],
        'pick' => 'Vitacci', 'region' => 'us',
        'importer' => 'Vitacci Motorcycles Inc., Carrollton, Texas',
        'factory' => 'Not confirmed (several factories)',
        'site' => 'https://www.vitacci.com/',
        'parts' => 'mixed',
        'parts_note' => 'We found no parts link on the Vitacci site, so parts come from dealers and generic sellers. Many product pages do print the engine code, which makes matching generic GY6 parts workable. Check the code on your own engine first.',
        'vin_note' => 'No fixed prefix: Vitacci buys from several factories. Model-name matches point to H0D (Taizhou Qianxin, Fengyuan), HL5 (Zhejiang Guangchuangxin, Chite), LEH (Zhejiang Riya) and L5Y (Znen), but none of those records names Vitacci. Read the first three VIN characters of your own unit.',
        'summary' => "Vitacci is a Texas importer with a large catalogue bought from several Chinese factories. It does not name them, and every factory link we have is only a model-name match in NHTSA records.\n**Pentora is not a brand.** It is the name of Vitacci's ATV (four-wheeler) line. The name Pentora is registered as a model name at two Chinese factories (Taizhou Qianxin, make Fengyuan, and Zhejiang Guangchuangxin, make Chite), and neither record names Vitacci. We found no scooter called Pentora, and NHTSA has no maker or make of that name. So if your machine says Pentora, look here under Vitacci, check whether it has four wheels, and read the first three VIN characters (H0D or HL5 would point to that factory family). Spec databases also list Pentora ATVs under a Mikilon label; we found no seller for those.\nTwo product pages carry evident copy errors (Zoma 49 and Intrepid 200) and are marked unverified.",
        'status' => 'unverified', 'src' => [$vitHome, $vQianxin, $vChite, $vRiya, $vZnen, $pentoraNhtsa, ...$pentoraDealers, ...$mikilon],
        'models' => [
            $vi('Milano 50', 50, 'scooters/milano-50', 'confirmed', ['engine' => '139QMB', 'platform' => 'gy6-50', 't' => '90/90-12 and 2.75-12']),
            $vi('Milano 150', 150, 'scooters/milano-150', 'confirmed', ['engine' => '157QMJ', 'platform' => 'gy6-150', 't' => '120/70-12 and 2.75-12']),
            $vi('Viper ST 50', 50, 'scooters/viper-st-50cc', 'confirmed', ['engine' => '1P39QMA', 'platform' => 'gy6-50', 't' => '3.50-10']),
            $vi('Focus ST 50', 50, 'scooters/focus-st-50cc', 'confirmed', ['engine' => '1P39QMA', 'platform' => 'gy6-50', 't' => '3.50-10']),
            $vi('Viper ST 150', 150, 'scooters/viper-st-150cc', 'confirmed', ['engine' => '1P57QMJ', 'platform' => 'gy6-150', 't' => '3.50-10']),
            $vi('Focus ST 150', 150, 'scooters/focus-st-150cc', 'confirmed', ['engine' => '1P57QMJ', 'platform' => 'gy6-150', 't' => '3.50-10']),
            $vi('Focus 150', 150, 'scooters/focus-150cc', 'confirmed', ['engine' => '1P57QMJ', 'platform' => 'gy6-150', 't' => '3.50-10']),
            $vi('Bullet 150', 150, 'motorscooter/bullet-150cc', 'confirmed', ['engine' => '1P57QMJ', 'platform' => 'gy6-150', 't' => '90/90-12 and 3.5-10']),
            $vi('Rocket 150', 150, 'motorscooter/rocket-150cc', 'confirmed', ['engine' => 'LK157QMJ', 'platform' => 'gy6-150', 't' => '130/70-12']),
            $vi('Roma 150', 150, 'motorscooter/roma-150cc', 'confirmed', ['engine' => 'LK157QMJ', 'platform' => 'gy6-150', 't' => '130/60-13', 'sis' => '"Roma" ' . $FQ]),
            $vi('Fighter 150', 149.6, 'scooters/fighter-150cc', 'confirmed', ['t' => '120/70-12 front, 130/70-12 rear', 'sis' => 'The page says only "GY6", with no engine code. "Fighter" ' . $FQ]),
            $vi('Fighter Pro 50', 50, 'scooters/fighter-pro-50cc', 'confirmed', ['t' => '120/70-12 front, 130/70-12 rear', 'sis' => 'The page says only "GY6", with no engine code. "Fighter" ' . $FQ]),
            $vi('Fighter Pro 150', 149.6, 'scooters/fighter-pro-150cc', 'confirmed', ['t' => '120/70-12 front, 130/70-12 rear', 'sis' => 'The page says only "GY6", with no engine code. "Fighter" ' . $FQ]),
            $vi('Zoma 49', 49, 'scooters/zoma-49cc', 'unverified', ['t' => '120/70-12', 'sis' => '**Page error:** the 49cc page prints the 150-class code 157QMJ, an evident copy mistake. Engine not confirmed: read the code on the engine case.']),
            $vi('Zoma 150', 150, 'scooters/zoma-150cc', 'unverified', ['t' => '120/70-12', 'sis' => 'No engine code on the page.']),
            $vi('Bahama 150', 150, 'scooters/bahama-150cc', 'confirmed', ['t' => '130/60-13', 'sis' => 'The page heading carries the code QT-12A.']),
            $vi('Valero 150', 150, 'scooters/valero-150cc', 'confirmed', ['t' => '130/60-13']),
            $vi('Tank Defender 150', 150, 'scooters/tank-defender-150cc', 'confirmed', ['t' => '120/70-12']),
            $vi('Spark 150', 150, 'scooters/spark-150cc', 'confirmed', ['t' => '80/90-14 and 90/90-14']),
            $vi('Challenger 49', 49, 'scooters/challenger-49cc', 'confirmed', ['t' => '3.50-12']),
            $vi('Challenger 150', 150, 'scooters/challenger-150cc', 'confirmed', ['t' => '3.50-12']),
            $vi('Solana 49', 49, 'scooters/solana-49cc', 'confirmed', ['t' => '3.00-10']),
            $vi('Denali 49', 49, 'scooters/denali-49cc', 'confirmed', ['t' => '3.00-10']),
            $vi('Viper 49', 49, 'scooters/viper-49cc', 'confirmed', ['t' => '3.00-10']),
            $vi('Bahama 49', 49, 'scooters/bahama-new-49cc', 'confirmed', ['t' => '3.00-10']),
            $vi('Focus 50', 50, 'scooters/focus-50cc', 'confirmed', ['t' => '3.00-10']),
            $vi('JOC 50', 49, 'scooters/joc-50cc', 'unverified', ['t' => '90/90-10, 10 inch alloy', 'sis' => 'Specs are from the Vitacci page. "JOC" is a Znen model name, but the Znen link is a name match only.']),
            $vi('Vogue 50', 49, 'scooters/vogue-50', 'unverified', ['t' => '90/90-10, 10 inch alloy', 'sis' => 'Specs are from the Vitacci page. "Vogue" is a Znen model name, but the Znen link is a name match only.']),
            $vi('Vogue 150', 150, 'scooters/vogue-150', 'unverified', ['t' => '90/90-10, 10 inch alloy', 'sis' => 'Specs are from the Vitacci page. "Vogue" is a Znen model name, but the Znen link is a name match only.']),
            $vi('Magnum 50', 50, 'scooters/magnum-50cc', 'confirmed', ['t' => '3.5-10']),
            $vi('Viper 150', 150, 'scooters/viper-150cc', 'confirmed', ['t' => '3.5-10']),
            $vi('Force 200 EFI', 168, 'scooters/force-200-efi', 'confirmed', ['engine' => 'LF161QMK', 'platform' => 'gy6-161', 't' => '120/70-12', 'sis' => '"Force" is also a Riya model name (name match only).']),
            $vi('Clash 200 EFI', 168, 'scooters/clash-200-efi', 'confirmed', ['engine' => 'LF161QMK', 'platform' => 'gy6-161', 't' => '80/90-14 and 90/90-14']),
            $vi('Champion 200 EFI', '', 'scooters/champion-200-efi', 'confirmed', ['engine' => '161QMK', 'platform' => 'gy6-161', 't' => '100/80-14 and 120/70-14', 'sis' => 'Sold as a 200.']),
            $vi('ZMAX 200 EFI', '', 'scooters/zmax-200-efi', 'confirmed', ['aliases' => ['Z-Max 200', 'Z Max 200 EFI'], 'engine' => 'JL1P61QMK-2', 'platform' => 'gy6-161', 't' => '130/60-13', 'sis' => 'Sold as a 200. "Z-Max" is also a Chite and Riya model name (name match only).']),
            $vi('Eagle 200', '', 'scooters/eagle-200', 'confirmed', ['engine' => '1P61QMK-A', 'platform' => 'gy6-161', 't' => '130/60-13', 'sis' => 'Sold as a 200.']),
            $vi('Jag 200', '', 'scooters/jag-200', 'confirmed', ['engine' => '1P61QMK-A', 'platform' => 'gy6-161', 't' => '3.50-10', 'sis' => 'Sold as a 200.']),
            $vi('Tank Pro Elite 200', '', 'scooters/tank-pro-elite-200', 'confirmed', ['engine' => '1P61QMK-A', 'platform' => 'gy6-161', 't' => '130/70-13', 'sis' => 'Sold as a 200.']),
            $vi('Razr 200', '', 'scooters/razr-200', 'confirmed', ['engine' => '1P61QMK', 'platform' => 'gy6-161', 't' => '3.50-10', 'sis' => 'Sold as a 200.']),
            $vi('Intrepid DLX 200', '', 'scooters/interpid-dlx-200', 'confirmed', ['engine' => '1P63QMK', 't' => '130/60-13', 'sis' => 'Sold as a 200. The 1P63QMK code is not one of the engine families in this guide, so no platform is set.']),
            $vi('Intrepid 200', '', 'scooters/intrepid-200', 'unverified', ['t' => '110/70-13 and 130/60-13', 'sis' => '**Page error likely:** the page prints 1P57QMJ, a 150-class code, on a scooter sold as a 200. Engine not confirmed: read the code on the engine case.']),
            $vi('Tank 200 EFI', '', 'scooters/tank-200-efi', 'unverified', ['t' => '130/70-13', 'sis' => 'Specs are from the Vitacci page; no engine code. Many factories register a model called Tank, so the factory is not confirmed.']),
            $vi('Tank Pro 200 EFI', '', 'scooters/tank-pro-200-efi-1', 'unverified', ['t' => '130/70-13', 'sis' => 'Specs are from the Vitacci page; no engine code. Many factories register a model called Tank, so the factory is not confirmed.']),
            $vi('Tank Sport 200 EFI', '', 'scooters/tank-sport-200-efi', 'unverified', ['t' => '130/70-13', 'sis' => 'Specs are from the Vitacci page; no engine code. Many factories register a model called Tank, so the factory is not confirmed.']),
            $vi('Tank 200 Pro EFI Deluxe', '', 'scooters/tank-200-pro-efi-deluxe', 'unverified', ['t' => '130/70-13', 'sis' => 'Specs are from the Vitacci page; no engine code. Many factories register a model called Tank, so the factory is not confirmed.']),
            $vi('Tank 200 (carburetor)', '', 'scooters/tank-200-carburetor', 'confirmed', ['t' => '130/60-13', 'sis' => 'Sold as a 200. No engine code on the page.']),
            $vi('Tank Pro X200', '', 'scooters/tank-pro-x200-carboretor', 'confirmed', ['t' => '130/60-13', 'sis' => 'Sold as a 200, carburetor. No engine code on the page.']),
            $vi('Tank Sport X200', '', 'scooters/tank-sport-x200-carboretor', 'confirmed', ['t' => '130/60-13', 'sis' => 'Sold as a 200, carburetor. No engine code on the page.']),
            $vi('Marshal X 200', '', 'scooters/marshal-x-200', 'confirmed', ['t' => '130/60-13', 'sis' => 'Sold as a 200. No engine code on the page.']),
            $vi('Titano 300 EFI', 300, 'scooters/titano-300-cc-efi', 'confirmed', ['t' => '120/70-14 and 140/60-13']),
            $vi('Falcon 200', 200, 'motorscooter/falcon-200cc', 'confirmed', ['t' => '110/70-17 and 120/70-14']),
            $vi('Falcon 250', 250, 'motorscooter/falcon-250cc', 'confirmed', ['t' => '110/70-17 and 140/70-14']),
            $vi('Vader 125', 125, 'motorcycles/vader-125cc-manual', 'unverified', ['style' => 'Small motorcycle, manual, 12 inch wheels', 'engine' => '154FMI-3', 'platform' => 'horizontal', 't' => '120/70-12 and 130/70-12',
                'sis' => 'Engine code is as printed by Vitacci. It has the same trade name and tyre sizes as the X-PRO and Venom Vader (Baodiao BD125-10), but it is not proven to be the same bike.']),
            $vi('GTX 250 EFI', 250, 'motorcycles/gtx-250-efi', 'confirmed', ['style' => 'Street motorcycle, 17 inch wheels', 'engine' => 'ZS165FMM-L', 't' => '110/70-17 and 140/70-17', 'sis' => '"GTX" ' . $FQ]),
            $vi('Titan 250 EFI', 250, 'motorcycles/titan-250-efi', 'confirmed', ['style' => 'Street motorcycle, 17 inch wheels', 'engine' => 'ZS165FMM-L', 't' => '110/70-17 and 140/70-17', 'sis' => '"Titan" ' . $FQ]),
            $vi('XCross Road 300 EFI', 300, 'motorcycles/xcross-road-300-efi', 'confirmed', ['style' => 'Dual sport / adventure, 19 and 18 inch wheels', 'engine' => 'ZS177FMN', 't' => '90/90-19 and 120/90-18']),
            $vi('Matias 250 EFI', 250, 'motorcycles/matias-250cc-efi', 'confirmed', ['style' => 'Street motorcycle, 17 inch wheels', 't' => '110/70-17 and 140/70-17']),
            $vi('XMT 250 EFI', 250, 'motorcycles/xmt-250-efi', 'confirmed', ['style' => 'Street motorcycle, 17 inch wheels', 't' => '110/70-17 and 140/70-17']),
            $vi('Ostin 250', 250, 'motorcycles/ostin-250', 'confirmed', ['style' => 'Motorcycle', 't' => '2.75-18 and 3.00-18']),
            $vi('Majestic 250', 250, 'motorcycles/majestic-250', 'confirmed', ['style' => 'Motorcycle', 't' => '90/80-17 and 110/80-17']),
            $vi('GTT 250', 250, 'motorcycles/gtt-250', 'confirmed', ['style' => 'Motorcycle']),
            $vi('GTO', 250, 'motorcycles/gto', 'confirmed', ['style' => 'Motorcycle', 't' => '110/70-17 and 150/70-17']),
            $vi('Pentora Sport 150 (ATV)', 150, 'atvs-1/pentora-sport-150cc', 'confirmed', ['style' => 'ATV (four-wheeler)', 'engine' => '157QMJ-B2', 'sis' => $ATV]),
            $vi('Pentora Sport 125 (ATV)', 125, 'atvs-1/pentora-sport-125', 'confirmed', ['style' => 'ATV (four-wheeler)', 'engine' => 'ZS154FMI', 'sis' => $ATV]),
            $vi('Pentora iRide 125 (ATV)', 125, 'atvs-1/pentora-iride-125cc', 'confirmed', ['style' => 'ATV (four-wheeler)', 'engine' => 'ZS154FMI-5', 'sis' => $ATV]),
            $vi('Pentora Hunter 200 EFI (ATV)', '', 'atvs-1/pentora-hunter-200-efi', 'confirmed', ['style' => 'ATV (four-wheeler)', 'engine' => 'JN1P63QMK', 'sis' => $ATV]),
            $vi('Pentora UT 200 EFI (ATV)', '', 'atvs-1/pentora-ut-200-efi', 'confirmed', ['style' => 'ATV (four-wheeler)', 'engine' => '1P63QMK-2D', 'sis' => $ATV]),
            $vi('Pentora Sport 250 manual (ATV)', 250, 'atvs-1/pentora-sport-250cc-manual-clutch', 'confirmed', ['style' => 'ATV (four-wheeler)', 'engine' => 'LC166FMM', 'sis' => $ATV]),
            $m('Pentora Sport 200 EFI (ATV)', '', 'confirmed', ['style' => 'ATV (four-wheeler)', 'sis' => $ATV . ' Listed in the Vitacci ATV category; its page was not read, so no engine code.', 'src' => [$vitHome]]),
        ],
    ],

    'ice-bear' => [
        'name' => 'Ice Bear', 'aliases' => ['IceBear', 'Icebear Inc', 'Ice Bear ATV', 'Daix', 'Huzhou Daixi'],
        'pick' => 'Ice Bear', 'region' => 'us',
        'importer' => 'Icebear Inc., Fontana, California',
        'factory' => 'Huzhou Daixi Zhenhua Technology Trade Co. Ltd. (Zhejiang)',
        'site' => 'https://www.icebearatv.com/',
        'parts' => 'mixed',
        'parts_note' => 'Ice Bear has its own parts page on its site, and Venom Motorsports also stocks parts for PMZ and PST coded units. Order by the factory code (PMZ, PST or PBZ plus numbers) on the VIN plate. How complete the importer parts page is was not checked.',
        'vin_note' => 'An Ice Bear VIN starts with **L37**, the code of Huzhou Daixi Zhenhua in the NHTSA registry.',
        'summary' => 'Ice Bear is a California importer whose own model codes (PMZ scooters, PST trikes, PBZ small motorcycles) are registered by one factory, Huzhou Daixi Zhenhua, which also uses the makes Daix and Malon. That match is exact for the 50, 125 and 150 codes in the factory record, which was last updated in 2015; the newer 200 and 300 codes are not in it. Ice Bear pages do not print engine codes, so read the code on your engine case before ordering engine parts.',
        'status' => 'confirmed', 'src' => [$iceHome, $iceScoot, $iceContact, $vDaixi],
        'models' => [
            $ice('Vision 50', 50, 'PMZ50-17', $IN, ['t' => '120/70-12, alloy']),
            $ice('Rocket R2', 50, 'PMZ50-4', 'Code as given by Ice Bear. The factory NHTSA record has PMZ50-4J.'),
            $ice('Bella', 50, 'PMZ50-5', $INOT),
            $ice('Eon', 50, 'PMZ50-6', $INOT),
            $ice('Cali', 50, 'PMZ50-2', $INOT),
            $ice('Jax', 50, 'PMZ50-3', $INOT),
            $ice('F3', 150, 'PMZ150-3', $INOT),
            $ice('Hawkeye', 150, 'PMZ150-3C', $IN),
            $ice('Vision 150', 150, 'PMZ150-17', $IN, ['t' => '120/70-12, alloy']),
            $ice('Flash', 150, 'PMZ150-4', $INOT),
            $ice('Classic', 150, 'PMZ150-16', $INOT),
            $ice('Aldo', 150, 'PMZ150-11', $IN . ' The page states 12 inch alloy wheels.'),
            $ice('Clash', 150, 'PMZ150-2', $INOT),
            $ice('Vlad', 200, 'PMZ200-V', $INOT),
            $ice('Warrior 200', 200, 'PMZ200-1', $INOT),
            $ice('SHDW', 200, 'PMZ200-S', $INOT),
            $ice('R9', 200, 'PMZ200-R9', $INOT),
            $ice('F4', 200, 'PMZ200-F4', $INOT),
            $ice('T26', 200, 'PMZ200-2', $INOT),
            $ice('Defender', 300, 'PMZ300-T15', $INOT),
            $ice('Maddog 50', 50, 'PMZ50-19, PMZ50-21 or PMZ50-22 (generations 1 to 3)', $IN . ' Venom sells it under the same codes.', ['style' => 'Ruckus-style scooter', 'aliases' => ['Mad Dog 50'], 'src' => [$iceHome, $vDaixi]]),
            $ice('Maddog 150', 150, 'PMZ150-19, PMZ150-21 or PMZ150-22 (generations 1 to 3)', $IN . ' Venom sells it under the same codes.', ['style' => 'Ruckus-style scooter', 'aliases' => ['Mad Dog 150'], 'src' => [$iceHome, $vDaixi]]),
            $ice('Fuerza 125', 125, 'PMZ125-1', $IN, ['style' => 'Small motorcycle', 'src' => [$iceHome, $vDaixi]]),
            $ice('Rogue 125', 125, 'PMZ125-1EN', 'Code as given by Ice Bear. The factory NHTSA record has PMZ125-1.', ['style' => 'Small motorcycle', 'src' => [$iceHome, $vDaixi]]),
            $ice('Champion LX 125', 125, 'PBZ125-2P', 'Code as given by Ice Bear. The factory NHTSA record has PBZ125-2.', ['style' => 'Small motorcycle', 'src' => [$iceHome, $vDaixi]]),
            $ice('Leo 125', 125, 'PBZ125-3', $IN, ['style' => 'Small motorcycle', 'src' => [$iceHome, $vDaixi]]),
            $ice('Menace 50', 50, 'PMZ50-Z1', $INOT, ['style' => 'Motorcycle-style', 'src' => [$iceHome, $vDaixi]]),
            $ice('Menace 200', 200, 'PMZ200-Z1', $INOT, ['style' => 'Motorcycle-style', 'src' => [$iceHome, $vDaixi]]),
            $ice('Maddog Trike', '', 'PST50-19N (50) and PST150-19N (150)', $TRIKE, ['style' => 'Three-wheel scooter, 50 and 150', 'src' => [$iceHome, $vDaixi]]),
            $ice('Trifecta', '', 'PST50-2 (50) and PST150-2 (150)', $TRIKE, ['style' => 'Three-wheel scooter, 50 and 150', 'src' => [$iceHome, $vDaixi]]),
            $ice('Q6', '', 'PST50-17 (50) and PST150-17 (150)', $TRIKE, ['style' => 'Three-wheel scooter, 50 and 150', 'src' => [$iceHome, $vDaixi]]),
            $ice('Mojo Z', '', 'PST50-1Z (50) and PST150-9Z (150)', $TRIKE, ['style' => 'Three-wheel scooter, 50 and 150', 'src' => [$iceHome, $vDaixi]]),
        ],
    ],

    'wolf' => [
        'name' => 'Wolf Brand Scooters', 'aliases' => ['Wolf', 'Wolf Brand', 'Wolf Scooters', 'Wolf Brand Scooter'],
        'pick' => 'Wolf Brand Scooters', 'region' => 'us',
        'importer' => 'Legal name not stated on the site. Its parts arm, Quality Scooter Parts, is in Clearwater, Florida',
        'factory' => 'Not confirmed (Znen by name match; Chongqing Andes for the Striker)',
        'site' => 'https://wolfbrandscooters.com/',
        'parts' => 'easy',
        'parts_note' => 'Wolf runs its own parts site, Quality Scooter Parts, organised by Wolf model. It labels the engines QMB139 (50cc) and GY6-157QMJ (150cc). It also has a 49.6cc two-stroke category for older models, so a Wolf 50 is not automatically a QMB139: check the engine.',
        'vin_note' => 'Expected **L5Y** (Taizhou Zhongneng, Znen) on most models, but that rests on a name match. The Striker is registered under make WOLF by Chongqing Andes, prefix **LKX**. Read your own VIN to be sure.',
        'summary' => 'Wolf Brand Scooters is a Florida-based scooter brand with its own parts site, which makes it one of the easier brands to keep running. Ten Wolf model names (Islander, Blaze, Lucky, Rugby, RX, Jet Classic, V-50, V-150, V11, V12) sit in the Znen factory list at NHTSA, but the record does not name Wolf, so the Znen link is a strong name match and not proof. One link is confirmed: Chongqing Andes registers the make WOLF with a model called Striker. The engine labels below are parts-site family labels for each model, not codes read off an engine.',
        'status' => 'unverified', 'src' => [$wolfHome, $qsp, $vZnen, $vAndes],
        'models' => [
            $wolf('Islander 50', 49.6, 'wolf-islander-50cc-scooter', $W50 + ['t' => '3.5-10 front and rear', 'belt' => '669-18-30', 'sis' => $WSPEC . ' "Islander" is in the Znen list (name match).']),
            $wolf('RX-50', 49.6, 'wolf-rx-50-50cc-scooter', $W50 + ['aliases' => ['RX 50', 'RX50'], 't' => '3.5-10 front and rear', 'belt' => '669-18-30', 'sis' => $WSPEC . ' "RX" is in the Znen list (name match).']),
            $wolf('Jet 50', 49.6, 'wolf-jet-50cc-scooter', ['t' => '3.5-10 front and rear', 'belt' => '669-18-30', 'sis' => $WSPEC . ' "Jet Classic" is in the Znen list (name match). No engine label on its parts page.']),
            $wolf('Jet II 150', 149.6, 'wolf-jet-ii-150cc-scooter', $W150 + ['aliases' => ['Jet 2 150', 'Jet II'], 't' => '3.5-10 front and rear', 'sis' => $WSPEC . ' it has the same body dimensions as the Jet 50.']),
            $wolf('Lucky 50', 49.6, 'wolf-lucky-50cc-scooter', $W50 + ['t' => '3.5-10 front and rear', 'belt' => '669-18-30', 'sis' => $WSPEC . ' "Lucky" is in the Znen list (name match).']),
            $wolf('Lucky II 150', 149.6, 'wolf-lucky-ii-150cc-scooter', $W150 + ['aliases' => ['Lucky 2 150', 'Lucky II'], 't' => '3.5-10 front and rear', 'belt' => '743-20-30', 'sis' => $WSPEC . ' "Lucky" is in the Znen list (name match).']),
            $wolf('Blaze 50', 49.6, 'wolf-blaze-50cc-scooter', $W50 + ['t' => '120/70-12 front and rear', 'belt' => '729-17.5-30', 'sis' => $WSPEC . ' "Blaze" is in the Znen list (name match).']),
            $wolf('Blaze II 150', 149.6, 'wolf-blaze-ii-150cc-scooter', $W150 + ['aliases' => ['Blaze 2 150', 'Blaze II'], 't' => '120/70-12 front and rear', 'belt' => '835-20-30', 'sis' => $WSPEC . ' "Blaze" is in the Znen list (name match).']),
            $wolf('Rugby 50', 49.6, 'wolf-rugby-50cc-scooter', ['t' => '120/70-12 front and rear (disc brakes both ends)', 'belt' => '729-17.5-30', 'sis' => $WSPEC . ' "Rugby" is in the Znen list (name match). No engine label on its parts page.']),
            $wolf('Rugby II 150', 149.6, 'wolf-rugby-ii-150cc-scooter', ['aliases' => ['Rugby 2 150', 'Rugby II'], 't' => '120/70-12 front and rear', 'belt' => '835-20-30', 'sis' => $WSPEC . ' "Rugby" is in the Znen list (name match). No engine label on its parts page.']),
            $wolf('EX-150', 149.6, 'wolf-ex-150-150cc-scooter', $W150 + ['aliases' => ['EX 150', 'EX150'], 't' => '130/60-13 front and rear', 'belt' => '835-20-30', 'sis' => $WSPEC . ' no factory match was found.']),
            $wolf('V12 200i', 168.9, 'v12-200i', ['t' => '90/90-14 front, 100/80-14 rear', 'belt' => '835-20-30', 'sis' => $WSPEC . ' "V12" is in the Znen list (name match). No engine code found.']),
            $m('V300i', 275.6, 'unverified', ['style' => 'ABS', 'belt' => 'Gates 988', 'sis' => $WSPEC . ' "V300I" is a model name in the Riya factory family, which is not proof. Rear tyre printed 150/70-13; the front size on the page is a typo, so read the sidewall. No engine code found.',
                'src' => [['Wolf: V300i page', 'https://wolfbrandscooters.com/scooters/v300i/'], $vRiya]]),
            $m('Striker 125', 125, 'confirmed', ['sis' => 'Chongqing Andes registers the make WOLF with the model Striker (VIN prefix LKX). The parts site has a Striker 125 category labelled only "GY6 (125cc)", with no engine code.', 'src' => [$qsp, $vAndes]]),
            ...$names(['W1 / M1', 'V50 / R1', 'V150', 'CF50 / M2', 'Cobra', 'Phantom', 'R2', 'R3 Retro', 'R150', 'Z150'], 'confirmed',
                ['style' => 'Older model line', 'sis' => 'Older Wolf line with its own category on the parts site. Only the name is confirmed: no specs or engine code were read. One older category is a 49.6cc two-stroke, and there is a water-cooled 250 category.', 'src' => [$qsp]]),
        ],
    ],

    'lance' => [
        'name' => 'Lance Powersports', 'aliases' => ['Lance', 'Lance Powersports Inc', 'Lance Scooters'],
        'pick' => 'Lance', 'region' => 'us',
        'importer' => 'Lance Powersports Inc. (address not found). Its sister company Alliance Powersports distributes SYM',
        'factory' => 'Sanyang Motor (SYM), Taiwan, for the current range',
        'site' => 'https://lancepowersports.com/',
        'parts' => 'mixed',
        'parts_note' => 'Lance has a parts portal, but it needs a dealer login, so owners order through a Lance dealer.',
        'vin_note' => 'Current Lance scooters start with **RFG**, the code of Sanyang Motor (SYM, Taiwan). A separate make called LANCE (Italia Classic 150) is registered under **LE8** (Guangzhou Huaye, ex Panyu Huanan).',
        'summary' => 'The newer Lance models are SYM scooters from Taiwan, not Chinese ones: the SYM record at NHTSA lists the make Lance with Cali Classic, Havana, PCH, Cabo and Soho, and files them as the SYM Fiddle II and Fiddle III 200i. That part is confirmed by NHTSA. Older Lance models are said to have come from Znen in China, but that link is **unverified**: it rests on a single Wikipedia article. A make called LANCE with an Italia Classic 150 is also registered by a Guangzhou factory, and nothing else we read ties it to Lance Powersports. No engine codes were found.',
        'status' => 'confirmed', 'src' => [$lanceHome, $vSym, $vHuanan, $znenWiki],
        'models' => [
            $m('Cali Classic 50', 50, 'confirmed', ['style' => 'Retro scooter', 'sis' => $FIDDLE, 'src' => $lance]),
            $m('Cali Classic 200i', 169, 'confirmed', ['style' => 'Retro scooter', 'sis' => $FIDDLE . ' Sold as a 200i.', 'src' => $lance]),
            $m('Havana Classic 50', 50, 'confirmed', ['style' => 'Retro scooter', 'sis' => $FIDDLE, 'src' => $lance]),
            $m('Havana Classic 200i', 169, 'confirmed', ['style' => 'Retro scooter', 'sis' => $FIDDLE . ' Sold as a 200i.', 'src' => $lance]),
            $m('PCH 50', 50, 'confirmed', ['style' => 'Sport scooter', 'sis' => $FIDDLE, 'src' => $lance]),
            $m('PCH 200i', 169, 'confirmed', ['style' => 'Sport scooter', 'sis' => $FIDDLE . ' Sold as a 200i.', 'src' => $lance]),
            $m('PCH 50 Delivery', 50, 'confirmed', ['style' => 'Sport scooter, delivery version', 'sis' => $FIDDLE, 'src' => $lance]),
            $m('Cabo 50', 50, 'confirmed', ['sis' => $FIDDLE . ' NHTSA spells one entry "Carbo".', 'src' => $lance]),
            $m('Cabo 200i', 169, 'confirmed', ['sis' => $FIDDLE . ' Sold as a 200i. NHTSA spells one entry "Carbo".', 'src' => $lance]),
            $m('Soho 50', 50, 'confirmed', ['sis' => 'Listed by SYM at NHTSA with its 50cc Lance group.', 'src' => [$vSym]]),
            $m('Italia Classic 150', 150, 'unverified', ['sis' => 'Registered under a make called LANCE by Guangzhou Huaye (ex Panyu Huanan Motors), VIN prefix LE8. Nothing else we read ties that record to Lance Powersports: make-name match only.', 'src' => [$vHuanan]]),
            $m('Vintage', '', 'unverified', ['aliases' => ['Lance Vintage', 'Vintage 50', 'Vintage 150'], 'style' => 'Retro scooter, Honda Joker type, sold as 50 and 150',
                'sis' => 'Older model. Said to be the Znen ZN50QT-E / ZN150T-E "Artemis", also sold as the BMS Heritage and the Flyscooters Il Bello. This rests on Wikipedia alone.', 't' => '3.50-10', 'src' => [$znenWiki]]),
        ],
    ],

    'bms' => [
        'name' => 'BMS Motorsports', 'aliases' => ['BMS', 'BMS Motor', 'BMS Motorsports Inc'],
        'pick' => 'BMS', 'region' => 'us',
        'importer' => 'BMS Motorsports, Inc., Riverside, California (parts department in City of Industry, California)',
        'factory' => 'Taizhou Zhongneng (Znen) for the scooters',
        'site' => 'https://www.bmsmotor.com',
        'parts' => 'easy',
        'parts_note' => 'BMS runs an official parts store, BMS Motor Parts, with diagrams for each model.',
        'vin_note' => 'BMS scooters start with **L5Y**, the code of Taizhou Zhongneng (Znen). BMS motorcycles and other vehicles come from Chongqing D-Chamwin (ex Chongqing Yinxiang), a different factory.',
        'summary' => 'BMS is a California importer whose scooters are built by Znen: the Znen record at NHTSA names BMS and twelve BMS model names. Its motorcycles (Bi-Metro, Pro X-200, Stallion 600) come from a different factory, Chongqing D-Chamwin. A few scooter names on the BMS parts store are not in the Znen list, so their factory is not confirmed. BMS pages say "GY6" on some models but print no engine code, so read the code on your engine case.',
        'status' => 'confirmed', 'src' => [$bmsHome, $bmsParts, $vZnen, $vChamwin],
        'models' => [
            $bms('Heritage 150', 149, 'heritage-150-2-tone', 'unverified', ['style' => 'Retro scooter, Honda Joker type (one-tone and two-tone)', 't' => '3.5-10 front and rear',
                'sis' => 'Built by Znen: "Heritage" is in the Znen record, which names BMS. Wikipedia alone says it is the ZN150T-E family, shared with the Flyscooters Il Bello and Lance Vintage; that code is unverified.']),
            $bms('Chelsea 150', 149, 'chelsea-150', 'confirmed', ['style' => 'Retro scooter', 't' => '3.5-10 front and rear', 'sis' => 'Znen model name "Chelsea".']),
            $bms('Prestige 150', 149, 'prestige-150', 'confirmed', ['style' => 'Scooter', 't' => '130/60-13 front and rear', 'sis' => 'Znen model name "Prestige". The page says "GY6" with no engine code.']),
            $bms('Cavalier 150', 149, 'cavalier-150', 'confirmed', ['style' => 'Low single-seat scooter', 't' => '130/60-13 front and rear', 'sis' => 'Znen model name "Cavalier".']),
            $bms('Solano 50', 49, 'solano-50cc', 'unverified', ['style' => 'Retro single-seat scooter, 12 inch wheels', 'sis' => 'Not in the Znen list, so the factory is not confirmed. The page says "GY6" with no engine code.']),
            ...$names(['Palazzo 150' => 150, 'Premier 150' => 150, 'Kerrigan 150' => 150, 'The Legend 150' => 150, 'Astro 150' => 150, 'BeMine 50' => 50, 'BeMine 150' => 150, 'Tuscan 50' => 50, 'Roman 50' => 50, 'Roman 150' => 150], 'confirmed',
                ['sis' => 'A Znen model name in the factory record, which names BMS. Size is from the model name; no specs or engine code were read.', 'src' => [$bmsParts, $vZnen]]),
            ...$names(['Federal 50' => 50, 'Grand Prix 150' => 150, 'Apache 150' => 150, 'Patriot 150' => 150, 'Pathfinder 150' => 150, 'Pathfinder 200' => 200, 'TBX 150' => 150, 'TBX 260' => 260], 'unverified',
                ['sis' => 'On the BMS parts store but not in the Znen list, so the factory is not confirmed. Size is from the model name.', 'src' => [$bmsParts]]),
            ...$names(['Bi-Metro XLT 110' => 110, 'Cougar XLT 125' => 125, 'Pro X-200' => 200, 'Stallion 600' => 600], 'confirmed',
                ['style' => 'Not a scooter', 'sis' => 'Registered under make BMS by Chongqing D-Chamwin (ex Chongqing Yinxiang). Size is from the model name.', 'src' => [$vChamwin]]),
        ],
    ],

    'amigo' => [
        'name' => 'Amigo Motorsports', 'aliases' => ['Amigo', 'Amigo Motorsports Inc', 'Amigo Motors', 'Amigo Scooters'],
        'pick' => 'Amigo', 'region' => 'us',
        'importer' => 'Amigo Motorsports Inc, Commerce, California, with a branch in Doral, Florida (Miami area)',
        'factory' => 'Not confirmed',
        'site' => 'https://www.amigomotorsports.com/',
        'parts' => 'unknown',
        'parts_note' => 'The site does not say where owners buy parts; it only mentions after-sale support through dealers. Ask the selling dealer, and match generic parts by the code on the engine case.',
        'vin_note' => 'Not confirmed. Name matches point to **LFE** (Zhejiang Senling) for Avenza and Magari, and **LE8** (Guangzhou Huaye) for the older Madass and Badass 125. Read your own VIN.',
        'summary' => 'Amigo Motorsports imports scooters from California and has a Miami-area branch in Doral. Its factory is not confirmed. Both leads are name matches only: Zhejiang Senling lists the model names Avenza and Magari, and a Guangzhou factory registers a make called "Amigo Motors" (Madass 125, Badass 125) that is not shown to be the same company. No engine codes were found for any Amigo model.',
        'status' => 'unverified', 'src' => [$amigoHome, $vSenling, $vHuanan],
        'models' => [
            $m('Avenza 50', 49.6, 'unverified', ['t' => '3.5-10 front and rear', 'sis' => '"Avenza" is in the Zhejiang Senling list (VIN prefix LFE): factory by name match only.', 'src' => [['Amigo: Avenza 50 page', 'https://amigomotorsports.com/avenza-50'], $vSenling]]),
            $m('Avenza 200', 200, 'unverified', ['sis' => '"Avenza" is in the Zhejiang Senling list (VIN prefix LFE): factory by name match only.', 'src' => [$amigoHome, $vSenling]]),
            $m('Magari 50', 50, 'unverified', ['sis' => '"Magari" is in the Zhejiang Senling list (VIN prefix LFE): factory by name match only.', 'src' => [$amigoHome, $vSenling]]),
            ...$names(['SS 50' => 50, 'SS 200' => 200, 'Phenom 50' => 50, 'Phenom 200' => 200, 'Jax Sport DLX 200' => 200, 'Storm 300' => 300, 'Beemer 50' => 50], 'unverified',
                ['sis' => 'On the Amigo site. Size is from the model name. Factory and engine not found.', 'src' => [$amigoHome]]),
            ...$names(['Il Bello 50' => 50, 'Il Bello 150' => 150, 'Il Bello 200' => 200], 'unverified',
                ['sis' => 'On the Amigo site. Size is from the model name. Factory and engine not found. "Il Bello" was also a Flyscooters (Znen) name and "Bella" is in the Senling list; neither is proof.', 'src' => [$amigoHome]]),
            $m('GTO 50', 49.6, 'confirmed', ['t' => '3.5-10 front and rear', 'sis' => 'Specs are from the Amigo page. Factory not found.', 'src' => [['Amigo: GTO page', 'https://amigomotorsports.com/gto/']]]),
            $m('GTO 150', 150, 'confirmed', ['sis' => 'Specs are from the Amigo page. Factory not found.', 'src' => [['Amigo: GTO page', 'https://amigomotorsports.com/gto/']]]),
            ...$names(['Madass 125' => 125, 'Badass 125' => 125], 'unverified',
                ['style' => 'Naked mini motorcycle, Sachs MadAss type (older)', 'sis' => 'Registered under a make called "Amigo Motors" by Guangzhou Huaye (ex Panyu Huanan), VIN prefix LE8. Not shown to be Amigo Motorsports Inc: make-name match only.', 'src' => [$vHuanan]]),
        ],
    ],

    'bintelli' => [
        'name' => 'Bintelli', 'aliases' => ['Bintelli LLC', 'Bintelli Scooters', 'citEcar'],
        'pick' => 'Bintelli', 'region' => 'us',
        'importer' => 'Bintelli LLC (formerly citEcar LLC), Charleston / Ladson, South Carolina',
        'factory' => 'Not confirmed',
        'site' => 'https://bintelli.com/',
        'parts' => 'unknown',
        'parts_note' => 'We found no parts page on the Bintelli site. Ask a Bintelli dealer, and match generic parts by the code on the engine case.',
        'vin_note' => 'Bintelli is itself registered at NHTSA: **4B9** followed by 027 for motorcycles, and **7R3** for low-speed vehicles. The Chinese factory behind the scooters is not confirmed.',
        'summary' => 'Bintelli is a South Carolina company now led by golf carts and low-speed vehicles; its moped pages are still online. The factory behind the scooters is not confirmed. The Beast 150 page prints the engine code JJ157QMJ. The JJ prefix looks like the code style of Zhejiang Jiajue, but the Jiajue record does not name Bintelli, so that is an inference from the code only.',
        'status' => 'unverified', 'src' => [$vBintelli, $binMopeds, $vJiajue],
        'models' => [
            $m('Beast 150cc', 150, 'confirmed', ['engine' => 'JJ157QMJ', 'platform' => 'gy6-150', 't' => '120/70-12 front and rear', 'sis' => 'Engine code as printed by Bintelli. Factory not found.',
                'src' => [['Bintelli: Beast page', 'https://www.bintelli.com/mopeds/beast-motor-scooter/'], $binMopeds]]),
            $m('Beast 49cc', 49, 'confirmed', ['t' => '120/70-12 front and rear', 'sis' => 'No engine code found for the 49cc version. Factory not found.', 'src' => [['Bintelli: Beast page', 'https://www.bintelli.com/mopeds/beast-motor-scooter/'], $binMopeds]]),
            $m('Scorch', '', 'confirmed', ['aliases' => ['Scorch 49cc', 'Scorch 150cc'], 'style' => 'Sport scooter, two-up, sold as 49 and 150', 't' => '120/70-12 front and rear', 'sis' => 'No engine code found. Factory not found.', 'src' => [['Bintelli: Scorch page', 'https://www.bintelli.com/mopeds/scorch/']]]),
            $m('Flash', '', 'confirmed', ['aliases' => ['Flash 49cc', 'Flash 150cc'], 'style' => 'Sold as 49 and 150', 't' => '3.50-10 front and rear', 'sis' => 'No engine code found. Factory not found.', 'src' => [['Bintelli: Flash page', 'https://www.bintelli.com/mopeds/flash/']]]),
            ...$names(['Sprint', 'Escape'], 'unverified', ['sis' => 'Named on the Bintelli mopeds page. No specs were read.', 'src' => [$binMopeds]]),
        ],
    ],

    'venom' => [
        'name' => 'Venom Motorsports', 'aliases' => ['Venom', 'Venom Motorsports USA', 'Venom Motorsports Inc'],
        'pick' => 'Venom', 'region' => 'us',
        'importer' => 'Venom Motorsports Inc., Anaheim, California',
        'factory' => 'Ningbo Dongfang Lingyun and Jiangsu Baodiao (by VIN prefix)',
        'site' => 'https://www.venommotorsportsusa.com/',
        'parts' => 'easy',
        'parts_note' => 'Venom has its own parts collections for each model, and it splits them by VIN prefix. Pick the collection that matches your VIN, not just the model name.',
        'vin_note' => '**LXD** = Ningbo Dongfang Lingyun (DF model codes). **L2B** = Jiangsu Baodiao (BD model codes). The same Venom model name can carry either prefix.',
        'summary' => '**The same Venom model name can come from different factories.** The X20 and the X22 125 each exist as a Baodiao bike (VIN L2B, BD codes) and as a Dongfang bike (VIN LXD, DF codes), and the parts differ. So order by the VIN prefix and the factory code on the VIN plate, never by the trade name. Venom also resells Lifan models and Ice Bear coded units such as the Maddog. Several BD bikes are shared with X-PRO. Factories for the X22RR, X22GT, X19, Ghost and Reckless were not found.',
        'status' => 'confirmed', 'src' => [$venomAbout, $venomParts, $vDongfang, $vBaodiao],
        'models' => [
            $m('X22R', 250, 'confirmed', ['style' => 'Ninja-style sport motorcycle, 5-speed', 'code' => 'DF250RTS', 't' => '110/60-17 and 140/60-17 (from the parts collection)', 'sis' => 'Built by Ningbo Dongfang Lingyun (VIN LXD).',
                'src' => [['Venom: X22R page', 'https://www.venommotorsportsusa.com/products/venom-x22r-250cc-motorcycle-df250rts'], $vDongfang]]),
            $m('X22RR EFI', 250, 'unverified', ['style' => 'Ninja-style sport motorcycle, 6-speed, fuel injected', 'sis' => 'Factory not found. One marketplace listing ties it to the Boom BD250-16; that is not confirmed.',
                'src' => [['Venom: X22RR EFI page', 'https://venommotorsportsusa.com/products/venom-x22rr-efi-250cc-double-r-motorcycle']]]),
            $m('X22 125', 125, 'confirmed', ['style' => 'Ninja-style sport motorcycle, 4-speed', 'sis' => '**Two different bikes under one name.** VIN L2B: Baodiao BD125-11, the same as the X-PRO 125 Ninja (MC-N021). VIN LXD: Dongfang DF125RTS / DF125RTR. Order parts by VIN prefix.', 'src' => [$venomParts, $xproParts]]),
            $m('X20', 125, 'confirmed', ['aliases' => ['Vader 125', 'X20 Vader', 'Venom Vader'], 'style' => 'Grom-style small motorcycle, 4-speed', 't' => '120/70-12 and 130/70-12',
                'sis' => '**Two different bikes under one name.** VIN L2B: Baodiao BD125-10, the same as the X-PRO Vader 125 (MC-N020). VIN LXD: a Dongfang DF125RTR version also sold as the X20. Order parts by VIN prefix.', 'src' => [$venomX20, $xproVader]]),
            $m('X21RS', 125, 'unverified', ['style' => 'Grom-style small motorcycle', 'code' => 'BD125-8', 'sis' => 'Code from the Venom parts collection; not cross-checked.', 'src' => [$venomX20]]),
            $m('X18 / X18R', '', 'confirmed', ['aliases' => ['X18', 'X18R'], 'style' => 'Mini sport motorcycle, automatic, sold as 50 and 200', 't' => '120/70-12 and 130/70-12 (X18R parts collection)', 'sis' => 'Dongfang codes DF50SST and DF200SST (VIN LXD).',
                'src' => [['Venom: motorcycles collection', 'https://www.venommotorsportsusa.com/collections/motorcycles'], $vDongfang]]),
            $m('SuperBike 250', 223, 'unverified', ['aliases' => ['Super Bike', 'SuperBike'], 'style' => 'Full-fairing sport motorcycle, fuel injected, 6-speed', 'engine' => '165FMM-P', 'code' => 'BD250-5', 't' => '110/70-17 and 140/70-17',
                'sis' => 'Same code as the X-PRO Roadster 250 (MC-N036). The engine code and the 223cc size are stated on the X-PRO page. Baodiao is inferred from the BD prefix and is not confirmed.',
                'src' => [['Venom: SuperBike BD250-5 parts', 'https://www.venommotorsportsusa.com/collections/venom-super-bike-250cc-bd250-5-parts-oem-replacement-parts'], $xproRoadster]]),
        ],
    ],

    'x-pro' => [
        'name' => 'X-PRO', 'aliases' => ['XPRO', 'X Pro', 'XPRO USA', 'X-PRO USA'],
        'pick' => 'X-PRO', 'region' => 'us',
        'importer' => 'Legal name not stated on the site',
        'factory' => 'Not confirmed (several factories, by code prefix)',
        'site' => 'https://xprousa.com/',
        'parts' => 'easy',
        'parts_note' => 'X-PRO has its own parts store, organised by its house codes and factory codes. Find the code for your unit first: the trade name alone is not enough.',
        'vin_note' => 'No single prefix. By code prefix the likely factories are: BD = Jiangsu Baodiao (**L2B**), XH150T = Jiangsu Sunhou (**LCS**), ZXGS = Jiangsu Zhongxing (**LJ7**), YB150T = Taizhou Senlong / Yiben (**LYD**), LY250 = Chongqing Liyang Hongben (**LC4**). These are code-prefix matches, not confirmed links.',
        'summary' => '**The same X-PRO model name can come from different factories.** Its parts store shows Lanai as XH150T-5 or BD150T-8, Fiji as XH150T-9 or BD150T-2, and Maui as ZXGS-50E or BD50QT-9A. So order by the VIN prefix and the factory code on the VIN plate, never by the trade name. The codes themselves are confirmed on the X-PRO site; which factory stands behind each prefix is a code-prefix match and stays unverified. Several BD bikes are shared with Venom.',
        'status' => 'unverified', 'src' => [$xproParts, $vSunhou, $vZhongxing, $vSenlong, $vLiyang, $vBaodiao],
        'models' => [
            $m('Vader 125', 125, 'confirmed', ['aliases' => ['MC-N020'], 'style' => 'Grom-style small motorcycle, 4-speed', 'code' => 'BD125-10', 't' => '120/70-12 and 130/70-12',
                'sis' => 'X-PRO house code MC-N020. Same code as the Venom X20 / Vader (VIN L2B). The X-PRO page says the engine is Zongshen brand; no engine code is given.', 'src' => [$xproVader, $venomX20]]),
            $m('125 Ninja', 125, 'confirmed', ['aliases' => ['MC-N021'], 'style' => 'Ninja-style sport motorcycle, 4-speed', 'code' => 'BD125-11', 'sis' => 'X-PRO house code MC-N021. Same code as the Baodiao version of the Venom X22 125 (VIN L2B).', 'src' => [$xproParts, $venomParts]]),
            $m('Roadster 250', 223, 'unverified', ['aliases' => ['MC-N036'], 'style' => 'Full-fairing sport motorcycle, fuel injected, 6-speed', 'engine' => '165FMM-P', 'code' => 'BD250-5', 't' => '110/70-17 and 140/70-17',
                'sis' => 'X-PRO house code MC-N036. Same code as the Venom SuperBike. The engine code is stated on the X-PRO page. Baodiao is inferred from the BD prefix and is not confirmed.', 'src' => [$xproRoadster]]),
            $m('Oahu', '', 'unverified', ['style' => 'Scooter', 'code' => 'BD50QT-2A', 'sis' => 'Code confirmed on the X-PRO parts store; the factory behind it is a prefix match only.', 'src' => [$xproParts]]),
            $m('Maui', '', 'unverified', ['style' => 'Scooter', 'code' => 'BD50QT-9A or ZXGS-50E', 'sis' => $XNAME, 'src' => [$xproParts]]),
            $m('Bali 50', '', 'unverified', ['style' => 'Scooter', 'code' => 'ZXGS-50K', 'sis' => 'Code confirmed on the X-PRO parts store; the factory behind it is a prefix match only.', 'src' => [$xproParts]]),
            $m('Bali 150', '', 'unverified', ['style' => 'Scooter', 'code' => 'XH150T-2', 'sis' => 'Code confirmed on the X-PRO parts store; the factory behind it is a prefix match only.', 'src' => [$xproParts]]),
            $m('Lanai', '', 'unverified', ['style' => 'Scooter', 'code' => 'XH150T-5 or BD150T-8', 'sis' => $XNAME, 'src' => [$xproParts]]),
            $m('Fiji', '', 'unverified', ['style' => 'Scooter', 'code' => 'XH150T-9 or BD150T-2', 'sis' => $XNAME, 'src' => [$xproParts]]),
            $m('Tank 150', '', 'unverified', ['style' => 'Scooter', 'code' => 'XH150T-1', 'sis' => 'Code confirmed on the X-PRO parts store; the factory behind it is a prefix match only.', 'src' => [$xproParts]]),
            $m('Capri 150', '', 'unverified', ['style' => 'Scooter', 'code' => 'YB150T-5', 'sis' => 'Code confirmed on the X-PRO parts store; the factory behind it is a prefix match only.', 'src' => [$xproParts]]),
            $m('Hawk 250 / Hawk DLX', '', 'unverified', ['aliases' => ['Hawk 250', 'Hawk DLX'], 'style' => 'Dual sport motorcycle, sold as 250', 'code' => 'HS250Y-A or LY250-5',
                'sis' => 'Two codes under the Hawk name. "HS" is the registered trade name of Chongqing Haosen; LY250 looks like a Liyang code. Third-party pages give 229cc for the Hawk family. No engine code found.', 'src' => [$xproParts, $vHaosen]]),
        ],
    ],

    'boom' => [
        'name' => 'Boom', 'aliases' => ['BD', 'Boom Motors', 'Boom International', 'Baodiao', 'BD Motors'],
        'pick' => 'Boom', 'region' => 'us',
        'importer' => 'Boom International Holdings (USA) Inc., Ontario, California',
        'factory' => 'Jiangsu Baodiao Locomotive Co. (Wuxi, Jiangsu)',
        'site' => '',
        'parts' => 'mixed',
        'parts_note' => 'We found no official Boom parts site. Parts for BD coded machines are stocked by Venom and X-PRO, filed by the BD code.',
        'vin_note' => '**L2B** = Jiangsu Baodiao, which registers the makes Baodiao and Boom. **7XK** = Boom International Holdings (USA), the importer, with BOM model codes.',
        'summary' => 'Boom is the US label of the Baodiao factory, which registers both makes at NHTSA. **The same model name can come from different factories** once it is sold under the Venom or X-PRO names, where a BD bike and a bike from another factory share one trade name. So order by the VIN prefix and the BD code on the VIN plate, never by the trade name. We found no official site, and whether the importer is still active was not established.',
        'status' => 'confirmed', 'src' => [$vBoom, $vBaodiao],
        'models' => [
            ...$names(['BD50QT-9A' => 49, 'BD50QT-2A' => 49], 'unverified', ['style' => 'Scooter, 10 inch wheels',
                'sis' => 'Seen on a retailer listing only. X-PRO sells the same codes as the Maui (BD50QT-9A) and Oahu (BD50QT-2A). No engine code found.',
                'src' => [['Red Fox Powersports: Boom BD50QT-9A listing', 'https://redfoxpowersports.com/boom-50cc-moped-scooter-bd50qt-9a-with-10-wheels-kick-electrical-starter'], $xproParts]]),
        ],
    ],

    'chicago-scooter-co' => [
        'name' => 'Chicago Scooter Co', 'aliases' => ['Chicago Scooter Company', 'Chicago Scooter Co.', 'Chicago Scooter'],
        'pick' => 'Chicago Scooter Co', 'region' => 'us',
        'importer' => 'Sold through Genuine Scooter Co, Chicago, Illinois (no separate legal entity found)',
        'factory' => 'Zhejiang Riya and Ningbo Longjia',
        'site' => 'https://www.genuinescooters.com',
        'parts' => 'easy',
        'parts_note' => 'Scooterworks carries parts with a diagram for each model. Its diagrams title the 50cc engines "QMB139 / GY6 50".',
        'vin_note' => '**LEH** = Zhejiang Riya. **L4H** = Ningbo Longjia. The model go. is listed by both, so read your VIN.',
        'summary' => 'Chicago Scooter Co is the budget line sold through Genuine Scooter Co. Its models are split between two Chinese factories, Riya and Longjia, and the go. is listed by both. Three of its names (Nitro Sport, Pug, Bella) also appear in the Znen list. The 50cc models use the common GY6 50 engine according to the Scooterworks parts diagrams.',
        'status' => 'confirmed', 'src' => [$vRiya, $vLongjia, $vZnen],
        'models' => [
            $m('go.', 50, 'confirmed', ['aliases' => ['go 50', 'CSC go'], 'engine' => 'QMB139 (parts-diagram title)', 'platform' => 'gy6-50', 'sis' => 'Listed by both Riya and Longjia.', 'src' => [$swk('go.', 'qmb139-engine-case?id=6'), $vRiya]]),
            $m('go. Max', 49.6, 'confirmed', ['aliases' => ['go Max', 'go 50 Max', 'go maxx'], 'engine' => 'QMB139 (parts-diagram title)', 'platform' => 'gy6-50', 'sis' => 'Riya lists "go. Max" and Longjia lists "go. maxx".',
                'src' => [$swk('go. Max', 'go-max-engine-case?id=74'), ['Motorcycle.com: Chicago Scooter Co go. 50 Max specs', 'https://www.motorcycle.com/specs/chicago-scooter-co-/scooter/2023/go/50-max/detail.html']]]),
            $m('Nitro Sport 50', 50, 'confirmed', ['engine' => 'QMB139 (parts-diagram title)', 'platform' => 'gy6-50', 'sis' => 'Listed by Riya. The name is also in the Znen list.', 'src' => [$swk('Nitro Sport 50', 'nitro-sport-50-engine-case?id=251'), $vRiya]]),
            $m('Pug 50', 50, 'confirmed', ['engine' => 'QMB139 (parts-diagram title)', 'platform' => 'gy6-50', 'sis' => 'Listed by Riya. The name is also in the Znen list.', 'src' => [$swk('Pug 50', 'pug-50-engine-case?id=203'), $vRiya]]),
            $m('Bella Classic 50', 50, 'confirmed', ['engine' => 'QMB139 (parts-diagram title)', 'platform' => 'gy6-50', 'sis' => 'Listed by Riya. The name Bella is also in the Znen list.', 'src' => [$swk('Bella Classic 50', 'bella-classic-50-engine-case?id=19'), $vRiya]]),
            ...$names(['Lift', 'Piper', 'Tune'], 'confirmed', ['sis' => 'Name listed by Zhejiang Riya. No specs or engine code were read.', 'src' => [$vRiya]]),
            $m('Digita', '', 'confirmed', ['sis' => 'Name listed by Ningbo Longjia. No specs or engine code were read.', 'src' => [$vLongjia]]),
        ],
    ],

    'genuine' => [
        'name' => 'Genuine Scooter Co', 'aliases' => ['Genuine', 'Genuine Scooters', 'Genuine Scooter Company', 'The Genuine Scooter Company'],
        'pick' => 'Genuine', 'region' => 'us',
        'importer' => 'The Genuine Scooter Company, Chicago, Illinois',
        'factory' => 'PGO / Motive Power Industry (Taiwan) for the core range',
        'site' => 'https://www.genuinescooters.com',
        'parts' => 'easy',
        'parts_note' => 'Scooterworks carries Genuine parts with diagrams by model.',
        'vin_note' => '**RFV** = Motive Power / PGO, Taiwan (Buddy family). Chinese-built Genuine models come from Ningbo Longjia (**L4H**).',
        'summary' => 'The core Genuine range is not Chinese. The Buddy, Hooligan, Roughhouse, Blur and Rattler are built by PGO (Motive Power Industry) in Taiwan. A second group of models (Brio, Urbano, Venture, Riot, Formula T, Trevis) comes from Ningbo Longjia in China, and its G400-type motorcycles from Chongqing Shineray. No engine codes were found.',
        'status' => 'confirmed', 'src' => [$vPgo, $vLongjia, $vShineray],
        'models' => [
            ...$names(['Buddy 50' => 50, 'Buddy 125' => 125, 'Buddy 150' => 150, 'Buddy 170i' => 170, 'Buddy Kick' => '', 'Hooligan 170i' => 170, 'Roughhouse 50' => 50, 'Rattler 50' => 50, 'Rattler 110' => 110, 'Blur' => ''], 'confirmed',
                ['sis' => 'Built by PGO (Motive Power Industry), Taiwan: not a Chinese scooter. Size is from the model name.', 'src' => [$vPgo]]),
            ...$names(['Brio' => '', 'Urbano' => '', 'Venture 50' => 50, 'Venture 150' => 150, 'Riot' => '', 'Formula T' => '', 'Trevis 50' => 50], 'confirmed',
                ['sis' => 'Built by Ningbo Longjia, China. Size is from the model name where given.', 'src' => [$vLongjia]]),
        ],
    ],

    'ssr' => [
        'name' => 'SSR Motorsports', 'aliases' => ['SSR', 'SSR Motorsport'],
        'pick' => 'SSR', 'region' => 'us',
        'importer' => 'SSR Motorsports (legal suffix and address not read)',
        'factory' => 'Several factories, by model',
        'site' => 'https://ssrmotorsports.com/',
        'parts' => 'mixed',
        'parts_note' => 'Parts go through a dealer portal. The public site only sells accessories, so order through an SSR dealer.',
        'vin_note' => 'Depends on the model. **LHJ** = Chongqing Astronautic Bashan (Lazer 6). The Buccaneer comes from Ningbo Longjia and the XF 200/250 from Jinan Dalong (Qingqi). Chongqing Yingang and Zhejiang Feishen also register the make SSR.',
        'summary' => 'SSR sells machines from several Chinese factories under one name, so the factory depends on the model: read the VIN prefix. SSR is also the North American distributor for QJ Motor and one of two US channels for Benelli. No engine codes were found.',
        'status' => 'confirmed', 'src' => [$ssrHome, $vBashan, $vLongjia, $vDalong],
        'models' => [
            $m('Lazer 6', 49.4, 'confirmed', ['style' => 'Moped, automatic, 16 inch wheels', 't' => '3.50-16 and 110/90-16', 'sis' => 'Built by Chongqing Astronautic Bashan (VIN LHJ).', 'src' => [['SSR: Lazer 6 page', 'https://www.ssrmotorsports.com/store/moped/lazer6.php'], $vBashan]]),
            $m('XF250X', 249, 'unverified', ['style' => 'Dual sport / supermoto, carburetor, 5-speed', 't' => '110/70-17 and 130/70-17, or 4.10-18 and 4.60-17',
                'sis' => 'NHTSA lists the SSR XF 250 under Jinan Dalong (Qingqi), next to the Pioneer XF 250. The X version itself is not listed.', 'src' => [['SSR: XF250X page', 'https://www.ssrmotorsports.com/store/enduro/xf250x_st.php'], $vDalong]]),
            $m('Razkull 125', 125, 'unverified', ['style' => 'Grom-style small motorcycle, 4-speed (older model)', 't' => '120/70-12 front and rear', 'sis' => 'Factory not found.', 'src' => [['SSR: Razkull page', 'https://www.ssrmotorsports.com/store/street/razkull.php']]]),
            $m('Buccaneer 250', 250, 'confirmed', ['style' => 'V-twin cruiser / cafe, fuel injected (older model)', 't' => '100/80-17 and 130/90-15', 'sis' => 'Built by Ningbo Longjia. The same 250 V-twin family is sold under Keeway-group labels.', 'src' => [$vLongjia, $vLongjiaP]]),
        ],
    ],

    'lifan-us' => [
        'name' => 'Lifan (US)', 'aliases' => ['American Lifan', 'Lifan USA', 'Lifan US', 'American Lifan Inc'],
        'pick' => 'Lifan (US)', 'region' => 'us',
        'importer' => 'American Lifan Inc, Rancho Cucamonga, California',
        'factory' => 'Lifan Industry (Group) Co., Chongqing',
        'site' => 'https://www.americanlifan.com/',
        'parts' => 'mixed',
        'parts_note' => 'American Lifan has no public parts page. Venom Motorsports stocks parts for the KPM, KPR and KPX.',
        'vin_note' => 'A Lifan VIN starts with **LF3**, the code of Lifan Industry Group.',
        'summary' => 'This page is Lifan as sold in the United States; Lifan in Latin America has its own page in this guide. Lifan is a Chongqing factory that sells under its own name in the US through American Lifan in California. The factory codes shown below come from Venom listings and are not confirmed. No engine codes were found.',
        'status' => 'confirmed', 'src' => [['American Lifan: contact page', 'https://www.americanlifan.com/contact'], $vLifan],
        'models' => [
            $m('KP Mini RS', 149, 'unverified', ['style' => 'Grom-style small motorcycle, fuel injected', 't' => '110/70-12 and 130/70-12', 'sis' => 'Specs are from the American Lifan page. A Venom listing gives the code LF150-5U; not confirmed.', 'src' => [['American Lifan: KP Mini RS page', 'https://www.americanlifan.com/motorcycle/kp-mini-rs']]]),
            $m('KPM 200', 198, 'unverified', ['style' => 'Naked motorcycle, liquid-cooled, fuel injected, 17 inch wheels', 'sis' => 'Specs are from the American Lifan page. A Venom listing gives the code LF200-3B; not confirmed.', 'src' => [['American Lifan: KPM 200 page', 'https://www.americanlifan.com/motorcycle/kpm-200']]]),
            $m('KPR 200', 198, 'unverified', ['style' => 'Faired motorcycle, liquid-cooled, fuel injected, 17 inch wheels', 'sis' => 'Specs are from the American Lifan page. Factory code not found.', 'src' => [['American Lifan: KPR 200 page', 'https://www.americanlifan.com/motorcycle/kpr-200']]]),
            $m('KPV 150', 149, 'confirmed', ['style' => 'Scooter, liquid-cooled, fuel injected, automatic', 't' => '100/80-14 and 120/70-14', 'sis' => 'Specs are from the American Lifan page. No engine code found.', 'src' => [['American Lifan: KPV 150 page', 'https://www.americanlifan.com/motorcycle/kpv-150']]]),
        ],
    ],

    'qj-motor' => [
        'name' => 'QJ Motor', 'aliases' => ['QJMotor', 'QJ', 'Qianjiang', 'QJ Motor USA'],
        'pick' => 'QJ Motor', 'region' => 'us',
        'importer' => 'SSR Motorsports (North American distributor since a 2023 agreement, according to SSR)',
        'factory' => 'Zhejiang Qianjiang Motorcycle Co. (Wenling)',
        'site' => 'https://qjmotor.ssrmotorsports.com',
        'parts' => 'mixed',
        'parts_note' => 'Parts come through the SSR dealer network.',
        'vin_note' => 'A QJ Motor VIN starts with **LBB**, the code of Zhejiang Qianjiang, which also builds Benelli.',
        'summary' => 'QJ Motor is the own brand of Zhejiang Qianjiang, the factory that also builds Benelli. SSR Motorsports distributes it in North America. The QJ SRF135 and the Benelli TNT135 come from the same factory, but shared parts between them are not proven. No engine codes were found.',
        'status' => 'confirmed', 'src' => [$ssrAbout, $vQj],
        'models' => [
            $m('SRF135', 135, 'confirmed', ['style' => 'Grom-style naked motorcycle', 't' => '120/70-12 and 130/70-12', 'sis' => 'Same factory as the Benelli TNT135. Shared parts are not proven.', 'src' => [['QJ Motor (SSR): SRF135 page', 'https://qjmotor.ssrmotorsports.com/models/srf135.php'], $vQj]]),
            $m('VPS50', 50, 'confirmed', ['style' => 'Scooter, 12 inch wheels', 'src' => [['QJ Motor (SSR): VPS50 page', 'https://qjmotor.ssrmotorsports.com/models/vps50.php'], $vQj]]),
            $m('LTR150', 149, 'confirmed', ['style' => 'Scooter, 12 inch wheels', 'src' => [['QJ Motor (SSR): LTR150 page', 'https://qjmotor.ssrmotorsports.com/models/ltr150.php'], $vQj]]),
        ],
    ],

    'benelli' => [
        'name' => 'Benelli', 'aliases' => ['Benelli USA'],
        'pick' => 'Benelli', 'region' => 'us',
        'importer' => 'Two US channels: SSR Motorsports, and Keeway America (Frisco, Texas)',
        'factory' => 'Zhejiang Qianjiang Motorcycle Co.',
        'site' => 'https://benelli.ssrmotorsports.com',
        'parts' => 'mixed',
        'parts_note' => 'Parts come through dealers of either US channel.',
        'vin_note' => 'A Benelli sold in the US starts with **LBB**, the code of Zhejiang Qianjiang.',
        'summary' => 'Benelli models sold in the US are built by Zhejiang Qianjiang in China, the same factory as QJ Motor. There are two US channels, SSR Motorsports and Keeway America, so ask which one your dealer uses before ordering parts.',
        'status' => 'confirmed', 'src' => [$vQj, ['Keeway America: official site', 'https://www.keewayamerica.com/']],
        'models' => [
            $m('TNT135', 134.7, 'confirmed', ['aliases' => ['TNT 135'], 'style' => 'Grom-style naked motorcycle', 't' => '120/70-12 and 130/70-12', 'sis' => 'Same factory as the QJ SRF135. Shared parts are not proven.', 'src' => [['Benelli (SSR): TNT135 page', 'https://benelli.ssrmotorsports.com/bikes/tnt135.php'], $vQj]]),
        ],
    ],

    'keeway' => [
        'name' => 'Keeway', 'aliases' => ['Keeway America', 'Keeway USA'],
        'pick' => 'Keeway', 'region' => 'us',
        'importer' => 'Keeway America, Frisco, Texas',
        'factory' => 'Ningbo Longjia Power Technology',
        'site' => 'https://www.keewayamerica.com/',
        'parts' => 'mixed',
        'parts_note' => 'The site offers dealer support only, so parts come through a Keeway dealer.',
        'vin_note' => '**LRR** = Ningbo Longjia Power Technology, which lists Keeway Vieste, Sixties and V-Bob. **LZR** = Juneng Motorcycle Technology, which also registers the make Keeway.',
        'summary' => 'Keeway America in Texas sells Keeway in the US and is also one of the two Benelli channels. The US scooters come from Ningbo Longjia Power Technology, which builds for several Keeway-group labels. No engine codes were found.',
        'status' => 'confirmed', 'src' => [$keewayUs, $vLongjiaP, $vJuneng],
        'models' => [
            $m('Vieste 200', 171.7, 'confirmed', ['style' => 'Maxi scooter, 13 inch wheels', 'sis' => 'Built by Ningbo Longjia Power Technology (VIN LRR).', 'src' => [['Keeway America: Vieste 200 page', 'https://www.keewayamerica.com/products/vieste-200-2025'], $vLongjiaP]]),
            $m('Sixties 300i', 278, 'confirmed', ['style' => 'Retro scooter, 12 inch wheels', 'sis' => 'Built by Ningbo Longjia Power Technology (VIN LRR).', 'src' => [$vLongjiaP]]),
            $m('V-Bob', '', 'confirmed', ['sis' => 'Name listed by Ningbo Longjia Power Technology. No specs were read.', 'src' => [$vLongjiaP]]),
        ],
    ],

    'znen' => [
        'name' => 'Znen', 'aliases' => ['Zhongneng', 'Zhong Neng', 'Taizhou Zhongneng', 'ZN'],
        'pick' => 'Znen', 'region' => 'us',
        'importer' => 'No single US importer. It supplies BMS, and by name match Wolf, older Lance, Flyscooters and some Chicago Scooter Co names',
        'factory' => 'Taizhou Zhongneng Motorcycle Co., Ltd. (Luqiao, Taizhou, Zhejiang)',
        'site' => '',
        'parts' => 'mixed',
        'parts_note' => 'Parts come through the importer that sold the scooter: BMS Motor Parts for BMS, Quality Scooter Parts for Wolf.',
        'vin_note' => 'A Znen-built scooter starts with **L5Y**. Factory model codes start with ZN (ZN50QT, ZN150T, ZN175T, ZN250T, ZN300T).',
        'summary' => 'Znen is a factory, not a US brand. If your VIN starts with L5Y, the scooter was built by Taizhou Zhongneng whatever the badge says, and parts are easiest to find under the importer name: BMS is confirmed, Wolf is a strong name match.',
        'status' => 'confirmed', 'src' => [$vZnen],
        'models' => [
            ...$names(['ZN50QT' => 50, 'ZN150T' => 150, 'ZN175T' => 175, 'ZN250T' => 250, 'ZN300T' => 300], 'confirmed', ['style' => 'Scooter (factory base code)', 'sis' => 'Factory base code in the NHTSA record. Size is from the code. No engine code found.']),
            $m('Artemis', '', 'unverified', ['aliases' => ['ZN50QT-E', 'ZN150T-E'], 'style' => 'Retro scooter, sold as 50 and 150', 'code' => 'ZN50QT-E / ZN150T-E',
                'sis' => 'Said to be sold as the BMS Heritage, Flyscooters Il Bello and Lance Vintage. This rests on Wikipedia alone.', 'src' => [$znenWiki]]),
        ],
    ],

    'rps' => [
        'name' => 'RPS', 'aliases' => ['Ricky Power Sports', 'RPS Hawk', 'RPS Motorsports'],
        'pick' => 'RPS', 'region' => 'us',
        'importer' => 'Reported as Ricky Power Sports LLC (third-party pages only; no official site or address found)',
        'factory' => 'Not confirmed (reported as Chongqing Haosen)',
        'site' => '',
        'parts' => 'mixed',
        'parts_note' => 'There is no official parts source. Parts come from generic and dealer sellers, some of which have "Hawk 250" parts collections.',
        'summary' => 'RPS is the name on the Hawk 250 and Magician 250 dual sports, sold through Texas-area dealers and online marketplaces. Almost nothing about it is confirmed: the importer name and the Chongqing Haosen factory link both rest on third-party pages. Haosen is in the NHTSA registry under the trade name "HS", but only as an equipment maker with no makes and no VIN code. X-PRO sells a Hawk 250 under the code HS250Y-A. No engine code was found.',
        'status' => 'unverified', 'src' => [$offroading, $vHaosen, ['TaoTao Parts Direct: 250cc Hawk parts', 'https://www.taotaopartsdirect.com/collections/250cc-hawk-enduro']],
        'models' => [
            ...$names(['Hawk 250', 'Hawk DLX EFI', 'Magician 250'], 'unverified', ['style' => 'Dual sport motorcycle, sold as 250',
                'sis' => 'Reported as a Chongqing Haosen build. Third-party pages call the engine a CG-type air-cooled single, but no page states an engine code, so no platform is set.',
                'src' => [$offroading, ['RideApart: cheap Chinese dual sport review', 'https://www.rideapart.com/articles/313740/cheap-chinese-dual-sport-good/']]]),
        ],
    ],

    'roketa' => [
        'name' => 'Roketa', 'aliases' => ['Roketa Scooters', 'Roketa Motors'],
        'pick' => 'Roketa', 'region' => 'us',
        'importer' => 'Roketa, Ontario, California',
        'factory' => 'Not confirmed',
        'site' => '',
        'parts' => 'unknown',
        'parts_note' => 'No parts source was found; the Roketa site did not load. Use generic sellers and match parts by the code on the engine case.',
        'vin_note' => 'A Roketa VIN starts with **5RY**, a US code assigned to the importer. It does not tell you which Chinese factory built the scooter.',
        'summary' => 'Roketa is a California importer registered at NHTSA. Its site did not load, so whether it is still active was not established, and no factory evidence was read. Only the model names in its NHTSA record are confirmed.',
        'status' => 'unverified', 'src' => [$vRoketa],
        'models' => $names(['Aruba', 'Bahama', 'Bali', 'Bermuda', 'Cayman', 'Fiji', 'Maui', 'Sicily', 'Tahiti'], 'confirmed', ['sis' => 'Name in the Roketa NHTSA record. No specs, factory or engine code were found.']),
    ],

    'jonway' => [
        'name' => 'Jonway', 'aliases' => ['Jmstar', 'JM Star', 'Jonway Jmstar', 'Zhejiang Jonway', 'Shenke'],
        'pick' => 'Jonway / Jmstar', 'region' => 'us',
        'importer' => '',
        'factory' => 'Zhejiang Jonway Motorcycle Manufacturing Co. (Taizhou)',
        'site' => 'https://www.jonway.com',
        'parts' => 'mixed',
        'parts_note' => 'Parts come from generic sellers. Scooterworks lists Jonway and Jmstar as makes.',
        'vin_note' => 'A Jonway VIN starts with **L8Y**. Factory model codes start with YY (YY50QT, YY150T, YY250T). The record also registers "Zhejiang JMSTAR Shenke".',
        'summary' => 'Jonway is a Taizhou factory, also seen as Jmstar. No current US importer was found. The factory uses the same suffix number across 50, 150 and 250 codes (for example YY50QT-21 and YY150T-21), which suggests shared bodywork; that was not checked on a real scooter.',
        'status' => 'confirmed', 'src' => [$vJonway, ['Jonway: factory group site', 'https://www.jonway.com']],
        'models' => $names(['YY50QT series' => 50, 'YY150T series' => 150, 'YY250T series' => 250], 'confirmed',
            ['style' => 'Scooter (factory code family)', 'sis' => 'Factory codes in the NHTSA record, with suffixes -3, -4, -5, -6, -7, -8, -10, -12, -16, -21, -28, -29 and -30 on the 50 and 150. Size is from the code. No engine code found.']),
    ],

    'baotian' => [
        'name' => 'Baotian', 'aliases' => ['BTM', 'Baotian BTM', 'Baotian Motorcycle'],
        'pick' => 'Baotian / BTM', 'region' => 'us',
        'importer' => '',
        'factory' => 'China Baotian Motorcycle Industrial Co. and Jiangmen Sino-HongKong Baotian (Jiangmen, Guangdong)',
        'site' => '',
        'parts' => 'unknown',
        'parts_note' => 'No parts source was found. Match generic parts by the code on the engine case.',
        'vin_note' => 'Baotian VINs start with **LPY** or **LZP** (China Baotian) or **L82** (Jiangmen Sino-HongKong Baotian).',
        'summary' => 'Baotian (BTM) is a Guangdong factory with three codes in the NHTSA registry. No US importer was found. Only the BT50QT-9 is in its NHTSA record; the other codes below come from Wikipedia alone.',
        'status' => 'confirmed', 'src' => [$vBaotian, $vBaotianJm],
        'models' => [
            $m('BT50QT-9', 50, 'confirmed', ['style' => 'Scooter', 'sis' => 'Code in the factory NHTSA record. Size is from the code.']),
            ...$names(['BT49QT-9', 'BT49QT-11', 'BT49QT-12'], 'unverified', ['style' => 'Scooter', 'sis' => 'Code from Wikipedia only.', 'src' => [['Wikipedia: Baotian Motorcycle Company', 'https://en.wikipedia.org/wiki/Baotian_Motorcycle_Company']]]),
            $m('BT49QT-28A Diablo', '', 'unverified', ['aliases' => ['Diablo'], 'style' => 'Two-stroke scooter', 'engine' => '1E40QMA', 'sis' => 'Code and engine from Wikipedia only. The 1E40QMA code is not one of the engine codes listed in this guide, so no platform is set.',
                'src' => [['Wikipedia: Baotian Motorcycle Company', 'https://en.wikipedia.org/wiki/Baotian_Motorcycle_Company']]]),
        ],
    ],

    'motofino' => [
        'name' => 'MotoFino', 'aliases' => ['Moto Fino', 'Motofino USA'],
        'pick' => 'MotoFino', 'region' => 'us',
        'importer' => '',
        'factory' => 'Taizhou Wangye Motorcycle Co.',
        'site' => '',
        'parts' => 'unknown',
        'parts_note' => 'No parts source was found. Sanden, Spira and United Motors carry the same factory model list.',
        'vin_note' => 'A MotoFino VIN starts with **LFF**, the code of Taizhou Wangye.',
        'summary' => 'MotoFino is one of four labels (with Sanden, Spira and United Motors) that share one model list at the Taizhou Wangye factory. No importer was found and its site did not load properly, so its status in the US is not established.',
        'status' => 'confirmed', 'src' => [$vWangye],
        'models' => $names(['4U' => '', 'City' => '', 'Easy Rider' => '', 'Rough Rider' => '', 'Street Rider' => '', 'Wild West' => '', 'Retro 50' => 50, 'Roadpower 50' => 50, 'Roadpower 125' => 125, 'VX150' => 150], 'confirmed',
            ['sis' => 'Name in the Taizhou Wangye NHTSA record, shared with Sanden, Spira and United Motors. No specs or engine code were found.']),
    ],

    'csc-motorcycles' => [
        'name' => 'CSC Motorcycles', 'aliases' => ['CSC Motorcycle', 'CSC Zongshen', 'Zongshen USA'],
        'pick' => 'CSC Motorcycles', 'region' => 'us',
        'importer' => 'CSC Motorcycles (legal entity not read)',
        'factory' => 'Chongqing Zongshen Automobile Industry Co.',
        'site' => '',
        'parts' => 'mixed',
        'parts_note' => 'The CSC web address now redirects to a third-party parts store, which is where parts are listed.',
        'vin_note' => 'A CSC motorcycle starts with **LZS**, the code of Chongqing Zongshen.',
        'summary' => 'CSC Motorcycles was the US label for Zongshen motorcycles such as the RX3 and TT250. It is reported to be shutting down, but we only saw a headline, so treat the closure as unverified. Its web address now redirects to a parts store. Do not confuse it with Chicago Scooter Co.',
        'status' => 'unverified', 'src' => [$vZongshen, ['Car Custom Online: CSC Motorcycles parts', 'https://carcustomonline.com/csc-motorcycles/'], ['RevZilla Common Tread: CSC Motorcycles shutting down', 'https://www.revzilla.com/common-tread/csc-motorcycles-shutting-down']],
        'models' => $names(['RX3', 'RX4', 'TT250', 'SG250', 'RZ3S', 'City Slicker', 'Wolf'], 'confirmed', ['style' => 'Motorcycle', 'sis' => 'Name in the Chongqing Zongshen NHTSA record. No specs were read.', 'src' => [$vZongshen]]),
    ],

    'cfmoto' => [
        'name' => 'CFMoto', 'aliases' => ['CF Moto', 'CFMoto USA', 'CF-Moto'],
        'pick' => 'CFMoto', 'region' => 'us',
        'importer' => 'US arm not read (the site blocks automated reading)',
        'factory' => 'Zhejiang CFMoto Power Co. (Hangzhou)',
        'site' => 'https://www.cfmotousa.com/',
        'parts' => 'mixed',
        'parts_note' => 'Parts come through the CFMoto dealer network.',
        'vin_note' => 'A CFMoto VIN starts with **LCE**. The same factory registers the make Zeeho.',
        'summary' => 'CFMoto is a Hangzhou factory selling under its own name through US dealers; it also builds for KTM. Its NHTSA model list is current. Only names were read, no specs.',
        'status' => 'confirmed', 'src' => [$vCfmoto],
        'models' => $names(['Papio', '300NK', '300SS', '450SS', '450NK', '450CL', 'Ibex'], 'confirmed', ['style' => 'Motorcycle', 'sis' => 'Name in the CFMoto NHTSA record. No specs were read.']),
    ],

    'loncin-us' => [
        'name' => 'Loncin (US)', 'aliases' => ['Loncin USA', 'Loncin US', 'Kinlon', 'Chongqing Loncin'],
        'pick' => 'Loncin (US)', 'region' => 'us',
        'importer' => '',
        'factory' => 'Chongqing Loncin Motor Co.',
        'site' => '',
        'parts' => 'unknown',
        'parts_note' => 'No US parts source was found.',
        'vin_note' => 'A Loncin VIN starts with **LLC**. The factory registers the makes Loncin and Kinlon.',
        'summary' => 'This page is Loncin in the United States; Loncin in Latin America has its own page in this guide. Loncin is a large Chongqing factory. No US importer of Loncin street bikes was found; the factory codes in its NHTSA record are motorcycles and ATVs of 300 to 500cc.',
        'status' => 'confirmed', 'src' => [$vLoncin],
        'models' => $names(['LX300GY' => 300, 'LX300AU' => 300, 'LX500AU' => 500], 'confirmed', ['style' => 'Motorcycle or ATV (factory code)', 'sis' => 'Factory code in the NHTSA record. Size is from the code.']),
    ],

    'massimo' => [
        'name' => 'Massimo', 'aliases' => ['Massimo Motor', 'Massimo Motor Sports', 'Massimo Motorsports'],
        'pick' => 'Massimo', 'region' => 'us',
        'importer' => 'Massimo Motor Sports, LLC, Garland, Texas',
        'factory' => 'Not confirmed',
        'site' => 'https://www.massimomotor.com/',
        'parts' => 'mixed',
        'parts_note' => 'Massimo has its own parts page on its site. How complete it is was not checked.',
        'vin_note' => 'Massimo is the registered manufacturer: **57G**, **A8M**, or **4M9** followed by 132.',
        'summary' => 'Massimo is a Texas company focused on UTVs, ATVs and off-road mini bikes, not street scooters. It is registered at NHTSA as the manufacturer; the Chinese factory behind it was not found, though a make named "Chongqing Huanghe / Massimo" exists in the registry.',
        'status' => 'confirmed', 'src' => [['Massimo: official site', 'https://www.massimomotor.com/'], $vMassimo],
        'models' => $names(['Mini Bike 100' => 100, 'Mini Bike 200' => 200, 'Mini Bike 200S' => 200], 'confirmed', ['style' => 'Off-road mini bike', 'sis' => 'NHTSA lists the model "MB Mini Bike" under Massimo. Size is from the model name.']),
    ],

    'coolster' => [
        'name' => 'Coolster', 'aliases' => ['Maxtrade', 'Coolster ATV'],
        'pick' => 'Coolster', 'region' => 'us',
        'importer' => 'Maxtrade LLC',
        'factory' => 'Not confirmed',
        'site' => 'http://coolster.com/',
        'parts' => 'mixed',
        'parts_note' => 'Coolster has its own parts shop on its site. How complete it is was not checked.',
        'summary' => 'Coolster is an off-road brand (ATVs, dirt bikes and pit bikes) sold by Maxtrade LLC. It has no street scooters. No factory was found: NHTSA has no record under either name.',
        'status' => 'unverified', 'src' => [['Coolster: official site', 'http://coolster.com/']],
        'models' => $names(['QG-213A', 'QG-214', 'XR-125', 'M-125'], 'unverified', ['style' => 'Dirt or pit bike (off-road)', 'sis' => 'Named on the Coolster site. Specs were not read and the factory was not found.']),
    ],

    'apollo' => [
        'name' => 'Apollo', 'aliases' => ['RFN', 'Apollo RFN', 'Apollo Motors', 'RFN by Apollo'],
        'pick' => 'Apollo / RFN', 'region' => 'us',
        'importer' => '',
        'factory' => 'Zhejiang Apollo Sports Technology Co. (Jinhua, Zhejiang)',
        'site' => 'https://www.rfnbike.com/',
        'parts' => 'unknown',
        'parts_note' => 'No parts source was found.',
        'vin_note' => 'An Apollo or RFN VIN starts with **L08**.',
        'summary' => 'Apollo is a Zhejiang factory that makes dirt bikes, pit bikes and electric dirt bikes under the makes Apollo and RFN. It has no street scooters. No US importer was identified.',
        'status' => 'confirmed', 'src' => [$vApollo],
        'models' => $names(['Ares Rally Pro', 'Warrior Pro'], 'confirmed', ['style' => 'Electric dirt bike', 'sis' => 'Name in the factory NHTSA record. No specs were read.']),
    ],

    'kandi' => [
        'name' => 'Kandi', 'aliases' => ['Kandi America', 'Kandi USA', 'SC Autosports'],
        'pick' => 'Kandi', 'region' => 'us',
        'importer' => 'Kandi America / SC Autosports LLC, Dallas, Texas; Kandi USA Inc., Rancho Cucamonga, California',
        'factory' => 'Zhejiang Kandi Vehicles Co. Ltd.',
        'site' => 'https://www.kandiamerica.com/',
        'parts' => 'mixed',
        'parts_note' => 'Parts are sold by a third-party store, Parts Boss.',
        'vin_note' => 'Kandi USA is registered at NHTSA with **5Z8** and **5ZA**.',
        'summary' => 'Kandi now sells golf carts and UTVs only. There are no scooters or motorcycles in its current range, so there are no models listed here.',
        'status' => 'confirmed', 'src' => [['Kandi America: official site', 'https://www.kandiamerica.com/'], $vKandi],
        'models' => [],
    ],

    'fly-scooters' => [
        'name' => 'Fly Scooters', 'aliases' => ['Flyscooters', 'Fly Scooter', 'Fly'],
        'pick' => 'Fly Scooters', 'region' => 'us',
        'importer' => 'Founded in Florida, later Oakland, California (defunct)',
        'factory' => 'Not confirmed (reported as mostly Znen)',
        'site' => '',
        'parts' => 'mixed',
        'parts_note' => 'The company is gone, so there is no importer support: generic parts only.',
        'summary' => 'Fly Scooters was a US brand active from about 2006 to 2010 and is now gone. Everything here comes from Wikipedia alone: it says the range was mostly built by Znen, and that the Il Bello in particular was a Znen.',
        'status' => 'unverified', 'src' => [['Wikipedia: Flyscooters', 'https://en.wikipedia.org/wiki/Flyscooters']],
        'models' => $names(['Il Bello 50' => 50, 'Il Bello 150' => 150, 'La Vie 150' => 150, 'Swift 50' => 50, 'Swift 150' => 150, 'Rio' => '', 'Trek' => '', 'Pico 50' => 50, 'X808' => '', 'Seba' => '', 'Cadenza' => '', 'El Capitan 250' => 250], 'unverified',
            ['sis' => 'Name from Wikipedia only. Size is from the model name where given.']),
    ],

    'peace-sports' => [
        'name' => 'Peace Sports', 'aliases' => ['Peace', 'Peace Industry Group', 'Peace Sports Scooters'],
        'pick' => 'Peace Sports', 'region' => 'us',
        'importer' => 'Reported as Peace Industry Group (USA), Inc. (from a search snippet only)',
        'factory' => 'Not confirmed (reported as Taizhou Wangye)',
        'site' => '',
        'parts' => 'mixed',
        'parts_note' => 'Parts come from generic sellers; some retailers still list the scooters. The brand site did not load.',
        'summary' => 'Peace Sports is a scooter label still seen at retailers. Its site did not load, so its status is not established. The factory is reported as Taizhou Wangye, but the Wangye record at NHTSA does not name Peace, and the importer name comes from a search snippet of a list we did not open.',
        'status' => 'unverified', 'src' => [$vWangye],
        'models' => $names(['Sports 50' => 50, 'Xplorer 50' => 50, 'Xplorer 150' => 150, 'Night-Sky 50' => 50], 'unverified',
            ['sis' => 'Seen on retailer listings only. Size is from the model name.', 'src' => [['Arlington Power Sports: Peace Sports Xplorer 50 listing', 'https://arlingtonpowersports.com/peace-sports-xplorer-50-scooter-49cc-air-cooling-electric-drum']]]),
    ],

    'italica-motors' => [
        'name' => 'Italica Motors', 'aliases' => ['Italica', 'Italica Motor', 'Italica Motors USA'],
        'pick' => 'Italica Motors', 'region' => 'us',
        'importer' => '',
        'factory' => 'Not confirmed',
        'site' => 'https://www.italicamotors.com',
        'parts' => 'unknown',
        'parts_note' => 'The site has no parts link. Match generic parts by the code on the engine case. On the Spektra 50s we worked on, the generic GY6 50 belt size (669-18-30) was printed on the fitted belt.',
        'summary' => 'Italica Motors is a scooter label sold in the United States, with a line of twelve 150cc scooters on its site. Dealers also sell a 49cc Spektra 50, and two have been on our own bench (see its case file under Guides). The site names no importer, no factory and no parts source, so parts have to be matched by the engine code and by measuring. It is **not** Italika of Mexico (spelled with a k), which has its own page in this guide; nothing we read links the two.',
        'status' => 'unverified', 'src' => [['Italica Motors: official site', 'https://www.italicamotors.com']],
        'models' => array_merge($names(['Bulldog 150', 'Bella 150', 'Bella S 150', 'Derby 150', 'Diablo 150', 'Mia 150', 'Moto 150', 'RX Combat 150', 'RX Armor 150', 'Spektra 150', 'Trooper 150', 'XS Combat 150'], 'unverified', ['sis' => 'Named on the Italica Motors site (read 2026-12-03) as a 150cc scooter. The site gives no engine code, so read the code on the engine case.']),
            [$m('Spektra 50', 49, 'field', ['aliases' => ['Spektra 50cc', 'Spektra 49', 'Spectra 50'], 'style' => 'Scooter',
                'engine' => 'YN1P39QMB (stamped on the crankcase)', 'platform' => 'gy6-50',
                'sis' => 'A 49cc automatic with electric and kick start, per one dealer listing. On our bench (2026-12-04) we had two: both four-stroke, with an 18 mm CV carburetor and electric choke, a breather hose to the airbox, and a belt printed 669-18-30, the GY6 50 short-case size. The engine stamp on the left crankcase, read on 2026-12-04, is YN1P39QMB with serial 220801995: the 139QMB, the GY6 50. See the case file "Italica Spektra 50 that dies when hot" under Guides.',
                'src' => [['Extreme Motor Sales: Italica Spektra 50 listing', 'https://www.extrememotorsales.com/xcart/italica-motors-spektra-50cc-gas-scooter.html'], ['Bench photo: belt case open, engine stamp at left', 'assets/kb/bench/spektra-blue-cvt-open.jpg']]])]),
    ],

    'tank-sports' => [
        'name' => 'Tank Sports', 'aliases' => ['Tank Sports Inc', 'Tank Sport'],
        'pick' => 'Tank Sports', 'region' => 'us',
        'importer' => 'Tank Sports Inc, El Monte, California',
        'factory' => 'Not confirmed',
        'site' => '',
        'parts' => 'unknown',
        'parts_note' => 'No parts source was found. The company appears inactive and its web addresses are dead or for sale.',
        'summary' => 'Tank Sports was a California importer that appears to be inactive. Only its NHTSA registration is confirmed. Nothing we read links it to the many scooters named "Tank": that model name is registered by many different factories, so two Tank scooters from two importers are not automatically the same machine.',
        'status' => 'unverified', 'src' => [$vTank, $vQianxin, $vRiya, $vZnen, $vSenling],
        'models' => [],
    ],

    'liya' => [
        'name' => 'Liya', 'aliases' => ['Ren Zhong Motor', 'Ren Zhong', 'Renzhong', 'Liya Motor'],
        'pick' => 'Liya', 'region' => 'us',
        'importer' => 'Ren Zhong Motor Inc, Ontario, California',
        'factory' => 'Not confirmed (code style matches Chongqing Liyang Hongben)',
        'site' => '',
        'parts' => 'unknown',
        'parts_note' => 'No parts source was found.',
        'vin_note' => '**7ZV** = Ren Zhong Motor Inc, the US importer. Its LY model codes match the style of Chongqing Liyang Hongben (**LC4**), which is a code match only.',
        'summary' => 'Ren Zhong Motor is a California importer registered at NHTSA with the models LY50, LY150 and LY250; its record was updated in September 2026. The LY code style matches the Liyang Hongben factory in Chongqing, but that link is not confirmed.',
        'status' => 'unverified', 'src' => [$vRenzhong, $vLiyang],
        'models' => $names(['LY50' => 50, 'LY150' => 150, 'LY250' => 250], 'confirmed', ['sis' => 'Model code in the Ren Zhong Motor NHTSA record. Size is from the code. Factory link unverified.', 'src' => [$vRenzhong]]),
    ],

    'denago-gotrax' => [
        'name' => 'Denago / Gotrax', 'aliases' => ['Denago', 'Gotrax', 'GoTrax'],
        'pick' => 'Denago / Gotrax', 'region' => 'us',
        'importer' => '',
        'factory' => 'Zhejiang Taotao Vehicles Co., Ltd.',
        'site' => '',
        'parts' => 'unknown',
        'parts_note' => 'Not researched.',
        'vin_note' => 'Both makes are registered under **L9N**, the TaoTao factory code.',
        'summary' => 'Denago and Gotrax are two makes registered by the TaoTao factory, so a machine with either badge and an L9N VIN was built by Zhejiang Taotao Vehicles. That is all we know: the importers, parts sources and specs were not researched.',
        'status' => 'confirmed', 'src' => [$vTao],
        'models' => $names(['DX1', 'Rift'], 'confirmed', ['sis' => 'Model name in the TaoTao factory NHTSA record under the Denago and Gotrax makes. No specs were read.']),
    ],
];
