<div class="row m-t-15">
    <div class="col-lg-12">
        <div class="row m-b-10">
            <div class="col-sm-8">
            </div>
            <div class="col-sm-4 text-right">
                <a href="<?= base_url('admin/escalations/exportOthers/' . $type); ?><?php if (!empty($_GET['filter'])) {
                                                                                        echo "?" . http_build_query($_GET);
                                                                                    } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
            </div>
        </div>

        <form method="get" action="<?= base_url('admin/escalations/v/' . $type) ?>">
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
                                <div class="form-group col-sm-3" style="margin-top:2px;">
                                    <label class="font-secondary">Seller Name </label>
                                    <!-- <select name="filter[seller_ids_in][]" multiple class="form-control js-select2" style="width: 100% !important;">
                                        <option value="">Select Seller</option>
                                        <?php
                                        foreach ($users as $values) {
                                        ?>
                                            <option value="<?= $values->id; ?>" <?php if (!empty($filter['seller_ids_in']) && in_array($values->id, $filter['seller_ids_in'])) { ?> selected="" <?php } ?>><?php echo ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                                        <?php
                                        }
                                        ?>
                                    </select> -->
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
                                        <?php
                                        foreach ($admin_users as $a_user) {
                                        ?>
                                            <option value="<?= $a_user->id; ?>" <?php if (!empty($filter['manager_id_in']) && in_array($a_user->id, $filter['manager_id_in'])) { ?> selected="" <?php } ?>><?= ucwords($a_user->fname . ' ' . $a_user->lname); ?></option>
                                        <?php } ?>

                                    </select>
                                </div>
                                <?php if ($type == 'callback') { ?>
                                    <div class="form-group col-sm-2" style="margin-top:2px;">
                                        <label for="email">Issue Type:</label>
                                        <?php
                                        $issues = array(
                                            '' => 'All',
                                            'shipment' => 'Shipment',
                                            'pickup' => 'Pickup',
                                            'billing' => 'Billing & Remittance',
                                            'weight' => 'Weight',
                                            'tech' => 'Tech',
                                            'other' => 'Other'
                                        );
                                        $js = "class='form-control'";
                                        echo form_dropdown('filter[issue]', $issues, !empty($filter['issue']) ? $filter['issue'] : '', $js);
                                        ?>
                                    </div>
                                <?php } ?>

                                <div class="form-group col-sm-2" style="margin-top:2px;">
                                    <label for="email">Escalation Status:</label>
                                    <?php
                                    $esc_status = array(
                                        'new' => 'Action Required',
                                        'assigned' => 'Assigned',
                                        'pending from seller' => 'Pending from Seller',
                                        'follow up' => 'Follow up',
                                        'cancelled' => 'Cancelled',
                                        'closed' => 'Closed',
                                        'deleted' => 'Deleted'
                                    );
                                    $js = "class='form-control js-select2' multiple style='width: 100% !important;' ";
                                    echo form_dropdown('filter[status_in][]', $esc_status, !empty($filter['status_in']) ? $filter['status_in'] : '', $js);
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
                                    <a href="<?= base_url('admin/escalations/v/' . $type); ?>" class="btn btn-sm btn-default">Clear</a>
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
                    <a href="<?= base_url('admin/escalations/v/' . $type) . '?'; ?>" class="btn  <?= (!isset($_GET['filter']['status']) || $_GET['filter']['status'] == '') ? 'btn-dark' : 'btn-outline-dark'; ?>">All</a>
                    <?php
                    $status_filters['filter']['status'] = 'new';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/' . $type) . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'new') ? 'btn-dark' : 'btn-outline-dark'; ?>">New (<?= (!empty($count_by_status->new) ? $count_by_status->new : 0); ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'follow up';
                    $key_1 = 'follow up';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/' . $type) . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Follow up (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'seller replied';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/' . $type) . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'seller replied') ? 'btn-dark' : 'btn-outline-dark'; ?>">Seller Replied (<?= $action_required_count; ?>)</a>

                    <?php
                    $status_filters['filter']['status'] = 'reopened';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/' . $type) . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'reopened') ? 'btn-dark' : 'btn-outline-dark'; ?>">Re-Opened (<?= $count_reopened; ?>)</a>

                    <?php
                    $status_filters['filter']['status'] = 'assigned';
                    $key_1 = 'assigned';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/' . $type) . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Assigned (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'pending from seller';
                    $key_1 = 'pending from seller';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/' . $type) . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Pending from Seller (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'closed';
                    $key_1 = 'closed';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/' . $type) . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Closed (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'cancelled';
                    $key_1 = 'cancelled';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/' . $type) . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Cancelled (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>


                    <?php
                    $status_filters['filter']['status'] = 'deleted';
                    $key_1 = 'deleted';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/' . $type) . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Deleted (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'transferred';
                    $key_1 = 'transferred';
                    ?>
                    <?php if ($this->uri->segment(4) == 'callback') { ?>
                        <a href="<?= base_url('admin/escalations/v/' . $type) . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Transferred (<?= $count_transfer; ?>)</a>
                    <?php } ?>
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
                    <?php if ($this->uri->segment(4) == 'callback') { ?>
                        <div class="input-group-append">
                            <button type="button" class="btn btn-outline-dark add_department_remarks"><i class="mdi mdi-message"></i> Change Department</button>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>



        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th>
                        <th>ESC.ID</th>
                        <th>Esc.Time</th>
                        <th>Esc.Close Date</th>
                        <th>Seller</th>
                        <?php if ($type == 'callback') { ?><th>Issue Type</th><?php } ?>
                        <th>Title</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    
                    if (!empty($escalations)) {
                        foreach ($escalations as $escalation) {
                    ?>
                            <tr>
                                <td><input value="<?= $escalation->escalation_id; ?>" type="checkbox" class="multiple_checkboxes" name="escalation_ids"></td>
                                <td><?= $escalation->escalation_id; ?>
                                    <br />
                                    <?php
                                    $esc_priority = $escalation->escalation_priority;
                                    $esc_priority_id = $escalation->escalation_id;
                                    include 'priority.php';
                                    ?>
                                </td>
                                <td style="width: 10%;"><?= date('Y-m-d H:i', $escalation->escalation_date); ?></td>
                                <td><?= ($escalation->escalation_close_date == '0') ? '' : date('m/d/Y h:i', $escalation->escalation_close_date);?></td>
                                <td>
                                     <?php if( $escalation->is_franchise=='yes' &&  $escalation->is_rsc=='no' ){ 
                                            $userview_url="admin/cargo_users/viewuser/".$escalation->user_id;
                                         } 
                                         if( $escalation->is_franchise=='yes' &&  $escalation->is_rsc=='yes' )
                                         {
                                            $userview_url="admin/franchise_rsc_user/viewuser/".$escalation->user_id;   
                                         }
                                         if($escalation->login_role =='1')
                                         {
                                            $userview_url="admin/fba_users/viewuser/".$escalation->user_id;   
                                         }
                                         ?>
                                    <a class="text-info" href="<?= $userview_url; ?>" target="_blank"> <?= ucwords($escalation->user_company); ?> (<?= ucwords($escalation->user_fname . ' ' . $escalation->user_lname); ?>) </a> <br>
                                    <span>Seller No: <?= $escalation->user_phone; ?></span>
                                </td>
                                <?php if ($type == 'callback') { ?>
                                    <td><?= ucwords($escalation->issue_sub_type); ?></td>
                                <?php } ?>
                                <td>
                                    <?= ucfirst($escalation->subject); ?>
                                </td>
                                <td style="min-width: 150px;">
                                    <?php if (!in_array($escalation->escalation_status, array('new', 'closed')) && $escalation->last_action_by == 'seller') { ?>
                                        <button class="btn btn-outline-warning btn-sm show_escalation_remarks_button" data-escalation-id="<?= $escalation->escalation_id; ?>">Seller Replied</button>
                                    <?php } else if (in_array($escalation->escalation_status, array('closed')) && $escalation->last_action_by == 'seller') { ?>

                                        <button class="btn btn-outline-warning btn-sm show_escalation_remarks_button" data-escalation-id="<?= $escalation->escalation_id; ?>">Re-Opened</button>
                                    <?php } else { ?>
                                        <button class="btn btn-outline-info btn-sm show_escalation_remarks_button" data-escalation-id="<?= $escalation->escalation_id; ?>">Remarks</button>
                                    <?php } ?>
                                    <?php $escalation_id = $escalation->escalation_id;
                                    include 'ivr_call.php'; ?>

                                </td>

                            </tr>
                        <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td class="text-center" colspan="6">No Records Found</td>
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
                                    <option value="assigned">Assigned</option>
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
<?php if ($this->uri->segment(4) == 'callback') { ?>
    <!--Remark Popup start here for change department-->
    <div class="modal fade " id="add_department_remarks_box" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="slideRightModalLabel">Change Escalation Department</h5>
                </div>
                <div class="modal-body">
                    <form method="post" id="pickup_remarks_department">
                        <div class="row">
                            <div class="col-lg-12">
                                <input type="hidden" id="new_esc_ids" value="" name="escalation_ids">
                                <div class="form-group">
                                    <select name="type" required class="form-control" onchange="return selectedvalue(this);">
                                        <option value="">Choose Department</option>
                                        <option value="pickup">Pickups</option>
                                        <option value="shipment">Shipments</option>
                                        <!-- <option   value="weight">Weight Issues</option> -->
                                    </select>
                                </div>
                                <div class="form-group manifesthide">
                                    <select name="issue" class="form-control">
                                        <option value="">Choose one</option>
                                        <option value="proof of delivery">Proof of Delivery</option>
                                        <option value="re-attempt">Re-attempt</option>
                                        <option value="self collect - branch address required">Self Collect - Branch Address Required</option>
                                        <option value="forward stuck in transit">Forward Stuck In Transit</option>
                                        <option value="forward delivery dispute">Forward Delivery Dispute</option>
                                        <option value="rto stuck in transit">RTO Stuck In Transit</option>
                                        <option value="rto delivery dispute">RTO Delivery Dispute</option>
                                        <option value="hold shipment">Hold Shipment</option>
                                        <option value="rto instruction">RTO Instruction</option>
                                        <option value="change payment type">Change Payment Type - COD/Prepaid</option>
                                        <option value="reverse pickup delivery issue">Reverse Pickup Delivery Issue</option>
                                        <option value="status mismatch">Status Mismatch</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="form-group awbnumbersshow">
                                    <label>AWB Numbers (Comma Separated)</label>
                                    <textarea class="form-control" id='textarea' rows="4" name="awb_numbers" placeholder="Comma Separated"></textarea>
                                </div>
                                <div class="form-group manifesthide">
                                    <label>Remarks </label>
                                    <textarea class="form-control" name="remarks" placeholder="Enter Remark"></textarea>
                                </div>
                                <div class="form-group manifestshow">
                                    <label>Manifest Id</label>
                                    <textarea class="form-control" id='textarea' rows="4" name="manifest_id" placeholder="Comma Separated"></textarea>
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
<?php } ?>