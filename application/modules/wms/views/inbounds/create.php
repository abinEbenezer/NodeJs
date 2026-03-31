<form method="post" action="<?= current_url(); ?>">
    <div class="row">
        <div class="col-lg-6">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="m-b-0">
                        Create Inbound
                    </h5>
                </div>

                <div class="card-body ">
                    <div class="form-group">
                        <label>Select Product</label>
                        <select class="inbound_product form-control" name="catalog_id" required>
                            <?php if (!empty($inbound)) { ?>
                                <option value="<?= $inbound->catalog_id;; ?>"><?= $inbound->catalog_name; ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Quantity to ship</label>
                        <input type="number" required="" class="form-control" name="quantity" placeholder="Quantity" value="<?= set_value('quantity', !empty($inbound->quantity) ? $inbound->quantity : ''); ?>" />
                    </div>

                    <div class="form-group m-t-20">
                        <button type="submit" name="submit" class="btn btn-primary">Save</button>&nbsp;
                        <a href="<?= !empty($inbound->id) ? 'wms/inbounds/view/' . $inbound->id : 'wms/inbounds/all'; ?>" name="cancel" class="btn btn-danger">Cancel</a>
                    </div>



                </div>
            </div>

        </div>
    </div>

</form>

<script src="assets/vendor/select2/js/select2.min.js"></script>
<script>
    $('.inbound_product').select2({
        minimumInputLength: 2,
        placeholder: 'Select Product',
        ajax: {
            url: 'wms/inbounds/getproducts',
            dataType: 'json',
            delay: 250,
            data: function(data) {
                return {
                    searchTerm: data.term // search term
                };
            },
            processResults: function(response) {
                return {
                    results: response
                };
            },
            cache: true
        },
    });
</script>