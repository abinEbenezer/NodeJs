
<form method="get" action="<?= base_url('admin/billing/v/invoice'); ?>">
    <div class="row">

        <div class="form-group col-sm-3">
            <label class="font-secondary">Seller Name </label>
            <select name="filter[seller_id][]" multiple class="postName form-control" style="width: 100% !important;">
                <?php
                    if(!empty($seller_name))
                    {
                        foreach ($seller_name as $values)
                        {
                ?>
                <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['seller_id']) && in_array($values->id, $filter['seller_id'])) { ?> selected <?php } ?>><?php echo $values->id.' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                <?php
                        }
                    }
                ?>
            </select>
        </div>
        <div class="form-group col-sm-3">
        <label class="font-secondary"> Month </label>
            <select name="filter[month]" class="form-control js-select2" style="width: 100% !important;">
                <option value="">Select Month</option>
                <?php
                foreach ($months as $month){
                    $selected_month = '';
                    if (!empty($filter['month']))
                        $selected_month = $filter['month'];
                    ?>
                    <option <?php if ($selected_month == $month->month) { ?> selected <?php } ?> value="<?php echo $month->month; ?>"><?php echo ucwords($month->month); ?></option>
                    <?php
                }
                ?>
            </select>
        </div>
        <div class="form-group col-sm-3">
        <label class="font-secondary">Company Type </label>
            <select name="filter[company_type]" class="form-control js-select2" style="width: 100% !important;">
                <option value="">All</option>
              <?php
                $users_done = '';
                if (!empty($filter['company_type']))
                $users_done = $filter['company_type'];
                ?>
                <!-- <option <?php if ($users_done == "ecom") { ?> selected <?php } ?> value="ecom">Ecom</option> -->
                <option <?php if ($users_done == "franchise") { ?> selected <?php } ?> value="franchise">Franchise</option>
                <option <?php if ($users_done == "is_rsc_franchise") { ?> selected <?php } ?> value="is_rsc_franchise">Is Rsc Franchise</option>
                <option <?php if ($users_done == 'is_fba') { ?> selected <?php } ?> value="is_fba">FBA</option>
            </select>
        </div>

        <div class="form-group col-sm-3">
        <label class="font-secondary">State </label>
            <select name="filter[fil_state_code]" class="form-control js-select2" style="width: 100% !important;">
            <option value="">State</option>
            <?php
                foreach ($gst_state_codes as $gst_state_code){
                    $fil_state_code = '';
                    if (!empty($filter['fil_state_code']))
                        $fil_state_code = $filter['fil_state_code'];
                    ?>
                    <option <?php if ($fil_state_code == $gst_state_code) { ?> selected <?php } ?> value="<?php echo $gst_state_code; ?>"><?php echo ucwords($gst_state_code); ?></option>
                    <?php
                }
                ?>
            </select>
        </div>

        <div class="form-group col-sm-3">
        </div>
        <div class="form-group col-sm-3">
        </div>
        <div class="form-group col-sm-3">
        </div>
        <?php //pr($gst_state_codes); ?>
        <div class="form-group col-sm-3" style="float :left;">
       
            <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
            <a href="<?= base_url('admin/billing/v/invoice'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
        </div>
    </div>
</form>
<div class="row" style="margin-top: -20px !important;">
    <div class="col-sm-10"></div>
    <div class="col-sm-2 text-right">

    </div>
