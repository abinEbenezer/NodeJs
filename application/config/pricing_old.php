<?php

defined('BASEPATH') or exit('No direct script access allowed');

$config['pricing_plans'] = array(
    //plan names
    'bronze' => array(
        '1' => array( // Express courier Id in Database
            'z1' => '34.00',
            'z2' => '36.00',
            'z3' => '43.00',
            'z4' => '48.00',
            'z5' => '60.00',
            'min_cod' => '36.00', //min cod charges
            'cod_charges' => '2.36', //cod percentage charges
            'z1_addwgt' => '34.00',
            'z2_addwgt' => '36.00',
            'z3_addwgt' => '43.00',
            'z4_addwgt' => '48.00',
            'z5_addwgt' => '60.00',
        ),
    ),
    'silver' => array(
        '1' => array( // Express courier Id in Database
            'z1' => '32.00',
            'z2' => '34.00',
            'z3' => '41.00',
            'z4' => '46.00',
            'z5' => '58.00',
            'min_cod' => '35.00', //min cod charges
            'cod_charges' => '2.36', //cod percentage charges
            'z1_addwgt' => '32.00',
            'z2_addwgt' => '34.00',
            'z3_addwgt' => '41.00',
            'z4_addwgt' => '46.00',
            'z5_addwgt' => '58.00',
        ),
    ),
    'gold' => array(
        '1' => array( //Express courier Id in Database
            'z1' => '29.00',
            'z2' => '31.00',
            'z3' => '38.00',
            'z4' => '43.00',
            'z5' => '55.00',
            'min_cod' => '34.00', //min cod charges
            'cod_charges' => '1.77', //cod percentage charges
            'z1_addwgt' => '29.00',
            'z2_addwgt' => '31.00',
            'z3_addwgt' => '38.00',
            'z4_addwgt' => '43.00',
            'z5_addwgt' => '55.00',
        ),
    ),
    'platinum' => array(
        '1' => array( // Express courier Id in Database
            'z1' => '28.00',
            'z2' => '30.00',
            'z3' => '36.00',
            'z4' => '40.00',
            'z5' => '52.00',
            'min_cod' => '33.00', //min cod charges
            'cod_charges' => '1.77', //cod percentage charges
            'z1_addwgt' => '28.00',
            'z2_addwgt' => '30.00',
            'z3_addwgt' => '36.00',
            'z4_addwgt' => '40.00',
            'z5_addwgt' => '52.00',
        ),
    ),
);
$config['pricing_plans']['default'] = $config['pricing_plans']['bronze'];


// Tarrif Rates 26-Nov-2021

// Set XB Franchisee Seller Pricing for Surface/Air
$config['cargo_pricing_plans'] = array(
    'surface' => array(
        '500' => array(
            'z1' => '25.00',
            'z2' => '28.00',
            'z3' => '32.00',
            'z4' => '42.00',
            'z5' => '65.00',
            'z6' => '43.00',
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '500' => array(
                    'z1_addwgt' => '8.00',
                    'z2_addwgt' => '11.00',
                    'z3_addwgt' => '15.00',
                    'z4_addwgt' => '23.00',
                    'z5_addwgt' => '40.00',
                    'z6_addwgt' => '23.00'
                )
            )
        ),
        '1000' => array(
            'z1' => '40.00',
            'z2' => '48.00',
            'z3' => '55.00',
            'z4' => '62.00',
            'z5' => '100.00',
            'z6' => '64.00',
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '1000' => array(
                    'z1_addwgt' => '40.00',
                    'z2_addwgt' => '48.00',
                    'z3_addwgt' => '55.00',
                    'z4_addwgt' => '62.00',
                    'z5_addwgt' => '100.00',
                    'z6_addwgt' => '64.00'
                    
                )
            )
        ),
        '2000' => array(
            'z1' => '55.00',
            'z2' => '72.00',
            'z3' => '88.00',
            'z4' => '108.00',
            'z5' => '160.00',
            'z6' => '108.00',
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '1000' => array(
                    'z1_addwgt' => '27.50',
                    'z2_addwgt' => '36.00',
                    'z3_addwgt' => '44.00',
                    'z4_addwgt' => '54.00',
                    'z5_addwgt' => '80.00',
                    'z6_addwgt' => '54.00'
                )
            )
        ),
    ),
);

