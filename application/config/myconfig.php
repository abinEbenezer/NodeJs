<?php

defined('BASEPATH') or exit('No direct script access allowed');

$config['jwt_key'] = getenv('jwt_key');


$config['weight_dispute_time_limit'] = 60 * 60 * 24 * 7; //10 days
//email configuration


$config['instant_kyc_key'] = getenv('instant_kyc_key');

//appointment charges use in CargoPrice

$config['appointment_charges'] = 0;

//live keys
$config['razorpay_key'] = getenv('razorpay_key');
$config['razorpay_secret'] = getenv('razorpay_secret');
$config['razorpay_webhook_secret'] = getenv('razorpay_webhook_secret');
$config['razorpay_account_no'] = '';


$config['payu_merchant_key'] = getenv('payu_merchant_key');
$config['payu_salt'] = getenv('payu_salt');
$config['payu_url'] =getenv('payu_url');
$config['payment_ms_endpoint'] = getenv('payment_ms_endpoint');

$config['msg91_api_key'] = getenv('msg91_api_key');


//smtp details

$config['protocol'] = 'smtp';
$config['smtp_host'] = getenv('smtp_host');
$config['smtp_port'] = getenv('smtp_port');
$config['smtp_user'] = getenv('smtp_user');
$config['smtp_pass'] = getenv('smtp_pass');
$config['from_email'] =getenv('smtp_from_email');
$config['from_name'] = getenv('smtp_from_name');



$config['permissions'] = array(
    'orders',
    'shipments',
    'cargo_orders',
    'cargo_shipments',
    'franchies_shipments',
    'ndr',
    'billing',
    'tools',
    'apps',
    'settings',
    'employees',
    'reports',
    'refers',
    'abandoned_checkouts',
    'escalations',
    'fba_franchise_dashboard',
    'fba_reports'
);


$config['aws_access_key'] =  getenv('aws_access_key');
$config['aws_secret_key'] =  getenv('aws_secret_key');
$config['aws_bucket_name'] = getenv('bucket_name');


$config['courier_holiday_list'] = array(
    '2020-03-10',
    '2020-10-02'
);

$config['seller_report_send_to_email'] = array(
    'vikalps@nimbuspost.com',
    'ankit.b@nimbuspost.com',
);


$config['seller_report_send_cc_email'] = array(
    // 'vikalps@nimbuspost.com',
    // 'amitk@nimbuspost.com',
    // 'ankit.b@nimbuspost.com'
);

$config['Cargo_pincode_access_Userid'] = array(
    '2',
    // '1',
);


$config['shipment_in_transit_status'] = array(
    'in transit',
    'out for delivery',
    'exception'
);

$config['shipment_closed_status'] = array(
    'delivered',
    'lost',
    'damaged',
    'rto'
);


$config['exotel_api_key'] = '';
$config['exotel_api_token'] = '';
$config['exotel_api_sid'] = '';
$config['exotel_callerid'] = '';
$config['exotel_admin_callerid'] = '';


$config['nimbus_sales_crm_api_key'] = '';


$config['gst_state_codes'] = array(
    '01' => 'jammu and kashmir',
    '02' => 'himachal pradesh',
    '03' => 'punjab',
    '04' => 'chandigarh',
    '05' => 'uttarakhand',
    '06' => 'haryana',
    '07' => 'delhi',
    '08' => 'rajasthan',
    '09' => 'uttar pradesh',
    '10' => 'bihar',
    '11' => 'sikkim',
    '12' => 'arunachal pradesh',
    '13' => 'nagaland',
    '14' => 'manipur',
    '15' => 'mizoram',
    '16' => 'tripura',
    '17' => 'meghalaya',
    '18' => 'assam',
    '19' => 'west bengal',
    '20' => 'jharkhand',
    '21' => 'odisha',
    '22' => 'chhattisgarh',
    '23' => 'madhya Pradesh',
    '24' => 'gujarat',
    '25' => 'daman and diu',
    '26' => 'dadra and nagar haveli and daman and diu ',
    '27' => 'maharashtra',
    '29' => 'karnataka',
    '30' => 'goa',
    '31' => 'lakshdweep',
    '32' => 'kerala',
    '33' => 'tamil nadu',
    '34' => 'puducherry',
    '35' => 'andaman and nicobar islands',
    '36' => 'telangana',
    '37' => 'andhra pradesh',
    '38' => 'ladakh',
    '96' => 'foreign country',
    '97' => 'other territory'
);


