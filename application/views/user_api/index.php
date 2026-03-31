<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-code-braces"></i> Nimbuspost API
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">

                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row m-t-30">
                    <div class="col-sm-12">
                        <p><b>Expand and automate your online business with Nimbuspost API.</b></p>
                        <?php if (!empty($api_details)) { ?>
                            <h6>Your API Key: <?= $api_details->api_key; ?></h6>
                            <form method="post" onsubmit="return confirm('Are you sure?');">
                                <button type="submit" name="generate" value="generate" class="btn btn-info btn-sm">Reset API Key</button>
                            </form>
                        <?php } else { ?>
                            <form method="post">
                                <button type="submit" name="generate" value="generate" class="btn btn-info btn-sm">Generate API Key</button>
                            </form>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 m-t-30">
                        API Documentation: <a href="https://documenter.getpostman.com/view/9692837/SWE6beC7" class="text-info" target="blank">Click Here</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

