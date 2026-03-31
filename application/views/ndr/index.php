<?php
$user_channels = array();
if (!empty($channels)) {
    foreach ($channels as $channel) {
        $user_channels[$channel->id] = $channel->channel_name;
    }
}
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-8">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> NDR
                        </h4>
                    </div>
                    <div class="col-sm-4 text-right">
                        <a href="<?= base_url('ndr/exportCSV'); ?><?php
                                                                    if (!empty($filter)) {
                                                                        echo "?" . http_build_query($_GET);
                                                                    }
                                                                    ?>" class="btn btn-outline-dark btn-sm"><i
                                class="mdi mdi-arrow-down-bold-circle"></i> Export</a>

                        <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target=".import_ndr_modal">
                            <i class="mdi mdi-arrow-up-bold-circle"></i> CSV Update</button>

                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm"
                            <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i
                                class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm"
                            <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i
                                class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="get" action="<?= base_url('ndr') ?>">
                    <div class="row m-b-10" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;"
                        <?php } ?>>
                        <div class="col-sm-12">
                            <div class="row m-b-10">
                                <div class="col-sm-12">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <label for="email">From Date:</label>
                                                    <input type="text" autocomplete="off"
                                                        data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>"
                                                        data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"
                                                        class="form-control date-range-picker col-sm-12">
                                                    <input type="hidden" autocomplete="off" id="date-min"
                                                        name="filter[start_date]"
                                                        value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>"
                                                        placeholder="from">
                                                    <input type="hidden" autocomplete="off" id="date-max"
                                                        name="filter[end_date]"
                                                        value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"
                                                        placeholder="to">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Order ID(s):</label>
                                            <input type="text" autocomplete="off" name="filter[order_ids]"
                                                value="<?= !empty($filter['order_ids']) ? $filter['order_ids'] : '' ?>"
                                                class="form-control" placeholder="Enter order ids seperated by comma">
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">AWB NO(s):</label>
                                            <input type="text" autocomplete="off" name="filter[awb_no]"
                                                value="<?= !empty($filter['awb_no']) ? $filter['awb_no'] : '' ?>"
                                                class="form-control" placeholder="Enter AWB no(s) seperated by comma">
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="email">Method:</label>
                                            <select name="filter[pay_method]" class="form-control js-select2"
                                                style="width: 100% !important;">
                                                <?php
                                                $pay_method = '';
                                                if (!empty($filter['pay_method']))
                                                    $pay_method = $filter['pay_method'];
                                                ?>
                                                <option <?php if ($pay_method == '') { ?> selected <?php } ?> value="">
                                                    All</option>
                                                <option <?php if ($pay_method == 'cod') { ?> selected <?php } ?>
                                                    value="cod">COD</option>
                                                <option <?php if ($pay_method == 'prepaid') { ?> selected <?php } ?>
                                                    value="prepaid">Prepaid</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="email">Attempts:</label>
                                            <select name="filter[attempts]" class="form-control js-select2"
                                                style="width: 100% !important;">
                                                <?php
                                                $attempts = '';
                                                if (!empty($filter['attempts']))
                                                    $attempts = $filter['attempts'];
                                                ?>
                                                <option <?php if ($attempts == '') { ?> selected <?php } ?> value="">All
                                                </option>
                                                <option <?php if ($attempts == '1') { ?> selected <?php } ?> value="1">
                                                    Attempt 1</option>
                                                <option <?php if ($attempts == '2') { ?> selected <?php } ?> value="2">
                                                    Attempt 2</option>
                                                <option <?php if ($attempts == '3') { ?> selected <?php } ?> value="3">
                                                    Attempt 3</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="email">Channel:</label>
                                            <select name="filter[channel_id]" class="form-control js-select2"
                                                style="width: 100% !important;">
                                                <option value="">Select Channel</option>
                                                <option value="custom"
                                                    <?php if (!empty($filter['channel_id']) && $filter['channel_id'] == 'custom') { ?>
                                                    selected <?php } ?>>Custom Orders</option>
                                                <?php
                                                foreach ($channels as $values) {
                                                    $channel_id = '';
                                                    if (!empty($filter['channel_id']))
                                                        $channel_id = $filter['channel_id'];
                                                ?>
                                                <option <?php if ($channel_id == $values->id) { ?> selected <?php } ?>
                                                    value="<?php echo $values->id; ?>">
                                                    <?php echo ucwords($values->channel_name); ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-sm-2" style="margin-top:27px;">
                                            <button type="submit" class="btn btn-sm btn-success">Apply</button>
                                            <a href="<?= base_url('ndr'); ?>" class="btn btn-sm btn-primary">Clear</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="row border-top p-t-10 action_row_default">
                    <div class="col-sm-2">
                        <?php
                        $applied_filters = !empty($_GET) ? $_GET : array('filter' => array());
                        $status_filters = $applied_filters;
                        $status_filters['filter']['status'] = '';
                        $btn_class = 'btn-default';
                        ?>
                        <a href="<?= base_url('ndr') . '?' . http_build_query($status_filters); ?>"
                            class="btn btn-block m-b-15 ml-2 mr-2 btn-sm  <?= (!isset($_GET['filter']['status']) || $_GET['filter']['status'] == '') ? 'btn-info' : 'btn-default'; ?>">Action
                            Required
                            (<?= (!empty($count_by_status->action_required)) ? $count_by_status->action_required : '0'; ?>)</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['status'] = 'submitted';
                        ?>
                        <a href="<?= base_url('ndr') . '?' . http_build_query($status_filters); ?>"
                            class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'submitted') ? 'btn-info' : 'btn-default'; ?>">Action
                            Requested
                            (<?= (!empty($count_by_status->action_requested)) ? $count_by_status->action_requested : '0'; ?>)</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['status'] = 'delivered';
                        ?>
                        <a href="<?= base_url('ndr') . '?' . http_build_query($status_filters); ?>"
                            class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'delivered') ? 'btn-info' : 'btn-default'; ?>">Delivered
                            (<?= (!empty($count_by_status->delivered)) ? $count_by_status->delivered : '0'; ?>)</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['status'] = 'rto';
                        ?>
                        <a href="<?= base_url('ndr') . '?' . http_build_query($status_filters); ?>"
                            class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'rto') ? 'btn-info' : 'btn-default'; ?>">RTO
                            (<?= (!empty($count_by_status->rto)) ? $count_by_status->rto : '0'; ?>)</a>
                    </div>
                </div>
                <div class="row p-t-10 border-top p-b-10 action_row_selected sticky-top border-bottom"
                    style="display: none;">
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text  border-dark"> <b
                                        class="multiple_select_count">0</b>&nbsp;selected</span>
                            </div>
                            <div class="input-group-append">
                                <button type="button" class="btn btn-outline-dark btn-sm fill_bulk_ndr"><i
                                        class="mdi mdi-package-variant-closed"></i> Bulk NDR</button>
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
                                <th>NDR Date</th>
                                <th>Order</th>
                                <th>Product</th>
                                <th>Payment</th>
                                <th>Customer</th>
                                <th>Carrier</th>
                                <th>Status</th>
                                <th>Exception Info</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($ndrs)) {
                                foreach ($ndrs as $ndr) {
                            ?>
                            <tr>
                                <td>
                                    <?php if ($ndr->ndr_action == 'ndr' && !in_array($ndr->ship_status, array('rto', 'delivered'))) { ?>
                                    <input value="<?= $ndr->id; ?>" type="checkbox" class="multiple_checkboxes"
                                        name="ndr_ids">
                                    <?php } ?>
                                </td>
                                <td><?= array_key_exists($ndr->channel_id, $user_channels) ? $user_channels[$ndr->channel_id] : 'Custom'; ?>
                                </td>
                                <td><?= date('Y-m-d', $ndr->created); ?></td>
                                <td><a target="_blank" class="text-info"
                                        href="orders/view/<?= $ndr->order_id; ?>"><?= $ndr->order_number; ?></a></td>

                                <td>
                                    <span data-toggle="tooltip" data-html="true"
                                        title="<?= $ndr->products; ?>"><?= mb_strimwidth($ndr->products, 0, 14, "..."); ?>
                                    </span>
                                </td>
                                <td><?= $ndr->order_amount; ?>(<?= ucwords($ndr->order_payment_type) ?>)</td>
                                <td>
                                    <?php
                                            $customername = ucwords($ndr->shipping_fname . ' ' . $ndr->shipping_lname);
                                            $customerphn = isset($ndr->shipping_phone) ? $ndr->shipping_phone : '';
                                            $customeradd1 = isset($ndr->shipping_address) ? $ndr->shipping_address : '';
                                            $customeradd2 = isset($ndr->shipping_address_2) ? $ndr->shipping_address_2 : '';
                                            $compltadd = $customeradd1 . ' ' . $customeradd2;
                                            $shippcity = $ndr->shipping_city;
                                            $shipstate = $ndr->shipping_state;
                                            ?>
                                    <span data-toggle="tooltip" data-html="true"
                                        title="<?= $customername . '<br>' . $customerphn . '<br>' . $compltadd . '<br>' . $shippcity . '<br>' . $shipstate; ?>">
                                        <?= mb_strimwidth($customername, 0, 14, "..."); ?><br />
                                    </span>
                                    <?= $customerphn; ?>
                                </td>
                                <td>
                                    <?= strtoupper($ndr->courier_name); ?><br />
                                    <a target="blank" class="text-info"
                                        href="shipping/tracking/<?= $ndr->awb_number ?>">#<?= ucwords($ndr->awb_number); ?></a>
                                </td>
                                <td><?= strtoupper($ndr->ship_status) ?> <?php if ($ndr->ship_status == 'rto' && !empty($ndr->rto_status)) {
                                                                                        echo strtoupper($ndr->rto_status);
                                                                                    } ?></td>
                                <td style="max-width:200px;">
                                    <span class="text-success"><?= $ndr->ndr_attempt; ?> Attempt(s)</span><br />
                                    <?php if ($ndr->ndr_action == 'ndr') { ?>
                                    <?= $ndr->ndr_remarks; ?><br />
                                    <?php } ?>
                                    <a class="text-info show_ndr_history" href="#" data-ndr-id="<?= $ndr->id; ?>">Show
                                        History</a>

                                </td>
                                <td style="max-width:200px;">
                                    <?php if ($ndr->ndr_action == 'ndr' && !in_array($ndr->ship_status, array('rto', 'delivered'))) { ?>
                                    <button type="button" data-toggle="modal" data-target="#ndr_submit_model"
                                        class="btn btn-outline-info btn-sm submit-ndr-response"
                                        data-ndr-id="<?= $ndr->id; ?>">Take Action</button>
                                    <?php } elseif ($ndr->ndr_action != 'ndr') { ?>
                                    <span class="text-success"><?= strtoupper($ndr->ndr_action) ?></span><br />
                                    <?= $ndr->ndr_remarks; ?>
                                    <?php } else { ?>
                                    <?php echo '-'; ?>
                                    <?php } ?>

                                </td>
                            </tr>
                            <tr style="display:none;" class="ndr_history_tr ndr_history_tr_<?= $ndr->id ?>">
                                <td colspan="9" class="ndr_history_td_<?= $ndr->id ?>"></td>
                            </tr>
                            <?php
                                }
                            } else {
                                ?>
                            <tr>
                                <td colspan="12" class="text-center">No Records Found</td>
                            </tr>
                            <?php
                            }
                            ?>

                        </tbody>
                    </table>
                    <!--Remark Popup start here-->
                    <div class="modal fade modal-slide-right " id="ndr_submit_model" tabindex="-1" role="dialog"
                        aria-labelledby="slideRightModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document" style="width: 415px !important;">
                            <div class="modal-content" style="height:auto;">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="slideRightModalLabel">NDR Submit Form</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form method="post" action="<?= base_url('ndr/action'); ?>" id="ndr_submit_form">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <input type="hidden" id="ndr_id" value="" name="ndr_id">
                                                        <select name="action" class="form-control" id="choose">
                                                            <option value="">Choose Action</option>
                                                            <option value="rto">RTO</option>
                                                            <option value="re-attempt">Re-Attempt</option>
                                                            <option value="hold 48 hours">Hold For 48Hrs</option>
                                                            <option value="update-phone">Update Phone Number</option>
                                                            <option value="update-address">Update Address</option>
                                                        </select>
                                                    </div>

                                                    <div id="phoneNumberNdr"></div>
                                                    <div id="addressNdr"></div>
                                                    <!-- <div class="form-group" id="otherName" style="display: none;">
                                                        <label>Phone Number</label>
                                                        <input type="text" name="phone_number"
                                                            class="form-control" required>
                                                    </div> -->

                                                    <div class="form-group" id="date-picker">
                                                        <label>Re-Attempt Date </label>
                                                        <input type="text" name="reattemptdate"
                                                            class="form-control input-daterange-timepicker-next-day">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Remark</label>
                                                        <textarea class="form-control" name="remarks"
                                                            placeholder="Enter Remark"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Submit</button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">
                                                        Close
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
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
                        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing
                            <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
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