$config['contract_second_state_codes'] = array(
    'JK' => 'jammu and kashmir',
    'HP' => 'himachal pradesh',
    'PB' => 'punjab',
    'CH' => 'chandigarh',
    'UK' => 'uttarakhand',
    'HR' => 'haryana',
    'DL' => 'delhi',
    'RJ' => 'rajasthan',
    'UP' => 'uttar pradesh',
    'BR' => 'bihar',
    'SK' => 'sikkim',
    'AR' => 'arunachal pradesh',
    'NL' => 'nagaland',
    'MN' => 'manipur',
    'MZ' => 'mizoram',
    'TR' => 'tripura',
    'ML' => 'meghalaya',
    'AS' => 'assam',
    'WB' => 'west bengal',
    'JH' => 'jharkhand',
    'OR' => 'odisha',
    'CT' => 'chhattisgarh',
    'MP' => 'madhya pradesh',
    'GJ' => 'gujarat',
    'DD' => 'daman and diu',
    'DN' => 'dadra and nagar haveli and daman and diu ',
    'MH' => 'maharashtra',
    'KA' => 'karnataka',
    'GA' => 'goa',
    'LD' => 'lakshadweep',
    'KL' => 'kerala',
    'TN' => 'tamil nadu',
    'PY' => 'puducherry',
    'AN' => 'andaman and nicobar islands',
    'TS' => 'telangana',
    'AP' => 'andhra pradesh',
   
);

$config['state_codes'] = array('01' => 'jammu and kashmir', '02' => 'himachal pradesh', '03' => 'punjab', '04' => 'chandigarh', '05' => 'uttarakhand', '06' => 'haryana', '07' => 'delhi', '08' => 'rajasthan', '09' => 'uttar pradesh', '10' => 'bihar', '11' => 'sikkim', '12' => 'arunachal pradesh', '13' => 'nagaland', '14' => 'manipur', '15' => 'mizoram', '16' => 'tripura', '17' => 'meghalaya', '18' => 'assam', '19' => 'west bengal', '20' => 'jharkhand', '21' => 'odisha', '22' => 'chhattisgarh', '23' => 'madhya pradesh', '24' => 'gujarat', '25' => 'daman and diu', '26' => 'dadra and nagar haveli and daman and diu ', '27' => 'maharashtra', '29' => 'karnataka',    '30' => 'goa', '31' => 'lakshdweep', '32' => 'kerala', '33' => 'tamil nadu', '34' => 'puducherry', '35' => 'andaman and nicobar', '36' => 'telangana', '37' => 'andhra pradesh', '38' => 'ladakh', '96' => 'foreign country', '97' => 'other territory');



$config['request_otp_request'] = 60 * 60 * 24 * 1; //1 days//24hrs
$config['request_urgent_delivery'] = 60 * 60 * 24 * 2; //2 days//48 hrs
$config['request_reattempt'] = 60 * 60 * 24 * 1; //1 days //24 hrs
$config['request_rto_instruction'] = 60 * 60 * 24 * 1; //1 days //24 hrs
$config['request_self_collect_branch_address_required'] = 60 * 60 * 24 * 1; //1 days
$config['request_alternate_contact_address'] = 60 * 60 * 24 * 1; //14 days
$config['request_pod_required'] = 60 * 60 * 24 * 3; //3 days
$config['request_tech_error'] = 60 * 60 * 24 * 1; //1 days
$config['request_hold_shipment'] = 60 * 60 * 24 * 1; //1 days

$config['complaint_fake_ndr'] = 60 * 60 * 24 * 2; //2 days
$config['complaint_forward_stuck_in_transit'] = 60 * 60 * 24 * 3; //3 days
$config['compliant_rto_stuck_in_transit'] = 60 * 60 * 24 * 3; //3 days
$config['compliant_fake_delivery_updated'] = 60 * 60 * 24 * 2; //2 days
$config['compliant_rto_undelivered'] = 60 * 60 * 24 * 2; //2 days
$config['compliant_wrong_product_recieved'] = 60 * 60 * 24 * 2; //2 days

$config['query_shipment_status'] = 60 * 60 * 24 * 1; //1 days
$config['query_claim_status'] = 60 * 60 * 24 * 7; //7 days

$config['b2b_token']= getenv('b2b_token');
$config['s3_base_url']='https://xb-files.s3.amazonaws.com/';
$config['xb_prewallet_url']='https://shipment.xpressbees.com/';
$config['invice_fr_date']= '2023-03-30';
$config['razorpay_webhook_date']= '2023-04-20';

$config['extraState'] = array('Manipur', 'Nagaland', 'Andaman & Nicobar', 'Ladakh', 'Lakshadweep','Daman and diu');

$config['failed_webhook_numbers'] = '500'; //after this webhook will get disabled

$config['digilocker_token'] = getenv('digilocker_token');


