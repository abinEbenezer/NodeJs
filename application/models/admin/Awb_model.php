<?php

class Awb_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'ecom_awb_list';
        $this->cargo_awb_list_table = 'cargo_awb_list';
    }

    function xb_cod_not_used()
    {
        $this->db->select('count(DISTINCT ecom_awb_list.id) as total');
        $this->db->where('ecom_awb_list.used', '0');
        $this->db->where('ecom_awb_list.awb_type', 'cod');
        $this->db->where('ecom_awb_list.courier_id ', '1');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function xb_prepaid_not_used()
    {
        $this->db->select('count(DISTINCT ecom_awb_list.id) as total');
        $this->db->where('ecom_awb_list.used', '0');
        $this->db->where('ecom_awb_list.awb_type', 'prepaid');
        $this->db->where('ecom_awb_list.courier_id ', '1');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function xbair_cod_not_used()
    {
        $this->db->select('count(DISTINCT ecom_awb_list.id) as total');
        $this->db->where('ecom_awb_list.used', '0');
        $this->db->where('ecom_awb_list.awb_type', 'cod');
        $this->db->where('ecom_awb_list.courier_id ', '6');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function xbair_prepaid_not_used()
    {
        $this->db->select('count(DISTINCT ecom_awb_list.id) as total');
        $this->db->where('ecom_awb_list.used', '0');
        $this->db->where('ecom_awb_list.awb_type', 'prepaid');
        $this->db->where('ecom_awb_list.courier_id ', '6');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function xb_2kg_cod_not_used()
    {
        $this->db->select('count(DISTINCT ecom_awb_list.id) as total');
        $this->db->where('ecom_awb_list.used', '0');
        $this->db->where('ecom_awb_list.awb_type', 'cod');
        $this->db->where('ecom_awb_list.courier_id ', '2');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function xb_2kg_prepaid_not_used()
    {
        $this->db->select('count(DISTINCT ecom_awb_list.id) as total');
        $this->db->where('ecom_awb_list.used', '0');
        $this->db->where('ecom_awb_list.awb_type', 'prepaid');
        $this->db->where('ecom_awb_list.courier_id ', '2');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function xb_5kg_cod_not_used()
    {
        $this->db->select('count(DISTINCT ecom_awb_list.id) as total');
        $this->db->where('ecom_awb_list.used', '0');
        $this->db->where('ecom_awb_list.awb_type', 'cod');
        $this->db->where('ecom_awb_list.courier_id ', '3');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function xb_5kg_prepaid_not_used()
    {
        $this->db->select('count(DISTINCT ecom_awb_list.id) as total');
        $this->db->where('ecom_awb_list.used', '0');
        $this->db->where('ecom_awb_list.awb_type', 'prepaid');
        $this->db->where('ecom_awb_list.courier_id ', '3');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function xb_10kg_cod_not_used()
    {
        $this->db->select('count(DISTINCT ecom_awb_list.id) as total');
        $this->db->where('ecom_awb_list.used', '0');
        $this->db->where('ecom_awb_list.awb_type', 'cod');
        $this->db->where('ecom_awb_list.courier_id ', '4');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function xb_10kg_prepaid_not_used()
    {
        $this->db->select('count(DISTINCT ecom_awb_list.id) as total');
        $this->db->where('ecom_awb_list.used', '0');
        $this->db->where('ecom_awb_list.awb_type', 'prepaid');
        $this->db->where('ecom_awb_list.courier_id ', '4');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function xb_reverse_notused()
    {
        $this->db->select('count(DISTINCT ecom_awb_list.id) as total');
        $this->db->where('ecom_awb_list.used', '0');
        $this->db->where('ecom_awb_list.courier_id ', '8');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function get_awb_list($courier_id=false , $awb_type='cod',$limit = 1)
    {
        if($courier_id==false)
        {
            return false;
        }      
        $this->db->select('awb_number');
        $this->db->where('ecom_awb_list.used', '0');
        $this->db->where('ecom_awb_list.courier_id ', $courier_id);
        $this->db->where('ecom_awb_list.awb_type ', $awb_type);
        $this->db->limit($limit);
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function get_parent_awb_list($courier_id=false)
    {
        if($courier_id==false)
        {
            return false;
        }
        $this->db->select('awb_number');
        $this->db->where('cargo_awb_list.used', '0');
        $this->db->where('cargo_awb_list.courier_id ', $courier_id);
        $this->db->where('is_parent_child', 'parent');
        $this->db->order_by('rand()');
        $this->db->limit(1);
        $q = $this->db->get($this->cargo_awb_list_table);
        return $q->row();
    }

    function get_child_awb_list($courier_id=false, $limit =1)
    {
        if($courier_id==false)
        {
            return false;
        }
        $this->db->select('awb_number');
        $this->db->where('cargo_awb_list.used', '0');
        $this->db->where('cargo_awb_list.courier_id ', $courier_id);
        $this->db->where('is_parent_child', 'child');
        $this->db->order_by('rand()');
        $this->db->limit($limit);
        $q = $this->db->get($this->cargo_awb_list_table);
        return $q->result();
    }

    function update_awb($awb= array(), $type= 'b2c')
    {
        $table = $type=='b2b' ? $this->cargo_awb_list_table : $this->table;
        $this->db->where_in('awb_number', $awb);
        $this->db->update($table, ['used'=>'1']);
        return true;
    }

    function batchInsert($save = array())
    {
        if (empty($save))
            return false;
        $this->db->insert_batch($this->table, $save);
        return true;
    }

    function get_awb_listBycourierId($courier_id = false)
    {
        $this->db->where_in('courier_id ', $courier_id);
        $q = $this->db->get($this->table); 
        return $q->result();
    }
}
?>