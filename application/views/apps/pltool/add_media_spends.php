<?php if (empty($spend_date)) { ?>
    <form method="get" action="<?= current_url(); ?>">
        <div class="row">
            <div class="col-sm-4">
                <div class="form-group ">
                    <label for="inputPassword" class="col-form-label">Select spend date</label>
                    <input type="text" class="date-picker form-control" name="spend_date" placeholder="YYYY-MM-DD" autocomplete="off" value="<?php if (!empty($item->spend_date)) echo $item->spend_date; ?>">
                </div>

                <div class="form-group text-right">
                    <button class="btn btn-primary">Save Changes</button>
                </div>
            </div>

        </div>
    </form>
<?php }else { ?>
    <form method="post" action="<?= current_url(); ?>">
        <input type="hidden" name="spend_date" value="<?= set_value('spend_date', !empty($spend_date) ? $spend_date : ''); ?>">
        <div class="row">
            <div class="col-sm-8 m-b-20">
                <b>Spend Records for Date : <?= $spend_date; ?></b>
            </div>
            <div class="col-sm-9">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Product Name</th>
                                <th>Total Orders</th>
                                <th>Spends</th>
                                <th>GST Included?</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($skus)) {
                                $i = 1;
                                foreach ($skus as $sku) {
                                    ?>
                                    <tr>
                                        <td><?= $sku->product_sku; ?></td>
                                        <td><?= $sku->product_name; ?></td>
                                        <td><?= $sku->total_orders; ?></td>
                                        <td>
                                            <input type="hidden" name="spends[<?= $i; ?>][sku]" value="<?= $sku->product_sku; ?>">
                                            <input name="spends[<?= $i ?>][amount]" type="text" value="<?= set_value("spends[{$i}][amount]", !empty($sku_existing_records[$sku->product_sku]) ? $sku_existing_records[$sku->product_sku]->amount : ''); ?>">
                                        </td>
                                        <?php
                                        $gst = '';
                                        $gst =  set_value("spends[{$i}][gst_paid]", !empty($sku_existing_records[$sku->product_sku]) ? $sku_existing_records[$sku->product_sku]->gst_paid : '');
                                        ?>
                                        <td>
                                            <select name="spends[<?= $i ?>][gst_paid]">
                                                <option value="0" <?php if($gst!='1'){ echo "selected='selected'"; } ?>>No</option>
                                                <option value="1" <?php if($gst=='1'){ echo "selected='selected'"; } ?>>Yes</option>
                                            </select>
                                        </td>
                                    </tr>

                                    <?php
                                    $i++;
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php
                if (!empty($skus)) {
                ?>
                <div class="form-group text-right">
                    <button class="btn btn-primary">Save Changes</button>
                </div>
                <?php } ?>
            </div>
        </div>
    </form>

<?php } ?>