</div>
<div class="row">
    <div class="col-sm-12">
        <div class="table-responsive" style="margin-top: 20px;">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>Invoice No. #</th>
                        <th>Seller Name</th>
                        <th>Company Type</th>
                        <th>State</th>
                        <th>Invoice Date</th>
                        <th>Invoice Period</th>
                        <th>Invoice Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // pr($invoices,1);
                    if (!empty($invoices)) {
                       
                        foreach ($invoices as $invoice) {
                            // echo $invoice->id;
                            // echo "<br >";
                            if (!empty($invoice->invoice_no)) {
                                $invoice_no = $invoice->invoice_no;
                            } else {

                                if (strtotime($this->config->item("invice_fr_date")) < $invoice->created) {

                                    if ($invoice->is_franchise == 'yes' && $invoice->is_rsc == 'no') {
                                        $invoice_no = 'BLS/M/WF/'.sprintf('%03d', $invoice->id);
                                    } else if ($invoice->is_franchise == 'yes' && $invoice->is_rsc == 'yes') {
                                        $invoice_no = 'BLS/M/WR/'.sprintf('%03d', $invoice->id);
                                    } else {
                                        $invoice_no = 'BLS/MH/WE/'.sprintf('%03d', $invoice->id);
                                    }
                                } else {
                                    $invoice_no = 'BLS/MH/WE/'.sprintf('%03d', $invoice->id);
                                }
                            }
                            ?>
                            <tr>

                                <td> <?= $invoice_no; ?></td>
                                <td><?= $invoice->company_name; ?></td>
                                <td> <?php 
                                        if($invoice->is_franchise == 'no' && $invoice->login_role == 0){
                                                echo ucfirst("ecom");
                                        }else if($invoice->is_franchise == 'yes' && $invoice->is_rsc == 'no'){
                                                echo ucfirst("franchise");
                                        }else if($invoice->is_franchise == 'yes' && $invoice->is_rsc == 'yes'){
                                                echo ucfirst("rsc franchise");
                                        }
                                        else if($invoice->is_franchise == 'no' && $invoice->is_rsc == 'no' && $invoice->login_role == 1){
                                            echo ucfirst("FBA");
                                    } 
                                    
                                        ?></td>
                                <td>
                                    <?= ucfirst(strtolower($invoice->state)); ?>
                                </td>
                                <td>
                                    <?= date('Y-m-d', $invoice->created); ?>
                                </td>
                                <?php
                                if($invoice->first_day_month == 0 && $invoice->last_day_month == 0)
                                {
                                ?>
                                <td>
                                    <?php 
                                        echo '<Strong> Month:</strong> <span style="color: #3f51b5;">'.$invoice->month.'</span><br>';
                                    ?>
                                </td>
                                <?php
                                }
                                else
                                {
                                ?>
                                <td>
                                    <?php 
                                        echo '<Strong> Month:</strong> <span style="color: #3f51b5;">'.$invoice->month.'</span><br>';
                                        echo '<Strong> Invoice Period:</strong> <span style="color: #3f51b5;">'.date('d', $invoice->first_day_month); ?> To  <?= date('d M Y', $invoice->last_day_month).'</span>';
                                    ?>
                                </td>
                                <?php
                                }
                                ?>
                                <td>&#8377;<?= $invoice->total_amount; ?></td>
                                <td>
                                    <!-- <a target="_blank" href="assets/invoice/<?= $invoice->csv_file; ?>" class="btn btn-sm btn-outline-primary"><i class="mdi mdi-file-excel"></i></a>
                                    <a target="_blank" href="assets/invoice/<?= $invoice->pdf_file; ?>" class="btn btn-sm btn-outline-danger"><i class="mdi mdi-file-pdf"></i></a> -->

                                    <a target="_blank" href="<?= $this->config->item("s3_base_url");  ?>assets/invoices/invoice/<?= $invoice->csv_file; ?>" class="btn btn-sm btn-outline-primary"><i class="mdi mdi-file-excel"></i></a>
                                    <a target="_blank" href="<?= $this->config->item("s3_base_url");  ?>assets/invoices/invoice/<?= $invoice->pdf_file; ?>" class="btn btn-sm btn-outline-danger"><i class="mdi mdi-file-pdf"></i></a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="6" class="text-center">No records found</td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="row">

    <div class="col-sm-12 col-md-6">
        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
    </div>
    <div class="col-sm-12 col-md-6">
        <ul class="pagination" style="float: right;">
            <?php if (isset($pagination)) { ?>
                <?php echo $pagination ?>
            <?php } ?>
        </ul>

    </div>
</div>
