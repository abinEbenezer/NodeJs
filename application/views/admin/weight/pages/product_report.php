<form method="get" action="<?= base_url('admin/weight/v/product_report'); ?>">
    <div class="row m-t-15 m-b-10">
        <div class="col-sm-2">
            <div class="row">
                <div class="col-sm-12">
                    <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                    <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                    <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                </div>
            </div>
        </div>
        <div class="form-group col-sm-3">
            <select name="filter[seller_id]" class="form-control js-select2 form-control-sm" style="width: 100% !important;">
                <option value="">Select Seller</option>
                <?php
                foreach ($users as $values) {
                    $sellerid = '';
                    if (!empty($filter['seller_id']))
                        $sellerid = $filter['seller_id'];
                ?>
                    <option <?php if ($sellerid == $values->id) { ?> selected <?php } ?> value="<?php echo $values->id; ?>"><?php echo ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                <?php
                }
                ?>
            </select>
        </div>
        <div class="form-group col-sm-2">
            <select name="filter[courier_id]" class="form-control js-select2" style="width: 100% !important;">
                <option value="">All Couriers</option>
                <?php if (!empty($couriers)) foreach ($couriers as $courier) { ?>
                    <option value="<?= $courier->id; ?>" <?php if (!empty($filter['courier_id']) && $filter['courier_id'] == $courier->id) { ?> selected="" <?php } ?>><?= ucwords($courier->name); ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-sm-2">
            <?php
            $comparison = array(
                'product' => 'Product Wise',
                'courier' => 'Courier Wise',
                'seller' => 'Seller Wise',
            );
            $js = "class='form-control'";
            echo form_dropdown("filter[comparison]", $comparison, $filter['comparison'], $js);
            ?>

        </div>
        <div class="col-sm-3">
            <input type="text" autocomplete="off" name="filter[product]" value="<?= !empty($filter['product']) ? $filter['product'] : '' ?>" class="form-control" placeholder="product name to search">
        </div>


        <div class="col-sm-12 text-right">
            <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
            <a href="<?= base_url('admin/weight/v/product_report'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
        </div>
    </div>
</form>
<div class="row p-t-10 border-top  p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
    <div class="col-sm-12">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
            </div>
            <div class="input-group-append">
                <button type="button" class="btn btn-outline-dark"><i class="mdi mdi-weight"></i> Apply Weight</button>
            </div>

        </div>
    </div>
</div>
<div class="row m-t-10">
    <div class="table-responsive">
        <table class="table table-hover table-sm">
            <thead>
                <tr>
                    <?php switch ($filter['comparison']) {
                        case 'product':
                            echo '<th>Product</th>';
                            break;
                        case 'seller':
                            echo '<th>Seller</th>';
                            break;
                        case 'courier':
                            echo '<th>Courier</th>';
                            break;
                    } ?>
                    <th>0.5 KG</th>
                    <th>1KG</th>
                    <th>1.5KG</th>
                    <th>2KG</th>
                    <th>2-4KG</th>
                    <th>5KG</th>
                    <th>5-10KG</th>
                    <th>Above 10KG</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($records)) {
                    foreach ($records as $record) {
                ?>
                        <tr>
                            <td>
                                <?php switch ($filter['comparison']) {
                                    case 'product':
                                        $products = ucwords($record->product_name);
                                ?>
                                        <span data-toggle="tooltip" data-html="true" title="<?= $products; ?>"> <?= mb_strimwidth($products, 0, 50, "..."); ?></span>
                                <?php
                                        break;
                                    case 'seller':
                                        echo ucwords($record->company_name . ' (' . $record->fname . ' ' . $record->lname . ')');
                                        break;
                                    case 'courier':
                                        echo ucwords($record->courier_name);
                                        break;
                                } ?>
                            </td>

                            <td><?= $record->slab_500; ?></td>
                            <td><?= $record->slab_1000; ?></td>
                            <td><?= $record->slab_1500; ?></td>
                            <td><?= $record->slab_2000; ?></td>
                            <td><?= $record->slab_4000; ?></td>
                            <td><?= $record->slab_5000; ?></td>
                            <td><?= $record->slab_10000; ?></td>
                            <td><?= $record->slab_above_10000; ?></td>
                            <td>

                                <button class="btn btn-sm btn-outline-info dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Expand
                                </button>

                                <?php switch ($filter['comparison']) {
                                    case 'product':
                                ?>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                            <?php
                                            $url = array(
                                                'filter' => array(
                                                    'product' => $products,
                                                    'comparison' => 'courier',
                                                    'seller_id' => !empty($filter['seller_id']) ? $filter['seller_id'] : '',
                                                )
                                            );
                                            ?>
                                            <a class="dropdown-item" target="_blank" href="admin/weight/v/product_report?<?= http_build_query($url); ?>">Courier Wise</a>
                                            <?php
                                            $url = array(
                                                'filter' => array(
                                                    'product' => $products,
                                                    'comparison' => 'seller',
                                                    //'courier_id' => !empty($filter['courier_id']) ? $filter['courier_id'] : '',
                                                )
                                            );
                                            ?>
                                            <a class="dropdown-item" target="_blank" href="admin/weight/v/product_report?<?= http_build_query($url); ?>">Seller Wise</a>
                                        </div>
                                    <?php
                                        break;
                                    case 'seller':
                                    ?>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                            <?php
                                            $url = array(
                                                'filter' => array(
                                                    'comparison' => 'product',
                                                    'seller_id' => $record->seller_id,
                                                    'courier_id' => !empty($filter['courier_id']) ? $filter['courier_id'] : '',
                                                )
                                            );
                                            ?>
                                            <a class="dropdown-item" target="_blank" href="admin/weight/v/product_report?<?= http_build_query($url); ?>">Product Wise</a>
                                            <?php
                                            $url = array(
                                                'filter' => array(
                                                    'product' => !empty($filter['product']) ? $filter['product'] : '',
                                                    'comparison' => 'courier',
                                                    'seller_id' => $record->seller_id,
                                                )
                                            );
                                            ?>
                                            <a class="dropdown-item" target="_blank" href="admin/weight/v/product_report?<?= http_build_query($url); ?>">Courier Wise</a>
                                        </div>
                                    <?php
                                        break;
                                    case 'courier':
                                    ?>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">

                                            <?php
                                            $url = array(
                                                'filter' => array(
                                                    'comparison' => 'product',
                                                    'seller_id' => !empty($filter['seller_id']) ? $filter['seller_id'] : '',
                                                    'courier_id' => $record->courier_id,
                                                    'product' => !empty($filter['product']) ? $filter['product'] : '',
                                                )
                                            );
                                            ?>
                                            <a class="dropdown-item" target="_blank" href="admin/weight/v/product_report?<?= http_build_query($url); ?>">Product Wise</a>
                                            <?php
                                            $url = array(
                                                'filter' => array(
                                                    'product' => !empty($filter['product']) ? $filter['product'] : '',
                                                    'comparison' => 'seller',
                                                    'courier_id' => $record->courier_id,
                                                )
                                            );
                                            ?>
                                            <a class="dropdown-item" target="_blank" href="admin/weight/v/product_report?<?= http_build_query($url); ?>">Seller Wise</a>
                                        </div>
                                <?php
                                        break;
                                } ?>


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