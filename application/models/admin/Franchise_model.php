<?php

class Franchise_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->table = 'franchise_courier';
        $this->courier_table = 'courier';
        $this->awb_list_table = 'awb_list';
        $this->cargo_awb_list_table = 'cargo_awb_list';
    }

    function create($save = array())
    {
        if (empty($save))
            return false;

        $save['created'] = time();
        $save['modified'] = time();

        $this->db->insert($this->table, $save);
        return $this->db->insert_id();
    }

    function update($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $save['modified'] = time();

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->table);
        return $this->db->insert_id();
    }

    function courier_create($save = array())
    {   
        if (empty($save))
            return false;

        $save['status'] = '1';
        $save['weight'] = '500';
        $save['additional_weight'] = '500';
        $save['require_approval'] = '1';
        $save['show_to_users'] = '0';
        if($save['order_type'] == 'ecom')
            $save['volumetric_divisor'] = '5000';
        else if($save['order_type'] == 'cargo')
            $save['volumetric_divisor'] = '27000';

        $this->db->insert($this->courier_table, $save);
        return $this->db->insert_id();
    }

    function courier_update($id = false, $save = array())
    {
        if (empty($save) || empty($id))
            return false;

        $this->db->set($save);
        $this->db->where('id', $id);
        $this->db->update($this->courier_table);
        return $this->db->insert_id();
    }

    // this is for courier details in admin side...
    function all_courier_list($user_id = false)
    {
        $this->db->select("franchise_courier.name,franchise_courier.api_field_1,franchise_courier.api_field_2,franchise_courier.api_field_3,,franchise_courier.api_field_4,,franchise_courier.api_field_5,,franchise_courier.api_field_6,,franchise_courier.api_field_7,franchise_courier.status,courier.name,courier.display_name,courier.code,courier.courier_type,courier.order_type");
        $this->db->join('courier', 'courier.id = franchise_courier.courier_id', 'LEFT');
        $this->db->where('franchise_courier.user_id', $user_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }
    function getCouriersByUserID($user_id = false)
    {
        if ($user_id != '') {
            $this->db->where('user_id', $user_id);
        }
        $this->db->order_by('id', 'desc');
        $q = $this->db->get($this->table);
        return $q->result();
    }

    function getByIDs($id = false, $user_id = false)
    {
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        $q = $this->db->get($this->table);
        return $q->row();
    }

    function batchInsert($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert_batch($this->awb_list_table, $save);
        return true;
    }

    function batchInsertCargo($save = array())
    {
        if (empty($save))
            return false;

        $this->db->insert_batch($this->cargo_awb_list_table, $save);
        return true;
    }

    function GetAWBUsedCODList($courier_id)
    {

        $this->db->select('count(DISTINCT awb_list.id) as total');
        $this->db->where('awb_list.used', '1');
        $this->db->where('awb_list.awb_type', 'cod');
        $this->db->where('awb_list.courier_id', $courier_id);
        $q = $this->db->get('awb_list');
        return $q->row()->total;
    }

    function GetAWBTotalList($courier_id)
    {
        $this->db->select('count(DISTINCT awb_list.id) as total');
        $this->db->where('awb_list.awb_type', 'cod');
        $this->db->where('awb_list.courier_id', $courier_id);
        $q = $this->db->get('awb_list');
        return $q->row()->total;


        //  $this->db->select('awb_number');
        //  $this->db->where('courier_id', $courier_id);
        //  $this->db->where('awb_type','cod');
        //  $query = $this->db->get('awb_list');
        // return $query->num_rows();
    }

    function GetAWBUsedPrepaidList($courier_id)
    {

        $this->db->select('count(DISTINCT awb_list.id) as total');
        $this->db->where('awb_list.used', '1');
        $this->db->where('awb_list.awb_type', 'prepaid');
        $this->db->where('awb_list.courier_id', $courier_id);
        $q = $this->db->get('awb_list');
        return $q->row()->total;

        // $this->db->select('awb_number');
        //  $this->db->where('courier_id', $courier_id);
        //  $this->db->where('awb_type','prepaid');
        //  $this->db->where('used','1');
        //  $query = $this->db->get('awb_list');
        // return $query->num_rows();

    }

    function GetAWBTotalPrepaidList($courier_id)
    {
        $this->db->select('count(DISTINCT awb_list.id) as total');
        $this->db->where('awb_list.awb_type', 'prepaid');
        $this->db->where('awb_list.courier_id', $courier_id);
        $q = $this->db->get('awb_list');
        return $q->row()->total;

        //  $this->db->select('awb_number');
        //  $this->db->where('courier_id', $courier_id);
        //  $this->db->where('awb_type','prepaid');
        //  $query = $this->db->get('awb_list');
        // return $query->num_rows();
    }

    function GetAWBTotalParentList($courier_id)
    {
        $this->db->select('count(DISTINCT cargo_awb_list.id) as total');
        $this->db->where('cargo_awb_list.is_parent_child', 'parent');
        $this->db->where('cargo_awb_list.courier_id', $courier_id);
        $q = $this->db->get('cargo_awb_list');
        return $q->row()->total;

        // $this->db->select('awb_number');
        //  $this->db->where('courier_id', $courier_id);
        //  $this->db->where('is_parent_child','parent');
        //  $query = $this->db->get('cargo_awb_list');
        // return $query->num_rows();
    }

    function GetAWBUsedParentList($courier_id)
    {
        $this->db->select('count(DISTINCT cargo_awb_list.id) as total');
        $this->db->where('cargo_awb_list.used', '1');
        $this->db->where('cargo_awb_list.is_parent_child', 'parent');
        $this->db->where('cargo_awb_list.courier_id', $courier_id);
        $q = $this->db->get('cargo_awb_list');
        return $q->row()->total;

        // $this->db->select('awb_number');
        //  $this->db->where('courier_id', $courier_id);
        //  $this->db->where('is_parent_child','parent');
        //  $this->db->where('used','1');
        //  $query = $this->db->get('cargo_awb_list');
        // return $query->num_rows();
    }

    function GetAWBTotalChildList($courier_id)
    {
        $this->db->select('count(DISTINCT cargo_awb_list.id) as total');
        $this->db->where('cargo_awb_list.is_parent_child', 'child');
        $this->db->where('cargo_awb_list.courier_id', $courier_id);
        $q = $this->db->get('cargo_awb_list');
        return $q->row()->total;

        //  $this->db->select('awb_number');
        //  $this->db->where('courier_id', $courier_id);
        //  $this->db->where('is_parent_child','child');
        //  $query = $this->db->get('cargo_awb_list');
        // return $query->num_rows();
    }

    function GetAWBUsedChildList($courier_id)
    {
        $this->db->select('count(DISTINCT cargo_awb_list.id) as total');
        $this->db->where('cargo_awb_list.used', '1');
        $this->db->where('cargo_awb_list.is_parent_child', 'child');
        $this->db->where('cargo_awb_list.courier_id', $courier_id);
        $q = $this->db->get('cargo_awb_list');
        return $q->row()->total;

        //  $this->db->select('awb_number');
        //  $this->db->where('courier_id', $courier_id);
        //  $this->db->where('is_parent_child','child');
        //  $this->db->where('used','1');
        //  $query = $this->db->get('cargo_awb_list');
        // return $query->num_rows();
    }

    function getB2CCouriersByUserID($user_id = false,$courier_type = false)
    {
        if ($user_id != '') {
            $this->db->where('user_id', $user_id);
            //$this->db->like('api_field_6', 'b2c', 'after');
            $this->db->where('api_field_6', $courier_type);
            $this->db->where('status', '1');
        }
        $this->db->order_by('id', 'desc');
        $q = $this->db->get($this->table);
//         print_r($this->db->last_query());    
// die;
        return $q->result();
    }


    function countByUserID($filter = array())
    {

        if(empty($filter)){
            return 0;
        }

        $this->db->select('count(DISTINCT franchise_courier.id) as total');


        if (!empty($filter['seller_id'])) {
            $this->db->where_in('user_id', $filter['seller_id']);
        }

        if (!empty($filter['courier_type'])) {
            if ($filter['courier_type'] == 'b2c') {
                $this->db->where_in('api_field_6', array($filter['courier_type'], 'b2c_heavey'));
            } else {
                $this->db->where('api_field_6', $filter['courier_type']);
            }
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['courier_mode'])) {
            $this->db->where('api_field_7', $filter['courier_mode']);
        }

        $q = $this->db->get($this->table);
        return $q->row()->total;
    }

    function fetchByUserID($limit = 50, $offset = 0, $filter = array())
    {
       
        if(empty($filter)){
            return false;
        }
        
        $this->db->select("franchise_courier.*");


        if (!empty($filter['seller_id'])) {
            $this->db->where_in('user_id', $filter['seller_id']);
        }

        if (!empty($filter['courier_type'])) {
            if ($filter['courier_type'] == 'b2c') {
                $this->db->where_in('api_field_6', array($filter['courier_type'], 'b2c_heavey'));
            } else {
                $this->db->where('api_field_6', $filter['courier_type']);
            }
        }

        if (!empty($filter['start_date'])) {
            $this->db->where("created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['courier_mode'])) {
            $this->db->where('api_field_7', $filter['courier_mode']);
        }

        $this->db->limit($limit);
        $this->db->offset($offset);


        $this->db->order_by('created', 'desc');


        $q = $this->db->get($this->table);
        //         print_r($this->db->last_query());    
        // die;
        return $q->result();
    }

    public function GetAWBTotalListUnused($user_id = false, $courier_id = false)
    {

        $this->db->select('count(DISTINCT awb_list.id) as total');
        $this->db->where('awb_list.used', '0');
       // $this->db->where('awb_list.awb_type', 'cod');
        $this->db->where('awb_list.courier_id', $courier_id);
        $this->db->where('franchise_courier.user_id', $user_id);
        $this->db->join('franchise_courier', 'franchise_courier.courier_id = awb_list.courier_id', 'LEFT');
        $q = $this->db->get('awb_list');

        return $q->row()->total;
    }



    public function GetAWBUsedPrepaidListUnused($user_id = false, $courier_id = false)
    {

        $this->db->select('count(DISTINCT awb_list.id) as total');
        $this->db->where('awb_list.used', '0');
        $this->db->where('awb_list.awb_type', 'prepaid');
        $this->db->where('awb_list.courier_id', $courier_id);
        $this->db->where('franchise_courier.user_id', $user_id);
        $this->db->join('franchise_courier', 'franchise_courier.courier_id = awb_list.courier_id', 'LEFT');
        $q = $this->db->get('awb_list');
        return $q->row()->total;
    }

    public function getFranchiseCourierDetails($courier_id = false)
    {

        $this->db->where('status', '1');
        $this->db->where('courier_id', $courier_id);
        $this->db->order_by('id', 'asc');
        $q = $this->db->get($this->table);
        return $q->row();
    }

    public function getByCourierID($courier_id = false)
    {

        if (!$courier_id)
            return false;

        $this->db->where('courier_id', $courier_id);
        $query = $this->db->get($this->table);
        if ($query->num_rows() == 1)
            return $query->row();

        return FALSE;
    }


    function courier_update_batchId($courier_id = false, $save = array())
    {
        if (empty($save) || empty($courier_id))
            return false;

        $this->db->set($save);
        $this->db->where('courier_id', $courier_id);
        $this->db->update($this->table);

        return $this->db->insert_id();
    }

    function insertAWBNumberSr($data = array())
    {
        $this->db->insert_batch($this->awb_list_table, $data);
        return true;
    }
    public function insertCargoAWBNumberSr($data = array())
    {
        $this->db->insert_batch('cargo_awb_list', $data);
        return true;
    }

    function insertBatchId($data = array())
    {
        $this->db->insert('auto_awb_batchid', $data);
        return true;
    }

    function autoCheckAwbNumberLess3k(){

     $query =  $this->db->query("SELECT awb_list.courier_id, COUNT(awb_list.courier_id) as total FROM `awb_list` LEFT JOIN franchise_courier fr ON fr.courier_id=awb_list.courier_id WHERE fr.status='1' AND awb_list.used ='0' GROUP BY awb_list.courier_id HAVING COUNT(awb_list.courier_id) < 3000");
//fr.user_id=6046
//             $this->db->select('awb_list.courier_id');
//             $this->db->select('COUNT(awb_list.courier_id) as total', FALSE);
//             $this->db->join('franchise_courier fr', 'fr.courier_id=awb_list.courier_id', 'LEFT');
//             $this->db->from('awb_list');
//             $this->db->where('awb_list.used', '0');
//             $this->db->where('fr.status', '1');
//              $this->db->group_by('awb_list.courier_id');
//              $this->db->having('COUNT(awb_list.courier_id) < 3000');
//              $query = $this->db->get();
//              print_r($this->db->last_query());    
// die;
       return $query->result();

    }


    function fetchb2cheavey()
    {
     $this->db->select("franchise_courier.courier_id,franchise_courier.user_id");
     $this->db->where('api_field_6', 'b2c_heavey');
     $this->db->join('awb_list', 'awb_list.courier_id = franchise_courier.courier_id');
     $this->db->group_by('franchise_courier.courier_id');
    // $this->db->limit(50);  
     $q = $this->db->get($this->table);
    //  print_r($this->db->last_query());    
    //  die;
       return $q->result();
    }

    function deleteawblist($courier_id  = false)
    {
         $this->db->where('courier_id', $courier_id);
        $this->db->delete('awb_list');
        return true;
    }
    function AutoCheckCargoAwbNumberLess1k(){

        $query =  $this->db->query("SELECT cargo_awb_list.courier_id,
         COUNT(cargo_awb_list.courier_id) as total FROM `cargo_awb_list` 
         LEFT JOIN franchise_courier fr ON fr.courier_id=cargo_awb_list.courier_id 
         WHERE fr.status='1' AND cargo_awb_list.used ='0' AND cargo_awb_list.is_parent_child='parent'
         GROUP BY cargo_awb_list.courier_id 
         HAVING COUNT(cargo_awb_list.courier_id) < 500");
   
          return $query->result();
   
       }

       function AutoCheckCargoMpsNumberLess1k()
       {
        $query =  $this->db->query("SELECT cargo_awb_list.courier_id,
         COUNT(cargo_awb_list.courier_id) as total FROM `cargo_awb_list` 
         LEFT JOIN franchise_courier fr ON fr.courier_id=cargo_awb_list.courier_id 
         WHERE fr.status='1' AND cargo_awb_list.used ='0' AND cargo_awb_list.is_parent_child='child'
         GROUP BY cargo_awb_list.courier_id 
         HAVING COUNT(cargo_awb_list.courier_id) < 500");
       
       return $query->result();
   
       }

       public function GetCargoAWBTotalListUnused($user_id = false, $courier_id = false)
    {

        $this->db->select('count(DISTINCT cargo_awb_list.id) as total_awb');
        $this->db->where('is_parent_child','parent');
        $this->db->where('cargo_awb_list.used', '0');
        $this->db->where('cargo_awb_list.courier_id', $courier_id);
        $this->db->where('franchise_courier.user_id', $user_id);
        $this->db->join('franchise_courier', 'franchise_courier.courier_id = cargo_awb_list.courier_id', 'LEFT');
        $q = $this->db->get('cargo_awb_list');
        return $q->row()->total_awb;
    }
    public function GetCargoMPSTotalListUnused($user_id = false, $courier_id = false)
    {

        $this->db->select('count(DISTINCT cargo_awb_list.id) as total_mps');
        $this->db->where('is_parent_child','child');
        $this->db->where('cargo_awb_list.used', '0');
        $this->db->where('cargo_awb_list.courier_id', $courier_id);
        $this->db->where('franchise_courier.user_id', $user_id);
        $this->db->join('franchise_courier', 'franchise_courier.courier_id = cargo_awb_list.courier_id', 'LEFT');
        $q = $this->db->get('cargo_awb_list');
        return $q->row()->total_mps;
    }


    function GetCargoAwbCount($cid = false){

        $query =  $this->db->query("SELECT courier_id, count(id) as total  FROM `cargo_awb_list` where courier_id = $cid group by courier_id having count(courier_id) > 30000");
        return $query->result();
   
    }


    function delete_awb($cid = false)
    {
        if (!$cid)
            return false;

        $this->db->where('courier_id', $cid);
        // $this->db->get('cargo_awb_list');
        $this->db->delete($this->cargo_awb_list_table);

        return true;
    }

    function GetFranchiseAwbCount($cid = false){

        $query =  $this->db->query("SELECT courier_id, count(id) as total  FROM `awb_list` where courier_id = $cid group by courier_id having count(courier_id) > 30000");
        return $query->result();
   
    }

    function delete_fr_awb($cid = false)
    {
        if (!$cid)
            return false;

        $this->db->where('courier_id', $cid);
        $this->db->delete($this->awb_list_table);

        return true;
    }

    public function GetAWBUnusedB2chCount($user_id = false, $courier_id = false)
    {
        $this->db->select('count(DISTINCT b2ch_awb_list.id) as total');
        $this->db->where('b2ch_awb_list.used', '0');
        $this->db->where('b2ch_awb_list.courier_id', $courier_id);
        $this->db->where('franchise_courier.user_id', $user_id);
        $this->db->join('franchise_courier', 'franchise_courier.courier_id = b2ch_awb_list.courier_id', 'LEFT');
        $q = $this->db->get('b2ch_awb_list');

        return $q->row()->total;
    }

    function insertAWBNumberB2ch($data = array())
    {
        $this->db->insert_batch('b2ch_awb_list', $data);
        return true;
    }

    //  get s3 upload records
    function getUnuploadFileComCheqe($company_type = false, $limit = false){
 
        $this->db->not_like($company_type,'https');
        $this->db->where($company_type.' is NOT NULL', NULL, FALSE);
        $this->db->where($company_type. "!= ''");
        // $this->db->where('user_id', '6046');
        $this->db->limit($limit);
        $this->db->order_by('id', 'desc');
        $q = $this->db->get('company_details');
        // print_r($this->db->last_query());   die;

        return $q->result();
   
    }


    function getUnuploadFileGuarantee(){
 
        $this->db->not_like('file_name','https');
        // $this->db->where('user_id', '46885');
        $this->db->order_by('id', 'desc');
        $q = $this->db->get('guarentee_docs');
        // print_r($this->db->last_query());   die; 46885
        return $q->result();
   
    }

    function fetch_CourierID($id)
{
    $this->db->select('courier_id');
    $this->db->where('id',$id);
    $q = $this->db->get($this->table);
    return $q->row();
}

function deleteCargo_awblist($courier_id  = false)
{
     $this->db->where('courier_id', $courier_id);
    $this->db->delete($this->cargo_awb_list_table);
    return true;
}

}
