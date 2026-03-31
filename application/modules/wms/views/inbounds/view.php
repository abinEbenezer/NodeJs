<div class="row">
    <div class="col-md-12 m-b-40">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Inbound #<?= $inbound->id; ?>
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <button class="btn btn-outline-dark btn-sm print-barcode-button" data-inbound-id='<?= $inbound->id; ?>'><i class="mdi mdi-barcode-scan"></i> Print Barcodes</button>
                        <a href="wms/inbounds/create/<?= $inbound->id; ?>" class="btn btn-outline-dark btn-sm"> <i class="mdi mdi-pencil"></i> Edit</a>

                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table m-t-50">
                        <thead>
                            <tr>
                                <th class="text-center">Product Name</th>
                                <th class="text-center">Seller SKU</th>
                                <th class="text-center">Master SKU</th>
                                <th class="text-center">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center"><?= ucwords($inbound->catalog->product_name); ?></td>
                                <td class="text-center"><?= $inbound->catalog->product_sku; ?></td>
                                <td class="text-center"><?= $inbound->catalog->master_sku; ?></td>
                                <td class="text-center"><?= $inbound->quantity; ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
    $('.print-barcode-button').on('click', function(event) {
        event.preventDefault();
        var inbound_id = $(this).attr('data-inbound-id');
        $.ajax({
            url: 'wms/inbounds/download_barcode/' + inbound_id,
            type: "get",
            cache: false,
            success: function(data) {
                if (data.success)
                    window.open(data.success, '_blank');
                else if (data.error)
                    alert(data.error);
            }
        });

    });
</script>