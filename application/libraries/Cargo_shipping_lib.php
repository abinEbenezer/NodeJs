<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cargo_shipping_lib extends MY_lib
{

    public function __construct()
    {
        parent::__construct();

        $this->CI->load->model('orders_model');
    }

    public function __call($method, $arguments)
    {
        if (!method_exists($this->CI->orders_model, $method)) {
            throw new Exception('Undefined method orders_model::' . $method . '() called');
        }

        return call_user_func_array([$this->CI->orders_model, $method], $arguments);
    }

    function processCargoShipment($order_id = false, $courier_id = false, $user_id = false, $warehouse_id = false, $rto_warehouse_id = false)
    {
        if (!$order_id)
            return false;

        $order = $this->getByID($order_id);
        if (empty($order)) {
            $this->error = 'Order details not available.';
            return false;
        }


        $order_payment_type = !empty($order->order_payment_type) ? $order->order_payment_type : '';
        $order_amount = !empty($order->order_amount) ? $order->order_amount : '';
        $collectable_amount = !empty($order->collectable_amount) ? $order->collectable_amount : '';

        //get order products
        $order_products = $this->getOrderProducts($order_id);

        //get order invoices
        $order_invoices = $this->getOrderInvoice($order_id);

        //get warehouse details
        $this->CI->load->library('warehouse_lib');
        $warehouse = $this->CI->warehouse_lib->getByID($warehouse_id);

        $cargo_seller = $this->getCargoSeller($order_id);
        if (empty($cargo_seller)) {
            $this->error = 'Seller details not available.';
            return false;
        }

        $cargo_seller = $cargo_seller[0];

        //get warehouse details
        $this->CI->load->library('warehouse_lib');

        if ($warehouse_id != '0') {
            $warehouse = $this->CI->warehouse_lib->getByID($warehouse_id);
        } else {
            $warehouse = $this->CI->warehouse_lib->getUserWarehouse($order->user_id);
        }

        $rto_warehouse = array();
        $is_rto_different = false;

        if ($rto_warehouse_id == '0' || $warehouse_id == $rto_warehouse_id) {
            $rto_warehouse = $warehouse;
            $is_rto_different = false;
        } else {
            $rto_warehouse = $this->CI->warehouse_lib->getByID($rto_warehouse_id);
            $is_rto_different = true;
        }

        //get user details
        $this->CI->load->library('user_lib');
        $user = $this->CI->user_lib->getByID($order->user_id);
        if (empty($user))
            return false;

        //get courier details
        $this->CI->load->library('courier_lib');
        if ($order->courier_id != '0') {
            $courier = $this->CI->courier_lib->getByID($order->courier_id);
        } else {
            $courier = $this->CI->courier_lib->getByID($courier_id);
        }

        if (empty($courier))
            return false;

        //combine the data

        $order = array(
            'order' => $order,
            'seller' => $cargo_seller,
            'products' => $order_products,
            'pickup' => $warehouse,
            'rto' => $rto_warehouse,
            'invoices' => $order_invoices,
        );
        //  pr($order, 1);

        $franchise = ($user->is_franchise == 'yes' || $user->login_role == '1') ? 'franchise' : '';

        $this->CI->load->library('shipping/xpressbees_cargo_beta');
        $courier = new Xpressbees_cargo_beta(array('mode' => $franchise, 'courier' => $courier));

        // if($user_id == 6046){
        //     $awb_response = $courier->morecreateOrder($order);
        // }else{
        $awb_response = $courier->createOrder($order);
        // }

        if (empty($awb_response[$order_id]['awb'])) {
            $this->error = $courier->get_error();
            return false;
        }

        /*$order_id = '708194';

        $awb_response = json_decode('{"708194":{"status":"success","awb":"94441221082763","order_product_id":{"S4441221000170":"920609","S4441221057597":"920610","S4441221082599":"920610"},"child_awb":["S4441221000170","S4441221057597","S4441221082599"]}}', 1);*/

        /*$log = new Logs();
        $log->create('b2b_api_' . $order_id, 'Response Data', $awb_response, 'xpressbees_cargo');*/

        // pr($awb_response);

        $this->CI->orders_model->updateFulfillmentStatus($order_id, 'booked');

        $parent_awb_number = $awb_response[$order_id]['awb'];

        $this->CI->load->model('shipping_model');

        //calculate shipping fees
        $this->CI->load->library('cargo_pricing_lib');

        $ship_id = 0;

        $pricing = new Cargo_pricing_lib();
        $pricing->setPlan($user->cargo_pricing_plan);
        $pricing->setCourier($courier_id);
        $pricing->setOrderId($order_id);
        // $pricing->setOrderProductId($order_product_id);
        $pricing->setOrigin($order['pickup']->zip);
        $pricing->setDestination($order['order']->shipping_zip);
        $pricing->setRscStatus($user->is_rsc);
        $pricing->setType($order['order']->order_payment_type);

        $shipping_cost = $pricing->calculateCost();
        // pr($shipping_cost,1);
        if (empty($shipping_cost)) {
            $this->error = 'Pickup pincode is not serviceable.';
            return false;
        }

        if ($shipping_cost['cargo_charges']) {
            $cargo_charges =   json_decode($shipping_cost['cargo_charges']);
            //pr( $cargo_charges ,1);
            if($cargo_charges && $cargo_charges->oda_charges > 0){
                if (($cargo_charges->oda_total) && ($cargo_charges->oda_total > 0)) {
              
                $shipping_cost['courier_charges'] = $shipping_cost['courier_charges'] - $cargo_charges->oda_total;
            }
        }
        }

        // pr($shipping_cost,1);

        //add shipping details to shipping table
        $shipping_save = array(
            'order_id' => $order_id,
            'user_id' => $user_id,
            'courier_id' => $courier_id,
            'warehouse_id' => $warehouse_id,
            'rto_warehouse_id' => $rto_warehouse_id,
            'awb_number' => $parent_awb_number,
            'ship_status' => 'booked',
            'order_type' => 'cargo',
            'business_type' => 'b2b',
            'order_payment_type' => $order_payment_type,
            'order_total_amount' => $order_amount,
            'collectable_amount' => $collectable_amount,
        );

        $shipping_save['courier_fees'] = (!empty($shipping_cost['courier_charges'])) ? $shipping_cost['courier_charges'] : 0;
        $shipping_save['cod_fees'] = (!empty($shipping_cost['cod_charges'])) ? $shipping_cost['cod_charges'] : 0;
        $shipping_save['total_fees'] = (!empty($shipping_cost['total'])) ? $shipping_cost['total'] : 0;
        $shipping_save['zone'] = (!empty($shipping_cost['zone'])) ? $shipping_cost['zone'] : '';
        $shipping_save['calculated_weight'] = (!empty($shipping_cost['calculated_weight'])) ? $shipping_cost['calculated_weight'] : 0;
        $shipping_save['cargo_charges'] = (!empty($shipping_cost['cargo_charges'])) ? $shipping_cost['cargo_charges'] : '';

        $ship_id = $this->CI->shipping_model->insert($shipping_save);
        if (empty($ship_id)) {
            $this->error = 'Unable to insert cargo shipment.';
            return false;
        }

        $order_products_arr = array();
        foreach ($order_products as $order_product) {
            $order_products_arr[$order_product->id] = $order_product;
        }

        foreach ($awb_response[$order_id]['child_awb'] as $awb_number) {
            if (empty($order_product_id = $awb_response[$order_id]['order_product_id'][$awb_number])) {
                $this->error = 'Empty order product id.';
                return false;
            }

            //add shipping mps details to order mps table
            $shipping_mps_save = array(
                'user_id' => $user_id,
                'shipment_id' => $ship_id,
                'order_id' => $order_id,
                'order_product_id' => $order_product_id,
                'courier_id' => $courier_id,
                'order_type' => 'cargo',
                'awb_number' => $parent_awb_number,
                'mps_number' => $awb_number,
                'package_weight' => !empty($order_products_arr[$order_product_id]->product_weight) ? $order_products_arr[$order_product_id]->product_weight : '',
                'package_length' => !empty($order_products_arr[$order_product_id]->product_length) ? $order_products_arr[$order_product_id]->product_length : '',
                'package_breadth' => !empty($order_products_arr[$order_product_id]->product_breadth) ? $order_products_arr[$order_product_id]->product_breadth : '',
                'package_height' => !empty($order_products_arr[$order_product_id]->product_height) ? $order_products_arr[$order_product_id]->product_height : '',
                'ship_status' => 'booked',
            );

            $this->CI->shipping_model->insert_mps($shipping_mps_save);
        }

        if (!empty($shipping_cost['courier_charges']) && $shipping_cost['courier_charges'] > 0) {
            $wallet = new Wallet_lib(array('user_id' => $user_id));
            $wallet->setAmount($shipping_cost['courier_charges']);
            $wallet->setTransactionType('debit');
            $wallet->setNotes('Cargo Freight Charges');
            $wallet->setRefID($ship_id);
            $wallet->setTxnFor('shipment');
            $wallet->setTxnRef('freight');

            //deduct wallet for fees
            $wallet->creditDebitWallet();
        }

        if (!empty($shipping_cost['cargo_charges1']['oda_total']) && $shipping_cost['cargo_charges1']['oda_total'] > 0) {
            $wallet = new Wallet_lib(array('user_id' => $user_id));
            $wallet->setAmount($shipping_cost['cargo_charges1']['oda_total']);
            $wallet->setTransactionType('debit');
            $wallet->setNotes('ODA Freight Charges');
            $wallet->setRefID($ship_id);
            $wallet->setTxnFor('shipment');
            $wallet->setTxnRef('freight');

            //deduct wallet for fees
            $wallet->creditDebitWallet();
        }

        /*if (!empty($shipping_cost['courier_charges']) && $shipping_cost['cod_charges'] > 0) {
            $wallet = new Wallet_lib(array('user_id' => $user_id));
            $wallet->setAmount($shipping_cost['cod_charges']);
            $wallet->setTransactionType('debit');
            $wallet->setNotes('Cargo COD Charges');
            $wallet->setRefID($ship_id);
            $wallet->setTxnFor('shipment');
            $wallet->setTxnRef('cod');

            //deduct wallet for fees
            $wallet->creditDebitWallet();
        }*/

        return $ship_id;
    }

    function autoInvoice($shipment_ids = false, $format = 'thermal', $user_id = false)
    {
        ini_set("pcre.backtrack_limit", "5000000");
        if (empty($shipment_ids))
            return false;

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => './temp',
            'mode' => 'utf-8',
            'margin_left' => 5,
            'margin_top' => 5,
            'margin_right' => 5,
            'margin_bottom' => 5,
        ]);

        $shipment_data = array();
        foreach ($shipment_ids as $shipment_id) {
            $order = $this->getInvoiceData($shipment_id);
            if (!in_array($order->shipment_details->ship_status, array('cancelled', 'new')))
                $shipment_data[] = $order;
        }

        if (empty($shipment_data))
            return false;

        // pr($shipment_data, 1);

        $pdf_content = $this->CI->load->view('shipping/cargo_slip', array('shipments' => $shipment_data, 'format' => $format), true);

        $mpdf->WriteHTML($pdf_content);

        $this->CI->load->library('s3');

        $directory = 'assets/cargo_slip/';
        $file_name = date('YmdHis') . '-' . rand(10, 99) . '.pdf';
        $mpdf->Output($directory . $file_name, 'F');
        $aws_file_name = $this->CI->s3->amazonS3Upload($file_name, $directory . $file_name, 'order_invoice');
        unlink($directory . $file_name);
       // $aws_file_name = base_url() . $directory . $file_name;

        return $aws_file_name;
    }

    function getInvoiceData($shipment_id = false)
    {
        $this->CI->load->library('shipping_lib');
        if (!$shipment = $this->CI->shipping_lib->getByID($shipment_id))
            return false;

        $shimmentDetails = array();

        $this->CI->load->library('orders_lib');
        $invoiceDate = $this->CI->orders_lib->createOrderInvoiceDate($shipment->user_id, $shipment_id);

        $order = $this->CI->orders_lib->getByID($shipment->order_id);

        $products = $this->CI->orders_lib->getOrderProducts($order->id);

        // $products = $this->CI->orders_lib->getOrderProductsWithGst($order->id,$shipment->user_id);

        $this->CI->load->config('pincodes');

        $this->gst_state_codes = $this->CI->config->item('gst_state_codes');
        $pincode_states = $this->CI->config->item('pincode_states');

        $destination_two_digit = substr($order->shipping_zip, 0, 2);
        $destination_state = isset($pincode_states[$destination_two_digit]) ? $pincode_states[$destination_two_digit] : false;
        $destination_state_code = array_search(strtolower($destination_state), $this->gst_state_codes);

        $warehouse = $cargo_sellers = $user = false;
        if (!empty($shipment)) {
            $this->CI->load->library('profile_lib');
            $companyDetails = $this->CI->profile_lib->getCompanyByUserID($order->user_id);

            $this->CI->load->library('courier_lib');
            $courier = $this->CI->courier_lib->getByID($shipment->courier_id);

            $this->CI->load->library('warehouse_lib');
            if ($shipment->warehouse_id == '0') {
                $warehouse = $this->CI->warehouse_lib->getUserWarehouse($order->user_id);
            } else {
                $warehouse = $this->CI->warehouse_lib->getByID($shipment->warehouse_id);
            }

            if (!empty($warehouse->gst_number)) {
                $gst_state = substr($warehouse->gst_number, 0, 2);
                $this->origin_state_code = $gst_state;
                $this->origin_state = array_key_exists($this->origin_state_code, $this->gst_state_codes) ? $this->gst_state_codes[$this->origin_state_code] : '';
            } else {
                $gst_state = array_search(strtolower($warehouse->state), $this->gst_state_codes);
                if ($gst_state) {
                    $this->origin_state_code = $gst_state;
                    $this->origin_state = $warehouse->state;
                }
            }

            //get cargo sellers
            $cargo_sellers = $this->CI->orders_lib->getCargoSeller($order->id);
            $cargo_sellers = $cargo_sellers[0];

            $this->CI->load->library('user_lib');
            $user = $this->CI->user_lib->getByID($order->user_id);
        }

        $product_order = array();
        $prod = array();
        if (!empty($products)) {
            foreach ($products as $key => $value) {
                $prod['id'] = $value->id;
                $prod['order_id'] = $value->order_id;
                $prod['product_id'] = !empty($value->product_id) ? $value->product_id : '';
                $prod['product_name'] = $value->product_name;
                $prod['product_qty'] = $value->product_qty;
                $prod['product_sku'] = $value->product_sku;
                $prod['product_price'] = $value->product_price;
                $prod['product_lbh_unit'] = $value->product_lbh_unit;
                $prod['length'] = $value->product_length;
                $prod['breadth'] = $value->product_breadth;
                $prod['height'] = $value->product_height;
                $prod['product_weight_unit'] = $value->product_weight_unit;
                $prod['product_weight'] = $value->product_weight;
                $prod['weight'] = $value->product_weight;
                $prod['igst'] = 0;
                $prod['hsn_code'] = $value->product_hsn_code;

                if (!empty($value->product_sku)) {
                    $product = $this->CI->orders_lib->getOrderProductsWith($value->product_sku, $order->user_id, "product_sku");
                    if (!empty($product)) {
                        $prod['length'] = $product->length;
                        $prod['breadth'] = $product->breadth;
                        $prod['height'] = $product->height;
                        $prod['weight'] = $product->weight;
                        $prod['igst'] = $product->igst;
                        $prod['hsn_code'] = $product->hsn_code;
                        $product_order[$key] = (object)$prod;
                        continue;
                    }
                }
                if (!empty($value->product_name)) {
                    $product = $this->CI->orders_lib->getOrderProductsWith($value->product_name, $order->user_id, "product_name");
                    if (!empty($product)) {
                        $prod['length'] = $product->length;
                        $prod['breadth'] = $product->breadth;
                        $prod['height'] = $product->height;
                        $prod['weight'] = $product->weight;
                        $prod['igst'] = $product->igst;
                        $prod['hsn_code'] = $product->hsn_code;
                        $product_order[$key] = (object)$prod;
                        continue;
                    }
                }
                $product_order[$key] = (object)$prod;
            }
        }

        $shimmentDetails['awb_number'] = $shipment->awb_number;
        $shimmentDetails['parent_awb_number'] = $shipment->parent_awb_number;
        $shimmentDetails['ship_status'] = $shipment->ship_status;
        $shimmentDetails['origin_state_code'] = $this->origin_state_code;
        $shimmentDetails['origin_state'] = $this->origin_state;
        $shimmentDetails['destination_state_code'] = $destination_state_code;
        $shimmentDetails['destination_state'] = $destination_state;

        $shimmentDetails['invoice_date'] = $invoiceDate->created;
        $shimmentDetails['invoice_number'] = $invoiceDate->invoice_number;

        $shimmentDetails['total_fees'] = $shipment->total_fees;
        $shimmentDetails['updated_charges'] = $shipment->updated_charges;

        $return = array(
            'order' => $order,
            'products' => $product_order,
            'warehouse' => $warehouse,
            'courier' => $courier,
            'company_details' => $companyDetails,
            'seller' => $cargo_sellers,
            'user' => $user,
            'shipment_details' => (object)$shimmentDetails
        );

        return (object) $return;
    }
}
