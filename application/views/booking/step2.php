<style>
*
{
  box-sizing: border-box;
}
body {
  background-color: #f1f1f1;
}

#regForm {
  background-color: #ffffff;
  min-width: 300px;
}

h1 {
  text-align: center;  
}
input.invalid, select.invalid {
  background-color: #ffdddd;
  color:#95aac9;
}

.tab_b2c {
  display: none;
}

.tab {
  display: none;
}
.step.finish {
  background-color: #04AA6D;
}
.selct-b2b {
      display: none;
    }
    input[type="radio"]:checked+.card-body
    {
        background: transparent;
        -webkit-box-shadow: 0px 0px 1px -1px #000000;
        box-shadow: 0px 0px 1px -1px #000000;
    }
    .check-icon{position: absolute; top: -5px; right: 5px; color: #0c9;font-size: 24px; opacity: 0;
    }
    input[type="radio"]:checked+.card-body .check-icon{opacity: 1;}
    .newbtn {
        cursor: pointer;
        display: inherit;
    }

    tbody#field_wrapper
    {
        border-bottom: 1px solid #8b0001;
    }
    .table td, .table th
    {
        border-top: none !important;
    }
    .verticaltext
    {
        writing-mode: vertical-rl;
        text-orientation: mixed;
    }

/*0930830830383*/
    .stepwizard-step p {margin-top: 10px; margin-bottom: 0;}
.stepwizard-row {
    display: flex; width: 100%;
}
.stepwizard {
    width: 100%; margin: auto;
    position: relative;
}
.stepwizard-step button[disabled] {
    opacity: 1 !important;
    filter: alpha(opacity=100) !important;
}
.stepwizard-row:before1 {
    top: 20px;
    bottom: 0;
    position: absolute;
    content: " ";
    width: 100%;
    height: 2px;
    background-color: #ccc;
}
.stepwizard-step {
    flex-grow: 1;
    text-align: center;
    position: relative;
}
.stepwizard-step:after{top: 18px;
    bottom: 0;
    position: absolute;
    content: " ";
    width: 100%;
    height: 6px;
    background-color: #ccc; }
    .stepwizard-step:last-child:after{left: -50%;}
    .stepwizard-step .btn.btn-light{position: relative; z-index: 9; font-size: 24px;}
.btn-circle {
    width: 40px;
    height: 40px;
    text-align: center;
    padding:  0;
    font-size: 12px;
    line-height: 40px;
    border-radius: 50%;
}
.stepwizard-step .btn.btn-light.active {
    border-color: #19B5FE;
    background-color: #19B5FE;
    color: #fff;
}
.step.finish {
    background-color: #0c9;
    color: #fff !important;
}
.stepwizard-step.step-active:after {
    background: #0c9;
}
.stepwizard-step .btn[disabled]{pointer-events: none; cursor: not-allowed;}
.card-header{background: #F0F0F0;}
.orders_form .card-header h5{font-size: 16px;}

.table tfoot th, .table thead th
{
    color: #2e384d !important;
    background-color: #F0F0F0 !important;
    letter-spacing: normal;
}
</style>
<div class="row align-items-center justify-content-center">
    <div class="col-lg-12">
        <div class="card mb-2">
            <!-- <div class="card-header">
                <div class="row">
                    <div class="col-md-4">
                    </div>
                    <div class="col-md-8 text-right">
                        <button class="btn btn-outline-dark btn-sm" data-toggle="modal" data-target=".import_orders_modal"> <i class="mdi mdi-arrow-up-bold-circle"></i> Bulk Order upload</button>
                    </div>
                </div>
            </div> -->
            <div class="card-body">
                <div class="stepwizard">
                    <div class="stepwizard-row setup-panel">
                        <div class="stepwizard-step"  id="tabs1">
                            <a type="button" class="btn btn-light btn-circle step"><i class="mdi mdi-account-card-details"></i></a>
                            <p>Consignee Details</p>
                        </div>
                        <div class="stepwizard-step" id="tabs2">
                            <a type="button" class="btn btn-light btn-circle step" disabled="disabled"><i class="mdi mdi-truck-fast"></i></a>
                            <p>Mode Selection</p>
                        </div>
                        <div class="stepwizard-step" id="tabs3">
                            <a type="button" class="btn btn-light btn-circle step" disabled="disabled"><i class="mdi mdi-package-variant"></i></a>
                            <p>Item Details</p>
                        </div>
                        <div class="stepwizard-step" id="tabs4">
                            <a type="button" class="btn btn-light btn-circle step" disabled="disabled"><i class="mdi mdi-note-text"></i></a>
                            <p>Summary Details</p>
                        </div>
                        <div class="stepwizard-step" id="tabs5">
                            <a type="button" class="btn btn-light btn-circle step" disabled="disabled"><i class="mdi mdi-credit-card-multiple"></i></a>
                            <p>Payment And Reciept</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12 col-md-10">
        <div class="card shadow-lg">
            <div class=" p-all-25">
                <div class="orders_form">
                    <?php $this->load->view('booking/booking_b2b'); ?>
                </div>        
            </div>
        </div>
    </div>
    <div class="modal fade import_orders_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content" id="fulfillment_info">
                <form method="post" action="<?= base_url('orders/import'); ?>" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="mySmallModalLabel">Bulk Upload Orders</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12 p-b-10">
                                Download sample order upload file : <a class="text-info" href="<?= $this->config->item("s3_base_url"); ?>assets/orders_samples.csv">Download</a>
                            </div>
                            <div class="col-sm-12 m-t-10">
                                <div class="m-b-10">
                                    <div class="input-group mb-3">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" name="importFile">
                                            <label class="custom-file-label" for="inputGroupFile02">Choose file</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 text-right">
                                <button type="submit" class="btn btn-primary">Upload</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                        <div class="row border-top m-t-20">
                            <div class="col-sm-12 p-t-10 text-center">
                                <b>Bulk Order Update</b>
                            </div>
                            <div class="col-sm-12 p-t-10">
                                For bulk orders update export orders and import the file after updates.<br />
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>