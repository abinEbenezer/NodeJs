<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-10">
                        <h6 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Manage Manifest
                        </h6>
                    </div>
                    <div class="col-sm-2 text-right">
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($filter)) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>

            </div>
            <div class="card-body">
                <form method="get" action="<?= base_url('pickups') ?>">
                    <div class="row" id="filter_row" <?php if (empty($filter)) { ?> style="display:none;" <?php } ?>>
                        <div class="col-sm-12">
                            <div class="card m-b-30">
                                <div class="card-body">
                                    <div class="form-row">
                                        <div class="col-sm-3">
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
                                            <label for="email">Pickup ID:</label>
                                            <input type="text" name="filter[pickup_number]" value="<?= !empty($filter['pickup_number']) ? $filter['pickup_number'] : '' ?>" class="form-control" placeholder="Pickup Number">
                                        </div>
                                        <div class="form-group col-sm-2" style="margin-top:2px;">
                                            <label for="email">Courier Name:</label>
                                            <select name="filter[courier_id]" class="form-control">
                                                <option value="">All</option>
                                                <?php if (!empty($couriers)) foreach ($couriers as $courier) { ?>
                                                    <option value="<?= $courier->id; ?>" <?php if (!empty($filter['courier_id']) && $filter['courier_id'] == $courier->id) { ?> selected="" <?php } ?>><?= ucwords($courier->name); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="col-sm-2" style="margin-top:2px;">
                                            <label for="email">Warehouse:</label>
                                            <select name="filter[warehouse_id]" class="form-control">
                                                <option value="">All</option>
                                                <?php if (!empty($warehouses)) foreach ($warehouses as $warehouse) { ?>
                                                    <option value="<?= $warehouse->id; ?>" <?php if (!empty($filter['warehouse_id']) && $filter['warehouse_id'] == $warehouse->id) { ?> selected="" <?php } ?>><?= ucwords($warehouse->name); ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-sm-1" style="margin-top:2px;">
                                            <label for="email">Pickup:</label>
                                            <select name="filter[pickup_done]" class="form-control">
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
                                        <div class="form-group col-sm-2" style="margin-top:32px;">
                                            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                            <a href="<?= base_url('pickups'); ?>" class="btn btn-sm btn-default">Clear</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-hover table-sm font-weight-bold">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Manifest ID</th>
                                <th>Created</th>
                                <th>Courier</th>
                                <th>Number of Orders</th>
                                <th>Status</th>
                                <th>Warehouse</th>
                                <th>Pickup Ref. No</th>
                                <th>Download</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($manifests)) {
                                $i = 1;
                                foreach ($manifests as $manifest) {
                            ?>
                                    <tr>
                                        <td><?= $i; ?></td>
                                        <td><?= $manifest->id; ?> </td>
                                        <td><?= date('M d, Y H:i', $manifest->pickup_created); ?></td>
                                        <td><?= $manifest->courier_name; ?></td>
                                        <td><?php
                                            $shipments = explode(',', $manifest->shipment_ids);
                                            echo count($shipments);
                                            ?></td>
                                        <td><?= ($manifest->pickup_done == '1') ? 'Completed' : 'Pickup Scheduled'; ?>
                                        </td>
                                        <td><?= ucwords($manifest->warehouse_name); ?> </td>
                                        <td><?= $manifest->pickup_number; ?></td>
                                        <td>
                                            <a target="_blank" href="pickups/download/<?= $manifest->id; ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a>
                                            <?php if ($manifest->pickup_created < strtotime("-24 hours") && $manifest->pickup_done == '0') { ?>
                                                <button class="btn btn-sm btn-info pickup-escalation-button" type="button" data-toggle="modal" data-target="#pickup-escilation-modal" data-pickup-id="<?= $manifest->id; ?>">Escalate</button>
                                            <?php } ?>

                                        </td>

                                    </tr>
                                <?php
                                    $i++;
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="8" class="text-center">No Records Found</td>
                                </tr>
                            <?php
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

<!--Remark Popup start here-->
<div class="modal fade " id="pickup-escilation-modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel">Ecsalate Pickup Request</h5>
            </div>
            <div class="modal-body">
                <form method="post" id="escalate_pickup">
                    <div class="row">
                        <div class="col-lg-12">

                            <div class="form-group">
                                <input type="hidden" id="esc_pickup_id" value="" name="pickup_id">
                                <label>Remarks (Optional)</label>
                                <textarea class="form-control" name="remarks" placeholder="Enter Remark"></textarea>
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

<script>
    $('.pickup-escalation-button').on('click', function(e) {
        var pickup_id = $(this).attr('data-pickup-id');
        $("#esc_pickup_id").val(pickup_id);
    });

    $("#escalate_pickup").submit(function(event) {
        event.preventDefault();
        var form_data = new FormData(this);
        $.ajax({
            url: 'pickups/escalate',
            type: "POST",
            data: form_data,
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                if (data.success) {
                    alert('Escalated successfully');
                    location.reload();
                } else if (data.error)
                    alert(data.error);
            }
        });
    });
</script>