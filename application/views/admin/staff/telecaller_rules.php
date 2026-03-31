<div class="row m-t-15">
    <div class="col-sm-12">
        <form action="<?= current_url(); ?>" method="post" class="needs-validation" id="submit_rule_form">
            <div class="row">
                <div class="col-sm-4 ">
                    <h5 class="text-left p-b-10 fw-400">Assign Rules To Telecaller</h5>
                    <ul>
                        <li class="list-group-item">Name : <?= ucwords($user->fname . ' ' . $user->lname) ?></li>
                        <li class="list-group-item">Email : <?= $user->email ?></li>
                    </ul>

                </div>
            </div>

            <div class="row">
                <div class="col-sm-6">

                    <div class="form-group">
                        <label>Dialer Type</label>
                        <select required name="ivr_type" class="form-control">
                            <option value="ivr" <?php if (!empty($rules->ivr_type) && $rules->ivr_type == 'ivr') {
                                                    echo 'selected';
                                                } ?>>Exotel IVR</option>
                            <option value="local" <?php if (!empty($rules->ivr_type) && $rules->ivr_type == 'local') {
                                                        echo 'selected';
                                                    } ?>>Local</option>
                        </select>
                    </div>


                    <div class="form-group">
                        <label>Local dialer extension (If any)</label>
                        <input type="hidden" name="user_id" value="<?= $user->id ?>">
                        <input type="text" class="form-control" name="ivr_extension" value="<?= set_value('ivr_extension', !empty($rules->ivr_extension) ? $rules->ivr_extension : ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Access For</label>
                        <select required name="permissions[]" multiple class="form-control js-select2">
                            <option value="orders" <?php if (!empty($rules->rules->permissions) && in_array('orders', $rules->rules->permissions)) { ?> selected <?php } ?>>Orders</option>
                            <option value="ndr" <?php if (!empty($rules->rules->permissions) && in_array('ndr', $rules->rules->permissions)) { ?> selected <?php } ?>>NDR</option>
                            <option value="abandoned" <?php if (!empty($rules->rules->permissions) && in_array('abandoned', $rules->rules->permissions)) { ?> selected <?php } ?>>Abandoned</option>


                        </select>

                    </div>
                    <div class="form-group">
                        <label>Select Seller</label>
                        <select required name="seller[]" multiple class="form-control js-select2">
                            <?php
                            foreach ($users as $user1) {
                            ?>
                                <option value="<?= $user1->id; ?>" <?php if (!empty($rules->rules->seller) && in_array($user1->id, $rules->rules->seller)) { ?> selected <?php } ?>><?= $user1->id . ' - ' . ucwords($user1->fname . ' ' . $user1->lname) . ' (' . $user1->company_name . ')'; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>SKU In</label>
                        <input type="text" class="form-control" name="sku" value="<?= set_value('sku', !empty($rules->rules->sku) ? implode(',', $rules->rules->sku) : ''); ?>" placeholder="Comma Seperated Values">
                    </div>

                </div>
            </div>


            <div class="form-row">
                <div class="form-group text-right  col-md-12">
                    <button type="submit" class="btn btn-primary btn-md">Submit</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $("#submit_rule_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'admin/staff/addTelecallerRule',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    window.location.href = "admin/staff/v/telecaller_list";
                else if (data.error)
                    alert(data.error);

            }
        });
    });
</script>