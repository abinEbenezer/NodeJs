<?php if (in_array('security_wallet', $user_details->permissions)) { ?>
    <div class="row m-t-30">
        <div class="col-sm-12 border-bottom p-b-25">
            Seller : <b><?= $user->company_name; ?>(<?= $user->fname . ' ' . $user->lname; ?>)</b>
        </div>
        <div class="col-sm-6">
            <form class="mt-4" method="post" action="<?= current_url(); ?>">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Adjustment For</label>
                            <select class="form-control" name="txn_for" required>
                                <?php
                                $txn_for = '';
                                if (!empty(set_value('txn_for')))
                                    $txn_for = set_value('txn_for');
                                ?>
                                <option <?php if ($txn_for == '') { ?> selected="" <?php } ?> value="">Select</option>
                                <option <?php if ($txn_for == 'recharge') { ?> selected="" <?php } ?> value="recharge">Recharge - Razorpay</option>
                                <option <?php if ($txn_for == 'neft') { ?> selected="" <?php } ?> value="neft">Recharge - NEFT</option>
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

                        <div class="form-group">
                            <label>Ref No <small> (UTR No/Razorpay ID)</small></label>
                            <input type="text" name="ref_id" value="<?= set_value('ref_id') ?>" class="form-control" placeholder="">

                        </div>

                        <div class="form-group">
                            <label>Amount</label>
                            <input type="text" required="" name="amount" value="<?= set_value('amount') ?>" class="form-control" placeholder="">
                            <input type="hidden" name="limit_type" class="limit_type" value="0"/>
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