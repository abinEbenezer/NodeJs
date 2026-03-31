<?php
$sections = array(
    'orders' => array(
        'order_number' => '#Number',
        'order_date' => 'Order Date',
        'order_amount' => 'Amount',
        'order_payment_type' => 'Payment Type',
        'shipping_fname' => 'First Name',
        'shipping_lname' => 'Last Name',
        'shipping_address' => 'Address 1',
        'shipping_address_2' => 'Address 2',
        'shipping_phone' => 'Phone',
        'shipping_city' => 'City',
        'shipping_state' => 'State',
        'shipping_zip' => 'Pincode',
        'package_weight' => 'Weight',
        'package_length' => 'Length',
        'package_height' => 'Height',
        'package_breadth' => 'Breadth',
        'fulfillment_status' => 'Order Status',
        'shipping_charges' => 'Shipping Charges',
        'discount' => 'Discount Applied',
        'products' => 'Product Details'
    ),
    'shipment' => array(
        'shipment_date' => 'Shipment Date',
        'awb_number' => 'AWB Number',
        'ship_status' => 'Shipment Status',
        'remittance_id' => 'Remittance ID',
        'pickup_time' => 'Pickup Time',
        'delivered_time' => 'Delivered Time',
        'charged_weight' => 'Charged Weight',
        'zone' => 'Zone',
        'status_updated_at' => 'Last Status Updated',
    ),
    'ndr' =>
    array(
        'attempts' => 'NDR Attempts Info'
    )



);


?>
<div class="row">

    <div class="col-md-12">
        <form method="post" action="<?= current_url(); ?>">
            <div class="row m-b-10" id="filter_row">
                <div class="col-sm-12">
                    <div class="row m-b-10">
                        <div class="col-sm-3">
                            <div class="row">
                                <div class="col-sm-12">
                                    <label for="email">Date Range:</label>
                                    <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                                    <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                    <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <style>
                            .custom-control-label-new {
                                position: relative;
                                margin-bottom: 0;
                                vertical-align: top;
                            }
                        </style>

                        <div class="custom-control custom-checkbox custom-control-inline">
                            <input class="form-check-input" type="checkbox" value="" id="select_all_checkboxes">
                            <label class="" for="select_all_checkboxes">
                                Select All
                            </label>
                        </div>

                        <?php foreach ($sections as $s_key =>  $section) { ?>
                            <div class="col-sm-12 m-b-5 p-b-5 m-t-10">
                                <b><?= ucwords($s_key); ?></b>
                            </div>
                            <div class="col-sm-12 border-bottom p-b-15">
                                <?php foreach ($section as $field_key => $field_name) { ?>
                                    <div class="custom-control custom-checkbox custom-control-inline">
                                        <?= form_checkbox('fields[]', $field_key, set_value('', false), 'class="custom-control-input multiple_checkboxes" id="customCheckDisabled' . $field_key . '"'); ?>
                                        <label class="custom-control-label" for="customCheckDisabled<?= $field_key; ?>"><?= ucwords($field_name); ?></label>
                                    </div>
                                <?php  } ?>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="row m-b-10 m-t-10">
                        <div class="col-sm-12 text-center">
                            <button type="submit" class="btn btn-md btn-success">Generate</button>
                        </div>

                    </div>

                </div>
            </div>
        </form>

    </div>
</div>
<script type="text/javascript">
    $("#select_all_checkboxes").click(function() {

        if (this.checked) {
            $('.multiple_checkboxes').each(function() {
                $(this).prop('checked', true).trigger('change');
            });
        } else {
            $('.multiple_checkboxes').each(function() {
                $(this).prop('checked', false).trigger('change');
            });
        }
    });
</script>