<style>
    .verticaltext {
        writing-mode: vertical-rl;
        text-orientation: mixed;
    }
</style>

<div class="row m-t-15">
    <div class="col-sm-12">

        <div class="row">
            <div class="col-sm-12">
                <form method="post" action="<?= current_url(); ?>" enctype="multipart/form-data">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr class="p-t-10 sticky-top">
                                    <th style="color: #000;">#</th>
                                    <th style="color: #000;" class="text-center">Mode</th>
                                    <th style="color: #000;" class="text-center">WITHIN CITY (Z1)</th>
                                    <th style="color: #000;" class="text-center">WITHIN STATE (Z2)</th>
                                    <th style="color: #000;" class="text-center">REGIONAL (Z3)</th>
                                    <th style="color: #000;" class="text-center">METRO TO METRO (Z4)</th>
                                    <th style="color: #000;" class="text-center">NE, J&K, KL, AN (Z5)</th>
                                    <th style="color: #000;" class="text-center">REST OF INDIA (Z6)</th>
                                    <th style="color: #000;" class="text-center">MIN COD CHARGES</th>
                                    <th style="color: #000;" class="text-center">COD %</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($couriers as $courier) { ?>
                                    <tr>
                                        <td rowspan="3" class="align-middle bg-gray-400 text-right">
                                            <div class="verticaltext ">
                                                <b><?= $courier->name ?></b>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-gray-400">Forward</span>
                                                </div>
                                            </div>
                                        </td>
                                        <?php for ($i = 1; $i <= 6; $i++) { ?>
                                            <td>
                                                <input required name="pricing[<?= $courier->id ?>][fwd][z<?= $i ?>]" type="text" value="<?= set_value("pricing[{$courier->id}][fwd][z{$i}]", (!empty($landing_price[$courier->id]['fwd']['zone' . $i]) ? $landing_price[$courier->id]['fwd']['zone' . $i] : '0')) ?>" class="form-control">
                                            </td>
                                        <?php } ?>
                                        <td>
                                            <input required name="pricing[<?= $courier->id ?>][fwd][min_cod]" type="text" value="<?= set_value("pricing[{$courier->id}][fwd][min_cod]", (!empty($landing_price[$courier->id]['fwd']['min_cod']) ? $landing_price[$courier->id]['fwd']['min_cod'] : '0')) ?>" class="form-control">
                                        </td>
                                        <td>
                                            <input required name="pricing[<?= $courier->id ?>][fwd][cod_percent]" type="text" value="<?= set_value("pricing[{$courier->id}][fwd][cod_percent]", (!empty($landing_price[$courier->id]['fwd']['cod_percent']) ? $landing_price[$courier->id]['fwd']['cod_percent'] : '0')) ?>" class="form-control">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-gray-400">RTO</span>
                                                </div>
                                            </div>
                                        </td>
                                        <?php for ($i = 1; $i <= 6; $i++) { ?>
                                            <td>
                                                <input required name="pricing[<?= $courier->id ?>][rto][z<?= $i ?>]" type="text" value="<?= set_value("pricing[{$courier->id}][rto][z{$i}]", (!empty($landing_price[$courier->id]['rto']['zone' . $i]) ? $landing_price[$courier->id]['rto']['zone' . $i] : '0')) ?>" class="form-control">
                                            </td>
                                        <?php } ?>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-gray-400">Add Weight</span>
                                                </div>
                                            </div>
                                        </td>
                                        <?php for ($i = 1; $i <= 6; $i++) { ?>
                                            <td>
                                                <input required name="pricing[<?= $courier->id ?>][weight][z<?= $i ?>]" type="text" value="<?= set_value("pricing[{$courier->id}][weight][z{$i}]", (!empty($landing_price[$courier->id]['weight']['zone' . $i]) ? $landing_price[$courier->id]['weight']['zone' . $i] : '0')) ?>" class="form-control">
                                            </td>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                            </tbody>

                        </table>
                    </div>

                    <div class="form-group text-right">
                        <button type="submit" style="margin-top: 20px;" class="btn btn-primary">Save</button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>