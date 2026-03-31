<?php
$planData   = array();
$pickupData = array();
$dropData   = array();
//pr($ratedata);die;
foreach($ratedata as $ad) {
    $planData[$ad->pickup][$ad->destination]['rate'] = $ad->rate;
    $planData[$ad->pickup][$ad->destination]['id'] = $ad->id;
    if(!in_array($ad->pickup,$pickupData))
        $pickupData[] = $ad->pickup;
    if(!in_array($ad->destination,$dropData))
        $dropData[] = $ad->destination;
}
?>
<style>
.tableFixHead {
    overflow: auto;
    height: 399px;
}
.tableFixHead thead th {
    position: sticky;
    top: 0;
}
.first-col {
    width: 100px;
    min-width: 100px;
    max-width: 100px;
    left: 0px;
    color: #95aac9;
    border-bottom-width: 1px;
    background-color: #f9fbfd;
    position: sticky;
}
</style>
<div class="card-header" style="margin-top: -28px;">
    <div class="row">
        <div class="col-sm-6">
                View tarrif for <b><?= ucwords($plan_details->plan_name); ?></b>
        </div>
        <div class="col-sm-6 text-right">
           <a href="admin/cargo_plans/v/tariff_view_export/<?= $plan_id; ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
            <!-- <a href="<?= base_url('admin/cargo_plans/v/tariff_view_export'); ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a> -->
            <!-- <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target=".import_orders_modal"> <i class="mdi mdi-arrow-up-bold-circle"></i> Import Tariff</button> -->
            <!-- <a href="<?= base_url('admin/orders/exportCSV'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);} ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-up-bold-circle"></i> Import</a> -->
        </div>
    </div>
</div>
<div class="table-responsive tableFixHead">
    <table class="table table-hover table-sm">
        <thead>
            <tr>
                <th class="text-center">Pickup</th>
                <?php foreach($dropData as $drop) { ?>
                <th class="text-center"><?= $drop; ?></th>
                <?php } ?>
            </tr>
        </thead>
        <tbody>
            <?php for($i=0; $i < count($pickupData); $i++) { ?>
            <tr>
                <td class="first-col"><?php echo $dropData[$i];?></td>
                <?php for($j=0; $j < count($dropData); $j++) { ?>
                <td><?php echo $planData[$pickupData[$i]][$dropData[$j]]['rate']; ?></td>
                <?php } ?>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<div class="modal fade import_orders_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content" id="fulfillment_info">
            <form method="post" action="<?= base_url('admin/cargo_plans/tariff_import'); ?>" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="mySmallModalLabel">Bulk Upload Tariff</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" name="action" required value="replace" class="custom-control-input" id="customCheckDisabled1">
                                <label class="custom-control-label" for="customCheckDisabled1">Replace Records (Delete all existing records and insert from the file)</label>
                            </div>
                        </div>
                        <div class="col-sm-12 p-b-10">
                            Download sample Tariff upload file : <a class="text-info" href="<?= $this->config->item("s3_base_url") ?>assets/tariff_samples.csv">Download</a>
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