<div class="modal fade import_ndr_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <form method="post" action="<?= base_url('ndr/import'); ?>" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Bulk NDR Update</h5>
                </div>
                <div class="modal-body">
                    <div class="row">


                        <div class="col-sm-12 p-b-10">
                            Export NDR and upload same file after updates.
                        </div>
                        <div class="col-sm-12 m-t-10">
                            <div class="m-b-10">
                                <div class="input-group mb-3">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="importFile">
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
                            <b>How to use</b>
                        </div>
                        <div class="col-sm-12 p-t-10">
                            <ul>
                                <li>
                                    Export NDR using the export option given on this page.</li>
                                <li>
                                    Mention your NDR action & remarks in fields "Seller Action" & "Seller Remarks"
                                    respectively.
                                </li>
                                <li> Valid Values for Seller Action are : <b>Re-Attempt</b>, <b>RTO</b>, <b>Hold 48
                                        Hours</b>, <b>update-phone</b>,<b>update-address</b>
                                </li>

                            </ul>
                        </div>

                    </div>
                </div>
            </form>

        </div>
    </div>
</div>


<div class="modal fade make_ivr_call_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content" id="ivr_call_modal">

        </div>
    </div>
</div>


<div class="modal fade ivr_history_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" id="ivr_history_data">

        </div>
    </div>
