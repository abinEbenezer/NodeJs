<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Xpressbees_cargo_beta extends MY_lib
{

    private $api_key;
    private $courier_id;
    private $debug;

    public function __construct($config = false)
    {
        parent::__construct();

        $this->api_key = $this->CI->config->item('xpressbees_api_key_cargo');
        $this->courier_id = '7';
        $this->debug = false;
        if (!empty($config['mode'])) {
            switch ($config['mode']) {
                case 'franchise':
                    $courier = $config['courier'];
                    $this->CI->load->library('franchise_lib');
                    $franchise_data = $this->CI->franchise_lib->getByIDs($courier->id, $courier->user_id);
                    if(!empty($franchise_data)) {
                        $this->api_key = $franchise_data->api_field_1;
                        $this->courier_id = $franchise_data->courier_id;
                    }
                    break;
                    
                default:
                    $this->api_key = $this->CI->config->item('xpressbees_api_key_air');
                    $this->courier_id = '7';
            }
        }
    }

    function createOrderOLD($order = array())
    {
        if (empty($order)) {
            $this->error = 'Invalid Order';
            return false;
        }
        
        $cargo_awb_ids = [];
        $api_key = $this->api_key;
        $courier_id = $this->courier_id;
        
        $ord = $order['order'];
        $seller = $order['seller'];
        $products = $order['products'];
        $pickup = $order['pickup'];
        $rto = (!empty($order['rto'])) ? $order['rto'] : $pickup;
        $invoices = $order['invoices'];

        $order_id = $ord->id;
        $user_id = $ord->user_id;
        $warehouse_id = $pickup->id;
        $rto_warehouse_id = $rto->id;

        //get AWB no from DB
        if(empty($ord->awb_numbers)) {
            $this->CI->db->where('courier_id', $courier_id);
            $this->CI->db->where('used', '0');
            $this->CI->db->where('is_parent_child', 'parent');
            $this->CI->db->limit(1);
            $q = $this->CI->db->get('cargo_awb_list');
            $parent_awb_row = $q->row();

            if (empty($parent_awb_row)) {
                $this->error = 'Parent AWB list empty';
                return false;
            }

            $count = array_sum(array_column($products, 'product_qty'));

            $this->CI->db->where('courier_id', $courier_id);
            $this->CI->db->where('used', '0');
            $this->CI->db->where('is_parent_child', 'child');
            $this->CI->db->limit($count);
            $q = $this->CI->db->get('cargo_awb_list');
            $child_awb_rows = $q->result();

            if (empty($child_awb_rows) && count($child_awb_rows) != $count) {
                $this->error = 'Child AWB list empty';
                return false;
            }

            $parent_awb = $parent_awb_row->awb_number;
            $cargo_awb_ids[] = $parent_awb_row->awb_number;
            $mpsno = [];
            $orderProductIds = [];
            $hsnDetails = [];
            if (!empty($products)) {
                $j = 0;
                foreach ($products as $product) {
                    $sgst = 0.0;
                    $cgst = 0.0;
                    $igst = 0.0;

                    if($product->product_tax_per && $product->product_price) {
                        $product_price = $product->product_price;
                        $product_tax_per = $product->product_tax_per;
                        $tax = ($product_price * $product_tax_per) / 100;
                        if($tax) {
                            if(strtolower($ord->shipping_state) == strtolower($seller->seller_state)) {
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

                    for ($i=0; $i < $product->product_qty; $i++) {
                        if(empty($child_awb_rows[$i]->awb_number)) {
                            $this->error = 'Child AWBs less than no of boxes.';
                            return false;
                        }

                        $child_awb = $child_awb_rows[$j]->awb_number;
                        $cargo_awb_ids[] = $child_awb_rows[$j]->awb_number;

                        $mpsno[] = array(
                            'ShippingId' => $child_awb,
                            'Length' => $product->product_length,
                            'Breadth' => $product->product_breadth,
                            'Height' => $product->product_height,
                            'LBHUnit' => "CM",
                            'MPSValue' => 0,
                            'PhysicalWeight' => ($product->product_weight) ? (round($product->product_weight / 1000, 2)) : 1,
                            "PhysicalWeightUnit" => "KG"
                        );

                        $orderProductIds[$child_awb] = $product->id;

                        $hsnDetails[] = array(
                            "HSNCode" => $product->product_hsn_code,
                            "ProductCategory" => "Others",
                            "ProductDescription" => "Product Description",
                            "TaxableValue" => $product->product_price,
                            "SGSTAmount" => $sgst,
                            "CGSTAmount" => $cgst,
                            "IGSTAmount" => $igst,
                            "Discount" => 0.0,
                            "GSTTaxRateCGSTN" => 0.0,
                            "GSTTaxRateSGSTN" => 0.0,
                            "GSTTAXRateIGSTN" => 0.0,
                            "GSTTaxTotal" => $tax
                        );

                        $j++;
                    }
                }
            }
        } else {   
            $parent_awb = $ord->awb_numbers->parent_awb ?? '';
            if(empty($parent_awb)) {
                $this->error = 'Parent AWB Not Found.';
                return false;
            }

            $cargo_awb_ids[] =$parent_awb;
            $child_awbs = array_values(array_filter($ord->awb_numbers->awb_numbers ?? []));
            $mpsno = [];
            $orderProductIds = [];
            $hsnDetails = [];
            if (!empty($products)) {
                $j = 0;
                foreach ($products as $product) {
                    for ($i=0; $i < $product->product_qty; $i++) {
                        if(empty($child_awbs[$j])) {
                            $this->error = 'Child AWBs less than no of boxes.';
                            return false;
                        }

                        $child_awb = $child_awbs[$j];
                        $cargo_awb_ids[] =$child_awbs[$j];

                        $mpsno[] = array(
                            'ShippingId' => $child_awb,
                            'Length' => $product->product_length,
                            'Breadth' => $product->product_breadth,
                            'Height' => $product->product_height,
                            'LBHUnit' => "CM",
                            'MPSValue' => 0,
                            'PhysicalWeight' => ($product->product_weight) ? (round($product->product_weight / 1000, 2)) : 1,
                            "PhysicalWeightUnit" => "KG"
                        );

                        $orderProductIds[$child_awb] = $product->id;

                        $hsnDetails[] = array(
                            "HSNCode" => $product->product_hsn_code,
                            "ProductCategory" => "Others",
                            "ProductDescription" => "Product Description",
                            "TaxableValue" => 0
                        );

                        $j++;
                    }
                }
            }
        }

        $gstMultiSellerInfo = [];
        if (!empty($invoices)) {
            foreach ($invoices as $key => $invoice) {
                $gstMultiSellerInfo[] = array(
                    "InvoiceNo" => $invoice->invoice_number,
                    "InvoiceDate" => !empty($invoice->invoice_date) ? date('d-m-Y', strtotime($invoice->invoice_date)) : '',
                    "InvoiceValue" => $invoice->invoice_value,
                    "IsSellerRegUnderGST" => "Yes",
                    "SellerGSTRegNumber" => ($seller->seller_gst_number) ? $seller->seller_gst_number : "0",
                    "BuyerGSTRegNumber" => ($ord->shipping_gst_number) ? $ord->shipping_gst_number : "0",
                    "SupplyStatePlace" => $ord->shipping_state,
                    "EBN" => $invoice->ebill_number,
                    "EBNExpiryDate" => !empty($invoice->ebill_expiry_date) ? date('d-m-Y 10:00:00', strtotime($invoice->ebill_expiry_date)) : '',
                    "SellerName" => $seller->seller_name,
                    "SellerAddress" => str_replace(',', ' ', (!empty($seller->seller_address) ? $seller->seller_address : '')),
                    "SellerPincode" => $seller->seller_pincode,
                    "SupplySellerStatePlace" => $seller->seller_state,
                    "Unit" => "KG",
                    "HSNDetails" => $hsnDetails
                );
            }
        }

        $data = array(
            "ParentAWB" => $parent_awb,
            "BookingMode" => "Credit",
            "RouteMode" => "Surface",
            "Addresses" => array(
                array(
                    "Type" => "Shipper address",
                    "CompanyName" => !empty($seller->seller_company_name) ? $seller->seller_company_name : 'NA',
                    "SPOCPersonName" => !empty($seller->seller_name) ? $seller->seller_name : 'NA',
                    "Address" => str_replace(',', ' ', (!empty($seller->seller_address) ? $seller->seller_address : '')),
                    "State" => $seller->seller_state,
                    "City" => $seller->seller_city,
                    "Pincode" => $seller->seller_pincode,
                    "MobileNo" => $seller->seller_phone,
                    "EmailID" => $seller->seller_email,
                    "TINNo" => ""
                ),
                array(
                    "Type" => "RTO address",
                    "CompanyName" => $rto->name,
                    "SPOCPersonName" => !empty($rto->contact_name) ? $rto->contact_name : $rto->name,
                    "Address" => str_replace(',', ' ', (!empty($rto->address_1) ? $rto->address_1 : '') . ',' . (!empty($rto->address_2) ? $rto->address_2 : '')),
                    "State" => $rto->state,
                    "City" => $rto->city,
                    "Pincode" => $rto->zip,
                    "MobileNo" => $rto->support_phone,
                    "EmailID" => $rto->support_email,
                    "TINNo" => ""
                ),
                array(
                    "Type" => "Consignee address",
                    "CompanyName" => !empty($ord->shipping_company_name) ? $ord->shipping_company_name : 'NA',
                    "SPOCPersonName" => $ord->shipping_fname,
                    "Address" => str_replace(',', ' ', (!empty($ord->shipping_address) ? $ord->shipping_address : '') . ',' . (!empty($ord->shipping_address_2) ? $ord->shipping_address_2 : '')),
                    "State" => $ord->shipping_state,
                    "City" => $ord->shipping_city,
                    "Pincode" => $ord->shipping_zip,
                    "MobileNo" => $ord->shipping_phone,
                    "EmailID" => $ord->shipping_email,
                    "TINNo" => ""
                ),
                array(
                    "Type" => "VTC delivery address",
                    "CompanyName" => !empty($ord->shipping_company_name) ? $ord->shipping_company_name : 'NA',
                    "SPOCPersonName" => $ord->shipping_fname,
                    "Address" => str_replace(',', ' ', (!empty($ord->shipping_address) ? $ord->shipping_address : '') . ',' . (!empty($ord->shipping_address_2) ? $ord->shipping_address_2 : '')),
                    "State" => $ord->shipping_state,
                    "City" => $ord->shipping_city,
                    "Pincode" => $ord->shipping_zip,
                    "MobileNo" => $ord->shipping_phone,
                    "EmailID" => $ord->shipping_email,
                    "TINNo" => ""
                )
            ),
            "PickUpDateTime" => date('d-m-Y H:i:s'),
            "InvoiceValue" => ($ord->order_amount) ? (round($ord->order_amount, 2)) : 0.0,
            "AWBPhysicalWeight" => ($ord->package_weight) ? (round($ord->package_weight / 1000, 2)) : 0.0,
            "AWBPhysicalWeightUnit" => "KG",
            "Category" => "Others",
            "MPSCount" => $count,
            "MPSNO" => $mpsno,
            "FTCPaymentMode" => "DD",
            "VTC" => 0,
            "VTCAmount" => 0.0,
            "RoadPermit" => 1,
            "DCCopy" => 1,
            "RiskSurcharge" => "OR-Owner risk",
            "GSTMultiSellerInfo" => $gstMultiSellerInfo
        );

        $log = new Logs();
        $log->create('Generate_AWB_Cargo_' . $order_id, 'Request Data', $data, $user_id);

        $data = json_encode($data);

        if($this->debug)
            $url = "http://49.248.221.43:803/StandardForwardStagingService.svc/AddCargoManifestDetails"; // Demo
        else
            $url = "http://tracing.xbees.in/NimbusService.svc/AddCargoManifestDetails"; // Live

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
                "XBKey: $api_key",
                "Content-Type: application/json",
                "version: v1"
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $response = json_decode($response);

        if (empty($response)) {
            $this->error = 'Internal Error';
            return false;
        }

        $log->create('Generate_AWB_Cargo_' . $order_id, 'Response Data', $response, $user_id);

        $returnMessage = strtolower($response->ReturnMessage);
        if (empty($response->AWBNumber) || empty($response->MPSAWBNumberReturnMessage) || !in_array($returnMessage, array('successful', 'successfull'))) {
            $this->error = (!empty($response->ReturnMessage)) ? $response->ReturnMessage : 'Internal Error';
            return false;
        }

        $this->CI->db->where_in('awb_number', $cargo_awb_ids);
        $this->CI->db->set('used', '1');
        $this->CI->db->update('cargo_awb_list');

        // pr($response, 1);
        $return = array();

        $return[$order_id]['status'] = 'success';
        $return[$order_id]['awb'] = $response->AWBNumber;

        $return[$order_id]['order_product_id'] = $orderProductIds;

        foreach ($response->MPSAWBNumberReturnMessage as $pkg) {
            $return[$order_id]['child_awb'][] = $pkg->ShippingId;
        }

        return $return;
    }

    function cancelAWB($awb = false, $user = false)
    {
        $this->CI->load->model('User_logs_model');
        if (!$awb)
            return false;

        $data = array(
            'XBkey' => $this->api_key,
            'AWBNo' => $awb,
            'UpdatedBy' => $user->fname . ' ' . $user->lname
        );

        $data = json_encode($data);

        // $url = "http://114.143.206.69:803/StandardForwardStagingService.svc/RTONotifyShipment"; // Demo
        $url = "http://tracing.xbees.in/NimbusService.svc/B2BCancellationCargoAWB"; // Live

        ////  $this->CI->User_logs_model->saveLogInDB('Cancel_AWB_Cargo_' .$awb,'Request Data',$data);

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
       // pr($response);
        
        

        $rdata = array(
            "Request" => $data,
            "Response" =>$response,
        );
        $this->CI->db->where('awb_number', $awb);
        $q = $this->CI->db->get('order_shipping');
        $shipping_details = $q->row();
        $this->CI->load->library('shipping_lib');
        

       //  $this->CI->User_logs_model->saveLogInDB('Cancel_AWB_Cargo_' .$awb,'Response Data',$rdata);

        // if (empty($response) || empty($response->ReturnCode != '100')) {
        //     $this->error = 'Something went wrong';
        //     return false;
        // }
      //  $response->ReturnMessage == 'Parent MPS marked invalid' || $response->ReturnMessage == 'Already Parent MPS marked Invalid' 
        if(($response->ReturnMessage == 'SUCCESSFUL') || ($response->ReturnCode == '100'))
        {
           $update = array(
                'ship_status' => 'cancelled'
            );
            
            $this->CI->shipping_lib->update($shipping_details->id, $update); //update shipment
    
            //update order
            $update_order = array(
                'fulfillment_status' => 'new',
            );
            $this->CI->load->library('orders_lib');
            $this->CI->orders_lib->update($shipping_details->order_id, $update_order);
            $mps_shipments = $this->CI->shipping_lib->getShipmentsByParentAWBNo($shipping_details->awb_number);
            if (!empty($mps_shipments)) {
                $update = array(
                    'ship_status' => 'cancelled',
                );
                $this->CI->shipping_lib->updateMPSByParentAWBNo($shipping_details->awb_number, $update); //update MPS AWB shipment
            }
    
            $this->CI->load->library('wallet_lib');
            //refund the courier fees
            if ($shipping_details->courier_fees > 0 && $shipping_details->fees_refunded != '1') {
                $wallet = new Wallet_lib(array('user_id' => $shipping_details->user_id));
                $wallet->setAmount($shipping_details->courier_fees);
                $wallet->setTransactionType('credit');
                $wallet->setNotes('Freight charges reversed for cancelled shipment');
                $wallet->setRefID($shipping_details->id);
                $wallet->setTxnFor('shipment');
                $wallet->setTxnRef('freight');
                //revert the fees
                $wallet->creditDebitWallet();
    
                $this->CI->shipping_lib->update($shipping_details->id, array('fees_refunded' => '1'));
            }
    
            //refund the COD fees
            if (($shipping_details->cod_fees > 0) && ($shipping_details->fees_refunded != '1')) {
                $wallet = new Wallet_lib(array('user_id' => $shipping_details->user_id));
                $wallet->setAmount($shipping_details->cod_fees);
                $wallet->setTransactionType('credit');
                $wallet->setNotes('COD charges reversed for cancelled shipment');
                $wallet->setRefID($shipping_details->id);
                $wallet->setTxnFor('shipment');
                $wallet->setTxnRef('cod');
                //revert the fees
                $wallet->creditDebitWallet();
            }
    
            if ($shipping_details->cargo_charges) {
                $cargo_charges =   json_decode($shipping_details->cargo_charges);
                if (($cargo_charges->oda_total) && ($cargo_charges->oda_total > 0)) {
                    $wallet = new Wallet_lib(array('user_id' => $shipping_details->user_id));
                    $wallet->setAmount($cargo_charges->oda_total);
                    $wallet->setTransactionType('credit');
                    $wallet->setNotes('ODA charges reversed for cancelled shipment');
                    $wallet->setRefID($shipping_details->id);
                    $wallet->setTxnFor('shipment');
                    $wallet->setTxnRef('freight');
                    //revert the fees
                    $wallet->creditDebitWallet();
                }
            }
          
            return true;
        }
        // else{
        //     return false;
        // }
        if (($response->ReturnCode == '103') || ($response->ReturnMessage == 'Shipmentstatus is not in Pending OR PickupNotDone')) {
           
           
            //$this->error = 'Shipment status is "Out for Pickup"';
            $this->error = 'Shipment cannot be cancelled as status is Out for Pickup';

            $update = array(
                'message' => $this->error
            );
    
            $this->CI->shipping_lib->update($shipping_details->id, $update); //update shipment
            return false;
        }

        if ($response->ReturnCode == '104') {
            $this->error = $response->ReturnMessage;
            return false;
        }

        // (
        //     [ReturnMessage] => Already Parent MPS marked Invalid     Parent MPS marked invalid
        //     [ReturnCode] => 100
        // )
    }

    // function trackOrder($awb = false)
    // {
    //     return json_decode('{"94543022011672":{"S4543022006199":{"history":[{"event_time":1644728304,"status_code":"IT","location":"DEL\/HUB-TSP - DELHI NCR","message":"InTransit","status":"InTransit","ship_status":"in transit"}],"pickup_time":1644728304},"S4543022034687":{"history":[{"event_time":1644728210,"status_code":"IT","location":"DEL\/HUB-TSP - DELHI NCR","message":"InTransit","status":"InTransit","ship_status":"in transit"}],"pickup_time":1644728210},"S4543022042698":{"history":[{"event_time":1644728323,"status_code":"IT","location":"DEL\/HUB-TSP - DELHI NCR","message":"InTransit","status":"InTransit","ship_status":"in transit"}],"pickup_time":1644728323},"S4543022080194":{"history":[{"event_time":1644728177,"status_code":"IT","location":"DEL\/HUB-TSP - DELHI NCR","message":"InTransit","status":"InTransit","ship_status":"in transit"}],"pickup_time":1644728177},"shipment_status":"in transit"}}', 1);

    //     if (!$awb)
    //         return false;

    //     $this->CI->db->select('group_concat(DISTINCT mps_number) as mps_numbers');
    //     $this->CI->db->where('order_type', 'cargo');
    //     $this->CI->db->where('awb_number', $awb);
    //     $q = $this->CI->db->get('order_mps');
    //     $mps_numbers = $q->row();

    //     if (empty($mps_numbers = $mps_numbers->mps_numbers))
    //         return false;

    //     $api_key = $this->api_key;

    //     if($this->debug){
    //         $url = "http://49.248.221.43:803/StandardForwardStagingService.svc/CargoShipmentTracking"; // Demo
    //     }else{
    //         // $url = "http://xbclientapi.xbees.in/TrackingService.svc/CargoShipmentTracking"; // Live
    //         $url = "http://tracing.xbees.in/NimbusService.svc/CargoShipmentTracking"; // New Live
    //     }    
        
    //     $data = array(
    //         'AWBNumber' => $awb,
    //         'Type' => 'Parent',
    //     );

    //     $data = json_encode($data);

    //     $curl = curl_init();
    //     curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
    //     curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
    //     curl_setopt_array($curl, array(
    //         CURLOPT_URL => $url,
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_ENCODING => "",
    //         CURLOPT_MAXREDIRS => 10,
    //         CURLOPT_TIMEOUT => 30,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => "POST",
    //         CURLOPT_POSTFIELDS => $data,
    //         CURLOPT_HTTPHEADER => array(
    //             "content-type: application/json",
    //             "XBKey: $api_key"
    //         ),
    //     ));

    //     $p_response = curl_exec($curl);
    //     $err = curl_error($curl);
    //     curl_close($curl);

    //     $p_response = json_decode($p_response);
    //     // pr($p_response);

    //     if (empty($p_response) || empty($p_response->CargoManifestDetails->ParentShipmentDetails)) {
    //         $this->error = !empty($p_response->ParentShipmentDetails->ReturnMessage) ? $p_response->ParentShipmentDetails->ReturnMessage : 'Internal Error';
    //         return false;
    //     }


    //     $data = array(
    //         'AWBNumber' => $mps_numbers,
    //         'Type' => 'MPS',
    //     );

    //     $data = json_encode($data);

    //     $curl = curl_init();
    //     curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
    //     curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
    //     curl_setopt_array($curl, array(
    //         CURLOPT_URL => $url,
    //         CURLOPT_RETURNTRANSFER => true,
    //         CURLOPT_ENCODING => "",
    //         CURLOPT_MAXREDIRS => 10,
    //         CURLOPT_TIMEOUT => 30,
    //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //         CURLOPT_CUSTOMREQUEST => "POST",
    //         CURLOPT_POSTFIELDS => $data,
    //         CURLOPT_HTTPHEADER => array(
    //             "content-type: application/json",
    //             "XBKey: $api_key"
    //         ),
    //     ));

    //     $response = curl_exec($curl);
    //     $err = curl_error($curl);
    //     curl_close($curl);

    //     $response = json_decode($response);

    //     if (empty($response) || empty($response->CargoManifestDetails->ChildShipmentDetails)) {
    //         $this->error = !empty($response->CargoManifestDetails->ReturnMessage) ? $response->CargoManifestDetails->ReturnMessage : 'Internal Error';
    //         return false;
    //     }

    //     $return = array();
    //     if (!empty($shipment = $response->CargoManifestDetails->ChildShipmentDetails[0]->MPSAWBDetails)) {
    //         foreach ($shipment as $scan) {
    //             $history = array();
    //             $retn = array();

    //             $ship_status = $this->getShipStatus($scan->StatusCode);
    //             $his = array(
    //                 'event_time' => strtotime($scan->InScanDate),
    //                 'status_code' => $scan->StatusCode,
    //                 'location' => $scan->CurrentLocation,
    //                 'message' => $scan->Status,
    //                 'status' => $scan->Status,
    //                 'ship_status' => $ship_status,
    //             );

    //             $history[] = $his;

    //             $retn['history'] = $history;

    //             /*array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
    //             $retn['shipment_status'] = strtolower($history[0]['status']);*/

    //             if (!empty($scan->InScanDate))
    //                 $retn['pickup_time'] = strtotime($scan->InScanDate);

    //             if (!empty($scan->DeliveryDateTime))
    //                 $retn['delivered_time'] = strtotime($scan->DeliveryDateTime);

    //             if (!empty($scan->OFDDate)) {
    //                 $retn['ofd_attempt_1_date'] = strtotime($scan->OFDDate);
    //                 $retn['last_attempt_date'] = strtotime($scan->OFDDate);
    //             }

    //             if (!empty($scan->RTODate))
    //                 $retn['rto_mark_date'] = strtotime($scan->RTODate);

    //             if (!empty($scan->RTODeliveryDate))
    //                 $retn['rto_delivered_date'] = strtotime($scan->RTODeliveryDate);

    //             $return[$awb][$scan->ShippingId] = $retn;
    //         }

    //         $return[$awb]['status_code'] = !empty($p_response->CargoManifestDetails->ParentShipmentDetails[0]->StatusDetails[0]->StatusCode) ? $p_response->CargoManifestDetails->ParentShipmentDetails[0]->StatusDetails[0]->StatusCode : $p_response->CargoManifestDetails->ParentShipmentDetails[0]->StatusDetails[0]->StatusCode;
    //         $return[$awb]['shipment_status'] = !empty($p_response->CargoManifestDetails->ParentShipmentDetails[0]->ParentStatus) ? strtolower($p_response->CargoManifestDetails->ParentShipmentDetails[0]->ParentStatus) : strtolower($p_response->CargoManifestDetails->ParentShipmentDetails[0]->ParentStatus);
    //         $return[$awb]['current_location'] = !empty($p_response->CargoManifestDetails->ParentShipmentDetails[0]->CurrentLocation) ? $p_response->CargoManifestDetails->ParentShipmentDetails[0]->CurrentLocation : strtolower($p_response->CargoManifestDetails->ParentShipmentDetails[0]->CurrentLocation);
    //         $return[$awb]['status'] = !empty($p_response->CargoManifestDetails->ParentShipmentDetails[0]->StatusDetails[0]->Status) ? $p_response->CargoManifestDetails->ParentShipmentDetails[0]->StatusDetails[0]->Status : strtolower($p_response->CargoManifestDetails->ParentShipmentDetails[0]->StatusDetails[0]->Status);
    //         $return[$awb]['message'] = !empty($p_response->CargoManifestDetails->ParentShipmentDetails[0]->StatusDetails[0]->Status) ? $p_response->CargoManifestDetails->ParentShipmentDetails[0]->StatusDetails[0]->Status : strtolower($p_response->CargoManifestDetails->ParentShipmentDetails[0]->StatusDetails[0]->Status);
    //         $return[$awb]['parent_event_time'] = strtotime("today");
    //     }

    //     return $return;
    // }


    function trackOrder($awb = false)
    {
        if (!$awb)
            return false;

        $this->CI->db->select('group_concat(DISTINCT mps_number) as mps_numbers');
        $this->CI->db->where('order_type', 'cargo');
        $this->CI->db->where('awb_number', $awb);
        $q = $this->CI->db->get('order_mps');
        $mps_numbers = $q->row();

        if (empty($mps_numbers = $mps_numbers->mps_numbers))
            return false;

        $api_key = $this->api_key;

        if($this->debug)
        {
            $url = "http://49.248.221.43:803/StandardForwardStagingService.svc/CargoShipmentTracking"; // Demo
        }
        else
        {
            // $url = "http://xbclientapi.xbees.in/TrackingService.svc/CargoShipmentTracking"; // Live
            $url = "http://tracing.xbees.in/NimbusService.svc/CargoShipmentTracking"; // New Live
        }

        $data = array(
            'AWBNumber' => $awb,
            'Type' => 'Parent',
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
                "content-type: application/json",
                "XBKey: $api_key"
            ),
        ));

        $p_response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $p_response = json_decode($p_response);
        // pr($p_response);

        if (empty($p_response) || empty($p_response->CargoManifestDetails->ParentShipmentDetails))
        {
            $this->error = !empty($p_response->ParentShipmentDetails->ReturnMessage) ? $p_response->ParentShipmentDetails->ReturnMessage : 'Internal Error';
            return false;
        }

        $response = array();
        if(count(explode(",", $mps_numbers)) < 10)
        {
            $data = array(
                'AWBNumber' => $mps_numbers,
                'Type' => 'MPS',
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
                    "content-type: application/json",
                    "XBKey: $api_key"
                ),
            ));

            $response = curl_exec($curl);
            $err = curl_error($curl);
            curl_close($curl);

            $response = json_decode($response);

            if (empty($response) || empty($response->CargoManifestDetails->ChildShipmentDetails))
            {
                $this->error = !empty($response->CargoManifestDetails->ReturnMessage) ? $response->CargoManifestDetails->ReturnMessage : 'Internal Error';
                return false;
            }
        }
        else
        {
            $mps_numbers = explode(",", $mps_numbers);
            $mps_arr = array_chunk($mps_numbers, 10, 1);
            foreach ($mps_arr as $mps_value) {
                $mps_numbers_chunk = implode(",", $mps_value);

                $data = array(
                    'AWBNumber' => $mps_numbers_chunk,
                    'Type' => 'MPS',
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
                        "content-type: application/json",
                        "XBKey: $api_key"
                    ),
                ));

                $response_chunk = curl_exec($curl);
                $err = curl_error($curl);
                curl_close($curl);

                $response_chunk = json_decode($response_chunk);

                if (empty($response_chunk) || empty($response_chunk->CargoManifestDetails->ChildShipmentDetails)) {
                    continue;
                }

                if(empty($response)) {
                    $response = $response_chunk;
                } else if(!empty($response->CargoManifestDetails->ChildShipmentDetails[0]->MPSAWBDetails)) {
                    $response->CargoManifestDetails->ChildShipmentDetails[0]->MPSAWBDetails = array_merge($response->CargoManifestDetails->ChildShipmentDetails[0]->MPSAWBDetails, $response_chunk->CargoManifestDetails->ChildShipmentDetails[0]->MPSAWBDetails);
                }
            }
        }

        if (defined('print_tracking') && print_tracking == 'yes') {
            pr($response);
        }

        $return = array();
        if (!empty($shipment = $response->CargoManifestDetails->ChildShipmentDetails[0]->MPSAWBDetails)) {
            foreach ($shipment as $scan) {
                $history = array();
                $retn = array();

                $ship_status = $this->getShipStatus($scan->StatusCode);
                $his = array(
                    'event_time' => !empty($scan->InScanDate) ? strtotime($scan->InScanDate) : time(),
                    'status_code' => $scan->StatusCode,
                    'location' => $scan->CurrentLocation,
                    'message' => $scan->Status,
                    'status' => $scan->Status,
                    'ship_status' => $ship_status,
                    
                );

                $history[] = $his;

                $retn['history'] = $history;

                /*array_multisort(array_column($history, 'event_time'), SORT_DESC, $history);
                $retn['shipment_status'] = strtolower($history[0]['status']);*/

                if (!empty($scan->InScanDate))
                    $retn['pickup_time'] = strtotime($scan->InScanDate);

                if (!empty($scan->DeliveryDateTime))
                    $retn['delivered_time'] = strtotime($scan->DeliveryDateTime);

                if (!empty($scan->OFDDate)) {
                    $retn['ofd_attempt_1_date'] = strtotime($scan->OFDDate);
                    $retn['last_attempt_date'] = strtotime($scan->OFDDate);
                }

                if (!empty($scan->RTODate))
                    $retn['rto_mark_date'] = strtotime($scan->RTODate);

                if (!empty($scan->RTODeliveryDate))
                    $retn['rto_delivered_date'] = strtotime($scan->RTODeliveryDate);

                $return[$awb][$scan->ShippingId] = $retn;
            }

            $p_response = !empty($p_response->CargoManifestDetails->ParentShipmentDetails[0]) ? $p_response->CargoManifestDetails->ParentShipmentDetails[0] : [];

            $return[$awb]['shipment_status'] = !empty($p_response->StatusDetails[0]->StatusCode) ? $this->getShipStatus($p_response->StatusDetails[0]->StatusCode) : strtolower($history[0]['ship_status']);
            $return[$awb]['status_code'] = !empty($p_response->StatusDetails[0]->StatusCode) ? $p_response->StatusDetails[0]->StatusCode : $history[0]['status_code'];
            $return[$awb]['current_location'] = !empty($p_response->CurrentLocation) ? $p_response->CurrentLocation : $history[0]['location'];
            //$return[$awb]['current_location'] = !empty($p_response->CargoManifestDetails->ParentShipmentDetails[0]->CurrentLocation) ? $p_response->CargoManifestDetails->ParentShipmentDetails[0]->CurrentLocation : strtolower($p_response->CargoManifestDetails->ParentShipmentDetails[0]->CurrentLocation);
            $return[$awb]['status'] = !empty($p_response->StatusDetails[0]->Status) ? $p_response->StatusDetails[0]->Status : $history[0]['status'];
            $return[$awb]['message'] = !empty($p_response->StatusDetails[0]->Status) ? $p_response->StatusDetails[0]->Status : $history[0]['message'];
            $return[$awb]['event_time'] = $history[0]['event_time'];
            $return[$awb]['edd'] = !empty($p_response->EDD) ? $p_response->EDD : '';
            $return[$awb]['parent_event_time'] = strtotime("today");
        }

        if (defined('print_tracking') && print_tracking == 'yes') {
            pr($return);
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
            case 'inscanpending':
                $ship_status = 'pending pickup';
                break;
            case 'pud':
            case 'pkd':
            case 'it':
            case 'rad':
            case 'lost':
            case 'std':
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
            default:
                $ship_status = '';
        }

        return $ship_status;
    }


    ////  more than 100 mps function below

    function createOrder($order = array())
    {
            if (empty($order)) {
                $this->error = 'Invalid Order';
                return false;
            }

            $cargo_awb_ids = [];
            $api_key = $this->api_key;
            $courier_id = $this->courier_id;

            $ord = $order['order'];
            $seller = $order['seller'];
            $products = $order['products'];
            $pickup = $order['pickup'];
            $rto = (!empty($order['rto'])) ? $order['rto'] : $pickup;
            $invoices = $order['invoices'];

            $order_id = $ord->id;
            $user_id = $ord->user_id;
            $warehouse_id = $pickup->id;
            $rto_warehouse_id = $rto->id;

            $this->CI->load->library('franchise_lib');
             $value = $this->CI->franchise_lib->login_role($user_id);
             $loginrole = $value->login_role;

            //get AWB no from DB
            if(empty($ord->awb_numbers)) {
                $this->CI->db->where('courier_id', $courier_id);
                $this->CI->db->where('used', '0');
                $this->CI->db->where('is_parent_child', 'parent');
                $this->CI->db->limit(1);
                $q = $this->CI->db->get('cargo_awb_list');
                $parent_awb_row = $q->row();

                if (empty($parent_awb_row)) {
                    $this->error = 'Parent AWB list empty';
                    return false;
                }

                $count = array_sum(array_column($products, 'product_qty'));

                $this->CI->db->where('courier_id', $courier_id);
                $this->CI->db->where('used', '0');
                $this->CI->db->where('is_parent_child', 'child');
                $this->CI->db->limit($count);
                $q = $this->CI->db->get('cargo_awb_list');
                $child_awb_rows = $q->result();

                if (empty($child_awb_rows) && count($child_awb_rows) != $count) {
                    $this->error = 'Child AWB list empty';
                    return false;
                }

                $parent_awb = $parent_awb_row->awb_number;
                $cargo_awb_ids[] = $parent_awb_row->awb_number;
                $mpsno = [];
                $orderProductIds = [];
                $hsnDetails = [];
                if (!empty($products)) {
                    $j = 0;
                    foreach ($products as $product) {
                        $sgst = 0.0;
                        $cgst = 0.0;
                        $igst = 0.0;

                        if($product->product_price) {
                            $product_price = $product->product_price;
                            $product_tax_per = $product->product_tax_per;
                           if($loginrole == 1) {                              
                                $fbatax = ($product_price * 18) / 100;
                                if($fbatax) {
                                    if(strtolower($ord->shipping_state) == strtolower($seller->seller_state)) {
                                        $fsgst = $fcgst = ($fbatax/2);
                                    } else {
                                        $figst = $fbatax;
                                    }
                                }
                            } else {                               
                                $tax = ($product_price * $product_tax_per) / 100;
                                if($tax) {
                                    if(strtolower($ord->shipping_state) == strtolower($seller->seller_state)) {
                                        $sgst = $cgst = ($tax / 2);
                                    } else {
                                        $igst = $tax;
                                    }
                                }
                            }
                        }
                        if($loginrole == 1) {
                            $tax = round($fbatax, 1);
                            $sgst = round($fsgst, 1);
                            $cgst = round($fcgst, 1);
                            $igst = round($figst, 1);
                        } else {
                            $tax = round($tax, 1);
                            $sgst = round($sgst, 1);
                            $cgst = round($cgst, 1);
                            $igst = round($igst, 1);
                        }

                        for ($i=0; $i < $product->product_qty; $i++) {
                            if(empty($child_awb_rows[$i]->awb_number)) {
                                $this->error = 'Child AWBs less than no of boxes.';
                                return false;
                            }

                            $child_awb = $child_awb_rows[$j]->awb_number;
                            $cargo_awb_ids[] = $child_awb_rows[$j]->awb_number;

                            $mpsno[] = array(
                                'ShippingId' => $child_awb,
                                'Length' => $product->product_length,
                                'Breadth' => $product->product_breadth,
                                'Height' => $product->product_height,
                                'LBHUnit' => "CM",
                                'MPSValue' => 0,
                                'PhysicalWeight' => ($product->product_weight) ? (round($product->product_weight / 1000, 2)) : 1,
                                "PhysicalWeightUnit" => "KG"
                            );

                            $orderProductIds[$child_awb] = $product->id;

                            $hsnDetails[] = array(
                                "HSNCode" => $product->product_hsn_code,
                                "ProductCategory" => "Others",
                                "ProductDescription" => "Product Description",
                                "TaxableValue" => !empty($product->product_price) ? $product->product_price : 0,
                                "SGSTAmount" => $sgst,
                                "CGSTAmount" => $cgst,
                                "IGSTAmount" => $igst,
                                "Discount" => 0.0,
                                "GSTTaxRateCGSTN" => 0.0,
                                "GSTTaxRateSGSTN" => 0.0,
                                "GSTTAXRateIGSTN" => 0.0,
                                "GSTTaxTotal" => $tax
                            );

                            $j++;
                        }
                    }
                }
            } else {   
                $parent_awb = $ord->awb_numbers->parent_awb ?? '';
                if(empty($parent_awb)) {
                    $this->error = 'Parent AWB Not Found.';
                    return false;
                }

                $cargo_awb_ids[] =$parent_awb;
                $child_awbs = array_values(array_filter($ord->awb_numbers->awb_numbers ?? []));
                $mpsno = [];
                $orderProductIds = [];
                $hsnDetails = [];
                if (!empty($products)) {
                    $j = 0;
                    foreach ($products as $product) {
                        for ($i=0; $i < $product->product_qty; $i++) {
                            if(empty($child_awbs[$j])) {
                                $this->error = 'Child AWBs less than no of boxes.';
                                return false;
                            }

                            $child_awb = $child_awbs[$j];
                            $cargo_awb_ids[] =$child_awbs[$j];

                            $mpsno[] = array(
                                'ShippingId' => $child_awb,
                                'Length' => $product->product_length,
                                'Breadth' => $product->product_breadth,
                                'Height' => $product->product_height,
                                'LBHUnit' => "CM",
                                'MPSValue' => 0,
                                'PhysicalWeight' => ($product->product_weight) ? (round($product->product_weight / 1000, 2)) : 1,
                                "PhysicalWeightUnit" => "KG"
                            );

                            $orderProductIds[$child_awb] = $product->id;

                            $hsnDetails[] = array(
                                "HSNCode" => $product->product_hsn_code,
                                "ProductCategory" => "Others",
                                "ProductDescription" => "Product Description",
                                "TaxableValue" => 0
                            );

                            $j++;
                        }
                    }
                }
            }

            $gstMultiSellerInfo = [];
            if (!empty($invoices)) {
                $hsnDetailsChunk = array_chunk($hsnDetails, 50);
                $hsnDetailsNew = array();
                foreach($hsnDetailsChunk as $hsnDetails){
                    $hsnDetailsNew = $hsnDetails;
                }

                foreach ($invoices as $key => $invoice) {
                    $gstMultiSellerInfo[] = array(
                        "InvoiceNo" => $invoice->invoice_number,
                        "InvoiceDate" => !empty($invoice->invoice_date) ? date('d-m-Y', strtotime($invoice->invoice_date)) : '',
                        "InvoiceValue" => $invoice->invoice_value,
                        "IsSellerRegUnderGST" => "Yes",
                        "SellerGSTRegNumber" => ($seller->seller_gst_number) ? $seller->seller_gst_number : "0",
                        "BuyerGSTRegNumber" => ($ord->shipping_gst_number) ? $ord->shipping_gst_number : "0",
                        "SupplyStatePlace" => $ord->shipping_state,
                        "EBN" => $invoice->ebill_number,
                        "EBNExpiryDate" => !empty($invoice->ebill_expiry_date) ? date('d-m-Y 10:00:00', strtotime($invoice->ebill_expiry_date)) : '',
                        "SellerName" => $seller->seller_name,
                        "SellerAddress" => str_replace(',', ' ', (!empty($seller->seller_address) ? $seller->seller_address : '')),
                        "SellerPincode" => $seller->seller_pincode,
                        "SupplySellerStatePlace" => $seller->seller_state,
                        "Unit" => "KG",
                        "HSNDetails" => $hsnDetailsNew
                    );
                }
            }

            $return = array();
            $mpsnoChunk = array_chunk($mpsno, 50);
            foreach($mpsnoChunk as $key => $mpsno){

            $data = array(
                "ParentAWB" => $parent_awb,
                "BookingMode" => "Credit",
                "RouteMode" => "Surface",
                "Addresses" => array(
                    array(
                        "Type" => "Shipper address",
                        "CompanyName" => !empty($seller->seller_company_name) ? $seller->seller_company_name : 'NA',
                        "SPOCPersonName" => !empty($seller->seller_name) ? $seller->seller_name : 'NA',
                        "Address" => str_replace(',', ' ', (!empty($seller->seller_address) ? $seller->seller_address : '')),
                        "State" => $seller->seller_state,
                        "City" => $seller->seller_city,
                        "Pincode" => $seller->seller_pincode,
                        "MobileNo" => $seller->seller_phone,
                        "EmailID" => $seller->seller_email,
                        "TINNo" => ""
                    ),
                    array(
                        "Type" => "RTO address",
                        "CompanyName" => $rto->name,
                        "SPOCPersonName" => !empty($rto->contact_name) ? $rto->contact_name : $rto->name,
                        "Address" => str_replace(',', ' ', (!empty($rto->address_1) ? $rto->address_1 : '') . ',' . (!empty($rto->address_2) ? $rto->address_2 : '')),
                        "State" => $rto->state,
                        "City" => $rto->city,
                        "Pincode" => $rto->zip,
                        "MobileNo" => $rto->support_phone,
                        "EmailID" => $rto->support_email,
                        "TINNo" => ""
                    ),
                    array(
                        "Type" => "Consignee address",
                        "CompanyName" => !empty($ord->shipping_company_name) ? $ord->shipping_company_name : 'NA',
                        "SPOCPersonName" => $ord->shipping_fname,
                        "Address" => str_replace(',', ' ', (!empty($ord->shipping_address) ? $ord->shipping_address : '') . ',' . (!empty($ord->shipping_address_2) ? $ord->shipping_address_2 : '')),
                        "State" => $ord->shipping_state,
                        "City" => $ord->shipping_city,
                        "Pincode" => $ord->shipping_zip,
                        "MobileNo" => $ord->shipping_phone,
                        "EmailID" => $ord->shipping_email,
                        "TINNo" => ""
                    ),
                    array(
                        "Type" => "VTC delivery address",
                        "CompanyName" => !empty($ord->shipping_company_name) ? $ord->shipping_company_name : 'NA',
                        "SPOCPersonName" => $ord->shipping_fname,
                        "Address" => str_replace(',', ' ', (!empty($ord->shipping_address) ? $ord->shipping_address : '') . ',' . (!empty($ord->shipping_address_2) ? $ord->shipping_address_2 : '')),
                        "State" => $ord->shipping_state,
                        "City" => $ord->shipping_city,
                        "Pincode" => $ord->shipping_zip,
                        "MobileNo" => $ord->shipping_phone,
                        "EmailID" => $ord->shipping_email,
                        "TINNo" => ""
                    )
                ),
                "PickUpDateTime" => date('d-m-Y H:i:s'),
                "InvoiceValue" => ($ord->order_amount) ? (round($ord->order_amount, 2)) : 0.0,
                "AWBPhysicalWeight" => ($ord->package_weight) ? (round($ord->package_weight / 1000, 2)) : 0.0,
                "AWBPhysicalWeightUnit" => "KG",
                "Category" => "Others",
                "MPSCount" => $count,
                "MPSNO" => $mpsno,
                "FTCPaymentMode" => "DD",
                "VTC" => 0,
                "VTCAmount" => 0.0,
                "RoadPermit" => 1,
                "DCCopy" => 1,
                "RiskSurcharge" => "OR-Owner risk",
                "GSTMultiSellerInfo" => $gstMultiSellerInfo
            );


            $log = new Logs();
            $log->create('Generate_AWB_Cargo_' . $order_id, 'Request Data', $data, $user_id);

            $data = json_encode($data);
            // pr($data); 
            if($this->debug)
                $url = "http://49.248.221.43:803/StandardForwardStagingService.svc/AddCargoManifestDetails"; // Demo
            else
                $url = "http://tracing.xbees.in/NimbusService.svc/AddCargoManifestDetails"; // Live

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
                    "XBKey: $api_key",
                    "Content-Type: application/json",
                    "version: v1"
                ),
            ));
            $response = curl_exec($curl);
            $err = curl_error($curl);
            curl_close($curl);
            //echo $response;
            $response = json_decode($response);

            if (empty($response)) {
                $this->error = 'Internal Error';
                return false;
            }

            
            $log->create('Generate_AWB_Cargo_' .$order_id ,'Generate_AWB', $response->AWBNumber, 'Curl Error Data', $err, $user_id);
            $log->create('Generate_AWB_Cargo_' . $order_id, 'Response Data', $response, $user_id);
           
            $returnMessage = strtolower($response->ReturnMessage);
            if (empty($response->AWBNumber) || empty($response->MPSAWBNumberReturnMessage) || !in_array($returnMessage, array('successful', 'successfull'))) {
                $this->error = (!empty($response->ReturnMessage)) ? $response->ReturnMessage : 'Internal Error';
                return false;
            }
            

            $this->CI->db->where_in('awb_number', $cargo_awb_ids);
            $this->CI->db->set('used', '1');
            $this->CI->db->update('cargo_awb_list');

            // pr($response, 1);


            $return[$order_id]['status'] = 'success';
            $return[$order_id]['awb'] = $response->AWBNumber;

            $return[$order_id]['order_product_id'] = $orderProductIds;

            foreach ($response->MPSAWBNumberReturnMessage as $pkg) {
                $returnMessagepck = strtolower($pkg->ReturnMessage);
                if( !in_array($returnMessagepck, array('successful', 'successfull'))){
                        
                    $this->error = (!empty($pkg->ReturnMessage)) ? $pkg->ReturnMessage : 'Internal Error';
                    return false;
                }else{
                    $return[$order_id]['child_awb'][] = $pkg->ShippingId;
                }
            }

        } /// array chunk loop is close

        return $return;
    }

}