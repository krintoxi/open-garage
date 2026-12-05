<?php
// Case files from our own bench: real scooters we worked on, with our photos. Written 2026-12-04.
// What we saw ourselves is labelled 'field' and cites the photo. What it points to cites the same sources as the
// basics guides. Our own reasoning with no source behind it is labelled 'unverified'. Update a case when it closes.
if (!defined('APP_ROOT')) { http_response_code(403); exit('Forbidden'); }
$f = fn(string $label, string $page) => ['49ccScoot FAQ: ' . $label, 'https://www.49ccscoot.com/faq/' . $page . '.html'];
$bdChoke = ['Buggy Depot: how the GY6 automatic choke works', 'https://www.buggydepot.com/tech-center/150cc-gy6-automatic-choke-how-it-works/'];
$itrPet = ['It Is The Ride forum: vacuum petcock', 'https://itistheride.boards.net/thread/2123/manual-control-vacuum-petcock-more'];
$itrCarb = ['It Is The Ride forum: 4T carb tuning', 'https://itistheride.boards.net/thread/12/4ts-carb-tuning'];
$sdBell = ['Scooter Dynasty: 50cc clutch bell', 'https://scooterdynasty.com/ClutchBellfor50cc4-Stroke139QMBScooters-1.aspx'];
$sdClutch = ['Scooter Dynasty: 50cc clutch assembly', 'https://scooterdynasty.com/clutchassemblyfor50cc4-stroke139qmbscooters.aspx'];
$swBlue = ['Scooterworks: Blue Line 139QMB driven pulley and clutch', 'https://www.scooterworks.com/products/blue-line-pulley-and-clutch-assembly-qmb139-1100-1317'];
$wmClutch = ['Walmart: rear clutch assembly for GY6 50 139QMB', 'https://www.walmart.com/ip/954325562'];
$dealer = ['Extreme Motor Sales: Italica Spektra 50 listing', 'https://www.extrememotorsales.com/xcart/italica-motors-spektra-50cc-gas-scooter.html'];
// Our photos, used as the source for what we saw.
$P = fn(string $what, string $file) => ['Bench photo: ' . $what, 'assets/kb/bench/spektra-' . $file . '.jpg'];
$pSeat = $P('under the seat', 'blue-under-seat'); $pCarb = $P('carburetor and choke', 'blue-carb');
$pHose = $P('airbox side hose', 'blue-airbox-hose'); $pVent = $P('tank vent filter', 'blue-vent-filter');
$pWhite = $P('white scooter, pod filter', 'white-pod-filter'); $pCvt = $P('belt case open', 'blue-cvt-open');
$pPulley = $P('rear pulley from below', 'blue-rear-pulley');

