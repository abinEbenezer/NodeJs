<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <!-- <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Awb Lists
                        </h4> -->
                    </div>
                    <div class="col-sm-6 text-right">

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
                <form method="get" action="<?= base_url('admin/child_plans/v/consignor_list') ?>">


                    <div class="row m-b-10" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;"
                        <?php } ?>>
                        <div class="col-sm-12">
                            <div class="row m-b-10">

                                <div class="form-group col-sm-3" style="margin-top:2px;">
                                    <label class="font-secondary">Multiple Franchise Name </label>

                                    <select class="selleer_post_name form-control" multiple
                                        style="width: 100% !important;" name="filter[id][]">
                                        <?php
											if(!empty($users)){
											foreach ($users as $values) {
											?>
                                        <option value="<?php echo $values->id; ?>"
                                            <?php if (!empty($filter['id']) && in_array($values->id, $filter['id'])) { ?>
                                            selected <?php } ?>>
                                            <?php echo $values->id.' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?>
                                            (<?php echo ucwords($values->company_name) ?>)</option>
                                        <?php
											}}
											?>
                                    </select>
                                </div>


                                <div class="form-group col-sm-3" style="margin-top:2px;">
                                    <label for="email">Select Consignor </label>
                                    <select name='filter[consigner_id]' id="consigner_filter"
                                        class="form-control js-select2 consignor" style="width: 100% !important;">
                                        <option value="">Select Consignor</option>
                                        <?php
                                  $consigner_id = '';
                                  if (!empty($filter['consigner_id']))
                                          $consigner_id = $filter['consigner_id'];


                                    foreach ($customer as $a) {

                                    ?>
                                        <option <?php if ($consigner_id == $a->id) { ?> selected <?php } ?>
                                            value="<?php echo $a->id; ?>">
                                            <?= ucfirst($a->username).'-'.$a->fname . '-' . $a->phone; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>


                                <div class="col-sm-2 m-t-40">
                                    <button type="submit" class="btn btn-sm btn-success">Apply</button>
                                    <a href="<?= base_url('admin/child_plans/v/consignor_list'); ?>"
                                        class="btn btn-sm btn-primary">Clear</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>


                <div class="row p-t-10 border-top  p-b-10 action_row_selected sticky-top border-bottom"
                    style="display: none;">
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text  border-dark"> <b
                                        class="multiple_select_count">0</b>&nbsp;selected</span>
                            </div>
                            <div class="input-group-append">

                                <button type="button" class="btn btn-outline-dark bulk-assign-plan-button"
                                    data-toggle="modal" data-target=".bd-example-modal-sm-id"><i
                                        class="mdi mdi-package-variant-closed"></i>Assign Plan Name</button>

                                <button class="btn btn-outline-dark bulk-remove-button"><i
                                        class="mdi mdi-cancel text-danger"></i> Remove Plan</button>


                            </div>
                        </div>
                    </div>



                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>

                                <th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th>
                                <th>Consignor Name</th>
                                <th>Consignor code</th>
                                <th>FR Id</th>
                                <th>FR Company Name</th>
                                <th>Plan Name</th>

                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($plans)) { foreach ($plans as $plan) { ?>
                            <tr>
                                <td>
                                    <input value="<?= $plan->id; ?>" type="checkbox" class="multiple_checkboxes"
                                        name="shipping_ids">
                                    <input value="<?= $plan->parent_id; ?>" type="hidden" class="multiple_checkboxes"
                                        name="seller_ids">

                                    <!-- <input value="<?= $plan->plan_name; ?>" type="hidden" class="multiple_checkboxes"
                                        name="plans_name"> -->
                                </td>

                                <td><?= ucwords($plan->fname).' '.ucwords($plan->lname); ?></td>
                                <td><?= ucwords($plan->username); ?></td>
                                <td><?= $plan->parent_id; ?></td>
                                <td><?= ucwords($plan->company_name); ?></td>
                                <td><?= ucwords($plan->plan_name); ?></td>

                            </tr>
                            <?php } } else { ?>
                            <tr>
                                <td colspan="8" class="text-center">No Records Found</td>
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
                        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing
                            <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <ul class="pagination" style="float: right;
                            margin-right: -50px;">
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
</div>




<!--customer Popup pricing plan-->
<div class="modal fade " id="account_manager-modal" role="dialog" aria-labelledby="slideRightModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel"> Child Pricing Plan <span id="usrname_name"></span>
                </h5>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">

                        <form method="post" id="apply_manager_form" action="admin/cargo_users/apply_manager">
                            <div class="form-group">

                                <select required name='plan_id' id="plan_id" class="form-control js-select2"
                                    style="width: 100% !important;">
                                    <option value="">Select Plans Name</option>
                                    <?php

                                    foreach ($plan_lists as $a) {

                                    ?>
                                    <option value="<?= $a->id; ?>"><?= ucfirst($a->plan_name); ?></option>
                                    <?php } ?>
                                </select>
                                <div class="modal-footer">
                                    <input type="hidden" id="seller_id" value="" name="seller_id">
                                    <input type="hidden" id="cus_id" value="" name="cus_id">

                                    <button type="submit" class="btn btn-primary"
                                        id="assign_child_pricing_plan">Submit</button>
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


<script>
<?php unset($_GET['perPage']); ?>

function per_page_records(per_page = false) {
    var page_url =
        '<?= base_url('admin/child_plans/v/consignor_list') . '?' . http_build_query($_GET) . '&perPage=' ?>' +
        per_page;
    window.location.href = page_url;
}


$('.bulk-assign-plan-button').on('click', function(e) {
    var escalation_ids = [];
    var seller_id = [];
    $.each($("input[class='multiple_checkboxes']:checked"), function() {
        escalation_ids.push($(this).val());
        seller_id.push($("input[name='seller_ids']").val());
        // seller_id = $("input[name='seller_ids']").val();
    });
    if (escalation_ids.length < 1) {
        alert('Please select records');
        return;
    }

    $("#seller_id").val(seller_id);
    $("#cus_id").val(escalation_ids);
    $('#account_manager-modal').modal('show');
});



$(".selleer_post_name").on("select2:select", function(e) {
    var user_ids = $(e.currentTarget).val();

    if (!user_ids)
        return false

    $.ajax({
        url: 'admin/child_plans/getConsinorList',
        type: "POST",
        data: {
            user_ids: user_ids,
        },
        cache: false,
        success: function(data) {
            console.log(data);
            $('.consignor').empty();
            $('.consignor').append('<option value="">Select Consignor</option>')
            $.each(data, function(index, cityObj) {
                $('.consignor').append('<option value="' + cityObj.id + '">' + cityObj
                    .fname + ' ' + cityObj.username + '</option>')
            });
        }
    });
});

$("#assign_child_pricing_plan").on('click', function(e) {
    var plan_id = $('select#plan_id option:selected').val();
    var seller_id = $('#seller_id').val();

    e.preventDefault();
    var verifyConfirm = confirm("Are you sure");

    if (verifyConfirm == true) {
        var cus_id = $('#cus_id').val();

        $.ajax({
            url: 'admin/child_plans/assign_planname_consignor',
            type: "POST",
            data: {
                plan_id: plan_id,
                cus_id: cus_id,
                seller_id: seller_id
            },
            cache: false,
            success: function(data) {
                if (data.success) {
                    //location.reload();
                    $('.js-error').html(
                        '<div class="alert alert-success alert-dismissible fade show" role="alert">Plan Assign Successfully<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                        );
                    $("html, body").animate({
                        scrollTop: 5
                    }, "slow");
                    location.reload(3000);
                } else if (data.error) {
                    alert(data.error);
                }
            }
        });
    }
});


$('.bulk-remove-button').on('click', function(e) {
    var escalation_ids = [];
    var seller_id = [];
    var plan_id = [];
    $.each($("input[class='multiple_checkboxes']:checked"), function(key, value) {
        escalation_ids.push($(this).val());
        seller_id.push($("input[name='seller_ids']").val());
    });

    // alert($("input[name='plans_name']").val());

    if (escalation_ids.length < 1) {
        alert('Please select records');
        return;
    }

    e.preventDefault();
    var verifyConfirm = confirm("Are you sure");

    if (verifyConfirm == true) {
        var cus_id = $('#cus_id').val();

        $.ajax({
            url: 'admin/child_plans/remove_plan_consignor',
            type: "POST",
            data: {
                cus_id: escalation_ids,
                seller_id: seller_id
            },
            cache: false,
            success: function(data) {
                if (data.success) {
                    //location.reload();

                    $("html, body").animate({
                        scrollTop: 5
                    }, "slow");
                    location.reload(3000);
                } else if (data.error) {
                    alert(data.error);
                }
            }
        });
    }
});
</script>