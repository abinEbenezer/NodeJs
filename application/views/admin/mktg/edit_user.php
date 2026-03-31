

<div class="row m-t-20">

    <div class="col-lg-6">
        <div class="row align-items-center">
            <div class="mx-auto col-md-8">
                <h3 class="text-center p-b-10 fw-400">Update marketing account</h3>
                <form action="<?= current_url(); ?>" method="post" class="needs-validation">
                    <div class="form-row">
                        <div class="form-group  col-md-12">
                            <label>Name</label>
                            <input type="text" name="name" required="" class="form-control" placeholder="" value="<?= set_value('name', !empty($account->name) ? $account->name : ''); ?>"/>
                        </div>
                        <div class="form-group  col-md-6">
                            <label>Ads Account Name</label>
                            <input type="text" name="ad_account_name" required="" class="form-control" placeholder="" value="<?= set_value('ad_account_name', !empty($account->ad_account_name) ? $account->ad_account_name : ''); ?>"/>
                        </div>
                        <div class="form-group  col-md-6">
                            <label>Ads Account ID </label>
                            <input type="text" name="ad_account_id" required="" class="form-control" placeholder="" value="<?= set_value('ad_account_id', !empty($account->ad_account_id) ? $account->ad_account_id : ''); ?>"/>
                        </div>
                        <div class="form-group  col-md-6">
                            <label>Business Manager Name</label>
                            <input type="text" name="bm_name" required=""  class="form-control" placeholder="" value="<?= set_value('bm_name', !empty($account->bm_name) ? $account->bm_name : ''); ?>"/>
                        </div>
                        <div class="form-group  col-md-6">
                            <label>Business Manger ID </label>
                            <input type="text" name="bm_id" required=""  class="form-control" placeholder="" value="<?= set_value('bm_id', !empty($account->bm_id) ? $account->bm_id : ''); ?>"/>
                        </div>
                        <div class="form-group  col-md-12">
                            <label>Joining URL </label>
                            <input type="text" name="joining_url" required=""  class="form-control" placeholder="" value="<?= set_value('joining_url', !empty($account->joining_url) ? $account->joining_url : ''); ?>"/>
                        </div>
                        <div class="form-group  col-md-12">
                            <label>Backup URL </label>
                            <input type="text" name="backup_url" required=""  class="form-control" placeholder="" value="<?= set_value('backup_url', !empty($account->backup_url) ? $account->backup_url : ''); ?>"/>
                        </div>
                        <div class="form-group  col-md-12">
                            <label>Card Number </label>
                            <input type="text" name="card_no" required=""  class="form-control" placeholder="" value="<?= set_value('card_no', !empty($account->card_no) ? $account->card_no : ''); ?>"/>
                        </div>
                        <div class="form-group  col-md-12">
                            <label>Status </label>
                            <select name="status" class="form-control">
                                <option value="0" <?php if (empty($account->status) || $account->status == '0') { ?> selected="" <?php } ?>>Inactive</option>
                                <option value="1" <?php if (!empty($account->status) && $account->status == '1') { ?> selected="" <?php } ?>>Active</option>
                            </select>
                        </div>

                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg">Submit</button>
                </form>

            </div>
        </div>
    </div>
    <div class="col-lg-3"></div>
</div>

