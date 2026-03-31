<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Xpressbees_b2ch extends MY_lib
{
    private $api_key;
    private $mode;

    private $username;
    private $password;
    private $secretkey;
    private $authorization;
    private $business_account_name;
    private $versionnumber;
    private $courier_id;
    private $debug;
    private $table_name;

    public function __construct($config = false)
    {
        parent::__construct();
        $this->authorization = 'Bearer xyz';
        $this->versionnumber = 'v1';
        $this->debug = false;
        $this->table_name = 'ecom_awb_list';
        if (!empty($config['mode'])) {
            switch ($config['mode']) {
                case 'surface':
                    $this->api_key = $this->CI->config->item('xpressbees_api_key_surface');
                    $this->username = $this->CI->config->item('xpressbees_username_surface');
                    $this->password = $this->CI->config->item('xpressbees_password_surface');
                    $this->secretkey = $this->CI->config->item('xpressbees_secretkey_surface');
                    $this->business_account_name = $this->CI->config->item('xpressbees_business_account_name_surface');
                    $this->mode = 'surface';
                    $this->courier_id = '1';
                    break;

                case 'air':
                    $this->api_key = $this->CI->config->item('xpressbees_api_key_air');
                    $this->username = $this->CI->config->item('xpressbees_username_air');
                    $this->password = $this->CI->config->item('xpressbees_password_air');
                    $this->secretkey = $this->CI->config->item('xpressbees_secretkey_air');
                    $this->business_account_name = $this->CI->config->item('xpressbees_business_account_name_air');
                    $this->mode = 'air';
                    $this->courier_id = '6';
                    break;

                case '2_kg':
                    $this->api_key = $this->CI->config->item('xpressbees_api_key_2_kg');
                    $this->username = $this->CI->config->item('xpressbees_username_2_kg');
                    $this->password = $this->CI->config->item('xpressbees_password_2_kg');
                    $this->secretkey = $this->CI->config->item('xpressbees_secretkey_2_kg');
                    $this->business_account_name = $this->CI->config->item('xpressbees_business_account_name_2_kg');
                    $this->mode = '2_kg';
                    $this->courier_id = '2';
                    break;

                case '5_kg':
                    $this->api_key = $this->CI->config->item('xpressbees_api_key_5_kg');
                    $this->username = $this->CI->config->item('xpressbees_username_5_kg');
                    $this->password = $this->CI->config->item('xpressbees_password_5_kg');
                    $this->secretkey = $this->CI->config->item('xpressbees_secretkey_5_kg');
                    $this->business_account_name = $this->CI->config->item('xpressbees_business_account_name_5_kg');
                    $this->mode = '5_kg';
                    $this->courier_id = '3';
                    break;

                case '10_kg':
                    $this->api_key = $this->CI->config->item('xpressbees_api_key_10_kg');
                    $this->username = $this->CI->config->item('xpressbees_username_10_kg');
                    $this->password = $this->CI->config->item('xpressbees_password_10_kg');
                    $this->secretkey = $this->CI->config->item('xpressbees_secretkey_10_kg');
                    $this->business_account_name = $this->CI->config->item('xpressbees_business_account_name_10_kg');
                    $this->mode = '10_kg';
                    $this->courier_id = '4';
                    break;

                case '20_kg':
                    $this->api_key = $this->CI->config->item('xpressbees_api_key_20_kg');
                    $this->username = $this->CI->config->item('xpressbees_username_20_kg');
                    $this->password = $this->CI->config->item('xpressbees_password_20_kg');
                    $this->secretkey = $this->CI->config->item('xpressbees_secretkey_20_kg');
                    $this->business_account_name = $this->CI->config->item('xpressbees_business_account_name_20_kg');
                    $this->mode = '20_kg';
                    $this->courier_id = '5';
                    break;
                
                case 'surface_reverse':
                    $this->api_key = $this->CI->config->item('xpressbees_api_key_surface');
                    $this->username = $this->CI->config->item('xpressbees_username_surface');
                    $this->password = $this->CI->config->item('xpressbees_password_surface');
                    $this->secretkey = $this->CI->config->item('xpressbees_secretkey_surface');
                    $this->business_account_name = $this->CI->config->item('xpressbees_business_account_name_surface');
                    $this->mode = 'surface_reverse';
                    $this->courier_id = '8';
                    break;

                case 'franchise':
                    $this->table_name = 'awb_list';
                    $courier = $config['courier'];
                    $this->CI->load->library('franchise_lib');
                    $franchise_data = $this->CI->franchise_lib->getByIDs($courier->id, $courier->user_id);
                    if(!empty($franchise_data)) {
                        $this->api_key = $franchise_data->api_field_1;
                        $this->username = $franchise_data->api_field_4;
                        $this->password = $franchise_data->api_field_5;
                        $this->secretkey = $franchise_data->api_field_2;
                        $this->business_account_name = $franchise_data->api_field_3;
                        $this->mode = $franchise_data->api_field_7;
                        $this->courier_id = $franchise_data->courier_id;
                        $this->debug = ($franchise_data->api_mode == 'live') ? false : true;
                    }
                    break;
                    
                default:
                    break;
            }
        }
    }

    function createOrder($order = array(), $group_id = false)
    {
      
        $is_child_account = $this->CI->session->userdata('user_info')->is_child ?? $order['order']['child_id'];
        if (empty($this->courier_id)) {
            $this->error = 'Empty credentials';
            return false;
        }
        if (empty($order)) {
            $this->error = 'Invalid Order';
            return false;
        }
        $api_key = $this->api_key;
        $username = $this->username;
        $password = $this->password;
        $secretkey = $this->secretkey;
        $authorization = $this->authorization;
        $versionnumber = $this->versionnumber;
        if ($this->debug)
            $url = "http://stageusermanagementapi.xbees.in/api/auth/generateToken"; // Demo
        else
            $url = "http://userauthapis.xbees.in/api/auth/generateToken"; // Live
        $data = array(
            'username' => $username,
            'password' => $password,
            'secretkey' => $secretkey
        );
        $data = json_encode($data);
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: $authorization"
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $response = json_decode($response);
        if (empty($response->token)) {
            $this->error = 'Invalid credentials';
            return false;
        }
        $token = $response->token;
        $log = new Logs();
        $ord = $order['order'];
        $user_id = $ord['user_id'];
        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($user_id);
        
        $products = $order['products'];
        $customer = $order['customer'];
        $pickup = $order['pickup'];
        $rto = (!empty($order['rto'])) ? $order['rto'] : $pickup;
        $payment_type = (strtolower($ord['payment_method']) == 'prepaid') ? 'prepaid' : 'COD';


        // if(!empty($ord['awb_number']) && !empty($is_child_account)){
        //     $this->CI->db->where('awb_number', $ord['awb_number']);
        //     $this->CI->db->where('user_child_id', $is_child_account);
        //  }else if($this->table_name == 'awb_list'){
        //     $this->CI->db->where('courier_id', $this->courier_id);
        //     $this->CI->db->where('user_child_id', 0);
        //  }else{
         $this->CI->db->where('courier_id', $this->courier_id);
       //  }
        $this->CI->db->where('used', '0');
        $this->CI->db->limit(1);
        //$q = $this->CI->db->get($this->table_name);
        $q = $this->CI->db->get('b2ch_awb_list');
        $awb_row = $q->row();
       
            if (empty($awb_row)) {
                $this->error = 'AWB list empty';
                return false;
            }
        $awb = $awb_row->awb_number;
      
        $this->CI->db->where('order_id', $ord['id']);
        $this->CI->db->where('order_type', 'ecom');
        $q = $this->CI->db->get('cargo_order_invoice');
        $invoices = $q->result();
        foreach ($products as $product) {
            $p_price=$product['price'];
        }

        $gstMultiSellerInfo = [];
        if (!empty($invoices)) {
            $hsnDetails = [];
            if (!empty($products)) {
                
                foreach ($products as $product) {
                    $p_price=$product['price'];
                // if($product['price'] * $product['qty'] >= 50000){
                if($product['price'] >= 50000){
                    
                    $sgst = 0.0;
                    $cgst = 0.0;
                    $igst = 0.0;

                    if($product['product_tax_per'] && $product['price']) {
                        $product_price = $product['price'];
                        $product_tax_per = $product['product_tax_per'];
                        $tax = ($product_price * $product_tax_per) / 100;
                        if($tax) {
                            if(strtolower($ord['shipping_state']) == strtolower($pickup['state'])) {
                                $sgst = $cgst = ($tax / 2);
                            } else {
                                $igst = $tax;
                            }
                        }
                    }

                    $tax = round($tax, 1);
                    $sgst = round($sgst, 1);
                    $cgst = round($cgst, 1);
                    $igst = round($igst, 1);

                    $hsnDetails[] = array(
                        "ProductCategory" => "Others",
                        "ProductDesc" => "Product Description",
                        "HSNCode" => $product['product_hsn_code'],
                        "ProductQuantity" => $product['qty'],
                        "TaxableValue" => $product['price'],
                        "SGSTAmount" => $sgst,
                        "CGSTAmount" => $cgst,
                        "IGSTAmount" => $igst,
                        "Discount" => 0.0,
                        "GSTTaxRateCGSTN" => 0.0,
                        "GSTTaxRateSGSTN" => 0.0,
                        "GSTTAXRateIGSTN" => 0.0,
                        "GSTTaxTotal" => $tax
                    );


                    } 
                    else{
                    $hsnDetails[] = array(
                        "ProductCategory" => "Others",
                        "ProductDesc" => "Product Description",
                        "HSNCode" => $product['product_hsn_code'],
                        "ProductQuantity" => $product['qty'],
                        "TaxableValue" => 0
                    );
                    }
                }
            }
            foreach ($invoices as $key => $invoice) {
                $gstMultiSellerInfo[] = array(
                    "BuyerGSTRegNumber" => ($customer['gst']) ? $customer['gst'] : "0",
                    "EBNExpiryDate" => !empty($invoice->ebill_expiry_date) ? date('d-m-Y 10:00:00', strtotime($invoice->ebill_expiry_date)) : '',
                    "EWayBillSrNumber" => $invoice->ebill_number,
                    "InvoiceDate" => !empty($invoice->invoice_date) ? date('d-m-Y', strtotime($invoice->invoice_date)) : '',
                    "InvoiceNumber" => $invoice->invoice_number,
                    //"InvoiceValue" => $invoice->invoice_value,
                    "InvoiceValue" => $p_price,
                    "IsSellerRegUnderGST" => "Yes",
                    "ProductUniqueID" => null,
                    // "SellerAddress" => str_replace(',', ' ', $pickup['address_1']),
                    "SellerAddress" => str_replace(',', ' ', $pickup['address_1']) . ', ' . str_replace(',', ' ', $pickup['address_2']),
                    "SellerGSTRegNumber" => ($pickup['gst']) ? $pickup['gst'] : "0",
                    "SellerName" => $pickup['seller_company'],
                    "SellerPincode" => $pickup['zip'],
                    "SupplySellerStatePlace" => $pickup['state'],
                    "HSNDetails" => $hsnDetails
                );
            }

           
        }
        $collectibleAmount = 0;
        if(strtolower($ord['payment_method']) == 'cod'){
            if($ord['collectable_amount'] > 0){
               $collectibleAmount = $ord['collectable_amount'];
            }else{
                $collectibleAmount = $ord['total'];
            }
        }

        $data = array(
            'AirWayBillNO' => $awb,
            'BusinessAccountName' => $this->business_account_name,
            'OrderNo' => $ord['shipment_id'],
            'SubOrderNo' => $ord['shipment_id'],
            'OrderType' => (strtolower($ord['payment_method']) == 'prepaid') ? 'Prepaid' : 'COD',
            'CollectibleAmount' => $collectibleAmount,
            //'DeclaredValue' => $ord['total'],
            'DeclaredValue' => $p_price,
            'PickupType' => 'Vendor',
            'Quantity' => !empty($products) ? array_sum(array_column($products, 'qty')) : 1,
            'ServiceType' =>  (strtolower($ord['shipping_state']) == 'andaman and nicobar' || strtolower($ord['shipping_state']) == strtolower('andaman and nicobar islands')) ? 'AIR' : 'SD',//'SD',
            'DropDetails' => array(
                'Addresses' => array(
                    array(
                        'Address' => str_replace(',', ' ', (!empty($customer['address']) ? $customer['address'] : '') . ',' . (!empty($customer['address_2']) ? $customer['address_2'] : '')),
                        'City' => !empty($customer['city']) ? $customer['city'] : '',
                        'EmailID' => '',
                        'Name' => !empty($customer['name']) ? $customer['name'] : '',
                        'PinCode' => !empty($customer['zip']) ? $customer['zip'] : '',
                        'State' => !empty($customer['state']) ? $customer['state'] : '',
                        'Type' => 'Primary'
                    )
                ),
                'ContactDetails' => array(
                    array(
                        'PhoneNo' => !empty($customer['phone']) ? $customer['phone'] : '',
                        'Type' => 'Primary',
                        'VirtualNumber' => '',
                        'AlternateNo' => !empty($customer['alternate_phone']) ? $customer['alternate_phone'] : '',
                    )
                ),
                'IsGenSecurityCode' => '',
                'SecurityCode' => '',
                'IsGeoFencingEnabled' => '',
                'Latitude' => '',
                'Longitude' => '',
                'MaxThresholdRadius' => '',
                'MidPoint' => '',
                'MinThresholdRadius' => '',
                'RediusLocation' => ''
            ),
            'PickupDetails' => array(
                'Addresses' => array(
                    array(
                        // 'Address' => str_replace(',', ' ', $pickup['address_1'] . ',' . $pickup['address_2']),
                        'Address' => str_replace(',', ' ', $pickup['address_1'] . ',' . $pickup['address_2']),
                        'City' => $pickup['city'],
                        'EmailID' => '',
                        'Name' => $pickup['name'],
                        'PinCode' => $pickup['zip'],
                        'State' => $pickup['state'],
                        'Type' => 'Primary'
                    )
                ),
                'ContactDetails' => array(
                    array(
                        'PhoneNo' => $pickup['phone'],
                        'Type' => 'Primary'
                    )
                ),
                'PickupVendorCode' => $pickup['warehouse_id'],
                'IsGenSecurityCode' => '',
                'SecurityCode' => '',
                'IsGeoFencingEnabled' => '',
                'Latitude' => '',
                'Longitude' => '',
                'MaxThresholdRadius' => '',
                'MidPoint' => '',
                'MinThresholdRadius' => '',
                'RediusLocation' => ''
            ),
            'RTODetails' => array(
                'Addresses' => array(
                    array(
                        'Address' => str_replace(',', ' ', $rto['address_1'] . ',' . $rto['address_2']),
                        'City' => $rto['city'],
                        'EmailID' => '',
                        'Name' => $rto['contact_name'],
                        'PinCode' => $rto['zip'],
                        'State' => $rto['state'],
                        'Type' => 'Primary'
                    )
                ),
                'ContactDetails' => array(
                    array(
                        'PhoneNo' => $rto['phone'],
                        'Type' => 'Primary'
                    )
                )
            ),
            'Instruction' => '',
            'CustomerPromiseDate' => '',
            'IsCommercialProperty' => '',
            'IsDGShipmentType' => ($ord['dg_order']) ? true : false,
            'IsOpenDelivery' => '',
            'IsSameDayDelivery' => '',
            'ManifestID' => $ord['shipment_id'],
            'MultiShipmentGroupID' => $group_id,
            'SenderName' => !empty($pickup['name']) ? $pickup['name'] : '',
            'IsEssential' => ($ord['essential_order']) ? true : false,
            'IsSecondaryPacking' => false,
            'PackageDetails' => array(
                'Dimensions' => array(
                    'Height' => !empty($ord['height']) ? $ord['height'] : '10',
                    'Length' => !empty($ord['length']) ? $ord['length'] : '10',
                    'Width' => !empty($ord['breadth']) ? $ord['breadth'] : '10',
                    'Weight' => array(
                        'BillableWeight' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
                        'PhyWeight' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '0.5',
                        'VolWeight' => !empty($ord['weight']) ? (round($ord['weight'] / 1000, 2)) : '1.0'
                    )
                )
            ),
            'GSTMultiSellerInfo' => $gstMultiSellerInfo
        );

        $log->create('Generate_AWB_'.$ord['shipment_id'], 'Request Data', $data, $user_id);




        $data = json_encode($data);
        if ($this->debug)
            $url = "http://api.staging.shipmentmanifestation.xbees.in/shipmentmanifestation/forward"; // Demo
        else
            $url = "http://api.shipmentmanifestation.xbees.in/shipmentmanifestation/forward"; // Live

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "token: $token",
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $response = json_decode($response);
        $log->create('Generate_AWB_' . $ord['shipment_id'], 'Response Data', $response, $user_id);
        $return = array();
        $return[$ord['shipment_id']]['status'] = 'error';
        $return[$ord['shipment_id']]['awb'] = $response->ReturnMessage;
        $return = array();
        $return[$ord['shipment_id']]['status'] = 'error';
        $return[$ord['shipment_id']]['awb'] = $response->ReturnMessage;
        if ($response->ReturnMessage == 'successful' || $response->ReturnMessage == 'Successfull')
        {
            $return[$ord['shipment_id']]['status'] = 'success';
            $return[$ord['shipment_id']]['awb'] = $response->AWBNo;
            $this->CI->db->where('id', $awb_row->id);
            $this->CI->db->set('used', '1');
            $this->CI->db->update('b2ch_awb_list');
        }
        else if($response->ReturnMessage == "AirWayBillNO Already exists")
        {
                $this->CancelAwbByGroupId($group_id);
                $this->CI->db->where('id', $awb_row->id);
                $this->CI->db->set('used', '1');
                $this->CI->db->update('b2ch_awb_list');
                $this->error = (!empty($response->ReturnMessage)) ? $response->ReturnMessage : 'Internal Error';
                return false;
        }
        else
        {
            $this->CancelAwbByGroupId($group_id);
            $this->error = (!empty($response->ReturnMessage)) ? $response->ReturnMessage : 'Internal Error';
            return false;
        }

       return $return;

      
    }

    function getShipStatus($status = false)
    {
        $status = strtolower($status);

        switch ($status) {
            case 'drc':
            case 'puc':
            case 'ofp':
            case 'pnd':
                $ship_status = 'pending pickup';
                break;
            case 'pud':
            case 'pkd':
            case 'it':
            case 'rad':
            // case 'lost':
            // case 'std':
            case 'stg':
                $ship_status = 'in transit';
                break;
            case 'ofd':
                $ship_status = 'out for delivery';
                break;
            case 'ud':
                $ship_status = 'exception';
                break;
            case 'dlvd':
                $ship_status = 'delivered';
                break;
            case 'rton':
            case 'rto':
            case 'rao':
            case 'rto-it':
            case 'rto-ofd':
            case 'rto-stg':
            case 'rtu':
                $ship_status = 'rto in transit';
                break;
            case 'rtd':
                $ship_status = 'rto delivered';
                break;
            case 'std':
                $ship_status = 'damaged';
                break;
            case 'lost':
                $ship_status = 'lost';
                break;
            default:
                $ship_status = '';
        }

        return $ship_status;
    }

   
   
    function NDR_RTO_Order($data = false)
    {
        if (!$data)
            return false;
        $data = array(
            'XBkey' => $this->api_key,
            'AWBNumber' => $data['awb_no'],
            'RTOReason' => $data['remarks'],
        );
        $data = json_encode($data);

        if ($this->debug)
            $url = "http://114.143.206.69:803/StandardForwardStagingService.svc/RTONotifyShipment"; // Demo
        else
            $url = "http://xbclientapi.xbees.in/POSTShipmentService.svc/RTONotifyShipment"; // Live

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $response = json_decode($response);
        return true;
    }
    
    function shipment_reattempt($data)
    {
        if (empty($this->courier_id)) {
            $this->error = 'Empty credentials';
            return false;
        }

        if (!$data)
            return false;
        $data = array(
            "ShippingID"        => $data['awb_no'],
            "ReAttemptDate"     => $data['ReAttemptDate'],
            "CustomerPhoneNo"   => $data['customerphoneNo'],
            "CustomerAddress"   => $data['customeraddress'],
            "CustomerPincode"   => $data['customerpincode'],
            "Seller Remark"     => $data['remarks'],
        );
        
        $data = json_encode($data);

        if ($this->debug)
            $url = "http://114.143.206.69:803/StandardForwardStagingService.svc/RTONotifyShipment"; // Demo
        else
            $url = "http://xbclientapi.xbees.in/POSTShipmentService.svc/UpdateNDRDeferredDeliveryDate"; // Live

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
                "XBKey:$this->api_key"
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $response = json_decode($response);
        return true;
    }
   

    function change_payment_type($shipment=array())
    {
        $api_key = $this->api_key;
        $username = $this->username;
        $password = $this->password;
        $secretkey = $this->secretkey;
        $authorization = $this->authorization;
        $versionnumber = $this->versionnumber;
        $url = "http://userauthapis.xbees.in/api/auth/generateToken"; // Live
        $data = array(
            'username' => $username,
            'password' => $password,
            'secretkey' => $secretkey
        );
        $data = json_encode($data);


        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: $authorization"
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $response = json_decode($response);
        if (empty($response->token)) {
            $this->error = 'Invalid credentials';
            return false;
        }
        $token = $response->token;
        $pay_data = array(
            'shippingId' =>$shipment['awb_number'],
            'orderType' => $shipment['payment_type']        
        );
        $payment_data = json_encode($pay_data);
        $url = "http://api.shipmentupdates.xbees.in/updatePaymentDetails"; // Live
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $payment_data,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "token: $token",
                "versionnumber: $versionnumber"
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        return $response;
    }

    function trackOrder($awb = false)
    {

        $api_key = $this->api_key;
        $username = $this->username;
        $password = $this->password;
        $secretkey = $this->secretkey;
        $authorization = $this->authorization;
        $versionnumber = $this->versionnumber;
        $url = "http://userauthapis.xbees.in/api/auth/generateToken"; // Live
        $data = array(
            'username' => $username,
            'password' => $password,
            'secretkey' => $secretkey
        );
        $data = json_encode($data);


        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Authorization: $authorization"
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $response = json_decode($response);
        if (empty($response->token)) {
            $this->error = 'Invalid credentials';
            return false;
        }
        $token = $response->token;
        if (empty($this->courier_id)) {
            $this->error = 'Empty credentials';
            return false;
        }

        if (!$awb)
            return false;

        $data = array(
            // 'XBkey' => $this->api_key,
            'AWBNumber' => $awb,
        );

        $data = json_encode($data);

        if ($this->debug){
            $url = 'http://114.143.206.69:803/StandardForwardStagingService.svc/GetShipmentSummaryDetails'; // Demo
        }else{
            $url = 'http://api.shipmenttracking.xbees.in/GetShipmentAuditLog';
        }    

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json",
                "token: $token",
                "versionnumber: $versionnumber"
                
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);

        $return = array();
        if (empty($response) || $response->ReturnCode != '100') {
            $this->error = (!empty($response->ReturnMessage)) ? $response->ReturnMessage : 'Internal Error';
            return false;
        }

        if (defined('print_tracking') && print_tracking == 'yes') {
            pr($response);
        }

            if (!empty($response->ShipmentLogDetails)) {
                $history = array();
                $retn = array();
                $reached_at_destination = array();
                $status_wise_logs = array();
                foreach ($response->ShipmentLogDetails as $scan) {
                    $ship_status = $this->getShipStatus($scan->ShipmentStatus);
                    $his = array(
                        'event_time' => strtotime($scan->ShipmentStatusDateTime),
                        'status_code' => $scan->ShipmentStatus,
                        'location' => $scan->HubLocation.', '.$scan->City. ', '.$scan->State,
                        'message' => $scan->Process,
                        'status' => $scan->Description,
                        'ship_status' => $ship_status,
                    );

                    if (!empty($scan->PickUpDate))
                        $retn['pickup_time'] = strtotime($scan->ShipmentStatusDateTime);

                    if ($scan->ShipmentStatus == 'RAD')
                        $reached_at_destination[] = strtotime($scan->ShipmentStatusDateTime);

                    $status_wise_logs[$ship_status][] = $his;

                    $history[] = $his;
                }

                foreach ($status_wise_logs as $sw_key => $s_w_l) {
                    switch ($sw_key) {
                        case 'out for delivery':
                            $ofd_logs = $s_w_l;
                            $retn['total_ofd_attempts'] = count($ofd_logs);
                            array_multisort(array_column($ofd_logs, 'event_time'), SORT_ASC, $ofd_logs);
                            $i = 0;
                            foreach ($ofd_logs as $of_key => $of_log) {
                                $retn['ofd_attempt_' . ($of_key + 1) . '_date'] = $of_log['event_time'];
                                $retn['last_attempt_date'] = $of_log['event_time'];
                            }
                            break;
                        case 'rto in transit':
                            $rto_logs = $s_w_l;
                            array_multisort(array_column($rto_logs, 'event_time'), SORT_ASC, $rto_logs);
                            $retn['rto_mark_date'] = $rto_logs[0]['event_time'];
                            break;
                        case 'delivered':
                            $delivered_logs = $s_w_l;
                            array_multisort(array_column($delivered_logs, 'event_time'), SORT_DESC, $delivered_logs);
                            $retn['delivered_time'] = $delivered_logs[0]['event_time'];
                            break;
                        case 'exception':
                            $exception_logs = $s_w_l;
                            array_multisort(array_column($exception_logs, 'event_time'), SORT_DESC, $exception_logs);
                            $retn['last_ndr_date'] = $exception_logs[0]['event_time'];
                            $retn['last_ndr_reason'] = $exception_logs[0]['message'];
                            break;
                        case 'rto delivered':
                            $rto_delivered_logs = $s_w_l;
                            array_multisort(array_column($rto_delivered_logs, 'event_time'), SORT_DESC, $rto_delivered_logs);
                            $retn['rto_delivered_date'] = $rto_delivered_logs[0]['event_time'];
                            break;
                    }
                }
                //calculate out for delivery attempts

                $retn['reached_at_destination_hub'] = (!empty($reached_at_destination)) ? min($reached_at_destination) : 0;
                $retn['history'] = $history;

                array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
                $retn['shipment_status'] = strtolower($history[0]['status']);
            }
            $return[$awb] = $retn;

            if (defined('print_tracking') && print_tracking == 'yes') {
                pr($return);
            }
        return $return;
    }


    function CancelAwbByGroupId($group_id = false){

        if(!$group_id)
            return false;

        $this->CI->load->library('shipping_lib');
        $this->CI->db->select("id,user_id,order_id,awb_number");
        $this->CI->db->where('parent_awb_number', $group_id);
        $q = $this->CI->db->get('order_shipping');
        $parent_awb_numbers = $q->result();
        foreach( $parent_awb_numbers as $parent_awb_number){

                $this->CI->shipping_lib->cancelShipment($parent_awb_number->id, $parent_awb_number->user_id);
                return true;
                
        }
    }

}