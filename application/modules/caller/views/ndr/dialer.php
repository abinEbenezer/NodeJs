<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-8">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> NDR #<?= $ndr->id; ?>
                        </h4>
                    </div>
                    <div class="col-sm-4 text-right">
                        <?php if (!$is_single) { ?>
                            <a href="caller/ndr/dialer" class="btn btn-sm btn-warning">NEXT <i class="mdi mdi-arrow-right-bold"></i></a>
                        <?php }  ?>
                    </div>

                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class=" col-lg-4">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><b>Order Details</b></li>
                            <li class="list-group-item"><b>Order#</b> : <?= (!empty($order->order_id)) ? $order->order_id : '' ?></li>
                            <li class="list-group-item"><b>Order Date</b> : <?= (!empty($order->order_date)) ? date('Y-m-d', $order->order_date) : '' ?></li>
                            <li class="list-group-item"><b>Order Amount</b> : <?= (!empty($order->order_amount)) ? round($order->order_amount, 2) : '' ?> - <?= (!empty($order->order_payment_type)) ? strtoupper($order->order_payment_type) : '' ?></li>
                            <li class="list-group-item"><b>Courier</b> : <?= (!empty($courier->display_name)) ? ucwords($courier->display_name) : '' ?></li>
                            <li class="list-group-item"><b>AWB/Tracking Number</b> : <a class="text-info" target="tracking" href="shipping/tracking/<?= (!empty($shipment->awb_number)) ? $shipment->awb_number : '' ?>"><?= (!empty($shipment->awb_number)) ? $shipment->awb_number : '' ?></a></li>
                            <li class="list-group-item"><b>Shipment Status</b>: <?= strtoupper($shipment->ship_status); ?></li>

                        </ul>

                    </div>
                    <div class=" col-lg-4">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><b>Customer Details</b></li>
                            <li class="list-group-item"><b>Name</b> : <?= (!empty($order->shipping_fname)) ? ucwords($order->shipping_fname . ' ' . $order->shipping_lname) : '' ?></li>
                            <li class="list-group-item"><b>Mobile</b> : <?= (!empty($order->shipping_phone)) ? $order->shipping_phone : '' ?></li>
                            <li class="list-group-item"><b>Address</b> : <?= !empty($order) ? ucwords($order->shipping_address . ', ' . $order->shipping_address_2) : '' ?></li>
                            <li class="list-group-item"><b>City</b> : <?= (!empty($order->shipping_city)) ? ucwords($order->shipping_city) : '' ?> <b>State</b> : <?= (!empty($order->shipping_state)) ? ucwords($order->shipping_state) : '' ?> <b>Pin</b> : <?= (!empty($order->shipping_zip)) ? ucwords($order->shipping_zip) : '' ?> </li>
                        </ul>

                    </div>
                    <div class=" col-lg-4 text-center">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><b>NDR Reason: </b><?= $ndr->latest_remarks; ?></li>
                            <li class="list-group-item">
                                <button class="btn btn-success dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="mdi mdi-phone"></i> Call Customer
                                </button>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <?php if ($user_details->rules->ivr_type == 'local') { ?>
                                        <a href="http://192.168.1.200/apis/mdial.php?ext=<?= $user_details->rules->ivr_extension; ?>&number=91<?= $order->shipping_phone; ?>&call_type=ndr&ref_id=<?= $ndr->id; ?>&user_id=<?= $user_details->id; ?>&call_id=null&recording_url=null&from_no=<?= $user_details->rules->ivr_extension; ?>&to_no=<?= $order->shipping_phone; ?>" class="dropdown-item" target="_new">Call</a>
                                    <?php } else { ?>
                                        <button class="dropdown-item make_ivr_call" data-toggle="modal" data-target=".make_ivr_call_modal" data-ndr-id="<?= $ndr->id; ?>">Call</button>
                                    <?php } ?>
                                    <button class="dropdown-item view_ivr_history" data-toggle="modal" data-target=".ivr_history_modal" data-ndr-id="<?= $ndr->id; ?>">View History</button>
                                </div>

                            </li>
                            <li class="list-group-item"><button class="btn btn-info submit-ndr-response" data-toggle="modal" data-target="#ndr_submit_model" data-ndr-id="<?= $ndr->id; ?>">Take NDR Action</button></li>


                            <li class="list-group-item">
                                <form method="post" action="<?= base_url('caller/ndr/change_status'); ?>" id="ndr_change_status">
                                    <input type="hidden" name="ndr_id" value="<?= $ndr->id ?>">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="inputGroup-sizing-default">Call Status</span>
                                        </div>
                                        <?php
                                        $caller_status = array(
                                            '' => 'Select Status',
                                            'unreachable' => 'Unreachable',
                                            'not picked' => 'Not Picked',
                                            'call later' => 'Call Later',
                                        );
                                        $js = "class='form-control' required";
                                        echo form_dropdown('status', $caller_status, $ndr->caller_status, $js);
                                        ?>

                                        <div class="input-group-append">
                                            <button class="btn btn-info" type="submit">Apply</button>
                                        </div>
                                    </div>
                                </form>
                            </li>

                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="table-responsive ">
                        <table class="table m-t-50">
                            <thead>
                                <tr>
                                    <th class="text-center">Product</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-right">Product Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $k = 0;
                                foreach ($products as $details) {
                                ?>
                                    <tr>
                                        <td class="text-center" id="oldproductname">
                                            <p class="text-black m-0"><?php echo $details->product_name; ?></p>
                                        </td>
                                        <td class="text-center" id="oldproductqty"><?php echo $details->product_qty; ?>
                                        </td>
                                        <td class="text-right"><?php echo $details->product_price; ?></td>
                                    </tr>
                                <?php
                                    $k++;
                                }
                                ?>
                                <?php if ($order->shipping_charges > 0) { ?>
                                    <tr class="bg-light">
                                        <td colspan="2" class="text-right">Shipping Charges</td>
                                        <td colspan="2" class="text-right"><?php echo $order->shipping_charges; ?> Rs.</td>
                                    </tr>
                                <?php } ?>
                                <?php if ($order->discount > 0) { ?>
                                    <tr class="bg-light">
                                        <td colspan="2" class="text-right">Discount</td>
                                        <td colspan="2" class="text-right"><?php echo $order->discount; ?> Rs.</td>
                                    </tr>
                                <?php } ?>
                                <tr class="bg-light">
                                    <td colspan="2" class="text-right">Grand Total</td>
                                    <td colspan="2" class="text-right"><?php echo $order->order_amount; ?> Rs.</td>
                                </tr>
                            </tbody>
                        </table>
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

