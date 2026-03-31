<?php

defined('BASEPATH') or exit('No direct script access allowed');

$this->CI =& get_instance();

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
// if(!empty($this->CI->session->userdata('user_info')->user_id)  && $this->CI->session->userdata('user_info')->user_id == '61796'){

//     $config['cargo_pricing_plans'] = array(
//         'surface' => array(
//             '500' => array(
//                 'z1' => '19.50',
//                 'z2' => '23.25',
//                 'z3' => '23.25',
//                 'z4' => '25.50',
//                 'z5' => '35.25',
//                 'z6' => '28.50',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '500' => array(
//                         'z1_addwgt' => '19.50',
//                         'z2_addwgt' => '23.25',
//                         'z3_addwgt' => '23.25',
//                         'z4_addwgt' => '25.50',
//                         'z5_addwgt' => '35.25',
//                         'z6_addwgt' => '28.50'
//                     )
//                 )
//             ),
//             '750' => array(
//                 'z1' => '22.50',
//                 'z2' => '26.25',
//                 'z3' => '26.25',
//                 'z4' => '30.75',
//                 'z5' => '41.25',
//                 'z6' => '33.75',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '750' => array(
//                         'z1_addwgt' => '22.50',
//                         'z2_addwgt' => '26.25',
//                         'z3_addwgt' => '26.25',
//                         'z4_addwgt' => '30.75',
//                         'z5_addwgt' => '41.25',
//                         'z6_addwgt' => '33.75'
//                     )
//                 )
//             ),
//             '1000' => array(
//                 'z1' => '25.50',
//                 'z2' => '31.50',
//                 'z3' => '31.50',
//                 'z4' => '36.75',
//                 'z5' => '56.25',
//                 'z6' => '43.50',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1000' => array(
//                         'z1_addwgt' => '25.50',
//                         'z2_addwgt' => '31.50',
//                         'z3_addwgt' => '31.50',
//                         'z4_addwgt' => '36.75',
//                         'z5_addwgt' => '56.25',
//                         'z6_addwgt' => '43.50'
                        
//                     )
//                 )
//             ),
//             '1500' => array(
//                 'z1' => '31.50',
//                 'z2' => '39.75',
//                 'z3' => '39.75',
//                 'z4' => '48.00',
//                 'z5' => '77.25',
//                 'z6' => '58.50',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1500' => array(
//                         'z1_addwgt' => '31.50',
//                         'z2_addwgt' => '39.75',
//                         'z3_addwgt' => '39.75',
//                         'z4_addwgt' => '48.00',
//                         'z5_addwgt' => '77.25',
//                         'z6_addwgt' => '58.50'
                        
//                     )
//                 )
//             ),
//             '2000' => array(
//                 'z1' => '37.50',
//                 'z2' => '48.00',
//                 'z3' => '48.00',
//                 'z4' => '59.25',
//                 'z5' => '98.25',
//                 'z6' => '73.50',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2000' => array(
//                         'z1_addwgt' => '37.50',
//                         'z2_addwgt' => '48.00',
//                         'z3_addwgt' => '48.00',
//                         'z4_addwgt' => '59.25',
//                         'z5_addwgt' => '98.25',
//                         'z6_addwgt' => '73.50'
//                     )
//                 )
//             ),
//             '2500' => array(
//                 'z1' => '43.50',
//                 'z2' => '56.25',
//                 'z3' => '56.25',
//                 'z4' => '70.50',
//                 'z5' => '119.25',
//                 'z6' => '88.50',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2500' => array(
//                         'z1_addwgt' => '43.50',
//                         'z2_addwgt' => '56.25',
//                         'z3_addwgt' => '56.25',
//                         'z4_addwgt' => '70.50',
//                         'z5_addwgt' => '119.25',
//                         'z6_addwgt' => '88.50'
                        
//                     )
//                 )
//             ),
//             '3000' => array(
//                 'z1' => '49.50',
//                 'z2' => '64.50',
//                 'z3' => '64.50',
//                 'z4' => '81.75',
//                 'z5' => '140.25',
//                 'z6' => '103.50',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3000' => array(
//                         'z1_addwgt' => '49.50',
//                         'z2_addwgt' => '64.50',
//                         'z3_addwgt' => '64.50',
//                         'z4_addwgt' => '81.75',
//                         'z5_addwgt' => '140.25',
//                         'z6_addwgt' => '103.50'
                        
//                     )
//                 )
//             ),
//             '3500' => array(
//                 'z1' => '55.50',
//                 'z2' => '72.75',
//                 'z3' => '72.75',
//                 'z4' => '93.00',
//                 'z5' => '161.25',
//                 'z6' => '118.50',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3500' => array(
//                         'z1_addwgt' => '55.50',
//                         'z2_addwgt' => '72.75',
//                         'z3_addwgt' => '72.75',
//                         'z4_addwgt' => '93.00',
//                         'z5_addwgt' => '161.25',
//                         'z6_addwgt' => '118.50'
                        
//                     )
//                 )
//             ),
//             '4000' => array(
//                 'z1' => '61.50',
//                 'z2' => '81.00',
//                 'z3' => '81.00',
//                 'z4' => '104.25',
//                 'z5' => '182.25',
//                 'z6' => '133.50',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4000' => array(
//                         'z1_addwgt' => '61.50',
//                         'z2_addwgt' => '81.00',
//                         'z3_addwgt' => '81.00',
//                         'z4_addwgt' => '104.25',
//                         'z5_addwgt' => '182.25',
//                         'z6_addwgt' => '133.50'
                        
//                     )
//                 )
//             ),
//             '4500' => array(
//                 'z1' => '67.50',
//                 'z2' => '89.25',
//                 'z3' => '89.25',
//                 'z4' => '115.50',
//                 'z5' => '203.25',
//                 'z6' => '148.50',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4500' => array(
//                         'z1_addwgt' => '67.50',
//                         'z2_addwgt' => '89.25',
//                         'z3_addwgt' => '89.25',
//                         'z4_addwgt' => '115.50',
//                         'z5_addwgt' => '203.25',
//                         'z6_addwgt' => '148.50'
                        
//                     )
//                 )
//             ),
//             '5000' => array(
//                 'z1' => '73.50',
//                 'z2' => '97.50',
//                 'z3' => '97.50',
//                 'z4' => '126.75',
//                 'z5' => '224.25',
//                 'z6' => '163.50',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '5000' => array(
//                         'z1_addwgt' => '73.50',
//                         'z2_addwgt' => '97.50',
//                         'z3_addwgt' => '97.50',
//                         'z4_addwgt' => '126.75',
//                         'z5_addwgt' => '224.25',
//                         'z6_addwgt' => '163.50'
                        
//                     )
//                 )
//             ),
//         ),
//     );
    
//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['surface'][$i*1000] = array(
//             'z1' => number_format('73.50' + ($i - '5') * '9.00', 2),
//             'z2' => number_format('97.50' + ($i - '5') * '13.50', 2),
//             'z3' => number_format('97.50' + ($i - '5') * '13.50', 2),
//             'z4' => number_format('126.75' + ($i - '5') * '19.50', 2),
//             'z5' => number_format('224.25' + ($i - '5') * '33.00', 2),
//             'z6' => number_format('163.50' + ($i - '5') * '28.50', 2),
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '25.50',
//                     'z2_addwgt' => '31.50',
//                     'z3_addwgt' => '31.50',
//                     'z4_addwgt' => '36.75', 
//                     'z5_addwgt' => '56.25',
//                     'z6_addwgt' => '43.50'
//                 )
//             )
//         );
//     }
    
//     $config['cargo_pricing_plans']['air'] = array(
//         '500' => array(
//             'z1' => '26.00',
//             'z2' => '31.00',
//             'z3' => '31.00',
//             'z4' => '46.00',
//             'z5' => '64.00',
//             'z6' => '54.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '500' => array(
//                     'z1_addwgt' => '26.00',
//                     'z2_addwgt' => '31.00',
//                     'z3_addwgt' => '31.00',
//                     'z4_addwgt' => '46.00',
//                     'z5_addwgt' => '64.00',
//                     'z6_addwgt' => '54.00'      
//                 )
//             )
//         ),
//         '750' => array(
//             'z1' => '30.00',
//             'z2' => '35.00',
//             'z3' => '35.00',
//             'z4' => '55.00',
//             'z5' => '77.00',
//             'z6' => '67.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '750' => array(
//                     'z1_addwgt' => '30.00',
//                     'z2_addwgt' => '35.00',
//                     'z3_addwgt' => '35.00',
//                     'z4_addwgt' => '55.00',
//                     'z5_addwgt' => '77.00',
//                     'z6_addwgt' => '67.00'      
//                 )
//             )
//         ),
//         '1000' => array(
//             'z1' => '34.00',
//             'z2' => '42.00',
//             'z3' => '42.00',
//             'z4' => '78.00',
//             'z5' => '105.00',
//             'z6' => '88.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'      
//                 )
//             )
//         ),
//         '1500' => array(
//             'z1' => '42.00',
//             'z2' => '53.00',
//             'z3' => '53.00',
//             'z4' => '110.00',
//             'z5' => '146.00',
//             'z6' => '122.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1500' => array(
//                     'z1_addwgt' => '42.00',
//                     'z2_addwgt' => '53.00',
//                     'z3_addwgt' => '53.00',
//                     'z4_addwgt' => '110.00',
//                     'z5_addwgt' => '146.00',
//                     'z6_addwgt' => '122.00'      
//                 )
//             )
//         ),
//         '2000' => array(
//             'z1' => '50.00',
//             'z2' => '64.00',
//             'z3' => '64.00',
//             'z4' => '142.00',
//             'z5' => '187.00',
//             'z6' => '156.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2000' => array(
//                     'z1_addwgt' => '50.00',
//                     'z2_addwgt' => '64.00',
//                     'z3_addwgt' => '64.00',
//                     'z4_addwgt' => '142.00',
//                     'z5_addwgt' => '187.00',
//                     'z6_addwgt' => '156.00'      
//                 )
//             )
//         ),
//         '2500' => array(
//             'z1' => '58.00',
//             'z2' => '75.00',
//             'z3' => '75.00',
//             'z4' => '174.00',
//             'z5' => '228.00',
//             'z6' => '190.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2500' => array(
//                     'z1_addwgt' => '58.00',
//                     'z2_addwgt' => '75.00',
//                     'z3_addwgt' => '75.00',
//                     'z4_addwgt' => '174.00',
//                     'z5_addwgt' => '228.00',
//                     'z6_addwgt' => '190.00'      
//                 )
//             )
//         ),
//         '3000' => array(
//             'z1' => '66.00',
//             'z2' => '86.00',
//             'z3' => '86.00',
//             'z4' => '206.00',
//             'z5' => '269.00',
//             'z6' => '224.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3000' => array(
//                     'z1_addwgt' => '66.00',
//                     'z2_addwgt' => '86.00',
//                     'z3_addwgt' => '86.00',
//                     'z4_addwgt' => '206.00',
//                     'z5_addwgt' => '269.00',
//                     'z6_addwgt' => '224.00'      
//                 )
//             )
//         ),
//         '3500' => array(
//             'z1' => '74.00',
//             'z2' => '97.00',
//             'z3' => '97.00',
//             'z4' => '238.00',
//             'z5' => '310.00',
//             'z6' => '258.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3500' => array(
//                     'z1_addwgt' => '74.00',
//                     'z2_addwgt' => '97.00',
//                     'z3_addwgt' => '97.00',
//                     'z4_addwgt' => '238.00',
//                     'z5_addwgt' => '310.00',
//                     'z6_addwgt' => '258.00'      
//                 )
//             )
//         ),
//         '4000' => array(
//             'z1' => '82.00',
//             'z2' => '108.00',
//             'z3' => '108.00',
//             'z4' => '270.00',
//             'z5' => '351.00',
//             'z6' => '292.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4000' => array(
//                     'z1_addwgt' => '82.00',
//                     'z2_addwgt' => '108.00',
//                     'z3_addwgt' => '108.00',
//                     'z4_addwgt' => '270.00',
//                     'z5_addwgt' => '351.00',
//                     'z6_addwgt' => '292.00'      
//                 )
//             )
//         ),
//         '4500' => array(
//             'z1' => '90.00',
//             'z2' => '119.00',
//             'z3' => '119.00',
//             'z4' => '302.00',
//             'z5' => '392.00',
//             'z6' => '326.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4500' => array(
//                     'z1_addwgt' => '90.00',
//                     'z2_addwgt' => '119.00',
//                     'z3_addwgt' => '119.00',
//                     'z4_addwgt' => '302.00',
//                     'z5_addwgt' => '392.00',
//                     'z6_addwgt' => '326.00'      
//                 )
//             )
//         ),
//         '5000' => array(
//             'z1' => '98.00',
//             'z2' => '130.00',
//             'z3' => '130.00',
//             'z4' => '334.00',
//             'z5' => '433.00',
//             'z6' => '360.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '5000' => array(
//                     'z1_addwgt' => '98.00',
//                     'z2_addwgt' => '130.00',
//                     'z3_addwgt' => '130.00',
//                     'z4_addwgt' => '334.00',
//                     'z5_addwgt' => '433.00',
//                     'z6_addwgt' => '360.00'      
//                 )
//             )
//         ),
//     );
    
//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['air'][$i*1000] = array(
//             'z1' => '98' + ($i - '5') * '12.00', 2,
//             'z2' => '130' + ($i - '5') * '18.00', 2,
//             'z3' => '130' + ($i - '5') * '18.00', 2,
//             'z4' => '334' + ($i - '5') * '59.00', 2,
//             'z5' => '433' + ($i - '5') * '76.00', 2,
//             'z6' => '360' + ($i - '5') * '68.00', 2,
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'              
//                 )
//             )
//         );
//     }
    
    
//     // Added pricing for Vedantu student kit distribution project on 24/04/2022
// }else if(!empty($this->CI->session->userdata('user_info')->user_id)  && $this->CI->session->userdata('user_info')->user_id == '46922'){

//     $config['cargo_pricing_plans'] = array(
//         'surface' => array(
//             '500' => array(
//                 'z1' => '103.00',
//                 'z2' => '103.00',
//                 'z3' => '103.00',
//                 'z4' => '103.00',
//                 'z5' => '103.00',
//                 'z6' => '103.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '500' => array(
//                         'z1_addwgt' => '103.00',
//                         'z2_addwgt' => '103.00',
//                         'z3_addwgt' => '103.00',
//                         'z4_addwgt' => '103.00',
//                         'z5_addwgt' => '103.00',
//                         'z6_addwgt' => '103.00'
//                     )
//                 )
//             ),
//             '750' => array(
//                 'z1' => '103.00',
//                 'z2' => '103.00',
//                 'z3' => '103.00',
//                 'z4' => '103.00',
//                 'z5' => '103.00',
//                 'z6' => '103.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '750' => array(
//                         'z1_addwgt' => '103.00',
//                         'z2_addwgt' => '103.00',
//                         'z3_addwgt' => '103.00',
//                         'z4_addwgt' => '103.00',
//                         'z5_addwgt' => '103.00',
//                         'z6_addwgt' => '103.00'
//                     )
//                 )
//             ),
//             '1000' => array(
//                 'z1' => '103.00',
//                 'z2' => '103.00',
//                 'z3' => '103.00',
//                 'z4' => '103.00',
//                 'z5' => '103.00',
//                 'z6' => '103.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1000' => array(
//                         'z1_addwgt' => '103.00',
//                         'z2_addwgt' => '103.00',
//                         'z3_addwgt' => '103.00',
//                         'z4_addwgt' => '103.00',
//                         'z5_addwgt' => '103.00',
//                         'z6_addwgt' => '103.00'
                        
//                     )
//                 )
//             ),
//             '1500' => array(
//                 'z1' => '103.00',
//                 'z2' => '103.00',
//                 'z3' => '103.00',
//                 'z4' => '103.00',
//                 'z5' => '103.00',
//                 'z6' => '103.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1500' => array(
//                         'z1_addwgt' => '103.00',
//                         'z2_addwgt' => '103.00',
//                         'z3_addwgt' => '103.00',
//                         'z4_addwgt' => '103.00',
//                         'z5_addwgt' => '103.00',
//                         'z6_addwgt' => '103.00'
                        
