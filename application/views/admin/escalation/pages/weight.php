<div class="row m-t-15">
    <div class="col-lg-12">
        <div class="row m-b-10">
            <div class="col-sm-7">

            </div>
            <div class="col-sm-5 text-right">
                <a href="<?= base_url('admin/escalations/exportWeight'); ?><?php if (!empty($_GET['filter'])) {
                                                                                echo "?" . http_build_query($_GET);
                                                                            } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target=".import_remarks_modal"> <i class="mdi mdi-arrow-up-bold-circle"></i> Remarks Upload</button>
                <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target=".import_awb_weight"> <i class="mdi mdi-arrow-up-bold-circle"></i> Upload Weight</button>
                <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
            </div>
        </div>


        <form method="get" action="<?= base_url('admin/escalations/v/weight') ?>">
            <div class="row m-b-10" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                <div class="col-sm-12">
                    <div class="m-b-30">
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

                                <div class="form-group col-sm-3" style="margin-top:2px;">
                                    <label class="font-secondary">Seller Name </label>
                                    <!-- <select name="filter[seller_ids_in][]" multiple class="form-control js-select2"
                                        style="width: 100% !important;">
                                        <option value="">Select Seller</option>
                                        <?php
                                        foreach ($users as $values) {
                                        ?>
                                        <option value="<?= $values->id; ?>"
                                            <?php if (!empty($filter['seller_ids_in']) && in_array($values->id, $filter['seller_ids_in'])) { ?>
                                            selected="" <?php } ?>>
                                            <?php echo ucwords($values->user_fname . ' ' . $values->user_lname); ?>
                                            (<?php echo ucwords($values->company_name) ?>)</option>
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
                                        <?php foreach ($admin_users as $a_user) {
                                        ?>
                                            <option value="<?= $a_user->id; ?>" <?php if (!empty($filter['manager_id_in']) && in_array($a_user->id, $filter['manager_id_in'])) { ?> selected="" <?php } ?>>
                                                <?= ucwords($a_user->fname . ' ' . $a_user->lname); ?></option>
                                        <?php } ?>

                                    </select>
                                </div>
                                <div class="form-group col-sm-2" style="margin-top:2px;">
                                    <label for="email">Courier Name:</label>
                                    <select name="filter[courier_ids][]" class="form-control js-select2" multiple style="width: 100% !important;">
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
                                    <label for="email">Escalation ID:</label>
                                    <input type="text" name="filter[escalation_id]" value="<?= !empty($filter['escalation_id']) ? $filter['escalation_id'] : '' ?>" class="form-control" placeholder="Escalation ID to search">
                                </div>
                                <div class="form-group col-sm-2" style="margin-top:2px;">
                                    <label for="email">AWB Numbers:</label>
                                    <input type="text" name="filter[awb_number]" value="<?= !empty($filter['awb_number']) ? $filter['awb_number'] : '' ?>" class="form-control" placeholder="Comma Separated">
                                </div>

                                <div class="form-group col-sm-2" style="margin-top:2px;">
                                    <label for="email">Escalation Status:</label>
                                    <?php
                                    $esc_status = array(
                                        'new' => 'Action Required',
                                        'escalated to operation' => 'Escalated to operation',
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

                                <div class="form-group col-sm-2" style="margin-top:32px;">
                                    <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                    <a href="<?= base_url('admin/escalations/v/weight'); ?>" class="btn btn-sm btn-default">Clear</a>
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
                    <a href="<?= base_url('admin/escalations/v/weight') . '?'; ?>" class="btn  <?= (!isset($_GET['filter']['status']) || $_GET['filter']['status'] == '') ? 'btn-dark' : 'btn-outline-dark'; ?>">All</a>
                    <?php
                    $status_filters['filter']['status'] = 'new';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/weight') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'new') ? 'btn-dark' : 'btn-outline-dark'; ?>">New
                        (<?= (!empty($count_by_status->new) ? $count_by_status->new : 0); ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'follow up';
                    $key_1 = 'follow up';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/weight') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Follow up
                        (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>

                    <?php
                    $status_filters['filter']['status'] = 'seller replied';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/weight') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'seller replied') ? 'btn-dark' : 'btn-outline-dark'; ?>">Seller
                        Replied (<?= $action_required_count; ?>)</a>

                    <?php
                    $status_filters['filter']['status'] = 'reopened';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/weight') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == 'reopened') ? 'btn-dark' : 'btn-outline-dark'; ?>">Re-Opened
                        (<?= $count_reopened; ?>)</a>

                    <?php
                    $status_filters['filter']['status'] = 'escalated to operation';
                    $key_1 = 'escalated to operation';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/weight') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Escalated
                        to Courier (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'pending from seller';
                    $key_1 = 'pending from seller';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/weight') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Pending
                        from Seller
                        (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'closed';
                    $key_1 = 'closed';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/weight') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Closed
                        (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>
                    <?php
                    $status_filters['filter']['status'] = 'cancelled';
                    $key_1 = 'cancelled';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/weight') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Cancelled
                        (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>


                    <?php
                    $status_filters['filter']['status'] = 'deleted';
                    $key_1 = 'deleted';
                    ?>
                    <a href="<?= base_url('admin/escalations/v/weight') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['status']) && $_GET['filter']['status'] == $key_1) ? 'btn-dark' : 'btn-outline-dark'; ?>">Deleted
                        (<?= (!empty($count_by_status->{$key_1})) ? $count_by_status->{$key_1} : '0'; ?>)</a>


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
                    <?php if (in_array('weight_revert_charges', $user_details->permissions)) { ?>
                        <div class="input-group-append">
                            <button type="button" class="btn btn-outline-dark close_weight_dispute"><i class="mdi mdi-weight"></i> Close Weight Dispute</button>
                        </div>
                    <?php } ?>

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
                            <th>Escalation Time</th>
                            <th>Raised By</th>
                            <th>Seller</th>
                            <th>Weight Applied Date</th>
                            <th>Seller Entered Weight</th>
                            <th>Courier Weight</th>
                            <th>Charges Applied</th>
                            <th>Extra Charges</th>
                            <th>Courier</th>
                            <th>WGT. Dispute Closed</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($shipments)) {
                            foreach ($shipments as $shipment) {
                        ?>
                                <tr>
                                    <td><input value="<?= $shipment->escalation_id; ?>" type="checkbox" class="multiple_checkboxes" name="escalation_ids"></td>
                                    <td><?= $shipment->escalation_id; ?>
                                        <br />
                                        <?php
                                        $esc_priority = $shipment->escalation_priority;
                                        $esc_priority_id = $shipment->escalation_id;
                                        include 'priority.php';
                                        ?>
                                    </td>
                                    <td><?= date('Y-m-d H:i', $shipment->escalation_date); ?></td>
                                    <td><?= ucwords($shipment->created_by); ?></td>
                                    <td>
                                    <?php if( $shipment->is_franchise=='yes' &&  $shipment->is_rsc=='no' ){ 
                                            $userview_url="admin/cargo_users/viewuser/".$shipment->user_id;
                                         } 
                                         if( $shipment->is_franchise=='yes' &&  $shipment->is_rsc=='yes' )
                                         {
                                            $userview_url="admin/franchise_rsc_user/viewuser/".$shipment->user_id;   
                                         }?>
                                        <a class="text-info" href="<?= $userview_url; ?>" target="_blank"> <?= ucwords($shipment->user_company); ?>
                                            (<?= ucwords($shipment->user_fname . ' ' . $shipment->user_lname); ?>) </a><br>
                                        <span>Seller No: <?= $shipment->user_phone; ?></span>
                                    </td>

                                    <?php if (!empty($shipment->weight_applied_date)) { ?>
                                        <td><?= date('Y-m-d', $shipment->weight_applied_date); ?></td>
                                        <td style="min-width:100px;"><b>Entered Weight</b>
                                            <?= (!empty($shipment->package_weight)) ? $shipment->package_weight : '0'; ?>g<br />
                                            <b>Billed Weight </b>
                                            <?= (!empty($shipment->calculated_weight)) ? $shipment->calculated_weight : '0'; ?>g<br />
                                            <b>LxBxH</b>:
                                            <?= (!empty($shipment->package_length)) ? $shipment->package_length : '0'; ?>x<?= (!empty($shipment->package_breadth)) ? $shipment->package_breadth : '0'; ?>x<?= (!empty($shipment->package_height)) ? $shipment->package_height : '0'; ?><br />
                                        </td>
                                        <td style="min-width:150px;"><b>Billed Weight</b>
                                            <?= (!empty($shipment->courier_billed_weight)) ? $shipment->courier_billed_weight : '0'; ?>g<br />
                                            <b>Actual Weight</b>
                                            <?= (!empty($shipment->courier_actual_weight)) ? $shipment->courier_actual_weight : '0'; ?>g<br />
                                            <b>Vol. Weight</b>
                                            <?= (!empty($shipment->courier_volumetric_weight)) ? $shipment->courier_volumetric_weight : '0'; ?>g<br />
                                            <b>LxBxH:</b>
                                            <?= (!empty($shipment->courier_length)) ? $shipment->courier_length : '0'; ?>x<?= (!empty($shipment->courier_breadth)) ? $shipment->courier_breadth : '0'; ?>x<?= (!empty($shipment->courier_height)) ? $shipment->courier_height : '0'; ?>
                                        </td>
                                        <td>
                                            <?= ($shipment->pending_weight_charges > 0) ? 'No' : 'Yes'; ?>
                                        </td>
                                        <td>
                                            <?php
                                            if ($shipment->pending_weight_charges > 0) {
                                            ?>
                                                <b>Forward</b> : <?= round($shipment->pending_weight_charges, 2); ?><br />
                                                <?php if ($shipment->ship_status == 'rto') { ?>
                                                    <b>RTO</b> : <?= round($shipment->pending_weight_charges, 2); ?><br />
                                                <?php } ?>
                                            <?php

                                            } else {
                                            ?>
                                                <b>Forward</b> : <?= round($shipment->extra_weight_charges, 2); ?><br />
                                                <?php if ($shipment->ship_status == 'rto') { ?>
                                                    <b>RTO</b> : <?= round($shipment->rto_extra_weight_charges, 2); ?><br />
                                                <?php } ?>
                                            <?php } ?>

                                        </td>
                                        <td><?= ucwords($shipment->courier_name); ?><br />
                                            <b><a class="text-primary" href="#"><?= $shipment->awb_number; ?></a></b>
                                        </td>
                                        <td><?= ($shipment->weight_dispute_closed == '1') ? 'Yes' : 'No'; ?>
                                        </td>
                                    <?php } else { ?>
                                        <td colspan="7"><b>Subject: </b> <?= ucwords($shipment->subject) ?></td>
                                    <?php } ?>
                                    <td style="min-width: 150px;">
                                        <?php if (!in_array($shipment->escalation_status, array('new', 'closed')) && $shipment->last_action_by == 'seller') { ?>
                                            <button class="btn btn-outline-warning btn-sm show_escalation_remarks_button" data-escalation-id="<?= $shipment->escalation_id; ?>">Seller Replied</button>
                                        <?php } else if (in_array($shipment->escalation_status, array('closed')) && $shipment->last_action_by == 'seller') { ?>

                                            <button class="btn btn-outline-warning btn-sm show_escalation_remarks_button" data-escalation-id="<?= $shipment->escalation_id; ?>">Re-Opened</button>
                                        <?php } else { ?>
                                            <button class="btn btn-outline-info btn-sm show_escalation_remarks_button" data-escalation-id="<?= $shipment->escalation_id; ?>">Remarks</button>
                                        <?php } ?>
                                        <?php $escalation_id = $shipment->escalation_id;
                                        include 'ivr_call.php'; ?>
                                    </td>
                                </tr>
                            <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td class="text-center" colspan="11">No Records Found</td>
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
                <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing
                    <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
            </div>
            <div class="col-sm-12 col-md-7">
                <ul class="pagination" style="float: right;
                            margin-right: 40px;">
                    <?php if (isset($pagination)) { ?>
                        <?php echo $pagination ?>
                    <?php } ?>
                </ul>

            </div>
        </div>


    </div>
</div>


<!--Remark Popup start here-->
<div class="modal fade " id="change-issue-type-modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel">Change Issue</h5>
            </div>
            <div class="modal-body">
                <form method="post" id="change_issue_type_form">
                    <div class="row">
                        <div class="col-lg-12">
                            <input type="hidden" id="issue_type_esc_ids" value="" name="escalation_ids">
                            <div class="form-group">
                                <label for="email">Issue Type:</label>
                                <?php
                                $issues = array(
                                    '' => 'Select One',
                                    're-attempt - fake remarks' => 'Re-attempt - Fake Remarks',
                                    're-attempt' => 'Re-attempt',
                                    'urgent delivery' => 'Urgent Delivery',
                                    'status mismatch' => 'Status Mismatch',
                                    'stuck in transit' => 'Stuck in Transit',
                                    'proof of delivery' => 'Proof of Delivery',
                                    'lost or damaged' => 'Lost or Damaged',
                                    'hold shipment' => 'Hold Shipment',
                                    'other' => 'Other'

                                );
                                $js = "class='form-control' required";
                                echo form_dropdown('type', $issues, '', $js);
                                ?>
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

<div class="modal fade import_remarks_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <form method="post" action="<?= base_url('admin/escalations/import_remarks/weight'); ?>" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Upload Remarks</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 p-b-10">
                            Download sample upload file : <a class="text-info" href="<?= $this->config->item("s3_base_url");  ?>assets/escalation_remarks.csv">Download</a>
                        </div>
                        <div class="col-sm-12 m-t-10">
                            <div class="m-b-10">
                                <div class="input-group mb-3">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="importFile">
                                        <label class="custom-file-label" for="inputGroupFile02">Choose file</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-sm-12 text-right">
                            <button type="submit" class="btn btn-primary">Upload</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>


                </div>
            </form>

        </div>
    </div>
</div>

<div class="modal fade import_awb_weight" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <form method="post" action="<?= base_url('admin/escalations/import_awb_weight'); ?>" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Upload Weight Dispute Resolution</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 p-b-10">
                            Download sample upload file : <a class="text-info" href="<?= $this->config->item("s3_base_url");  ?>assets/close_weight_dispute.csv">Download</a>
                        </div>
                        <div class="col-sm-12 m-t-10">
                            <div class="m-b-10">
                                <div class="input-group mb-3">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="importFile">
                                        <label class="custom-file-label" for="inputGroupFile02">Choose file</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-sm-12 text-right">
                            <button type="submit" class="btn btn-primary">Upload</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>


                </div>
            </form>

        </div>
    </div>
</div>

<!--Remark Popup start here-->
<div class="modal fade " id="close-weight-dispute-modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel">Close Weight Dispute</h5>
            </div>
            <div class="modal-body">
                <form method="post" id="close-weight-dispute-form">
                    <div class="row">
                        <div class="col-lg-12">
                            <input type="hidden" id="close_weight_dispute_esc_ids" value="" name="escalation_ids">
                            <div class="form-group">
                                <label>Dispute Won By</label>
                                <select name="won_by" required class="form-control">
                                    <option value="">Select</option>
                                    <option value="seller">Seller</option>
                                    <option value="courier">Courier</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Final Weight (If available)</label>
                                <input class="form-control" type="text" name="final_weight" value="">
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
    $('.change_issue_type_button').on('click', function(e) {
        var escalation_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            escalation_ids.push($(this).val());
        });
        if (escalation_ids.length < 1) {
            alert('Please select records');
            return;
        }

        $("#issue_type_esc_ids").val(escalation_ids);
        $('#change-issue-type-modal').modal('show');
    });

    $("#change_issue_type_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'admin/escalations/change_issue_type',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });

    $('.close_weight_dispute').on('click', function(e) {
        var escalation_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            escalation_ids.push($(this).val());
        });
        if (escalation_ids.length < 1) {
            alert('Please select records');
            return;
        }

        $("#close_weight_dispute_esc_ids").val(escalation_ids);
        $('#close-weight-dispute-modal').modal('show');
    });


    $("#close-weight-dispute-form").submit(function(event) {
        event.preventDefault();
        var form_data = new FormData(this);
        $.ajax({
            url: 'admin/escalations/close_weight_dispute',
            type: "POST",
            data: form_data,
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });
</script>