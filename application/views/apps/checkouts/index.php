<?php
$user_channels = array();
if (!empty($stores)) {
    foreach ($stores as $channel) {
        $user_channels[$channel->id] = $channel->channel_name;
    }
}
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-cart-outline"></i> Abandoned checkouts
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <a href="<?= base_url('apps/checkouts/exportCSV'); ?><?php
                                                                                if (!empty($filter)) {
                                                                                    echo "?" . http_build_query($_GET);
                                                                                }
                                                                                ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>


                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters
                        </button>

                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close
                        </button>
                    </div>

                </div>
            </div>
            <div class="card-body">
                <form method="get" action="<?= base_url('apps/checkouts/all') ?>">
                    <div class="row m-b-10 border-bottom" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                        <div class="col-sm-12">
                            <div class="row m-b-10">
                                <div class="col-sm-2">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <label for="email">From Date:</label>
                                            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                                            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <label for="email">Channel:</label>
                                    <select name="filter[channel_id]" class="form-control js-select2" style="width: 100% !important;">
                                        <option value="">Select Channel</option>
                                        <?php
                                        foreach ($stores as $values) {
                                            $channel_id = '';
                                            if (!empty($filter['channel_id']))
                                                $channel_id = $filter['channel_id'];
                                        ?>
                                            <option <?php if ($channel_id == $values->id) { ?> selected <?php } ?> value="<?php echo $values->id; ?>"><?php echo ucwords($values->channel_name); ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <!-- <div class="col-sm-2">
                                    <label for="email">Recovered:</label>
                                    <select name="filter[completed]" class="form-control">
                                        <?php
                                        $completed = '';
                                        if (!empty($filter['completed']))
                                            $completed = $filter['completed'];
                                        ?>
                                        <option <?php if ($completed == '') { ?> selected <?php } ?> value="">All</option>
                                        <option <?php if ($completed == 'yes') { ?> selected <?php } ?> value="yes">Yes</option>
                                        <option <?php if ($completed == 'no') { ?> selected <?php } ?> value="no">No</option>
                                    </select>
                                </div> -->
                                <div class="form-group col-sm-2">
                                    <label for="email">Product Name:</label>
                                    <input type="text" autocomplete="off" name="filter[product_name]" value="<?= !empty($filter['product_name']) ? $filter['product_name'] : '' ?>" class="form-control" placeholder="Product name to search">
                                </div>
                                <div class="form-group col-sm-2">
                                    <label for="email"><span data-toggle="tooltip" data-html="true" title="" data-original-title="Search Customer Details">Search Query:</span></label>
                                    <input type="text" autocomplete="off" name="filter[search_query]" value="<?= !empty($filter['search_query']) ? $filter['search_query'] : '' ?>" class="form-control" placeholder="Search Customer">
                                </div>
                                <div class="col-sm-2">
                                    <label for="email">Tag(s):</label>
                                    <input type="text" autocomplete="off" name="filter[tags]" value="<?= !empty($filter['tags']) ? $filter['tags'] : '' ?>" class="form-control" placeholder="Tag name here">
                                </div>
                                <div class="col-sm-2" style="margin-top:34px;">
                                    <button type="submit" class="btn btn-sm btn-success">Apply</button>
                                    <a href="<?= base_url('apps/checkouts/all'); ?>" class="btn btn-sm btn-primary">Clear</a>
                                </div>
                            </div>
                        </div>



                    </div>
                </form>
                <div class="row p-t-10 border-top p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
                            </div>
                            <div class="input-group-append">
                                <button class="btn btn-outline-dark dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="mdi mdi-tag-multiple"></i> Tags
                                </button>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <button class="dropdown-item add_remove_tags_button" data-toggle="modal" data-tag-action="abandoned/add" data-target=".add_remove_tags">Add Tags</button>
                                    <button class="dropdown-item add_remove_tags_button" data-toggle="modal" data-tag-action="abandoned/remove" data-target=".add_remove_tags">Remove Tags</button>
                                </div>

                            </div>

                        </div>




                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th>
                                <th>Channel</th>
                                <th>Checkout</th>

                                <th>Date</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Contact Name</th>
                                <th>Phone</th>
                                <th>Tags</th>
                                <th>Recovered</th>
                                <th>Create Order</th>
                                <?php if ($ivr_enabled) { ?>
                                    <th>IVR</th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($orders as $order) {
                            ?>
                                <tr>
                                    <td><input value="<?= $order->id; ?>" type="checkbox" class="multiple_checkboxes" name="checkout_ids"></td>
                                    <td><?= array_key_exists($order->channel_id, $user_channels) ? $user_channels[$order->channel_id] : 'Custom'; ?></td>
                                    <td><a href="<?= $order->checkout_url; ?>" class="text-info" target="_blank"><?= $order->checkout_id; ?></a></td>

                                    <td><?= date('Y-m-d', $order->checkout_created) ?></td>
                                    <td><?php $products = $order->products; ?>
                                        <span data-toggle="tooltip" data-html="true" title="<?= $products; ?>">
                                            <?= mb_strimwidth($products, 0, 20, "..."); ?>
                                        </span>
                                    </td>
                                    <td><?= $order->order_amount; ?></td>
                                    <td>
                                        <?php
                                        $customername = ucwords($order->shipping_fname . ' ' . $order->shipping_lname);
                                        $customerphn = isset($order->shipping_phone) ? $order->shipping_phone : '';
                                        $customeradd1 = isset($order->shipping_address) ? $order->shipping_address : '';
                                        $customeradd2 = isset($order->shipping_address_2) ? $order->shipping_address_2 : '';
                                        $compltadd = $customeradd1 . ' ' . $customeradd2;
                                        $shippcity = $order->shipping_city;
                                        $shipstate = $order->shipping_state;
                                        ?>
                                        <span data-toggle="tooltip" data-html="true" title="<?= $customername . '<br>' . $customerphn . '<br>' . $compltadd . '<br>' . $shippcity . '<br>' . $shipstate . '<br/>' . $order->shipping_zip;; ?>">
                                            <?= mb_strimwidth($customername, 0, 14, "..."); ?>
                                        </span>


                                    </td>
                                    <td><?= $order->shipping_phone; ?></td>

                                    <td>
                                        <?php if (!empty($order->applied_tags)) { ?>
                                            <span data-toggle="tooltip" data-html="true" title="<?= str_replace(',', ', ', ucwords($order->applied_tags)); ?>">
                                                <i class="mdi mdi-tag-multiple"></i>
                                            </span>
                                        <?php } ?>
                                    </td>
                                    <td><?php
                                        if ($order->completed == '1') {
                                        ?>
                                            <button class="btn btn-sm btn-outline-success">Yes</button>
                                        <?php
                                        } else {
                                        ?>
                                            <button class="btn btn-sm btn-outline-danger">No</button>
                                        <?php
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a target="_blank" href="orders/checkout_order/<?= $order->id; ?>" class="btn btn-sm btn-outline-primary">Create Order</a>
                                    </td>
                                    <?php if ($ivr_enabled) {
                                    ?>
                                        <td>
                                            <button class="btn btn-sm btn-outline-info dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="mdi mdi-phone"></i>
                                            </button>

                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">

                                                <button class="dropdown-item make_ivr_call" data-toggle="modal" data-target=".make_ivr_call_modal" data-abandoned-id="<?= $order->id; ?>">Call</button>
                                                <button class="dropdown-item view_ivr_history" data-toggle="modal" data-target=".ivr_history_modal" data-abandoned-id="<?= $order->id; ?>">View History</button>
                                            </div>
                                        </td>
                                    <?php
                                    }
                                    ?>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-md-1">
                        <?php
                        $per_page_options = array(
                            '10' => '10',
                            '20' => '20',
                            '50' => '50',
                            '100' => '100',
                            '200' => '200',
                            '500' => '500',
                        );

                        $js = "class='form-control' onchange='per_page_records(this.value)'";
                        echo form_dropdown('per_page', $per_page_options, $limit, $js);
                        ?>
                    </div>

                    <div class="col-sm-12 col-md-4">
                        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
                    </div>

                    <div class="col-sm-12 col-md-6">
                        <ul class="pagination" style="float: right;margin-right: -50px;">
                            <?php if (isset($pagination)) { ?>
                                <?php echo $pagination ?>
                            <?php } ?>
                        </ul>

                    </div>
                </div>


            </div>

        </div>
    </div>
</div>




<div class="modal fade make_ivr_call_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content" id="ivr_call_modal">

        </div>
    </div>
</div>


<div class="modal fade ivr_history_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" id="ivr_history_data">

        </div>
    </div>
</div>





<script>
    <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
        var page_url = '<?= base_url('apps/checkouts/all') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }

    $('.make_ivr_call').on('click', function(e) {
        e.preventDefault();
        var abandoned_id = $(this).attr('data-abandoned-id');
        $.ajax({
            url: 'apps/ivrcalls/call_abandoned',
            type: "POST",
            data: {
                abandoned_id: abandoned_id,
            },
            cache: false,
            success: function(data) {
                $('#ivr_call_modal').html(data);

            }
        });
    });

    $('.view_ivr_history').on('click', function(e) {
        e.preventDefault();
        var abandoned_id = $(this).attr('data-abandoned-id');
        $.ajax({
            url: 'apps/ivrcalls/abandoned_history',
            type: "POST",
            data: {
                abandoned_id: abandoned_id,
            },
            cache: false,
            success: function(data) {
                $('#ivr_history_data').html(data);

            }
        });
    });
</script>