//                     )
//                 )
//             ),
//             '2000' => array(
//                 'z1' => '103.00',
//                 'z2' => '103.00',
//                 'z3' => '103.00',
//                 'z4' => '103.00',
//                 'z5' => '103.00',
//                 'z6' => '103.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2000' => array(
//                         'z1_addwgt' => '103.00',
//                         'z2_addwgt' => '103.00',
//                         'z3_addwgt' => '103.00',
//                         'z4_addwgt' => '103.00',
//                         'z5_addwgt' => '103.00',
//                         'z6_addwgt' => '103.00'
//                     )
//                 )
//             ),
//             '2500' => array(
//                 'z1' => '103.00',
//                 'z2' => '103.00',
//                 'z3' => '103.00',
//                 'z4' => '103.00',
//                 'z5' => '103.00',
//                 'z6' => '103.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2500' => array(
//                         'z1_addwgt' => '103.00',
//                         'z2_addwgt' => '103.00',
//                         'z3_addwgt' => '103.00',
//                         'z4_addwgt' => '103.00',
//                         'z5_addwgt' => '103.00',
//                         'z6_addwgt' => '103.00'
                        
//                     )
//                 )
//             ),
//             '3000' => array(
//                 'z1' => '103.00',
//                 'z2' => '103.00',
//                 'z3' => '103.00',
//                 'z4' => '103.00',
//                 'z5' => '103.00',
//                 'z6' => '103.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3000' => array(
//                         'z1_addwgt' => '103.00',
//                         'z2_addwgt' => '103.00',
//                         'z3_addwgt' => '103.00',
//                         'z4_addwgt' => '103.00',
//                         'z5_addwgt' => '103.00',
//                         'z6_addwgt' => '103.00'
                        
//                     )
//                 )
//             ),
//             '3500' => array(
//                 'z1' => '137.00',
//                 'z2' => '137.00',
//                 'z3' => '137.00',
//                 'z4' => '137.00',
//                 'z5' => '137.00',
//                 'z6' => '137.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3500' => array(
//                         'z1_addwgt' => '137.00',
//                         'z2_addwgt' => '137.00',
//                         'z3_addwgt' => '137.00',
//                         'z4_addwgt' => '137.00',
//                         'z5_addwgt' => '137.00',
//                         'z6_addwgt' => '137.00'
                        
//                     )
//                 )
//             ),
//             '4000' => array(
//                 'z1' => '137.00',
//                 'z2' => '137.00',
//                 'z3' => '137.00',
//                 'z4' => '137.00',
//                 'z5' => '137.00',
//                 'z6' => '137.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4000' => array(
//                         'z1_addwgt' => '137.00',
//                         'z2_addwgt' => '137.00',
//                         'z3_addwgt' => '137.00',
//                         'z4_addwgt' => '137.00',
//                         'z5_addwgt' => '137.00',
//                         'z6_addwgt' => '137.00'
                        
//                     )
//                 )
//             ),
//             '4500' => array(
//                 'z1' => '171.00',
//                 'z2' => '171.00',
//                 'z3' => '171.00',
//                 'z4' => '171.00',
//                 'z5' => '171.00',
//                 'z6' => '171.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4500' => array(
//                         'z1_addwgt' => '171.00',
//                         'z2_addwgt' => '171.00',
//                         'z3_addwgt' => '171.00',
//                         'z4_addwgt' => '171.00',
//                         'z5_addwgt' => '171.00',
//                         'z6_addwgt' => '171.00'
                        
//                     )
//                 )
//             ),
//             '5000' => array(
//                 'z1' => '150.00',
//                 'z2' => '150.00',
//                 'z3' => '150.00',
//                 'z4' => '150.00',
//                 'z5' => '150.00',
//                 'z6' => '150.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '5000' => array(
//                         'z1_addwgt' => '150.00',
//                         'z2_addwgt' => '150.00',
//                         'z3_addwgt' => '150.00',
//                         'z4_addwgt' => '150.00',
//                         'z5_addwgt' => '150.00',
//                         'z6_addwgt' => '150.00'
                        
//                     )
//                 )
//             ),
//         ),
//     );
    
//     for ($i=6; $i<=9; $i++) {
//         $config['cargo_pricing_plans']['surface'][$i*1000] = array(
//             'z1' => number_format('163.00' + ($i - '5') * '33.00', 2),
//             'z2' => number_format('163.00' + ($i - '5') * '33.00', 2),
//             'z3' => number_format('163.00' + ($i - '5') * '33.00', 2),
//             'z4' => number_format('163.00' + ($i - '5') * '33.00', 2),
//             'z5' => number_format('163.00' + ($i - '5') * '33.00', 2),
//             'z6' => number_format('163.00' + ($i - '5') * '33.00', 2),
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '33.00',
//                     'z2_addwgt' => '33.00',
//                     'z3_addwgt' => '33.00',
//                     'z4_addwgt' => '33.00', 
//                     'z5_addwgt' => '33.00',
//                     'z6_addwgt' => '33.00'
//                 )
//             )
//         );
//     }

//     for ($i=10; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['surface'][$i*1000] = array(
//             'z1' => number_format('285.00' + ($i - '10') * '29.00', 2),
//             'z2' => number_format('285.00' + ($i - '10') * '29.00', 2),
//             'z3' => number_format('285.00' + ($i - '10') * '29.00', 2),
//             'z4' => number_format('285.00' + ($i - '10') * '29.00', 2),
//             'z5' => number_format('285.00' + ($i - '10') * '29.00', 2),
//             'z6' => number_format('285.00' + ($i - '10') * '29.00', 2),
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '29.00',
//                     'z2_addwgt' => '29.00',
//                     'z3_addwgt' => '29.00',
//                     'z4_addwgt' => '29.00', 
//                     'z5_addwgt' => '29.00',
//                     'z6_addwgt' => '29.00'
//                 )
//             )
//         );
//     }
    
//     $config['cargo_pricing_plans']['air'] = array(
//         '500' => array(
//             'z1' => '26.00',
//             'z2' => '31.00',
//             'z3' => '31.00',
//             'z4' => '46.00',
//             'z5' => '64.00',
//             'z6' => '54.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '500' => array(
//                     'z1_addwgt' => '26.00',
//                     'z2_addwgt' => '31.00',
//                     'z3_addwgt' => '31.00',
//                     'z4_addwgt' => '46.00',
//                     'z5_addwgt' => '64.00',
//                     'z6_addwgt' => '54.00'      
//                 )
//             )
//         ),
//         '750' => array(
//             'z1' => '30.00',
//             'z2' => '35.00',
//             'z3' => '35.00',
//             'z4' => '55.00',
//             'z5' => '77.00',
//             'z6' => '67.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '750' => array(
//                     'z1_addwgt' => '30.00',
//                     'z2_addwgt' => '35.00',
//                     'z3_addwgt' => '35.00',
//                     'z4_addwgt' => '55.00',
//                     'z5_addwgt' => '77.00',
//                     'z6_addwgt' => '67.00'      
//                 )
//             )
//         ),
//         '1000' => array(
//             'z1' => '34.00',
//             'z2' => '42.00',
//             'z3' => '42.00',
//             'z4' => '78.00',
//             'z5' => '105.00',
//             'z6' => '88.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'      
//                 )
//             )
//         ),
//         '1500' => array(
//             'z1' => '42.00',
//             'z2' => '53.00',
//             'z3' => '53.00',
//             'z4' => '110.00',
//             'z5' => '146.00',
//             'z6' => '122.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1500' => array(
//                     'z1_addwgt' => '42.00',
//                     'z2_addwgt' => '53.00',
//                     'z3_addwgt' => '53.00',
//                     'z4_addwgt' => '110.00',
//                     'z5_addwgt' => '146.00',
//                     'z6_addwgt' => '122.00'      
//                 )
//             )
//         ),
//         '2000' => array(
//             'z1' => '50.00',
//             'z2' => '64.00',
//             'z3' => '64.00',
//             'z4' => '142.00',
//             'z5' => '187.00',
//             'z6' => '156.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2000' => array(
//                     'z1_addwgt' => '50.00',
//                     'z2_addwgt' => '64.00',
//                     'z3_addwgt' => '64.00',
//                     'z4_addwgt' => '142.00',
//                     'z5_addwgt' => '187.00',
//                     'z6_addwgt' => '156.00'      
//                 )
//             )
//         ),
//         '2500' => array(
//             'z1' => '58.00',
//             'z2' => '75.00',
//             'z3' => '75.00',
//             'z4' => '174.00',
//             'z5' => '228.00',
//             'z6' => '190.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2500' => array(
//                     'z1_addwgt' => '58.00',
//                     'z2_addwgt' => '75.00',
//                     'z3_addwgt' => '75.00',
//                     'z4_addwgt' => '174.00',
//                     'z5_addwgt' => '228.00',
//                     'z6_addwgt' => '190.00'      
//                 )
//             )
//         ),
//         '3000' => array(
//             'z1' => '66.00',
//             'z2' => '86.00',
//             'z3' => '86.00',
//             'z4' => '206.00',
//             'z5' => '269.00',
//             'z6' => '224.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3000' => array(
//                     'z1_addwgt' => '66.00',
//                     'z2_addwgt' => '86.00',
//                     'z3_addwgt' => '86.00',
//                     'z4_addwgt' => '206.00',
//                     'z5_addwgt' => '269.00',
//                     'z6_addwgt' => '224.00'      
//                 )
//             )
//         ),
//         '3500' => array(
//             'z1' => '74.00',
//             'z2' => '97.00',
//             'z3' => '97.00',
//             'z4' => '238.00',
//             'z5' => '310.00',
//             'z6' => '258.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3500' => array(
//                     'z1_addwgt' => '74.00',
//                     'z2_addwgt' => '97.00',
//                     'z3_addwgt' => '97.00',
//                     'z4_addwgt' => '238.00',
//                     'z5_addwgt' => '310.00',
//                     'z6_addwgt' => '258.00'      
//                 )
//             )
//         ),
//         '4000' => array(
//             'z1' => '82.00',
//             'z2' => '108.00',
//             'z3' => '108.00',
//             'z4' => '270.00',
//             'z5' => '351.00',
//             'z6' => '292.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4000' => array(
//                     'z1_addwgt' => '82.00',
//                     'z2_addwgt' => '108.00',
//                     'z3_addwgt' => '108.00',
//                     'z4_addwgt' => '270.00',
//                     'z5_addwgt' => '351.00',
//                     'z6_addwgt' => '292.00'      
//                 )
//             )
//         ),
//         '4500' => array(
//             'z1' => '90.00',
//             'z2' => '119.00',
//             'z3' => '119.00',
//             'z4' => '302.00',
//             'z5' => '392.00',
//             'z6' => '326.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4500' => array(
//                     'z1_addwgt' => '90.00',
//                     'z2_addwgt' => '119.00',
//                     'z3_addwgt' => '119.00',
//                     'z4_addwgt' => '302.00',
//                     'z5_addwgt' => '392.00',
//                     'z6_addwgt' => '326.00'      
//                 )
//             )
//         ),
//         '5000' => array(
//             'z1' => '98.00',
//             'z2' => '130.00',
//             'z3' => '130.00',
//             'z4' => '334.00',
//             'z5' => '433.00',
//             'z6' => '360.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '5000' => array(
//                     'z1_addwgt' => '98.00',
//                     'z2_addwgt' => '130.00',
//                     'z3_addwgt' => '130.00',
//                     'z4_addwgt' => '334.00',
//                     'z5_addwgt' => '433.00',
//                     'z6_addwgt' => '360.00'      
//                 )
//             )
//         ),
//     );
    
//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['air'][$i*1000] = array(
//             'z1' => '98' + ($i - '5') * '12.00', 2,
//             'z2' => '130' + ($i - '5') * '18.00', 2,
//             'z3' => '130' + ($i - '5') * '18.00', 2,
//             'z4' => '334' + ($i - '5') * '59.00', 2,
//             'z5' => '433' + ($i - '5') * '76.00', 2,
//             'z6' => '360' + ($i - '5') * '68.00', 2,
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'              
//                 )
//             )
//         );
//     }
    
// }else if(!empty($this->CI->session->userdata('user_info')->user_id)  && ($this->CI->session->userdata('user_info')->user_id == '64126'
// || $this->CI->session->userdata('user_info')->user_id == '56112' || $this->CI->session->userdata('user_info')->user_id == '45636' 
// || $this->CI->session->userdata('user_info')->user_id == '44381' || $this->CI->session->userdata('user_info')->user_id == '41754' 
// || $this->CI->session->userdata('user_info')->user_id == '43516' || $this->CI->session->userdata('user_info')->user_id == '48843' 
// || $this->CI->session->userdata('user_info')->user_id == '49358' || $this->CI->session->userdata('user_info')->user_id == '52949')){

//     $config['cargo_pricing_plans'] = array(
//         'surface' => array(
//             '500' => array(
//                 'z1' => '20.80',
//                 'z2' => '24.80',
//                 'z3' => '24.80',
//                 'z4' => '27.20',
//                 'z5' => '37.60',
//                 'z6' => '30.40',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '500' => array(
//                         'z1_addwgt' => '20.80',
//                         'z2_addwgt' => '24.80',
//                         'z3_addwgt' => '24.80',
//                         'z4_addwgt' => '27.20',
//                         'z5_addwgt' => '37.60',
//                         'z6_addwgt' => '30.40'
//                     )
//                 )
//             ),
//             '750' => array(
//                 'z1' => '24.00',
//                 'z2' => '28.00',
//                 'z3' => '28.00',
//                 'z4' => '32.80',
//                 'z5' => '44.00',
//                 'z6' => '36.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '750' => array(
//                         'z1_addwgt' => '24.00',
//                         'z2_addwgt' => '28.00',
//                         'z3_addwgt' => '28.00',
//                         'z4_addwgt' => '32.80',
//                         'z5_addwgt' => '44.00',
//                         'z6_addwgt' => '36.00'
//                     )
//                 )
//             ),
//             '1000' => array(
//                 'z1' => '27.20',
//                 'z2' => '33.60',
//                 'z3' => '33.60',
//                 'z4' => '39.20',
//                 'z5' => '60.00',
//                 'z6' => '46.40',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1000' => array(
//                         'z1_addwgt' => '27.20',
//                         'z2_addwgt' => '33.60',
//                         'z3_addwgt' => '33.60',
//                         'z4_addwgt' => '39.20',
//                         'z5_addwgt' => '60.00',
//                         'z6_addwgt' => '46.40'
                        
//                     )
//                 )
//             ),
//             '1500' => array(
//                 'z1' => '33.60',
//                 'z2' => '42.40',
//                 'z3' => '42.40',
//                 'z4' => '51.20',
//                 'z5' => '82.40',
//                 'z6' => '62.40',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1500' => array(
//                         'z1_addwgt' => '33.60',
//                         'z2_addwgt' => '42.40',
//                         'z3_addwgt' => '42.40',
//                         'z4_addwgt' => '51.20',
//                         'z5_addwgt' => '82.40',
//                         'z6_addwgt' => '62.40'
                        
//                     )
//                 )
//             ),
//             '2000' => array(
//                 'z1' => '40.00',
//                 'z2' => '51.20',
//                 'z3' => '51.20',
//                 'z4' => '63.20',
//                 'z5' => '104.80',
//                 'z6' => '78.40',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2000' => array(
//                         'z1_addwgt' => '40.00',
//                         'z2_addwgt' => '51.20',
//                         'z3_addwgt' => '51.20',
//                         'z4_addwgt' => '63.20',
//                         'z5_addwgt' => '104.80',
//                         'z6_addwgt' => '78.40'
//                     )
//                 )
//             ),
//             '2500' => array(
//                 'z1' => '46.40',
//                 'z2' => '60.00',
//                 'z3' => '60.00',
//                 'z4' => '75.20',
//                 'z5' => '127.20',
//                 'z6' => '94.40',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2500' => array(
//                         'z1_addwgt' => '46.40',
//                         'z2_addwgt' => '60.00',
//                         'z3_addwgt' => '60.00',
//                         'z4_addwgt' => '75.20',
//                         'z5_addwgt' => '127.20',
//                         'z6_addwgt' => '94.40'
                        
