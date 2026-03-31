<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-label"></i> Label Setting
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">

                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row m-t-30">
                    <div class="col-sm-12">
                        <p><b>Set your shipping label format</b></p>
                        <form method="post" action="<?= current_url(); ?>">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="alert alert-success fade show" role="alert">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" required="" id="customRadio1" name="label_format" class="custom-control-input courier_priority" value="standard" <?php echo set_radio('label_format', 'standard', ((!empty($label_format) && $label_format == 'standard') ? TRUE : FALSE)); ?>>
                                            <label class="custom-control-label" for="customRadio1">Standard Desktop Printers - Size A4 (8"X11")</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="alert alert-success fade show" role="alert">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" required="" id="customRadio2" name="label_format" class="custom-control-input courier_priority" value="thermal" <?php echo set_radio('label_format', 'thermal', ((!empty($label_format) && $label_format == 'thermal') ? TRUE : FALSE)); ?>>
                                            <label class="custom-control-label" for="customRadio2">Thermal Label Printers - Size (4"X6")</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row m-t-20">
                                <div class="col-sm-12 text-center">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

