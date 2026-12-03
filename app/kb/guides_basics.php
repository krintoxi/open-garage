<?php
// Basics guides: how Chinese scooters work, faults and fixes, set-up and maintenance, and the industry behind them.
// Researched 2026-12-02 and 2026-12-03. Values are as read on the page cited next to them. Kymco Agility 50 manual
// values are the original-design reference for the GY6 50 layout, not clone data: a clone may differ.
if (!defined('APP_ROOT')) { http_response_code(403); exit('Forbidden'); }
$k = fn(int $n, string $what) => ['Kymco Agility 50 workshop manual: ' . $what, 'https://www.bike-parts-kymco.uk/catalog/Workshop-Manual/agility-50-Workshop-Manual/page' . $n];
$f = fn(string $label, string $page) => ['49ccScoot FAQ: ' . $label, 'https://www.49ccscoot.com/faq/' . $page . '.html'];
$epaYear = fn(int $y) => ['EPA: ' . $y . ' vehicle and engine case resolutions', 'https://www.epa.gov/enforcement/' . $y . '-clean-air-act-vehicle-and-engine-enforcement-case-resolutions'];
$cfr40 = fn(string $sec) => ['Cornell LII: 40 CFR ' . $sec, 'https://www.law.cornell.edu/cfr/text/40/' . $sec];
$cfr49 = fn(int $part) => ['govinfo: 49 CFR part ' . $part, 'https://www.govinfo.gov/content/pkg/CFR-2023-title49-vol6/xml/CFR-2023-title49-vol6-part' . $part . '.xml'];
$wpgy6 = ['Wikipedia: GY6 engine', 'https://en.wikipedia.org/wiki/GY6_engine'];
$wpcg = ['Wikipedia: Honda CG125', 'https://en.wikipedia.org/wiki/Honda_CG125'];
$wpind = ['Wikipedia: Motorcycle industry in China', 'https://en.wikipedia.org/wiki/Motorcycle_industry_in_China'];
$wpznen = ['Wikipedia: Znen', 'https://en.wikipedia.org/wiki/Znen'];
$wpgen = ['Wikipedia: Genuine Scooters', 'https://en.wikipedia.org/wiki/Genuine_Scooters'];
$bdSpark = ['Buggy Depot: GY6 no-spark guide', 'https://www.buggydepot.com/tech-center/gy6-150cc-ignition-troubleshooting-guide-no-spark/'];
$bdDc = ['Buggy Depot: DC CDI pinout', 'https://www.buggydepot.com/tech-center/pinout-diagram-dc-cdi/'];
$bdChoke = ['Buggy Depot: how the GY6 automatic choke works', 'https://www.buggydepot.com/tech-center/150cc-gy6-automatic-choke-how-it-works/'];
$bdStator = ['Buggy Depot: GY6 stator installation', 'https://www.buggydepot.com/tech-center/gy6-150cc-stator-installation-guide/'];
$bdValve = ['Buggy Depot: adjusting GY6 valves', 'https://www.buggydepot.com/tech-center/adjusting-gy6-valves/'];
$q9 = ['Q9 PowerSports: adjusting valves, 50cc and 150cc', 'https://q9powersportsusa.com/blogs/technical-support-q9-powersports-usa/adjust-valves-50cc-150cc-4'];
$sfValve = ['Scooter Focus: valve clearance', 'https://scooterfocus.bobatkins.com/scooter_valve_clearance.html'];
$sfWmi = ['Scooter Focus: Chinese scooter manufacturers', 'https://scooterfocus.bobatkins.com/chinese_scooter_manufacturers.html'];
$danValve = ['Dan\'s Motorcycle: valve clearance', 'https://www.dansmc.com/valveclearence.htm'];
$danChina = ['Dan\'s Motorcycle: Chinese bikes', 'https://www.dansmc.com/china_bikes.htm'];
$danChain = ['Dan\'s Motorcycle: rear chain', 'https://www.dansmc.com/rearchain.htm'];
$pdi = ['bike.cc: post-delivery inspection guide', 'https://bike.cc/pages/post-delivery-inspection-guide-pdi'];
$itrCarb = ['It Is The Ride forum: 4T carb tuning', 'https://itistheride.boards.net/thread/12/4ts-carb-tuning'];
$itrPet = ['It Is The Ride forum: vacuum petcock', 'https://itistheride.boards.net/thread/2123/manual-control-vacuum-petcock-more'];
$itrPdi = ['It Is The Ride forum: 5000 mile PDI', 'https://itistheride.boards.net/thread/5570/5000-mile-pdi'];
$itrStator = ['It Is The Ride forum: 150cc stator output', 'https://itistheride.boards.net/thread/4575/150cc-4t-stator-output'];
$itrCharge = ['It Is The Ride forum: battery charging', 'https://itistheride.boards.net/thread/3792/battery-charging'];
$itrAtm = ['It Is The Ride forum: Tao ATM50 maintenance advice', 'https://itistheride.boards.net/thread/5648/advice-tao-atm50-maintenance-etc'];
$itrKymco = ['It Is The Ride forum: 2007 Kymco Agility starting issues', 'https://itistheride.boards.net/thread/10976/2007-kymco-agility-starting-issues'];
$itrEagle = ['It Is The Ride forum: Xingyue Eagle cranks, no start', 'https://itistheride.boards.net/thread/8085/used-xingyue-eagle-cranks-start'];
$bobcat = ['Bobcats Recreation: troubleshooting your scooter', 'https://id3551.securedata.net/bobcatsrecreation/Troubleshooting_your_scooter.htm'];
$dink = ['Kymco Dink 50/125 workshop manual: auto bystarter', 'https://www.pieces-kymco.com/catalogue/Manuel-Atelier/dink-50-125-1-Manuel-Atelier/page286'];
$atm = ['TaoTao ATM50-A1 owner\'s manual', 'https://www.manualslib.com/manual/1090554/Taotao-Atm50-A1.html'];
$atm13 = ['TaoTao ATM50-A1 owner\'s manual: starting', 'https://www.manualslib.com/manual/1090554/Taotao-Atm50-A1.html?page=13'];
$atm38 = ['TaoTao ATM50-A1 owner\'s manual: specifications', 'https://www.manualslib.com/manual/1090554/Taotao-Atm50-A1.html?page=38'];
$qu = ['TaoTao Quantum 150 owner\'s manual', 'https://www.manualslib.com/manual/1192249/Taotao-Quantum-150.html'];
$qu23 = ['TaoTao Quantum 150 owner\'s manual: specifications', 'https://www.manualslib.com/manual/1192249/Taotao-Quantum-150.html?page=23'];
$ds = ['Italika DS150 owner\'s manual', 'https://www.manualslib.es/manual/100861/Italika-Ds150.html'];
$ds28 = ['Italika DS150 owner\'s manual: services', 'https://www.manualslib.es/manual/100861/Italika-Ds150.html?page=28'];
$z = ['Italika 150Z owner\'s manual', 'https://www.manualslib.es/manual/43520/Italika-150Z.html'];
$z14 = ['Italika 150Z owner\'s manual: oil', 'https://www.manualslib.es/manual/43520/Italika-150Z.html?page=14'];
$z24 = ['Italika 150Z owner\'s manual: page 24', 'https://www.manualslib.es/manual/43520/Italika-150Z.html?page=24'];
$z28 = ['Italika 150Z owner\'s manual: services', 'https://www.manualslib.es/manual/43520/Italika-150Z.html?page=28'];
$serp60 = ['Serpento Forza 150 manual: troubleshooting', 'https://manualslib.es/manual/372985/Serpento-Forza-150.html?page=60'];
$serp116 = ['Serpento Forza 150 manual: valve clearance', 'https://manualslib.es/manual/372985/Serpento-Forza-150.html?page=116'];
$cg10 = ['Honda CG125 service manual: specifications', 'https://www.manualslib.com/manual/2769529/Honda-Cg125.html?page=10'];
$cg109 = ['Honda CG125 service manual: revised schedule', 'https://www.manualslib.com/manual/2769529/Honda-Cg125.html?page=109'];
$itaMan = ['Italika: user manuals', 'https://www.italika.mx/manuales-de-usuario'];
$itaWar = ['Italika: warranty policy', 'https://www.italika.mx/poliza-de-garantia'];
$e15 = ['EPA: E15 fuel registration', 'https://www.epa.gov/fuels-registration-reporting-and-compliance-help/e15-fuel-registration'];
$e15moto = ['EPA: questions on motorcycle fueling', 'https://www.epa.gov/fuels-registration-reporting-and-compliance-help/frequent-questions-related-motorcycle-fueling'];
$psb = ['Powersports Business: Bintelli interview (2012)', 'https://powersportsbusiness.com/?p=14479'];
$buzz = ['2strokebuzz: Lance and SYM', 'https://2strokebuzz.com/?p=7254'];

