<?php

class Categories_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'orders_categories';
    }

    function getAllcategories()
    {
        $this->db->select("orders_categories.*");
        $this->db->group_by('orders_categories.id');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function countByUserID($filter = array())
    {
        $this->db->select('count(DISTINCT orders_categories.id) as total');
        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function add_categories($insertData)
    {
         $this->db->insert("orders_categories", $insertData);
         return $this->db->insert_id();
    }

    public function edit_categories($updatetData)
    {
        $this->db->set('categories_name',$updatetData['categories_name'])->where('id',$updatetData['id'])->update('orders_categories');
        return $this->db->insert_id();
    }

    public function change_status($updastatus)
    {
        
        if($updastatus['status']=='0')
        {
            $this->db->set('status','1');
        }
        if($updastatus['status']=='1')
        {
            $this->db->set('status','0');
        }

        
        $this->db->where('id',$updastatus['id']);
        $this->db->update('orders_categories');
        return $this->db->affected_rows();
    }


    public function delete_categories($id)
    {
        $this->db->where('id',$id);
        $this->db->delete('orders_categories');
        return $this->db->affected_rows();
    }
    
    
}
?>