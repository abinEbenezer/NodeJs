<style>
    .datepicker{ z-index: 999999 !important; }
</style>
<div class="row">
    <div class="col-sm-12">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>SKU</th>
                        <th>Product Name</th>
                        <th>Amount Spend</th>
                        <th>GST Included?</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($records)) {
                        foreach ($records as $record) {
                            ?>
                            <tr>
                                <td><?= $record->spend_date; ?></td>
                                <td><?= strtoupper($record->sku); ?></td>
                                <td><?= ucwords($record->product_name); ?></td>
                                <td><?= $record->amount; ?></td>
                                <td><?php if($record->gst_paid!='1'){ echo 'No'; }else{ echo 'Yes'; } ?></td>

                                <td><a href="apps/pltool/v/add_media_spends?spend_date=<?= $record->spend_date; ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-pencil"></i> Edit</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="4" class="text-center">No Records Found</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-1">
        <?php
        $per_page_options = array(
            '10' => '10',
            '20' => '20',
            '50' => '50',
            '100' => '100',
            '200' => '200',
            '500' => '500',
        );

        $js = "class='form-control' onchange='per_page_records(this.value)'";
        echo form_dropdown('per_page', $per_page_options, $limit, $js);
        ?>
    </div>
    <div class="col-sm-12 col-md-4">
        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
    </div>
    <div class="col-sm-12 col-md-6">
        <ul class="pagination" style="float: right;
            margin-right: -50px;">
            <?php if (isset($pagination)) { ?>
                <?php echo $pagination ?>
            <?php } ?>
        </ul>

    </div>
</div>
<script type="text/javascript">
    <?php unset($_GET['perPage']); ?>
    function per_page_records(per_page = false) {
        var page_url = '<?= base_url('apps/pltool/v/media_spends') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }
</script>
