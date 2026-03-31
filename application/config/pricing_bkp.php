<?php

defined('BASEPATH') or exit('No direct script access allowed');

// $this->CI =& get_instance();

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

// Tarrif Rates 25-Feb-2022
// Set XB Franchisee Seller Pricing for Surface/Air
// if(!empty($this->CI->session->userdata('user_info')->user_id)  && $this->CI->session->userdata('user_info')->user_id == '6046'){

    $config['cargo_pricing_plans'] = array(
        'surface' => array(
            '500' => array(
                'z1' => '26.00',
                'z2' => '31.00',
                'z3' => '31.00',
                'z4' => '34.00',
                'z5' => '47.00',
                'z6' => '38.00',
                'min_cod' => '25.00', //min cod charges
                'cod_charges' => '1.3', //cod percentage charges
                'addwgt' => array(
                    '500' => array(
                        'z1_addwgt' => '26.00',
                        'z2_addwgt' => '31.00',
                        'z3_addwgt' => '31.00',
                        'z4_addwgt' => '34.00',
                        'z5_addwgt' => '47.00',
                        'z6_addwgt' => '38.00'
                    )
                )
            ),
            '750' => array(
                'z1' => '30.00',
                'z2' => '35.00',
                'z3' => '35.00',
                'z4' => '41.00',
                'z5' => '55.00',
                'z6' => '45.00',
                'min_cod' => '25.00', //min cod charges
                'cod_charges' => '1.3', //cod percentage charges
                'addwgt' => array(
                    '750' => array(
                        'z1_addwgt' => '30.00',
                        'z2_addwgt' => '35.00',
                        'z3_addwgt' => '35.00',
                        'z4_addwgt' => '41.00',
                        'z5_addwgt' => '55.00',
                        'z6_addwgt' => '45.00'
                    )
                )
            ),
            '1000' => array(
                'z1' => '34.00',
                'z2' => '42.00',
                'z3' => '42.00',
                'z4' => '49.00',
                'z5' => '75.00',
                'z6' => '58.00',
                'min_cod' => '25.00', //min cod charges
                'cod_charges' => '1.3', //cod percentage charges
                'addwgt' => array(
                    '1000' => array(
                        'z1_addwgt' => '34.00',
                        'z2_addwgt' => '42.00',
                        'z3_addwgt' => '42.00',
                        'z4_addwgt' => '49.00',
                        'z5_addwgt' => '75.00',
                        'z6_addwgt' => '58.00'
                        
                    )
                )
            ),
            '1500' => array(
                'z1' => '42.00',
                'z2' => '53.00',
                'z3' => '53.00',
                'z4' => '64.00',
                'z5' => '103.00',
                'z6' => '78.00',
                'min_cod' => '25.00', //min cod charges
                'cod_charges' => '1.3', //cod percentage charges
                'addwgt' => array(
                    '1500' => array(
                        'z1_addwgt' => '42.00',
                        'z2_addwgt' => '53.00',
                        'z3_addwgt' => '53.00',
                        'z4_addwgt' => '64.00',
                        'z5_addwgt' => '103.00',
                        'z6_addwgt' => '78.00'
                        
                    )
                )
            ),
            '2000' => array(
                'z1' => '50.00',
                'z2' => '64.00',
                'z3' => '64.00',
                'z4' => '79.00',
                'z5' => '131.00',
                'z6' => '98.00',
                'min_cod' => '25.00', //min cod charges
                'cod_charges' => '1.3', //cod percentage charges
                'addwgt' => array(
                    '2000' => array(
                        'z1_addwgt' => '50.00',
                        'z2_addwgt' => '64.00',
                        'z3_addwgt' => '64.00',
                        'z4_addwgt' => '79.00',
                        'z5_addwgt' => '131.00',
                        'z6_addwgt' => '98.00'
                    )
                )
            ),
            '2500' => array(
                'z1' => '58.00',
                'z2' => '75.00',
                'z3' => '75.00',
                'z4' => '94.00',
                'z5' => '159.00',
                'z6' => '118.00',
                'min_cod' => '25.00', //min cod charges
                'cod_charges' => '1.3', //cod percentage charges
                'addwgt' => array(
                    '2500' => array(
                        'z1_addwgt' => '58.00',
                        'z2_addwgt' => '75.00',
                        'z3_addwgt' => '75.00',
                        'z4_addwgt' => '94.00',
                        'z5_addwgt' => '159.00',
                        'z6_addwgt' => '118.00'
                        
                    )
                )
            ),
            '3000' => array(
                'z1' => '66.00',
                'z2' => '86.00',
                'z3' => '86.00',
                'z4' => '109.00',
                'z5' => '187.00',
                'z6' => '138.00',
                'min_cod' => '25.00', //min cod charges
                'cod_charges' => '1.3', //cod percentage charges
                'addwgt' => array(
                    '3000' => array(
                        'z1_addwgt' => '66.00',
                        'z2_addwgt' => '86.00',
                        'z3_addwgt' => '86.00',
                        'z4_addwgt' => '109.00',
                        'z5_addwgt' => '187.00',
                        'z6_addwgt' => '138.00'
                        
                    )
                )
            ),
            '3500' => array(
                'z1' => '74.00',
                'z2' => '97.00',
                'z3' => '97.00',
                'z4' => '124.00',
                'z5' => '215.00',
                'z6' => '158.00',
                'min_cod' => '25.00', //min cod charges
                'cod_charges' => '1.3', //cod percentage charges
                'addwgt' => array(
                    '3500' => array(
                        'z1_addwgt' => '74.00',
                        'z2_addwgt' => '97.00',
                        'z3_addwgt' => '97.00',
                        'z4_addwgt' => '124.00',
                        'z5_addwgt' => '215.00',
                        'z6_addwgt' => '158.00'
                        
                    )
                )
            ),
            '4000' => array(
                'z1' => '82.00',
                'z2' => '108.00',
                'z3' => '108.00',
                'z4' => '139.00',
                'z5' => '243.00',
                'z6' => '178.00',
                'min_cod' => '25.00', //min cod charges
                'cod_charges' => '1.3', //cod percentage charges
                'addwgt' => array(
                    '4000' => array(
                        'z1_addwgt' => '82.00',
                        'z2_addwgt' => '108.00',
                        'z3_addwgt' => '108.00',
                        'z4_addwgt' => '139.00',
                        'z5_addwgt' => '243.00',
                        'z6_addwgt' => '178.00'
                        
                    )
                )
            ),
            '4500' => array(
                'z1' => '90.00',
                'z2' => '119.00',
                'z3' => '119.00',
                'z4' => '154.00',
                'z5' => '271.00',
                'z6' => '198.00',
                'min_cod' => '25.00', //min cod charges
                'cod_charges' => '1.3', //cod percentage charges
                'addwgt' => array(
                    '4500' => array(
                        'z1_addwgt' => '90.00',
                        'z2_addwgt' => '119.00',
                        'z3_addwgt' => '119.00',
                        'z4_addwgt' => '154.00',
                        'z5_addwgt' => '271.00',
                        'z6_addwgt' => '198.00'
                        
                    )
                )
            ),
            '5000' => array(
                'z1' => '98.00',
                'z2' => '130.00',
                'z3' => '130.00',
                'z4' => '169.00',
                'z5' => '299.00',
                'z6' => '218.00',
                'min_cod' => '25.00', //min cod charges
                'cod_charges' => '1.3', //cod percentage charges
                'addwgt' => array(
                    '5000' => array(
                        'z1_addwgt' => '98.00',
                        'z2_addwgt' => '130.00',
                        'z3_addwgt' => '130.00',
                        'z4_addwgt' => '169.00',
                        'z5_addwgt' => '299.00',
                        'z6_addwgt' => '218.00'
                        
                    )
                )
            ),
        ),
    );
    
    for ($i=6; $i<=20; $i++) {
        $config['cargo_pricing_plans']['surface'][$i*1000] = array(
            'z1' => number_format('98' + ($i - '5') * '12.00', 2),
            'z2' => number_format('130' + ($i - '5') * '18.00', 2),
            'z3' => number_format('130' + ($i - '5') * '18.00', 2),
            'z4' => number_format('169' + ($i - '5') * '26.00', 2),
            'z5' => number_format('299' + ($i - '5') * '44.00', 2),
            'z6' => number_format('218' + ($i - '5') * '38.00', 2),
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '1000' => array(
                    'z1_addwgt' => '34.00',
                    'z2_addwgt' => '42.00',
                    'z3_addwgt' => '42.00',
                    'z4_addwgt' => '49.00', 
                    'z5_addwgt' => '75.00',
                    'z6_addwgt' => '58.00'
                )
            )
        );
    }
    
    $config['cargo_pricing_plans']['air'] = array(
        '500' => array(
            'z1' => '26.00',
            'z2' => '31.00',
            'z3' => '31.00',
            'z4' => '46.00',
            'z5' => '64.00',
            'z6' => '54.00',       
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '500' => array(
                    'z1_addwgt' => '26.00',
                    'z2_addwgt' => '31.00',
                    'z3_addwgt' => '31.00',
                    'z4_addwgt' => '46.00',
                    'z5_addwgt' => '64.00',
                    'z6_addwgt' => '54.00'      
                )
            )
        ),
        '750' => array(
            'z1' => '30.00',
            'z2' => '35.00',
            'z3' => '35.00',
            'z4' => '55.00',
            'z5' => '77.00',
            'z6' => '67.00',       
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '750' => array(
                    'z1_addwgt' => '30.00',
                    'z2_addwgt' => '35.00',
                    'z3_addwgt' => '35.00',
                    'z4_addwgt' => '55.00',
                    'z5_addwgt' => '77.00',
                    'z6_addwgt' => '67.00'      
                )
            )
        ),
        '1000' => array(
            'z1' => '34.00',
            'z2' => '42.00',
            'z3' => '42.00',
            'z4' => '78.00',
            'z5' => '105.00',
            'z6' => '88.00',       
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '1000' => array(
                    'z1_addwgt' => '34.00',
                    'z2_addwgt' => '42.00',
                    'z3_addwgt' => '42.00',
                    'z4_addwgt' => '78.00',
                    'z5_addwgt' => '105.00',
                    'z6_addwgt' => '88.00'      
                )
            )
        ),
        '1500' => array(
            'z1' => '42.00',
            'z2' => '53.00',
            'z3' => '53.00',
            'z4' => '110.00',
            'z5' => '146.00',
            'z6' => '122.00',       
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '1500' => array(
                    'z1_addwgt' => '42.00',
                    'z2_addwgt' => '53.00',
                    'z3_addwgt' => '53.00',
                    'z4_addwgt' => '110.00',
                    'z5_addwgt' => '146.00',
                    'z6_addwgt' => '122.00'      
                )
            )
        ),
        '2000' => array(
            'z1' => '50.00',
            'z2' => '64.00',
            'z3' => '64.00',
            'z4' => '142.00',
            'z5' => '187.00',
            'z6' => '156.00',       
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '2000' => array(
                    'z1_addwgt' => '50.00',
                    'z2_addwgt' => '64.00',
                    'z3_addwgt' => '64.00',
                    'z4_addwgt' => '142.00',
                    'z5_addwgt' => '187.00',
                    'z6_addwgt' => '156.00'      
                )
            )
        ),
        '2500' => array(
            'z1' => '58.00',
            'z2' => '75.00',
            'z3' => '75.00',
            'z4' => '174.00',
            'z5' => '228.00',
            'z6' => '190.00',       
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '2500' => array(
                    'z1_addwgt' => '58.00',
                    'z2_addwgt' => '75.00',
                    'z3_addwgt' => '75.00',
                    'z4_addwgt' => '174.00',
                    'z5_addwgt' => '228.00',
                    'z6_addwgt' => '190.00'      
                )
            )
        ),
        '3000' => array(
            'z1' => '66.00',
            'z2' => '86.00',
            'z3' => '86.00',
            'z4' => '206.00',
            'z5' => '269.00',
            'z6' => '224.00',       
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '3000' => array(
                    'z1_addwgt' => '66.00',
                    'z2_addwgt' => '86.00',
                    'z3_addwgt' => '86.00',
                    'z4_addwgt' => '206.00',
                    'z5_addwgt' => '269.00',
                    'z6_addwgt' => '224.00'      
                )
            )
        ),
        '3500' => array(
            'z1' => '74.00',
            'z2' => '97.00',
            'z3' => '97.00',
            'z4' => '238.00',
            'z5' => '310.00',
            'z6' => '258.00',       
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '3500' => array(
                    'z1_addwgt' => '74.00',
                    'z2_addwgt' => '97.00',
                    'z3_addwgt' => '97.00',
                    'z4_addwgt' => '238.00',
                    'z5_addwgt' => '310.00',
                    'z6_addwgt' => '258.00'      
                )
            )
        ),
        '4000' => array(
            'z1' => '82.00',
            'z2' => '108.00',
            'z3' => '108.00',
            'z4' => '270.00',
            'z5' => '351.00',
            'z6' => '292.00',       
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '4000' => array(
                    'z1_addwgt' => '82.00',
                    'z2_addwgt' => '108.00',
                    'z3_addwgt' => '108.00',
                    'z4_addwgt' => '270.00',
                    'z5_addwgt' => '351.00',
                    'z6_addwgt' => '292.00'      
                )
            )
        ),
        '4500' => array(
            'z1' => '90.00',
            'z2' => '119.00',
            'z3' => '119.00',
            'z4' => '302.00',
            'z5' => '392.00',
            'z6' => '326.00',       
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '4500' => array(
                    'z1_addwgt' => '90.00',
                    'z2_addwgt' => '119.00',
                    'z3_addwgt' => '119.00',
                    'z4_addwgt' => '302.00',
                    'z5_addwgt' => '392.00',
                    'z6_addwgt' => '326.00'      
                )
            )
        ),
        '5000' => array(
            'z1' => '98.00',
            'z2' => '130.00',
            'z3' => '130.00',
            'z4' => '334.00',
            'z5' => '433.00',
            'z6' => '360.00',       
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '5000' => array(
                    'z1_addwgt' => '98.00',
                    'z2_addwgt' => '130.00',
                    'z3_addwgt' => '130.00',
                    'z4_addwgt' => '334.00',
                    'z5_addwgt' => '433.00',
                    'z6_addwgt' => '360.00'      
                )
            )
        ),
    );
    
    for ($i=6; $i<=20; $i++) {
        $config['cargo_pricing_plans']['air'][$i*1000] = array(
            'z1' => number_format('98' + ($i - '5') * '12.00', 2),
            'z2' => number_format('130' + ($i - '5') * '18.00', 2),
            'z3' => number_format('130' + ($i - '5') * '18.00', 2),
            'z4' => number_format('334' + ($i - '5') * '59.00', 2),
            'z5' => number_format('433' + ($i - '5') * '76.00', 2),
            'z6' => number_format('360' + ($i - '5') * '68.00', 2),
            'min_cod' => '25.00', //min cod charges
            'cod_charges' => '1.3', //cod percentage charges
            'addwgt' => array(
                '1000' => array(
                    'z1_addwgt' => '34.00',
                    'z2_addwgt' => '42.00',
                    'z3_addwgt' => '42.00',
                    'z4_addwgt' => '78.00',
                    'z5_addwgt' => '105.00',
                    'z6_addwgt' => '88.00'              
                )
            )
        );
    }
    

