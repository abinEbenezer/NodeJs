<style>
    .dataTables_filter {
        display: none;
        width: 50%;
        float: right;
        text-align: right;
    }
    .dataTables_paginate{
        float: right;
        text-align: right;
    }
</style>
<form action="<?= current_url(); ?>" method="post">
    <div class="row m-t-10">
        <div class="col-sm-3">
        <label for="text">Search By Seller Name</label>    
		<input type="text" id="searchDatatable" autocomplete="off"  class="form-control form-control-sm" placeholder="Search by seller name">
        </div>
        <div class="col-sm-3">
        </div>

        <div class="col-sm-6 text-right">

        </div>
    </div>

    <div class="row  m-t-10">

        <div class="col-sm-12 table-responsive">
            <table class="table table-hover table-sm datatable table-bordered" >
                <thead>
                    <tr>
                        <th>Company Name</th>
                        <th>Total DL Value</th>
                        <th>COD DL Value</th>
                        <th>Total remitted</th>
                        <th>Pending Balance</th>
                        <th>Total Freight</th>
                        <th>Pending Freight</th>
                        <th>Remittance Bal.</th>
                        <th>In Transit</th>
                        <th>Projected Remittance</th>
                        <th>Courier Expected</th>
                        <th>Early Paid</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($records)) {
                        foreach ($records as $record) {
                            ?>
                            <tr>
                                <td style="width:150px;">
                                <a style="color: #004080;font-weight:bold;" target="_blank" href="admin/users/viewuser/<?php echo $record->user_id; ?>">
                                <?= ucwords(!empty($record->user_company) ? $record->user_company : $record->user_fname . ' ' . $record->user_lname); ?>
                                </a>
                                </td>
                                <td><?= round($record->total_delivered_value); ?></td>
                                <td><?= round($record->cod_delivered_value); ?></td>
                                <td>
                                    <span class="float-left">
                                        <?= round($record->remitted_amount); ?>
                                    </span>
                                    <span class="float-right">
                                        <?php if ($record->remitted_amount > 0) { ?>
                                            <a target="_blank" href="admin/remittance/reports/remittance?filter[seller_id]=<?= $record->user_id; ?>" ><i class="mdi mdi-link-variant"></i></a>
                                        <?php } ?>
                                    </span>
                                </td>
                                <td><?= $pending_bal = round($record->cod_delivered_value - $record->remitted_amount); ?></td>
                                <td>
                                    <span class="float-left">
                                        <?= round($record->total_freight); ?>
                                    </span>
                                    <span class="float-right">
                                        <a href="" class=" viewSellerFreightHistory"  data-seller-id ='<?= $record->user_id; ?>' data-toggle="modal"
                                                data-target=".viewFreightHistoryPop"><i class="mdi mdi-file-find"></i></a>
                                    </span>
                                </td>
                                <td>
                                    <?= round($record->wallet_balance); ?>
                                </td>
                                <td><?= round($pending_bal + $record->wallet_balance); ?></td>
                                <td><?= $record->in_transit_shipments; ?></td>
                                <td><?= round($record->projected_remittance); ?></td>
                                <td><?= round($record->seller_expected); ?></td>
                                <td><?= round($record->early_paid); ?></td>
                            </tr>
                            <?php
                        }
                    }
                    ?>

                </tbody>
            </table>
        </div>

    </div>
</form>
<div class="modal fade viewFreightHistoryPop"  tabindex="-1" role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" id="viewFreightHistoryPop">

        </div>
    </div>
</div>

<script>
    $('.viewSellerFreightHistory').on('click', function (e) {
        e.preventDefault();
        var seller_id = $(this).attr('data-seller-id');

        $.ajax({
            url: 'admin/remittance/seller_freight_history/' + seller_id,
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function (data) {
                $('#viewFreightHistoryPop').html(data);
            }
        });

    });
</script>