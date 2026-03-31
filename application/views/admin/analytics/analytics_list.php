<?php if(in_array($type, ['order_b2c', 'order_b2b'])){ ?>
<table class="table table-hover table-sm">
    <thead>
        <tr>
            <th>Seller</th>
            <th>Orders</th>
            <th>Not Shipped</th>
            <th>Booked</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($data)) {
            foreach ($data as $seller_order) {
        ?>
                <tr>
                    <td><?= $seller_order->company_name; ?></td>
                    <td><?= $seller_order->total; ?></td>
                    <td><?= $seller_order->new; ?></td>
                    <td><?= $seller_order->booked; ?></td>
                </tr>
            <?php
            }
            ?>
        <?php } else { ?>
            <tr>
                <td colspan="4">No records found</td>
            </tr>
        <?php } ?>
    </tbody>
</table>
<?php } if(in_array($type, ['shipment_b2c', 'shipment_b2b'])){ ?>
<table class="table table-hover table-sm">
    <thead>
        <tr>
            <th>Seller</th>
            <th>Total</th>
            <th>NS</th>
            <th>PP</th>
            <th>IT</th>
            <th>DL</th>
            <th>NDR</th>
            <th>RTO</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($data)) {
            foreach ($data as $seller_shipment) {
        ?>
                <tr>
                    <td style="max-width: 120px;"><?= $seller_shipment->company_name; ?></td>
                    <td><?= $seller_shipment->total; ?></td>
                    <td><?= $seller_shipment->booked; ?></td>
                    <td><?= $seller_shipment->pending_pickup; ?></td>
                    <td><?= $seller_shipment->in_transit; ?></td>
                    <td><?= $seller_shipment->delivered; ?></td>
                    <td><?= $seller_shipment->exception; ?></td>
                    <td><?= $seller_shipment->rto; ?> (<?= round(($seller_shipment->rto / $seller_shipment->total) * 100); ?>%)</td>
                </tr>
            <?php
            }
            ?>
        <?php } else { ?>
            <tr>
                <td colspan="7">No records found</td>
            </tr>
        <?php } ?>
    </tbody>
</table>
<?php } if($type =='courier_wise_load'){ ?>
<?php
    $courier_list = array();
    foreach ($couriers as $courier) {
        $courier_list[$courier->id] = $courier;
    }
?>
<table class="table table-hover table-sm">
    <thead>
        <tr>
            <th>Franchise Name</th>
            <th>Total Shipment</th>
            <th>Courier Fees</th>
            <th>Total Fees</th>
            <th>Customer Fees</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($data)) {
            foreach ($data as $key => $seller_shipment) {
        ?>
                <tr>
                    <td style="max-width: 120px;"><?= $seller_shipment->company_name; ?></td>
                    <td><?php echo $seller_shipment->filip_status; ?></td>
                    <td><?php echo number_format($seller_shipment->couriert_fees,2); ?></td>
                    <td><?php echo number_format($seller_shipment->total_fesss,2); ?></td>
                    <td><?php echo number_format($seller_shipment->billing_amopunt_fees,2); ?></td>
                                        
                </tr>
            <?php
            }
            ?>
        <?php } else { ?>
            <tr>
                <td colspan="7">No records found</td>
            </tr>
        <?php } ?>
    </tbody>
</table>
<?php } if($type =='courier_wise_status'){ ?>
<?php
$courier_list = array();
foreach ($couriers as $courier) {
    $courier_list[$courier->id] = $courier;
}
?>
<table class="table table-hover table-sm">
    <thead>
        <tr>

            <th>Courier</th>
            <th>Total</th>
            <th>NS</th>
            <th>PP</th>
            <th>IT</th>
            <th>OFD</th>
            <th>DL</th>
            <th>NDR</th>
            <th>RTO</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($data)) {
            foreach ($data as $courier_stat) {
                if (array_key_exists($courier_stat->courier_id, $courier_list)) {
        ?>
                    <tr>
                        <td style="max-width: 120px;"><?= $courier_list[$courier_stat->courier_id]->name; ?></td>
                        <td><?= $courier_stat->total; ?></td>
                        <td><?= $courier_stat->booked; ?></td>
                        <td><?= $courier_stat->pending_pickup; ?></td>
                        <td><?= $courier_stat->in_transit; ?></td>
                        <td><?= $courier_stat->out_for_delivery; ?></td>
                        <td><?= $courier_stat->delivered; ?></td>
                        <td><?= $courier_stat->exception; ?></td>
                        <td><?= $courier_stat->rto; ?> (<?= round(($courier_stat->rto / $courier_stat->total) * 100); ?>%)</td>
                    </tr>
            <?php
                }
            }
        } else {
            ?>
            <tr>
                <td colspan="6" align="center">No records found</td>
            </tr>
        <?php } ?>
    </tbody>
</table>
<?php } ?>