return [
    // ------------------------------------------------------------------ How they work
    'how-it-works' => [
        'group' => 'How they work', 'title' => 'How a Chinese scooter works, in plain terms',
        'summary' => 'Most Chinese scooters use one engine design, the GY6, with a belt drive and a simple carburetor. This guide walks through each system as far as our sources go.',
        'sections' => [
            ['h' => 'One engine design, copied many times', 'status' => 'unverified',
             'p' => ['Most four-stroke Chinese scooters use an engine known as the GY6. Wikipedia says it began as a Honda design (the KCW125), which KYMCO in Taiwan turned into a standard model with Honda\'s help. Other Taiwanese makers copied it, then Chinese makers did.',
                 'The same article gives the engine codes: 139QMA and 139QMB are the 50cc engines, and 152QMI and 152QMJ are the 125cc ones. The letter pairs differ in the length of the belt-drive housing. This history comes from Wikipedia alone.',
                 'Because the design is shared, a part is chosen by engine type and size, not by the brand on the bodywork.'],
             'src' => [$wpgy6]],
            ['h' => 'The engine', 'status' => 'confirmed',
             'p' => ['It is a single cylinder, cooled by air. A fan on the flywheel blows air through plastic shrouds around the cylinder. The camshaft sits in the head and is driven by a chain. Wikipedia describes this layout, and the Kymco Agility 50 workshop manual lists the same features for the original design.',
                 'The oil system has no paper filter. A mesh screen with a spring sits behind the drain plug. It is cleaned and refitted at an oil change. A dealer set-up guide says this, and the Kymco and Italika service lists both include cleaning the screen.'],
             'list' => [
                 ['A scooter with a belt drive has no clutch running in the engine oil, so motorcycle-specific (JASO MA) oil is not required. A geared motorcycle with a wet clutch does need it.', 'reported', [$f('4-stroke oil', '4Toil')]],
                 ['Because the cooling depends on the fan and shrouds, a missing shroud or a damaged fan takes the cooling away. This is the researcher\'s inference from the cooling type; no source read says it in those words.', 'unverified', [$k(3, 'specifications')]],
             ],
             'src' => [$wpgy6, $k(3, 'specifications'), $pdi, $k(36, 'maintenance schedule'), $ds28]],
            ['h' => 'The drive: variator, belt and clutch (CVT)', 'status' => 'reported',
             'p' => ['There are no gears to change. A rubber belt inside the swingarm case carries power from the engine to the rear wheel. The parts our sources name are the variator with its roller weights, the belt, a torque spring, and a clutch with shoes that grip a bell.',
                 'A step-by-step account of how the pulleys change ratio was not in our research, so this guide does not give one. What the sources do say is listed below.'],
             'list' => [
                 ['The belt drive sits inside the swingarm (confirmed layout: Wikipedia and the Kymco manual agree).', 'confirmed', [$wpgy6, $k(3, 'specifications')]],
                 ['Roller weights set the engine speed during acceleration. Lighter rollers raise it, heavier ones lower it. The aim is to hold the engine where it makes its power. Rollers with flat spots need replacing.', 'reported', [$f('roller weight', 'whatweight')]],
                 ['The clutch has shoes that grip a bell. Worn shoes or stretched spring holes make it engage at lower engine speed. A glazed clutch or bell slips.', 'reported', [$f('slow launch', 'slowlaunch')]],
                 ['A belt code reads length, width, angle. For example 788-17-28 is 788 mm long, 17 mm wide, with a 28 degree side angle. The code is printed on the belt.', 'reported', [$f('which belt', 'whatbelt')]],
                 ['On a 50cc engine, count the bolts on the belt cover to tell the case length: 8 bolts is a short case, 10 bolts is a long case.', 'reported', [$f('which belt', 'whatbelt')]],
                 ['The final drive gearbox has its own oil, separate from the engine oil. The Kymco Agility 50 uses SAE 90 gear oil, 0.10 litre at a change.', 'confirmed', [$k(41, 'final drive oil')]],
             ]],
            ['h' => 'Fuel: petcock, carburetor and enricher', 'status' => 'reported',
             'list' => [
                 ['**Vacuum petcock.** A valve at the tank with a diaphragm. It opens only when engine vacuum pulls on it, so fuel flows only while the engine turns. This is why a cracked or loose vacuum hose can stop the fuel. (The source thread is about a Honda scooter; the valve works the same way.)', 'reported', [$itrPet]],
                 ['**CV carburetor.** A constant-velocity sidedraft carburetor, usually a copy of the Keihin CVK. The Kymco manual lists a CVK carburetor for the original design.', 'confirmed', [$wpgy6, $k(3, 'specifications')]],
                 ['**Sealed carburetors.** Many clone carburetors have the mixture screw capped and a needle with a single groove. Owners either unseal them or fit an unsealed replacement.', 'reported', [$f('carb tuning', 'carbtune')]],
                 ['**Enricher ("auto choke").** It is not a choke. It does not close off air. It adds fuel through an extra passage for cold starts. Once the engine runs and it gets voltage, its needle grows and plugs that passage, usually within a couple of minutes.', 'reported', [$bdChoke]],
                 ['**Ballast resistor.** The enricher is fed through a resistor that protects it from high voltage at high engine speed. If the resistor fails, the enricher soon follows.', 'reported', [$bdChoke]],
             ]],
            ['h' => 'Ignition: stator, CDI and coil', 'status' => 'reported',
             'list' => [
                 ['**How the spark is made.** A pickup at the flywheel tells the CDI box when to fire. The CDI sends a pulse to the ignition coil, and the coil fires the plug. Because the trigger is on the flywheel, the plug fires on every turn of the engine.', 'confirmed', [$wpgy6, $k(3, 'specifications')]],
                 ['**AC CDI and DC CDI.** An AC CDI is powered directly by its own winding in the stator. A DC CDI is powered by the battery through the key switch. They are not interchangeable: the wrong type can blow fuses.', 'reported', [$bdSpark, $bdDc]],
                 ['**Timing is not adjustable.** The CDI sets it. On the Kymco Agility 50 it is 13 degrees before top dead centre at 1,700 rpm and 28 degrees at 4,000 rpm. If timing is wrong, the manual says to check the CDI and generator, not to adjust anything.', 'confirmed', [$k(163, 'ignition system')]],
                 ['**Kill line.** On a 6-pin AC CDI, one pin is the kill line from the key switch. A fault in that wiring stops the spark even when every ignition part is good.', 'reported', [$bdSpark]],
             ]],
            ['h' => 'Charging', 'status' => 'reported',
             'p' => ['The stator makes alternating current. The regulator/rectifier turns one feed into regulated direct current for the battery and limits the voltage of the lighting feed. On common GY6 wiring, yellow is the lighting feed and white is the charging feed. The Kymco manual uses the same colour roles: red battery, green earth, yellow lighting, white charging.',
                 'Wire colours can differ on your scooter. Check with a meter before trusting a colour.'],
             'src' => [$itrStator, $k(156, 'regulator/rectifier')]],
            ['h' => 'Brakes',
             'p' => ['Our research did not cover how the brakes on these scooters are built or how they work, so this guide does not describe them. Only these service points were sourced.'],
             'list' => [
                 ['Kymco Agility 50: brake-lever free play 10 to 20 mm (the dash was missing in the scanned text), and the brake system is inspected every 1,000 km.', 'confirmed', [$k(35, 'service data'), $k(36, 'maintenance schedule')]],
                 ['Community schedule: check fluid level and wear every 2,500 miles or yearly; replace brake fluid every 5,000 miles or 2 years.', 'reported', [$f('maintenance', 'maintenance')]],
                 ['The TaoTao ATM50-A1 manual\'s start procedure is: key on, hold a brake lever, press the start button.', 'confirmed', [$atm13]],
                 ['So a brake-lever switch is worth checking when the start button does nothing. This is the researcher\'s inference from that procedure.', 'unverified', [$atm13]],
             ]],
            ['h' => 'Small geared motorcycles (CG type)', 'status' => 'unverified',
             'p' => ['Many small Chinese and Latin American motorcycles copy the Honda CG125 engine. Wikipedia says Honda designed it with pushrods instead of an overhead cam, and a washable foam air filter, for markets where riders did little maintenance. The design has been widely copied, with variable build quality. This comes from Wikipedia alone.',
                 'These bikes have a gearbox, a clutch that runs in the engine oil, and a chain to the rear wheel. That is why their oil must be motorcycle oil (JASO MA): Italika specifies it for its 150Z geared motorcycle.'],
             'src' => [$wpcg, $z14, $f('4-stroke oil', '4Toil')]],
        ],
    ],

    // ------------------------------------------------------------------ Faults and fixes
    'no-start' => [
        'group' => 'Faults and fixes', 'title' => 'Scooter will not start: the checklist',
        'summary' => 'Work through fuel, vacuum, enricher, carburetor, spark, CDI, switches and battery in order, with the values to measure and where each value comes from.',
        'warn' => 'Many of the electrical values here come from the Kymco Agility 50 workshop manual, the original design that GY6 50 clones copy. No table of values for a Chinese clone engine was found. Use them as a guide, and trust a clear fault over a small difference in a number.',
        'sections' => [
            ['h' => 'The order to work in', 'status' => 'reported',
             'p' => ['An engine needs spark, compression and fuel. If the engine turns over but will not fire, one of the three is missing. If the starter does nothing at all, go straight to steps 7 and 8.'],
             'steps' => ['**Fuel:** is fresh fuel reaching the cylinder? Read the plug.',
                 '**Vacuum:** is the vacuum petcock opening, are the hoses on and whole, is the tank venting?',
                 '**Enricher:** is the "auto choke" working?',
                 '**Carburetor:** is the pilot jet clear, is the idle set?',
                 '**Spark:** is there a strong spark at the plug, with the right plug and gap?',
                 '**CDI, stator and coil:** if there is no spark, which part is at fault?',
                 '**Kill switch and interlocks:** key, kill switch, brake lever, side stand.',
                 '**Battery and charging:** is the battery charged, and is the scooter charging it?',
                 '**Compression and valves:** if all else is good, measure compression and check valve clearance.'],
             'src' => [$f('will not start', 'wontstart')]],
            ['h' => '1. Fuel', 'status' => 'reported',
             'list' => [
                 ['**Read the plug after cranking.** A wet plug means fuel is arriving. It may be flooded: crank with the plug out to clear it, then try with the throttle held open. A bone-dry plug means fuel is not reaching the cylinder. Go to steps 2 to 4.', 'reported', [$f('will not start', 'wontstart')]],
                 ['**Old fuel.** Petrol older than about two months, or with a varnish smell, is suspect. Drain a sample into a clear jar and look for a layer of water at the bottom.', 'reported', [$f('will not start', 'wontstart')]],
                 ['**Starting-fluid test.** If the engine fires briefly on a short spray into the intake and then dies, fuel is not arriving. From a troubleshooting sheet whose publisher is not shown.', 'unverified', [$bobcat]],
                 ['**A Latin American manual agrees on the causes.** For fuel not reaching the carburetor, the Serpento Forza 150 manual lists an empty tank, a closed or damaged fuel valve, and blocked passages or main fuel hose.', 'confirmed', [$serp60]],
                 ['**New scooter.** Look into the tank with a torch for packing foam or debris.', 'reported', [$pdi]],
             ]],
            ['h' => '2. Vacuum petcock, hoses and tank vent', 'status' => 'reported',
             'list' => [
                 ['**Test the petcock.** Apply vacuum by hand to its vacuum port and watch the fuel flow. One owner\'s petcock barely flowed under vacuum, and he suspected a worn diaphragm.', 'reported', [$itrPet]],
                 ['**A fix owners report.** Replace the vacuum petcock with a manual shut-off valve, and keep the fuel line short with no dips. If you do this, cap the unused vacuum port, or it becomes an air leak (the capping advice is the researcher\'s addition, not from the thread).', 'reported', [$itrPet]],
                 ['**Open vacuum line.** An uncapped vacuum line is a hard-start cause by itself. One owner of a 244cc scooter found a vacuum line unsealed, capped it, and the engine started at once.', 'reported', [$itrPdi]],
                 ['**Blocked tank vent.** It looks like fuel starvation after a full-throttle run. One Jonway owner cured it by venting the cap with a 1/8 inch hole.', 'reported', [$itrPet]],
             ]],
            ['h' => '3. Enricher ("auto choke")', 'status' => 'reported',
             'list' => [
                 ['**Symptom.** A failed enricher usually shows as an engine that starts and runs well cold, then runs, restarts or idles badly as it warms up, because it is stuck rich.', 'reported', [$bdChoke]],
                 ['**Bench test.** Take it off the carburetor and measure its overall length. Connect it to 12 V, wait 5 to 10 minutes, and measure again. The needle should have grown by about 3 mm. No growth: replace it.', 'reported', [$bdChoke]],
                 ['**Resistor.** The Kymco Agility 50 manual gives two resistors: a 5 W 12 ohm one that should read 11 to 13 ohms, and a 30 W 7.5 ohm one that should read 6 to 8 ohms. Which of the two feeds the enricher was not shown on the page. Kymco values.', 'confirmed', [$k(157, 'resistor inspection')]],
                 ['**Kymco blow test (Dink 50/125 manual).** Connect the yellow wire to battery positive and green/black to negative, wait 5 minutes, then blow into the enrichment hose: blocked means good. Disconnect, wait 30 minutes, blow again: open means good. This is a procedure for that Kymco model.', 'confirmed', [$dink]],
                 ['**Resistance in ohms.** A resistance figure for a GY6 clone enricher was not found. The Kymco Dink manual prints a limit that reads as "10" with the unit lost in the scan, so treat "about 10 ohms" with caution and rely on the 12 V test above.', 'unverified', [$dink]],
                 ['**Wiring hint.** On one wiring layout the enricher shares an earth with the tail light, so a working tail light with the enricher wires connected points to the enricher itself. From a sheet whose publisher is not shown.', 'unverified', [$bobcat]],
             ]],
            ['h' => '4. Carburetor', 'status' => 'reported',
             'list' => [
                 ['**Blocked pilot jet.** If turning the idle mixture screw either way makes no difference to the idle, the pilot jet and its passages are blocked and need cleaning.', 'reported', [$itrCarb]],
                 ['**Stored with fuel.** Carburetors that sit with fuel in them varnish up. Clean the jets and check gaskets and diaphragms after storage.', 'reported', [$f('maintenance', 'maintenance')]],
                 ['**Setting the idle mixture.** Warm the engine fully, about 5 minutes, so the enricher has closed. Move the mixture screw a quarter turn at a time toward the highest, smoothest idle, and wait about 10 seconds after each change. On these carburetors clockwise is leaner.', 'reported', [$itrCarb]],
                 ['**Wrong pilot jet.** If the best idle needs the screw fully in, or more than 3 to 4 turns out, the pilot jet is the wrong size or blocked. Read the number on the old jet before buying another.', 'reported', [$f('carb tuning', 'carbtune')]],
                 ['**Idle speed, from manuals.** Kymco Agility 50: 1,900 rpm, plus or minus 100. TaoTao Quantum 150: 1,700 rpm, plus or minus 100. The rear wheel must not turn at idle.', 'confirmed', [$k(39, 'idle speed'), $qu23]],
                 ['**Idle speed, from forums.** 1,500 to 1,800 rpm for 50 to 150cc (one forum); 1,500 to 2,000 rpm (another).', 'reported', [$itrCarb, $f('carb tuning', 'carbtune')]],
                 ['**Check the valves first.** Valve clearance changes how the engine breathes, so check it before chasing carburetor settings.', 'reported', [$itrCarb]],
             ]],
            ['h' => '5. Spark', 'status' => 'reported',
             'list' => [
                 ['**Spark test.** Pull the plug, refit the cap, hold the plug body on bare engine metal and crank. A healthy system gives a steady white, blue or purple spark. A weak orange or irregular spark points to an ignition fault.', 'reported', [$f('will not start', 'wontstart')]],
                 ['**Plug gap.** 0.6 to 0.7 mm. The Kymco manual and two independent sources agree.', 'confirmed', [$k(34, 'specifications'), $f('which plug', 'whatplug'), $bdSpark]],
                 ['**Plug type differs by source.** Kymco Agility 50 manual: NGK C7HSA (one page of the same manual names Champion P-RZ9HC). 49ccScoot: NGK CR7HS for the 139QMB and the GY6 125 to 150. TaoTao ATM50-A1 manual: a plug marked A7TC with a 0.7 mm gap. Read the number on the plug that came out.', 'confirmed', [$k(3, 'specifications'), $k(38, 'spark plug'), $f('which plug', 'whatplug'), $atm]],
                 ['**Fitting the plug.** Start it by hand so the aluminium head does not cross-thread, then tighten to 7 to 12 ft-lb according to a dealer set-up guide.', 'reported', [$pdi]],
             ]],
            ['h' => '6. No spark: CDI, stator and coil', 'status' => 'reported',
             'p' => ['First find out whether the scooter has an AC CDI or a DC CDI. An AC CDI is powered by a stator winding. A DC CDI is powered by the battery through the key switch. The stator output tests below do not apply to a DC system.'],
             'list' => [
                 ['**Rule out the switch wiring first (6-pin AC CDI).** Ground pin 4 to the engine and temporarily pull pin 5, the kill line, out of the plug. If the spark comes back, the fault is in the key switch or kill wiring, not the ignition parts. Pin 1 is the trigger input and pin 6 is the power from the stator.', 'reported', [$bdSpark]],
                 ['**Stator ignition winding.** Black/red wire unplugged, meter on AC volts, cranking: 20 to 100 V AC is normal. One owner measured 83 V AC.', 'reported', [$bdSpark, $bdStator]],
                 ['**Trigger (pickup).** Blue/yellow or blue/white wire, cranking: only a tiny AC reading is expected. The article gives 0.05 V AC in its steps and 0.01 V AC as a minimum; a second page calls about 0.2 V AC normal on a DC system. A digital meter averages a short pulse, so a small number is not a fault.', 'reported', [$bdSpark, $bdDc]],
                 ['**CDI output to the coil.** While cranking, roughly 5 to 30 percent below the stator ignition voltage. The lowest working reading the author had seen was about 18 V AC.', 'reported', [$bdSpark]],
                 ['**Coil primary resistance.** 0.1 to 1.0 ohm. Buggy Depot (GY6 150) and the Kymco Agility 50 manual agree. Buggy Depot adds that good coils have read 0.0 ohm, so resistance alone does not condemn a coil.', 'confirmed', [$bdSpark, $k(163, 'ignition system')]],
                 ['**Coil secondary resistance (Kymco manual only).** 7 to 12 kilohms with the plug cap, 3 to 5 kilohms without, at 20 C. The scanned text lost its dashes, so these ranges are a reading of that text.', 'unverified', [$k(163, 'ignition system')]],
                 ['**Pickup coil resistance (Kymco manual only).** 40 to 300 ohms at 20 C, read from scanned text without its dash. No figure for a GY6 clone pickup was found.', 'unverified', [$k(163, 'ignition system')]],
             ]],
            ['h' => '7. Kill switch and interlocks (starter does nothing)', 'status' => 'reported',
             'list' => [
                 ['**The TaoTao start procedure.** Key on, squeeze and hold the front or rear brake lever, then press the start button. This is from the ATM50-A1 owner\'s manual.', 'confirmed', [$atm13]],
                 ['**Brake-lever switch.** Because the starter needs a brake lever held, a faulty brake-lever switch is worth checking when the start button does nothing. This is the researcher\'s inference from the procedure above.', 'unverified', [$atm13]],
                 ['**Check in this order.** Kill switch at run, side stand fully up, key on, brake lever held firmly. A generic troubleshooting sheet lists these in that order and gives no test values. Its publisher is not shown.', 'unverified', [$bobcat]],
                 ['**Fuse and key switch.** Find the fuse on the battery positive lead and test it for continuity with a meter even if it looks good. Then confirm 12 V reaches the key switch and leaves it on the switched wire with the key on.', 'reported', [$f('no power', 'nojuice')]],
                 ['**Kymco\'s list for "no power".** Dead battery, disconnected battery cable, blown fuse, faulty ignition switch.', 'confirmed', [$k(153, 'battery and charging')]],
                 ['**Starter relay clicking.** In one thread, rapid clicking from the relay pointed first at the relay and its earth, and in the end at a weak battery. Members suggested measuring battery voltage while cranking.', 'reported', [$itrKymco]],
                 'Not found: a manual page describing a side-stand cut-out on a Chinese GY6 scooter, and a test procedure for the starter relay.',
             ]],
            ['h' => '8. Battery and charging values', 'status' => 'reported',
             'list' => [
                 ['**Battery voltage at rest (Kymco Agility 50, 12 V 4 Ah battery).** 13.1 V is fully charged. 12.3 V is undercharged.', 'confirmed', [$k(153, 'battery and charging')]],
                 ['**Charging the battery (same Kymco manual).** Standard charge 0.4 A for 5 to 10 hours (the dash was missing in the scanned text). Quick charge 4.0 A for 30 minutes.', 'confirmed', [$k(153, 'battery and charging')]],
                 ['**Charging voltage (Kymco Agility 50).** Regulated limit 14.5 V, plus or minus 0.5, at 5,000 rpm with a fully charged battery.', 'confirmed', [$k(153, 'battery and charging'), $k(155, 'charging system')]],
                 ['**Forum rule of thumb, GY6 150.** About 12 to 12.5 V with the engine off, and 13 V or more at 3,000 to 4,000 rpm. Less than that while running points at the regulator/rectifier.', 'reported', [$itrStator]],
                 ['**Battery flat overnight.** Put an ammeter in series on the negative lead. Up to 50 mA of draw is acceptable. More needs tracing by disconnecting one circuit at a time: alarm first, then the under-seat light, then a stereo.', 'reported', [$f('weak battery', 'weakbatt')]],
                 ['**New dry-shipped battery.** Fill with electrolyte, leave uncapped about 20 minutes, then charge at no more than 2 A, typically 4 to 6 hours.', 'reported', [$pdi]],
             ]],
            ['h' => '9. Compression and valves', 'status' => 'reported',
             'list' => [
                 ['**Compression, forum figures.** About 90 to 100 psi is the least at which a start can be expected. A strong engine shows about 150 psi or more. Measure with the throttle wide open while cranking.', 'reported', [$f('will not start', 'wontstart')]],
                 ['**Compression, Kymco Agility 50 manual.** 16 kg/cm2 (about 228 psi; the conversion is the researcher\'s) with the engine warm and the throttle open. Low compression causes it lists: leaking valves, valve clearance too small, leaking head gasket, worn rings or piston and cylinder. A high reading points to carbon build-up.', 'confirmed', [$k(35, 'service data'), $k(40, 'cylinder compression')]],
                 ['**Tight valves.** Valve clearance shrinks with use. Tight valves cause hard starting, loss of power, backfiring and poor idle. See the maintenance guide for the clearance values, which differ by source.', 'confirmed', [$q9, $bdValve, $danValve, $k(40, 'cylinder compression')]],
             ]],
        ],
    ],

    'common-faults' => [
        'group' => 'Faults and fixes', 'title' => 'Common faults, symptom by symptom',
        'summary' => 'Bogging, bad idle, worn belt and rollers, overheating, oil leaks, blown bulbs, hoses, loose fasteners, tyres and ethanol fuel: what each usually means and what to do.',
        'sections' => [
            ['h' => 'Bogs or hesitates when you open the throttle', 'status' => 'reported',
             'list' => [
                 ['**Lean signs.** A hollow bog when the throttle opens, an idle that hangs high before settling, surging, popping on deceleration, a hot engine, and a pale or very clean plug.', 'reported', [$f('symptoms', 'symptoms')]],
                 ['**Rich signs.** Sputtering, black smoke, poor fuel economy, a dark or wet plug, and in bad cases engine oil that smells of petrol.', 'reported', [$f('symptoms', 'symptoms')]],
                 ['**Quick test at idle.** Blip the throttle. If the engine speed dips below idle and then recovers, the idle mixture is rich. If it hangs high and falls slowly, it is lean.', 'reported', [$itrCarb]],
                 ['**Fix, first step.** Before any tuning, check that the vacuum and fuel hoses are connected and not cracked, and that the airbox and filter are fitted and whole. A missing or split hose lets in air the carburetor does not measure.', 'reported', [$f('carb tuning', 'carbtune')]],
                 ['**Usual causes, per a parts vendor.** A clogged carburetor, wrong float level, exhaust leaks and worn intake parts, more often than the enricher.', 'reported', [$bdChoke]],
                 ['**Bogs only at sustained full throttle.** This can be fuel starvation from the vacuum petcock (engine vacuum falls at full throttle) or from a tank cap that does not vent.', 'reported', [$itrPet]],
                 ['**Finding an intake leak.** Forum posts describe spraying carburetor cleaner briefly around the manifold and hose joints with the engine idling and listening for a change in engine speed, and report cracked manifolds found this way. Seen in search summaries only. Fire risk: keep the spray short and away from the exhaust.', 'unverified', [$itrEagle]],
             ]],
            ['h' => 'Will not idle, or idles badly', 'status' => 'reported',
             'list' => [
                 ['**Mixture screw makes no difference.** The pilot jet and its passages are blocked. Clean the carburetor.', 'reported', [$itrCarb]],
                 ['**Fine cold, bad when warm.** Suspect the enricher stuck rich. Test it on 12 V: the needle should grow about 3 mm in 5 to 10 minutes. One forum member fixed a running problem by cleaning the carburetor and replacing the enricher.', 'reported', [$bdChoke, $itrCarb]],
                 ['**Tight valves.** Poor idle and hard starting are symptoms of valves with too little clearance. Check clearance before tuning the carburetor.', 'confirmed', [$q9, $bdValve]],
                 ['**Idle speed, from manuals.** Kymco Agility 50 manual 1,900 rpm, TaoTao Quantum 150 manual 1,700 rpm, each plus or minus 100. The rear wheel must not turn at idle.', 'confirmed', [$k(39, 'idle speed'), $qu23]],
                 ['**Idle speed, from forums.** 1,500 to 2,000 rpm.', 'reported', [$itrCarb, $f('carb tuning', 'carbtune')]],
             ]],
            ['h' => 'Belt, rollers and clutch: wear signs', 'status' => 'reported',
             'list' => [
                 ['**Lost top speed.** A belt about 1 mm under its original width is enough to cost top speed or change the engine speed. Worn rollers, a tired rear pulley spring and belt dust also cost speed.', 'reported', [$f('not fast', 'notfast')]],
                 ['**Check these before blaming the belt drive.** Tyre pressure, compression (about 150 psi or better), tight valves, overdue basic maintenance.', 'reported', [$f('not fast', 'notfast')]],
                 ['**Belt limit.** Replace a belt that is 1 mm narrower than its original width, or cracked. Clean the case whenever the belt is changed.', 'reported', [$f('maintenance', 'maintenance')]],
                 ['**Slow take-off.** Worn clutch shoes or stretched spring holes lower the speed at which the clutch grips. A glazed clutch or bell slips and lets the engine speed flare. A thin or glazed belt slips on launch. Glazed clutch and bell surfaces can be scuffed with abrasive paper and cleaned with brake cleaner.', 'reported', [$f('slow launch', 'slowlaunch')]],
                 ['**Rollers.** Replace rollers that have flat spots. Stock weights vary from scooter to scooter and are not reliably published, so weigh the cleaned originals on a 0.1 g scale before ordering.', 'reported', [$f('roller weight', 'whatweight')]],
                 ['**Belt size.** Read the code off the old belt or measure it. The engine code alone does not guarantee the size. A substitute should be within a few mm of length, 0.5 mm of width and 2 degrees of angle.', 'reported', [$f('which belt', 'whatbelt')]],
                 ['**Belt brand.** Unbranded belts are reported to fail early; Bando and Gates are the makes owners recommend. One owner reports counterfeit Gates belts in circulation.', 'reported', [$f('which belt', 'whatbelt'), $itrPdi]],
                 ['**What the Kymco manual does.** It lists the drive belt as an item to inspect for cracks and wear at scheduled services. The page read gives no fixed replacement distance.', 'confirmed', [$k(41, 'drive belt')]],
             ]],
            ['h' => 'Overheating', 'status' => 'reported',
             'list' => [
                 ['**Lean mixture.** This is the overheating cause our sources describe: a hot cylinder head, then knocking. Fix the lean running first (see bogging above).', 'reported', [$f('symptoms', 'symptoms')]],
                 ['**Tight valves.** A valve with no clearance cannot seat fully and cannot pass its heat to the seat, so it burns.', 'reported', [$danValve]],
                 ['**Cooling shrouds and fan.** These engines are cooled by a fan and shrouds (the Kymco manual confirms forced-air cooling). That a missing shroud or damaged fan removes the cooling is an inference; no source read states it.', 'unverified', [$k(3, 'specifications')]],
                 ['**Neglect.** One mechanic describes a two-year-old Chinese ATV that came in with almost no coolant and syrup-like oil, with a melted piston and a bent valve.', 'reported', [$danChina]],
                 'Not found: other overheating causes stated in a source, such as blocked shrouds or low oil.',
             ]],
            ['h' => 'Oil leaks', 'status' => 'reported',
             'p' => ['A list of the typical leak points on a GY6 engine was not found. These are the checks the sources do give.'],
             'list' => [
                 ['After any engine-oil or gear-oil change, run the engine briefly and check the drain and fill plugs for seepage.', 'reported', [$pdi]],
                 ['Do not over-tighten the drain plug: the aluminium case strips easily. Keep the screen and spring behind it, clean them and refit them.', 'reported', [$pdi]],
                 ['Fit a new valve-cover gasket after a valve adjustment and check it for leaks on the first warm-up.', 'reported', [$q9]],
                 ['The float-bowl drain screw on the carburetor can back out and dump fuel. A dealer guide says to remove it, apply blue threadlocker, let it set and refit it.', 'reported', [$pdi]],
             ]],
            ['h' => 'Bulbs keep blowing, or the battery will not charge', 'status' => 'reported',
             'list' => [
                 ['**Bulbs blowing, often several at once and getting brighter first.** The regulator/rectifier is no longer limiting voltage. Measure at the lamp connector while revving to about 6,000 rpm: a healthy regulator holds about 15 V or less. Before replacing it, check that the lamp earth reads near 0 ohms to battery negative.', 'reported', [$f('lights blow', 'lightsblow')]],
                 ['**Not charging.** With the stator output good but under 13 V DC at the battery when revved, the regulator/rectifier is at fault. Forums call a failed regulator a common cause.', 'reported', [$itrStator, $itrCharge]],
                 ['**Checking the stator.** With the regulator unplugged, the two stator feeds (white and yellow, each to earth) should read close to each other. A clearly low one condemns the stator. Do not rev hard with the regulator unplugged. One owner of a 6-pole GY6 150 measured 20 to 25 V AC on each at idle and 35 to 45 V AC at 4,000 to 5,000 rpm.', 'reported', [$itrStator, $itrCharge]],
                 ['**Stator resistance (Kymco Agility 50 manual, 20 C).** Charging coil, white wire to engine earth: 0.2 to 1.2 ohms. Lighting coil, yellow to earth: 0.1 to 1.0 ohm. The dashes were missing in the scanned text. A table for the GY6 150 was not found.', 'confirmed', [$k(157, 'stator inspection')]],
                 ['**Charging targets (Kymco Agility 50 manual).** Charging limit 14.5 V, plus or minus 0.5, at 5,000 rpm with a full battery. Lighting limit 13.1 V, plus or minus 0.5 (another page of the same manual says 12 to 14 V).', 'confirmed', [$k(153, 'battery and charging'), $k(155, 'charging system')]],
                 ['**Kymco checks at the regulator plug (4 pins).** Red to earth shows battery voltage. Green to earth has continuity. Yellow and white to earth each show the stator resistance.', 'confirmed', [$k(156, 'regulator/rectifier')]],
                 ['**The replacement regulator must match the stator.** Measure white or yellow to earth. A couple of ohms means an earthed stator; an open reading means a floating one. Each needs a different regulator, and 4-pin regulators also differ in pin order.', 'reported', [$itrStator]],
                 ['**Earth the regulator.** Its body must be bolted to a clean frame earth. An unearthed regulator behaves erratically.', 'reported', [$itrCharge]],
                 ['**After fitting a stator.** Wires routed wrongly under the clamp or touching the flywheel are cut within minutes. A long shroud bolt in a fan-bolt hole can gouge the windings. Use a proper flywheel puller, not a three-jaw puller.', 'reported', [$bdStator]],
             ]],
            ['h' => 'Fuel and vacuum hoses', 'status' => 'reported',
             'list' => [
                 ['**Forum view.** Replace the factory fuel lines with quality line, because the cheap ones go gummy and shed debris into the carburetor, and fit a new fuel filter.', 'reported', [$itrAtm]],
                 ['**Dealer guide view.** Replacing the fuel line, vacuum line and filter is now optional and less necessary than it once was. Use quality hose if you do.', 'reported', [$pdi]],
                 ['**Inspection.** Check all hoses for cracks every 5,000 miles or 2 years, and fuel hoses and the filter every 2,500 miles or yearly.', 'reported', [$f('maintenance', 'maintenance')]],
             ]],
            ['h' => 'Loose fasteners', 'status' => 'reported',
             'list' => [
                 ['Go over every frame nut and bolt. Refit loose ones with blue (medium) threadlocker, but not on engine bolts or drain plugs. Threadlock the exhaust bolts.', 'reported', [$pdi]],
                 ['Keep checking: one community schedule puts a loose-fastener check every 250 miles or two weeks.', 'reported', [$f('maintenance', 'maintenance')]],
                 ['Check that frame earth points sit on bare metal, not paint, and tie the wiring away from hot or moving parts. The dealer guide says this prevents many of the electrical faults owners report.', 'reported', [$pdi]],
             ]],
            ['h' => 'Tyres', 'status' => 'reported',
             'p' => ['No source read discussed the quality of the tyres fitted at the factory or recommended replacement brands. Only pressures were sourced. Use the figure in your own manual, and never go over the maximum printed on the tyre.'],
             'list' => [
                 ['TaoTao ATM50-A1 manual: 32 psi front and rear. Italika DS150 manual: 28 front and 30 rear solo, 30 and 32 loaded, cold.', 'confirmed', [$atm38, $ds]],
                 ['Kymco Agility 50 manual: 1.5 kg/cm2 front and 2.0 rear solo (about 21 and 28 psi), 1.75 and 2.25 two-up (about 25 and 32 psi). The psi conversions are the researcher\'s.', 'confirmed', [$k(35, 'service data')]],
                 ['49ccScoot quotes 32 to 36 psi as typical and warns never to exceed the sidewall figure.', 'reported', [$f('maintenance', 'maintenance')]],
                 ['On delivery: check for damage, snug the valve cores, and inflate to about 90 percent of the sidewall maximum, for example 27 psi on a 30 psi tyre.', 'reported', [$pdi]],
             ]],
            ['h' => 'Ethanol fuel and octane', 'status' => 'confirmed',
             'list' => [
                 ['**No E15.** In the US, fuel with 15 percent ethanol may not legally be used in motorcycles or in small non-road engines. Use E10 or ethanol-free.', 'confirmed', [$e15, $e15moto]],
                 ['**Shared-hose pumps.** At a pump that shares one hose for E10 and E15, the first fuel out can be over 10 percent ethanol. EPA\'s remedy is a 4-gallon minimum purchase at such pumps, which a scooter tank cannot take (a TaoTao Quantum 150 holds 6 litres). Use a pump that sells only E10 or ethanol-free.', 'confirmed', [$e15moto, $qu]],
                 ['**Owner experience with E10.** One long-term ATM50 owner ran 10 percent ethanol without major trouble but prefers ethanol-free. Another warns that factory fuel lines break down with ethanol and the stock carburetor gums up if fuel sits. Owners in the same thread disagree on whether ethanol matters at all.', 'reported', [$itrAtm]],
                 ['**Octane.** Chinese manuals quote RON, which reads about 4 to 6 points higher than the US pump number. So US regular 87 normally meets the requirement. Step up only if the engine knocks or has been modified.', 'reported', [$f('octane', 'octane')]],
                 ['**What the manuals say.** TaoTao ATM50-A1 and Quantum 150: 90 octane unleaded. Italika 150Z: 89 octane or higher.', 'confirmed', [$atm38, $qu23, $z]],
                 ['**Stale fuel.** Treat petrol more than about two months old as suspect.', 'reported', [$f('will not start', 'wontstart')]],
                 'Not found: a manufacturer or EPA statement describing the damage ethanol does to small carbureted engines.',
             ]],
        ],
    ],

    // ------------------------------------------------------------------ Maintenance
    'new-scooter-setup' => [
        'group' => 'Maintenance', 'title' => 'New scooter out of the crate: first-day checklist',
        'summary' => 'A scooter bought online arrives without dealer preparation, so the set-up work falls to the owner. This is the checklist a dealer guide and experienced owners give.',
        'warn' => 'The well-known forum set-up checklists could not be read. This guide comes mainly from one dealer guide (bike.cc) and forum threads. Where your owner\'s manual gives a figure, use the manual.',
        'sections' => [
            ['h' => 'Why this matters', 'status' => 'reported',
             'p' => ['One long-established mechanic sums it up: cheap Chinese machines are mostly soundly made, but they arrive without parts support, manuals or dealer preparation. If you buy online, you are the dealer, and the set-up work is yours.',
                 'In 2012 one importer told the trade press that Chinese scooters arriving unassembled or damaged was a standard complaint about the category, and that it assembled its own scooters at its warehouse before shipping to dealers.'],
             'src' => [$danChina, $psb]],
            ['h' => 'The checklist', 'status' => 'reported',
             'steps' => ['**Frame.** Inspect the welds for cracks. Contact the seller if you find any.',
                 '**Fasteners.** Go over every frame nut and bolt. Take out loose ones and refit them with blue (medium) threadlocker. Do not use it on engine bolts or drain plugs. Threadlock the exhaust bolts.',
                 '**Axle nuts.** Tighten to the figure in your manual. See the note on torque below: the sources disagree.',
                 '**Engine oil.** Drain the shipping oil and refill with fresh 15W-40. Fill by the dipstick, not by a fixed amount. Read the level with the dipstick pushed in to the threads but not screwed in. Use non-synthetic oil for the first 300 to 500 km.',
                 '**Oil screen.** Keep the mesh screen and spring behind the drain plug. Clean and refit them. Do not over-tighten the plug: the aluminium case strips easily.',
                 '**Gear oil.** Change it too. Fill until oil reaches the bottom of the fill hole. The guide prefers GL-5 and accepts GL-3.',
                 '**Leaks.** Run the engine briefly and check the drain and fill plugs for seepage.',
                 '**Battery.** A dry-shipped battery: fill with electrolyte, leave uncapped about 20 minutes, then charge at no more than 2 A, typically 4 to 6 hours.',
                 '**Fuel tank.** Look inside with a torch for packing foam or debris before the first fill.',
                 '**Carburetor drain screw.** Remove the float-bowl drain screw, apply blue threadlocker, let it set and refit. These screws back out and dump fuel.',
                 '**Hoses.** Check that every fuel and vacuum hose is connected. See the two views on replacing them below.',
                 '**Spark plug.** Check the gap (0.6 to 0.7 mm). Start the plug by hand, then 7 to 12 ft-lb. Swapping the factory plug for an NGK is a common optional upgrade.',
                 '**Electrical.** Check that frame earth points sit on bare metal, not paint: sand and refit if needed. Secure the multi-pin connectors and tie the wiring away from hot or moving parts.',
                 '**Tyres.** Check for damage, snug the valve cores, and inflate to about 90 percent of the sidewall maximum, for example 27 psi on a 30 psi tyre.',
                 '**Starting.** On a TaoTao ATM50-A1: key on, hold a brake lever, press the start button.'],
             'src' => [$pdi, $atm13, $f('4-stroke oil', '4Toil'), $k(34, 'specifications'), $f('which plug', 'whatplug')]],
            ['h' => 'Axle nut torque: sources disagree', 'status' => 'reported',
             'p' => ['This is a safety item, so both figures are shown. Use the figure in your own machine\'s manual where one exists.'],
             'table' => [['Source', 'Front axle nut', 'Rear axle nut', 'Status'],
                 ['bike.cc dealer guide, fallback when the manual gives nothing', '75 to 80 ft-lb, with a drop of threadlocker', 'not given', 'Reported'],
                 ['Kymco Agility 50 workshop manual (that model only)', '5.0 to 7.0 kgf-m (about 36 to 51 ft-lb)', '11 to 13 kgf-m (about 80 to 94 ft-lb)', 'Confirmed as manual data; ft-lb conversions are the researcher\'s']],
             'src' => [$pdi, $k(35, 'service data')]],
            ['h' => 'Hoses: two views', 'status' => 'reported',
             'list' => [
                 ['Dealer guide: replacing the fuel line, vacuum line and filter is now optional, less necessary than it once was. Use quality hose if you do.', 'reported', [$pdi]],
                 ['Forum members: replace the factory fuel lines with quality line, because the cheap ones go gummy and shed debris into the carburetor, and fit a new fuel filter.', 'reported', [$itrAtm]],
             ]],
            ['h' => 'Breaking in', 'status' => 'reported',
             'list' => [
                 ['One ATM50 owner with over 15,000 km: oil changes at 100 km, 500 km and 1,000 km, then every 1,000 km.', 'reported', [$itrAtm]],
                 ['49ccScoot: oil changes at about 20 miles, 100 to 200 miles and 500 miles, then every 500 miles. Mineral oil for the first 500 miles. Check valve clearance during break-in.', 'reported', [$f('break-in', 'break-in')]],
                 ['Kymco Agility 50 manual: first engine-oil and gear-oil change at 300 km on a new machine.', 'confirmed', [$k(36, 'maintenance schedule')]],
                 ['Italika 150Z manual: stay under 50 km/h, warm the engine 1 to 3 minutes, check the oil level often. Italika DS150: first service at 500 km or 1 month.', 'confirmed', [$z, $ds28]],
                 ['Re-check fasteners every 250 miles or two weeks.', 'reported', [$f('maintenance', 'maintenance')]],
             ]],
            ['h' => 'What was not found', 'status' => 'unverified',
             'p' => ['No trade source describing standard crate delivery or dealer preparation practice was found, apart from the one importer statement above. The forum set-up checklists (ScooterDoc, ScootDawg) are members-only or blocked reading. A checklist from one seller was read but covers ATVs and dirt bikes, so it was not used.'],
             'src' => [$psb]],
        ],
    ],
    'maintenance' => [
        'group' => 'Maintenance', 'title' => 'Maintenance schedules: GY6 50, GY6 150 and CG-type motorcycles',
        'summary' => 'What the manuals and the community say about oil, valves, belt, plug and filters, side by side. Where a manual page could not be read, the table says so.',
        'warn' => 'The manual pages are scanned images, so many cells could not be read. Nothing here is filled in by guesswork. Your own owner\'s manual comes first.',
        'sections' => [
            ['h' => 'GY6 50 class (139QMB)', 'status' => 'reported',
             'p' => ['Three columns: the Kymco Agility 50 workshop manual (the original design; a Kymco document, not a clone document), the TaoTao ATM50-A1 owner\'s manual, and the 49ccScoot community schedule (not a factory schedule). Manual values are confirmed as read; the community column is reported, which is why the section as a whole carries the weaker label.'],
             'table' => [['Item', 'Kymco Agility 50 manual', 'TaoTao ATM50-A1 manual', '49ccScoot (community)'],
                 ['First engine-oil change', '300 km on a new machine', 'not readable', 'about 20 miles, then 100 to 200 miles, then 500 miles'],
                 ['Engine oil after that', 'six changes within 12,000 km; exact distances not readable', 'not readable', 'every 1,000 miles or 6 months; many prefer 500 miles'],
                 ['Engine-oil grade', 'not on the pages read', 'SAE 15W-40 or 15W-30', '15W-40'],
                 ['Engine-oil amount', '0.7 L at a change, 0.85 L after a rebuild', 'not readable', '600 to 750 ml; fill by the dipstick'],
                 ['Oil screen', 'clean, twice within 12,000 km', 'not readable', ''],
                 ['Gear oil', 'first change at 300 km, then twice within 12,000 km; SAE 90; 0.10 L at a change', 'not readable', 'every 2,500 miles or 1 year; 70W-90 to 80W-90; 100 to 150 ml'],
                 ['Valve clearance check', 'adjust, four times within 12,000 km', 'not readable', 'every 2,500 miles or 1 year'],
                 ['Valve clearance, cold', 'intake 0.04 mm, exhaust 0.04 mm', 'intake 0.03 to 0.05 mm, exhaust 0.05 to 0.07 mm', 'none given'],
                 ['Drive belt', 'inspect at scheduled services', 'not readable', 'inspect every 2,500 miles or 1 year; replace at 1 mm under original width'],
                 ['Air filter', 'replace every 2,000 km (paper element, do not wash); sooner in dust or rain', 'not readable', 'clean or replace every 1,000 miles or 6 months'],
                 ['Spark plug', 'clean, replace if needed, every 3,000 km; NGK C7HSA; gap 0.6 to 0.7 mm', 'plug marked A7TC; gap 0.7 mm', 'check every 1,000 miles or 6 months; CR7HS; gap 0.024 to 0.028 in'],
                 ['Brakes', 'inspect every 1,000 km', 'not readable', 'level and wear every 2,500 miles or 1 year; new fluid every 5,000 miles or 2 years'],
                 ['Carburetor', 'inspect and clean on schedule; idle 1,900 rpm, plus or minus 100', 'not readable', 'idle check every 1,000 miles; clean every 5,000 miles or 2 years, or each season'],
                 ['Fasteners', 'inspect on schedule', 'not readable', 'every 250 miles or 2 weeks'],
                 ['Tyre pressure, front / rear', '1.5 / 2.0 kg/cm2 solo; 1.75 / 2.25 two-up', '32 psi front and rear', '32 to 36 psi typical'],
                 ['Fuel', '', '90 octane unleaded', 'US 87 is normally enough']],
             'src' => [$k(36, 'maintenance schedule'), $k(35, 'service data'), $k(34, 'specifications'), $k(38, 'spark plug'), $k(39, 'valve clearance and idle'), $k(41, 'final drive oil'), $atm, $atm38, $f('maintenance', 'maintenance'), $f('4-stroke oil', '4Toil'), $f('gearbox oil', 'gearboxoil'), $f('which plug', 'whatplug'), $f('break-in', 'break-in')]],
            ['h' => 'Reading the Kymco schedule', 'status' => 'unverified',
             'p' => ['The Kymco schedule runs in steps of 1,000 km from 1,000 to 12,000 km. The marks could be counted but not placed: which column each mark sits in could not be read. From the counts, engine oil works out at about every 2,000 km and valve adjustment at about every 3,000 km. That is the researcher\'s arithmetic, not a figure printed in the manual.',
                 'The TaoTao ATM50-A1 schedule pages show the phrases "inspect every 1000 km" and "replace every 2000 km", but the item they belong to was not readable.',
                 'One ATM50 owner\'s practice: engine oil at 100, 500 and 1,000 km, then every 1,000 km; gear oil (80W-90) about every 3,000 km. That is one owner\'s report.'],
             'src' => [$k(36, 'maintenance schedule'), $atm, $itrAtm]],
            ['h' => 'GY6 125 and 150 class', 'status' => 'reported',
             'p' => ['Three columns: the TaoTao Quantum 150 owner\'s manual, the Italika DS150 owner\'s manual (a 149.6cc air-cooled belt-drive scooter sold in Mexico), and community or vendor guidance. Manual values are confirmed as read; the last column is reported.'],
             'table' => [['Item', 'TaoTao Quantum 150 manual', 'Italika DS150 manual', 'Community / vendors'],
                 ['First service', 'not readable', '500 km or 1 month', 'change the shipping oil at set-up; mineral oil for the first 300 to 500 km (bike.cc)'],
                 ['Service steps', 'not readable', '500 km/1 month, 2,000/3, 4,000/6, 6,000/9, 9,000/12, 12,000/15, 15,000/18, 18,000 km/21 months, whichever comes first', 'oil every 1,000 miles or 6 months, or 500 miles (49ccScoot)'],
                 ['Engine-oil grade', 'SAE 15W-40 or 15W-30', 'Italika 4T oil; grade not readable', '15W-40'],
                 ['Engine-oil amount', 'not readable', 'not readable', '750 to 900 ml (49ccScoot); about 750 ml (bike.cc); fill by the dipstick'],
                 ['Oil screen', '', 'service item: inspect and clean', 'clean and refit screen and spring at every change (bike.cc)'],
                 ['Gear oil', 'SAE 85/90; amount not readable', 'leak check listed; amount not readable', '100 to 150 ml, 70W-90 to 80W-90, every 2,500 miles or 1 year (49ccScoot)'],
                 ['Valve clearance check', 'not readable', 'service item, adjust if needed; which services not readable', 'every 2,500 miles or 1 year (49ccScoot); every 3,000 to 4,000 miles or each season (Q9)'],
                 ['Valve clearance, cold', 'intake 0.05 mm, exhaust 0.05 mm', 'not readable', 'see the valve clearance table below'],
                 ['Drive belt', 'not readable', 'interval not readable', 'inspect every 2,500 miles; read the size off the old belt'],
                 ['Air filter', 'interval not readable', 'service item: inspect and clean', 'every 1,000 miles or 6 months'],
                 ['Spark plug', 'not readable', 'service item: replace; which services not readable', 'CR7HS; gap 0.6 to 0.7 mm'],
                 ['Idle speed', '1,700 rpm, plus or minus 100', 'idle check at every service', '1,500 to 1,800 rpm'],
                 ['Tyre pressure', '33 psi and 36 psi appear; which is front or rear not readable', '28 / 30 psi solo, 30 / 32 psi loaded (front / rear, cold)', '32 to 36 psi typical'],
                 ['Fuel', '90 octane unleaded; 6 L tank', '', '']],
             'list' => ['The Italika DS150 manual says that skipping the preventive services voids the warranty.'],
             'src' => [$qu, $qu23, $ds, $ds28, $f('maintenance', 'maintenance'), $f('4-stroke oil', '4Toil'), $f('gearbox oil', 'gearboxoil'), $f('which belt', 'whatbelt'), $pdi, $q9, $bdValve, $itrCarb]],
            ['h' => 'Valve clearance: the sources side by side', 'status' => 'reported',
             'p' => ['The sources do not agree, and this guide does not pick a winner. The factory manuals give tight clearances (0.03 to 0.07 mm). US vendor guides run looser (0.05 to 0.15 mm). That comparison is the researcher\'s reading of the table. Follow the owner\'s manual for your own machine when one exists. A manual titled for the 157QMJ or 139QMB engine itself was not reached.',
                 'All values are for a cold engine.'],
             'table' => [['Source', 'Engine', 'Intake', 'Exhaust', 'Status'],
                 ['Kymco Agility 50 workshop manual', '50cc (original design)', '0.04 mm', '0.04 mm', 'Confirmed (manual; adjust below 35 C)'],
                 ['TaoTao ATM50-A1 owner\'s manual', '50cc scooter', '0.03 to 0.05 mm', '0.05 to 0.07 mm', 'Confirmed (manual; labels partly unreadable)'],
                 ['TaoTao Quantum 150 owner\'s manual', '150cc', '0.05 mm', '0.05 mm', 'Confirmed (manual)'],
                 ['Serpento Forza 150 manual (Latin America)', '150cc, engine type not established', '0.04 to 0.05 mm', '0.05 to 0.06 mm', 'Confirmed as manual text'],
                 ['Buggy Depot valve guide', 'GY6 150', '0.002 to 0.004 in (0.05 to 0.10 mm)', '0.003 to 0.006 in (0.08 to 0.15 mm)', 'Reported'],
                 ['Q9 PowerSports tech blog', '150cc', '0.08 to 0.10 mm', '0.10 to 0.15 mm', 'Reported'],
                 ['Q9 PowerSports tech blog', '50cc', '0.08 to 0.10 mm', '0.10 to 0.13 mm', 'Reported'],
                 ['Scooter Focus', '150cc and 50cc', 'about 0.004 in (150); 0.002 in "seen recommended" (50)', 'same', 'Reported'],
                 ['Honda CG125 service manual', 'CG125 (pushrod original)', '0.08 mm; the scan was jumbled, so check which valve', 'see left', 'Unverified']],
             'src' => [$k(39, 'valve clearance and idle'), $atm38, $qu23, $serp116, $bdValve, $q9, $sfValve, $cg10]],
            ['h' => 'Why valve clearance matters, and how to set it', 'status' => 'confirmed',
             'list' => [
                 ['**Clearance shrinks, it does not grow.** Valves bed into their seats with use. At zero clearance the valve cannot seat fully, cannot shed heat into the seat, and burns.', 'reported', [$danValve]],
                 ['**Tight valves.** Hard starting, loss of power, backfiring, poor idle, and in the end a burnt valve.', 'confirmed', [$q9, $bdValve, $k(40, 'cylinder compression')]],
                 ['**Loose valves.** Ticking, less power, extra wear in the valve gear.', 'confirmed', [$q9, $sfValve]],
                 ['**The essentials.** Engine stone cold, ideally left overnight. Piston at top dead centre on the compression stroke ("T" mark on the flywheel, both rockers loose). Slacken the locknut, set the screw to a light drag on the feeler gauge, hold the screw while you tighten the nut, then measure again, because tightening can shift the setting.', 'confirmed', [$danValve, $sfValve]],
                 ['**When unsure, slightly loose.** A faint tick is safer than silence.', 'reported', [$danValve]],
                 ['**Afterwards.** Fit a new valve-cover gasket and check for leaks on the first warm-up.', 'reported', [$q9]],
             ]],
            ['h' => 'Geared motorcycles: Italika 150Z', 'status' => 'confirmed',
             'p' => ['This table is from Italika\'s 150Z owner\'s manual: a 149cc, 5-speed, chain-drive motorcycle. The pages read do not say whether its engine is the pushrod CG type. Treat it as a guide to Italika\'s service pattern, not as data for the FT125 or FT150. The service steps, oil data and list of service items are confirmed as read. Which item is done at which service was not readable.'],
             'table' => [['Item', 'Italika 150Z owner\'s manual'],
                 ['Service steps', '500 km/1 month, 2,000 km/3 months, 4,000 km/6 months, 6,000 km/9 months, 9,000 km/12 months, 12,000 km/15 months, then every 3,000 km or 3 months, whichever comes first, counted from the sale date'],
                 ['Engine oil', 'changed at every service; at once after use in heavy dust'],
                 ['Engine-oil grade', 'Italika 4T oil, SAE 20W-50, API SG/SF, JASO MA'],
                 ['Engine-oil amount', '1.1 L'],
                 ['Drain-plug torque', '15 to 18 N-m (11 to 13 lb-ft)'],
                 ['Oil filter or strainer', 'service item: inspect and clean'],
                 ['Valve clearance', 'service item: inspect and adjust; value not readable'],
                 ['Spark plug', 'service item: replace; type and gap not readable'],
                 ['Air filter', 'service item: inspect and clean'],
                 ['Carburetor', 'service item: clean and adjust'],
                 ['Chain', 'service item: adjust and lubricate; slack 10 to 20 mm (read from broken-up text, unverified)'],
                 ['Brakes', 'service item: inspect and clean brake shoes; check brake-fluid level'],
                 ['Fasteners', 'service item: general re-tightening'],
                 ['Electrical', 'service item: charging rate, lights, battery fluid'],
                 ['Tyres', '80/90-17 front, 110/80-17 rear; 28 / 30 psi solo, 29 / 32 psi loaded (front / rear assignment inferred, unverified)'],
                 ['Fuel', '89 octane or higher; 14 L tank'],
                 ['Warranty', 'skipping the preventive services voids the warranty']],
             'list' => [
                 ['**Torque trap.** Italika\'s DS150 manual shows 15 to 18 N-m near its spark-plug text. The 150Z manual attaches the same figure to the oil drain plug. It is probably a drain-plug torque, not a spark-plug torque.', 'unverified', [$ds, $z14]],
             ],
             'src' => [$z, $z14, $z24, $z28]],
            ['h' => 'CG-type engines: what was not found', 'status' => 'unverified',
             'p' => ['**A factory schedule for a CG clone was not found.** Italika publishes the FT125 and FT150 manuals, its warranty policy and a service booklet on its site, but only as PDF files, which the research did not open. No readable schedule for any named CG clone turned up in two passes.',
                 'The nearest thing is Honda\'s own CG125, the design the clones copy. These figures are from a CG125 service manual hosted online, read from a jumbled scan. They apply to Honda\'s CG125 and not automatically to a clone.'],
             'list' => [
                 ['Honda CG125: engine and gearbox oil about 1.0 litre; spark plug gap 0.6 to 0.7 mm; valve clearance 0.08 mm cold (check which valve before relying on it).', 'unverified', [$cg10]],
                 ['Honda CG125, revised schedule for later models. Every 4 months or 4,000 km: air filter, brake wear, fuel-tap filter, side stand. Every 8 months or 8,000 km: those, plus a new spark plug and cleaning the centrifugal oil filter. Every year or 12,000 km: all of that, plus steering-head bearings and fork oil. The oil-change, valve and chain intervals are on pages not read.', 'confirmed', [$cg109]],
                 ['One CG125 variant has no drain plug and is drained through the oil-strainer cap.', 'confirmed', [$cg109]],
                 ['Where the Italika FT documents are: user manuals, warranty policy and service booklet on Italika\'s site (existence confirmed, contents not read).', 'confirmed', [$itaMan, $itaWar]],
             ]],
            ['h' => 'Chain care on geared motorcycles', 'status' => 'reported',
             'p' => ['This is one long-established mechanic\'s general advice, not a clone factory figure. Set about 1/2 inch (13 mm) of up-and-down play at the middle of the run, measured at the chain\'s tightest point. Lubricate often; he suggests every tank of fuel. Replace the chain and both sprockets together. A chain that can be pulled 1/4 inch or more off the back of the rear sprocket is finished. Line the wheel up with the swingarm marks.'],
             'src' => [$danChain]],
        ],
    ],

    // ------------------------------------------------------------------ The industry
    'who-builds-what' => [
        'group' => 'The industry', 'title' => 'Who builds what: the factories behind the brands',
        'summary' => 'A small number of Chinese factory groups build most scooters, and importers put their own names on them. This lists the groups and clusters, with the strength of each claim.',
        'warn' => 'Much of what is published about these factories comes from Wikipedia alone. Those claims are marked unverified. Confirmed means a primary source, or two independent sources that agree.',
        'sections' => [
            ['h' => 'Three regions', 'status' => 'unverified',
             'p' => ['Wikipedia\'s overview names three production regions: Guangdong province, Zhejiang province and the city of Chongqing, which it calls the largest motorcycle production centre in the world. It lists as major companies Jiangmen Dachangjiang (Haojue), Lifan, Loncin, Zongshen, Jialing, Jianshe, Qianjiang, Haojin, Shineray, Bashan, Jonway and Wuxi Futong.',
                 'The same article puts output at about 17 million motorcycles in 2019, and says Asia, the Middle East, Africa and Latin America took about 88 percent of exports. All of this is from Wikipedia alone.',
                 'Jonway\'s own site describes Taizhou, in Zhejiang, as a production base for step-through scooters.'],
             'src' => [$wpind, ['Jonway (Yongyuan Group): about', 'https://www.jonway.com/about.aspx']]],
            ['h' => 'Zhejiang: where most export scooters come from',
             'list' => [
                 ['**Znen (Zhongneng).** Based in Jiaojiang district, Taizhou. Makes petrol and electric scooters. Moto Morini is a sister brand. The company site and Wikipedia agree.', 'confirmed', [['Znen: brand page', 'https://www.znen.com/brand'], $wpznen]],
                 ['**Znen rebadges.** Wikipedia lists the Znen "C Artemis" retro scooter as sold in the USA as the Flyscooters Il Bello, Lance Vintage and BMS Heritage, in the UK as the Lexmoto Tommy, and as the Jinlun JL125T-10.', 'unverified', [$wpznen, ['Wikipedia: Flyscooters', 'https://en.wikipedia.org/wiki/Flyscooters']]],
                 ['**Bintelli is Znen-built.** The importer said so in the trade press in 2012, adding that it sets its own specifications.', 'confirmed', [$psb]],
                 ['**Zhejiang Taotao.** NHTSA\'s manufacturer database lists Zhejiang Taotao Vehicles Co., Ltd (previously Taotao Group) in Jinyun County, Lishui, Zhejiang, with the VIN maker code L9N. A VIN that starts L9N points to Taotao whatever the sticker says.', 'confirmed', [['NHTSA vPIC: Zhejiang Taotao Vehicles', 'https://vpic.nhtsa.dot.gov/mid/manufacturer/details/7414']]],
                 ['**Taotao history.** Started in Jinyun County in 1985; Taotao USA set up in Texas in 2007; shipments also go to Tao Motor Inc. in Chino, California. Search summaries only.', 'unverified', [['StockAnalysis: Taotao company profile', 'https://stockanalysis.com/quote/she/301345/company'], ['Panjiva: Tao Motor Inc.', 'https://panjiva.com/Tao-Motor-Inc/41576310']]],
                 ['**Jonway.** The Jonway site belongs to Yongyuan Group in Luqiao district, Taizhou. Wikipedia also places Jonway in Taizhou.', 'confirmed', [['Jonway (Yongyuan Group): about', 'https://www.jonway.com/about.aspx'], ['Wikipedia: Jonway', 'https://en.wikipedia.org/wiki/Jonway']]],
                 ['**Ningbo Longjia** (Cixi, Zhejiang; VIN code L4H) builds for Genuine Scooters, Chicago Scooter Company and SSR Motorsports. **Zhejiang Riya** (Luqiao, Taizhou; VIN code LEH) builds Chicago Scooter Company models and several Chinese-market brands. Both from NHTSA\'s database.', 'confirmed', [['NHTSA vPIC: Ningbo Longjia', 'https://vpic.nhtsa.dot.gov/mid/manufacturer/details/9149'], ['NHTSA vPIC: Zhejiang Riya', 'https://vpic.nhtsa.dot.gov/mid/manufacturer/details/7807']]],
                 ['**Qianjiang, Keeway and Benelli are one group.** Keeway\'s own site says it became a Benelli shareholder in 2005, and Wikipedia names Qianjiang as owner of both. Empire Keeway in Venezuela calls itself a QJ Motorcycle company representing Keeway, Benelli and QJ Motor.', 'confirmed', [['Keeway: about us', 'https://www.keeway.com/int-en/about-us'], ['Wikipedia: Benelli', 'https://en.wikipedia.org/wiki/Benelli_(motorcycles)'], ['Empire Keeway', 'https://www.empirekeeway.com/']]],
                 ['**Qianjiang details.** Founded 1985, headquartered in Wenling, Zhejiang; Geely the largest shareholder since 2016; entered the US as QJMotor in 2023. Wikipedia only.', 'unverified', [['Wikipedia: Qianjiang Motorcycle', 'https://en.wikipedia.org/wiki/Qianjiang_Motorcycle']]],
                 ['**CFMoto.** The Chinese side is Zhejiang CFMOTO Power Co. and Chunfeng Holding Group; the US arm is CFMOTO Powersports, Inc. EPA\'s settlement page and Wikipedia agree. Headquarters in Hangzhou and the KTM partnership are from Wikipedia alone.', 'confirmed', [['EPA: CFMoto settlement', 'https://www.epa.gov/enforcement/cfmoto-powersports-inc-cfmoto-america-inc-zhejiang-cfmoto-power-co-ltd-and-chunfeng'], ['Wikipedia: CFMoto', 'https://en.wikipedia.org/wiki/CFMoto']]],
             ]],
            ['h' => 'Chongqing',
             'list' => [
                 ['**Loncin.** Chongqing base with a California arm: EPA\'s settlement names Chongqing Longting Power Equipment with Loncin (USA) and Longting USA, and Wikipedia gives Chongqing as the headquarters.', 'confirmed', [['EPA: Loncin settlement', 'https://www.epa.gov/enforcement/chongqing-longting-power-equipment-co-ltd-longting-usa-llc-loncin-usa-inc-settlement'], ['Wikipedia: Loncin Holdings', 'https://en.wikipedia.org/wiki/Loncin_Holdings']]],
                 ['**Loncin details.** Builds engines for BMW; Voge is its premium brand. Wikipedia only.', 'unverified', [['Wikipedia: Loncin Holdings', 'https://en.wikipedia.org/wiki/Loncin_Holdings']]],
                 ['**Lifan.** Made in China and imported to the US by American Lifan Industry of Ontario, California, according to EPA\'s settlement page.', 'confirmed', [['EPA: American Lifan settlement', 'https://www.epa.gov/enforcement/american-lifan-industry-inc-settlement'], ['Wikipedia: Lifan Group', 'https://en.wikipedia.org/wiki/Lifan_Group']]],
                 ['**Lifan details.** Chongqing, founded 1992; bankruptcy reorganisation in 2020; renamed Qianli Technology in 2025. Wikipedia only.', 'unverified', [['Wikipedia: Lifan Group', 'https://en.wikipedia.org/wiki/Lifan_Group']]],
                 ['**Zongshen.** Chongqing, founded 1992; motorcycles, scooters and small engines; a joint venture in Foshan, Guangdong, builds for Piaggio. Wikipedia only.', 'unverified', [['Wikipedia: Zongshen', 'https://en.wikipedia.org/wiki/Zongshen']]],
             ]],
            ['h' => 'Guangdong and elsewhere',
             'list' => [
                 ['**Haojue.** The brand of Jiangmen Dachangjiang Group, tied to Suzuki. The Haojue site is run by that group and titled as the Haojue Suzuki site, and Wikipedia names Haojue as a Suzuki partner.', 'confirmed', [['Haojue: home', 'https://www.haojue.com/'], $wpind]],
                 ['**Baotian.** Wikipedia places Baotian in Jiangmen, Guangdong, making scooters and small motorcycles (BT49QT series), known mainly in the UK and Finland. There is no company confirmation: the old company web address now belongs to an unrelated business.', 'unverified', [['Wikipedia: Baotian Motorcycle Company', 'https://en.wikipedia.org/wiki/Baotian_Motorcycle_Company']]],
                 ['**Dayun** (Yuncheng, Shanxi) and **Jincheng Suzuki** (Nanjing). Wikipedia only.', 'unverified', [['Wikipedia: Dayun Group', 'https://en.wikipedia.org/wiki/Dayun_Group'], ['Wikipedia: Jincheng Suzuki', 'https://en.wikipedia.org/wiki/Jincheng_Suzuki']]],
                 ['**Foreign tie-ups listed by Wikipedia.** Honda with Jialing; Yamaha with Jianshe; Suzuki with Qingqi and Haojue; BMW with Loncin; Piaggio with Zongshen; Benelli with Qianjiang; Moto Morini with Znen; SWM with Shineray; KTM with CFMoto.', 'unverified', [$wpind]],
                 'Not found: factory facts for Wangye, Linhai, Yamasaki, Kinroad and Jinlun; anything on Jianshe beyond "Yamaha partner"; a second source for Shineray\'s home city.',
             ]],
            ['h' => 'Corrections to common beliefs',
             'list' => [
                 ['**Lance is not a Znen brand today.** Lance started as a reseller of Znen scooters and moved to SYM (Sanyang, Taiwan) designs around 2010. Its Cali Classic is identified as the SYM Allo. A sister company became SYM\'s western US distributor in 2011. From an enthusiast news blog of 2010 to 2011.', 'reported', [$buzz]],
                 ['**Not every US scooter brand is mainland Chinese.** Genuine Scooters of Chicago has no factory. Its Buddy line is built by PGO in Taiwan, and the Stella was built by LML in India. Wikipedia only. NHTSA\'s database separately shows Ningbo Longjia building for Genuine.', 'unverified', [$wpgen, ['NHTSA vPIC: Ningbo Longjia', 'https://vpic.nhtsa.dot.gov/mid/manufacturer/details/9149']]],
                 ['**Naraku is a Taiwanese supplier.** Its own site says so and names a company in Tainan. Nothing on the site supports the common "German brand" description.', 'confirmed', [['Naraku: home', 'https://www.naraku.com/']]],
                 ['**A shared factory does not mean shared parts.** Bintelli says its Znen-built scooters carry its own specifications.', 'confirmed', [$psb]],
                 ['**GY6 code naming.** Wikipedia says the QMB is the shorter 50cc case, while parts sellers use "139QMB" for both lengths. Count the cover bolts or measure instead of trusting the code.', 'unverified', [$wpgy6]],
             ]],
            ['h' => 'The VIN shows the builder', 'status' => 'reported',
             'p' => ['The first three characters of the VIN are the maker\'s code. A hobbyist site copied this list from a New Jersey motor-vehicle document, which warns that its codes are examples, not a complete list. Check any code in NHTSA\'s database before relying on it.',
                 'LFF Zhejiang Taizhou Wangye Power; LL8 Jiangsu Linhai; LAN Changzhou Yamasaki; L5Y Taizhou Zhongneng (Znen); LZS Chongqing Zongshen; LCE Chunfeng (CFMoto); LJ4 Shanghai JMStar; L8Y Shanghai Shenke; L4S Zhejiang Xingyue; LHJ Chongqing Bashan; RFB Kymco and RFG Sanyang/SYM (Taiwan).',
                 'The same page notes that Chinese codes begin with L and Taiwanese ones with RF to RK, and that the author\'s "Roketa" carried JMStar\'s LJ4.'],
             'src' => [$sfWmi]],
        ],
    ],

    'importing' => [
        'group' => 'The industry', 'title' => 'How importing and rebadging works',
        'summary' => 'How a Chinese-built scooter gets a US brand name, an emissions label, a VIN and a title, what goes wrong, and how Latin America does it differently.',
        'warn' => 'This is background, not legal advice. Federal emissions rule text was read on a mirror site (Cornell LII), not on the official eCFR site. Check the official text before relying on a number.',
        'sections' => [
            ['h' => 'The short version',
             'list' => [
                 ['**The chain.** A factory in China builds the scooter and a US company imports it. Before it can be imported or sold it needs an EPA emissions certificate, and the maker must certify that it meets federal safety standards. The emissions label and the safety certification label name who took responsibility. In Florida, a new vehicle cannot be first registered without the manufacturer\'s statement of origin. Each point is sourced in the sections below.', 'confirmed', [$cfr40('86.407-78'), $cfr49(567), ['Florida Statutes 319.21', 'http://www.leg.state.fl.us/statutes/index.cfm?App_mode=Display_Statute&URL=0300-0399/0319/Sections/0319.21.html']]],
                 ['**Reading tip: the emissions label.** The corporate name and engine family on the emissions label show who certified a rebadged scooter. This is the researcher\'s inference from the labelling rule, not a statement in the rule.', 'unverified', [$cfr40('86.413-2006')]],
                 ['**Reading tip: the VIN.** The first three VIN characters, not the sticker brand, point to the registered manufacturer. NHTSA\'s database shows this for Taotao (code L9N).', 'confirmed', [['NHTSA vPIC: Zhejiang Taotao Vehicles', 'https://vpic.nhtsa.dot.gov/mid/manufacturer/details/7414'], $cfr49(565)]],
                 'Importer of record: a definition of the term and its duties was not found in any page read.',
             ]],
            ['h' => 'EPA: the emissions certificate and label', 'status' => 'confirmed',
             'list' => [
                 ['**Certificate first.** A new motorcycle covered by the federal standards needs an EPA certificate of conformity before it is built for sale, sold, offered for sale or imported.', 'confirmed', [$cfr40('86.407-78')]],
                 ['**Scooters count as motorcycles.** EPA\'s "motorcycle" is a road vehicle with headlight, taillight and stoplight on two wheels (or three, up to 793 kg). From model year 2006 the rules cover all new motorcycles.', 'confirmed', [$cfr40('86.401-2006'), $cfr40('86.402-98')]],
                 ['**Classes by engine size.** Class I is 0 to 169cc, split into I-A (under 50cc) and I-B (50cc and up). Class II is 170 to 279cc. Class III is 280cc and over.', 'confirmed', [$cfr40('86.419-2006')]],
                 ['**Under 50cc is not exempt.** A customs page says motorcycles over 49cc built after 1977 are subject to federal emission standards. That should not be read as "49cc scooters are exempt today", because the EPA rules include an under-50cc class. This is the researcher\'s reading of the two sources.', 'unverified', [['CBP: importing a motor vehicle', 'https://www.cbp.gov/trade/basic-import-export/importing-car'], $cfr40('86.419-2006')]],
                 ['**The emissions label.** The certificate holder must fix a permanent label headed "Vehicle Emission Control Information", in English, that cannot be removed without destroying it. It carries the manufacturer\'s full corporate name and trademark, engine size, engine family name, tune-up specifications (idle speed, ignition timing), fuel requirements, and a statement that the vehicle conforms to EPA rules for that model year.', 'confirmed', [$cfr40('86.413-2006')]],
                 ['**Useful for mechanics.** That label is where the certified idle speed for the scooter is printed.', 'confirmed', [$cfr40('86.413-2006')]],
                 ['**Import paperwork.** EPA Form 3520-1 is the declaration for highway motorcycles. The importer must complete the EPA declaration before import and keep the records five years; customs can refuse entry otherwise.', 'confirmed', [['EPA: forms for importing vehicles and engines', 'https://www.epa.gov/importing-vehicles-and-engines/publications-and-forms-importing-vehicles-and-engines'], $cfr40('1068.301')]],
                 ['**Who holds the certificate.** In the Loncin case EPA states that two California companies held the certificates needed to import the vehicles. So the certificate holder for a Chinese-built vehicle can be a US importer company and not the factory. The general point is the researcher\'s, drawn from that one case.', 'unverified', [['EPA: Loncin settlement', 'https://www.epa.gov/enforcement/chongqing-longting-power-equipment-co-ltd-longting-usa-llc-loncin-usa-inc-settlement']]],
             ]],
            ['h' => 'California (CARB)', 'status' => 'confirmed',
             'list' => [
                 ['**A separate approval.** An on-road motorcycle needs a CARB Executive Order before it can be put on sale in California. The order is per make, model and model year.', 'confirmed', [['CARB: on-road motorcycle Executive Orders', 'https://ww2.arb.ca.gov/our-work/programs/road-motorcycles/onmc-executive-order-introduction']]],
                 ['**California label.** California wants an accurate California emissions label as well as the federal one. A wrong label draws a fine per vehicle.', 'confirmed', [['CARB: Bajaj USA label fine (2009)', 'https://ww2.arb.ca.gov/news/arb-fines-san-francisco-scooter-importer-4350-improper-vehicle-engine-labels/printable/print']]],
                 ['**Penalty.** State law allows up to $5,000 per non-certified vehicle imported, sold or acquired for use in California, as CARB states it on its off-road motorcycle enforcement page.', 'confirmed', [['CARB: off-road motorcycle certification enforcement', 'http://ww2.arb.ca.gov/and-road-motorcycle-certification-enforcement-program']]],
                 ['**"49-state" scooters.** No primary page using or explaining the phrase was found. The sources show only that the EPA certificate and the CARB order are separate approvals. Linking that to the "49-state" sales label is the researcher\'s inference.', 'unverified', [['CARB: on-road motorcycle Executive Orders', 'https://ww2.arb.ca.gov/our-work/programs/road-motorcycles/onmc-executive-order-introduction']]],
             ]],
            ['h' => 'DOT and NHTSA: safety self-certification and the VIN', 'status' => 'confirmed',
             'list' => [
                 ['**Self-certification.** The manufacturer certifies the vehicle itself and must fix a certification label to it. On a motorcycle the label goes on a permanent part as close as practical to where the steering post meets the handlebars.', 'confirmed', [$cfr49(567)]],
                 ['**What the label says.** Manufacturer name, month and year of manufacture, weight ratings, a statement that the vehicle conforms to the federal safety standards, the VIN and the vehicle type. The name must be the actual assembler, or a controlling company that takes responsibility.', 'confirmed', [$cfr49(567)]],
                 ['**Shipped unassembled.** The rule lets a maker that ships a vehicle complete but unassembled, for assembly without special tools, name itself as the manufacturer on the label.', 'confirmed', [$cfr49(567)]],
                 ['**Crated scooters.** That clause looks like the one that fits crated scooters finished by a dealer. This link is the researcher\'s reading.', 'unverified', [$cfr49(567)]],
                 ['**NHTSA registration.** Every vehicle manufacturer must send NHTSA its name, address and vehicle types within 30 days of starting production.', 'confirmed', [$cfr49(566)]],
                 ['**VIN.** 17 characters. Positions 1 to 3 are the maker code, 4 to 8 describe the vehicle, 9 is a check digit, 10 the model year, 11 the plant, 12 to 17 the serial. Makers must send NHTSA their VIN decoding key at least 60 days before first sale. Importers must use the VIN the original manufacturer assigned. Makers of fewer than 1,000 vehicles a year have 9 in position 3.', 'confirmed', [$cfr49(565)]],
                 ['**Customs entry.** At entry the importer files EPA Form 3520-1 and DOT Form HS-7. A vehicle without the manufacturer\'s US-conformity labels must be entered as nonconforming, with a bond and a Registered Importer. Customs lists the duty on motorcycles as 2.4 percent or free; extra tariffs on Chinese goods were not researched.', 'confirmed', [['CBP: importing a motor vehicle', 'https://www.cbp.gov/trade/basic-import-export/importing-car']]],
                 ['**Slow scooters.** NHTSA\'s own page could not be read. From a search summary only: a scooter that can do 20 mph or more and has road equipment counts as a motor vehicle.', 'unverified', [['NHTSA: importation and certification FAQs', 'https://www.nhtsa.gov/importing-vehicle/importation-and-certification-faqs']]],
             ]],
            ['h' => 'Statement of origin (MCO/MSO) and the first title: Florida', 'status' => 'confirmed',
             'list' => [
                 ['**The MCO.** Florida law says whoever sells a new motor vehicle must hand over a properly assigned manufacturer\'s statement of origin. A new vehicle cannot be first registered without it. It may not be issued to make a vehicle look like a newer model year. If you buy a new scooter, get this paper.', 'confirmed', [['Florida Statutes 319.21', 'http://www.leg.state.fl.us/statutes/index.cfm?App_mode=Display_Statute&URL=0300-0399/0319/Sections/0319.21.html']]],
                 ['**Moped or motorcycle.** A Florida moped has pedals, a motor of no more than 2 brake horsepower, cannot exceed 30 mph on level ground, and is no more than 50cc. Mopeds are registered but not titled. Florida has no separate definition of a motor scooter, so it is treated as a motorcycle and must be titled and registered.', 'confirmed', [['FLHSMV: motorcycle, motor scooter, moped', 'https://www.flhsmv.gov/driver-licenses-id-cards/motorcycle-rider-education-endorsements/motorcycle-motor-scooter-moped-and-motorized-scooter/']]],
                 ['**A typical 49cc scooter without pedals.** With no pedals it does not fit the moped definition, so it falls under motor scooter and needs a title. This is the researcher\'s reading of the FLHSMV pages. Check with a tax collector office.', 'unverified', [['FLHSMV: motorcycle, motor scooter, moped', 'https://www.flhsmv.gov/driver-licenses-id-cards/motorcycle-rider-education-endorsements/motorcycle-motor-scooter-moped-and-motorized-scooter/']]],
                 ['**Licence.** 50cc or less: no motorcycle endorsement, but the rider must be 16 or older with at least a Class E licence. Over 50cc needs a motorcycle endorsement.', 'confirmed', [['FLHSMV: motorcycle FAQ', 'https://www.flhsmv.gov/driver-licenses-id-cards/motorcycle-rider-education-endorsements/faqs/']]],
                 'How states other than Florida treat the statement of origin was not researched.',
             ]],
            ['h' => 'The crate and dealer prep', 'status' => 'unverified',
             'p' => ['No trade source describing how crated scooters are delivered and prepared was found. The one statement on record: in 2012 Bintelli told the trade press that it assembles scooters at its own warehouse before shipping to dealers, and named units arriving unassembled or damaged as a standard complaint about the category.',
                 'See the new-scooter guide for the set-up checklist.'],
             'src' => [$psb]],
            ['h' => 'Enforcement cases: how certification goes wrong', 'status' => 'confirmed',
             'p' => ['These cases show the usual failures: vehicles that do not match the certified design, reused test data, labels that peel off, missing warranties.'],
             'list' => [
                 ['**Loncin (2012), $680,000.** 7,115 uncertified recreational vehicles came in under the importers\' certificates. EPA had also voided certificates covering more than 24,000 vehicles because a consultant filed false and incomplete data.', 'confirmed', [['EPA: Loncin settlement', 'https://www.epa.gov/enforcement/chongqing-longting-power-equipment-co-ltd-longting-usa-llc-loncin-usa-inc-settlement']]],
                 ['**MotorScience (2013).** A Los Angeles-area consulting firm prepared certificate applications for clients mostly based in China and reused one vehicle\'s test results for many different vehicles. 24,478 ATVs and recreational vehicles were involved. The proposed settlement set a $3.55 million stipulated penalty.', 'confirmed', [['EPA: MotorScience settlement', 'https://www.epa.gov/enforcement/motorscience-and-chi-zheng-clean-air-act-settlement']]],
                 ['**American Lifan (2014), $630,000.** Nearly 28,000 vehicles and engines imported 2007 to 2011. Problems named: certificates did not cover the models shipped, carburetors differed from the application, emission labels could be peeled off, the emissions warranty was not provided, owner\'s manuals were missing.', 'confirmed', [['EPA: American Lifan settlement', 'https://www.epa.gov/enforcement/american-lifan-industry-inc-settlement']]],
                 ['**CFMoto (2014), $725,000.** Over 12,000 highway motorcycles and recreational vehicles imported without proper certification; 993 had uncertified fuel tanks, leading to a recall.', 'confirmed', [['EPA: CFMoto settlement', 'https://www.epa.gov/enforcement/cfmoto-powersports-inc-cfmoto-america-inc-zhejiang-cfmoto-power-co-ltd-and-chunfeng']]],
                 ['**Savoia / BMX Imports, Dallas (2014).** About 24,167 vehicles sold as Peace, Lifan, Buyang, Bashan, Huansong, Wangli, JCL and Xinyang. Over 11,000 had no certificate or did not match the certified build, for example catalytic converters of a different size.', 'confirmed', [['EPA: Savoia and BMX Imports settlement', 'https://www.epa.gov/enforcement/savoia-inc-bmx-imports-lp-bmx-trading-llc-and-terry-zimmer-clean-air-act-settlement']]],
                 ['**Taotao (2020).** An EPA Environmental Appeals Board final decision dated 5 March 2020 exists in a Clean Air Act penalty case against Taotao USA and Taotao Group. The penalty figures were seen only in search summaries and are not given here.', 'confirmed', [['EPA Environmental Appeals Board: Taotao docket', 'https://yosemite.epa.gov/oa/EAB_Web_Docket.nsf/26cba59237eb5c6385256e8600484e4a/1ae84a961828dd1b852585220064de4c!OpenDocument']]],
                 ['**California.** ScooterImporter.com settled for $33,000 in 2009 for selling uncertified off-road motorcycles and pocket bikes. NST / Yuan Cheng ("New Star") agreed a $250,000 judgment in 2010 for selling vehicles not certified by CARB.', 'confirmed', [['CARB: Scooter Importer settlement', 'https://ww2.arb.ca.gov/scooter-importer-settlement'], ['CARB: NST / Yuan Cheng settlement', 'https://ww2.arb.ca.gov/nst-inc-yuan-cheng-settlement']]],
                 ['**Label year must match.** Bajaj USA was fined $4,350 in 2009, $50 a vehicle, because Indian-built scooters carried 2006 emission labels while certified only for 2005. Not a Chinese case, but it shows the rule.', 'confirmed', [['CARB: Bajaj USA label fine (2009)', 'https://ww2.arb.ca.gov/news/arb-fines-san-francisco-scooter-importer-4350-improper-vehicle-engine-labels/printable/print']]],
                 ['**Names on EPA\'s yearly lists.** These importers appear on EPA\'s lists of resolved Clean Air Act vehicle and engine cases: JM Star Powersports (2009); Taotao USA, Lance Powersports and Kinroad USA (2010); Baja Inc. and Genuine Scooters (2011); Jonway and Shenke, and BMS Motorsports (2015); Vitacci Motorcycles and SSR Motorsports (2016); Boom International and Peace Industry (2017); BMS Motorsports (2019). Only the listing is confirmed. The case documents were not read, so the products and violations are not stated here, and a listing by itself says nothing about what the company did.', 'confirmed', [$epaYear(2009), $epaYear(2010), $epaYear(2011), $epaYear(2015), $epaYear(2016), $epaYear(2017), $epaYear(2019)]],
             ]],
            ['h' => 'Latin America: assembled locally from kits',
             'p' => ['The Latin American brands the research covered assemble locally, several of them from kits or parts shipped from China or Taiwan (CKD kits). Each claim carries its own label below; most rest on Wikipedia alone.'],
             'list' => [
                 ['**Italika (Mexico).** Belongs to Grupo Salinas and assembles at its Ensamblika plant in Toluca. It sells in Mexico, Guatemala and Honduras. Spanish Wikipedia and Italika\'s own site agree.', 'confirmed', [['Wikipedia (es): Italika', 'https://es.wikipedia.org/wiki/Italika'], ['Refacciones Italika: quienes somos', 'https://refaccionesitalika.com.mx/quienes-somos']]],
                 ['**Italika claims.** Italika says all its units are assembled in Mexico and that the plant turns out six motorcycles a minute. Company claims.', 'unverified', [['Refacciones Italika: quienes somos', 'https://refaccionesitalika.com.mx/quienes-somos']]],
                 '**Italika\'s Chinese suppliers: not found.** Neither Wikipedia nor Italika\'s site names them or says where the kits come from.',
                 ['**AKT Motos (Colombia).** Part of Grupo Corbeta; imports bikes as CKD kits from Loncin, Qianjiang and SYM. Spanish Wikipedia only.', 'unverified', [['Wikipedia (es): AKT Motos', 'https://es.wikipedia.org/wiki/AKT_Motos']]],
                 ['**Empire Keeway (Venezuela).** Its own site calls it the country\'s largest motorcycle assembler and a QJ Motorcycle company, representing Keeway, Benelli, QJ Motor, CFMoto and Morbidelli. Company claims.', 'unverified', [['Empire Keeway', 'https://www.empirekeeway.com/']]],
                 ['**Zanella (Argentina).** Today mostly assembles parts imported directly from China, generally shipped disassembled. Spanish Wikipedia only.', 'unverified', [['Wikipedia (es): Zanella', 'https://es.wikipedia.org/wiki/Zanella']]],
                 ['**Motomel and Corven (Argentina), Auteco (Colombia).** Local assemblers; their Chinese partners are not named in the articles read. Spanish Wikipedia only.', 'unverified', [['Wikipedia (es): Motomel', 'https://es.wikipedia.org/wiki/Motomel'], ['Wikipedia (es): Corven', 'https://es.wikipedia.org/wiki/Corven'], ['Wikipedia (es): Auteco', 'https://es.wikipedia.org/wiki/Auteco']]],
                 ['**Shineray do Brasil.** A plant in Pernambuco assembles about 20 models using parts shipped from China on a Brazilian-made frame. Portuguese Wikipedia only.', 'unverified', [['Wikipedia (pt): Shineray', 'https://pt.wikipedia.org/wiki/Shineray']]],
                 'Not found: Bera (Venezuela) and Vento (Mexico).',
             ]],
        ],
    ],

    'parts-sources' => [
        'group' => 'The industry', 'title' => 'Where parts come from',
        'summary' => 'The aftermarket brand companies we could trace are based in Taiwan or Japan; where each part is made is mostly not stated. This lists the brands and the distributors in the US and Latin America, as far as they could be sourced.',
        'sections' => [
            ['h' => 'Original against aftermarket', 'status' => 'unverified',
             'p' => ['**Which factories make original GY6 parts, and how they relate to aftermarket makers, was not found in any source read.** So this guide cannot tell you that an "OEM" part and an aftermarket part come from the same factory, or that they do not.',
                 'What a seller calls "OEM" is the seller\'s own description. One TaoTao parts site describes its parts as genuine factory OEM; that was seen in a search summary only, and who runs the site was not established.',
                 'The practical rule from the forums is to choose by engine type and by the old part in your hand: read the belt code, weigh the rollers, read the plug number. Brand and model name on the bodywork are a poor guide.'],
             'src' => [['taotaopartsdirect.com: Powermax 150', 'https://www.taotaopartsdirect.com/collections/powermax-150'], ['49ccScoot forum: unknown scooter body panels', 'https://49ccscoot.proboards.com/thread/17795/unknown-chinese-scooter-body-panels']]],
            ['h' => 'Taiwan and Japan: the known aftermarket brands',
             'list' => [
                 ['**Naraku.** Its own site calls it a motorcycle and scooter parts supplier from Taiwan and names 101 Octane Ltd. of Tainan. It does not say where each part is made.', 'confirmed', [['Naraku: home', 'https://www.naraku.com/']]],
                 ['**NCY.** Chian-Yie Industrial Co., Ltd of Tainan, Taiwan, with a factory in Vietnam. Makes performance parts such as belt-drive, brake and steering parts under the NCY and HP brands. From the company\'s own page.', 'confirmed', [['NCY: about us', 'https://ncy-motor.com.tw/aboutus.htm']]],
                 ['**Koso.** Based in Tainan, Taiwan. Gauges, lighting and performance parts. Where it manufactures is not stated.', 'confirmed', [['Koso: home', 'https://www.koso.com.tw/']]],
                 ['**Dr. Pulley.** A brand of Union Material Co., Ltd of Miaoli, Taiwan, a maker of sliding roller weights and clutches that also supplied SYM, PGO and Suzuki\'s Taiwan arm. Single trade-press article from 2010.', 'unverified', [['CENS: Union Material (2010)', 'https://www.cens.com/cens/html/en/news/news_inner_32036.html']]],
                 ['**Bando.** Bando USA is the Americas arm of Bando Chemical Industries of Kobe, Japan, a belt supplier to vehicle makers and the aftermarket. The page read does not mention scooter belts specifically.', 'confirmed', [['Bando USA: about', 'https://www.bandousa.com/about/']]],
                 ['**Belts in practice.** Unbranded belts are reported to fail early. Bando and Gates are the makes owners recommend. One owner reports counterfeit Gates belts in circulation.', 'reported', [$f('which belt', 'whatbelt'), $itrPdi]],
                 'Not found: Gates as a company; Mikuni and Keihin; who makes the "Keihin-type" clone carburetors (PD18J, PD24J).',
             ]],
            ['h' => 'Mainland China', 'status' => 'unverified',
             'p' => ['No mainland Chinese parts brand could be sourced. The research found the factory groups that build whole scooters (see the guide on who builds what) but nothing on who makes their components.'],
             'list' => [
                 ['The one related point sourced: swapping the factory spark plug for an NGK is a common optional upgrade on a new scooter.', 'reported', [$pdi]],
             ]],
            ['h' => 'US distributors',
             'list' => [
                 ['**VMC Chinese Parts.** Carbondale, Illinois. Grew out of Vogler Motor Company and became independent in 2016. Says it stocks over 5,000 items for Chinese-built ATVs, dirt bikes, scooters and mopeds. Lists Tao Tao, Coolster, Apollo, Kayo, TrailMaster and Coleman.', 'confirmed', [['VMC Chinese Parts: about us', 'https://www.vmcchineseparts.com/pages/about-us']]],
                 ['**Scooterworks USA.** Sells stock and performance scooter parts, with parts diagrams for Genuine models, GY6 and QMB engines.', 'confirmed', [['Scooterworks USA: home', 'http://www.scooterworks.com/']]],
                 ['**Parts for Scooters is now Scooterworks.** The old site forwards to Scooterworks, which bought it in April 2025 according to Wikipedia. Old Parts for Scooters links and tech articles may be gone.', 'confirmed', [['Parts for Scooters (redirects)', 'https://www.partsforscooters.com/'], $wpgen]],
                 ['**Quality Scooter Parts.** Clearwater, Florida. The store Wolf Brand Scooters links to for parts. Open to trade and retail.', 'confirmed', [['Quality Scooter Parts: home', 'https://qualityscooterparts.com'], ['Wolf Brand Scooters: home', 'https://www.wolfbrandscooters.com/']]],
                 ['**Bintelli Parts.** Bintelli\'s public online parts store, shipping from Florida.', 'confirmed', [['Bintelli Parts: scooter parts selection', 'https://bintelliparts.com/parts/bintelli-scooter-search-selection/']]],
                 ['**Importers that sell through dealers only.** Vitacci states it sells only through authorised dealers. Lance\'s parts site is a dealers\' portal.', 'confirmed', [['Vitacci: home', 'https://www.vitacci.com/'], ['Lance Dealers\' Portal', 'https://parts.lancepowersports.com']]],
                 'Not found: company facts for Monster Scooter Parts, Scooter Dynasty, Universal Parts and MRP.',
             ]],
            ['h' => 'Latin America',
             'list' => [
                 ['**Italika.** Runs an official parts site with search by model, and recruits independent parts distributors and service centres.', 'confirmed', [['Refacciones Italika: quienes somos', 'https://refaccionesitalika.com.mx/quienes-somos'], ['Italika: home', 'https://www.italika.mx/']]],
                 ['**Italika network size.** Italika says more than 900 parts stores stock its original parts. Company claim.', 'unverified', [['Refacciones Italika: quienes somos', 'https://refaccionesitalika.com.mx/quienes-somos']]],
                 ['**Mercado Libre.** A regional online marketplace serving 18 Latin American countries. Nothing scooter-specific about it was researched.', 'unverified', [['Wikipedia: Mercado Libre', 'https://en.wikipedia.org/wiki/Mercado_Libre']]],
                 'Not found: parts distributors for other Latin American brands.',
             ]],
        ],
    ],
];
