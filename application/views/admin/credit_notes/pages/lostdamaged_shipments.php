<?php  if (in_array('lost_damage_list', $user_details->permissions)) { ?>
    <div class="row m-t-30">
        <div class="col-sm-12 m-b-20">   
        <form method="get" action="<?= base_url('admin/Credit_notes/v/lostdamaged_shipments'); ?>">
        <div class="row" id="filter_row">
        <div class="col-sm-3">
            <label for="email">From Date:</label>
            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"  class="form-control date-range-picker col-sm-12">
            <input type="hidden" autocomplete="off" id="date-min"  name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
            <input type="hidden" autocomplete="off" id="date-max"  name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">

        </div>
           <div class="form-group col-sm-3">
                <label class="font-secondary">Seller Name</label>
                <select name="filter[seller_id]" class="form-control postName form-control-sm" style="width: 100% !important;">
                    <option value="">Select Seller</option>    
                    <?php
                        // foreach ($users as $values) {
                        // $sellerid = '';
                        // if (!empty($filter['seller_id']))
                        // $sellerid = $filter['seller_id'];
                    ?>
                    <option <?php if ($sellerid == $values->id) { ?> selected <?php  } ?> value="<?php  echo $values->id; ?>"><?php echo ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                   <?php //} ?>                
                   </select>
            </div>
            <div class="col-sm-3">
            <label for="email">AWB NO(s):</label>
            <input type="text" autocomplete="off" name="filter[awb_no]" value="<?= !empty($filter['awb_no']) ? $filter['awb_no'] : '' ?>" class="form-control" placeholder="AWB Separated by comma">
            </div>
        <div class="col-sm-3" style="margin-top:32px;">
            <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
            <a href="<?= base_url('admin/Credit_notes/v/lostdamaged_shipments'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
        </div>
         </div>
        </form>        
        </div>

        <div class="col-sm-12">
        <div class="table-responsive" style="margin-top: 20px;">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>                        
                        <th>Date</th>
                        <th>Seller Name</th>
                        <th>Company Name</th>
                        <th>Ref No</th>
                        <th>AWB Number</th>
                        <th>Credit</th>                                                 
                        <th>Closing Balance</th> 
                        <th>status</th>
                        <th>Description</th>                        
                    </tr>
                </thead>
                <tbody>
                <?php
                if (!empty($history)) {
                    $i = 1;
                    foreach ($history as $his) {
                ?>
                        <tr>
                            <td><?= (!empty($his->created)) ? date('M d, Y H:i', $his->created) : ''; ?></td>
                            <td><?= $his->fname . ' ' . $his->lname; ?></td>
                            <td><a target="_blank;" href="<?php echo base_url('admin/users/viewuser/'); ?><?php echo $his->userid; ?>" style="color: #004080;font-weight:bold;"><?= $his->company_name; ?></a></td>
                            <td>#<?= $his->id; ?></td>
                            <td><?= $his->awb_number; ?></td>
                            <td><?= ($his->type == 'credit') ? round($his->amount, 2) : '-' ?></td>
                            <td><?= round($his->balance_after, 2) ?></td>
                            <td><?= $his->ship_status ?></td>
                            <td><?= ucwords($his->notes); ?></td>
                        </tr>
                    <?php
                        $i++;
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="8" class="text-center">No Records Found</td>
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
<?php  } ?>