for ($i=3; $i<=6; $i++) {
    $config['cargo_pricing_plans']['surface'][$i*1000] = array(
        'z1' => number_format($i * '26.00', 2),
        'z2' => number_format($i * '30.00', 2),
        'z3' => number_format($i * '36.00', 2),
        'z4' => number_format($i * '42.00', 2),
        'z5' => number_format($i * '58.00', 2),
        'z6' => number_format($i * '47.00', 2),
        'min_cod' => '25.00', //min cod charges
        'cod_charges' => '1.3', //cod percentage charges
        'addwgt' => array(
            '1000' => array(
                'z1_addwgt' => '26.00',
                'z2_addwgt' => '30.00',
                'z3_addwgt' => '36.00',
                'z4_addwgt' => '42.00',
                'z5_addwgt' => '58.00',
                'z6_addwgt' => '47.00'
                
            )
        )
    );
}

for ($i=7; $i<=20; $i++) {
    $config['cargo_pricing_plans']['surface'][$i*1000] = array(
        'z1' => number_format($i * '18.00', 2),
        'z2' => number_format($i * '22.00', 2),
        'z3' => number_format($i * '32.00', 2),
        'z4' => number_format($i * '37.00', 2),
        'z5' => number_format($i * '60.00', 2),
        'z6' => number_format($i * '39.00', 2),
        'min_cod' => '25.00', //min cod charges
        'cod_charges' => '1.3', //cod percentage charges
        'addwgt' => array(
            '1000' => array(
                'z1_addwgt' => '18.00',
                'z2_addwgt' => '22.00',
                'z3_addwgt' => '32.00',
                'z4_addwgt' => '37.00', 
                'z5_addwgt' => '60.00',
                'z6_addwgt' => '39.00'
            )
        )
    );
}

$config['cargo_pricing_plans']['air'] = array(
    '1000' => array(
        'z1' => '00.00',
        'z2' => '00.00',
        'z3' => '92.00',
        'z4' => '112.00',
        'z5' => '150.00',
        'z6' => '128.00',       
        'min_cod' => '25.00', //min cod charges
        'cod_charges' => '1.3', //cod percentage charges
        'addwgt' => array(
            '1000' => array(
                'z1_addwgt' => '00.00',
                'z2_addwgt' => '00.00',
                'z3_addwgt' => '92.00',
                'z4_addwgt' => '112.00',
                'z5_addwgt' => '150.00',
                'z6_addwgt' => '128.00'      
            )
        )
    ),
    '2000' => array(
        'z1' => '00.00',
        'z2' => '00.00',
        'z3' => '180.00',
        'z4' => '220.00',
        'z5' => '280.00',
        'z6' => '246.00',      
        'min_cod' => '25.00', //min cod charges
        'cod_charges' => '1.3', //cod percentage charges
        'addwgt' => array(
            '1000' => array(
                'z1_addwgt' => '00.00',
                'z2_addwgt' => '00.00',
                'z3_addwgt' => '90.00',
                'z4_addwgt' => '110.00',
                'z5_addwgt' => '140.00',
                'z6_addwgt' => '123.00'          
            )
        )
    ),
);

for ($i=3; $i<=6; $i++) {
    $config['cargo_pricing_plans']['air'][$i*1000] = array(
        'z1' => '00.00',
        'z2' => '00.00',
        'z3' => number_format($i * '78.00', 2),
        'z4' => number_format($i * '90.00', 2),
        'z5' => number_format($i * '115.00', 2),
        'z6' => number_format($i * '100.00', 2),
        'min_cod' => '25.00', //min cod charges
        'cod_charges' => '1.3', //cod percentage charges
        'addwgt' => array(
            '1000' => array(
                'z1_addwgt' => '00.00',
                'z2_addwgt' => '00.00',
                'z3_addwgt' => '78.00',
                'z4_addwgt' => '90.00',
                'z5_addwgt' => '115.00',
                'z6_addwgt' => '100.00'
            )
        )
    );
}

for ($i=7; $i<=20; $i++) {
    $config['cargo_pricing_plans']['air'][$i*1000] = array(
        'z1' => '00.00',
        'z2' => '00.00',
        'z3' => number_format($i * '74.00', 2),
        'z4' => number_format($i * '88.00', 2),
        'z5' => number_format($i * '110.00', 2),
        'z6' => number_format($i * '96.00', 2),
        'min_cod' => '25.00', //min cod charges
        'cod_charges' => '1.3', //cod percentage charges
        'addwgt' => array(
            '1000' => array(
                'z1_addwgt' => '00.00',
                'z2_addwgt' => '00.00',
                'z3_addwgt' => '74.00',
                'z4_addwgt' => '88.00',
                'z5_addwgt' => '110.00',
                'z6_addwgt' => '96.00'              
            )
        )
    );
}

$config['mrp_markup'] = array(
    'surface' => array(
        'percentage' => array(
            '500' => '200',
            'other' => '160'
        )
    ),
    'air' => array(
        'percentage' => array(
            '500' => '200',
            'other' => '160'
        )
    )
);

$config['cargo_gst_percentage'] = 18;