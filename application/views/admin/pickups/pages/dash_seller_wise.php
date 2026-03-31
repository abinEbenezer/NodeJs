<div class="table-responsive">
    <table class="table table-hover table-sm table-bordered">
        <thead>
            <tr>
                <th>Seller Name</th>
                <th>Pending Pickup Count</th>
                <th>Action</th>

            </tr>
        </thead>
        <tbody>

            <?php
           
            if (!empty($seller_wise)) {
                foreach ($seller_wise as $s_id =>  $s_w) {
                    $total_count = array_sum(array_column($s_w, 'total_count'));
                    $url =
                        array(
                            'filter' => array(
                                'start_date' => $filter['start_date'],
                                'end_date' => $filter['end_date'],
                                'ship_status' => 'pending pickup',
                                'seller_id' => $s_id
                            )
                        );
            ?>
                    <tr>
                        <td><a href="#" data-seller-id="<?= $s_id; ?>" class="expand_seller_pp_summary"><?= ucwords($s_w[0]->company_name); ?> <i class="mdi mdi-details "></i></td>
                        <td><?= $total_count; ?></td>
                        <td>
                        <?php 
                        
                        if($view_user=='dash'){
                            $url_d="admin/shipping/all"; 
                            $export="admin/shipping/exportCSV"; 
                            }elseif($view_user=='dash_franchise'){
                                $url_d="admin/franchies_shipping/all"; 
                                $export="admin/franchies_shipping/exportCSV"; 
                            }
                            elseif($view_user=='dash_rsc'){
                                $url_d="admin/franchise_shipping_rsc/all"; 
                            $export="admin/franchise_shipping_rsc/exportCSV"; 
                            }
                        ?>
                        
                        <a href="<?= $url_d ?>?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View Here</a>
                        
                        <a href="<?= $export ?>?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>
                        
                        </td>
                    </tr>
                    <tr class="seller_pp_tr seller_pp_<?= $s_id ?>" style="display:none;">
                        <td colspan="3">
                            <table class="table table-hover table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Courier Name</th>
                                        <th>Total Count</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($s_w as $s_w_1) {
                                        $url =
                                            array(
                                                'filter' => array(
                                                    'start_date' => $filter['start_date'],
                                                    'end_date' => $filter['end_date'],
                                                    'ship_status' => 'pending pickup',
                                                    'seller_id' => $s_id,
                                                    'courier_id' => $s_w_1->courier_id,
                                                )
                                            );
                                    ?>
                                        <tr>
                                            <td><?= ucwords($s_w_1->courier_name); ?></td>
                                            <td><?= $s_w_1->total_count; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-info dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Action
                                                </button>

                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                                            <?php 
                                                    
                                                    if($view_user=='dash'){
                                                        $url_d="admin/shipping/all"; 
                                                        $export="admin/shipping/exportCSV"; 
                                                        }elseif($view_user=='dash_franchise'){
                                                            $url_d="admin/franchies_shipping/all"; 
                                                            $export="admin/franchies_shipping/exportCSV"; 
                                                        }
                                                        elseif($view_user=='dash_rsc'){
                                                            $url_d="admin/franchise_shipping_rsc/all"; 
                                                        $export="admin/franchise_shipping_rsc/exportCSV"; 
                                                        }
                                                    ?>
                                                    <a class="dropdown-item" href="<?= $url_d ?>?<?= http_build_query($url) ?>" target="_blank">View Shipments</a>
                                                    <a class="dropdown-item" href="<?= $export ?>?<?= http_build_query($url) ?>" target="_blank">Download</a>
                                                    <button class="dropdown-item disabled">-------------</button>
                                                    <form class="create_pickup_form">
                                                        <input type="hidden" name="start_date" value="<?= $filter['start_date']; ?>">
                                                        <input type="hidden" name="end_date" value="<?= $filter['end_date']; ?>">
                                                        <input type="hidden" name="seller_id" value="<?= $s_id; ?>">
                                                        <input type="hidden" name="courier_id" value="<?= $s_w_1->courier_id; ?>">
                                                        <button type="submit" class="dropdown-item">Create Pickup</button>
                                                    </form>
                                                </div>

                                            </td>
                                        </tr>

                                    <?php } ?>

                                </tbody>
                            </table>
                        </td>
                    </tr>
                <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="3" class="text-center">No Records Found</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script>
    $('.expand_seller_pp_summary').on('click', function(e) {
        
        e.preventDefault();
        var expand_seller = $(this).attr('data-seller-id');
        if ($('.seller_pp_' + expand_seller).is(":visible")) {
            $('.seller_pp_' + expand_seller).hide();
        } else {
            $('.seller_pp_tr').hide();
            $('.seller_pp_' + expand_seller).show();

        }

    });
    $(".create_pickup_form").submit(function(event) {
        event.preventDefault();

        $.ajax({
            url: 'admin/actions/create_pickup',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    alert('Pickup Request Placed.');
                else if (data.error)
                    alert(data.error);

            }
        });

    });
</script>