<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Orders extends User_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('orders_lib');

        $this->load->library('user_lib');
        $user = $this->user_lib->getByID($this->user->user_id);
        if($user->is_franchise != 'yes' && $user->login_role != '1')
        {
            redirect('dash', true);
        }
    }

    function create($id = false)
    {
        redirect('franchisee/orders/create_cargo', true);
        // $this->layout('orders/create');
    }

    function create_document($id = false)
    {
        redirect('franchisee/orders/create_cargo', true);
        // $this->layout('orders/create_document');
    }

    function create_cargo($id = false)
    {
        $this->data['order_type'] = 'new';

        if ($id) {
            $order = $this->orders_lib->getByID($id);
            if(strtolower($order->order_type) != 'cargo'){
                $this->session->set_flashdata('error', 'Invalid Order Id');
                redirect('orders/cargo', true);
            }
            if (empty($order) || $order->user_id != $this->user->account_id) {
                $this->session->set_flashdata('error', 'Not Found');
                redirect('orders/cargo', true);
            }

            if ($order->fulfillment_status != 'new') {
                $this->session->set_flashdata('error', 'Order is not editable');
                redirect('orders/cargo', true);
            }
            $this->data['order'] = $order;
            //get order products

            $cargo_sellers = $this->orders_lib->getCargoSeller($order->id);
            $this->data['cargo_sellers'] = @$cargo_sellers[0];

            $products = $this->orders_lib->getOrderProducts($order->id);
            $this->data['product'] = $products;

            $this->data['login_role'] = $this->user->login_role;

            $cargo_invoices = $this->orders_lib->getOrderInvoice($order->id);
            $this->data['invoice'] = $cargo_invoices;

            $this->data['order_id'] = $id;

            /*echo "<pre>"; print_r($order);
            echo "<pre>"; print_r($cargo_sellers);
            echo "<pre>"; print_r($products);
            echo "<pre>"; print_r($cargo_invoices);
            die;*/
        }

        if ($id)
            $this->data['order_type'] = 'edit';

        $this->createUpdateCargoOrder();
    }

    private function createUpdateCargoOrder()
    {
        // pr($_POST,1);
        $this->load->library('form_validation');

        $this->form_validation->set_message('alpha_numeric_spaces', 'Only Characters, Numbers & Spaces are allowed in %s');

        $config = array(
            array(
                'field' => 'order_id',
                'label' => 'Order ID',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'seller_name',
                'label' => 'Consignor Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'seller_company_name',
                'label' => 'Company Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'seller_address',
                'label' => 'Consignor Address',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'seller_phone',
                'label' => 'Consignor Phone',
                'rules' => 'trim|required|exact_length[10]|numeric',
            ),
            array(
                'field' => 'seller_city',
                'label' => 'Consignor City',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'seller_state',
                'label' => 'Consignor State',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'seller_pincode',
                'label' => 'Consignor Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric',
            ),
           
            array(
                'field' => 'consignee_name',
                'label' => 'Consignee Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'consignee_company_name',
                'label' => 'Company Name',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'consignee_address',
                'label' => 'Consignee Address',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'consignee_phone',
                'label' => 'Consignee Phone',
                'rules' => 'trim|required|exact_length[10]|numeric',
            ),
            array(
                'field' => 'consignee_city',
                'label' => 'Consignee City',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'consignee_state',
                'label' => 'Consignee State',
                'rules' => 'trim|required',
            ),
            array(
                'field' => 'consignee_pincode',
                'label' => 'Consignee Pincode',
                'rules' => 'trim|required|exact_length[6]|numeric',
            ),
            
            array(
                'field' => 'no_of_invoices',
                'label' => 'Number of Invoices',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'invoice_value',
                'label' => 'Total Shipment Declared Value',
                'rules' => 'trim|required|numeric',
            ),
            array(
                'field' => 'no_of_boxes',
                'label' => 'Number of Boxes',
                'rules' => 'trim|required|numeric',
            )
        );


        if($this->user->login_role == '1')
         {
             $config = array(
                 array(
                     'field' => 'seller_gst_number',
                     'label' => 'Seller GST Number',
                     'rules' => 'trim|callback_validate_gst_number'
                 ),
                 array(
                     'field' => 'consignee_gst_number',
                     'label' => 'Consignee GST Number',
                     'rules' => 'trim|callback_validate_gst_number'
                 ),
                 
             );
         }
        //  else
        //  {
        //      $config = array(
        //          array(
        //              'field' => 'seller_gst_number',
        //              'label' => 'Seller GST Number',
        //              'rules' => 'trim|exact_length[15]|alpha_numeric|required'
        //          ),
        //          array(
        //              'field' => 'consignee_gst_number',
        //              'label' => 'Consignee GST Number',
        //              'rules' => 'trim|exact_length[15]|alpha_numeric|required'
        //          ),
        //      );
        //  }

        $products = $this->input->post('products');
        if($this->user->login_role != '1')
         {
        $count_products = !empty(($products)) ? (count($products)-1) : 0;
        for ($i = 0; $i <= $count_products; $i++) {
            $r = $i + 1;
            $config[] = array(
                'field' => "products[{$i}]product_name",
                'label' => "Box Name({$r})",
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => "products[{$i}]product_hsn_code",
                'label' => "HSN Code({$r})",
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => "products[{$i}]product_lbh_unit",
                'label' => "LBH Unit({$r})",
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => "products[{$i}]product_length",
                'label' => "Length({$r})",
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => "products[{$i}]product_breadth",
                'label' => "Breadth({$r})",
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => "products[{$i}]product_height",
                'label' => "Height({$r})",
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => "products[{$i}]product_weight_unit",
                'label' => "Weight Unit({$r})",
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => "products[{$i}]product_weight",
                'label' => "Weight({$r})",
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => "products[{$i}]product_qty",
                'label' => "No of Boxes({$r})",
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => "products[{$i}]product_price",
                'label' => "Price({$r})",
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => "products[{$i}]product_tax_per",
                'label' => "Tax({$r})",
                'rules' => 'trim|required'
            );
        }
    }

        $invoices = $this->input->post('invoice');
        /*$count_invoice = !empty(($invoices)) ? (count($invoices)-1) : 0;
        for ($i = 0; $i <= $count_invoice; $i++) {
            $r = $i + 1;
            $config[] = array(
                'field' => "invoice[{$i}]invoice_number",
                'label' => "Invoice Number({$r})",
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => "invoice[{$i}]invoice_date",
                'label' => "Invoice Date({$r})",
                'rules' => 'trim|required'
            );
            $config[] = array(
                'field' => "invoice[{$i}]invoice_value",
                'label' => "Invoice Value({$r})",
                'rules' => 'trim|required'
            );
        }*/

        // echo "<pre>"; print_r($_POST); die;

        $this->form_validation->set_rules($config);

        if ($this->form_validation->run()) {
            // pr($_POST);

            $no_of_invoices = $this->input->post('no_of_invoices');
            $order_invoice_value = $this->input->post('invoice_value');
            $no_of_boxes = $this->input->post('no_of_boxes');

            $save_product = array();
            $save_invoice = array();
            $product_weight = 0;
            $product_qty = 0;
            $invoice_value = 0;

            foreach ($products as $product) {
                $error = '';

                $inch_to_cm = 1;
                $kg_to_gram = 1;

                if($this->user->login_role != '1')
                 {
                if(!is_numeric($product['product_hsn_code'])) {
                    $error = 'Only numeric value allowed for HSN Code';
                } else if(!is_numeric($product['product_length'])) {
                    $error = 'Only numeric value allowed for Product Length';
                } else if(!is_numeric($product['product_breadth'])) {
                    $error = 'Only numeric value allowed for Product Breadth';
                } else if(!is_numeric($product['product_height'])) {
                    $error = 'Only numeric value allowed for Product Height';
                } else if(!is_numeric($product['product_weight'])) {
                    $error = 'Only numeric value allowed for Product Weight';
                } else if(!is_numeric($product['product_qty'])) {
                    $error = 'Only numeric value allowed for No of Boxes';
                }
            }

                if($error) {
                    $this->data['error'] = $error;

                    if (!empty($this->input->post('products')))
                        $this->data['product'] = $this->input->post('products');

                    if (!empty($this->input->post('invoice')))
                        $this->data['invoice'] = $this->input->post('invoice');

                    $this->layout('orders/create_cargo');
                    return;
                }

                if(strtolower($product['product_lbh_unit']) == 'inch') {
                    $inch_to_cm = 2.54;
                }

                if(strtolower($product['product_weight_unit']) == 'kg') {
                    $kg_to_gram = 1000;
                }

                $save_product[] = array(
                    'product_name'          => $product['product_name'],
                    'product_qty'           => $product['product_qty'],
                    'product_sku'           => $product['product_name'],
                    'product_hsn_code'      => $product['product_hsn_code'],
                    'product_length'        => (int) ($product['product_length'] * $inch_to_cm),
                    'product_breadth'       => (int) ($product['product_breadth'] * $inch_to_cm),
                    'product_height'        => (int) ($product['product_height'] * $inch_to_cm),
                    'product_lbh_unit'      => $product['product_lbh_unit'],
                    'product_weight'        => $product['product_weight'] * $kg_to_gram,
                    'product_weight_unit'   => $product['product_weight_unit'],
                    'product_price'         => $product['product_price'],
                    'product_tax_per'       => $product['product_tax_per'],
                );

                $product_weight += ($product['product_qty'] * $product['product_weight']) * $kg_to_gram;
                $product_qty += $product['product_qty'];
            }
            // pr($product_weight,1);

            if($no_of_boxes != $product_qty) {
                $this->data['error'] = 'Mismatch Total No of Boxes.';

                if (!empty($this->input->post('products')))
                    $this->data['product'] = $this->input->post('products');

                if (!empty($this->input->post('invoice')))
                    $this->data['invoice'] = $this->input->post('invoice');

                $this->layout('orders/create_cargo');
                return;
            }

            if($order_invoice_value && $order_invoice_value > 49999) {
                if(empty($this->input->post('seller_gst_number')) || empty($this->input->post('consignee_gst_number'))) {
                    $this->data['error'] = 'GST Details Required';

                    if (!empty($this->input->post('products')))
                        $this->data['product'] = $this->input->post('products');

                    if (!empty($this->input->post('invoice')))
                        $this->data['invoice'] = $this->input->post('invoice');

                    $this->layout('orders/create_cargo');
                    return;
                }
            }

            foreach ($invoices as $invoice) {
                if(empty($invoice['invoice_number']) || empty($invoice['invoice_date']) || empty($invoice['invoice_value'])) {
                    $this->data['error'] = 'Invalid Invoice Details';

                    if (!empty($this->input->post('products')))
                        $this->data['product'] = $this->input->post('products');

                    if (!empty($this->input->post('invoice')))
                        $this->data['invoice'] = $this->input->post('invoice');

                    $this->layout('orders/create_cargo');
                    return;
                } else if($invoice['invoice_value'] > 49999 && empty($invoice['ebill_number'])) {
                    $this->data['error'] = 'EBN Number Required';

                    if (!empty($this->input->post('products')))
                        $this->data['product'] = $this->input->post('products');

                    if (!empty($this->input->post('invoice')))
                        $this->data['invoice'] = $this->input->post('invoice');

                    $this->layout('orders/create_cargo');
                    return;
                } else if (!empty($invoice['ebill_number']) &&  strlen((string)$invoice['ebill_number']) != 12) {
                    $this->data['error'] = 'Please enter 12 digit valid EBN number';
                  
                    $this->layout('orders/create_cargo');
                    return;

                } else if($invoice['invoice_value'] > 49999 && empty($invoice['ebill_expiry_date'])) {
                    $this->data['error'] = 'EBN Expiry Required';

                    if (!empty($this->input->post('products')))
                        $this->data['product'] = $this->input->post('products');

                    if (!empty($this->input->post('invoice')))
                        $this->data['invoice'] = $this->input->post('invoice');

                    $this->layout('orders/create_cargo');
                    return;
                } else if($invoice['invoice_value'] > 49999 && (time() > strtotime($invoice['ebill_expiry_date']))) {
                    $this->data['error'] = 'Invalid EBN Expiry Date';

                    if (!empty($this->input->post('products')))
                        $this->data['product'] = $this->input->post('products');

                    if (!empty($this->input->post('invoice')))
                        $this->data['invoice'] = $this->input->post('invoice');

                    $this->layout('orders/create_cargo');
                    return;
                } else if ($invoice['invoice_value'] > 49999 && !empty($invoice['ebill_number'])){
                    // call lib
                    $this->load->library('customer_lib');
                    $ebn_response = $this->customer_lib->validateEbnThroughApi($invoice['ebill_number']);
                    if((!$ebn_response->isValid) && $ebn_response->statusCode!='200'){
                        $this->data['error'] = $ebn_response->ebnMessage;
                        $this->layout('orders/create_cargo');
                        return;
                    }
                    $invoice['ebill_expiry_date'] =  ($ebn_response->validUpto) ? $ebn_response->validUpto : $invoice['ebill_expiry_date'];
                }

                $save_invoice[] = array(
                    'invoice_number'    => $invoice['invoice_number'],
                    'invoice_date'      => date('Y-m-d', strtotime($invoice['invoice_date'])),
                    'invoice_value'     => $invoice['invoice_value'],
                    'ebill_number'      => $invoice['ebill_number'],
                    'ebill_expiry_date' => !empty($invoice['ebill_expiry_date']) ? date('Y-m-d', strtotime($invoice['ebill_expiry_date'])) : ''
                );

                $invoice_value += $invoice['invoice_value'];
            }

            if($order_invoice_value != $invoice_value) {
                $this->data['error'] = 'Mismatch Total Invoice Value.';

                if (!empty($this->input->post('products')))
                    $this->data['product'] = $this->input->post('products');

                if (!empty($this->input->post('invoice')))
                    $this->data['invoice'] = $this->input->post('invoice');

                $this->layout('orders/create_cargo');
                return;
            }

            $cargo_seller_save = array(
                'user_id'               => $this->user->account_id,
                'seller_name'           => $this->input->post('seller_name'),
                'seller_company_name'   => $this->input->post('seller_company_name'),
                'seller_address'        => $this->input->post('seller_address'),
                'seller_phone'          => $this->input->post('seller_phone'),
                'seller_email'          => $this->input->post('seller_email'),
                'seller_city'           => $this->input->post('seller_city'),
                'seller_state'          => $this->input->post('seller_state'),
                'seller_country'        => 'India',
                'seller_pincode'        => $this->input->post('seller_pincode'),
                'seller_gst_number'     => strtoupper($this->input->post('seller_gst_number'))
            );

            $order_save = array(
                'order_id'              => $this->input->post('order_id'),
                'order_type'            => 'cargo',
                'order_amount'          => $order_invoice_value,
                'order_payment_type'    => $this->input->post('payment_method'),
                'shipping_fname'        => $this->input->post('consignee_name'),
                'shipping_lname'        => '',
                'shipping_company_name' => $this->input->post('consignee_company_name'),
                'shipping_address'      => $this->input->post('consignee_address'),
                'shipping_phone'        => $this->input->post('consignee_phone'),
                'shipping_email'        => $this->input->post('consignee_email'),
                'shipping_city'         => $this->input->post('consignee_city'),
                'shipping_state'        => $this->input->post('consignee_state'),
                'shipping_country'      => 'India',
                'shipping_zip'          => $this->input->post('consignee_pincode'),
                'shipping_gst_number'   => strtoupper($this->input->post('consignee_gst_number')),
                'package_weight'        => $product_weight,
                'no_of_invoices'        => $no_of_invoices,
                'invoice_value'         => $order_invoice_value,
                'no_of_boxes'           => $no_of_boxes
            );

            // pr($order_save, 1);
            // pr($save_product, 1);
            // pr($save_invoice, 1);
            switch ($this->data['order_type']) {
                case 'new':
                    $order_save['user_id'] = $this->user->account_id;
                    $order_save['order_date'] = time();

                    //insert the product and get the order ID
                    $order_id = $this->orders_lib->insertOrder($order_save);

                    $cargo_seller_save['order_id'] = $order_id;
                    $this->orders_lib->insertCargoSeller($cargo_seller_save);
                    break;
                case 'edit':
                    $order_id = $this->data['order_id'];

                    $this->orders_lib->update($order_id, $order_save);

                    //delete existing products for this order
                    $this->orders_lib->deleteOrderProduct($order_id);

                    //delete existing invoices for this order
                    $this->orders_lib->deleteOrderInvoice($order_id);

                    $cargo_seller_save['order_id'] = $order_id;
                    $this->orders_lib->updateCargoSeller($order_id, $cargo_seller_save);
                    break;
                default:
            }

            foreach ($save_product as $single_product) {
                $single_product['order_id'] = $order_id;
                $this->orders_lib->insertProduct($single_product);
            }

            foreach ($save_invoice as $single_invoice) {
                $single_invoice['order_id'] = $order_id;
                $this->orders_lib->insertInvoice($single_invoice);
            }

            $this->session->set_flashdata('success', 'Order Saved');
            redirect('orders/cargo', true);
        } else {
            $this->data['error'] = validation_errors();

            if (!empty($this->input->post('products')))
                $this->data['product'] = $this->input->post('products');

            if (!empty($this->input->post('invoice')))
                $this->data['invoice'] = $this->input->post('invoice');
        }

        $this->layout('orders/create_cargo');
    }

    public function validate_gst_number($gst_number) 
     {
         
         if (empty($gst_number)) {
             return true;
         }
         if ($gst_number === 'URP') {
             return true;
         }
         if (strlen($gst_number) === 15 && ctype_alnum($gst_number)) {
             return true;
         }
         $this->form_validation->set_message('validate_gst_number', 'The GST must be a valid 15-character alphanumeric GST number or "URP".');
         return false;
     }

    function get_consigner() {
        $json = [];
        $search = $this->input->get('searchTerm');
        if (!empty($search)) {
            $this->load->library('cargo_seller_lib');
            $consigner_details = $this->cargo_seller_lib->getConsignerList($search, $this->user->account_id);
            if (!empty($consigner_details)) {
                foreach ($consigner_details as $ul) {
                    $json[] = ['id' => $ul->id, 'text' => $ul->seller_name . '(' . $ul->seller_company_name . ')'];
                }
            }
        }

        echo json_encode($json); exit();
    }

    function get_consigner_by_id() {
        $json = [];
        $id = $this->input->post('id');
        if (!empty($id)) {
            $this->load->library('cargo_seller_lib');
            $consigner_details = $this->cargo_seller_lib->getConsignerListById($id, $this->user->account_id);
            // pr($consigner_details, 1);
            if (!empty($consigner_details)) {
                $json = $consigner_details;
            }
        }

        echo json_encode($json); exit();
    }
}