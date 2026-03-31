<?php

class Codprepaid_model extends MY_model{

    public function __construct(){
        parent::__construct();
        $this->table = 'orders';
    }
	
	function paymentWiseLoadDistribution($start_date = false, $end_date = false) {
        if (!$start_date)
            $start_date = strtotime("yesterday");

        if (!$end_date)
            $end_date = time();

        $this->db->select("count(*) as total, orders.order_payment_type as payment_type,users.id,users.fname as firstname,users.lname as lastname,users.company_name");

        $this->db->where('order_shipping.created >= ', $start_date);

        $this->db->where('order_shipping.created <= ', $end_date);

        $this->db->group_by('users.id');
		
        $this->db->group_by('orders.order_payment_type');

        $this->db->join('orders', 'orders.id = order_shipping.order_id', 'LEFT');
        
		$this->db->join('users', 'users.id = orders.user_id', 'LEFT');
        
		$q = $this->db->get('order_shipping');

        return $q->result();
    }
}
?>