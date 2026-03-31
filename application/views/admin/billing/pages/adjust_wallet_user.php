<?php if (in_array('billing_wallet_adjustment', $user_details->permissions)) { ?>
    <div class="row m-t-30">
        <div class="col-sm-12 border-bottom p-b-5">
            Seller : <b><?= $user->company_name; ?>(<?= $user->fname . ' ' . $user->lname; ?>)</b>
        </div>
        <div class="col-sm-6">
            <form method="post" action="<?= current_url(); ?>">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Adjustment For</label>
                            <select class="form-control" name="txn_for" onchange="check_ref(this.value)"  required>
                                <?php
                                $txn_for = '';
                                if (!empty(set_value('txn_for')))
                                    $txn_for = set_value('txn_for');
                                ?>
                                <option <?php if ($txn_for == '') { ?> selected="" <?php } ?> value="">Select</option>
                                <option <?php if ($txn_for == 'cod') { ?> selected="" <?php } ?> value="cod">COD Adjustments</option>
                                <option <?php if ($txn_for == 'recharge') { ?> selected="" <?php } ?> value="recharge">Recharge - Razorpay</option>
                                <option <?php if ($txn_for == 'rechargepayu') { ?> selected="" <?php } ?> value="rechargepayu">Recharge - PayU</option>
                                <option <?php if ($txn_for == 'neft') { ?> selected="" <?php } ?> value="neft">Recharge - NEFT</option>
                                <option <?php if ($txn_for == 'volume') { ?> selected="" <?php } ?> value="volume">Recharge - Volume Discount</option>
                                <?php //if (in_array('billing_wallet_shipment', $user_details->permissions)) { ?>
                                <option value="shipment">Shipment</option>
                                    <?php //} ?>
                                <option <?php if ($txn_for == 'others') { ?> selected="" <?php } ?> value="others">Others</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Adjustment Type</label>
                            <select class="form-control" name="txn_type" required>
                                <?php
                                $txn_type = '';
                                if (!empty(set_value('txn_type')))
                                    $txn_type = set_value('txn_type');
                                ?>
                                <option <?php if ($txn_type == '') { ?> selected="" <?php } ?> value="">Select</option>
                                <option <?php if ($txn_type == 'credit') { ?> selected="" <?php } ?> value="credit">Credit</option>
                                <option <?php if ($txn_type == 'debit') { ?> selected="" <?php } ?> value="debit">Debit</option>

                            </select>
                        </div>                        
                        <div class="form-group" <?= $txn_for=='shipment'?' ': 'style="display:none;"';?> id="txn_ref_id">
                        </div>                       
                        <div class="form-group" <?= $txn_for=='shipment'?'': 'style="display:none;"';?> id="shipment_id">
                        </div>                      
                        <div class="form-group" id="ref_id" >
                        </div>
                        <div class="form-group">
                            <label>Amount</label>
                            <input type="text" required="" name="amount" value="<?= set_value('amount') ?>" class="form-control" placeholder="">
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <input type="text" required="" name="notes" value="<?= set_value('notes') ?>" class="form-control" placeholder="">
                        </div>
                        <div class="form-group">
                            <button type="submit" style="margin-top: 20px;" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php } ?>
<script>
    function check_ref(txn_for) {
        if (txn_for == 'shipment') {
            $("#ref_id").css("display","none");
            $("#ref_id").html('');
            $("#txn_ref_id").css("display", "block");
            $("#shipment_id").css("display", "block");
            $("#shipment_id").html('<label>Shipment Id</label><input type="text" name="shipment_id" value="<?= set_value('shipment_id') ?>"  class="form-control"  placeholder="Enter shipment id" maxlength="50"/>');
            $("#txn_ref_id").html('<label>Txn Ref</label><select class="form-control" name="txn_ref" required>' + '<option selected = "" value = "" > Select </option>' +
                '<option value = "freight" > Freight </option>' +
                '<option value = "cod" > Cod </option>' +
                '<option value = "rto_freight" > Rto Freight </option>' +
                '<option value = "extra_weight" > Extra Weight </option>' +
                '<option value = "rto_extra_weight" > Rto Extra Weight </option>' +
                '</select>');
        } else {
            $("#txn_ref_id").css("display", "none");
            $("#txn_ref_id").html('');
            $("#shipment_id").css("display", "none");
            $("#shipment_id").html('');
            $("#ref_id").css("display", "block");
            $("#ref_id").html('<label>Ref No</label><input type="text" name="ref_id"  value="<?= set_value('ref_id') ?>" class="form-control" placeholder="">')
        }
    }
</script>