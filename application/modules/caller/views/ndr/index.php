<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-8">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> NDR
                        </h4>
                    </div>
                    <div class="col-sm-4 text-right">
                        <a href="caller/ndr/dialer" class="btn btn-success btn-sm" target="_ndr_dialer">Start Calling</a>
                    </div>
                </div>
            </div>
            <div class="card-body">

                <div class="row border-top p-t-10 action_row_default">
                    <div class="col-sm-2">
                        <?php
                        $applied_filters = !empty($_GET) ? $_GET : array('filter' => array());
                        $status_filters = $applied_filters;
                        $status_filters['filter']['call_status'] = '';
                        $btn_class = 'btn-default';
                        ?>
                        <a href="<?= base_url('caller/ndr') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm  <?= (!isset($_GET['filter']['call_status']) || $_GET['filter']['call_status'] == '') ? 'btn-info' : 'btn-default'; ?>">All</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['call_status'] = 'not picked';
                        ?>
                        <a href="<?= base_url('caller/ndr') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['call_status']) && $_GET['filter']['call_status'] == 'not picked') ? 'btn-info' : 'btn-default'; ?>">Not Picked</a>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['call_status'] = 'unreachable';
                        ?>
                        <a href="<?= base_url('caller/ndr') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['call_status']) && $_GET['filter']['call_status'] == 'unreachable') ? 'btn-info' : 'btn-default'; ?>">Unreachable</a>
                    </div>
                    
                    <div class="col-sm-2">
                        <?php
                        $status_filters['filter']['call_status'] = 'call later';
                        ?>
                        <a href="<?= base_url('caller/ndr') . '?' . http_build_query($status_filters); ?>" class="btn btn-block m-b-15 ml-2 mr-2 btn-sm <?= (isset($_GET['filter']['call_status']) && $_GET['filter']['call_status'] == 'call later') ? 'btn-info' : 'btn-default'; ?>">Call Later</a>
                    </div>

                </div>
                <div class="row p-t-10 border-top p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
                            </div>
                            <div class="input-group-append">

                                <button type="button" class="btn btn-outline-dark btn-sm fill_bulk_ndr"><i class="mdi mdi-package-variant-closed"></i> Bulk NDR</button>
                                <button class="btn btn-outline-dark dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="mdi mdi-tag-multiple"></i> Tags
                                </button>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <button class="dropdown-item add_remove_tags_button" data-toggle="modal" data-tag-action="ndr/add" data-target=".add_remove_tags">Add Tags</button>
                                    <button class="dropdown-item add_remove_tags_button" data-toggle="modal" data-tag-action="ndr/remove" data-target=".add_remove_tags">Remove Tags</button>
                                </div>

                            </div>

                        </div>




                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Channel</th>
                                <th>NDR Date</th>
                                <th>Order</th>
                                <th>Call Status</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($ndrs)) {
                                foreach ($ndrs as $ndr) {
                            ?>
                                    <tr>
                                        <td>
                                            <?= $ndr->id; ?>
                                        </td>
                                        <td><?= ucwords($ndr->channel_name); ?></td>
                                        <td><?= date('Y-m-d', $ndr->created); ?></td>
                                        <td><?= $ndr->order_number; ?></td>


                                        <td><?= ucwords($ndr->caller_status) ?></td>
                                        <td>
                                            <a class="btn btn-sm btn-outline-info" href="caller/ndr/dialer/<?= $ndr->id; ?>" target="_ndr_dialer">View</button>
                                        </td>

                                    </tr>
                                    <tr style="display:none;" class="ndr_history_tr ndr_history_tr_<?= $ndr->id ?>">
                                        <td colspan="9" class="ndr_history_td_<?= $ndr->id ?>"></td>
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="11" class="text-center">No Records Found</td>
                                </tr>
                            <?php
                            }
                            ?>

                        </tbody>
                    </table>
                    <!--Remark Popup start here-->
                    <div class="modal fade modal-slide-right " id="ndr_submit_model" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document" style="width: 415px !important;">
                            <div class="modal-content" style="height:auto;">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="slideRightModalLabel">NDR Submit Form</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form method="post" action="<?= base_url('ndr/action'); ?>" id="ndr_submit_form">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card-body">
                                                    <div class="form-group">
                                                        <input type="hidden" id="ndr_id" value="" name="ndr_id">
                                                        <select name="action" class="form-control">
                                                            <option value="">Choose Action</option>
                                                            <option value="rto">RTO</option>
                                                            <option value="re-attempt">Re-Attempt</option>
                                                            <option value="hold 48 hours">Hold For 48Hrs</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Remark</label>
                                                        <textarea class="form-control" name="remarks" placeholder="Enter Remark"></textarea>
                                                    </div>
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
            </div>
        </div>
    </div>
</div>