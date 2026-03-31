<?php

class Franchise_pincode_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'franchise_pincodes';
        $this->courier_table = 'courier';
    }

    function serviceablePincodesList()
    {
        $this->db->select("franchise_pincodes.pincode, franchise_pincodes.city, franchise_pincodes.state_code, franchise_pincodes.cod, franchise_pincodes.prepaid, franchise_pincodes.pickup");
        $this->db->where(" (franchise_pincodes.cod = 'Y' or franchise_pincodes.prepaid = 'Y' or franchise_pincodes.pickup = 'Y' ) ");
        $this->db->where(" courier.status = '1' ");

        $this->db->order_by('franchise_pincodes.pincode', 'asc');
        $this->db->join('courier', 'courier.id = franchise_pincodes.courier_id');

        $this->db->from($this->table);
        return $query =   $this->db->get_compiled_select();
    }

    function getPincodeService($user_id = false, $pincode = false, $method = false, $order_type = 'ecom', $courier_type = false)
    {
        if (!$pincode || !$user_id)
            return false;

        $this->db->select("franchise_pincodes.*, courier.*, courier.id AS courier_id, franchise_courier.api_field_6 as courier_order_type");

        $this->db->where('franchise_pincodes.pincode', $pincode);
        $this->db->where('courier.status', '1');
        $this->db->where('franchise_courier.status', '1');
        $this->db->where('franchise_courier.api_field_6', 'b2c');

        $this->db->where('courier.user_id', $user_id);
        $this->db->where('courier.order_type', $order_type);
        
        if($courier_type != '') { $this->db->where('courier.courier_type', $courier_type); }

        if (strtoupper($method) == 'PREPAID')
            $this->db->where('franchise_pincodes.prepaid', 'Y');
        else
            $this->db->where('franchise_pincodes.cod', 'Y');

        $this->db->group_by('courier.id');

        $this->db->join('franchise_pincodes', 'franchise_pincodes.courier_id >= 0');
        $this->db->join('franchise_courier', 'courier.id = franchise_courier.courier_id');
        $this->db->join('pincodes_zone_matrix', 'pincodes_zone_matrix.pincode = franchise_pincodes.pincode');
  

        $q = $this->db->get($this->courier_table);
//         print_r($this->db->last_query());    
// die;
        return $q->result();
    }

    function getReversePincodeService($pincode = false, $order_type = 'ecom')
    {
        if (!$pincode)
            return false;

        $this->db->where('pincode', $pincode);
        $this->db->where('courier.status', '1');
        $this->db->where('courier.reverse_pickup', '1');

        $this->db->where('prepaid', 'Y');

        $this->db->where('courier.order_type', $order_type);

        $this->db->group_by('courier_id');

        $this->db->join('courier', 'courier.id = franchise_pincodes.courier_id');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function checkPincodeServiceByCourier($pincode = false, $courier_id = '0', $method = false)
    {
        $this->db->where('pincode', $pincode);
        $this->db->where('courier_id', $courier_id);
        if (strtoupper($method) == 'PREPAID')
            $this->db->where('prepaid', 'Y');
        else
            $this->db->where('cod', 'Y');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    function checkReversePincodeServiceByCourier($pincode = false, $courier_id = '0')
    {
        $this->db->where('pincode', $pincode);
        $this->db->where('courier_id', $courier_id);
        $this->db->where('courier.reverse_pickup', '1');

        $this->db->where('prepaid', 'Y');

        $this->db->join('courier', 'courier.id = franchise_pincodes.courier_id');

        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    function getPickupService($pincode = false, $order_type = 'ecom')
    {
        if (!$pincode)
            return false;

        $this->db->select("franchise_pincodes.*, courier.*, courier.id AS courier_id");

        $this->db->where('courier.order_type', $order_type);
        
        $this->db->where('franchise_pincodes.pincode', $pincode);
        $this->db->where('courier.status', '1');
        $this->db->where('franchise_courier.status', '1');
        $this->db->where('courier.reverse_pickup', '0');

        $this->db->where('franchise_pincodes.pickup', 'Y');

        $this->db->group_by('courier.id');

        $this->db->join('franchise_pincodes', 'franchise_pincodes.courier_id >= 0');
        $this->db->join('franchise_courier', 'courier.id = franchise_courier.courier_id');
        $this->db->join('pincodes_zone_matrix', 'pincodes_zone_matrix.pincode = franchise_pincodes.pincode');


        $q = $this->db->get($this->courier_table);
       //  echo $this->db->last_query(); die;
        return $q->result();
    }

    function getReversePickupAvailabel($pincode = false)
    {
        if (!$pincode)
            return false;

        $this->db->where('pincode', $pincode);
        $this->db->where('courier.status', '1');
        $this->db->where('courier.reverse_pickup', '1');
        $this->db->where('is_reverse_pickup', 'Y');
        $this->db->group_by('courier_id');
        $this->db->join('courier', 'courier.id = franchise_pincodes.courier_id');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function checkPickupServiceByCourier($pincode = false, $courier_id = '0')
    {
        $this->db->where('pincode', $pincode);
        $this->db->where('courier_id', $courier_id);

        $this->db->where('pickup', 'Y');

        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    function checkReversePickupServiceByCourier($pincode = false, $courier_id = '0')
    {
        $this->db->where('pincode', $pincode);
        $this->db->where('courier_id', $courier_id);
        $this->db->where('courier.reverse_pickup', '1');

        $this->db->where('is_reverse_pickup', 'Y');

        $this->db->join('courier', 'courier.id = franchise_pincodes.courier_id');

        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    function getDeliveryPinCodeInfo($pincode = false, $courier_id = '0')
    {
        $this->db->where('pincode', $pincode);
        $this->db->where('courier_id', $courier_id);

        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    function get_citystate($pincode)
    {
        $this->db->select("franchise_pincodes.city,franchise_pincodes.state_code");
        $this->db->where('franchise_pincodes.pincode', $pincode);
        $q = $this->db->get('franchise_pincodes');
        return $q->result();
    }

    function checkShippingZipOdaChargable($pincode = false, $courier_id = '0')
    {
        $this->db->where('pincode', $pincode);
        $this->db->where('courier_id', $courier_id);
        $this->db->where('oda', 'Y');
        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    //  b2ch 

    function getPincodeServiceB2ch($user_id = false, $pincode = false, $method = false, $order_type = 'ecom', $courier_type = false)
    {
        if (!$pincode || !$user_id)
            return false;

        $this->db->select("b2ch_pincodes.*, courier.*, courier.id AS courier_id, franchise_courier.api_field_6 as courier_order_type");

        $this->db->where('b2ch_pincodes.pincode', $pincode);
        $this->db->where('courier.status', '1');
        $this->db->where('franchise_courier.status', '1');
        $this->db->where('franchise_courier.api_field_6', 'b2ch');

        $this->db->where('courier.user_id', $user_id);
        $this->db->where('courier.order_type', $order_type);
        
        if($courier_type != '') { $this->db->where('courier.courier_type', $courier_type); }

        if (strtoupper($method) == 'PREPAID')
            $this->db->where('b2ch_pincodes.prepaid', 'Y');
        else
            $this->db->where('b2ch_pincodes.cod', 'Y');

        $this->db->group_by('courier.id');

        $this->db->join('b2ch_pincodes', 'b2ch_pincodes.courier_id >= 0');
        $this->db->join('franchise_courier', 'courier.id = franchise_courier.courier_id');
        $this->db->join('pincodes_zone_matrix', 'pincodes_zone_matrix.pincode = b2ch_pincodes.pincode');
  

        $q = $this->db->get($this->courier_table);
//         print_r($this->db->last_query());    
// die;
        return $q->result();
    }

    function getB2chPickupService($pincode = false, $order_type = 'ecom')
    {
        if (!$pincode)
            return false;

        $this->db->select("b2ch_pincodes.*, courier.*, courier.id AS courier_id");

        $this->db->where('courier.order_type', $order_type);
        
        $this->db->where('b2ch_pincodes.pincode', $pincode);
        $this->db->where('courier.status', '1');
        $this->db->where('franchise_courier.status', '1');
        $this->db->where('courier.reverse_pickup', '0');

        $this->db->where('b2ch_pincodes.pickup', 'Y');

        $this->db->group_by('courier.id');

        $this->db->join('b2ch_pincodes', 'b2ch_pincodes.courier_id >= 0');
        $this->db->join('franchise_courier', 'courier.id = franchise_courier.courier_id');
        $this->db->join('pincodes_zone_matrix', 'pincodes_zone_matrix.pincode = b2ch_pincodes.pincode');


        $q = $this->db->get($this->courier_table);
       //  echo $this->db->last_query(); die;
        return $q->result();
    }

    function getPickupServiceB2ch($pincode = false, $order_type = 'ecom')
    {
        if (!$pincode)
            return false;

        $this->db->select("b2ch_pincodes.*, courier.*, courier.id AS courier_id");

        $this->db->where('courier.order_type', $order_type);
        
        $this->db->where('b2ch_pincodes.pincode', $pincode);
        $this->db->where('courier.status', '1');
        $this->db->where('franchise_courier.status', '1');
        $this->db->where('courier.reverse_pickup', '0');

        $this->db->where('b2ch_pincodes.pickup', 'Y');

        $this->db->group_by('courier.id');

        $this->db->join('b2ch_pincodes', 'b2ch_pincodes.courier_id >= 0');
        $this->db->join('franchise_courier', 'courier.id = franchise_courier.courier_id');
        $this->db->join('pincodes_zone_matrix', 'pincodes_zone_matrix.pincode = b2ch_pincodes.pincode');


        $q = $this->db->get($this->courier_table);
       //  echo $this->db->last_query(); die;
        return $q->result();
    }
}