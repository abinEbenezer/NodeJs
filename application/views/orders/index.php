
<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-4">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> <?= ($user_details->is_franchise == 'yes' || $user_details->login_role == '1') ? "Booking" : "Orders"; ?>
                        </h4>
                    </div>
                  
                    <div class="col-md-8 text-right">
                        <!-- <?php if ($user_details->is_franchise == 'yes' || $user_details->login_role == '1') { ?>
                        <a href="franchisee/orders/create" class="btn btn-outline-dark btn-sm"> <i class="mdi mdi-plus"></i>Create Booking</a>
                        <?php } ?> -->



                        <?php if ($user_details->is_franchise == 'yes' || $user_details->login_role == '1')
                        {
                            if($order_type && in_array($order_type, array('cargo')))
                            {
                        ?>
                                <a href="<?= base_url('orders/exportCSV'); ?><?php if (!empty($filter)) { echo "?order_type=cargo&" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                            <?php
                            }
                            elseif($order_type && in_array($order_type, array('ecom')))
                            {
                            ?>
                             <button type="button" class="btn btn-sm btn-outline-dark refresh_orders_button"><i class="mdi mdi-refresh"></i> Refresh</button>
                            <a href="<?= base_url('orders/exportCSV'); ?><?php if (!empty($filter)) { echo "?order_type=ecom&" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                            <?php
                            }
                            ?>
                            <?php if ($user_details->is_franchise == 'yes' && $order_type == 'ecom') { ?>
                            <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target=".import_orders_modal"> <i class="mdi mdi-arrow-up-bold-circle"></i> Import Order</button>
                            <?php
                            }
                            ?>
                           <?php if ($user_details->is_franchise == 'yes' && $order_type == 'cargo') { ?>
                            <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target=".import_cargo_orders_modal"> <i class="mdi mdi-arrow-up-bold-circle"></i> Import Cargo Order</button>
                            <?php
                            }
                            ?>

                            <?php if ($user_details->login_role == '1') { ?>
                            <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target=".import_cargo_orders_modal"> <i class="mdi mdi-arrow-up-bold-circle"></i> Import Cargo Order</button>
                            <?php
                            }
                            ?>



                            <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                            <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                            
                        <?php
                        }
                        else
                        {
                        ?>
                            <a href="<?= base_url('orders/exportCSV'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                            <button type="button" class="btn btn-sm btn-outline-dark refresh_orders_button"><i class="mdi mdi-refresh"></i> Refresh</button>
                            <!-- <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target=".import_orders_modal"> <i class="mdi mdi-arrow-up-bold-circle"></i> Import Order</button> -->
                            <!-- <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target=".import_reverse_orders_modal"> <i class="mdi mdi-arrow-up-bold-circle"></i> Import Reverse Order</button> -->
                            <!-- <a href="orders/create" class="btn btn-outline-dark btn-sm">Create Order</a> -->
                            <!-- <a href="#" class="btn btn-outline-dark btn-sm dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Create Order</a> -->
                            <!-- <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(15px, 29px, 0px);">
                                <a href="orders/create" class="dropdown-item"> <i class="mdi mdi-plus"></i>Create Forward Order</a>
                                <a href="orders/reverse_create" class="dropdown-item"> <i class="mdi mdi-plus"></i>Create Reverse Order</a>
                            </div> -->
                            <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters
                            </button>
                            <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close
                            </button>
                        <?php
                        }
                        ?>
                    </div>
                </div>

            </div>
            <div class="card-body">
                <?php
                $filter_path = ($order_type && in_array($order_type, array('cargo'))) ? 'orders/' . $order_type : 'orders/all';
                ?>
                <form method="get" action="<?= base_url($filter_path) ?>">
                    <div class="row m-b-10" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                        <div class="col-sm-12">
                            <div class="row m-b-10">
                                <div class="col-sm-3">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <label for="email">From Date:</label>
                                            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                                            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <label for="email">Order ID(s):</label>
                                    <input type="text" autocomplete="off" name="filter[order_ids]" value="<?= !empty($filter['order_ids']) ? $filter['order_ids'] : '' ?>" class="form-control" placeholder="Seperted by comma">
                                </div>
                                <div class="form-group col-sm-3">
                                    <label for="email">Product Name:</label>
                                    <input type="text" autocomplete="off" name="filter[product_name]" value="<?= !empty($filter['product_name']) ? $filter['product_name'] : '' ?>" class="form-control" placeholder="Product name to search">
                                </div>
                                <div class="col-sm-3">
                                    <label for="email"><span data-toggle="tooltip" data-html="true" title="" data-original-title="Search by Product or Customer Details">Search Query:</span></label>
                                    <input type="text" autocomplete="off" name="filter[search_query]" value="<?= !empty($filter['search_query']) ? $filter['search_query'] : '' ?>" class="form-control" placeholder="Search Anything">
                                </div>
                                <div class="col-sm-3">
                                    <label for="email">Channel:</label>
                                    <select name="filter[channel_id]" class="form-control js-select2" style="width: 100% !important;">
                                        <option value="">Select Channel</option>
                                        <option value="custom" <?php if (!empty($filter['channel_id']) && $filter['channel_id'] == 'custom') { ?> selected <?php } ?>>Custom Orders</option>
                                        <?php
                                        foreach ($channels as $values) {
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

                                <div class="col-sm-3">
                                    <label for="email">Type:</label>
                                    <select name="filter[pay_method]" class="form-control">
                                        <?php
                                        $pay_method = '';
                                        if (!empty($filter['pay_method']))
                                            $pay_method = $filter['pay_method'];
                                        ?>
                                        <option <?php if ($pay_method == '') { ?> selected <?php } ?> value="">All</option>
                                        <option <?php if ($pay_method == 'cod') { ?> selected <?php } ?> value="cod">COD</option>
                                        <option <?php if ($pay_method == 'prepaid') { ?> selected <?php } ?> value="prepaid">Prepaid</option>
                                        <option <?php if ($pay_method == 'reverse') { ?> selected <?php } ?> value="reverse">Reverse</option>
                                    </select>
                                </div>
                                <div class="col-sm-2">
                                    <label for="email">Tag(s):</label>
                                    <input type="text" autocomplete="off" name="filter[tags]" value="<?= !empty($filter['tags']) ? $filter['tags'] : '' ?>" class="form-control" placeholder="Tag name here">
                                </div>
                                <div class="col-sm-2">
                                    <label for="email">Channel Tag(s):</label>
                                    <input type="text" autocomplete="off" name="filter[channel_tags]" value="<?= !empty($filter['channel_tags']) ? $filter['channel_tags'] : '' ?>" class="form-control" placeholder="channel Tags name here">
                                </div>

                                <div class="col-sm-2" style="margin-top:34px;">
                                    <button type="submit" class="btn btn-sm btn-success">Apply</button>
                                    <a href="<?= base_url($filter_path) ?>" class="btn btn-sm btn-primary">Clear</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="row border-top p-t-10 p-b-10 action_row_default">
                    <div class="col-sm-10">
                        <div class="btn-group " role="group">
                            <?php
                            $applied_filters = !empty($_GET) ? $_GET : array('filter' => array());
                            $status_filters = $applied_filters;
                            $status_filters['filter']['fulfillment'] = '';
                            $status_filters['filter']['segment_id'] = '';
                            $btn_class = 'btn-default';

                            $filter_path = ($order_type && in_array($order_type, array('cargo'))) ? 'orders/' . $order_type : 'orders/all';
                            ?>
                            <a href="<?= base_url($filter_path) . '?' . http_build_query($status_filters); ?>" class="btn  <?= (empty($_GET['filter']['segment_id']) && (!isset($_GET['filter']['fulfillment']) || $_GET['filter']['fulfillment'] == '')) ? 'btn-dark' : 'btn-outline-dark'; ?>">All Orders</a>
                            <?php
                            $status_filters['filter']['fulfillment'] = 'new';
                            ?>
                            <a href="<?= base_url($filter_path) . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['fulfillment']) && $_GET['filter']['fulfillment'] == 'new') ? 'btn-dark' : 'btn-outline-dark'; ?>">Not Shipped (<?= array_key_exists('new', $count_by_status) ? $count_by_status['new'] : '0' ?>)</a>


                            <?php
                            $status_filters['filter']['fulfillment'] = 'booked';
                            ?>
                            <a href="<?= base_url($filter_path) . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['fulfillment']) && $_GET['filter']['fulfillment'] == 'booked') ? 'btn-dark' : 'btn-outline-dark'; ?>">Booked (<?= array_key_exists('booked', $count_by_status) ? $count_by_status['booked'] : '0' ?>)</a>
                            <?php
                            $status_filters['filter']['fulfillment'] = 'cancelled';
                            ?>
                        </div>
                    </div>
                </div>
                <div class="row p-t-10 border-top  p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
                            </div>
                            <div class="input-group-append">
                                <?php
                                if ($user_details->is_franchise == 'no') {
                                ?>
                                    <!-- <button type="button" class="btn btn-outline-dark bulk-ship-button" data-toggle="modal" data-target=".bd-example-modal-sm"><i class="mdi mdi-package-variant-closed"></i> Bulk Ship</button> -->
                                <?php
                                } elseif ($user_details->is_franchise == 'yes' && in_array($order_type, array('ecom'))) {
                                ?>
                                    <button type="button" class="btn btn-outline-dark bulk-ship-franchise-button "  data-toggle="modal" data-target=".bd-example-modal-sm"><i class="mdi mdi-package-variant-closed"></i> Bulk Ship</button>
                                   <?php //if($user_id_seller =='6046'){ ?>
                                    <button type="button" class="btn btn-outline-dark bulk-ship-consigner-button" data-toggle="modal" data-target=".bd-example-modal-sm-id"><i class="mdi mdi-package-variant-closed"></i>Add Consignor</button>

                                <?php
                                  // }
                                } else {
                                ?>
                                <?php
                                }
                                ?>

<div class="input-group-append">
                                <button class="btn btn-outline-dark dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="mdi mdi-tag-multiple"></i> Tags
                                </button>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <button class="dropdown-item add_remove_tags_button" data-toggle="modal" data-tag-action="orders/add" data-target=".add_remove_tags">Add Tags</button>
                                    <button class="dropdown-item add_remove_tags_button" data-toggle="modal" data-tag-action="orders/remove" data-target=".add_remove_tags">Remove Tags</button>
                                </div>

                            </div>
                                <button type="button" class="btn btn-outline-dark bulk-cancel-order-button"><i class="mdi mdi-cancel text-danger"></i> Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <?php //if ($order_type == 'ecom') { ?><th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th><?php //} ?>
                                <th>Channel</th>
                                <th>Order</th>
                                <th>Date</th>
                                <th>Product</th>
                                <th>Payment</th>
                                <th>Collectable Amount</th>
                                <th>Method</th>
                                <th style="width: 10%;"><?= ($order_type && in_array($order_type, array('cargo'))) ? 'Consignee' : 'Customer'; ?></th>
                                <th>Zip Code</th>
                                <th>Channel Tags </th>
                                <th>Tags</th>
                                <th>Weight</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($orders)) {
                                $details_required = array(
                                    'order_id' => 'Order ID',
                                    'shipping_fname' => 'Customer Name',
                                    'shipping_address' => 'Address',
                                    'shipping_city' => 'City',
                                    'shipping_state' => 'State',
                                    'shipping_zip' => 'Pin Code',
                                    'shipping_phone' => 'Phone Number',
                                    'order_amount' => 'Order Amount',
                                    'order_payment_type' => 'Payment Type'
                                );

                                foreach ($orders as $order) {
                                    $valid_shipment = true;
                                    $valid_shipment_error = '';
                                    foreach ($details_required as $d_key => $d_value) {
                                        if (empty($order->{$d_key})) {
                                            $valid_shipment = false;
                                            $valid_shipment_error .= $details_required[$d_key] . ', ';
                                        } else {
                                            switch ($d_key) {
                                                case 'shipping_phone':
                                                    if (!isValidPhone($order->{$d_key})) {
                                                        $valid_shipment = false;
                                                        $valid_shipment_error .= $details_required[$d_key] . ', ';
                                                    }
                                                    break;
                                                case 'shipping_zip':
                                                    if (!isValidZip($order->{$d_key})) {
                                                        $valid_shipment = false;
                                                        $valid_shipment_error .= $details_required[$d_key] . ', ';
                                                    }
                                                    break;
                                            }
                                        }
                                    }

                                    $view_path = ($order_type && in_array($order_type, array('cargo'))) ? 'orders/view_' . $order_type : 'orders/view';
                            ?>
                                    <tr>
                                        <?php// if ($order_type == 'ecom') { ?><td><?php if ($order->fulfillment_status == 'new' && $valid_shipment) { ?><input value="<?= $order->id; ?>" type="checkbox" class="multiple_checkboxes" name="order_ids"><?php //} ?></td><?php } ?>
                                        <td>
                                            <?= (!empty($order->channel_name)) ? ucwords($order->channel_name) : 'Custom'; ?>
                                        </td>
                                        <td><a style="color: #4c66fb;" target="_blank" href="<?= $view_path; ?>/<?= $order->id; ?>"><?= $order->order_id; ?></a></td>
                                        <td><?= date('M d, Y', $order->order_date); ?></td>
                                        <td><?php $products = $order->products . ' ' . "(" . $order->products_sku . ")"; ?>
                                            <span data-toggle="tooltip" data-html="true" title="<?= $products; ?>">
                                                <?= mb_strimwidth($products, 0, 20, "..."); ?>
                                            </span>
                                        </td>
                                        <td><?= $order->order_amount; ?></td>
                                        <td><?php if($order->order_payment_type !='COD' || $order->collectable_amount !='0'){ echo $order->collectable_amount; } ?></td>
                                        <td><?= strtoupper($order->order_payment_type); ?></td>
                                        <td>
                                            <?php
                                            $customercompany_name = ucwords($order->shipping_company_name);
                                            $customername = ucwords($order->shipping_fname . ' ' . $order->shipping_lname);
                                            $customerphn = isset($order->shipping_phone) ? $order->shipping_phone : '';
                                            $customeradd1 = isset($order->shipping_address) ? $order->shipping_address : '';
                                            $customeradd2 = isset($order->shipping_address_2) ? $order->shipping_address_2 : '';
                                            $compltadd = $customeradd1 . ' ' . $customeradd2;
                                            $shippcity = $order->shipping_city;
                                            $shipstate = $order->shipping_state;
                                            ?>
                                            <span data-toggle="tooltip" data-html="true" title="<?= $customername . '<br>' . (!empty($customercompany_name) ? ucwords($customercompany_name) . '<br/>' : '') . $customerphn . '<br>' . $compltadd . '<br>' . $shippcity . '<br>' . $shipstate; ?>">
                                                <?= mb_strimwidth($customername, 0, 14, "..."); ?>
                                            </span>


                                        </td>
                                        <td>
                                            <?= ucwords($order->shipping_zip); ?>
                                        </td>
                                        <td>
                                            <?= ucwords($order->order_tags); ?>
                                        </td>
                                        <td>
                                        <?php if (!empty($order->applied_tags)) { ?>
                                            <span data-toggle="tooltip" data-html="true" title="<?= str_replace(',', ', ', ucwords($order->applied_tags)); ?>">
                                                <i class="mdi mdi-tag-multiple"></i>
                                            </span>
                                        <?php } ?>
                                    </td>
                                        <td>
                                       <?php
                                        // if(strtolower($order->weight_unit) == 'kg') {
                                           
                                        //     echo $order->package_weight . ' Kg';
                                        // }else{
                                        //     echo round(($order->package_weight/1000), 2). ' Kg';
                                        // }
                                        ?>
                                            <?= is_numeric($order->package_weight) ? round($order->package_weight / 1000, 2) : '0'; ?> Kg
                                        </td>
                                        <td>
                                            <?php if ($order->fulfillment_status == 'new') {
                                            ?>
                                                <?php if (!$valid_shipment) {
                                                    if ($order->order_payment_type == 'reverse') {
                                                ?>
                                                        <a href="orders/reverse_create/<?= $order->id; ?>" target="blank" data-toggle="tooltip" data-html="true" title="<?= $valid_shipment_error; ?>" class="btn btn-outline-warning btn-sm"><i class="mdi mdi-pencil"></i> Edit</a>
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <a href="orders/create/<?= $order->id; ?>" target="blank" data-toggle="tooltip" data-html="true" title="<?= $valid_shipment_error; ?>" class="btn btn-outline-warning btn-sm"><i class="mdi mdi-pencil"></i> Edit</a>
                                                    <?php
                                                    }
                                                } else {
                                                       
                                                    if ($user_details->is_franchise == 'yes' || $user_details->login_role == '1') {
                                                      //  $order->business_type == 'b2c'
                                                        if($order->order_type == 'ecom'){ ?>
                                                         <button type="button" class="btn btn-outline-primary  btn-sm " onclick="bulkshipfranchisebutton('<?= $order->id; ?>', this);" data-toggle="modal" data-target=".bd-example-modal-sm">Ship</button>
                                                    <?php }else{
                                                        ?>
                                                         <button type="button" class="btn btn-outline-primary  btn-sm" onclick="ship_order('<?= $order->id; ?>', this);">Ship </button>
                                                  <?php  }
                                                } else { ?>
                                                        <!-- <button type="button" class="btn btn-outline-primary shipnowbtn btn-sm" data-order-id='<?= $order->id; ?>' data-toggle="modal" data-target=".bd-example-modal-sm">Ship</button> -->

                                                <?php
                                                    }
                                                }
                                                ?>
                                            <?php
                                            } elseif ($order->fulfillment_status == 'booked') {
                                            ?>
                                                <button type="button" class="btn btn-outline-success btn-sm">Booked</button>
                                            <?php } elseif ($order->fulfillment_status == 'cancelled') { ?>
                                                <button type="button" class="btn btn-outline-danger btn-sm">Cancelled</button>
                                            <?php } elseif ($order->fulfillment_status == 'fulfilled') { ?>
                                                <button type="button" style="background-color: #19b5fe; color: white" class="btn btn-sm" data-toggle="tooltip" data-html="true" title="<?= ucwords($order->fulfilled_from_api);?>">Fulfilled</button>
                                            
                                            <?php }
                                            else {
                                            ?>
                                                <button type="button" style="background-color: #19b5fe; color: white" class="btn btn-sm" data-toggle="tooltip" data-html="true" title="<?= ucwords($order->fulfilled_from_api);?>"><?= ucwords($order->fulfillment_status);?></button>
                                            <?php
                                            }
                                            ?>
                                        </td>
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="12" class="text-center">No Records found</td>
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
<div class="modal fade " id="account_manager-modal" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel"> Add Consignor</h5>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">

                        <form method="post" id="apply_manager_form" action="admin/cargo_users/apply_manager">
                            <div class="form-group">

                                <select required name='consigner_id' id="consigner_id" class="form-control js-select2" style="width: 100% !important;">
                                    <option value="">Select Consignor</option>
                                    <?php

                                    foreach ($customer as $a) {

                                    ?>
                                        <option value="<?= $a->id; ?>"><?= $a->fname . '-' . $a->phone; ?></option>
                                    <?php } ?>
                                </select>
                                <div class="modal-footer">
                                    <input type="hidden" id="esc_ids" value="" name="escalation_ids">
                                    <button type="submit" class="btn btn-primary" id="change_account_submit">Submit</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                        Close
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" id="fulfillment_info">

        </div>
    </div>
</div>


<div class="modal fade import_orders_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content" id="fulfillment_info">
            <form method="post" action="<?= $user_details->is_franchise == 'yes' ? base_url('form/import_new') : base_url('orders/import'); ?>" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Bulk Upload Orders</h5>
                </div>
                <div class="modal-body">
                    <div class="row">


                        <div class="col-sm-12 p-b-10">
                            Download sample order upload file : <a class="text-info" href="<?= $user_details->is_franchise == 'yes' ?  $this->config->item("s3_base_url").'assets/orders_samples_franchise_v1.csv' : $this->config->item("s3_base_url").'assets/orders_samples_franchise_v1.csv'; ?>">Download</a>
                        </div>
                        <div class="col-sm-12 m-t-10">
                            <div class="m-b-10">
                                <div class="input-group mb-3">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="importFile" required>
                                        <label class="custom-file-label" for="inputGroupFile02">Choose file</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-sm-12 text-right">
                            <button type="submit" class="btn btn-primary">Upload</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>

                    <div class="row border-top m-t-20">
                        <div class="col-sm-12 p-t-10 text-center">
                            <b>Bulk Order Update</b>
                        </div>
                        <div class="col-sm-12 p-t-10">
                            For bulk orders update export orders and import the file after updates.<br />
                        </div>

                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

<div class="modal fade import_cargo_orders_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content" id="fulfillment_info">
         <form method="post" action="<?= ($user_details->is_franchise == 'yes' || $user_details->login_role == '1') ? base_url('orders/cargo_import') : "" ?>" enctype="multipart/form-data">       <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Bulk Upload Orders</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                  
                        <div class="col-sm-12 p-b-10">
                        Download sample cargo order upload file :
                         <?php if($user_details->is_franchise == 'yes'){ ?>
                         <a class="text-info" href="<?= $user_details->is_franchise == 'yes' ? $this->config->item("s3_base_url").'assets/cargo_orders_samples.csv' : "" ?>">Download</a>
                         <?php } ?>
 
                         <?php if($user_details->login_role == '1'){ ?>
                         <a class="text-info" href="<?= $user_details->login_role == '1' ? $this->config->item("s3_base_url").'assets/cargo_orders_samples.csv' : "" ?>">Download</a>
                         <?php } ?>
                        </div>
                        <div class="col-sm-12 m-t-10">
                            <div class="m-b-10">
                                <div class="input-group mb-3">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="importFile" required>
                                        <label class="custom-file-label" for="inputGroupFile02">Choose file</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-sm-12 text-right">
                            <button type="submit" class="btn btn-primary">Upload</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>

                    <div class="row border-top m-t-20">
                        <div class="col-sm-12 p-t-10 text-center">
                            <b>Bulk Order Update</b>
                        </div>
                        <div class="col-sm-12 p-t-10">
                            For bulk orders update export orders and import the file after updates.<br />
                        </div>

                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

<div class="modal fade import_reverse_orders_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content" id="fulfillment_info">
            <form method="post" action="<?= base_url('orders/import_reverse'); ?>" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Upload Reverse Bulk Orders</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 p-b-10">
                            Download sample order upload file : <a class="text-info" href="<?= $this->config->item("s3_base_url");  ?>assets/orders_reverse_samples.csv">Download</a>
                        </div>
                        <div class="col-sm-12 m-t-10">
                            <div class="m-b-10">
                                <div class="input-group mb-3">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="importreverseFile">
                                        <label class="custom-file-label" for="inputGroupFile02">Choose file</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-sm-12 text-right">
                            <button type="submit" class="btn btn-primary">Upload</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>

                    <div class="row border-top m-t-20">
                        <div class="col-sm-12 p-t-10 text-center">
                            <b>Bulk Order Update</b>
                        </div>
                        <div class="col-sm-12 p-t-10">
                            For bulk orders update export orders and import the file after updates.<br />
                        </div>

                    </div>
                </div>
            </form>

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

<div class="modal fade add_edit_segment_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="add_edit_segment_form">

        </div>
    </div>
</div>




<script>
    <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
        var currentLocation = window.location;
        var page_url = currentLocation + '<?= '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }

    $('.refresh_orders_button').on('click', function(e) {
        e.preventDefault();
        $.ajax({
            url: 'orders/refresh',
            type: "GET",
            cache: false,
            success: function(data) {
                alert('Refresh request received');

            }
        });
    });

    function bulkshipfranchisebutton(order_id, element) {
     
    $.ajax({
        url: 'orders/getBulkShipFranchise/',
        type: "GET",
        datatype: "JSON",
        data: {"courier_type": "b2c",order_id:order_id},
        cache: false,
        success: function(data) {
            $('#fulfillment_info').html(data);
        }
    });
    }

    function ship_order(order_id, element) {
        $.ajax({
            url: 'form/ship_order/' + order_id,
            type: "GET",
            cache: false,
            success: function(data) {
                data = JSON.parse(data);
                if (data.response) {
                    $('.js-error').html('<div class="alert alert-success alert-dismissible fade show" role="alert">Order Shipped Successfully<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                    $("html, body").animate({
                        scrollTop: 5
                    }, "slow");
                    $(element).parent().html('<button type="button" class="btn btn-outline-success btn-sm">Booked</button>');
                } else {
                    $('.js-error').html('<div class="alert alert-danger alert-dismissible fade show" role="alert">' + data.message + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                    $("html, body").animate({
                        scrollTop: 5
                    }, "slow");
                }

            }
        });
    }



    $('.bulk-ship-consigner-button').on('click', function(e) {
        var escalation_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            escalation_ids.push($(this).val());
        });
        if (escalation_ids.length < 1) {
            alert('Please select records');
            return;
        }

        $("#esc_ids").val(escalation_ids);
        $('#account_manager-modal').modal('show');
    });

    $("#change_account_submit").on('click', function(e) {
			var consigner_id = $('select#consigner_id option:selected').val();
            
			e.preventDefault();
			var verifyConfirm = confirm("Are you sure");
            
			if (verifyConfirm == true) {
				var order_id = $('#esc_ids').val();
			
				$.ajax({
					url: 'orders/consigner_add',
					type: "POST",
					data: {
						order_id: order_id,
						consigner_id: consigner_id
					},
					cache: false,
					success: function(data) {
						if (data.success)
							location.reload();
						else if (data.error)
							alert(data.error);
					}
				});
			}
		});
</script>