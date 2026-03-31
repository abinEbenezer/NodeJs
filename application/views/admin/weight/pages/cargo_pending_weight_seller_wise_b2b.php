<div class="table-responsive ">

<table class="table table-hover table-sm">
    <thead>
        <tr>
            <th>Seller</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
     
        if (!empty($seller_shipment1)) {
            foreach ($seller_shipment1 as $seller_shipment) {
                $user_id = $seller_shipment->user_id; 
                $url =
                array(
                    'filter' => array(
                        'start_date' => $filter['start_date'],
                        'end_date' => $filter['end_date'],
                        'seller_id' => $user_id,
                        'weight_uploaded' => 'no',
                        'ship_status_not_in' => array('booked', 'new', 'cancelled', 'pending pickup')
                    )
                );
       ?>
                <tr>
                    <td style="max-width: 120px;"><?= $seller_shipment->company_name; ?></td>
                    <td><?= $seller_shipment->total; ?></td>
                    <td>
                        <?php if($is_rsc=='yes'){
                            ?>
                         <a href="admin/cargo_rsc_shipping/all?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View Here</a>
              
                      
                       <?php
                        }else{
                         ?>
                         <a href="admin/cargo_shipping/all?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View Here</a>
                
                         <?php
                        }
                        ?>
                       </td>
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
</div>