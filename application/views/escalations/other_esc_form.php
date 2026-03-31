<div class="container-fluid pull-up">
    <div class="row">
        <div class="col-lg-6">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="m-b-0">
                        <?= ucwords($type); ?> Related Issues
                    </h5>
                    <p class="m-b-0 text-muted">
                        Fill the form below to raise request.
                    </p>
                </div>
                <div class="card-body ">
                    <form method="post" action="<?= current_url(); ?>" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="alert bg-gray-400">
                                    <div class="form-group">
                                        <label>Subject</label>
                                        <input class="form-control" required name="subject" value="<?= set_value('subject', ''); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label>Add your issue</label>
                                        <textarea class="form-control" id ='remarktextarea' maxlength="300" required rows="4" name="remarks" placeholder="Add here"><?= set_value('remarks', ''); ?></textarea>
                                        <span style="color: #8b0001;font-weight: 500;"><span class="countdown"></span> / 300 Character(s) Remaining </span>
                                    </div>
                                    <div class="form-group">
                                        <p class="m-b-0 text-muted">
                                            Please mention AWB Numbers for better response (if available)
                                        </p>
                                    </div>
                                    <div class="form-group files">
                                        <label>Attachments (If any) </label>
                                        <input type="file" name="importFile[]" id="filetoupload" class="form-control" multiple="">
                                        <small>Maximum file size : 5 MB</small>
                                    </div>
                                </div>

                                <div class="form-group text-right">
                                    <button type="submit" class="btn btn-info">Submit</button>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