//                     )
//                 )
//             ),
//             '3000' => array(
//                 'z1' => '52.80',
//                 'z2' => '68.80',
//                 'z3' => '68.80',
//                 'z4' => '87.20',
//                 'z5' => '149.60',
//                 'z6' => '111.40',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3000' => array(
//                         'z1_addwgt' => '52.80',
//                         'z2_addwgt' => '68.80',
//                         'z3_addwgt' => '68.80',
//                         'z4_addwgt' => '87.20',
//                         'z5_addwgt' => '149.60',
//                         'z6_addwgt' => '111.40'
                        
//                     )
//                 )
//             ),
//             '3500' => array(
//                 'z1' => '59.20',
//                 'z2' => '77.60',
//                 'z3' => '77.60',
//                 'z4' => '99.20',
//                 'z5' => '172.00',
//                 'z6' => '126.40',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3500' => array(
//                         'z1_addwgt' => '59.20',
//                         'z2_addwgt' => '77.60',
//                         'z3_addwgt' => '77.60',
//                         'z4_addwgt' => '99.20',
//                         'z5_addwgt' => '172.00',
//                         'z6_addwgt' => '126.40'
                        
//                     )
//                 )
//             ),
//             '4000' => array(
//                 'z1' => '65.60',
//                 'z2' => '86.40',
//                 'z3' => '86.40',
//                 'z4' => '111.20',
//                 'z5' => '194.40',
//                 'z6' => '142.40',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4000' => array(
//                         'z1_addwgt' => '65.60',
//                         'z2_addwgt' => '86.40',
//                         'z3_addwgt' => '86.40',
//                         'z4_addwgt' => '111.20',
//                         'z5_addwgt' => '194.40',
//                         'z6_addwgt' => '142.40'
                        
//                     )
//                 )
//             ),
//             '4500' => array(
//                 'z1' => '72.00',
//                 'z2' => '95.20',
//                 'z3' => '95.20',
//                 'z4' => '123.20',
//                 'z5' => '216.80',
//                 'z6' => '158.40',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4500' => array(
//                         'z1_addwgt' => '72.00',
//                         'z2_addwgt' => '95.20',
//                         'z3_addwgt' => '95.20',
//                         'z4_addwgt' => '123.20',
//                         'z5_addwgt' => '216.80',
//                         'z6_addwgt' => '158.40'
                        
//                     )
//                 )
//             ),
//             '5000' => array(
//                 'z1' => '78.40',
//                 'z2' => '104.00',
//                 'z3' => '104.00',
//                 'z4' => '135.20',
//                 'z5' => '239.20',
//                 'z6' => '174.40',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '5000' => array(
//                         'z1_addwgt' => '78.40',
//                         'z2_addwgt' => '104.00',
//                         'z3_addwgt' => '104.00',
//                         'z4_addwgt' => '135.20',
//                         'z5_addwgt' => '239.20',
//                         'z6_addwgt' => '174.40'
                        
//                     )
//                 )
//             ),
//         ),
//     );
    
//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['surface'][$i*1000] = array(
//             'z1' => number_format('78.40' + ($i - '5') * '9.60', 2),
//             'z2' => number_format('104.00' + ($i - '5') * '14.40', 2),
//             'z3' => number_format('104.00' + ($i - '5') * '14.40', 2),
//             'z4' => number_format('135.20' + ($i - '5') * '20.80', 2),
//             'z5' => number_format('239.20' + ($i - '5') * '35.20', 2),
//             'z6' => number_format('174.40' + ($i - '5') * '30.40', 2),
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '27.20',
//                     'z2_addwgt' => '33.60',
//                     'z3_addwgt' => '33.60',
//                     'z4_addwgt' => '39.20',
//                     'z5_addwgt' => '60.00',
//                     'z6_addwgt' => '46.40'
//                 )
//             )
//         );
//     }
    
//     $config['cargo_pricing_plans']['air'] = array(
//         '500' => array(
//             'z1' => '20.80',
//             'z2' => '24.80',
//             'z3' => '24.80',
//             'z4' => '36.80',
//             'z5' => '51.20',
//             'z6' => '43.20',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '500' => array(
//                     'z1_addwgt' => '20.80',
//                     'z2_addwgt' => '24.80',
//                     'z3_addwgt' => '24.80',
//                     'z4_addwgt' => '36.80',
//                     'z5_addwgt' => '51.20',
//                     'z6_addwgt' => '43.20'      
//                 )
//             )
//         ),
//         '750' => array(
//             'z1' => '24.00',
//             'z2' => '28.00',
//             'z3' => '28.00',
//             'z4' => '44.00',
//             'z5' => '61.60',
//             'z6' => '53.60',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '750' => array(
//                     'z1_addwgt' => '24.00',
//                     'z2_addwgt' => '28.00',
//                     'z3_addwgt' => '28.00',
//                     'z4_addwgt' => '44.00',
//                     'z5_addwgt' => '61.60',
//                     'z6_addwgt' => '53.60'      
//                 )
//             )
//         ),
//         '1000' => array(
//             'z1' => '27.20',
//             'z2' => '33.60',
//             'z3' => '33.60',
//             'z4' => '62.40',
//             'z5' => '84.00',
//             'z6' => '70.40',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '27.20',
//                     'z2_addwgt' => '33.60',
//                     'z3_addwgt' => '33.60',
//                     'z4_addwgt' => '62.40',
//                     'z5_addwgt' => '84.00',
//                     'z6_addwgt' => '70.40'      
//                 )
//             )
//         ),
//         '1500' => array(
//             'z1' => '33.60',
//             'z2' => '42.40',
//             'z3' => '42.40',
//             'z4' => '88.00',
//             'z5' => '116.80',
//             'z6' => '97.60',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1500' => array(
//                     'z1_addwgt' => '33.60',
//                     'z2_addwgt' => '42.40',
//                     'z3_addwgt' => '42.40',
//                     'z4_addwgt' => '88.00',
//                     'z5_addwgt' => '116.80',
//                     'z6_addwgt' => '97.60'      
//                 )
//             )
//         ),
//         '2000' => array(
//             'z1' => '40.00',
//             'z2' => '51.20',
//             'z3' => '51.20',
//             'z4' => '113.60',
//             'z5' => '149.60',
//             'z6' => '124.80',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2000' => array(
//                     'z1_addwgt' => '40.00',
//                     'z2_addwgt' => '51.20',
//                     'z3_addwgt' => '51.20',
//                     'z4_addwgt' => '113.60',
//                     'z5_addwgt' => '149.60',
//                     'z6_addwgt' => '124.80'      
//                 )
//             )
//         ),
//         '2500' => array(
//             'z1' => '46.40',
//             'z2' => '60.00',
//             'z3' => '60.00',
//             'z4' => '139.20',
//             'z5' => '182.40',
//             'z6' => '152.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2500' => array(
//                     'z1_addwgt' => '46.40',
//                     'z2_addwgt' => '60.00',
//                     'z3_addwgt' => '60.00',
//                     'z4_addwgt' => '139.20',
//                     'z5_addwgt' => '182.40',
//                     'z6_addwgt' => '152.00'      
//                 )
//             )
//         ),
//         '3000' => array(
//             'z1' => '52.80',
//             'z2' => '68.80',
//             'z3' => '68.80',
//             'z4' => '164.80',
//             'z5' => '215.20',
//             'z6' => '179.20',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3000' => array(
//                     'z1_addwgt' => '52.80',
//                     'z2_addwgt' => '68.80',
//                     'z3_addwgt' => '68.80',
//                     'z4_addwgt' => '164.80',
//                     'z5_addwgt' => '215.20',
//                     'z6_addwgt' => '179.20'      
//                 )
//             )
//         ),
//         '3500' => array(
//             'z1' => '59.20',
//             'z2' => '77.60',
//             'z3' => '77.60',
//             'z4' => '190.40',
//             'z5' => '248.00',
//             'z6' => '206.40',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3500' => array(
//                     'z1_addwgt' => '59.20',
//                     'z2_addwgt' => '77.60',
//                     'z3_addwgt' => '77.60',
//                     'z4_addwgt' => '190.40',
//                     'z5_addwgt' => '248.00',
//                     'z6_addwgt' => '206.40'      
//                 )
//             )
//         ),
//         '4000' => array(
//             'z1' => '65.60',
//             'z2' => '86.40',
//             'z3' => '86.40',
//             'z4' => '216.00',
//             'z5' => '280.80',
//             'z6' => '233.60',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4000' => array(
//                     'z1_addwgt' => '65.60',
//                     'z2_addwgt' => '86.40',
//                     'z3_addwgt' => '86.40',
//                     'z4_addwgt' => '216.00',
//                     'z5_addwgt' => '280.80',
//                     'z6_addwgt' => '233.60'      
//                 )
//             )
//         ),
//         '4500' => array(
//             'z1' => '72.00',
//             'z2' => '95.20',
//             'z3' => '95.20',
//             'z4' => '241.60',
//             'z5' => '313.60',
//             'z6' => '260.80',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4500' => array(
//                     'z1_addwgt' => '72.00',
//                     'z2_addwgt' => '95.20',
//                     'z3_addwgt' => '95.20',
//                     'z4_addwgt' => '241.60',
//                     'z5_addwgt' => '313.60',
//                     'z6_addwgt' => '260.80'      
//                 )
//             )
//         ),
//         '5000' => array(
//             'z1' => '78.40',
//             'z2' => '104.00',
//             'z3' => '104.00',
//             'z4' => '267.20',
//             'z5' => '346.40',
//             'z6' => '288.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '5000' => array(
//                     'z1_addwgt' => '78.40',
//                     'z2_addwgt' => '104.00',
//                     'z3_addwgt' => '104.00',
//                     'z4_addwgt' => '267.20',
//                     'z5_addwgt' => '346.40',
//                     'z6_addwgt' => '288.00'      
//                 )
//             )
//         ),
//     );

//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['air'][$i*1000] = array(
//             'z1' => '78.40' + ($i - '5') * '9.60', 2,
//             'z2' => '104' + ($i - '5') * '14.40', 2,
//             'z3' =>  '104' + ($i - '5') * '14.40', 2,
//             'z4' => '267.20' + ($i - '5') * '47.20', 2,
//             'z5' =>  '346.40' + ($i - '5') * '60.80', 2,
//             'z6' =>  '288' + ($i - '5') * '54.40', 2,
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '27.20',
//                     'z2_addwgt' => '33.60',
//                     'z3_addwgt' => '33.60',
//                     'z4_addwgt' => '62.40',
//                     'z5_addwgt' => '84.00',
//                     'z6_addwgt' => '70.40'               
//                 )
//             )
//         );
//     }

// }else if(!empty($this->CI->session->userdata('user_info')->user_id)  && ($this->CI->session->userdata('user_info')->user_id == '59381'
// || $this->CI->session->userdata('user_info')->user_id == '49187' || $this->CI->session->userdata('user_info')->user_id == '66522' 
// || $this->CI->session->userdata('user_info')->user_id == '64742' || $this->CI->session->userdata('user_info')->user_id == '44624'
// || $this->CI->session->userdata('user_info')->user_id == '44757' || $this->CI->session->userdata('user_info')->user_id == '56641' 
// || $this->CI->session->userdata('user_info')->user_id == '51471' || $this->CI->session->userdata('user_info')->user_id == '63569'
// || $this->CI->session->userdata('user_info')->user_id == '61460'|| $this->CI->session->userdata('user_info')->user_id == '58099'
// )){

//     $config['cargo_pricing_plans'] = array(
//         'surface' => array(
//             '500' => array(
//                 'z1' => '21.00',
//                 'z2' => '25.00',
//                 'z3' => '25.00',
//                 'z4' => '28.00',
//                 'z5' => '38.00',
//                 'z6' => '31.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '500' => array(
//                         'z1_addwgt' => '21.00',
//                         'z2_addwgt' => '25.00',
//                         'z3_addwgt' => '25.00',
//                         'z4_addwgt' => '28.00',
//                         'z5_addwgt' => '38.00',
//                         'z6_addwgt' => '31.00'
//                     )
//                 )
//             ),
//             '750' => array(
//                 'z1' => '24.00',
//                 'z2' => '28.00',
//                 'z3' => '28.00',
//                 'z4' => '33.00',
//                 'z5' => '44.00',
//                 'z6' => '36.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '750' => array(
//                         'z1_addwgt' => '24.00',
//                         'z2_addwgt' => '28.00',
//                         'z3_addwgt' => '28.00',
//                         'z4_addwgt' => '33.00',
//                         'z5_addwgt' => '44.00',
//                         'z6_addwgt' => '36.00'
//                     )
//                 )
//             ),
//             '1000' => array(
//                 'z1' => '28.00',
//                 'z2' => '34.00',
//                 'z3' => '34.00',
//                 'z4' => '40.00',
//                 'z5' => '61.00',
//                 'z6' => '47.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1000' => array(
//                         'z1_addwgt' => '28.00',
//                         'z2_addwgt' => '34.00',
//                         'z3_addwgt' => '34.00',
//                         'z4_addwgt' => '40.00',
//                         'z5_addwgt' => '61.00',
//                         'z6_addwgt' => '47.00'
                        
//                     )
//                 )
//             ),
//             '1500' => array(
//                 'z1' => '35.00',
//                 'z2' => '43.00',
//                 'z3' => '43.00',
//                 'z4' => '52.00',
//                 'z5' => '84.00',
//                 'z6' => '63.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1500' => array(
//                         'z1_addwgt' => '35.00',
//                         'z2_addwgt' => '43.00',
//                         'z3_addwgt' => '43.00',
//                         'z4_addwgt' => '52.00',
//                         'z5_addwgt' => '84.00',
//                         'z6_addwgt' => '63.00'
                        
//                     )
//                 )
//             ),
//             '2000' => array(
//                 'z1' => '42.00',
//                 'z2' => '52.00',
//                 'z3' => '52.00',
//                 'z4' => '64.00',
//                 'z5' => '107.00',
//                 'z6' => '79.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2000' => array(
//                         'z1_addwgt' => '42.00',
//                         'z2_addwgt' => '52.00',
//                         'z3_addwgt' => '52.00',
//                         'z4_addwgt' => '64.00',
//                         'z5_addwgt' => '107.00',
//                         'z6_addwgt' => '79.00'
//                     )
//                 )
//             ),
//             '2500' => array(
//                 'z1' => '49.00',
//                 'z2' => '61.00',
//                 'z3' => '61.00',
//                 'z4' => '76.00',
//                 'z5' => '130.00',
//                 'z6' => '95.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2500' => array(
//                         'z1_addwgt' => '49.00',
//                         'z2_addwgt' => '61.00',
//                         'z3_addwgt' => '61.00',
//                         'z4_addwgt' => '76.00',
//                         'z5_addwgt' => '130.00',
//                         'z6_addwgt' => '95.00'
                        
//                     )
//                 )
//             ),
//             '3000' => array(
//                 'z1' => '56.00',
//                 'z2' => '70.00',
//                 'z3' => '70.00',
//                 'z4' => '88.00',
//                 'z5' => '153.00',
//                 'z6' => '111.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3000' => array(
//                         'z1_addwgt' => '56.00',
//                         'z2_addwgt' => '70.00',
//                         'z3_addwgt' => '70.00',
//                         'z4_addwgt' => '88.00',
//                         'z5_addwgt' => '153.00',
//                         'z6_addwgt' => '111.00'
                        
//                     )
//                 )
//             ),
//             '3500' => array(
//                 'z1' => '63.00',
//                 'z2' => '79.00',
//                 'z3' => '79.00',
//                 'z4' => '100.00',
//                 'z5' => '176.00',
//                 'z6' => '127.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3500' => array(
//                         'z1_addwgt' => '63.00',
//                         'z2_addwgt' => '79.00',
//                         'z3_addwgt' => '79.00',
//                         'z4_addwgt' => '100.00',
//                         'z5_addwgt' => '176.00',
//                         'z6_addwgt' => '127.00'
                        