// }else{

    // $config['cargo_pricing_plans'] = array(
    //     'surface' => array(
    //         '500' => array(
    //             'z1' => '25.00',
    //             'z2' => '28.00',
    //             'z3' => '32.00',
    //             'z4' => '42.00',
    //             'z5' => '65.00',
    //             'z6' => '43.00',
    //             'min_cod' => '25.00', //min cod charges
    //             'cod_charges' => '1.3', //cod percentage charges
    //             'addwgt' => array(
    //                 '500' => array(
    //                     'z1_addwgt' => '8.00',
    //                     'z2_addwgt' => '11.00',
    //                     'z3_addwgt' => '15.00',
    //                     'z4_addwgt' => '23.00',
    //                     'z5_addwgt' => '40.00',
    //                     'z6_addwgt' => '23.00'
    //                 )
    //             )
    //         ),
    //         '1000' => array(
    //             'z1' => '40.00',
    //             'z2' => '48.00',
    //             'z3' => '55.00',
    //             'z4' => '62.00',
    //             'z5' => '100.00',
    //             'z6' => '64.00',
    //             'min_cod' => '25.00', //min cod charges
    //             'cod_charges' => '1.3', //cod percentage charges
    //             'addwgt' => array(
    //                 '1000' => array(
    //                     'z1_addwgt' => '40.00',
    //                     'z2_addwgt' => '48.00',
    //                     'z3_addwgt' => '55.00',
    //                     'z4_addwgt' => '62.00',
    //                     'z5_addwgt' => '100.00',
    //                     'z6_addwgt' => '64.00'
                        
    //                 )
    //             )
    //         ),
    //         '2000' => array(
    //             'z1' => '55.00',
    //             'z2' => '72.00',
    //             'z3' => '88.00',
    //             'z4' => '108.00',
    //             'z5' => '160.00',
    //             'z6' => '108.00',
    //             'min_cod' => '25.00', //min cod charges
    //             'cod_charges' => '1.3', //cod percentage charges
    //             'addwgt' => array(
    //                 '1000' => array(
    //                     'z1_addwgt' => '27.50',
    //                     'z2_addwgt' => '36.00',
    //                     'z3_addwgt' => '44.00',
    //                     'z4_addwgt' => '54.00',
    //                     'z5_addwgt' => '80.00',
    //                     'z6_addwgt' => '54.00'
    //                 )
    //             )
    //         ),
    //     ),
    // );
    
    // for ($i=3; $i<=6; $i++) {
    //     $config['cargo_pricing_plans']['surface'][$i*1000] = array(
    //         'z1' => number_format($i * '26.00', 2),
    //         'z2' => number_format($i * '30.00', 2),
    //         'z3' => number_format($i * '36.00', 2),
    //         'z4' => number_format($i * '42.00', 2),
    //         'z5' => number_format($i * '58.00', 2),
    //         'z6' => number_format($i * '47.00', 2),
    //         'min_cod' => '25.00', //min cod charges
    //         'cod_charges' => '1.3', //cod percentage charges
    //         'addwgt' => array(
    //             '1000' => array(
    //                 'z1_addwgt' => '26.00',
    //                 'z2_addwgt' => '30.00',
    //                 'z3_addwgt' => '36.00',
    //                 'z4_addwgt' => '42.00',
    //                 'z5_addwgt' => '58.00',
    //                 'z6_addwgt' => '47.00'
                    
    //             )
    //         )
    //     );
    // }
    
    // for ($i=7; $i<=20; $i++) {
    //     $config['cargo_pricing_plans']['surface'][$i*1000] = array(
    //         'z1' => number_format($i * '18.00', 2),
    //         'z2' => number_format($i * '22.00', 2),
    //         'z3' => number_format($i * '32.00', 2),
    //         'z4' => number_format($i * '37.00', 2),
    //         'z5' => number_format($i * '60.00', 2),
    //         'z6' => number_format($i * '39.00', 2),
    //         'min_cod' => '25.00', //min cod charges
    //         'cod_charges' => '1.3', //cod percentage charges
    //         'addwgt' => array(
    //             '1000' => array(
    //                 'z1_addwgt' => '18.00',
    //                 'z2_addwgt' => '22.00',
    //                 'z3_addwgt' => '32.00',
    //                 'z4_addwgt' => '37.00', 
    //                 'z5_addwgt' => '60.00',
    //                 'z6_addwgt' => '39.00'
    //             )
    //         )
    //     );
    // }
    
    // $config['cargo_pricing_plans']['air'] = array(
    //     '1000' => array(
    //         'z1' => '00.00',
    //         'z2' => '00.00',
    //         'z3' => '92.00',
    //         'z4' => '112.00',
    //         'z5' => '150.00',
    //         'z6' => '128.00',       
    //         'min_cod' => '25.00', //min cod charges
    //         'cod_charges' => '1.3', //cod percentage charges
    //         'addwgt' => array(
    //             '1000' => array(
    //                 'z1_addwgt' => '00.00',
    //                 'z2_addwgt' => '00.00',
    //                 'z3_addwgt' => '92.00',
    //                 'z4_addwgt' => '112.00',
    //                 'z5_addwgt' => '150.00',
    //                 'z6_addwgt' => '128.00'      
    //             )
    //         )
    //     ),
    //     '2000' => array(
    //         'z1' => '00.00',
    //         'z2' => '00.00',
    //         'z3' => '180.00',
    //         'z4' => '220.00',
    //         'z5' => '280.00',
    //         'z6' => '246.00',      
    //         'min_cod' => '25.00', //min cod charges
    //         'cod_charges' => '1.3', //cod percentage charges
    //         'addwgt' => array(
    //             '1000' => array(
    //                 'z1_addwgt' => '00.00',
    //                 'z2_addwgt' => '00.00',
    //                 'z3_addwgt' => '90.00',
    //                 'z4_addwgt' => '110.00',
    //                 'z5_addwgt' => '140.00',
    //                 'z6_addwgt' => '123.00'          
    //             )
    //         )
    //     ),
    // );
    
    // for ($i=3; $i<=6; $i++) {
    //     $config['cargo_pricing_plans']['air'][$i*1000] = array(
    //         'z1' => '00.00',
    //         'z2' => '00.00',
    //         'z3' => number_format($i * '78.00', 2),
    //         'z4' => number_format($i * '90.00', 2),
    //         'z5' => number_format($i * '115.00', 2),
    //         'z6' => number_format($i * '100.00', 2),
    //         'min_cod' => '25.00', //min cod charges
    //         'cod_charges' => '1.3', //cod percentage charges
    //         'addwgt' => array(
    //             '1000' => array(
    //                 'z1_addwgt' => '00.00',
    //                 'z2_addwgt' => '00.00',
    //                 'z3_addwgt' => '78.00',
    //                 'z4_addwgt' => '90.00',
    //                 'z5_addwgt' => '115.00',
    //                 'z6_addwgt' => '100.00'
    //             )
    //         )
    //     );
    // }
    
    // for ($i=7; $i<=20; $i++) {
    //     $config['cargo_pricing_plans']['air'][$i*1000] = array(
    //         'z1' => '00.00',
    //         'z2' => '00.00',
    //         'z3' => number_format($i * '74.00', 2),
    //         'z4' => number_format($i * '88.00', 2),
    //         'z5' => number_format($i * '110.00', 2),
    //         'z6' => number_format($i * '96.00', 2),
    //         'min_cod' => '25.00', //min cod charges
    //         'cod_charges' => '1.3', //cod percentage charges
    //         'addwgt' => array(
    //             '1000' => array(
    //                 'z1_addwgt' => '00.00',
    //                 'z2_addwgt' => '00.00',
    //                 'z3_addwgt' => '74.00',
    //                 'z4_addwgt' => '88.00',
    //                 'z5_addwgt' => '110.00',
    //                 'z6_addwgt' => '96.00'              
    //             )
    //         )
    //     );
    // }

// }

$config['mrp_markup'] = array(
    'surface' => array(
        'percentage' => array(
            '500' => '200',
            'other' => '200'
        )
    ),
    'air' => array(
        'percentage' => array(
            '500' => '200',
            'other' => '200'
        )
    )
);

$config['cargo_gst_percentage'] = 18;