return [
    'bench-spektra-50' => [
        'group' => 'From our bench', 'title' => 'Case file: Italica Spektra 50 that dies when hot and judders at take-off',
        'summary' => 'Two identical delivery scooters, one healthy and one not. The sick one stalls half way through a tank, restarts badly, smokes black and shudders on take-off. What we saw with the covers off, what it points to, and the plan.',
        'warn' => "One scooter, worked on by its owner on 2026-12-04 with remote help. **The case is still open:** nothing here is proven until the fix holds. Read it as a worked example of how to narrow a fault down, not as a rule for every Spektra.",
        'sections' => [
            ['h' => 'The two scooters', 'status' => 'field',
             'p' => ['Two Italica Spektra 50s (49cc, automatic), used for full days of food delivery. Same model, so every part on one can be compared or swapped with the other.'],
             'table' => [
                 ['', 'White and black', 'Blue and black'],
                 ['Miles', 'About 7,000', 'About 4,000'],
                 ['Intake', 'New carburetor, pod filter clamped straight on, airbox removed', 'Stock carburetor and stock airbox'],
                 ['How it rides', 'Feels slower, but idles hot and has been reliable all day', 'More power and faster to top speed, but see the faults below'],
             ],
             'img' => [['assets/kb/bench/spektra-white-pod-filter.jpg', 'The white scooter: new carburetor with a pod filter and no airbox.'],
                 ['assets/kb/bench/spektra-blue-under-seat.jpg', 'The blue scooter with the seat bucket out: tank and fuel-level sender at the top, carburetor in the middle, intake below.']],
             'src' => [$dealer, $pWhite, $pSeat]],

            ['h' => 'What the blue one does', 'status' => 'field',
             'list' => [
                 ['**Dies about half way through a tank,** then is very hard to restart while hot.', 'field', []],
                 ['**Once restarted it stutters at full throttle** as if about to die, and dies if the throttle is eased. After 5 to 10 minutes held wide open it cleans up, picks up revs and pulls normally.', 'field', []],
                 ['**Needs at least a quarter throttle to keep running,** even at red lights, for the rest of that ride.', 'field', []],
                 ['**Only idles with the idle-speed screw turned all the way in.** Starts if the rider helps with the throttle.', 'field', []],
                 ['**Fine the next morning:** starts normally and does not die. The fault comes back with heat and distance.', 'field', []],
                 ['**Black smoke** from the exhaust under hard acceleration. Not seen on the white one.', 'field', []],
                 ['**Delay, then a shudder on take-off,** felt through the handlebars and front panels. The front wheel itself does not visibly shake, and the ride is smooth once moving.', 'field', []],
                 ['**Fuel gauge needle wanders,** sometimes reading low on a full tank.', 'field', []],
                 ['**Ridden at full throttle most of the time,** like most 50s in delivery work.', 'field', []],
             ]],

            ['h' => 'What the symptoms point to',
             'p' => ['Two separate faults: one in the fuel and air side, one in the belt drive. The table maps each symptom to the causes our sources give, most likely first.'],
             'table' => [
                 ['Symptom', 'Points to', 'Label'],
                 ['Black smoke, stutter that clears after minutes at full throttle', 'Running rich: too much fuel for the air. A clogged air filter, a choke stuck on, a float that floods.', 'Reported (rich signs, 49ccScoot)'],
                 ['Bad when hot, fine when cold', 'The electric choke (enricher) stuck rich when warm; also a coil or CDI that fails with heat', 'Reported (choke); the coil and CDI are our reasoning only'],
                 ['Idle screw maxed out to idle, dies off throttle', 'Partly blocked pilot (idle) passage in the carburetor', 'Reported (It Is The Ride)'],
                 ['Dies part way through the tank, fine after sitting', 'Fuel starvation from a tank that cannot vent, or the vacuum petcock', 'Reported (It Is The Ride)'],
                 ['Delay then shudder on take-off, smooth once moving', 'Glazed or rusty clutch bell and shoes grabbing and slipping; a sticking rear pulley', 'Reported (slow launch, 49ccScoot)'],
                 ['Fuel gauge wanders', 'Worn level sender or a poor earth on its wiring', 'Unverified: our reasoning'],
             ],
             'list' => [
                 ['Rich signs are sputtering, black smoke, poor economy and a dark or wet plug. Lean signs are a hollow bog, a hot engine and a pale plug.', 'reported', [$f('symptoms', 'symptoms')]],
                 ['An engine that runs fine cold and badly warm points to the enricher stuck rich. It can be tested on 12 V: the needle should grow about 3 mm in 5 to 10 minutes.', 'reported', [$bdChoke, $itrCarb]],
                 ['Bogging only at sustained full throttle can be fuel starvation from the vacuum petcock or from a tank cap that does not vent.', 'reported', [$itrPet]],
                 ['A glazed clutch or bell slips at launch. The surfaces can be scuffed with abrasive paper and cleaned with brake cleaner.', 'reported', [$f('slow launch', 'slowlaunch')]],
                 ['Full throttle all day does not cause these faults by itself: the white scooter is ridden the same way and is fine. It does make the engine run hot, which brings out a part that is already weak.', 'unverified', []],
             ]],

            ['h' => 'Under the seat: what we checked', 'status' => 'field',
             'list' => [
                 ['**Air filter: dirty.** Cleaned and left to dry before refitting. A dirty filter makes the mixture rich, which fits the black smoke.', 'field', [$pSeat]],
                 ['**Electric choke plug: fully seated,** green and yellow wires undamaged.', 'field', [$pCarb]],
                 ['**Intake rubber and its two nuts at the engine:** look sound in the photo. Still to check by hand for cracks and tightness.', 'field', [$pCarb]],
                 ['**A hose runs from the side of the airbox back past the rear shock.** It is most likely the crankcase breather (oil vapour from the engine into the airbox), possibly an air-injection line. Trace it to the engine to tell. It explains an oily, dirty filter. The white scooter has no airbox, so check where its hose ends now: it must vent, never be capped, and wants a small filter.', 'field', [$pHose]],
                 ['**The white plastic cap on the end of a hose** hanging open near the airbox is the fuel-tank vent filter, not a fuel filter. If it clogs, the tank pulls a vacuum and fuel stops part way through a tank. Test: pull it off and blow through it.', 'field', [$pVent]],
                 ['**The ribbed intake tube is ragged where it meets the airbox.** A tear there lets dirt bypass the filter into the carburetor.', 'field', [$pVent]],
             ],
             'img' => [['assets/kb/bench/spektra-blue-carb.jpg', 'The 18 mm CV carburetor. The black part with the green and yellow wires is the electric choke.'],
                 ['assets/kb/bench/spektra-blue-vent-filter.jpg', 'Airbox open. The white cap hanging on a hose at left is the tank vent filter. Note the ragged end of the ribbed tube.'],
                 ['assets/kb/bench/spektra-blue-airbox-hose.jpg', 'The hose from the airbox side running back past the rear shock.']],
             'warn' => 'We first called the white cap a fuel filter from one photo. A second angle showed the hose hanging open, so it is a vent. **Follow a hose to both ends before you name the part.**'],

            ['h' => 'Belt case open: what we saw', 'status' => 'field',
             'list' => [
                 ['**Rust everywhere:** the starter ring gear on the front pulley, the kick-start gear in the cover, the outside of the clutch bell, and the sliding collar in the middle of the rear pulley. Water has been getting into the belt case.', 'field', [$pCvt, $pPulley]],
                 ['**Heavy, dry black belt dust** throughout, and white corrosion on the aluminium cover rim.', 'field', [$pCvt]],
                 ['**Belt printed 669-18-30,** the GY6 50 short-case size. No missing teeth or chunks seen.', 'field', [$pCvt]],
                 ['**A thin line across the back of the belt.** Bend it backwards: if it stays closed it is the fabric seam; if it opens it is a crack and the belt is done.', 'field', [$pPulley]],
                 ['The rust on the bell and the rear pulley fits the shudder. A rusty or glazed bell grabs and slips, and a rear pulley that sticks on its collar cannot shift smoothly.', 'unverified', []],
             ],
             'img' => [['assets/kb/bench/spektra-blue-cvt-open.jpg', 'Belt cover off at about 4,000 miles: rusty gears and bell, belt dust, corroded cover rim.'],
                 ['assets/kb/bench/spektra-blue-rear-pulley.jpg', 'Under the rear pulley: rusty collar and bell edge, and the line across the belt to bend-test.']]],

            ['h' => 'Cleaning the belt case, and what not to put on it',
             'list' => [
                 ['**Clean the belt case with brake cleaner,** which leaves nothing behind. Scuff a glazed bell and shoes with abrasive paper, then brake cleaner again.', 'reported', [$f('slow launch', 'slowlaunch')]],
                 ['**No oil, WD-40 or grease on the belt, pulley faces, shoes or bell.** They work by friction: oil makes them slip, and oil soaked into the shoes usually ruins them. Petrol is a fire risk and softens the belt. The only part in there that takes grease is the rear pulley\'s sliding collar, with high-temperature grease, and only with the clutch apart.', 'unverified', []],
                 ['**Do not pressure-wash the belt-case side.**', 'unverified', []],
             ]],

            ['h' => 'Parts for the belt drive',
             'p' => ['The owner is doing the work himself, so the plan is the easy route: a complete rear clutch assembly (pulley, shoes and torque spring already built) plus a new bell and belt. That skips the spring compressor and the big clutch nut.'],
             'list' => [
                 ['**Engine, read on 2026-12-04:** the left crankcase is stamped **YN1P39QMB 220801995**, the 139QMB (GY6 50, short case). Before ordering, still measure the old bell: 107 mm inside and 22 splines on a GY6 50.', 'field', [$pCvt, $sdBell]],
                 ['**Stock clutch and rear pulley, GY6 50:** shoes 104 mm, pulley 118 mm, 6901-RS bearing.', 'confirmed', [$sdClutch]],
                 ['**Blue Line complete assembly** (pulley, shoes, torque spring and bell in one unit), $65 when read on 2026-12-04.', 'confirmed', [$swBlue]],
                 ['**Cheaper generic assembly** listing a 107 mm, 22-spline bell. Check the listing shows the bell before buying.', 'unverified', [$wmClutch]],
                 ['**Belt 669-18-30,** Bando or Gates preferred over unbranded.', 'reported', [$f('which belt', 'whatbelt')]],
                 ['**Avoid** assemblies sold without a bell, and "racing" kits with stiff clutch springs: they change when the clutch grips, which a delivery scooter does not need.', 'unverified', []],
                 ['**Tools:** a universal pin-type holder that fits the holes in the bell (or a cordless impact wrench), a socket for the bell nut, brake cleaner, 80 to 120 grit paper, and a piece of card to push the cover bolts through in order, since they differ in length.', 'unverified', []],
             ]],

            ['h' => 'Oil and service parts for this scooter',
             'p' => ['Everything below is for the YN1P39QMB (GY6 50, short case, 10-inch wheels). Sizes come from the GY6 50 engine page and the parts lists in this guide; measure the old part when the note says so. The Spektra\'s own gearbox sticker asks for gear oil after the first 300 miles and every 1,000 miles after that, which is sooner than the generic GY6 schedule; on a delivery scooter, follow the sticker.'],
             'table' => [
                 ['Item', 'Buy', 'Amount, size or interval'],
                 ['Engine oil', '10W-40 four-stroke scooter oil, JASO MB (Motul Scooter 4T 10W-40 MB, Mobil Super Moto Scooter 10W-40, Liqui Moly 4T 10W-40 Scooter MB)', '600 to 750 ml by the dipstick; every 1,000 miles, sooner under full-day delivery'],
                 ['Gear oil', '80W-90 GL-4 scooter gear oil (Motul Scooter Gear, Mobil Super Moto Scooter Gear, Liqui Moly GL4 80W-90 Scooter)', '100 to 150 ml: measure what drains out; every 1,000 miles per the sticker'],
                 ['Spark plug', 'NGK CR7HS', 'gap 0.6 to 0.7 mm'],
                 ['Drive belt', '669-18-30 (Bando or Gates)', 'check at every belt-case opening'],
                 ['Clutch', 'complete rear clutch assembly plus 107 mm, 22-spline bell', 'see Parts for the belt drive'],
                 ['Variator rollers', '16 x 13 mm', 'a 50cc GY6 size; do not use 150cc 18 x 14'],
                 ['Battery', 'YTX7A-BS (dealer lists 12 V, 7 Ah)', 'measure the tray before buying'],
                 ['Rear brake shoes', '105 x 25 mm (10-inch wheel)', 'measure the old shoes'],
                 ['Front wheel bearing', '6201-2RS', 'read the number on yours'],
                 ['Fuel line and filter', '3/16 in line, inline filter', 'with the tank vent filter already replaced'],
                 ['Valve clearance', 'feeler gauge', '0.05 mm both valves, engine cold'],
             ],
             'list' => [
                 ['Engine oil, gear oil and their sources are listed under Parts, Oils and fluids, for every GY6 50.', 'reported', []],
                 ['Gear oil grade: the sticker asks for GL-3; GL-4 is our pick as the nearest grade still sold. Our reasoning, not a source.', 'unverified', []],
             ]],

            ['h' => 'The plan, in order',
             'steps' => ['**Free checks first.** Refit the clean, dry filter and the breather hose. Blow through the tank vent filter. Check the battery terminals for looseness and white crust.',
                 '**Test ride with the idle screw backed off.** If it now idles and the black smoke has gone, the filter was most of the fuel-side fault.',
                 '**If it dies again,** crack the fuel cap open on the spot. If it picks up, the tank vent is the cause.',
                 '**Read the plug** on both scooters (one socket, five minutes): black and sooty is rich, white is lean, light tan is right. Fit a new plug if it is fouled.',
                 '**Belt drive:** take off the bell, look at the inside of the bell and the shoes, then fit the complete assembly, new bell and new belt. Spin the wheel by hand and rev gently before the cover goes back on.',
                 '**Still stalling?** Fit the spare new carburetor already on hand, matching every hose to photos taken first.',
                 '**Use the healthy twin.** Swap one part at a time from the white scooter (plug, then coil or CDI, then carburetor) and see whether the fault moves.',
                 '**Find the water.** Check the belt-case air duct and the cover seal, or the new clutch parts will rust too.'],
            ],

            ['h' => 'The white scooter', 'status' => 'unverified',
             'p' => ['A pod filter breathes more freely than the stock airbox. Unless the main jet was enlarged to match, the engine runs lean, which costs power and adds heat. That may be why it feels slower. It is reliable, so the only action is to watch its plug colour: light tan is good, white means lean. The jet size is stamped on the jet.'],
             'list' => [['Lean signs: a hollow bog when the throttle opens, an idle that hangs high, a hot engine and a pale plug.', 'reported', [$f('symptoms', 'symptoms')]]]],

            ['h' => 'Still open', 'status' => 'unverified',
             'p' => ['To close this case we still need: the plug colour, the vent-filter test, a look inside the clutch bell, the gear oil change the sticker asks for (GL-3, after the first 300 miles and every 1,000), and whether the stalling and the shudder stop after the clean filter, the new carburetor and the cleaned belt case.'],
             'list' => [['**Progress, 2026-12-04 evening:** new carburetor and tank vent filter fitted, belt case and kick-start cleaned, rust taken off, finished with brake cleaner. It now starts at once, holds idle and takes the throttle with no lag on the stand. Not yet road-tested for the take-off shudder.', 'field', []],
                 ['**Road test, same evening:** rides much better; the take-off shudder is down to little more than a noise. So the cleaning took most of it out, and the rust on the bell and pulley was a large part of the cause. A remaining noise at take-off points at the clutch shoes and bell, the next parts to replace.', 'field', []],
                 ['**Engine identified from the stamp:** YN1P39QMB 220801995 (the stamped Q reads like a 0). Belt, clutch and bell for the 139QMB fit.', 'field', [$pCvt]]]],
        ],
    ],
];
