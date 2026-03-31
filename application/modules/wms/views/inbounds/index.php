<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-arrow-right-bold-box-outline"></i> WMS Inbound List
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <a href="wms/inbounds/create" class="btn btn-default btn-sm"> <i class="mdi mdi-plus"></i> New Inbound</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Inbound #</th>
                                <th>Product</th>
                                <th>Seller SKU</th>
                                <th>Master SKU</th>
                                <th>Qty</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($inbounds)) {
                                foreach ($inbounds as $inbound) {
                            ?>
                                    <tr>
                                        <td><b>Inbound #<?= $inbound->id; ?></b></td>
                                        <td><?= ucwords($inbound->product_name); ?></td>
                                        <td><?= $inbound->product_sku;  ?></td>
                                        <td><b><?= $inbound->master_sku;  ?></b></td>
                                        <td><?= $inbound->quantity;  ?></td>
                                        <td><a class="btn btn-sm btn-info" href="wms/inbounds/view/<?= $inbound->id; ?>">View</a></td>
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="6">No Records found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>