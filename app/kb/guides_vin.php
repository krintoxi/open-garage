<?php
// What a VIN can and cannot tell you on a Chinese-built scooter or motorcycle. Checked 2026-12-02 against the
// U.S. NHTSA vPIC service (the WMI table in wmi.php was generated from it).
if (!defined('APP_ROOT')) { http_response_code(403); exit('Forbidden'); }
$vpic = ['NHTSA vPIC API', 'https://vpic.nhtsa.dot.gov/api/'];
return [
    'vin' => [
        'group' => 'How they work', 'title' => 'Reading the VIN on a Chinese scooter or motorcycle',
        'summary' => 'The VIN names the factory and the model year reliably. It names the model only when the factory filed its codes with NHTSA. It never names the importer brand on the bodywork.',
        'sections' => [
            ['h' => 'What the 17 characters mean', 'status' => 'confirmed',
             'table' => [['Position', 'What it is', 'How far to trust it'],
                 ['1 to 3', 'World Manufacturer Identifier (WMI): the factory. A first character of L or H means built in China.', 'Reliable. We list only codes found in the NHTSA registry.'],
                 ['4 to 8', 'The maker\'s own code for model, body and engine.', 'Each factory uses its own scheme. It can be decoded only where the factory filed the scheme with NHTSA.'],
                 ['9', 'Check digit.', 'A wrong check digit usually means a typing mistake. Some factories also get it wrong.'],
                 ['10', 'Model year.', 'Reliable on machines sold in the US.'],
                 ['11', 'Assembly plant.', 'Maker-specific.'],
                 ['12 to 17', 'Serial number.', '']],
             'src' => [$vpic]],
            ['h' => 'Factory, not brand', 'status' => 'confirmed',
             'p' => ['One factory sells the same scooter under many importer names, and the VIN carries only the factory\'s code. NHTSA\'s registry shows this directly: code L9N belongs to Zhejiang Taotao Vehicles and is filed for the TaoTao, Denago and Gotrax names; code LE8 belongs to Guangzhou Huaye and is filed for Amigo and Lance; code L4H belongs to Ningbo Longjia and is filed for Genuine, Chicago Scooter Company and SSR.',
                 'So this app reports "built by" from the VIN and leaves the brand to you. The brand is on the bodywork and on the frame label; the engine family is stamped on the engine case.'],
             'src' => [['NHTSA vPIC: L9N', 'https://vpic.nhtsa.dot.gov/api/vehicles/DecodeWMI/L9N?format=json'], ['NHTSA vPIC: LE8', 'https://vpic.nhtsa.dot.gov/api/vehicles/DecodeWMI/LE8?format=json'], ['NHTSA vPIC: L4H', 'https://vpic.nhtsa.dot.gov/api/vehicles/DecodeWMI/L4H?format=json']]],
            ['h' => 'When the model does decode', 'status' => 'confirmed',
             'p' => ['Factories that sell in the US must file their VIN scheme with NHTSA, and some file it in enough detail to give the model and engine size. A TaoTao-pattern VIN we tested came back as a 2014 TaoTao ATM50-A, 50 cc scooter, built in Jinyun. A Znen-pattern VIN came back with the make and engine size but no usable model name.',
                 'When you add a vehicle by VIN, the app asks NHTSA first and shows whatever the factory filed. If NHTSA has nothing, the app falls back to the factory code and says so.'],
             'src' => [$vpic]],
            ['h' => 'Where it is not reliable', 'status' => 'confirmed',
             'p' => ['**Machines never sold in the US.** Brands sold only in Latin America, Italika among them, are not in the NHTSA registry. We found no Italika entry there, so we do not decode those VINs beyond the country and the model year.',
                 '**Positions 4 to 8 on unfiled factories.** We do not guess a model or an engine from them.',
                 '**Importer brand.** Never in the VIN.',
                 '**Small factories.** A WMI whose third character is 9 is shared by many small makers and needs positions 12 to 14 as well. This app does not decode those.'],
             'src' => [$vpic, ['NHTSA vPIC: manufacturer search "italika"', 'https://vpic.nhtsa.dot.gov/api/vehicles/GetWMIsForManufacturer/italika?format=json']]],
            ['h' => 'Where to find the VIN', 'status' => 'trade',
             'p' => ['On scooters it is usually stamped into the frame at the steering head or under a small cover in the floorboard or leg shield, and printed on the maker\'s label on the frame. It should match the title or certificate of origin exactly.']],
        ],
    ],
];