<div class="modal fade modal-slide-right " id="ndr_submit_model" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="width: 415px !important;">
        <div class="modal-content" style="height:auto;">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel">NDR Submit Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?= base_url('caller/ndr/action'); ?>" id="ndr_submit_form">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card-body">
                                <div class="form-group">
                                    <input type="hidden" id="ndr_id" value="" name="ndr_id">
                                    <select name="action" required class="form-control">
                                        <option value="">Choose Action</option>
                                        <option value="rto">RTO</option>
                                        <option value="re-attempt">Re-Attempt</option>
                                        <option value="hold 48 hours">Hold For 48Hrs</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Remark</label>
                                    <textarea class="form-control" required name="remarks" placeholder="Enter Remark"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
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



<script>
    $('.make_ivr_call').on('click', function(e) {
        e.preventDefault();
        var ndr_id = $(this).attr('data-ndr-id');
        $.ajax({
            url: 'caller/ivrcalls/call_ndr',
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
            url: 'caller/ivrcalls/ndr_history',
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

    $("#ndr_submit_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'caller/ndr/action',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success) {
                    alert('Action submitted');
                    $('#ndr_submit_model').modal('toggle');

                } else if (data.error)
                    alert(data.error);

            }
        });
    });

    $("#ndr_change_status").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: this.action,
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    alert('Status Updated');
                else if (data.error)
                    alert(data.error);

            }
        });
    });
</script>