//                     )
//                 )
//             ),
//             '4000' => array(
//                 'z1' => '70.00',
//                 'z2' => '88.00',
//                 'z3' => '88.00',
//                 'z4' => '112.00',
//                 'z5' => '199.00',
//                 'z6' => '143.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4000' => array(
//                         'z1_addwgt' => '70.00',
//                         'z2_addwgt' => '88.00',
//                         'z3_addwgt' => '88.00',
//                         'z4_addwgt' => '112.00',
//                         'z5_addwgt' => '199.00',
//                         'z6_addwgt' => '143.00'
                        
//                     )
//                 )
//             ),
//             '4500' => array(
//                 'z1' => '77.00',
//                 'z2' => '97.00',
//                 'z3' => '97.00',
//                 'z4' => '124.00',
//                 'z5' => '222.00',
//                 'z6' => '159.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4500' => array(
//                         'z1_addwgt' => '77.00',
//                         'z2_addwgt' => '97.00',
//                         'z3_addwgt' => '97.00',
//                         'z4_addwgt' => '124.00',
//                         'z5_addwgt' => '222.00',
//                         'z6_addwgt' => '159.00'
                        
//                     )
//                 )
//             ),
//             '5000' => array(
//                 'z1' => '84.00',
//                 'z2' => '106.00',
//                 'z3' => '106.00',
//                 'z4' => '136.00',
//                 'z5' => '245.00',
//                 'z6' => '175.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '5000' => array(
//                         'z1_addwgt' => '84.00',
//                         'z2_addwgt' => '106.00',
//                         'z3_addwgt' => '106.00',
//                         'z4_addwgt' => '136.00',
//                         'z5_addwgt' => '245.00',
//                         'z6_addwgt' => '175.00'
                        
//                     )
//                 )
//             ),
//         ),
//     );
    
//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['surface'][$i*1000] = array(
//             'z1' => number_format('84.00' + ($i - '5') * '10.00', 2),
//             'z2' => number_format('106.00' + ($i - '5') * '15.00', 2),
//             'z3' => number_format('106.00' + ($i - '5') * '15.00', 2),
//             'z4' => number_format('136.00' + ($i - '5') * '21.00', 2),
//             'z5' => number_format('245.00' + ($i - '5') * '35.00', 2),
//             'z6' => number_format('175.00' + ($i - '5') * '31.00', 2),
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '28.00',
//                     'z2_addwgt' => '34.00',
//                     'z3_addwgt' => '34.00',
//                     'z4_addwgt' => '40.00',
//                     'z5_addwgt' => '61.00',
//                     'z6_addwgt' => '47.00'
//                 )
//             )
//         );
//     }

//     $config['cargo_pricing_plans']['air'] = array(
//         '500' => array(
//             'z1' => '26.00',
//             'z2' => '31.00',
//             'z3' => '31.00',
//             'z4' => '46.00',
//             'z5' => '64.00',
//             'z6' => '54.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '500' => array(
//                     'z1_addwgt' => '26.00',
//                     'z2_addwgt' => '31.00',
//                     'z3_addwgt' => '31.00',
//                     'z4_addwgt' => '46.00',
//                     'z5_addwgt' => '64.00',
//                     'z6_addwgt' => '54.00'      
//                 )
//             )
//         ),
//         '750' => array(
//             'z1' => '30.00',
//             'z2' => '35.00',
//             'z3' => '35.00',
//             'z4' => '55.00',
//             'z5' => '77.00',
//             'z6' => '67.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '750' => array(
//                     'z1_addwgt' => '30.00',
//                     'z2_addwgt' => '35.00',
//                     'z3_addwgt' => '35.00',
//                     'z4_addwgt' => '55.00',
//                     'z5_addwgt' => '77.00',
//                     'z6_addwgt' => '67.00'      
//                 )
//             )
//         ),
//         '1000' => array(
//             'z1' => '34.00',
//             'z2' => '42.00',
//             'z3' => '42.00',
//             'z4' => '78.00',
//             'z5' => '105.00',
//             'z6' => '88.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'      
//                 )
//             )
//         ),
//         '1500' => array(
//             'z1' => '42.00',
//             'z2' => '53.00',
//             'z3' => '53.00',
//             'z4' => '110.00',
//             'z5' => '146.00',
//             'z6' => '122.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1500' => array(
//                     'z1_addwgt' => '42.00',
//                     'z2_addwgt' => '53.00',
//                     'z3_addwgt' => '53.00',
//                     'z4_addwgt' => '110.00',
//                     'z5_addwgt' => '146.00',
//                     'z6_addwgt' => '122.00'      
//                 )
//             )
//         ),
//         '2000' => array(
//             'z1' => '50.00',
//             'z2' => '64.00',
//             'z3' => '64.00',
//             'z4' => '142.00',
//             'z5' => '187.00',
//             'z6' => '156.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2000' => array(
//                     'z1_addwgt' => '50.00',
//                     'z2_addwgt' => '64.00',
//                     'z3_addwgt' => '64.00',
//                     'z4_addwgt' => '142.00',
//                     'z5_addwgt' => '187.00',
//                     'z6_addwgt' => '156.00'      
//                 )
//             )
//         ),
//         '2500' => array(
//             'z1' => '58.00',
//             'z2' => '75.00',
//             'z3' => '75.00',
//             'z4' => '174.00',
//             'z5' => '228.00',
//             'z6' => '190.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2500' => array(
//                     'z1_addwgt' => '58.00',
//                     'z2_addwgt' => '75.00',
//                     'z3_addwgt' => '75.00',
//                     'z4_addwgt' => '174.00',
//                     'z5_addwgt' => '228.00',
//                     'z6_addwgt' => '190.00'      
//                 )
//             )
//         ),
//         '3000' => array(
//             'z1' => '66.00',
//             'z2' => '86.00',
//             'z3' => '86.00',
//             'z4' => '206.00',
//             'z5' => '269.00',
//             'z6' => '224.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3000' => array(
//                     'z1_addwgt' => '66.00',
//                     'z2_addwgt' => '86.00',
//                     'z3_addwgt' => '86.00',
//                     'z4_addwgt' => '206.00',
//                     'z5_addwgt' => '269.00',
//                     'z6_addwgt' => '224.00'      
//                 )
//             )
//         ),
//         '3500' => array(
//             'z1' => '74.00',
//             'z2' => '97.00',
//             'z3' => '97.00',
//             'z4' => '238.00',
//             'z5' => '310.00',
//             'z6' => '258.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3500' => array(
//                     'z1_addwgt' => '74.00',
//                     'z2_addwgt' => '97.00',
//                     'z3_addwgt' => '97.00',
//                     'z4_addwgt' => '238.00',
//                     'z5_addwgt' => '310.00',
//                     'z6_addwgt' => '258.00'      
//                 )
//             )
//         ),
//         '4000' => array(
//             'z1' => '82.00',
//             'z2' => '108.00',
//             'z3' => '108.00',
//             'z4' => '270.00',
//             'z5' => '351.00',
//             'z6' => '292.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4000' => array(
//                     'z1_addwgt' => '82.00',
//                     'z2_addwgt' => '108.00',
//                     'z3_addwgt' => '108.00',
//                     'z4_addwgt' => '270.00',
//                     'z5_addwgt' => '351.00',
//                     'z6_addwgt' => '292.00'      
//                 )
//             )
//         ),
//         '4500' => array(
//             'z1' => '90.00',
//             'z2' => '119.00',
//             'z3' => '119.00',
//             'z4' => '302.00',
//             'z5' => '392.00',
//             'z6' => '326.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4500' => array(
//                     'z1_addwgt' => '90.00',
//                     'z2_addwgt' => '119.00',
//                     'z3_addwgt' => '119.00',
//                     'z4_addwgt' => '302.00',
//                     'z5_addwgt' => '392.00',
//                     'z6_addwgt' => '326.00'      
//                 )
//             )
//         ),
//         '5000' => array(
//             'z1' => '98.00',
//             'z2' => '130.00',
//             'z3' => '130.00',
//             'z4' => '334.00',
//             'z5' => '433.00',
//             'z6' => '360.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '5000' => array(
//                     'z1_addwgt' => '98.00',
//                     'z2_addwgt' => '130.00',
//                     'z3_addwgt' => '130.00',
//                     'z4_addwgt' => '334.00',
//                     'z5_addwgt' => '433.00',
//                     'z6_addwgt' => '360.00'      
//                 )
//             )
//         ),
//     );
    
//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['air'][$i*1000] = array(
//             'z1' => number_format('98' + ($i - '5') * '12.00', 2),
//             'z2' => number_format('130' + ($i - '5') * '18.00', 2),
//             'z3' => number_format('130' + ($i - '5') * '18.00', 2),
//             'z4' => number_format('334' + ($i - '5') * '59.00', 2),
//             'z5' => number_format('433' + ($i - '5') * '76.00', 2),
//             'z6' => number_format('360' + ($i - '5') * '68.00', 2),
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'              
//                 )
//             )
//         );
//     }
// }else if(!empty($this->CI->session->userdata('user_info')->user_id)  && ($this->CI->session->userdata('user_info')->user_id == '44923'
// || $this->CI->session->userdata('user_info')->user_id == '47217' || $this->CI->session->userdata('user_info')->user_id == '44797'
// || $this->CI->session->userdata('user_info')->user_id == '48126')){

//     $config['cargo_pricing_plans'] = array(
//         'surface' => array(
//             '500' => array(
//                 'z1' => '22.00',
//                 'z2' => '26.00',
//                 'z3' => '26.00',
//                 'z4' => '29.00',
//                 'z5' => '40.00',
//                 'z6' => '32.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '500' => array(
//                         'z1_addwgt' => '22.00',
//                         'z2_addwgt' => '26.00',
//                         'z3_addwgt' => '26.00',
//                         'z4_addwgt' => '29.00',
//                         'z5_addwgt' => '40.00',
//                         'z6_addwgt' => '32.00'
//                     )
//                 )
//             ),
//             '750' => array(
//                 'z1' => '26.00',
//                 'z2' => '30.00',
//                 'z3' => '30.00',
//                 'z4' => '35.00',
//                 'z5' => '47.00',
//                 'z6' => '38.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '750' => array(
//                         'z1_addwgt' => '26.00',
//                         'z2_addwgt' => '30.00',
//                         'z3_addwgt' => '30.00',
//                         'z4_addwgt' => '35.00',
//                         'z5_addwgt' => '47.00',
//                         'z6_addwgt' => '38.00'
//                     )
//                 )
//             ),
//             '1000' => array(
//                 'z1' => '29.00',
//                 'z2' => '36.00',
//                 'z3' => '36.00',
//                 'z4' => '42.00',
//                 'z5' => '64.00',
//                 'z6' => '49.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1000' => array(
//                         'z1_addwgt' => '29.00',
//                         'z2_addwgt' => '36.00',
//                         'z3_addwgt' => '36.00',
//                         'z4_addwgt' => '42.00',
//                         'z5_addwgt' => '64.00',
//                         'z6_addwgt' => '49.00'
                        
//                     )
//                 )
//             ),
//             '1500' => array(
//                 'z1' => '36.00',
//                 'z2' => '45.00',
//                 'z3' => '45.00',
//                 'z4' => '54.00',
//                 'z5' => '88.00',
//                 'z6' => '66.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1500' => array(
//                         'z1_addwgt' => '36.00',
//                         'z2_addwgt' => '45.00',
//                         'z3_addwgt' => '45.00',
//                         'z4_addwgt' => '54.00',
//                         'z5_addwgt' => '88.00',
//                         'z6_addwgt' => '66.00'
                        
//                     )
//                 )
//             ),
//             '2000' => array(
//                 'z1' => '43.00',
//                 'z2' => '54.00',
//                 'z3' => '54.00',
//                 'z4' => '67.00',
//                 'z5' => '111.00',
//                 'z6' => '83.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2000' => array(
//                         'z1_addwgt' => '43.00',
//                         'z2_addwgt' => '54.00',
//                         'z3_addwgt' => '54.00',
//                         'z4_addwgt' => '67.00',
//                         'z5_addwgt' => '111.00',
//                         'z6_addwgt' => '83.00'
//                     )
//                 )
//             ),
//             '2500' => array(
//                 'z1' => '49.00',
//                 'z2' => '64.00',
//                 'z3' => '64.00',
//                 'z4' => '80.00',
//                 'z5' => '135.00',
//                 'z6' => '100.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2500' => array(
//                         'z1_addwgt' => '49.00',
//                         'z2_addwgt' => '64.00',
//                         'z3_addwgt' => '64.00',
//                         'z4_addwgt' => '80.00',
//                         'z5_addwgt' => '135.00',
//                         'z6_addwgt' => '100.00'
                        
//                     )
//                 )
//             ),
//             '3000' => array(
//                 'z1' => '56.00',
//                 'z2' => '73.00',
//                 'z3' => '73.00',
//                 'z4' => '93.00',
//                 'z5' => '159.00',
//                 'z6' => '117.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3000' => array(
//                         'z1_addwgt' => '56.00',
//                         'z2_addwgt' => '73.00',
//                         'z3_addwgt' => '73.00',
//                         'z4_addwgt' => '93.00',
//                         'z5_addwgt' => '159.00',
//                         'z6_addwgt' => '117.00'
                        
//                     )
//                 )
//             ),
//             '3500' => array(
//                 'z1' => '63.00',
//                 'z2' => '82.00',
//                 'z3' => '82.00',
//                 'z4' => '105.00',
//                 'z5' => '183.00',
//                 'z6' => '134.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3500' => array(
//                         'z1_addwgt' => '63.00',
//                         'z2_addwgt' => '82.00',
//                         'z3_addwgt' => '82.00',
//                         'z4_addwgt' => '105.00',
//                         'z5_addwgt' => '183.00',
//                         'z6_addwgt' => '134.00'
                        
//                     )
//                 )
//             ),
//             '4000' => array(
//                 'z1' => '70.00',
//                 'z2' => '92.00',
//                 'z3' => '92.00',
//                 'z4' => '118.00',
//                 'z5' => '207.00',
//                 'z6' => '151.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4000' => array(
//                         'z1_addwgt' => '70.00',
//                         'z2_addwgt' => '92.00',
//                         'z3_addwgt' => '92.00',
//                         'z4_addwgt' => '118.00',
//                         'z5_addwgt' => '207.00',
//                         'z6_addwgt' => '151.00'
                        
//                     )
//                 )
//             ),
//             '4500' => array(
//                 'z1' => '77.00',
//                 'z2' => '101.00',
//                 'z3' => '101.00',
//                 'z4' => '131.00',
//                 'z5' => '230.00',
//                 'z6' => '168.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4500' => array(
//                         'z1_addwgt' => '77.00',
//                         'z2_addwgt' => '101.00',
//                         'z3_addwgt' => '101.00',
//                         'z4_addwgt' => '131.00',
//                         'z5_addwgt' => '230.00',
//                         'z6_addwgt' => '168.00'
                        
//                     )
//                 )
//             ),
//             '5000' => array(
//                 'z1' => '83.00',
//                 'z2' => '111.00',
//                 'z3' => '111.00',
//                 'z4' => '144.00',
//                 'z5' => '254.00',
//                 'z6' => '185.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '5000' => array(
//                         'z1_addwgt' => '83.00',
//                         'z2_addwgt' => '111.00',
//                         'z3_addwgt' => '111.00',
//                         'z4_addwgt' => '144.00',
//                         'z5_addwgt' => '254.00',
//                         'z6_addwgt' => '185.00'
                        
//                     )
//                 )
//             ),
//             '6000' => array(
//                 'z1' => '94.00',
//                 'z2' => '126.00',
//                 'z3' => '126.00',
//                 'z4' => '166.00',
//                 'z5' => '292.00',
//                 'z6' => '218.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '6000' => array(
//                         'z1_addwgt' => '83.00',
//                         'z2_addwgt' => '126.00',
//                         'z3_addwgt' => '126.00',
//                         'z4_addwgt' => '166.00',
//                         'z5_addwgt' => '292.00',
//                         'z6_addwgt' => '218.00'
                        
