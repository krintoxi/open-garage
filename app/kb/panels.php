<?php
// Body panels on Chinese scooters: the trade view, what the evidence supports, availability by brand, ways around
// a missing panel, and bodies shared across brands. Researched 2026-12-02 and 2026-12-03. A seller's listing shows
// only that the seller lists the part; it does not prove the part fits another brand.
if (!defined('APP_ROOT')) { http_response_code(403); exit('Forbidden'); }
$vmcTao = ['VMC Chinese Parts: TaoTao scooter parts', 'https://vmcchineseparts.com/pages/taotao-scooter-parts'];
$vmcSel = ['VMC Chinese Parts: select a scooter model', 'https://www.vmcchineseparts.com/pages/select-a-scooter-model'];
$vmcBody = ['VMC Chinese Parts: frame and body parts', 'https://vmcchineseparts.com/pages/chinese-scooter-frame-body-parts'];
$vmcFace = ['VMC Chinese Parts: Thunder 50 face panel', 'https://www.vmcchineseparts.com/products/face-panel-for-taotao-thunder-50-scooter'];
$tpdPower = ['taotaopartsdirect.com: Powermax 150', 'https://www.taotaopartsdirect.com/collections/powermax-150'];
$tpdThunder = ['taotaopartsdirect.com: Thunder 50', 'https://www.taotaopartsdirect.com/collections/thunder-50'];
$tpdHead = ['taotaopartsdirect.com: Thunder 50 headlight panel', 'https://www.taotaopartsdirect.com/products/thunder-50-headlight-panel'];
$qsp = ['Quality Scooter Parts: home', 'https://qualityscooterparts.com'];
$qspRx = ['Quality Scooter Parts: Wolf RX-50 parts', 'https://qualityscooterparts.com/parts-by-scooter-type/wolf-rx-50-scooter-engine-parts.html'];
$wolf = ['Wolf Brand Scooters: home', 'https://www.wolfbrandscooters.com/'];
$ecs = ['East Central Sports: Wolf RX-50 side panel', 'https://shopeastcentralsports.com/scooter-parts-for-sale-make-model-diagram/wolf-scooter-parts-by-make-model/rx-50/wolf-rx-50-luggage-box/07-wolf-scooter-lower-left-side-panel-long-rx-50-multiple-colors'];
$lance = ['Lance Powersports: home', 'https://www.lancepowersports.com/'];
$lanceParts = ['Lance Dealers\' Portal', 'https://parts.lancepowersports.com'];
$buzz = ['2strokebuzz: Lance and SYM', 'https://2strokebuzz.com/?p=7254'];
$binParts = ['Bintelli Parts: scooter parts selection', 'https://bintelliparts.com/parts/bintelli-scooter-search-selection/'];
$bin = ['Bintelli: parts stock statement', 'https://www.bintelli.com/?p=1958'];
$psb = ['Powersports Business: Bintelli interview (2012)', 'https://powersportsbusiness.com/?p=14479'];
$iceParts = ['Ice Bear: parts page', 'https://www.icebearatv.com/parts'];
$ice = ['Ice Bear: home', 'https://www.icebearatv.com/'];
$motobuys = ['MotoBuys: PMZ50-22 listing', 'https://motobuys.com/products/pmz50-22'];
$vitacci = ['Vitacci: home', 'https://www.vitacci.com/'];
$amigo = ['Amigo Motorsports: home', 'https://www.amigomotorsports.com/'];
$bms = ['BMS Motorsports: home', 'https://www.bmsmotorsports.com/'];
$roketa = ['Roketa: home (no longer resolves)', 'https://www.roketa.com/'];
$msp = ['Monster Scooter Parts: home', 'https://monsterscooterparts.com/'];
$itaMx = ['Italika: refacciones', 'https://www.italika.mx/refacciones'];
$itaRef = ['Refacciones Italika: parts finder', 'https://refaccionesitalika.com.mx/refacciones'];
$itaWho = ['Refacciones Italika: quienes somos', 'https://refaccionesitalika.com.mx/quienes-somos'];
$ml = ['Mercado Libre Mexico: Italika GS150 covers', 'https://listado.mercadolibre.com.mx/tapas-de-italika-gs-150'];
$swSunny = ['Scooterworks: Universal Parts front cover, ATM50 Sunny', 'https://www.scooterworks.com/products/universal-parts-front-cover-for-atm50-sunny'];
$wmSunny = ['Walmart: Universal Parts Sunny panel listing', 'https://www.walmart.com/ip/321690838'];
$swHb1 = ['Scooterworks: Universal Parts front panel, BT49QT-7', 'https://www.scooterworks.com/products/universal-parts-right-front-panel-for-bt49qt-7-handsome-boy-134-74'];
$swHb2 = ['Scooterworks: Universal Parts tail light, BT49QT-7', 'https://www.scooterworks.com/products/universal-parts-tail-light-for-bt49qt-7-handsome-boy-134-90'];
$swYy = ['Scooterworks: Universal Parts rear panel, YY150T-12', 'https://www.scooterworks.com/products/universal-parts-rear-center-panel-for-yy150t-12-scooters'];
$swBuddy = ['Scooterworks: Genuine Buddy front panel', 'https://www.scooterworks.com/products/white-front-panel-buddy-body-p66210027100'];
$wpZnen = ['Wikipedia: Znen', 'https://en.wikipedia.org/wiki/Znen'];
$wpBaotian = ['Wikipedia: Baotian Motorcycle Company', 'https://en.wikipedia.org/wiki/Baotian_Motorcycle_Company'];
$swMaddog = ['Scooterworks blog: custom Ice Bear Maddog', 'https://www.scooterworks.com/blogs/news/rogan-s-custom-ice-bear-maddog'];
$motobuys150 = ['MotoBuys: PMZ150-22 listing', 'https://motobuys.com/products/pmz150-22'];
$venom = ['Venom Motorsports: Maddog Gen V PMZ50-22', 'https://www.venommotorsportsusa.com/products/maddog-50cc-generation-v-scooter-icebear-pmz50-22'];
$sdoc = ['ScooterDoc forum: replacing a generic scooter body', 'https://scooterdoc.proboards.com/thread/8734/replacing-generic-chinese-scooter-body'];
$itr = ['It Is The Ride forum: Tao CY50B body panels', 'https://itistheride.boards.net/thread/8298/tao-cy50b-body-panels'];
$f49 = ['49ccScoot forum: unknown scooter body panels', 'https://49ccscoot.proboards.com/thread/17795/unknown-chinese-scooter-body-panels'];
$dawg = ['ScootDawg forum: cracked body panels', 'https://scootdawg.proboards.com/thread/31907/cracked-broken-body-panels-best'];
$tesla = ['Tesla body repair manual: plastic repair', 'https://service.tesla.com/docs/BodyRepair/Body_Repair_Procedures/Model_3/HTML/en-us/GUID-D222B145-70E7-4A18-A8C3-123EB14BAE63.html'];
$sem = ['SEM Products: plastic identification guide', 'https://semproducts.com/blog/automotive-plastic-id-guide'];
$efix = ['EngineerFix: fixing motorcycle fairings', 'https://engineerfix.com/how-to-fix-motorcycle-fairings-a-step-by-step-guide/'];
$poly = ['Polyvance: identifying plastics', 'https://polyvance.com/identify.php?p=485'];
$badass = ['Badass Custom Coatings: plastic identification', 'https://badasscustomcoatings.ca/?p=33098'];
$cg = ['Cycle Gear Common Tread: vinyl wrap graphics', 'https://www.cyclegear.com/common-tread/how-to-make-simple-motorcycle-graphics-with-vinyl-wrap'];
$hexis = ['Hexis: wrap film application sheet (PDF)', 'https://hexis-graphics.com/documents/fichespose/document_en/imn_v100WG2_FPP_anglais.pdf'];
$ftc = ['FTC: Harley-Davidson warranty action (2022)', 'https://www.ftc.gov/node/79269'];
$dw = ['Dickinson Wright: FTC right-to-repair orders', 'https://www.dickinson-wright.com/news-alerts/right-to-repair-orders-issued-by-ftc'];
$tx = ['Texas Legislature: HB 2963 enrolled text', 'https://capitol.texas.gov/tlodocs/89R/billtext/html/HB02963F.htm'];
$wpRtr = ['Wikipedia: Right to repair', 'https://en.wikipedia.org/wiki/Right_to_repair'];
$ama = ['Cycle News: AMA supports the REPAIR Act', 'https://www.cyclenews.com/2025/02/article/ama-supports-re-introduction-of-the-repair-act/'];
$ri = ['Rhode Island Legislature: Motorcycle Industry Council testimony (PDF)', 'https://www.rilegislature.gov/Special/comdoc/House%20Corporations%202026/03-12-2026--H7180--Scott_Schloegel(Motorcycle%20Industry%20Council)--cor.pdf'];

