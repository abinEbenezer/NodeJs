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
<div class="row m-t-10">

    <div class="col-sm-3">
        <input type="text" id="searchDatatable" autocomplete="off"  class="form-control form-control-sm" placeholder="Search here">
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
                    <th>Phone #</th>
                    <th>COD DL Value</th>
                    <th>Wallet Balance</th>
                    <th>Expected COD</th>

                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($records)) {
                    foreach ($records as $record) {
                        
                        if($record->is_franchise=='yes' && $record->is_rsc=='no'){
                            $userview_url="admin/cargo_users/viewuser/".$record->user_id;
                        }
                        if($record->is_franchise=='yes' && $record->is_rsc=='yes'){
                            $userview_url="admin/franchise_rsc_user/viewuser/".$record->user_id;
                        }
                        ?>
                        <tr>
                            <td>
                            <a style="color: #004080;font-weight:bold;" target="_blank" href="<?php echo $userview_url; ?>">
                            <?= ucwords(!empty($record->user_company) ? $record->user_company : $record->user_fname . ' ' . $record->user_lname); ?></td>
                            </a>
                            <td><?= $record->user_phone; ?></td>
                            <td>&#8377;<?= round($record->projected_remittance); ?></td>
                            <td>&#8377;<?= round($record->wallet_balance); ?></td>
                            <td>&#8377;<?= ($record->wallet_balance >= 0) ? round($record->projected_remittance) : round(($record->projected_remittance + $record->wallet_balance)); ?></td>

                        </tr>
                        <?php
                    }
                }
                ?>

            </tbody>
        </table>
    </div>

</div>