//                     )
//                 )
//             ),

//             '7000' => array(
//                 'z1' => '104.00',
//                 'z2' => '141.00',
//                 'z3' => '141.00',
//                 'z4' => '188.00',
//                 'z5' => '329.00',
//                 'z6' => '250.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '7000' => array(
//                         'z1_addwgt' => '104.00',
//                         'z2_addwgt' => '141.00',
//                         'z3_addwgt' => '141.00',
//                         'z4_addwgt' => '188.00',
//                         'z5_addwgt' => '329.00',
//                         'z6_addwgt' => '250.00'
                        
//                     )
//                 )
//             ),
//             '8000' => array(
//                 'z1' => '114.00',
//                 'z2' => '156.00',
//                 'z3' => '156.00',
//                 'z4' => '210.00',
//                 'z5' => '366.00',
//                 'z6' => '282.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '8000' => array(
//                         'z1_addwgt' => '114.00',
//                         'z2_addwgt' => '156.00',
//                         'z3_addwgt' => '156.00',
//                         'z4_addwgt' => '210.00',
//                         'z5_addwgt' => '366.00',
//                         'z6_addwgt' => '282.00'
                        
//                     )
//                 )
//             ),
//             '9000' => array(
//                 'z1' => '124.00',
//                 'z2' => '172.00',
//                 'z3' => '172.00',
//                 'z4' => '232.00',
//                 'z5' => '404.00',
//                 'z6' => '315.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '9000' => array(
//                         'z1_addwgt' => '124.00',
//                         'z2_addwgt' => '172.00',
//                         'z3_addwgt' => '172.00',
//                         'z4_addwgt' => '232.00',
//                         'z5_addwgt' => '404.00',
//                         'z6_addwgt' => '315.00'
                        
//                     )
//                 )
//             ),
//             '10000' => array(
//                 'z1' => '134.00',
//                 'z2' => '187.00',
//                 'z3' => '187.00',
//                 'z4' => '254.00',
//                 'z5' => '441.00',
//                 'z6' => '347.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '10000' => array(
//                         'z1_addwgt' => '134.00',
//                         'z2_addwgt' => '187.00',
//                         'z3_addwgt' => '187.00',
//                         'z4_addwgt' => '254.00',
//                         'z5_addwgt' => '441.00',
//                         'z6_addwgt' => '347.00'
                        
//                     )
//                 )
//             ),
//             '11000' => array(
//                 'z1' => '145.00',
//                 'z2' => '202.00',
//                 'z3' => '202.00',
//                 'z4' => '276.00',
//                 'z5' => '479.00',
//                 'z6' => '379.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '11000' => array(
//                         'z1_addwgt' => '145.00',
//                         'z2_addwgt' => '202.00',
//                         'z3_addwgt' => '202.00',
//                         'z4_addwgt' => '276.00',
//                         'z5_addwgt' => '479.00',
//                         'z6_addwgt' => '379.00'
                        
//                     )
//                 )
//             ),
//             '12000' => array(
//                 'z1' => '155.00',
//                 'z2' => '218.00',
//                 'z3' => '218.00',
//                 'z4' => '298.00',
//                 'z5' => '516.00',
//                 'z6' => '411.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '12000' => array(
//                         'z1_addwgt' => '155.00',
//                         'z2_addwgt' => '218.00',
//                         'z3_addwgt' => '218.00',
//                         'z4_addwgt' => '298.00',
//                         'z5_addwgt' => '516.00',
//                         'z6_addwgt' => '411.00'
                        
//                     )
//                 )
//             ),
//             '13000' => array(
//                 'z1' => '165.00',
//                 'z2' => '233.00',
//                 'z3' => '233.00',
//                 'z4' => '320.00',
//                 'z5' => '553.00',
//                 'z6' => '444.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '13000' => array(
//                         'z1_addwgt' => '165.00',
//                         'z2_addwgt' => '233.00',
//                         'z3_addwgt' => '233.00',
//                         'z4_addwgt' => '320.00',
//                         'z5_addwgt' => '553.00',
//                         'z6_addwgt' => '444.00'
                        
//                     )
//                 )
//             ),
//             '14000' => array(
//                 'z1' => '175.00',
//                 'z2' => '248.00',
//                 'z3' => '248.00',
//                 'z4' => '343.00',
//                 'z5' => '591.00',
//                 'z6' => '476.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '14000' => array(
//                         'z1_addwgt' => '175.00',
//                         'z2_addwgt' => '248.00',
//                         'z3_addwgt' => '248.00',
//                         'z4_addwgt' => '343.00',
//                         'z5_addwgt' => '591.00',
//                         'z6_addwgt' => '476.00'
                        
//                     )
//                 )
//             ),
//             '15000' => array(
//                 'z1' => '185.00',
//                 'z2' => '264.00',
//                 'z3' => '264.00',
//                 'z4' => '365.00',
//                 'z5' => '628.00',
//                 'z6' => '508.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '15000' => array(
//                         'z1_addwgt' => '185.00',
//                         'z2_addwgt' => '264.00',
//                         'z3_addwgt' => '264.00',
//                         'z4_addwgt' => '365.00',
//                         'z5_addwgt' => '628.00',
//                         'z6_addwgt' => '508.00'
                        
//                     )
//                 )
//             ),
//             '16000' => array(
//                 'z1' => '196.00',
//                 'z2' => '279.00',
//                 'z3' => '279.00',
//                 'z4' => '387.00',
//                 'z5' => '666.00',
//                 'z6' => '541.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '16000' => array(
//                         'z1_addwgt' => '196.00',
//                         'z2_addwgt' => '279.00',
//                         'z3_addwgt' => '279.00',
//                         'z4_addwgt' => '387.00',
//                         'z5_addwgt' => '666.00',
//                         'z6_addwgt' => '541.00'
                        
//                     )
//                 )
//             ),
//             '17000' => array(
//                 'z1' => '206.00',
//                 'z2' => '294.00',
//                 'z3' => '294.00',
//                 'z4' => '409.00',
//                 'z5' => '703.00',
//                 'z6' => '573.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '17000' => array(
//                         'z1_addwgt' => '206.00',
//                         'z2_addwgt' => '294.00',
//                         'z3_addwgt' => '294.00',
//                         'z4_addwgt' => '409.00',
//                         'z5_addwgt' => '703.00',
//                         'z6_addwgt' => '573.00'
                        
//                     )
//                 )
//             ),
//             '18000' => array(
//                 'z1' => '216.00',
//                 'z2' => '309.00',
//                 'z3' => '309.00',
//                 'z4' => '431.00',
//                 'z5' => '740.00',
//                 'z6' => '605.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '18000' => array(
//                         'z1_addwgt' => '216.00',
//                         'z2_addwgt' => '309.00',
//                         'z3_addwgt' => '309.00',
//                         'z4_addwgt' => '431.00',
//                         'z5_addwgt' => '740.00',
//                         'z6_addwgt' => '605.00'
                        
//                     )
//                 )
//             ),
//             '19000' => array(
//                 'z1' => '226.00',
//                 'z2' => '325.00',
//                 'z3' => '325.00',
//                 'z4' => '453.00',
//                 'z5' => '778.00',
//                 'z6' => '638.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '19000' => array(
//                         'z1_addwgt' => '226.00',
//                         'z2_addwgt' => '325.00',
//                         'z3_addwgt' => '325.00',
//                         'z4_addwgt' => '453.00',
//                         'z5_addwgt' => '778.00',
//                         'z6_addwgt' => '638.00'
                        
//                     )
//                 )
//             ),
//             '20000' => array(
//                 'z1' => '236.00',
//                 'z2' => '340.00',
//                 'z3' => '340.00',
//                 'z4' => '475.00',
//                 'z5' => '815.00',
//                 'z6' => '670.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '20000' => array(
//                         'z1_addwgt' => '236.00',
//                         'z2_addwgt' => '340.00',
//                         'z3_addwgt' => '340.00',
//                         'z4_addwgt' => '475.00',
//                         'z5_addwgt' => '815.00',
//                         'z6_addwgt' => '670.00'
                        
//                     )
//                 )
//             ),
//         ),
//     );
    
//     $config['cargo_pricing_plans']['air'] = array(
//         '500' => array(
//             'z1' => '26.00',
//             'z2' => '31.00',
//             'z3' => '31.00',
//             'z4' => '46.00',
//             'z5' => '64.00',
//             'z6' => '54.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '500' => array(
//                     'z1_addwgt' => '26.00',
//                     'z2_addwgt' => '31.00',
//                     'z3_addwgt' => '31.00',
//                     'z4_addwgt' => '46.00',
//                     'z5_addwgt' => '64.00',
//                     'z6_addwgt' => '54.00'      
//                 )
//             )
//         ),
//         '750' => array(
//             'z1' => '30.00',
//             'z2' => '35.00',
//             'z3' => '35.00',
//             'z4' => '55.00',
//             'z5' => '77.00',
//             'z6' => '67.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '750' => array(
//                     'z1_addwgt' => '30.00',
//                     'z2_addwgt' => '35.00',
//                     'z3_addwgt' => '35.00',
//                     'z4_addwgt' => '55.00',
//                     'z5_addwgt' => '77.00',
//                     'z6_addwgt' => '67.00'      
//                 )
//             )
//         ),
//         '1000' => array(
//             'z1' => '34.00',
//             'z2' => '42.00',
//             'z3' => '42.00',
//             'z4' => '78.00',
//             'z5' => '105.00',
//             'z6' => '88.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'      
//                 )
//             )
//         ),
//         '1500' => array(
//             'z1' => '42.00',
//             'z2' => '53.00',
//             'z3' => '53.00',
//             'z4' => '110.00',
//             'z5' => '146.00',
//             'z6' => '122.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1500' => array(
//                     'z1_addwgt' => '42.00',
//                     'z2_addwgt' => '53.00',
//                     'z3_addwgt' => '53.00',
//                     'z4_addwgt' => '110.00',
//                     'z5_addwgt' => '146.00',
//                     'z6_addwgt' => '122.00'      
//                 )
//             )
//         ),
//         '2000' => array(
//             'z1' => '50.00',
//             'z2' => '64.00',
//             'z3' => '64.00',
//             'z4' => '142.00',
//             'z5' => '187.00',
//             'z6' => '156.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2000' => array(
//                     'z1_addwgt' => '50.00',
//                     'z2_addwgt' => '64.00',
//                     'z3_addwgt' => '64.00',
//                     'z4_addwgt' => '142.00',
//                     'z5_addwgt' => '187.00',
//                     'z6_addwgt' => '156.00'      
//                 )
//             )
//         ),
//         '2500' => array(
//             'z1' => '58.00',
//             'z2' => '75.00',
//             'z3' => '75.00',
//             'z4' => '174.00',
//             'z5' => '228.00',
//             'z6' => '190.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2500' => array(
//                     'z1_addwgt' => '58.00',
//                     'z2_addwgt' => '75.00',
//                     'z3_addwgt' => '75.00',
//                     'z4_addwgt' => '174.00',
//                     'z5_addwgt' => '228.00',
//                     'z6_addwgt' => '190.00'      
//                 )
//             )
//         ),
//         '3000' => array(
//             'z1' => '66.00',
//             'z2' => '86.00',
//             'z3' => '86.00',
//             'z4' => '206.00',
//             'z5' => '269.00',
//             'z6' => '224.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3000' => array(
//                     'z1_addwgt' => '66.00',
//                     'z2_addwgt' => '86.00',
//                     'z3_addwgt' => '86.00',
//                     'z4_addwgt' => '206.00',
//                     'z5_addwgt' => '269.00',
//                     'z6_addwgt' => '224.00'      
//                 )
//             )
//         ),
//         '3500' => array(
//             'z1' => '74.00',
//             'z2' => '97.00',
//             'z3' => '97.00',
//             'z4' => '238.00',
//             'z5' => '310.00',
//             'z6' => '258.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3500' => array(
//                     'z1_addwgt' => '74.00',
//                     'z2_addwgt' => '97.00',
//                     'z3_addwgt' => '97.00',
//                     'z4_addwgt' => '238.00',
//                     'z5_addwgt' => '310.00',
//                     'z6_addwgt' => '258.00'      
//                 )
//             )
//         ),
//         '4000' => array(
//             'z1' => '82.00',
//             'z2' => '108.00',
//             'z3' => '108.00',
//             'z4' => '270.00',
//             'z5' => '351.00',
//             'z6' => '292.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4000' => array(
//                     'z1_addwgt' => '82.00',
//                     'z2_addwgt' => '108.00',
//                     'z3_addwgt' => '108.00',
//                     'z4_addwgt' => '270.00',
//                     'z5_addwgt' => '351.00',
//                     'z6_addwgt' => '292.00'      
//                 )
//             )
//         ),
//         '4500' => array(
//             'z1' => '90.00',
//             'z2' => '119.00',
//             'z3' => '119.00',
//             'z4' => '302.00',
//             'z5' => '392.00',
//             'z6' => '326.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4500' => array(
//                     'z1_addwgt' => '90.00',
//                     'z2_addwgt' => '119.00',
//                     'z3_addwgt' => '119.00',
//                     'z4_addwgt' => '302.00',
//                     'z5_addwgt' => '392.00',
//                     'z6_addwgt' => '326.00'      
//                 )
//             )
//         ),
//         '5000' => array(
//             'z1' => '98.00',
//             'z2' => '130.00',
//             'z3' => '130.00',
//             'z4' => '334.00',
//             'z5' => '433.00',
//             'z6' => '360.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '5000' => array(
//                     'z1_addwgt' => '98.00',
//                     'z2_addwgt' => '130.00',
//                     'z3_addwgt' => '130.00',
//                     'z4_addwgt' => '334.00',
//                     'z5_addwgt' => '433.00',
//                     'z6_addwgt' => '360.00'      
//                 )
//             )
//         ),
//     );
    
//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['air'][$i*1000] = array(
//             'z1' => number_format('98' + ($i - '5') * '12.00', 2),
//             'z2' => number_format('130' + ($i - '5') * '18.00', 2),
//             'z3' => number_format('130' + ($i - '5') * '18.00', 2),
//             'z4' => number_format('334' + ($i - '5') * '59.00', 2),
//             'z5' => number_format('433' + ($i - '5') * '76.00', 2),
//             'z6' => number_format('360' + ($i - '5') * '68.00', 2),
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'              
//                 )
//             )
//         );
//     }
// }else if(!empty($this->CI->session->userdata('user_info')->user_id)  && ($this->CI->session->userdata('user_info')->user_id == '46712')){

//     $config['cargo_pricing_plans'] = array(
//         'surface' => array(
//             '500' => array(
//                 'z1' => '23.00',
//                 'z2' => '28.00',
//                 'z3' => '28.00',
//                 'z4' => '31.00',
//                 'z5' => '42.00',
//                 'z6' => '34.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '500' => array(
//                         'z1_addwgt' => '23.00',
//                         'z2_addwgt' => '28.00',
//                         'z3_addwgt' => '28.00',
//                         'z4_addwgt' => '31.00',
//                         'z5_addwgt' => '42.00',
//                         'z6_addwgt' => '34.00'
//                     )
//                 )
//             ),
//             '750' => array(
//                 'z1' => '27.00',
//                 'z2' => '32.00',
//                 'z3' => '32.00',
//                 'z4' => '37.00',
//                 'z5' => '50.00',
//                 'z6' => '41.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '750' => array(
//                         'z1_addwgt' => '27.00',
//                         'z2_addwgt' => '32.00',
//                         'z3_addwgt' => '32.00',
//                         'z4_addwgt' => '37.00',
//                         'z5_addwgt' => '50.00',
//                         'z6_addwgt' => '41.00'
//                     )
//                 )
//             ),
//             '1000' => array(
//                 'z1' => '31.00',
//                 'z2' => '38.00',
//                 'z3' => '38.00',
//                 'z4' => '44.00',
//                 'z5' => '68.00',
//                 'z6' => '52.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1000' => array(
//                         'z1_addwgt' => '31.00',
//                         'z2_addwgt' => '38.00',
//                         'z3_addwgt' => '38.00',
//                         'z4_addwgt' => '44.00',
//                         'z5_addwgt' => '68.00',
//                         'z6_addwgt' => '53.00'
                        
