<style>
    .column-fixed
    {
        position:sticky;
        left:0px;

    }

    .row-fixed
    {
        position:sticky;
        top:0px;
        

    }

</style>

<form method="get" action="<?= base_url('apps/pltool/v/performance'); ?>">
    <div class="row">
        <div class="col-sm-3">

            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"  class="form-control date-range-picker col-sm-12 form-control-sm">
            <input type="hidden" autocomplete="off" id="date-min"  name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
            <input type="hidden" autocomplete="off" id="date-max"  name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">

        </div>

        <div class="col-sm-3">
            <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
            <a href="<?= base_url('apps/pltool/v/performance'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
        </div>
    </div>
</form>

<div class="row">
    <div class="col-sm-12">
        <div class="table-responsive" style="max-height:500px; overflow-y: scroll;">
            <table class="table table-bordered table-hover table-sm ">
                <thead>
                    <tr >
                        <th class="row-fixed bg-gray-300">SKU</th>
                        <th class="column-fixed row-fixed bg-gray-300">Product Name</th>
                        <th class="row-fixed bg-gray-300">#</th>
                        <?php
                        $loop_date = $filter['end_date'];
                        while ($loop_date >= $filter['start_date']) {
                            echo "<th class=' row-fixed bg-gray-300'>" . date('dM(D)', strtotime($loop_date)) . "</th>";
                            $loop_date = date('Y-m-d', strtotime('-1 Day', strtotime($loop_date)));
                        }
                        ?>

                    </tr>
                </thead>

                <tbody>
                    <?php
                    if (!empty($records)) {
                        foreach ($records as $key => $record) {
                            ?>
                            <tr>
                                <td rowspan="4"><?= strtoupper($key); ?></td>
                                <td rowspan="4" class="column-fixed bg-gray-300"><?= $record['product_name']; ?></td>
                                <td>Orders</td>
                                <?php
                                $loop_date = $filter['end_date'];
                                while ($loop_date >= $filter['start_date']) {
                                    echo '<td>';
                                    if (array_key_exists($loop_date, $record['rows'])) {
                                        echo $record['rows'][$loop_date]->total_orders;
                                    }
                                    $loop_date = date('Y-m-d', strtotime('-1 Day', strtotime($loop_date)));
                                    echo '</td>';
                                }
                                ?>
                            </tr>
                            <tr>
                                <td>Spend</td>
                                <?php
                                $loop_date = $filter['end_date'];
                                while ($loop_date >= $filter['start_date']) {
                                    echo '<td>';
                                    if (array_key_exists($loop_date, $record['rows'])) {
                                        echo (!empty($sku_spends[$key]) ? $sku_spends[$key]->amount : '0');
                                    }
                                    $loop_date = date('Y-m-d', strtotime('-1 Day', strtotime($loop_date)));
                                    echo '</td>';
                                }
                                ?>
                            </tr>
                            <tr>
                                <td>CPA</td>
                                <?php
                                $loop_date = $filter['end_date'];
                                while ($loop_date >= $filter['start_date']) {
                                    echo '<td>';
                                    if (array_key_exists($loop_date, $record['rows'])) {
                                        $media_spends = (!empty($sku_spends[$key]) ? $sku_spends[$key]->amount : '0');
                                        $total_orders = $record['rows'][$loop_date]->total_orders;
                                        echo round($media_spends / $total_orders);
                                    }
                                    $loop_date = date('Y-m-d', strtotime('-1 Day', strtotime($loop_date)));
                                    echo '</td>';
                                }
                                ?>
                            </tr>
                            <tr>
                                <td>Sale Value</td>
                                <?php
                                $loop_date = $filter['end_date'];
                                while ($loop_date >= $filter['start_date']) {
                                    echo '<td>';
                                    if (array_key_exists($loop_date, $record['rows'])) {
                                        echo $record['rows'][$loop_date]->order_amount;
                                    }
                                    $loop_date = date('Y-m-d', strtotime('-1 Day', strtotime($loop_date)));
                                    echo '</td>';
                                }
                                ?>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                </tbody>


            </table>
        </div>
    </div>
</div>

