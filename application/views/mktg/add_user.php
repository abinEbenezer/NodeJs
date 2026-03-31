<main class="admin-main">
    <div class="container-fluid">
        <div class="row ">

            <div class="col-lg-3"></div>
            <div class="col-lg-6  bg-white">
                <div class="row align-items-center m-h-100">
                    <div class="mx-auto col-md-8">
                        <h3 class="text-center p-b-20 fw-400">Add your marketing account</h3>
                        <?php if (!empty($success)) { ?>
                            <div class="alert alert-success  show" role="alert">
                                <?= $success; ?>
                                
                            </div>
                        <?php } ?>
                        <?php if (!empty($error)) { ?>
                            <div class="alert alert-danger show" role="alert">
                                <?= $error; ?>
                                
                            </div>
                        <?php } ?>
                        <form action="<?= current_url(); ?>" method="post" class="needs-validation">
                            <div class="form-row">
                                <div class="form-group  col-md-12">
                                    <label>Name</label>
                                    <input type="text" name="name" required="" class="form-control" placeholder="" value="<?= set_value('name'); ?>"/>
                                </div>
                                <div class="form-group  col-md-6">
                                    <label>Ads Account Name</label>
                                    <input type="text" name="ad_account_name" required="" class="form-control" placeholder="" value="<?= set_value('ad_account_name'); ?>"/>
                                </div>
                                <div class="form-group  col-md-6">
                                    <label>Ads Account ID </label>
                                    <input type="text" name="ad_account_id" required="" class="form-control" placeholder="" value="<?= set_value('ad_account_id'); ?>"/>
                                </div>
                                <div class="form-group  col-md-6">
                                    <label>Business Manager Name</label>
                                    <input type="text" name="bm_name" required=""  class="form-control" placeholder="" value="<?= set_value('bm_name'); ?>"/>
                                </div>
                                <div class="form-group  col-md-6">
                                    <label>Business Manger ID </label>
                                    <input type="text" name="bm_id" required=""  class="form-control" placeholder="" value="<?= set_value('bm_id'); ?>"/>
                                </div>
                                <div class="form-group  col-md-12">
                                    <label>Joining URL </label>
                                    <input type="text" name="joining_url" required=""  class="form-control" placeholder="" value="<?= set_value('joining_url'); ?>"/>
                                </div>
                                <div class="form-group  col-md-12">
                                    <label>Backup URL </label>
                                    <input type="text" name="backup_url" required=""  class="form-control" placeholder="" value="<?= set_value('backup_url'); ?>"/>
                                </div>

                            </div>
                            <button type="submit" class="btn btn-primary btn-block btn-lg">Submit</button>
                        </form>

                    </div>
                </div>
            </div>
            <div class="col-lg-3"></div>
        </div>
    </div>
</main>
