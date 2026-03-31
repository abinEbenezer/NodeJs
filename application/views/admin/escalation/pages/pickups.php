<div class="row m-t-15">
    <div class="col-lg-12">
        <div class="row m-b-10">
            <div class="col-sm-8">

            </div>
            <div class="col-sm-4 text-right">
                <a href="<?= base_url('admin/escalations/exportPickups'); ?><?php if (!empty($_GET['filter'])) {
                                                                                echo "?" . http_build_query($_GET);
                                                                            } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
            </div>
        </div>


        <form method="get" action="<?= base_url('admin/escalations/v/pickups') ?>">
            <div class="row m-b-10" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                <div class="col-sm-12">
                    <div class="m-b-0">
                        <div class="card-body">
                            <div class="form-row">
                                <div class="col-sm-2">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <label for="email">From Date:</label>
                                            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                                            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-sm-2" style="margin-top:2px;">
                                    <label for="email">Escalation ID:</label>
                                    <input type="text" name="filter[escalation_id]" value="<?= !empty($filter['escalation_id']) ? $filter['escalation_id'] : '' ?>" class="form-control" placeholder="Escalation ID to search">
                                </div>
                                <div class="form-group col-sm-2" style="margin-top:2px;">
                                    <label class="font-secondary">Seller Name </label>
                                    <select name="filter[seller_id][]" multiple class="form-control postName" style="width: 100% !important;">
                                        <?php

                                        if (!empty($seller_namee)) {
                                            foreach ($seller_namee as $values) {
                                        ?>
                                                <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['seller_id']) && in_array($values->id, $filter['seller_id'])) { ?> selected <?php } ?>><?php echo $values->id . ' ' . ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>

                                        <?php
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="form-group col-sm-2" style="margin-top:2px;">
                                    <label class="font-secondary">Account Manager </label>
                                    <select name="filter[manager_id_in][]" multiple class="form-control js-select2" style="width: 100% !important;">
                                        <option value="">Select Manager</option>
                                        <?php foreach ($admin_users as $a_user) {
                                        ?>
                                            <option value="<?= $a_user->id; ?>" <?php if (!empty($filter['manager_id_in']) && in_array($a_user->id, $filter['manager_id_in'])) { ?> selected="" <?php } ?>><?= ucwords($a_user->fname . ' ' . $a_user->lname); ?></option>
                                        <?php } ?>

                                    </select>
                                </div>
                                <div class="form-group col-sm-2" style="margin-top:2px;">
                                    <label for="email">Courier Name:</label>
                                    <select name="filter[courier_id]" class="form-control js-select2" multiple style="width: 100% !important;">
                                        <option value="">Select Courier</option>
                                        <?php if (!empty($couriers)) foreach ($couriers as $courier) { ?>
                                            <option value="<?= $courier->id; ?>" <?php if (!empty($filter['courier_ids']) && in_array($courier->id, $filter['courier_ids'])) { ?> selected="" <?php } ?>><?= ucwords($courier->name); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-group col-sm-2" style="margin-top:2px;">
                                    <label for="email">Raised By:</label>
                                    <?php
                                    $raised_by = array(
                                        '' => 'All',
                                        'seller' => 'Seller',
                                        'xpressbees' => 'Xpressbees'
                                    );
                                    $js = "class='form-control'";
                                    echo form_dropdown('filter[raised_by]', $raised_by, !empty($filter['raised_by']) ? $filter['raised_by'] : '', $js);
                                    ?>
                                </div>
                                <div class="form-group col-sm-2" style="margin-top:2px;">
                                    <label for="email">Pickup:</label>
                                    <select name="filter[pickup_done]" class="form-control js-select2" style="width: 100% !important;">
                                        <?php
                                        $pickup_done = '';
                                        if (!empty($filter['pickup_done']))
                                            $pickup_done = $filter['pickup_done'];
                                        ?>
                                        <option <?php if ($pickup_done == '') { ?> selected <?php } ?> value="">All</option>
                                        <option <?php if ($pickup_done == 'yes') { ?> selected <?php } ?> value="yes">Yes</option>
                                        <option <?php if ($pickup_done == 'no') { ?> selected <?php } ?> value="no">No</option>                                        
                                    </select>
                                </div>
                                <div class="form-group col-sm-2" style="margin-top:2px;">
                                    <label for="email">Escalation Status:</label>
                                    <?php
                                    $esc_status = array(
                                        'new' => 'Action Required',
                                        'escalated to operation' => 'Escalated to Operation',
                                        'pending from seller' => 'Pending from Seller',
                                        'follow up' => 'Follow up',
                                        'cancelled' => 'Cancelled',
                                        'closed' => 'Closed',
                                        'deleted' => 'Deleted'
                                    );
                                    $js = "class='form-control js-select2' multiple style='width: 100% !important;' ";
                                    echo form_dropdown('filter[support_category][]', $esc_status, !empty($filter['support_category']) ? $filter['support_category'] : '', $js);
                                    ?>
                                </div>
                                <div class="form-group col-sm-3" style="margin-top:2px;">
                                    <label for="email">Users:</label>
                                    <select name="filter[users]" class="form-control js-select2" style="width: 100% !important;">
                                        <?php
                                        $users_done = '';
                                        if (!empty($filter['users']))
                                            $users_done = $filter['users'];
                                        ?>
                                        <option <?php if ($users_done == '') { ?> selected <?php } ?> value="">All</option>
                                        <!-- <option <?php if ($users_done == 'no') { ?> selected <?php } ?> value="no">Ecom</option> -->
                                        <option <?php if ($users_done == 'yes') { ?> selected <?php } ?> value="yes">Franchise</option>
                                        <option <?php if ($users_done == 'rsc') { ?> selected <?php } ?> value="rsc">Rsc</option>
                                        <option <?php if ($users_done == '1') { ?> selected <?php } ?> value="1">FBA</option>
                                    </select>
                                </div>


                                <!-- <div class="form-group col-sm-2" style="margin-top:2px;">
                                    <label for="email">Support Category:</label>
                                    <?php
                                    $esc_status = array(
                                        'silver' => 'Silver',
                                        'gold' => 'Gold',
                                        'platinum' => 'Platinum',
                                        'diamond' => 'Diamond'
                                    );
                                    $js = "class='form-control js-select2' multiple style='width: 100% !important;' ";
                                    echo form_dropdown('filter[support_category][]', $esc_status, !empty($filter['support_category']) ? $filter['support_category'] : '', $js);
                                    ?>
                                </div> -->
                                <div class="form-group col-sm-3" style="margin-top:32px;margin-left:10px" ;>
                                    <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                    <a href="<?= base_url('admin/escalations/v/pickups'); ?>" class="btn btn-sm btn-default">Clear</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="row border-top p-t-10 p-b-10 action_row_default">
            <div class="col-sm-12">
                <div class="btn-group " role="group">
                    <?php
                    $applied_filters = !empty($_GET) ? $_GET : array('filter' => array());
                    $status_filters = $applied_filters;
                    $status_filters['filter']['status'] = '';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/pickups') . '?'; ?>" class="btn  <?= (!isset($_GET['filter']['status']) || $_GET['filter']['status'] == '') ? 'btn-dark' : 'btn-outline-dark'; ?>">All</a>
                    <?php
                    $status_filters['filter']['status'] = 'new';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/pickups') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'new') ? 'btn-dark' : 'btn-outline-dark'; ?>">New (<?= (!empty($count_by_status->new) ? $count_by_status->new : 0); ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'follow up';
                    $key_1 = 'follow up';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/pickups') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Follow up (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'seller replied';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/pickups') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'seller replied') ? 'btn-dark' : 'btn-outline-dark'; ?>">Seller Replied (<?= $action_required_count; ?>)</a>

                    <?php
                    $status_filters['filter']['status'] = 'reopened';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/pickups') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'reopened') ? 'btn-dark' : 'btn-outline-dark'; ?>">Re-Opened (<?= $count_reopened; ?>)</a>

                    <?php
                    $status_filters['filter']['status'] = 'escalated to operation';
                    $key_1 = 'escalated to operation';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/pickups') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Escalated to Operation (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'pending from seller';
                    $key_1 = 'pending from seller';
                    ?>
                    <?php
                    $status_filters['filter']['status'] = 'follow up';
                    $key_1 = 'follow up';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/pickups') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Pending from Seller (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'closed';
                    $key_1 = 'closed';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/pickups') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Closed (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'cancelled';
                    $key_1 = 'cancelled';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/pickups') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Cancelled (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>


                    <?php
                    $status_filters['filter']['status'] = 'deleted';
                    $key_1 = 'deleted';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/pickups') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Deleted (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>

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
                        <button type="button" class="btn btn-outline-dark add_pickup_remarks"><i class="mdi mdi-message"></i> Change Status</button>
                    </div>

                </div>
            </div>
        </div>

        <!-- <?php if (!empty($count_by_courier)) { ?>
            <div class="row border-top p-t-10 p-b-10 p-l-10">
                <div class="col-sm-12">
                    <b>Courier Count: </b> <?php
                                            foreach ($count_by_courier as $cc) {
                                                echo  ucwords($cc->courier_name) . ' : <b>' . $cc->total . '</b>,&nbsp; &nbsp;';
                                            }
                                            ?> </b>
                </div>
            </div>
        <?php } ?> -->

        <div class="table-responsive">
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th>
                            <th>ESC.ID</th>
                            <th>Esc.Time</th>
                            <th style="width: 6%;">Raised By</th>
                            <th>Company Name</th>
                            <th style="width: 14%;">Warehouse Details</th>
                            <th>Courier</th>
                            <th>Shipments</th>
                            <th>Pickup ID</th>
                            <th>Raised At</th>
                            <th>Pickup</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($pickups)) {
                            foreach ($pickups as $pickup) {
                        ?>
                                <tr>
                                    <td><input value="<?= $pickup->escalation_id; ?>" type="checkbox" class="multiple_checkboxes" name="escalation_ids"></td>
                                    <td><?= $pickup->escalation_id; ?>
                                        <br />
                                        <?php
                                        $esc_priority = $pickup->escalation_priority;
                                        $esc_priority_id = $pickup->escalation_id;
                                        include 'priority.php';
                                        ?>
                                    </td>
                                    <td><?= date('Y-m-d H:i', $pickup->escalation_date); ?></td>
                                    <td><?= ucwords($pickup->created_by); ?></td>
                                    <td>
                                    <?php if( $pickup->is_franchise=='yes' &&  $pickup->is_rsc=='no' ){ 
                                            $userview_url="admin/cargo_users/viewuser/".$pickup->user_id;
                                         } 
                                         if( $pickup->is_franchise=='yes' &&  $pickup->is_rsc=='yes' )
                                         {
                                            $userview_url="admin/franchise_rsc_user/viewuser/".$pickup->user_id;   
                                         }
                                         if( $pickup->login_role=='1')
                                         {
                                            $userview_url="admin/fba_users/viewuser/".$pickup->user_id;      
                                         }
                                         ?>
                                        <a target="_blank" href="<?php echo  $userview_url; ?>"><?= ucwords($pickup->user_company); ?> (<?= ucwords($pickup->user_fname . ' ' . $pickup->user_lname); ?>)</a><br>
                                        <strong style="color:#8b0001;"><?php echo $pickup->company_emails; ?><br><?php echo $pickup->company_phone; ?></strong>
                                    </td>
                                    <td><?= ucwords($pickup->warehosuename); ?><br><?= ucwords($pickup->contact_name); ?><br><strong style="color:#8b0001;"><?php echo $pickup->warehouse_phone; ?></strong></td>
                                    <td><?= ucwords($pickup->courier_name); ?></td>
                                    <td><?php
                                       // $shipments = explode(',', $pickup->shipment_ids);
                                        echo $pickup->shipment_ids;
                                        ?>
                                    </td>
                                    <td><?= $pickup->pickup_number; ?></td>
                                    <td><?= date('Y-m-d H:i', $pickup->created); ?></td>
                                    <td><?= ($pickup->pickup_done == '1') ? 'Yes' : 'No'; ?></td>
                                    <td style="min-width: 150px;">
                                        <?php if (!in_array($pickup->escalation_status, array('new', 'closed')) && $pickup->last_action_by == 'seller') { ?>
                                            <button class="btn btn-outline-warning btn-sm show_escalation_remarks_button" data-escalation-id="<?= $pickup->escalation_id; ?>">Seller Replied</button>
                                        <?php } else if (in_array($pickup->escalation_status, array('closed')) && $pickup->last_action_by == 'seller') { ?>

                                            <button class="btn btn-outline-warning btn-sm show_escalation_remarks_button" data-escalation-id="<?= $pickup->escalation_id; ?>">Re-Opened</button>
                                        <?php } else { ?>
                                            <button class="btn btn-outline-info btn-sm show_escalation_remarks_button" data-escalation-id="<?= $pickup->escalation_id; ?>">Remarks</button>
                                        <?php } ?>
                                    </td>



                                </tr>
                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td class="text-center" colspan="14">No Records Found</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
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
                <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
            </div>
            <div class="col-sm-12 col-md-7">
                <ul class="pagination" style="float: right; margin-right: 40px;">
                    <?php if (isset($pagination)) { ?>
                        <?php echo $pagination ?>
                    <?php } ?>
                </ul>

            </div>
        </div>



    </div>
</div>

<!--Remark Popup start here-->
<div class="modal fade " id="pickup-remarks-modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel">Set Escalation Status</h5>
            </div>
            <div class="modal-body">
                <form method="post" id="pickup_remarks">
                    <div class="row">
                        <div class="col-lg-12">
                            <input type="hidden" id="esc_ids" value="" name="escalation_ids">
                            <div class="form-group">
                                <select name="status" required class="form-control">
                                    <option value="">Choose Action</option>
                                    <option value="escalated to operation">Escalated to Operation</option>
                                    <option value="pending from seller">Pending from Seller</option>
                                    <option value="follow up">Follow up</option>
                                    <option value="cancelled">Cancelled</option>
                                    <option value="closed">Closed</option>
                                    <option value="deleted">Deleted</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Remarks (Visible to Sellers)</label>
                                <textarea class="form-control" required name="remarks" placeholder="Enter Remark"></textarea>
                            </div>
                            <div class="form-group files">
                                <label>Attachments (If any) </label>
                                <input type="file" name="importFile[]" id="filetoupload" class="form-control" multiple="">
                                <small>Maximum file size : 5 MB</small>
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