return [
    'sections' => [
        ['h' => 'The view from the trade', 'status' => 'trade',
         'p' => ['This is how a working scooter shop owner sees it, stated as his experience. Manufacturers restrict replacement body panels by design. When a panel breaks and no replacement can be had, the owner is pushed toward buying a whole new scooter.',
             'He adds the other half. A body shop can often make a custom repair to a broken panel. That is worth doing when the scooter is worth it to its owner.',
             'This is trade experience and opinion. The sections below say separately what the research could and could not support.']],

        ['h' => 'What the evidence supports',
         'p' => ['**No evidence of intent was found.** Two rounds of research found no importer, maker, regulator or trade-press statement that panels are held back on purpose. That part of the trade view stays an opinion.',
             '**Panels are often hard to get in practice.** That much has support, though most of it comes from forums and sellers. The reasons the research found are listed below with their status.',
             '**Single panels are openly sold for several brands.** That is the counter-evidence, also listed below.',
             'A fair summary: many shops find panels for cheap imported scooters hard to source, and a set of plastics can come close to the value of the scooter. Nothing found shows that makers do this on purpose.'],
         'list' => [
             ['**The importer admission.** In 2012 a US importer told the trade press that hard-to-find parts are one of the standard complaints about Chinese scooters, along with units that arrive unassembled or damaged and weak support. He was describing the category to set his own brand apart. He spoke about parts in general, not panels, and said nothing about intent.', 'confirmed', [$psb]],
             ['**Set cost against scooter value.** One forum member said buying all the plastic for a damaged 50cc may cost as much as a new scooter. That is one owner\'s opinion.', 'reported', [$sdoc]],
             ['**Set cost, the only worked figures.** Eight Wolf RX-50 body items listed on one day add up to about $444 before shipping, without the side panels, front cover or lights. The single prices are confirmed listings; the sum is the researcher\'s arithmetic. No scooter retail price or insurer write-off rule was read, so "costs more than the scooter is worth" remains a forum opinion.', 'unverified', [$qspRx]],
             ['**Freight.** On one thread the only near match for a seat-mount plastic cost less than its shipping, and a parts seller said shipping body parts is expensive and cannot really be avoided. No freight rates or shipping-damage rates were found.', 'reported', [$f49]],
             ['**Colour match.** One forum member said matching colour is hard. That single remark is all the research found on colour.', 'reported', [$sdoc]],
             ['**Fragile clips.** TaoTao CY50B panels are held by screws plus tabs and clips that break easily on removal. Panels get damaged this way during ordinary jobs such as reaching the carburetor. Another owner complained of large numbers of screws and clips that break.', 'reported', [$itr, $sdoc]],
             ['**Model numbers do not match panels.** A parts seller says TaoTao body parts often do not line up with a model number or production run. This is a seller\'s own statement.', 'unverified', [$vmcTao]],
             ['**Stock gaps.** Two TaoTao parts sellers showed popular Thunder 50 panels sold out in every colour or backordered. That is a supply gap, not proof of intent. Seen in search summaries only; the product pages could not be opened.', 'unverified', [$tpdHead, $vmcFace]],
             ['**Short model runs.** No maker statement about short model runs was found. Two leads only: a dealer describes the Ice Bear Maddog Gen V as a complete redesign from earlier generations (search summary only), and Lance keeps a "Discontinued Scooters" section on its site. Whether panels for discontinued models stay available was not found.', 'unverified', [$venom, $lance]],
             ['**Warranty.** One dealer\'s parts warranty is reported to leave out body panels, along with tyres, rims, fuses, forks and shocks. Search summary only.', 'unverified', [$motobuys]],
             ['**Counter-evidence: Wolf.** The store Wolf links to has a plastics section for every model, with RX-50 panels in stock at about $21 to $65 each on the day they were read. This is the clearest example against "panels are withheld".', 'confirmed', [$qsp, $qspRx]],
             ['**Counter-evidence: TaoTao.** A specialist seller lists body parts for 26 TaoTao models by name. Confirmed as a seller listing only.', 'confirmed', [$vmcTao]],
             ['**Counter-evidence: Bintelli.** A public parts store with 961 items in its body and frame category.', 'confirmed', [$binParts]],
             ['**Counter-evidence: Italika.** The brand runs its own parts finder with a plastics category and a colour filter.', 'confirmed', [$itaRef]],
             ['**Counter-evidence: common shared bodies.** A third-party parts brand (Universal Parts) sells single panels for the Sunny, Handsome Boy and YY150T-12 bodies. Search summaries only.', 'unverified', [$swSunny, $swHb1, $swYy]],
             ['**Old prices.** In 2010 an owner chose to repair a cracked panel rather than pay about $50 for a new one, and a UK member reported Baotian QT-9 side panels at about 12 pounds. For common bodies, single panels were cheap then.', 'reported', [$dawg]],
             'Not found: any panel sold only as part of a complete set (every listing seen was for single panels); any full body set for any brand; any importer saying panels are unavailable; whether panels sold "by colour" are painted or moulded in colour.',
         ]],

        ['h' => 'Availability brand by brand',
         'p' => ['Prices and stock are as shown on the day they were read and will go stale. "Confirmed" here means the listing or the page exists. It does not mean the part fits your scooter. Compare the old panel, its mounting points and its size before you pay.'],
         'list' => [
             ['**TaoTao.** The easiest of these brands. VMC Chinese Parts has a body-parts page for each of 26 TaoTao scooter models, among them the ATM50A1 Pony, Speedy, Thunder 50, Blade 50, CY50B, EVO 50, Powermax 150, Lancer 150 and Quantum 150. The seller warns that TaoTao body parts often do not line up with a model number, and tells buyers to check dimensions and the fitment list or email photos.', 'confirmed', [$vmcTao, $vmcSel, $vmcBody]],
             ['**TaoTao, prices and a second seller.** taotaopartsdirect.com lists single Powermax 150 and Thunder 50 panels. Search summaries of both sellers showed single panels at about $19 to $97, sold by colour, with several colours sold out or backordered. The product pages refused to open, so prices, colours and stock are not verified. Who runs the second site was not established.', 'unverified', [$tpdPower, $tpdThunder, $vmcFace]],
             ['**Ice Bear.** The importer\'s parts page offers parts diagrams per model as downloads, a contact link and a dealer-only portal. It shows no shop, prices, stock or ordering steps. How an owner actually buys an Ice Bear panel was not found.', 'confirmed', [$iceParts, $ice]],
             ['**Vitacci.** The importer says it sells business-to-business only, through authorised dealers, and shows no parts page. Ask a Vitacci dealer. No other panel source was found.', 'confirmed', [$vitacci]],
             ['**Wolf.** The best case found. Wolf\'s own site sends owners to qualityscooterparts.com in Clearwater, Florida, open to trade and retail. It has a parts page with a Plastics section for each of 17 or more models. RX-50 parts shown in stock on the day: floor board $64.99, upper and lower leg shields $51.99 each, speedometer cover $45.99, battery cover $20.99. No full body kit was shown.', 'confirmed', [$wolf, $qsp, $qspRx]],
             ['**Wolf, second source.** An independent shop lists an RX-50 lower left side panel at $85.99 with a choice of six colours. Stock was not shown.', 'confirmed', [$ecs]],
             ['**Lance.** Parts go through a dealers\' portal. The public site has only an accessories shop. So an owner orders panels through a Lance dealer. Panel prices, and whether dealers can still get panels for discontinued models, were not found.', 'confirmed', [$lanceParts, $lance]],
             ['**Lance, which donor.** Today\'s Lance scooters are based on SYM (Taiwan) designs. Lance started as a reseller of Znen scooters and moved to SYM around 2010. A Znen donor is relevant only to old Lance models such as the Vintage. From an enthusiast news blog.', 'reported', [$buzz]],
             ['**Bintelli.** Bintelli runs a public online parts store with a "Body Pieces and Frame" category of 961 items. The page read showed no model list or prices. In 2012 the importer told the trade press that dealers order parts from its Florida base.', 'confirmed', [$binParts, $psb]],
             ['**Bintelli, stock claim.** The company says it holds over a million dollars of parts. This is its own claim.', 'unverified', [$bin]],
             ['**Amigo.** The importer\'s site is written for dealers and shows no parts page. Contact is by email or phone. No panel source was found.', 'confirmed', [$amigo]],
             ['**BMS.** No panel source was found. The importer\'s site could not be read. One lead: Wikipedia lists the BMS Heritage as a rebadged Znen C Artemis, so Znen retro panels are worth checking against the actual panel.', 'unverified', [$bms, $wpZnen]],
             ['**Roketa.** Leads only. The roketa.com address no longer resolves, which suggests no importer parts channel is left. Roketa names (Maui 50, Bahama MC-07-50, Fiji) appear in Universal Parts fitment lists at Scooterworks, and Monster Scooter Parts has a Roketa section by model code. Whether that section includes panels was not established.', 'unverified', [$roketa, $swSunny, $swHb1, $swYy, $msp]],
             ['**Italika (Mexico).** Italika runs its own parts site with a finder by type, displacement, year, model and colour, and a covers and plastics category. Individual listings and prices were not read.', 'confirmed', [$itaMx, $itaRef]],
             ['**Italika, other sources.** Mercado Libre Mexico shows individual Italika covers from third-party sellers, some labelled original and some "compatible" (search summary only). Italika says more than 900 parts stores stock its original parts (company claim). How to buy Italika panels from the US was not found.', 'unverified', [$ml, $itaWho]],
         ]],

        ['h' => 'Ways around a missing panel',
         'p' => ['Start with the cheapest route. Whatever you do, keep the lights and turn signals working.',
             'The plastic identification and repair sources below are about general plastics, cars and motorcycle fairings. None is about Chinese scooter panels. What plastic these panels are made of was not found for any brand, so read the stamp on your own panel.'],
         'list' => [
             ['**Donor scooter on the same body.** A forum administrator\'s rule: brand and model matter little, because a few factories build these scooters and they are rebadged many times. What matters for parts is the engine type and the body style. He added that mounts differ and not every panel fits every frame. See the shared-body table below, and treat every row as a lead to check.', 'reported', [$f49]],
             ['**Same factory is not the same body.** Bintelli scooters are built at Znen, and other importers also sell Znen-built scooters, but Bintelli adds its own specifications. A shared factory does not by itself mean shared panels. Stated by the importer in the trade press in 2012.', 'confirmed', [$psb]],
             ['**Unused mounting points.** A forum poster stripping a Manco Hornet 50 found unused mounting points on the frame and took that as a sign the frame is shared with other models. No donor chart from a factory or importer was found for any body.', 'reported', [$sdoc]],
             ['**Match by measurement and photos, not by model name.** This is a seller\'s own advice to buyers.', 'confirmed', [$vmcBody]],
             ['**Used and salvage.** Forum members named Scrappy Dog Scooters for used chassis and body parts (2017 to 2018), and GS Motorworks and scootersus.com for body parts (2013). Whether any of them still trades was not checked.', 'reported', [$f49, $sdoc]],
             ['**Run without the damaged panels.** Forum members suggest keeping the front panels, lights and turn signals and riding without the rest, tidying the exposed wiring with sleeving. Another suggestion: move a good engine onto a different body.', 'reported', [$sdoc, $f49]],
             ['**Do not break more clips.** Work slowly on tabs and clips. On a TaoTao CY50B, take the seat bucket off first so you can see the fasteners.', 'reported', [$itr]],
             ['**Identify the plastic: look for the stamp.** Look on the inside face for moulded letters such as ABS, PP, PC+ABS, TPO or PUR. Identify the material before choosing a repair. A car maker\'s body-repair manual, a refinish-products maker and a motorcycle repair guide all say this.', 'confirmed', [$tesla, $sem, $efix]],
             ['**No stamp: sanding test.** Sand or grind lightly on a hidden spot. If the plastic smears, it is a thermoplastic (ABS, PP, TPO) and can be welded. If it turns to powder, it is a thermoset and cannot be melted. Single supplier source.', 'unverified', [$sem]],
             ['**No stamp: burn and float tests.** A burn test on a hidden edge: ABS gives black smoke and a sharp smell. A float test: PP and TPO float in water, ABS sinks. A plastic-welding supplier cautions that these tests are better at ruling plastics out than at naming one. The float test and the caution come from search summaries.', 'unverified', [$efix, $badass, $poly]],
             ['**Plastic welding (thermoplastics only).** Work from the back. Cut a V along the crack, melt the base material with a plastic welder or temperature-controlled iron, and fuse in filler rod of the same plastic to about half the panel thickness. In stressed areas or through a mounting hole, melt stainless mesh into the back. From a general motorcycle fairing guide.', 'unverified', [$efix]],
             ['**One owner\'s weld-and-back method.** Tape the pieces together, melt a channel about three-quarters through from the back, fill it, then coat the back with JB Weld (the product he named) for several inches either side as reinforcement. Let it cure fully before sanding, filling and painting the front.', 'reported', [$dawg]],
             ['**Epoxy and backing.** For plastics that do not weld well, and for fibreglass: clean, sand with 80 grit, bond with two-part epoxy or plastic adhesive over a backing patch of plastic or fibreglass mat, and cure under light clamping. Broken tabs: roughen both faces, epoxy and clamp. From a general fairing guide.', 'unverified', [$efix]],
             ['**What body shops use.** One car maker\'s body-repair procedure names two accepted methods for plastic parts: nitrogen welding or two-part plastic-repair adhesive, on non-safety parts only. This is a procedure for cars.', 'confirmed', [$tesla]],
             ['**Paint.** Thermoplastics generally need an adhesion promoter before adhesive, filler or paint. Clean first with a water-based cleaner, then a solvent-based one. To finish: level with 80 grit, then 180 and 320, plastic filler in thin coats, flexible primer, 400 to 600 grit, colour coats, two-part clear. Supplier and general guide sources.', 'unverified', [$sem, $efix]],
             ['**Vinyl wrap.** Take the part off if you can, wash it, and wipe it with rubbing alcohol. Cut the film an inch or two oversize, work from the centre out, and warm it on the lowest heat setting until it stretches. Do not overheat or overstretch. The source covers graphics, not full wraps, and does not say vinyl hides cracks, so repair the crack first. A single retailer article from 2020.', 'unverified', [$cg]],
             ['**Vinyl on bare ABS.** One film maker is reported to advise against wrapping bare ABS parts. From a search summary of a document that was not opened.', 'unverified', [$hexis]],
             'Custom bodywork: no custom bodywork shop, price or method written for Chinese scooter panels was found. The shop owner\'s point that a body shop can often repair a panel stands as trade experience.',
             'Not found: a method for making a panel in fibreglass; ABS cement or solvent slurry repair.',
         ]],

        ['h' => 'Right to repair: what the law does and does not cover',
         'list' => [
             ['**The main point.** None of the laws and actions found obliges a maker or importer to keep cosmetic body panels in stock. They deal with warranty terms, repair information, tools and diagnostic data. This is the researcher\'s reading of the sources below.', 'unverified', [$ftc, $tx]],
             ['**FTC and Harley-Davidson, June 2022.** The FTC said Harley-Davidson\'s warranty told owners that using independent dealers for parts or repair would cancel cover. Under the Magnuson-Moss Warranty Act a warranty cannot be tied to branded parts or service unless those are free. The order requires warranty wording that third-party parts and independent repair do not void cover.', 'confirmed', [$ftc]],
             ['**What that means for a scooter owner.** A US warranty cannot lawfully be voided just because a non-brand panel or an independent shop was used. This applies the FTC\'s stated rule to scooters. No FTC action against a scooter importer was found. The final order is reported as approved in October 2022 (search summary only).', 'unverified', [$ftc, $dw]],
             ['**Texas HB 2963.** The state\'s digital right-to-repair law expressly leaves out powersports vehicles, defined to include motorcycles and mopeds. It took effect on 1 September 2026 for equipment first sold in Texas from that date. So it gives a scooter owner nothing.', 'confirmed', [$tx]],
             ['**Other states.** New York, Minnesota, California, Oregon, Colorado and Washington cover consumer electronics, appliances, farm equipment or wheelchairs. Massachusetts covers cars. The article read mentions no motorcycle or scooter coverage. Florida: not found. Wikipedia only.', 'unverified', [$wpRtr]],
             ['**Federal REPAIR Act (H.R. 1566).** Reintroduced in February 2025. It would give vehicle owners and independent shops access to tools, software and repair data. The American Motorcyclist Association endorsed it and says the wording keeps motorcycles in. It was not law as far as the research found. Single trade-press report.', 'unverified', [$ama]],
             ['**Industry position.** The Motorcycle Industry Council is reported to oppose including powersports in such laws and to have asked Rhode Island in March 2026 to exclude them. From a search summary of a document that was not opened.', 'unverified', [$ri]],
         ]],
    ],

    // Every row is a lead, not a fitment guarantee: compare the actual panel and its mounting points.
    'shells' => [
        ['style' => '"Sunny" style 50cc (QMB139 engine)', 'code' => 'BT49QT-9, BD50QT-9A, YY50QT-6, LB50QT, SL50QT-7, ATM50',
         'sold_as' => 'TaoTao ATM50, Pony 50 and Speedy 50; JM Star Sunny 50; Jonway Beta 50 (YY50QT-6); Roketa Maui 50; Baotian BT49QT-9; Boom BD50QT-9A; Longbo LB50QT; SunL SL50QT-7. From one parts brand\'s fitment list, seen in search summaries only. Compare the actual panel.',
         'status' => 'unverified', 'src' => [$wmSunny, $swSunny]],
        ['style' => '"Handsome Boy" style 50cc (QMB139 engine)', 'code' => 'BT49QT-7',
         'sold_as' => 'Baja BE500, Roketa Bahama MC-07-50, SunL SL50QT-2, VIP Future Champion, Jonway Lambda. From Universal Parts fitment lists at Scooterworks, seen in search summaries only. The lists call themselves "some common models", not guarantees.',
         'status' => 'unverified', 'src' => [$swHb1, $swHb2]],
        ['style' => 'Full-size 150cc "YY150T-12" style', 'code' => 'YY150T-12 / 150T-12',
         'sold_as' => 'Jonway YY150T-12, Baja SC150, Roketa Fiji, Tank Racer, TNG DR150, Vento Phantom. From a Universal Parts fitment list, seen in a search summary only. VMC separately lists body parts for the Jonway 150T-12A, so two sellers supply this body.',
         'status' => 'unverified', 'src' => [$swYy, $vmcSel]],
        ['style' => 'Znen "C Artemis" retro (Vespa look)', 'code' => 'ZN50QT-E, ZN125T-E, ZN150T-E',
         'sold_as' => 'USA: Flyscooters Il Bello, Lance Vintage, BMS Heritage. UK: Lexmoto Tommy. Also Jinlun JL125T-10 Retro. Wikipedia only.',
         'status' => 'unverified', 'src' => [$wpZnen]],
        ['style' => 'Baotian 50cc range', 'code' => 'BT49QT-9, BT49QT-11, BT49QT-12, BT49QT-28A-13',
         'sold_as' => 'Baotian only. Wikipedia names no rebadges of these (BT49QT-12 is the Rebel and Rocky; BT49QT-28A-13 is a two-stroke). Wikipedia only.',
         'status' => 'unverified', 'src' => [$wpBaotian]],
        ['style' => 'Ice Bear Maddog (Ruckus look)', 'code' => 'PMZ50-19, PMZ50-21, PMZ50-22',
         'sold_as' => 'Ice Bear Maddog generations. A dealer describes Gen V (PMZ50-22) as a full redesign, which would mean earlier panels do not carry over. No source was found confirming that Honda Ruckus body parts fit. Search summaries only.',
         'status' => 'unverified', 'src' => [$venom, $swMaddog, $motobuys150]],
    ],
];
