<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row m-b-10">
                        <div class="col-md-6 my-auto">
                            <h4 class="m-0">Escalations</h4>
                        </div>
                        <div class="col-md-6 text-right my-auto">
                            <a href="escalations/new" class="btn btn-info btn-sm"><i class="mdi mdi-plus"></i> New Escalation</a>
                            <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                            <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                        </div>
                    </div>
                    <div class="row ">
                        <div class="col-md-12">
                            <form method="get" action="<?= base_url('escalations/all') ?>">
                                <div class="row" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                                    <div class="col-sm-12">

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
                                                <input type="text" name="filter[escalation_id]" value="<?= !empty($filter['escalation_id']) ? $filter['escalation_id'] : '' ?>" class="form-control" placeholder="Comma Separated">
                                            </div>

                                            <div class="form-group col-sm-2" style="margin-top:2px;">
                                                <label for="email">AWB Numbers:</label>
                                                <input type="text" name="filter[awb_number]" value="<?= !empty($filter['awb_number']) ? $filter['awb_number'] : '' ?>" class="form-control" placeholder="Comma Separated">
                                            </div>

                                            <div class="form-group col-sm-2" style="margin-top:2px;">
                                                <label for="email">Type:</label>
                                                <?php
                                                // $issues = array(
                                                //     '' => 'All',
                                                //     'pickup' => 'Pickups',
                                                //     'shipment|proof of delivery' => 'Shipment - Proof of Delivery',
                                                //     'shipment|re-attempt' => 'Shipment - Re-attempt',
                                                //     'shipment|self collect - branch address required' => 'Shipment - Self Collect - Branch Address Required',
                                                //     'shipment|forward stuck in transit' => 'Shipment - Forward Stuck in Transit',
                                                //     'shipment|rto stuck in transit' => 'Shipment - RTO Stuck in Transit',
                                                //     'shipment|forward delivery dispute' => 'Shipment - Forward Delivery Dispute',
                                                //     'shipment|rto delivery dispute' => 'Shipment - RTO Delivery Dispute',
                                                //     'shipment|hold shipment' => 'Shipment - Hold Shipment',
                                                //     'shipment|rto instruction' => 'Shipment - RTO Instruction',
                                                //     'shipment|change payment type' => 'Shipment - Change Payment Type - COD/Prepaid',
                                                //     'shipment|reverse pickup delivery issue' => 'Shipment - Reverse Pickup Delivery Issue',
                                                //     'shipment|status mismatch' => 'Shipment - Status Mismatch',
                                                //     'shipment|other' => 'Shipment - Other',
                                                //     'shipment|re-attempt - fake remarks' => 'Shipment - Re-attempt - Fake Remarks (Deleted)',
                                                //     'shipment|urgent delivery' => 'Shipment - Urgent Delivery (Deleted)',
                                                //     'shipment|stuck in transit' => 'Shipment - Stuck in Transit (Deleted)',
                                                //     'shipment|lost or damaged' => 'Shipment - Lost or Damaged (Deleted)',
                                                //     'billing' => 'Billing & Remittance',
                                                //     'weight' => 'Weight Disputes',
                                                //     'tech' => 'Tech Issues',
                                                //     'callback' => 'Callback Request',


                                                // );
                                                 $issues = array(
                                                    '' => 'All',
                                                    'pickup' => 'Pickups',
                                                    'shipment|request|OTP request' => 'Shipment - Request - OTP request',
                                                    'shipment|request|urgent delivery' => 'Shipment - Request - Urgent Delivery',
                                                    'shipment|request|re-attempt' => 'Shipment - Request - Reattempt',
                                                    'shipment|request|RTO instruction' => 'Shipment - Request - RTO Instruction',
                                                    'shipment|request|self collect - branch address required' => 'Shipment - Request - Self collect Branch address required',
                                                    'shipment|request|alternate contact / address' => 'Shipment - Request - Alternate contact / address',
                                                    'shipment|request|POD required' => 'Shipment - Request - POD required',
                                                    'shipment|request|tech-error' => 'Shipment - Request - Tech Error',
                                                    'shipment|request|hold shipment' => 'Shipment - Request - Hold shipment',

                                                    'shipment|complaint|fake NDR' => 'Shipment - Complaint - Fake NDR',
                                                    'shipment|complaint|forward stuck in transit' => 'Shipment - Complaint - Forward stuck in transit',
                                                    'shipment|complaint|RTO stuck in transit' => 'Shipment - Complaint - RTO stuck in transit',
                                                    'shipment|complaint|fake delivery updated' => 'Shipment - Complaint - Fake delivery updated',
                                                    'shipment|complaint|RTO undelivered' => 'Shipment - Complaint - RTO undelivered',
                                                    'shipment|complaint|wrong product received' => 'Shipment - Complaint - Wrong product received',
                                                
                                                    'shipment|query|shipment status' => 'Shipment - Query - Shipment Status',
                                                    'shipment|query|claim status' => 'Shipment - Query - Claim Status',
                                                    'billing' => 'Billing & Remittance',
                                                    'weight' => 'Weight Disputes',
                                                    'callback' => 'Callback Request',
                                                
                                                );
                                                

                                                $js = "class='form-control'";
                                                echo form_dropdown('filter[type]', $issues, !empty($filter['type']) ? $filter['type'] : '', $js);
                                                ?>
                                            </div>
                                            <div class="form-group col-sm-2" style="margin-top:2px;">
                                                <label for="email">Status:</label>
                                                <?php
                                                $statuses = array(
                                                    '' => 'All',
                                                    'new' => 'New',
                                                    'assigned' => 'Assigned',
                                                    'escalated to operation' => 'Escalated to operation',
                                                    'pending from seller' => 'Pending from seller',
                                                    'cancelled' => 'Cancelled',
                                                    'closed' => 'Closed',

                                                );
                                                $js = "class='form-control'";
                                                echo form_dropdown('filter[status]', $statuses, !empty($filter['status']) ? $filter['status'] : '', $js);
                                                ?>
                                            </div>
                                            <div class="form-group col-sm-2" style="margin-top:32px;">
                                                <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                                <a href="<?= base_url('escalations/all'); ?>" class="btn btn-sm btn-default">Clear</a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </form>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="">
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Escalation Type</th>
                                            <th scope="col">Details</th>
                                            <th scope="col">Date</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        if (!empty($escalations)) {
                                            foreach ($escalations as $esc) { ?>
                                                <tr>
                                                    <td>
                                                        <?= $esc->id; ?>
                                                    </td>
                                                    <td class="align-left">
                                                        <?php switch ($esc->type) {
                                                            case 'pickup':
                                                                echo 'Pending Pickup' . '<br /><span class="badge badge-soft-info">Pickups</span>';
                                                                break;
                                                            case 'shipment':
                                                                echo ucwords($esc->sub_type) . '<br /><span class="badge badge-soft-primary">Shipment</span>';
                                                                break;
                                                            case 'tech':
                                                                echo 'Technical Issue<br/><span class="badge badge-soft-success">Tech</span>';
                                                                break;
                                                            case 'callback':
                                                                echo 'Callback Request<br/><span class="badge badge-soft-success">Callback</span>';
                                                                break;
                                                            default:
                                                                echo ucwords($esc->type) . ' Issue<br/><span class="badge badge-soft-success">' . ucwords($esc->type) . '</span>';
                                                        } ?>
                                                    </td>
                                                    <td>
                                                        <?php switch ($esc->type) {
                                                            case 'pickup':
                                                                echo 'Pickup Done: <b>' . (($esc->pickup_done == '1') ? 'Yes' : 'No') . '</b>';
                                                                break;
                                                            default:
                                                                if (!empty($esc->awb_number)) {
                                                                    echo 'AWB: <a style="color:#004080;font-weight: bold;" target="_blank" href="shipping/tracking/' . $esc->awb_number . '">' . $esc->awb_number . '</a><br />';
                                                                    echo 'Status: <b>' . ucwords($esc->ship_status) . '</b>';
                                                                } else {
                                                                    echo ucfirst($esc->subject);
                                                                }
                                                        } ?>
                                                    </td>
                                                    <td class="align-middle"><?= date('M d, Y', $esc->created); ?></td>
                                                    </td>
                                                    <td class="align-middle">
                                                        <?php switch ($esc->escalation_status) {
                                                            case 'new':
                                                                echo '<span class=" text-secondary"><i class="mdi mdi-check-circle "></i> New</span>';
                                                                break;
                                                            case 'escalated to operation':
                                                                echo '<span class=" text-info"><i class="mdi mdi-check-circle "></i> Escalated to operation</span>';
                                                                break;
                                                            case 'assigned':
                                                                echo '<span class=" text-info"><i class="mdi mdi-check-circle "></i> Assigned</span>';
                                                                break;
                                                            case 'cancelled':
                                                                echo '<span class=" text-danger"><i class="mdi mdi-check-circle "></i> Cancelled</span>';
                                                                break;
                                                            case 'deleted':
                                                            case 'closed':
                                                                echo '<span class=" text-success"><i class="mdi mdi-check-circle "></i> Closed</span>';
                                                                break;
                                                            case 'pending from seller':
                                                                echo '<span class=" text-warning"><i class="mdi mdi-check-circle "></i> Pending From Seller</span>';
                                                                break;
                                                            default:
                                                                echo '<span class=" text-info"><i class="mdi mdi-check-circle "></i> ' . ucwords($esc->escalation_status) . '</span>';
                                                        } ?>
                                                         <br> <?php if(!empty($esc->new_department)){?>
                                                        <button id="example-1" class="btn btn-success btn-sm"><?= $esc->new_department; ?></button>
                                                    <?php }?>
                                                    </td>

                                                    
                                                    <td class="align-middle">
                                                        <a href="escalations/view/<?= $esc->id; ?>" class="btn btn-white">View Escalation</a>
                                                    </td>
                                                </tr>
                                        <?php }
                                        }
                                        ?>
                                    </tbody>
                                </table>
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
                        </div>


                    </div>


                </div>
            </div>
        </div>
    </div>
</div>