//                     )
//                 )
//             ),
//             '1500' => array(
//                 'z1' => '38.00',
//                 'z2' => '48.00',
//                 'z3' => '48.00',
//                 'z4' => '58.00',
//                 'z5' => '93.00',
//                 'z6' => '70.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1500' => array(
//                         'z1_addwgt' => '38.00',
//                         'z2_addwgt' => '48.00',
//                         'z3_addwgt' => '48.00',
//                         'z4_addwgt' => '58.00',
//                         'z5_addwgt' => '93.00',
//                         'z6_addwgt' => '70.00'
                        
//                     )
//                 )
//             ),
//             '2000' => array(
//                 'z1' => '45.00',
//                 'z2' => '58.00',
//                 'z3' => '58.00',
//                 'z4' => '71.00',
//                 'z5' => '118.00',
//                 'z6' => '88.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2000' => array(
//                         'z1_addwgt' => '45.00',
//                         'z2_addwgt' => '58.00',
//                         'z3_addwgt' => '58.00',
//                         'z4_addwgt' => '71.00',
//                         'z5_addwgt' => '118.00',
//                         'z6_addwgt' => '88.00'
//                     )
//                 )
//             ),
//             '2500' => array(
//                 'z1' => '52.00',
//                 'z2' => '68.00',
//                 'z3' => '68.00',
//                 'z4' => '85.00',
//                 'z5' => '143.00',
//                 'z6' => '106.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2500' => array(
//                         'z1_addwgt' => '52.00',
//                         'z2_addwgt' => '68.00',
//                         'z3_addwgt' => '68.00',
//                         'z4_addwgt' => '85.00',
//                         'z5_addwgt' => '143.00',
//                         'z6_addwgt' => '106.00'
                        
//                     )
//                 )
//             ),
//             '3000' => array(
//                 'z1' => '59.00',
//                 'z2' => '77.00',
//                 'z3' => '77.00',
//                 'z4' => '98.00',
//                 'z5' => '168.00',
//                 'z6' => '124.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3000' => array(
//                         'z1_addwgt' => '59.00',
//                         'z2_addwgt' => '77.00',
//                         'z3_addwgt' => '77.00',
//                         'z4_addwgt' => '98.00',
//                         'z5_addwgt' => '168.00',
//                         'z6_addwgt' => '124.00'
                        
//                     )
//                 )
//             ),
//             '3500' => array(
//                 'z1' => '67.00',
//                 'z2' => '87.00',
//                 'z3' => '87.00',
//                 'z4' => '112.00',
//                 'z5' => '194.00',
//                 'z6' => '142.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3500' => array(
//                         'z1_addwgt' => '67.00',
//                         'z2_addwgt' => '87.00',
//                         'z3_addwgt' => '87.00',
//                         'z4_addwgt' => '112.00',
//                         'z5_addwgt' => '194.00',
//                         'z6_addwgt' => '142.00'
                        
//                     )
//                 )
//             ),
//             '4000' => array(
//                 'z1' => '74.00',
//                 'z2' => '97.00',
//                 'z3' => '97.00',
//                 'z4' => '125.00',
//                 'z5' => '194.00',
//                 'z6' => '142.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4000' => array(
//                         'z1_addwgt' => '74.00',
//                         'z2_addwgt' => '97.00',
//                         'z3_addwgt' => '97.00',
//                         'z4_addwgt' => '125.00',
//                         'z5_addwgt' => '219.00',
//                         'z6_addwgt' => '160.00'
                        
//                     )
//                 )
//             ),
//             '4500' => array(
//                 'z1' => '81.00',
//                 'z2' => '107.00',
//                 'z3' => '107.00',
//                 'z4' => '139.00',
//                 'z5' => '244.00',
//                 'z6' => '178.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4500' => array(
//                         'z1_addwgt' => '81.00',
//                         'z2_addwgt' => '107.00',
//                         'z3_addwgt' => '107.00',
//                         'z4_addwgt' => '139.00',
//                         'z5_addwgt' => '244.00',
//                         'z6_addwgt' => '178.00'
                        
//                     )
//                 )
//             ),
//             '5000' => array(
//                 'z1' => '88.00',
//                 'z2' => '117.00',
//                 'z3' => '117.00',
//                 'z4' => '152.00',
//                 'z5' => '269.00',
//                 'z6' => '196.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '5000' => array(
//                         'z1_addwgt' => '88.00',
//                         'z2_addwgt' => '117.00',
//                         'z3_addwgt' => '117.00',
//                         'z4_addwgt' => '152.00',
//                         'z5_addwgt' => '269.00',
//                         'z6_addwgt' => '196.00'
                        
//                     )
//                 )
//             ),
//             '6000' => array(
//                 'z1' => '99.00',
//                 'z2' => '133.00',
//                 'z3' => '133.00',
//                 'z4' => '176.00',
//                 'z5' => '309.00',
//                 'z6' => '230.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '6000' => array(
//                         'z1_addwgt' => '88.00',
//                         'z2_addwgt' => '117.00',
//                         'z3_addwgt' => '117.00',
//                         'z4_addwgt' => '152.00',
//                         'z5_addwgt' => '269.00',
//                         'z6_addwgt' => '196.00'
                        
//                     )
//                 )
//             ),
//             '7000' => array(
//                 'z1' => '110.00',
//                 'z2' => '149.00',
//                 'z3' => '149.00',
//                 'z4' => '199.00',
//                 'z5' => '348.00',
//                 'z6' => '265.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '7000' => array(
//                         'z1_addwgt' => '110.00',
//                         'z2_addwgt' => '149.00',
//                         'z3_addwgt' => '149.00',
//                         'z4_addwgt' => '199.00',
//                         'z5_addwgt' => '348.00',
//                         'z6_addwgt' => '265.00'
                        
//                     )
//                 )
//             ),
//             '8000' => array(
//                 'z1' => '121.00',
//                 'z2' => '166.00',
//                 'z3' => '166.00',
//                 'z4' => '222.00',
//                 'z5' => '388.00',
//                 'z6' => '299.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '8000' => array(
//                         'z1_addwgt' => '121.00',
//                         'z2_addwgt' => '166.00',
//                         'z3_addwgt' => '166.00',
//                         'z4_addwgt' => '222.00',
//                         'z5_addwgt' => '388.00',
//                         'z6_addwgt' => '299.00'
                        
//                     )
//                 )
//             ),
//             '9000' => array(
//                 'z1' => '131.00',
//                 'z2' => '182.00',
//                 'z3' => '182.00',
//                 'z4' => '246.00',
//                 'z5' => '428.00',
//                 'z6' => '333.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '9000' => array(
//                         'z1_addwgt' => '131.00',
//                         'z2_addwgt' => '182.00',
//                         'z3_addwgt' => '182.00',
//                         'z4_addwgt' => '246.00',
//                         'z5_addwgt' => '428.00',
//                         'z6_addwgt' => '333.00'
                        
//                     )
//                 )
//             ),
//             '10000' => array(
//                 'z1' => '142.00',
//                 'z2' => '198.00',
//                 'z3' => '198.00',
//                 'z4' => '269.00',
//                 'z5' => '467.00',
//                 'z6' => '367.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '10000' => array(
//                         'z1_addwgt' => '142.00',
//                         'z2_addwgt' => '198.00',
//                         'z3_addwgt' => '198.00',
//                         'z4_addwgt' => '269.00',
//                         'z5_addwgt' => '467.00',
//                         'z6_addwgt' => '367.00'
                        
//                     )
//                 )
//             ),
//             '11000' => array(
//                 'z1' => '153.00',
//                 'z2' => '214.00',
//                 'z3' => '214.00',
//                 'z4' => '293.00',
//                 'z5' => '507.00',
//                 'z6' => '401.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '11000' => array(
//                         'z1_addwgt' => '153.00',
//                         'z2_addwgt' => '214.00',
//                         'z3_addwgt' => '214.00',
//                         'z4_addwgt' => '293.00',
//                         'z5_addwgt' => '507.00',
//                         'z6_addwgt' => '401.00'
                        
//                     )
//                 )
//             ),
//             '12000' => array(
//                 'z1' => '164.00',
//                 'z2' => '230.00',
//                 'z3' => '230.00',
//                 'z4' => '316.00',
//                 'z5' => '546.00',
//                 'z6' => '436.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '12000' => array(
//                         'z1_addwgt' => '164.00',
//                         'z2_addwgt' => '230.00',
//                         'z3_addwgt' => '230.00',
//                         'z4_addwgt' => '316.00',
//                         'z5_addwgt' => '546.00',
//                         'z6_addwgt' => '436.00'
                        
//                     )
//                 )
//             ),
//             '13000' => array(
//                 'z1' => '175.00',
//                 'z2' => '247.00',
//                 'z3' => '247.00',
//                 'z4' => '339.00',
//                 'z5' => '586.00',
//                 'z6' => '470.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '13000' => array(
//                         'z1_addwgt' => '175.00',
//                         'z2_addwgt' => '247.00',
//                         'z3_addwgt' => '247.00',
//                         'z4_addwgt' => '339.00',
//                         'z5_addwgt' => '586.00',
//                         'z6_addwgt' => '470.00'
                        
//                     )
//                 )
//             ),
//             '14000' => array(
//                 'z1' => '185.00',
//                 'z2' => '263.00',
//                 'z3' => '263.00',
//                 'z4' => '363.00',
//                 'z5' => '626.00',
//                 'z6' => '504.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '14000' => array(
//                         'z1_addwgt' => '185.00',
//                         'z2_addwgt' => '263.00',
//                         'z3_addwgt' => '263.00',
//                         'z4_addwgt' => '363.00',
//                         'z5_addwgt' => '626.00',
//                         'z6_addwgt' => '504.00'
                        
//                     )
//                 )
//             ),
//             '15000' => array(
//                 'z1' => '196.00',
//                 'z2' => '279.00',
//                 'z3' => '279.00',
//                 'z4' => '386.00',
//                 'z5' => '665.00',
//                 'z6' => '538.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '15000' => array(
//                         'z1_addwgt' => '196.00',
//                         'z2_addwgt' => '279.00',
//                         'z3_addwgt' => '279.00',
//                         'z4_addwgt' => '386.00',
//                         'z5_addwgt' => '665.00',
//                         'z6_addwgt' => '538.00'
                        
//                     )
//                 )
//             ),
//             '16000' => array(
//                 'z1' => '207.00',
//                 'z2' => '295.00',
//                 'z3' => '295.00',
//                 'z4' => '410.00',
//                 'z5' => '705.00',
//                 'z6' => '572.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '16000' => array(
//                         'z1_addwgt' => '207.00',
//                         'z2_addwgt' => '295.00',
//                         'z3_addwgt' => '295.00',
//                         'z4_addwgt' => '410.00',
//                         'z5_addwgt' => '705.00',
//                         'z6_addwgt' => '572.00'
                        
//                     )
//                 )
//             ),
//             '17000' => array(
//                 'z1' => '218.00',
//                 'z2' => '311.00',
//                 'z3' => '311.00',
//                 'z4' => '433.00',
//                 'z5' => '744.00',
//                 'z6' => '607.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '17000' => array(
//                         'z1_addwgt' => '218.00',
//                         'z2_addwgt' => '311.00',
//                         'z3_addwgt' => '311.00',
//                         'z4_addwgt' => '433.00',
//                         'z5_addwgt' => '744.00',
//                         'z6_addwgt' => '607.00'
                        
//                     )
//                 )
//             ),
//             '18000' => array(
//                 'z1' => '229.00',
//                 'z2' => '328.00',
//                 'z3' => '328.00',
//                 'z4' => '456.00',
//                 'z5' => '784.00',
//                 'z6' => '641.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '18000' => array(
//                         'z1_addwgt' => '229.00',
//                         'z2_addwgt' => '328.00',
//                         'z3_addwgt' => '328.00',
//                         'z4_addwgt' => '456.00',
//                         'z5_addwgt' => '784.00',
//                         'z6_addwgt' => '641.00'
                        
//                     )
//                 )
//             ),
//             '19000' => array(
//                 'z1' => '239.00',
//                 'z2' => '344.00',
//                 'z3' => '344.00',
//                 'z4' => '480.00',
//                 'z5' => '824.00',
//                 'z6' => '675.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '19000' => array(
//                         'z1_addwgt' => '239.00',
//                         'z2_addwgt' => '344.00',
//                         'z3_addwgt' => '344.00',
//                         'z4_addwgt' => '480.00',
//                         'z5_addwgt' => '824.00',
//                         'z6_addwgt' => '675.00'
                        
//                     )
//                 )
//             ),
//             '20000' => array(
//                 'z1' => '250.00',
//                 'z2' => '360.00',
//                 'z3' => '360.00',
//                 'z4' => '503.00',
//                 'z5' => '863.00',
//                 'z6' => '709.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '20000' => array(
//                         'z1_addwgt' => '250.00',
//                         'z2_addwgt' => '360.00',
//                         'z3_addwgt' => '360.00',
//                         'z4_addwgt' => '503.00',
//                         'z5_addwgt' => '863.00',
//                         'z6_addwgt' => '709.00'
                        
//                     )
//                 )
//             ),
            
//         ),
//     );
    