</div>


<script>
<?php unset($_GET['perPage']); ?>

function per_page_records(per_page = false) {
    var page_url = '<?= base_url('ndr/index') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
    window.location.href = page_url;
}

$('.make_ivr_call').on('click', function(e) {
    e.preventDefault();
    var ndr_id = $(this).attr('data-ndr-id');
    $.ajax({
        url: 'apps/ivrcalls/call_ndr',
        type: "POST",
        data: {
            ndr_id: ndr_id,
        },
        cache: false,
        success: function(data) {
            $('#ivr_call_modal').html(data);

        }
    });
});

$('.view_ivr_history').on('click', function(e) {
    e.preventDefault();
    var ndr_id = $(this).attr('data-ndr-id');
    $.ajax({
        url: 'apps/ivrcalls/ndr_history',
        type: "POST",
        data: {
            ndr_id: ndr_id,
        },
        cache: false,
        success: function(data) {
            $('#ivr_history_data').html(data);

        }
    });
});

$(document).ready(function() {
    $("#choose").on("change", function() {
        
        if ($(this).val() === "update-phone") {
            $('#phoneNumberNdr').addClass();
            var fName = $('<div class="form-group" id="otherName"><label>Phone Number</label><input type="text" name="phone_number"class="form-control" required> </div>');
           // alert(fName);
            $('#otherAddress').remove();
            $("#phoneNumberNdr").append(fName);
        }else if($(this).val() === "update-address"){
            var fName = $('<div class="form-group" id="otherAddress"><label>Address <small>( Only initial address required )</small></label><textarea class="form-control" name="alternateCustomerAddress" placeholder="Enter Address" required></textarea> </div>');
           // alert(fName);
            $('#otherName').remove();
            $("#addressNdr").append(fName);
            
            
        } else {
            $('#otherName').remove();
            $('#otherAddress').remove();
        }
    });
});

$.each($(".date-picker-next-day"), function() {
    $(this).datepicker({ format: 'yyyy-mm-dd', });
});

</script>

