<div class="row  m-t-10 m-b-10">
    <div class="col-sm-12 text-right">
        <button type="button" class="btn btn-default show_hide_filter btn-sm" <?php if (!empty($filter)) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
        <button type="button" class="btn btn-default show_hide_filter btn-sm" <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i></button>
    </div>
</div>
<form method="get" action="<?= base_url('admin/remittance/reports/remittance') ?>">
    <div class="row" id="filter_row" <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>>
        <div class="col-sm-12">
            <div class="form-row">
                <div class="col-sm-3" style="margin-top:-30px;">
                    <div class="row">
                        <div class="col-sm-12">
                            <label for="email">From Date:</label>
                            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                        </div>
                    </div>
                </div>
                <div class="form-group col-sm-3" style="margin-top:-30px;">
                    <label for="email">Remittance ID:</label>
                    <input type="text" name="filter[remittance_id]" value="<?= !empty($filter['remittance_id']) ? $filter['remittance_id'] : '' ?>" class="form-control" placeholder="Search remittance ID">
                </div>
                <div class="form-group col-sm-3" style="margin-top:-30px;">
                    <label for="email">UTR No:</label>
                    <input type="text" name="filter[utr_no]" value="<?= !empty($filter['utr_no']) ? $filter['utr_no'] : '' ?>" class="form-control" placeholder="Search by UTR No.">
                </div>
                <div class="form-group col-sm-3" style="margin-top:-30px;">
                    <label for="email">Company Name:</label>
                    <select name="filter[seller_id]" class="company_post_name form-control" style="width: 100% !important;">
                        <!-- <option value="">Select Company </option> -->
                        <?php
                        // $sellerid = '';
                        // if (!empty($filter['seller_id']))
                        //     $sellerid = $filter['seller_id'];

                        // foreach ($users as $values) {
                        ?>
                            <option value="<?= !empty($filter['seller_id']) ? $filter['seller_id'] : '' ?>"> <?= !empty($seller_name) ? $seller_name : '' ?> </option>
                        <?php
                        // }
                        ?>
                    </select>
                </div>
                <div class="form-group col-sm-2">
                    <label for="email">Paid Status</label>
                    <select name="filter[paid_status]" class="form-control" style="width: 100% !important;">
                        <?php
                        $paid_status = '';
                        if (!empty($filter['paid_status']))
                            $paid_status = $filter['paid_status'];
                        ?>
                        <option <?php if ($paid_status == '') { ?> selected="" <?php } ?> value="">All</option>
                        <option <?php if ($paid_status == 'no') { ?> selected="" <?php } ?> value="no">Unpaid</option>
                        <option <?php if ($paid_status == 'yes') { ?> selected="" <?php } ?> value="yes">Paid</option>
                    </select>
                </div>

                <div class="form-group col-sm-2">
                    <label for="email">Created By</label>
                    <select name="filter[created_by]" class="form-control" style="width: 100% !important;">
                        <?php
                        $created_by = '';
                        if (!empty($filter['created_by']))
                            $created_by = $filter['created_by'];
                        ?>
                        <option <?php if ($created_by == '') { ?> selected="" <?php } ?> value="">All</option>
                        <option <?php if ($created_by == 'seller') { ?> selected="" <?php } ?> value="seller">Seller</option>
                        <option <?php if ($created_by == 'xpressbees') { ?> selected="" <?php } ?> value="xpressbees">Xpressbees</option>
                    </select>
                </div>

                <div class="form-group col-sm-2">
                    <label for="email">User Type</label>
                    <select name="filter[is_franchise]" class="form-control js-select2" style="width: 100% !important;">
                        <?php
                        $is_franchise = '';
                        if (!empty($filter['is_franchise']))
                            $is_franchise = $filter['is_franchise'];
                        ?>
                        <option <?php if ($is_franchise == '') { ?> selected="" <?php } ?> value="">All</option>
                        <option <?php if ($is_franchise == 'yes') { ?> selected="" <?php } ?> value="yes">Franchise</option>
                        <option <?php if ($is_franchise == 'rsc') { ?> selected="" <?php } ?> value="rsc">Rsc</option>
                    </select>
                </div>
                <div class="form-group col-sm-2">
                    <label for="email">COD Hybrid Status</label>
                    <select name="filter[cod_hybrid_status]" class="form-control js-select2" style="width: 100% !important;">
                        <?php
                        $cod_hybrid_status = '';
                        if (!empty($filter['cod_hybrid_status']))
                            $cod_hybrid_status = $filter['cod_hybrid_status'];
                        ?>
                        <option <?php if ($cod_hybrid_status == '0') { ?> selected="" <?php } ?> value="0">All</option>
                        <option <?php if ($cod_hybrid_status == '1') { ?> selected="" <?php } ?> value="1">Non Hybrid</option>
                        <option <?php if ($cod_hybrid_status == '2') { ?> selected="" <?php } ?> value="2">Hybrid</option>
                    </select>
                </div>

                <div class="form-group col-sm-2" style="margin-top:34px;">
                    <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                    <a href="<?= current_url(); ?>" class="btn btn-sm btn-default">Clear</a>
                </div>
            </div>

        </div>
    </div>
