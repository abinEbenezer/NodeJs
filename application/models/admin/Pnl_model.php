<?php

class Pnl_model extends MY_model
{

    public function __construct()
    {
        parent::__construct();
        $this->shipping_table = 'order_shipping';
    }

    function updateBulkCourierBilledByAWB($save = array())
    {
        if (empty($save))
            return false;

        $this->db->update_batch($this->shipping_table, $save, 'awb_number');
        return true;
    }

    function courierPendingBillCount($filter = array())
    {
        $this->db->select(
            "courier.id as courier_id, "
                . " courier.name as courier_name, "
                . " count(*) as total_count"
        );

        if (!empty($filter['start_date'])) {
            $this->db->where("order_shipping.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("order_shipping.created <= '" . $filter['end_date'] . "'");
        }


        $this->db->where_not_in('order_shipping.ship_status', array('booked', 'new', 'cancelled', 'pending pickup'));

        $this->db->where('CAST(courier_billed AS SIGNED) <=', 0);

        $this->db->group_by('courier.id');
        $this->db->order_by('total_count', 'desc');

        $this->db->join('courier', 'courier.id = order_shipping.courier_id', 'LEFT');

        $q = $this->db->get($this->shipping_table);

        return $q->result();
    }

    function profitLossSellerWise($filter = array())
    {
        $this->db->select(
            "
            u.id as user_id,
            u.fname,
            u.lname,
            u.company_name,
            u.wallet_balance,
            sum(case when (s.fees_refunded = '1') then courier_fees + cod_fees else 0 end) as fee_refunded,
            sum(courier_fees + cod_fees+extra_weight_charges + rto_extra_weight_charges + rto_charges - cod_reverse_amount) as fee_charged,
            sum(courier_billed) as courier_billed
            "
        );

        if (!empty($filter['start_date'])) {
            $this->db->where("s.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("s.created <= '" . $filter['end_date'] . "'");
        }

        $this->db->where('CAST(courier_billed AS SIGNED) >', 0);

        $this->db->group_by('s.user_id');
        $this->db->order_by('fee_charged', 'desc');

        $this->db->join('users as u', 'u.id = s.user_id', 'LEFT');

        $q = $this->db->get($this->shipping_table . ' as s');

        return $q->result();
    }

    function exportProfitLossAWBWise($filter = array())
    {
        $this->db->select(
            "
            u.id as user_id,
            u.fname,
            u.lname,
            u.company_name,
            c.name as courier_name,
            s.created as shipment_created,
            s.courier_fees,
            s.cod_fees,
            s.extra_weight_charges,
            s.rto_extra_weight_charges,
            s.rto_charges,
            s.cod_reverse_amount,
            s.awb_number,
            s.fees_refunded,
            s.courier_billed,
            "
        );

        if (!empty($filter['start_date'])) {
            $this->db->where("s.created >= '" . $filter['start_date'] . "'");
        }

        if (!empty($filter['end_date'])) {
            $this->db->where("s.created <= '" . $filter['end_date'] . "'");
        }

        if (!empty($filter['seller_id'])) {
            $this->db->where("s.user_id", $filter['seller_id']);
        }

        $this->db->where('CAST(courier_billed AS SIGNED) >', 0);

        $this->db->order_by('s.id', 'asc');

        $this->db->join('users as u', 'u.id = s.user_id', 'LEFT');
        $this->db->join('courier as c', 'c.id = s.courier_id', 'LEFT');

        $this->db->from($this->shipping_table . ' as s');

        return $query =   $this->db->get_compiled_select();
    }
}