//      $config['cargo_pricing_plans']['air'] = array(
//         '500' => array(
//             'z1' => '26.00',
//             'z2' => '31.00',
//             'z3' => '31.00',
//             'z4' => '46.00',
//             'z5' => '64.00',
//             'z6' => '54.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '500' => array(
//                     'z1_addwgt' => '26.00',
//                     'z2_addwgt' => '31.00',
//                     'z3_addwgt' => '31.00',
//                     'z4_addwgt' => '46.00',
//                     'z5_addwgt' => '64.00',
//                     'z6_addwgt' => '54.00'      
//                 )
//             )
//         ),
//         '750' => array(
//             'z1' => '30.00',
//             'z2' => '35.00',
//             'z3' => '35.00',
//             'z4' => '55.00',
//             'z5' => '77.00',
//             'z6' => '67.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '750' => array(
//                     'z1_addwgt' => '30.00',
//                     'z2_addwgt' => '35.00',
//                     'z3_addwgt' => '35.00',
//                     'z4_addwgt' => '55.00',
//                     'z5_addwgt' => '77.00',
//                     'z6_addwgt' => '67.00'      
//                 )
//             )
//         ),
//         '1000' => array(
//             'z1' => '34.00',
//             'z2' => '42.00',
//             'z3' => '42.00',
//             'z4' => '78.00',
//             'z5' => '105.00',
//             'z6' => '88.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'      
//                 )
//             )
//         ),
//         '1500' => array(
//             'z1' => '42.00',
//             'z2' => '53.00',
//             'z3' => '53.00',
//             'z4' => '110.00',
//             'z5' => '146.00',
//             'z6' => '122.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1500' => array(
//                     'z1_addwgt' => '42.00',
//                     'z2_addwgt' => '53.00',
//                     'z3_addwgt' => '53.00',
//                     'z4_addwgt' => '110.00',
//                     'z5_addwgt' => '146.00',
//                     'z6_addwgt' => '122.00'      
//                 )
//             )
//         ),
//         '2000' => array(
//             'z1' => '50.00',
//             'z2' => '64.00',
//             'z3' => '64.00',
//             'z4' => '142.00',
//             'z5' => '187.00',
//             'z6' => '156.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2000' => array(
//                     'z1_addwgt' => '50.00',
//                     'z2_addwgt' => '64.00',
//                     'z3_addwgt' => '64.00',
//                     'z4_addwgt' => '142.00',
//                     'z5_addwgt' => '187.00',
//                     'z6_addwgt' => '156.00'      
//                 )
//             )
//         ),
//         '2500' => array(
//             'z1' => '58.00',
//             'z2' => '75.00',
//             'z3' => '75.00',
//             'z4' => '174.00',
//             'z5' => '228.00',
//             'z6' => '190.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2500' => array(
//                     'z1_addwgt' => '58.00',
//                     'z2_addwgt' => '75.00',
//                     'z3_addwgt' => '75.00',
//                     'z4_addwgt' => '174.00',
//                     'z5_addwgt' => '228.00',
//                     'z6_addwgt' => '190.00'      
//                 )
//             )
//         ),
//         '3000' => array(
//             'z1' => '66.00',
//             'z2' => '86.00',
//             'z3' => '86.00',
//             'z4' => '206.00',
//             'z5' => '269.00',
//             'z6' => '224.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3000' => array(
//                     'z1_addwgt' => '66.00',
//                     'z2_addwgt' => '86.00',
//                     'z3_addwgt' => '86.00',
//                     'z4_addwgt' => '206.00',
//                     'z5_addwgt' => '269.00',
//                     'z6_addwgt' => '224.00'      
//                 )
//             )
//         ),
//         '3500' => array(
//             'z1' => '74.00',
//             'z2' => '97.00',
//             'z3' => '97.00',
//             'z4' => '238.00',
//             'z5' => '310.00',
//             'z6' => '258.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3500' => array(
//                     'z1_addwgt' => '74.00',
//                     'z2_addwgt' => '97.00',
//                     'z3_addwgt' => '97.00',
//                     'z4_addwgt' => '238.00',
//                     'z5_addwgt' => '310.00',
//                     'z6_addwgt' => '258.00'      
//                 )
//             )
//         ),
//         '4000' => array(
//             'z1' => '82.00',
//             'z2' => '108.00',
//             'z3' => '108.00',
//             'z4' => '270.00',
//             'z5' => '351.00',
//             'z6' => '292.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4000' => array(
//                     'z1_addwgt' => '82.00',
//                     'z2_addwgt' => '108.00',
//                     'z3_addwgt' => '108.00',
//                     'z4_addwgt' => '270.00',
//                     'z5_addwgt' => '351.00',
//                     'z6_addwgt' => '292.00'      
//                 )
//             )
//         ),
//         '4500' => array(
//             'z1' => '90.00',
//             'z2' => '119.00',
//             'z3' => '119.00',
//             'z4' => '302.00',
//             'z5' => '392.00',
//             'z6' => '326.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4500' => array(
//                     'z1_addwgt' => '90.00',
//                     'z2_addwgt' => '119.00',
//                     'z3_addwgt' => '119.00',
//                     'z4_addwgt' => '302.00',
//                     'z5_addwgt' => '392.00',
//                     'z6_addwgt' => '326.00'      
//                 )
//             )
//         ),
//         '5000' => array(
//             'z1' => '98.00',
//             'z2' => '130.00',
//             'z3' => '130.00',
//             'z4' => '334.00',
//             'z5' => '433.00',
//             'z6' => '360.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '5000' => array(
//                     'z1_addwgt' => '98.00',
//                     'z2_addwgt' => '130.00',
//                     'z3_addwgt' => '130.00',
//                     'z4_addwgt' => '334.00',
//                     'z5_addwgt' => '433.00',
//                     'z6_addwgt' => '360.00'      
//                 )
//             )
//         ),
//     );
    
//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['air'][$i*1000] = array(
//             'z1' => number_format('98' + ($i - '5') * '12.00', 2),
//             'z2' => number_format('130' + ($i - '5') * '18.00', 2),
//             'z3' => number_format('130' + ($i - '5') * '18.00', 2),
//             'z4' => number_format('334' + ($i - '5') * '59.00', 2),
//             'z5' => number_format('433' + ($i - '5') * '76.00', 2),
//             'z6' => number_format('360' + ($i - '5') * '68.00', 2),
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'              
//                 )
//             )
//         );
//     }
// }else if(!empty($this->CI->session->userdata('user_info')->user_id)  && ($this->CI->session->userdata('user_info')->user_id == '68391')){

//     $config['cargo_pricing_plans'] = array(
//         'surface' => array(
//             '500' => array(
//                 'z1' => '21.00',
//                 'z2' => '25.00',
//                 'z3' => '25.00',
//                 'z4' => '27.20',
//                 'z5' => '38.00',
//                 'z6' => '30.40',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '500' => array(
//                         'z1_addwgt' => '21.00',
//                         'z2_addwgt' => '25.00',
//                         'z3_addwgt' => '25.00',
//                         'z4_addwgt' => '27.20',
//                         'z5_addwgt' => '38.00',
//                         'z6_addwgt' => '30.40'
//                     )
//                 )
//             ),
//             '750' => array(
//                 'z1' => '28.00',
//                 'z2' => '34.00',
//                 'z3' => '34.00',
//                 'z4' => '39.00',
//                 'z5' => '61.00',
//                 'z6' => '46.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '750' => array(
//                         'z1_addwgt' => '28.00',
//                         'z2_addwgt' => '34.00',
//                         'z3_addwgt' => '34.00',
//                         'z4_addwgt' => '39.00',
//                         'z5_addwgt' => '61.00',
//                         'z6_addwgt' => '46.00'
//                     )
//                 )
//             ),
//             '1000' => array(
//                 'z1' => '28.00',
//                 'z2' => '34.00',
//                 'z3' => '34.00',
//                 'z4' => '39.00',
//                 'z5' => '61.00',
//                 'z6' => '46.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1000' => array(
//                         'z1_addwgt' => '28.00',
//                         'z2_addwgt' => '34.00',
//                         'z3_addwgt' => '34.00',
//                         'z4_addwgt' => '39.00',
//                         'z5_addwgt' => '61.00',
//                         'z6_addwgt' => '46.00'
                        
//                     )
//                 )
//             ),
//             '1500' => array(
//                 'z1' => '35.00',
//                 'z2' => '43.00',
//                 'z3' => '43.00',
//                 'z4' => '51.00',
//                 'z5' => '84.00',
//                 'z6' => '62.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1500' => array(
//                         'z1_addwgt' => '35.00',
//                         'z2_addwgt' => '43.00',
//                         'z3_addwgt' => '43.00',
//                         'z4_addwgt' => '51.00',
//                         'z5_addwgt' => '84.00',
//                         'z6_addwgt' => '62.00'
                        
//                     )
//                 )
//             ),
//             '2000' => array(
//                 'z1' => '42.00',
//                 'z2' => '52.00',
//                 'z3' => '52.00',
//                 'z4' => '63.00',
//                 'z5' => '107.00',
//                 'z6' => '78.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2000' => array(
//                         'z1_addwgt' => '42.00',
//                         'z2_addwgt' => '52.00',
//                         'z3_addwgt' => '52.00',
//                         'z4_addwgt' => '63.00',
//                         'z5_addwgt' => '107.00',
//                         'z6_addwgt' => '78.00'
//                     )
//                 )
//             ),
//             '2500' => array(
//                 'z1' => '49.00',
//                 'z2' => '61.00',
//                 'z3' => '61.00',
//                 'z4' => '75.00',
//                 'z5' => '130.00',
//                 'z6' => '94.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2500' => array(
//                         'z1_addwgt' => '49.00',
//                         'z2_addwgt' => '61.00',
//                         'z3_addwgt' => '61.00',
//                         'z4_addwgt' => '75.00',
//                         'z5_addwgt' => '130.00',
//                         'z6_addwgt' => '94.00'
                        
//                     )
//                 )
//             ),
//             '3000' => array(
//                 'z1' => '56.00',
//                 'z2' => '70.00',
//                 'z3' => '70.00',
//                 'z4' => '87.00',
//                 'z5' => '153.00',
//                 'z6' => '110.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3000' => array(
//                         'z1_addwgt' => '56.00',
//                         'z2_addwgt' => '70.00',
//                         'z3_addwgt' => '70.00',
//                         'z4_addwgt' => '87.00',
//                         'z5_addwgt' => '153.00',
//                         'z6_addwgt' => '110.00'
                        
//                     )
//                 )
//             ),
//             '3500' => array(
//                 'z1' => '63.00',
//                 'z2' => '79.00',
//                 'z3' => '79.00',
//                 'z4' => '99.00',
//                 'z5' => '176.00',
//                 'z6' => '126.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3500' => array(
//                         'z1_addwgt' => '63.00',
//                         'z2_addwgt' => '79.00',
//                         'z3_addwgt' => '79.00',
//                         'z4_addwgt' => '99.00',
//                         'z5_addwgt' => '176.00',
//                         'z6_addwgt' => '126.00'
                        
//                     )
//                 )
//             ),
//             '4000' => array(
//                 'z1' => '70.00',
//                 'z2' => '88.00',
//                 'z3' => '88.00',
//                 'z4' => '111.00',
//                 'z5' => '199.00',
//                 'z6' => '142.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4000' => array(
//                         'z1_addwgt' => '70.00',
//                         'z2_addwgt' => '88.00',
//                         'z3_addwgt' => '88.00',
//                         'z4_addwgt' => '111.00',
//                         'z5_addwgt' => '199.00',
//                         'z6_addwgt' => '142.00'
                        
//                     )
//                 )
//             ),
//             '4500' => array(
//                 'z1' => '77.00',
//                 'z2' => '97.00',
//                 'z3' => '97.00',
//                 'z4' => '123.00',
//                 'z5' => '222.00',
//                 'z6' => '158.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4500' => array(
//                         'z1_addwgt' => '77.00',
//                         'z2_addwgt' => '97.00',
//                         'z3_addwgt' => '97.00',
//                         'z4_addwgt' => '123.00',
//                         'z5_addwgt' => '222.00',
//                         'z6_addwgt' => '158.00'
                        
//                     )
//                 )
//             ),
//             '5000' => array(
//                 'z1' => '84.00',
//                 'z2' => '106.00',
//                 'z3' => '106.00',
//                 'z4' => '135.00',
//                 'z5' => '245.00',
//                 'z6' => '174.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '5000' => array(
//                         'z1_addwgt' => '84.00',
//                         'z2_addwgt' => '106.00',
//                         'z3_addwgt' => '106.00',
//                         'z4_addwgt' => '135.00',
//                         'z5_addwgt' => '245.00',
//                         'z6_addwgt' => '174.00'
                        
//                     )
//                 )
//             ),
//         ),
//     );
    
//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['surface'][$i*1000] = array(
//             'z1' => number_format('84.00' + ($i - '5') * '10.00', 2),
//             'z2' => number_format('106.00' + ($i - '5') * '15.00', 2),
//             'z3' => number_format('106.00' + ($i - '5') * '15.00', 2),
//             'z4' => number_format('135.00' + ($i - '5') * '21.00', 2),
//             'z5' => number_format('245.00' + ($i - '5') * '35.00', 2),
//             'z6' => number_format('174.00' + ($i - '5') * '31.00', 2),
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '28.00',
//                     'z2_addwgt' => '34.00',
//                     'z3_addwgt' => '34.00',
//                     'z4_addwgt' => '39.00',
//                     'z5_addwgt' => '61.00',
//                     'z6_addwgt' => '46.00'
//                 )
//             )
//         );
//     }

//     $config['cargo_pricing_plans']['air'] = array(
//         '500' => array(
//             'z1' => '26.00',
//             'z2' => '31.00',
//             'z3' => '31.00',
//             'z4' => '46.00',
//             'z5' => '64.00',
//             'z6' => '54.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '500' => array(
//                     'z1_addwgt' => '26.00',
//                     'z2_addwgt' => '31.00',
//                     'z3_addwgt' => '31.00',
//                     'z4_addwgt' => '46.00',
//                     'z5_addwgt' => '64.00',
//                     'z6_addwgt' => '54.00'      
//                 )
//             )
//         ),
//         '750' => array(
//             'z1' => '30.00',
//             'z2' => '35.00',
//             'z3' => '35.00',
//             'z4' => '55.00',
//             'z5' => '77.00',
//             'z6' => '67.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '750' => array(
//                     'z1_addwgt' => '30.00',
//                     'z2_addwgt' => '35.00',
//                     'z3_addwgt' => '35.00',
//                     'z4_addwgt' => '55.00',
//                     'z5_addwgt' => '77.00',
//                     'z6_addwgt' => '67.00'      
//                 )
//             )
//         ),
//         '1000' => array(
//             'z1' => '34.00',
//             'z2' => '42.00',
//             'z3' => '42.00',
//             'z4' => '78.00',
//             'z5' => '105.00',
//             'z6' => '88.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'      
//                 )
//             )
//         ),
//         '1500' => array(
//             'z1' => '42.00',
//             'z2' => '53.00',
//             'z3' => '53.00',
//             'z4' => '110.00',
//             'z5' => '146.00',
//             'z6' => '122.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1500' => array(
//                     'z1_addwgt' => '42.00',
//                     'z2_addwgt' => '53.00',
//                     'z3_addwgt' => '53.00',
//                     'z4_addwgt' => '110.00',
//                     'z5_addwgt' => '146.00',
//                     'z6_addwgt' => '122.00'      
//                 )
//             )
//         ),
//         '2000' => array(
//             'z1' => '50.00',
//             'z2' => '64.00',
//             'z3' => '64.00',
//             'z4' => '142.00',
//             'z5' => '187.00',
//             'z6' => '156.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2000' => array(
//                     'z1_addwgt' => '50.00',
//                     'z2_addwgt' => '64.00',
//                     'z3_addwgt' => '64.00',
//                     'z4_addwgt' => '142.00',
//                     'z5_addwgt' => '187.00',
//                     'z6_addwgt' => '156.00'      
//                 )
//             )
//         ),
//         '2500' => array(
//             'z1' => '58.00',
//             'z2' => '75.00',
//             'z3' => '75.00',
//             'z4' => '174.00',
//             'z5' => '228.00',
//             'z6' => '190.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2500' => array(
//                     'z1_addwgt' => '58.00',
//                     'z2_addwgt' => '75.00',
//                     'z3_addwgt' => '75.00',
//                     'z4_addwgt' => '174.00',
//                     'z5_addwgt' => '228.00',
//                     'z6_addwgt' => '190.00'      
//                 )
//             )
//         ),
//         '3000' => array(
//             'z1' => '66.00',
//             'z2' => '86.00',
//             'z3' => '86.00',
//             'z4' => '206.00',
//             'z5' => '269.00',
//             'z6' => '224.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3000' => array(
//                     'z1_addwgt' => '66.00',
//                     'z2_addwgt' => '86.00',
//                     'z3_addwgt' => '86.00',
//                     'z4_addwgt' => '206.00',
//                     'z5_addwgt' => '269.00',
//                     'z6_addwgt' => '224.00'      
//                 )
//             )
//         ),
//         '3500' => array(
//             'z1' => '74.00',
//             'z2' => '97.00',
//             'z3' => '97.00',
//             'z4' => '238.00',
//             'z5' => '310.00',
//             'z6' => '258.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3500' => array(
//                     'z1_addwgt' => '74.00',
//                     'z2_addwgt' => '97.00',
//                     'z3_addwgt' => '97.00',
//                     'z4_addwgt' => '238.00',
//                     'z5_addwgt' => '310.00',
//                     'z6_addwgt' => '258.00'      
//                 )
//             )
//         ),
//         '4000' => array(
//             'z1' => '82.00',
//             'z2' => '108.00',
//             'z3' => '108.00',
//             'z4' => '270.00',
//             'z5' => '351.00',
//             'z6' => '292.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4000' => array(
//                     'z1_addwgt' => '82.00',
//                     'z2_addwgt' => '108.00',
//                     'z3_addwgt' => '108.00',
//                     'z4_addwgt' => '270.00',
//                     'z5_addwgt' => '351.00',
//                     'z6_addwgt' => '292.00'      
//                 )
//             )
//         ),
//         '4500' => array(
//             'z1' => '90.00',
//             'z2' => '119.00',
//             'z3' => '119.00',
//             'z4' => '302.00',
//             'z5' => '392.00',
//             'z6' => '326.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4500' => array(
//                     'z1_addwgt' => '90.00',
//                     'z2_addwgt' => '119.00',
//                     'z3_addwgt' => '119.00',
//                     'z4_addwgt' => '302.00',
//                     'z5_addwgt' => '392.00',
//                     'z6_addwgt' => '326.00'      
//                 )
//             )
//         ),
//         '5000' => array(
//             'z1' => '98.00',
//             'z2' => '130.00',
//             'z3' => '130.00',
//             'z4' => '334.00',
//             'z5' => '433.00',
//             'z6' => '360.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '5000' => array(
//                     'z1_addwgt' => '98.00',
//                     'z2_addwgt' => '130.00',
//                     'z3_addwgt' => '130.00',
//                     'z4_addwgt' => '334.00',
//                     'z5_addwgt' => '433.00',
//                     'z6_addwgt' => '360.00'      
//                 )
//             )
//         ),
//     );
    
