<?php
    $planData   = array();
    $pickupData = array();
    $dropData   = array();
    //pr($ratedata);die;
    foreach($ratedata as $ad)
        {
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
<div class="row">
<div class="col-sm-12">
            <ul class="nav nav-tabs m-b-15">
                <li class="nav-item">
                <a class="nav-link <?= ($view_page == 'plan_users') ? 'active' : '' ?> " href="billing/v/plan_users">Pricing Plans</a>
                </li>
                <li class="nav-item">
                <a class="nav-link <?= ($view_page == 'tariff_view_rate') ? 'active' : '' ?> " href="billing/v/tariff_view_rate">Tariff View Rate</a>
                </li>    
            </ul>
            <?= $inner_content; ?>
</div>
</div>
<div class="card-header" style="margin-top: -16px;">
    <div class="row">
        <div class="col-sm-6"></div>
        <div class="col-sm-6 text-right">
        <a href="billing/v/tariff_view_export/<?= $plan_id; ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
            <!-- <a href="<?= base_url('billing/v/tariff_view_export'); ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a> -->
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
