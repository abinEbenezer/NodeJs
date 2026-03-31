<?php

class Pincode_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'pincodes';
        $this->rsc_pincode_table = 'rsc_cargo_pincodes';
    }

    function serviceablePincodesList()
    {
        $this->db->select("pincodes.pincode, pincodes.city, pincodes.state_code, pincodes.cod, pincodes.prepaid, pincodes.pickup");
        $this->db->where(" (pincodes.cod = 'Y' or pincodes.prepaid = 'Y' or pincodes.pickup = 'Y' ) ");
        $this->db->where(" courier.status = '1' ");

        $this->db->order_by('pincodes.pincode', 'asc');
        $this->db->join('courier', 'courier.id = pincodes.courier_id');

        $this->db->from($this->table);
        return $query =   $this->db->get_compiled_select();
    }

    function getPincodesList()
    {
        $this->db->select('pincodes.pincode, pincodes.city, pincodes.state_code,pincodes.cod, pincodes.prepaid, pincodes.pickup,pincodes.oda,courier.name as courier_name');
        $this->db->order_by('pincodes.id', 'desc');

        $this->db->join('courier', 'courier.id = pincodes.courier_id', 'LEFT');
            $this->db->from($this->table);
            return $query =   $this->db->get_compiled_select();
    }

    function getPincodeService($pincode = false, $method = false, $order_type = 'ecom')
    {
        if (!$pincode)
            return false;

        $this->db->select('pincodes.*,courier.*');

        $this->db->where('pincodes.pincode', $pincode);
        $this->db->where('courier.status', '1');

        $this->db->where('courier.order_type', $order_type);

        if (strtoupper($method) == 'PREPAID')
            $this->db->where('pincodes.prepaid', 'Y');
        else
            $this->db->where('pincodes.cod', 'Y');

        $this->db->group_by('pincodes.courier_id');

        $this->db->join('courier', 'courier.id = pincodes.courier_id');
        $this->db->join('ecom_zone_matrix', 'ecom_zone_matrix.pincode = pincodes.pincode');


        $q = $this->db->get($this->table);
        
        // print_r($this->db->last_query());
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

        $this->db->join('courier', 'courier.id = pincodes.courier_id');

        $q = $this->db->get($this->table);
        return $q->result();
    }

    function saascheckpincodeservicebycourier($pincode = false, $courier_id = false, $method = false)
    {
        if (!$pincode)
        return false;
        $this->db->select('pincodes.id as p_id,pincodes.pincode,pincodes.courier_id,pincodes.cod,pincodes.prepaid,pincodes.pickup,pincodes.oda,pincodes.area_code,pincodes.is_reverse_pickup,
        courier.name,courier.code,courier.status,courier.order_type,courier.id');
        $this->db->where('pincodes.pincode', $pincode);
        if($courier_id != '')
        {
            $this->db->where('pincodes.courier_id', $courier_id);
        }
        if (strtoupper($method) == 'PREPAID')
        $this->db->where('pincodes.prepaid', 'Y');
        else
        $this->db->where('pincodes.cod', 'Y');
        $this->db->where('courier.status', '1');
        $this->db->group_by('pincodes.courier_id');
        $this->db->limit(1);
        $this->db->join('courier', 'courier.id = pincodes.courier_id');
        $this->db->join('ecom_zone_matrix', 'ecom_zone_matrix.pincode = pincodes.pincode');
        $q = $this->db->get($this->table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    function saascheckpickupservicebycourier($pincode = false, $courier_id = false)
    {
        if (!$pincode)
        return false;
        $this->db->select('pincodes.id as p_id,pincodes.pincode,pincodes.courier_id,pincodes.cod,pincodes.prepaid,pincodes.pickup,pincodes.oda,pincodes.area_code,pincodes.is_reverse_pickup,
        courier.name,courier.code,courier.status,courier.order_type,courier.id');
        $this->db->where('pincodes.pincode', $pincode);
        $this->db->where('pincodes.courier_id', $courier_id);
        $this->db->where('pincodes.pickup', 'Y');
        $this->db->limit(1);
        $this->db->join('courier', 'courier.id = pincodes.courier_id');
        $this->db->join('ecom_zone_matrix', 'ecom_zone_matrix.pincode = pincodes.pincode');
        $q = $this->db->get($this->table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    function checkPincodeServiceByCourier($pincode = false, $courier_id = false, $method = false)
    {
        if (!$pincode)
             return false;

        $this->db->select('pincodes.*,courier.*');
        $this->db->where('pincodes.pincode', $pincode);
        if($courier_id != '')
        {
            $this->db->where('pincodes.courier_id', $courier_id);
        }
        if (strtoupper($method) == 'PREPAID')
            $this->db->where('pincodes.prepaid', 'Y');
        else
            $this->db->where('pincodes.cod', 'Y');

        $this->db->where('courier.status', '1');
        $this->db->group_by('pincodes.courier_id');
        $this->db->limit(1);
        $this->db->join('courier', 'courier.id = pincodes.courier_id');
        $this->db->join('ecom_zone_matrix', 'ecom_zone_matrix.pincode = pincodes.pincode');
        $q = $this->db->get($this->table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;

    }

    function checkReversePincodeServiceByCourier($pincode = false, $courier_id = false)
    {

        $this->db->select('pincodes.*,courier.*');
        $this->db->where('pincodes.pincode', $pincode);
        $this->db->where('pincodes.courier_id', $courier_id);
        $this->db->where('courier.reverse_pickup', '1');

        $this->db->where('pincodes.prepaid', 'Y');


        $this->db->join('courier', 'courier.id = pincodes.courier_id');
        $this->db->join('ecom_zone_matrix', 'ecom_zone_matrix.pincode = pincodes.pincode');

        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    function getPickupService($pincode = false)
    {
        if (!$pincode)
            return false;

        $this->db->where('pincode', $pincode);
        $this->db->where('courier.status', '1');
        $this->db->where('courier.reverse_pickup', '0');

        $this->db->where('pickup', 'Y');

        $this->db->group_by('courier_id');
        $this->db->join('courier', 'courier.id = pincodes.courier_id');

        $q = $this->db->get($this->table);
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
        $this->db->join('courier', 'courier.id = pincodes.courier_id');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function checkPickupServiceByCourier($pincode = false, $courier_id = false)
    {

        if (!$pincode)
            return false;

        $this->db->select('pincodes.*,courier.*');
        $this->db->where('pincodes.pincode', $pincode);
        $this->db->where('pincodes.courier_id', $courier_id);

        $this->db->where('pincodes.pickup', 'Y');

        $this->db->limit(1);
        $this->db->join('courier', 'courier.id = pincodes.courier_id');
        $this->db->join('ecom_zone_matrix', 'ecom_zone_matrix.pincode = pincodes.pincode');
        $q = $this->db->get($this->table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    function checkReversePickupServiceByCourier($pincode = false, $courier_id = false)
    {

        $this->db->select('pincodes.*,courier.*');
        $this->db->where('pincodes.pincode', $pincode);
        $this->db->where('pincodes.courier_id', $courier_id);
        $this->db->where('courier.reverse_pickup', '1');

        $this->db->where('pincodes.is_reverse_pickup', 'Y');

        $this->db->join('courier', 'courier.id = pincodes.courier_id');
        $this->db->join('ecom_zone_matrix', 'ecom_zone_matrix.pincode = pincodes.pincode');

        $this->db->limit(1);
        $q = $this->db->get($this->table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    function getDeliveryPinCodeInfo($pincode = false, $courier_id = false)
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
        $this->db->select("pincodes_zone_matrix.city,pincodes_zone_matrix.state as state_code");
        $this->db->where('pincodes_zone_matrix.pincode', $pincode);
        $q = $this->db->get('pincodes_zone_matrix');
        return $q->result();
    }

    function get_citystate_ecom($pincode)
    {
        $this->db->select("pincodes.city,pincodes.state_code");
        $this->db->where('pincodes.pincode', $pincode);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    // function checkShippingZipOdaChargable($pincode = false, $courier_id = false)
    // {
    //     $this->db->where('pincode', $pincode);
    //     $this->db->where('courier_id', $courier_id);
    //     $this->db->where('oda', 'Y');
    //     $this->db->limit(1);
    //     $q = $this->db->get($this->table);
    //     $row = $q->row();
    //     return !empty($row) ? $row : FALSE;
    // }


    function checkShippingZipOdaChargable($pincode = false, $courier_id = false)
    {
        $this->db->where('pincode', $pincode);
       // $this->db->where('courier_id', $courier_id);
        $this->db->where('oda', 'Y');
        $this->db->limit(1);
        $q = $this->db->get('cargo_pincodes');
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }

    function checkRscShippingZipOdaChargable($pincode = false, $courier_id = false)
    {
        $this->db->where('pincode', $pincode);
       // $this->db->where('courier_id', $courier_id);
        $this->db->where('oda', 'Y');
        $this->db->limit(1);
        $q = $this->db->get($this->rsc_pincode_table);
        $row = $q->row();
        return !empty($row) ? $row : FALSE;
    }
    
}