//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['air'][$i*1000] = array(
//             'z1' => number_format('98' + ($i - '5') * '12.00', 2),
//             'z2' => number_format('130' + ($i - '5') * '18.00', 2),
//             'z3' => number_format('130' + ($i - '5') * '18.00', 2),
//             'z4' => number_format('334' + ($i - '5') * '59.00', 2),
//             'z5' => number_format('433' + ($i - '5') * '76.00', 2),
//             'z6' => number_format('360' + ($i - '5') * '68.00', 2),
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'              
//                 )
//             )
//         );
//     }
   
// }else{

//     $config['cargo_pricing_plans'] = array(
//         'surface' => array(
//             '500' => array(
//                 'z1' => '26.00',
//                 'z2' => '31.00',
//                 'z3' => '31.00',
//                 'z4' => '34.00',
//                 'z5' => '47.00',
//                 'z6' => '38.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '500' => array(
//                         'z1_addwgt' => '26.00',
//                         'z2_addwgt' => '31.00',
//                         'z3_addwgt' => '31.00',
//                         'z4_addwgt' => '34.00',
//                         'z5_addwgt' => '47.00',
//                         'z6_addwgt' => '38.00'
//                     )
//                 )
//             ),
//             '750' => array(
//                 'z1' => '30.00',
//                 'z2' => '35.00',
//                 'z3' => '35.00',
//                 'z4' => '41.00',
//                 'z5' => '55.00',
//                 'z6' => '45.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '750' => array(
//                         'z1_addwgt' => '30.00',
//                         'z2_addwgt' => '35.00',
//                         'z3_addwgt' => '35.00',
//                         'z4_addwgt' => '41.00',
//                         'z5_addwgt' => '55.00',
//                         'z6_addwgt' => '45.00'
//                     )
//                 )
//             ),
//             '1000' => array(
//                 'z1' => '34.00',
//                 'z2' => '42.00',
//                 'z3' => '42.00',
//                 'z4' => '49.00',
//                 'z5' => '75.00',
//                 'z6' => '58.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1000' => array(
//                         'z1_addwgt' => '34.00',
//                         'z2_addwgt' => '42.00',
//                         'z3_addwgt' => '42.00',
//                         'z4_addwgt' => '49.00',
//                         'z5_addwgt' => '75.00',
//                         'z6_addwgt' => '58.00'
                        
//                     )
//                 )
//             ),
//             '1500' => array(
//                 'z1' => '42.00',
//                 'z2' => '53.00',
//                 'z3' => '53.00',
//                 'z4' => '64.00',
//                 'z5' => '103.00',
//                 'z6' => '78.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '1500' => array(
//                         'z1_addwgt' => '42.00',
//                         'z2_addwgt' => '53.00',
//                         'z3_addwgt' => '53.00',
//                         'z4_addwgt' => '64.00',
//                         'z5_addwgt' => '103.00',
//                         'z6_addwgt' => '78.00'
                        
//                     )
//                 )
//             ),
//             '2000' => array(
//                 'z1' => '50.00',
//                 'z2' => '64.00',
//                 'z3' => '64.00',
//                 'z4' => '79.00',
//                 'z5' => '131.00',
//                 'z6' => '98.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2000' => array(
//                         'z1_addwgt' => '50.00',
//                         'z2_addwgt' => '64.00',
//                         'z3_addwgt' => '64.00',
//                         'z4_addwgt' => '79.00',
//                         'z5_addwgt' => '131.00',
//                         'z6_addwgt' => '98.00'
//                     )
//                 )
//             ),
//             '2500' => array(
//                 'z1' => '58.00',
//                 'z2' => '75.00',
//                 'z3' => '75.00',
//                 'z4' => '94.00',
//                 'z5' => '159.00',
//                 'z6' => '118.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '2500' => array(
//                         'z1_addwgt' => '58.00',
//                         'z2_addwgt' => '75.00',
//                         'z3_addwgt' => '75.00',
//                         'z4_addwgt' => '94.00',
//                         'z5_addwgt' => '159.00',
//                         'z6_addwgt' => '118.00'
                        
//                     )
//                 )
//             ),
//             '3000' => array(
//                 'z1' => '66.00',
//                 'z2' => '86.00',
//                 'z3' => '86.00',
//                 'z4' => '109.00',
//                 'z5' => '187.00',
//                 'z6' => '138.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3000' => array(
//                         'z1_addwgt' => '66.00',
//                         'z2_addwgt' => '86.00',
//                         'z3_addwgt' => '86.00',
//                         'z4_addwgt' => '109.00',
//                         'z5_addwgt' => '187.00',
//                         'z6_addwgt' => '138.00'
                        
//                     )
//                 )
//             ),
//             '3500' => array(
//                 'z1' => '74.00',
//                 'z2' => '97.00',
//                 'z3' => '97.00',
//                 'z4' => '124.00',
//                 'z5' => '215.00',
//                 'z6' => '158.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '3500' => array(
//                         'z1_addwgt' => '74.00',
//                         'z2_addwgt' => '97.00',
//                         'z3_addwgt' => '97.00',
//                         'z4_addwgt' => '124.00',
//                         'z5_addwgt' => '215.00',
//                         'z6_addwgt' => '158.00'
                        
//                     )
//                 )
//             ),
//             '4000' => array(
//                 'z1' => '82.00',
//                 'z2' => '108.00',
//                 'z3' => '108.00',
//                 'z4' => '139.00',
//                 'z5' => '243.00',
//                 'z6' => '178.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4000' => array(
//                         'z1_addwgt' => '82.00',
//                         'z2_addwgt' => '108.00',
//                         'z3_addwgt' => '108.00',
//                         'z4_addwgt' => '139.00',
//                         'z5_addwgt' => '243.00',
//                         'z6_addwgt' => '178.00'
                        
//                     )
//                 )
//             ),
//             '4500' => array(
//                 'z1' => '90.00',
//                 'z2' => '119.00',
//                 'z3' => '119.00',
//                 'z4' => '154.00',
//                 'z5' => '271.00',
//                 'z6' => '198.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '4500' => array(
//                         'z1_addwgt' => '90.00',
//                         'z2_addwgt' => '119.00',
//                         'z3_addwgt' => '119.00',
//                         'z4_addwgt' => '154.00',
//                         'z5_addwgt' => '271.00',
//                         'z6_addwgt' => '198.00'
                        
//                     )
//                 )
//             ),
//             '5000' => array(
//                 'z1' => '98.00',
//                 'z2' => '130.00',
//                 'z3' => '130.00',
//                 'z4' => '169.00',
//                 'z5' => '299.00',
//                 'z6' => '218.00',
//                 'min_cod' => '25.00', //min cod charges
//                 'cod_charges' => '1.3', //cod percentage charges
//                 'addwgt' => array(
//                     '5000' => array(
//                         'z1_addwgt' => '98.00',
//                         'z2_addwgt' => '130.00',
//                         'z3_addwgt' => '130.00',
//                         'z4_addwgt' => '169.00',
//                         'z5_addwgt' => '299.00',
//                         'z6_addwgt' => '218.00'
                        
//                     )
//                 )
//             ),
//         ),
//     );
    
//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['surface'][$i*1000] = array(
//             'z1' => number_format('98' + ($i - '5') * '12.00', 2),
//             'z2' => number_format('130' + ($i - '5') * '18.00', 2),
//             'z3' => number_format('130' + ($i - '5') * '18.00', 2),
//             'z4' => number_format('169' + ($i - '5') * '26.00', 2),
//             'z5' => number_format('299' + ($i - '5') * '44.00', 2),
//             'z6' => number_format('218' + ($i - '5') * '38.00', 2),
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '49.00', 
//                     'z5_addwgt' => '75.00',
//                     'z6_addwgt' => '58.00'
//                 )
//             )
//         );
//     }
    
//     $config['cargo_pricing_plans']['air'] = array(
//         '500' => array(
//             'z1' => '26.00',
//             'z2' => '31.00',
//             'z3' => '31.00',
//             'z4' => '46.00',
//             'z5' => '64.00',
//             'z6' => '54.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '500' => array(
//                     'z1_addwgt' => '26.00',
//                     'z2_addwgt' => '31.00',
//                     'z3_addwgt' => '31.00',
//                     'z4_addwgt' => '46.00',
//                     'z5_addwgt' => '64.00',
//                     'z6_addwgt' => '54.00'      
//                 )
//             )
//         ),
//         '750' => array(
//             'z1' => '30.00',
//             'z2' => '35.00',
//             'z3' => '35.00',
//             'z4' => '55.00',
//             'z5' => '77.00',
//             'z6' => '67.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '750' => array(
//                     'z1_addwgt' => '30.00',
//                     'z2_addwgt' => '35.00',
//                     'z3_addwgt' => '35.00',
//                     'z4_addwgt' => '55.00',
//                     'z5_addwgt' => '77.00',
//                     'z6_addwgt' => '67.00'      
//                 )
//             )
//         ),
//         '1000' => array(
//             'z1' => '34.00',
//             'z2' => '42.00',
//             'z3' => '42.00',
//             'z4' => '78.00',
//             'z5' => '105.00',
//             'z6' => '88.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'      
//                 )
//             )
//         ),
//         '1500' => array(
//             'z1' => '42.00',
//             'z2' => '53.00',
//             'z3' => '53.00',
//             'z4' => '110.00',
//             'z5' => '146.00',
//             'z6' => '122.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1500' => array(
//                     'z1_addwgt' => '42.00',
//                     'z2_addwgt' => '53.00',
//                     'z3_addwgt' => '53.00',
//                     'z4_addwgt' => '110.00',
//                     'z5_addwgt' => '146.00',
//                     'z6_addwgt' => '122.00'      
//                 )
//             )
//         ),
//         '2000' => array(
//             'z1' => '50.00',
//             'z2' => '64.00',
//             'z3' => '64.00',
//             'z4' => '142.00',
//             'z5' => '187.00',
//             'z6' => '156.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2000' => array(
//                     'z1_addwgt' => '50.00',
//                     'z2_addwgt' => '64.00',
//                     'z3_addwgt' => '64.00',
//                     'z4_addwgt' => '142.00',
//                     'z5_addwgt' => '187.00',
//                     'z6_addwgt' => '156.00'      
//                 )
//             )
//         ),
//         '2500' => array(
//             'z1' => '58.00',
//             'z2' => '75.00',
//             'z3' => '75.00',
//             'z4' => '174.00',
//             'z5' => '228.00',
//             'z6' => '190.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '2500' => array(
//                     'z1_addwgt' => '58.00',
//                     'z2_addwgt' => '75.00',
//                     'z3_addwgt' => '75.00',
//                     'z4_addwgt' => '174.00',
//                     'z5_addwgt' => '228.00',
//                     'z6_addwgt' => '190.00'      
//                 )
//             )
//         ),
//         '3000' => array(
//             'z1' => '66.00',
//             'z2' => '86.00',
//             'z3' => '86.00',
//             'z4' => '206.00',
//             'z5' => '269.00',
//             'z6' => '224.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3000' => array(
//                     'z1_addwgt' => '66.00',
//                     'z2_addwgt' => '86.00',
//                     'z3_addwgt' => '86.00',
//                     'z4_addwgt' => '206.00',
//                     'z5_addwgt' => '269.00',
//                     'z6_addwgt' => '224.00'      
//                 )
//             )
//         ),
//         '3500' => array(
//             'z1' => '74.00',
//             'z2' => '97.00',
//             'z3' => '97.00',
//             'z4' => '238.00',
//             'z5' => '310.00',
//             'z6' => '258.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '3500' => array(
//                     'z1_addwgt' => '74.00',
//                     'z2_addwgt' => '97.00',
//                     'z3_addwgt' => '97.00',
//                     'z4_addwgt' => '238.00',
//                     'z5_addwgt' => '310.00',
//                     'z6_addwgt' => '258.00'      
//                 )
//             )
//         ),
//         '4000' => array(
//             'z1' => '82.00',
//             'z2' => '108.00',
//             'z3' => '108.00',
//             'z4' => '270.00',
//             'z5' => '351.00',
//             'z6' => '292.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4000' => array(
//                     'z1_addwgt' => '82.00',
//                     'z2_addwgt' => '108.00',
//                     'z3_addwgt' => '108.00',
//                     'z4_addwgt' => '270.00',
//                     'z5_addwgt' => '351.00',
//                     'z6_addwgt' => '292.00'      
//                 )
//             )
//         ),
//         '4500' => array(
//             'z1' => '90.00',
//             'z2' => '119.00',
//             'z3' => '119.00',
//             'z4' => '302.00',
//             'z5' => '392.00',
//             'z6' => '326.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '4500' => array(
//                     'z1_addwgt' => '90.00',
//                     'z2_addwgt' => '119.00',
//                     'z3_addwgt' => '119.00',
//                     'z4_addwgt' => '302.00',
//                     'z5_addwgt' => '392.00',
//                     'z6_addwgt' => '326.00'      
//                 )
//             )
//         ),
//         '5000' => array(
//             'z1' => '98.00',
//             'z2' => '130.00',
//             'z3' => '130.00',
//             'z4' => '334.00',
//             'z5' => '433.00',
//             'z6' => '360.00',       
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '5000' => array(
//                     'z1_addwgt' => '98.00',
//                     'z2_addwgt' => '130.00',
//                     'z3_addwgt' => '130.00',
//                     'z4_addwgt' => '334.00',
//                     'z5_addwgt' => '433.00',
//                     'z6_addwgt' => '360.00'      
//                 )
//             )
//         ),
//     );
    
//     for ($i=6; $i<=20; $i++) {
//         $config['cargo_pricing_plans']['air'][$i*1000] = array(
//             'z1' => number_format('98' + ($i - '5') * '12.00', 2),
//             'z2' => number_format('130' + ($i - '5') * '18.00', 2),
//             'z3' => number_format('130' + ($i - '5') * '18.00', 2),
//             'z4' => number_format('334' + ($i - '5') * '59.00', 2),
//             'z5' => number_format('433' + ($i - '5') * '76.00', 2),
//             'z6' => number_format('360' + ($i - '5') * '68.00', 2),
//             'min_cod' => '25.00', //min cod charges
//             'cod_charges' => '1.3', //cod percentage charges
//             'addwgt' => array(
//                 '1000' => array(
//                     'z1_addwgt' => '34.00',
//                     'z2_addwgt' => '42.00',
//                     'z3_addwgt' => '42.00',
//                     'z4_addwgt' => '78.00',
//                     'z5_addwgt' => '105.00',
//                     'z6_addwgt' => '88.00'              
//                 )
//             )
//         );
//     }

    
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


$config['extra_weight_more_20KG'] = array(
    'surface' => array(
        'price' => array(
            'z1' => '12',
            'z2' => '18',
            'z3' => '18',
            'z4' => '26',
            'z5' => '44',
            'z6' => '38',
            
        )
    ),
    'air' => array(
        'price' => array(
            'z1' => '12',
            'z2' => '18',
            'z3' => '18',
            'z4' => '26',
            'z5' => '44',
            'z6' => '38',
            
        )
    )
);

$config['cargo_hsn_code'] = array(23091000,71179090,71171100,7113,61071100,61051020,23099090,49011010,12075010,12099990,4901,49030010,96031000,14049090,4014);