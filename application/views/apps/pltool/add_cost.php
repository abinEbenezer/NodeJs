
<form method="post" action="<?= current_url(); ?>">

    <?php
    if (!empty($saved_products)) {
        ?>
        <div class="row">
            <div class="col-sm-8">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Product Name</th>
                                <th>Product Cost</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($saved_products)) {
                                $i = 1;
                                foreach ($saved_products as $product) {
                                    ?>
                                    <tr>
                                        <td>
                                            <?= $product->sku; ?>
                                        </td>
                                        <td><?= $product->product_name; ?></td>
                                        <td>
                                            <input name="cost[<?= $i; ?>][sku]" type="hidden" value="<?= $product->sku; ?>" >
                                            <input name="cost[<?= $i; ?>][cost]" type="text" value="<?= $product->product_cost; ?>" class="numeric" >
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

            </div>
        </div>
    <?php } ?>
    <div class="row">
        <div class="col-sm-8">
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Product SKU</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($products)) {
                            $i = 1;
                            foreach ($products as $product) {
                                ?>
                                <tr>
                                    <td><?= $product->product_name; ?></td>
                                    <td>
                                        <input name="sku[<?= $i; ?>][sku]" type="text" value="<?= (!empty($product->saved_sku)) ? $product->saved_sku : $product->product_sku; ?>" >
                                        <input name="sku[<?= $i; ?>][product_name]" type="hidden" value="<?= $product->product_name; ?>" >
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
            <div class="form-group text-right">
                <button class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </div>
</form>

<script type="text/javascript">
    $(document).ready(function(){
        $(".numeric").numeric();
    });
</script>