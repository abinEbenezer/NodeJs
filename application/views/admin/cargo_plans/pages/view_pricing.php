<style>
    .verticaltext {
        writing-mode: vertical-rl;
        text-orientation: mixed;
    }
    .sticky-top {
        z-index: 10;
    }
</style>
<div class="row m-t-15">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-12 m-b-20">
                View pricing for <b><?= (!empty($plan_details->plan_name)) ? ucwords($plan_details->plan_name) : 'Default'; ?></b>
            </div>
            <div class="col-sm-8 ">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr class="p-t-10 sticky-top">
                                <th>#</th>
                                <th>Mode</th>
                                <th>Name</th>
                                <th>Charges</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $i=0;
                                if(!empty($landing_price[$plan_details->id])) { foreach ($landing_price[$plan_details->id] as $landing) {
                            ?>
                                <tr>
                                    <?php if($i==0) { ?>
                                    <td rowspan="<?= count($landing_price[$plan_details->id]); ?>" class="align-middle">
                                        <b><?= $plan_details->plan_name; ?></b>
                                    </td>
                                    <?php } ?>
                                    <td>
                                        Forward
                                    </td>
                                    <td>
                                        <?= str_replace(['Cft', 'Fov', 'Fod', 'Gst', 'Oda', 'Rto'], ['CFT', 'FOV', 'FOD', 'GST', 'ODA', 'RTO'], ucwords(str_replace(array('_'), array(' '), $landing->field_name))); ?>
                                    </td>
                                    <td>
                                        <?= $landing->field_value; ?>
                                    </td>
                                </tr>
                                <?php $i++; } ?>
                                <tr style="border-top-style: solid; border-color:#33D2FF">
                                    <td colspan="4"></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>