</form>
<style>
    .table-sm th {
        text-align: center !important;
    }

    .table-sm td {
        text-align: center !important;
    }
</style>
<div class="row">
    <div class="table-responsive">
   
        <table class="table table-hover table-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Remittance ID</th>
                    <th>Company</th>
                    <th>COD Amount</th>
                    <th>Created</th>
                    <th>Paid</th>
                    <th>Freight Deductions</th>
                    <th>Remittance Amount</th>
                    <th>Payment Date</th>
                    <th>UTR No.</th>
                    <th>Created By</th>
                    <th>Download</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($remittances)) {
                    $i = 1;

                    foreach ($remittances as $remittance) {
                        if($remittance->is_franchise=='yes' && $remittance->is_rsc=='no'){
                            $userview_url="admin/cargo_users/viewuser/".$remittance->user_id;
                        }
                        if($remittance->is_franchise=='yes' && $remittance->is_rsc=='yes'){
                            $userview_url="admin/franchise_rsc_user/viewuser/".$remittance->user_id;
                        }
                ?>
                        <tr>
                            <td><?= $i; ?></td>
                            <td><?= $remittance->id; ?></td>
                            <td>
                            <a style="color: #004080;font-weight:bold;" target="_blank" href="<?php echo $userview_url; ?>">
                            <?= ucwords(!empty($remittance->user_company) ? $remittance->user_company : $remittance->user_fname . ' ' . $remittance->user_lname); ?>
                            </a>
                            </td>
                            <td>&#8377;<?= round($remittance->amount, 2); ?></td>
                            <td><?= date('M d, Y', $remittance->created); ?></td>
                            <td><?= ($remittance->paid == '1') ? 'Yes' : 'No'; ?></td>
                            <td>&#8377;<?= !empty($remittance->freight_deductions) ? round($remittance->freight_deductions, 2) : '0'; ?></td>
                            <td>&#8377;<?= !empty($remittance->remittance_amount) ? round($remittance->remittance_amount, 2) : '0'; ?></td>
                            <td><?= !empty($remittance->payment_date) ? date('M d, Y', $remittance->payment_date) : ''; ?></td>
                            <td><?= $remittance->utr_number; ?></td>
                            <td><?= ($remittance->seller_created == '1') ? 'Seller' : 'Xpressbees'; ?></td>
                            <td><a href="admin/remittance/exportRemittanceAWB/<?= $remittance->id; ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a></td>

                        </tr>
                <?php
                        $i++;
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-sm-12 col-md-6">
        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
    </div>
    <div class="col-sm-12 col-md-6">
        <ul class="pagination" style="float: right;
            margin-right: 0px;">
            <?php if (isset($pagination)) { ?>
                <?php echo $pagination ?>
            <?php } ?>
        </ul>
    </div>
</div>