<style>
#btn1
{
margin-top: 32px;
 height: 30px;
  width: 30px;
  border-radius: 50%;
  border: 1px solid #116bf2;
  background-color:#116bf2;
  color:#fff;

}
.option-box-column label
{
width: 150%;
}
.docclass
{
width: 40%;
height: 100px;
margin-bottom: 15px;
}
.cargoclass
{
    height: 100px;
    margin-bottom: 15px;
}
.input-group-text
{
    background-color: #dce4ec !important;
}
.card
{
    box-shadow: none;
}
.card:hover
{
    box-shadow: none;
}
.card-header
{
    padding: 10px;
}
</style>
<section class="admin-content">
    <div class="container-fuild">
        <div class="row m-h-100 align-items-center justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-lg">
                    <div class="p-all-25">
                        <form id="commentForm" method="get" action="forms-wizard.html" class="form-horizontal">
                            <div id="rootwizard">
                                <ul class="nav nav-pills nav-justified">
                                    <li class="nav-item"><a class="nav-link active show" href="#tab1" id="tab1id" data-toggle="tab">1</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#tab2" id="activeid2" data-toggle="tab">2</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#tab3" id="activeid" data-toggle="tab">3</a></li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane p-t-20 p-b-20 active show" id="tab1">
                                        <div class="row">
                                            <div class="col m-b-60 ">
                                                <div class="option-box-column">
                                                    <input id="radio-column-1" name="column-radio" type="radio">
                                                    <label for="radio-column-1">
                                                        <span class="radio-content ">
                                                            <span class="p-all-15 d-block">
                                                                <span class="m-b-20">
                                                                    <img src="assets/img/doc.png" alt="Document Orders" class="docclass">
                                                                </span>
                                                                <span class="list-group">
                                                                    <span class="list-group-item">Below 2 Kg</span>
                                                                </span>
                                                            </span>
                                                            <span class="radio-highlight d-block">
                                                                <ul class="nav nav-pills nav-justified">
                                                                    <li class="nav-item">
                                                                        <a class="nav-link" href="#tab3" id="tmoveid" data-toggle="tab">Documents</a>
                                                                    </li>
                                                                </ul>
                                                            </span>
                                                        </span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col m-b-60">
                                                <div class="option-box-column">
                                                    <input id="radio-column-2" name="column-radio" type="radio">
                                                    <label for="radio-column-2" style="width: 250%;">
                                                        <span class="radio-content ">
                                                            <span class="p-all-15 d-block">
                                                                <span class="m-b-20">
                                                                    <img src="assets/img/doc.png" alt="Cargo Orders" class="cargoclass">
                                                                </span>
                                                                <span class="list-group">
                                                                    <span class="list-group-item">Above 2 Kg</span>
                                                                </span>
                                                            </span>
                                                            <span class="radio-highlight d-block">
                                                            <ul class="nav nav-pills nav-justified">
                                                                <li class="nav-item"><a class="nav-link" href="#tab2" id="cargoid" data-toggle="tab">Cargo</a></li>
                                                            </ul>
                                                            </span>
                                                        </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane p-t-20 p-b-20" id="tab2">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="card m-b-30 border">
                                                    <div class="card-header bg-dark text-white">
                                                        <h5 class="m-b-0">
                                                            Order Information
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            <label>Reference #</label>
                                                            <input type="text" name="name" required="" class="form-control" placeholder="Refrence Id" value="">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Booking Date</label>
                                                            <input type="text" class="js-datepicker form-control" placeholder="Select a Date">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Requested Pickup Date</label>
                                                            <input type="text" class="js-datepicker form-control" placeholder="Select a Date">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Choose Pickup Point</label>
                                                            <select class="form-control js-select2" style="width: 100% !important;" name="warehouse">
                                                                <option value="">Select Pickup Point</option>
                                                                <option value=""></option>
                                                            </select>    
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Payment Mode</label>
                                                            <input type="text" name="name" required="" class="form-control" placeholder="Booking Mode" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="card m-b-10 border">
                                                    <div class="card-header bg-dark text-white">
                                                        <h5 class="m-b-0">
                                                            Shipments Information
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            <label>Total MPS*</label>
                                                            <input type="text" name="name" required="" class="form-control" placeholder="Total of MPS" value="">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Invoice value *</label>
                                                            <div class="input-group input-group-flush mb-3">
                                                                <input type="text" class="form-control form-control-prepended" placeholder="Enter Invoice Value">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">
                                                                        <span class="mdi mdi-currency-inr"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Total Invoices *</label>
                                                            <div class="input-group input-group-flush mb-3">
                                                                <input type="text" class="form-control form-control-prepended" placeholder="Enter Total Invoice">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">
                                                                        <span class="mdi mdi-currency-inr"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card m-b-30 border">
                                                    <div class="card-header bg-dark text-white">
                                                        <h5 class="m-b-0">
                                                            Value Added Services
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            <label>Appointment Delivery Date</label>
                                                            <input type="text" class="js-datepicker form-control" placeholder="Select a Date">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table invoice-detail-table create-invoice com-create-sales-table product_det_table">
                                                    <thead>
                                                        <tr>
                                                            <th class="bg-info text-white">SKU</th>
                                                            <th class="bg-info text-white">HSN Code</th>
                                                            <th class="bg-info text-white">Weight(KG)</th>
                                                            <th class="bg-info text-white">Length(cm)</th>
                                                            <th class="bg-info text-white">Width(cm)</th>
                                                            <th class="bg-info text-white">Height(cm)</th>
                                                            <th class="bg-info text-white">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="field_wrapper" class="product_table_tbody">
                                                        <?php
                                                        $k = 0;
                                                        if (!empty($product)) {

                                                            foreach ($product as $details) {
                                                                $details = (object) $details;
                                                        ?>
                                                                <tr id="customerfield<?php echo $k; ?>">
                                                                    <td>
                                                                        <input type="text" id="sku_ids<?php echo $k; ?>" name="products[<?= $k; ?>][product_name]" required="" class="form-control" value="<?= set_value('product_name', !empty($details->product_name) ? $details->product_name : 'SKU-1') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="perproduct_ids<?php echo $k; ?>" name="products[<?= $k; ?>][product_name]" required="" class="form-control" placeholder="HSN Code" value="<?= set_value('product_name', !empty($details->product_name) ? $details->product_name : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="basic_unit<?php echo $k; ?>" name="products[<?= $k; ?>][product_qty]" required="" class="form-control" placeholder="Total Weight (Kg)" value="<?= set_value('product_qty', !empty($details->product_qty) ? $details->product_qty : '1') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="productrate<?php echo $k; ?>" name="products[<?= $k; ?>][product_price]" required="" class="form-control" placeholder="Length (CM)" value="<?= set_value('product_price', !empty($details->product_price) ? $details->product_price : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="productsku<?php echo $k; ?>" name="products[<?= $k; ?>][product_sku]" class="form-control" placeholder="Width (CM)" value="<?= set_value('product_sku', !empty($details->product_sku) ? $details->product_sku : '') ?>">
                                                                    </td>
                                                                    <?php if ($k == 0) { ?>
                                                                        <td>
                                                                            <a class="btn btn-primary btn-sm" id="addmorefields" href="javascript:void(0);" title="Product"><i class="mdi mdi-plus-one"></i></a>
                                                                        </td>
                                                                    <?php } else { ?>
                                                                        <td>
                                                                            <a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removediv('<?php echo $k; ?>');" title="Remove Field"><i class="mdi mdi-minus-circle-outline"></i></a>
                                                                        </td>
                                                                    <?php } ?>
                                                                </tr>
                                                            <?php
                                                                $k++;
                                                            }
                                                        } else {
                                                            ?>
                                                            <tr id="customerfield0">
                                                                <td>
                                                                    <input type="text" id="sku_ids<?php echo $k; ?>" disabled name="products[<?= $k; ?>][product_name]" required="" class="form-control" value="<?= set_value('product_name', !empty($details->product_name) ? $details->product_name : 'SKU-1') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="perproduct_ids0" name="products[<?= $k; ?>][product_name]" required="" class="form-control" placeholder="HSN Code" value="<?= set_value("products[{$k}][product_name]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="products[<?= $k; ?>][product_qty]" id="basic_unit0" class="form-control" required="" placeholder="Total Weight (Kg)" value="<?= set_value("products[{$k}][product_qty]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="productrate0" name="products[<?= $k; ?>][product_price]" required="" class="form-control" placeholder="Length (CM)" value="<?= set_value("products[{$k}][product_price]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="productsku0" name="products[<?= $k; ?>][product_sku]" class="form-control" placeholder="Width (CM)" value="<?= set_value("products[{$k}][product_sku]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="perproduct_ids0" name="products[<?= $k; ?>][product_name]" required="" class="form-control" placeholder="HEIGHT (CM)" value="<?= set_value("products[{$k}][product_name]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <a class="btn btn-primary btn-sm" id="addmorefields" href="javascript:void(0);" title="Product"><i class="mdi mdi-plus-one"></i></a>
                                                                </td>
                                                            </tr>
                                                        <?php
                                                            $k++;
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="table-responsive">
                                                <table class="table invoice-detail-table create-invoice com-create-sales-table product_det_table">
                                                    <thead>
                                                        <tr>
                                                            <th class="bg-info text-white">Invoice Number</th>
                                                            <th class="bg-info text-white">Invoice Value(RS)</th>
                                                            <th class="bg-info text-white">EWB#1</th>
                                                            <th class="bg-info text-white">EWB Expiary</th>
                                                            <th class="bg-info text-white">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="field_wrapper" class="product_table_tbody">
                                                        <?php
                                                        $k = 0;
                                                        if (!empty($product)) {

                                                            foreach ($product as $details) {
                                                                $details = (object) $details;
                                                        ?>
                                                                <tr id="customerfield<?php echo $k; ?>">
                                                                    <td>
                                                                        <input type="text" id="perproduct_ids<?php echo $k; ?>" name="products[<?= $k; ?>][product_name]" required="" class="form-control" placeholder="HSN Code" value="<?= set_value('product_name', !empty($details->product_name) ? $details->product_name : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="basic_unit<?php echo $k; ?>" name="products[<?= $k; ?>][product_qty]" required="" class="form-control" placeholder="Total Weight (Kg)" value="<?= set_value('product_qty', !empty($details->product_qty) ? $details->product_qty : '1') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="productrate<?php echo $k; ?>" name="products[<?= $k; ?>][product_price]" required="" class="form-control" placeholder="Length (CM)" value="<?= set_value('product_price', !empty($details->product_price) ? $details->product_price : '') ?>">
                                                                    </td>
                                                                    <?php if ($k == 0) { ?>
                                                                        <td>
                                                                            <a class="btn btn-primary btn-sm" id="addmorefields" href="javascript:void(0);" title="Product"><i class="mdi mdi-plus-one"></i></a>
                                                                        </td>
                                                                    <?php } else { ?>
                                                                        <td>
                                                                            <a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removediv('<?php echo $k; ?>');" title="Remove Field"><i class="mdi mdi-minus-circle-outline"></i></a>
                                                                        </td>
                                                                    <?php } ?>
                                                                </tr>
                                                            <?php
                                                                $k++;
                                                            }
                                                        } else {
                                                            ?>
                                                            <tr id="customerfield0">
                                                                <td>
                                                                    <input type="text" id="perproduct_ids0" name="products[<?= $k; ?>][product_name]" required="" class="form-control" placeholder="HSN Code" value="<?= set_value("products[{$k}][product_name]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="products[<?= $k; ?>][product_qty]" id="basic_unit0" class="form-control" required="" placeholder="Total Weight (Kg)" value="<?= set_value("products[{$k}][product_qty]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="productrate0" name="products[<?= $k; ?>][product_price]" required="" class="form-control" placeholder="Length (CM)" value="<?= set_value("products[{$k}][product_price]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="perproduct_ids0" name="products[<?= $k; ?>][product_name]" required="" class="form-control" placeholder="HEIGHT (CM)" value="<?= set_value("products[{$k}][product_name]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <a class="btn btn-primary btn-sm" id="addmorefields" href="javascript:void(0);" title="Product"><i class="mdi mdi-plus-one"></i></a>
                                                                </td>
                                                            </tr>
                                                        <?php
                                                            $k++;
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <ul class="nav nav-pills center-content-between wizard m-b-30 float-right">
                                            <li class="nav-item previous">
                                            <a class="btn btn-sm m-b-15 ml-2 mr-2 btn-dark" href="#">Back</a>
                                            </li>
                                            <li class="nav-item next">
                                            <a class="btn btn-sm m-b-15 ml-2 mr-2 btn-success" href="#!">Next</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="tab-pane p-t-20 p-b-20" id="tab3">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="card m-b-30 border">
                                                    <div class="card-header bg-dark text-white">
                                                        <h5 class="m-b-0">
                                                            Consignee Information
                                                        </h5>
                                                    </div>
                                                    <div class="card-body ">
                                                        <div class="form-group">
                                                            <label>Customer Name</label>
                                                            <input type="text" name="name" required="" class="form-control" placeholder="Customer Name" value="" />
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-12">
                                                                <label>Address</label>
                                                                <textarea class="form-control" required="" name="address_1" placeholder="Shipping Address"></textarea>
                                                            </div>
                                                        
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>City</label>
                                                                <input type="text" name="city" required="" class="form-control" placeholder="City" value="" />
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>State</label>
                                                                <input type="text" name="state" required="" class="form-control" placeholder="State" value="" />
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>Pin Code</label>
                                                                <input type="text" name="pincode" required="" class="form-control" placeholder="Pin Code" value="" />
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>Phone</label>
                                                                <input type="text" name="phone" required="" class="form-control" placeholder="Phone" value="" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="card m-b-30 border">
                                                    <div class="card-header bg-dark text-white">
                                                        <h5 class="m-b-0">
                                                            Sender Information
                                                        </h5>
                                                    </div>
                                                    <div class="card-body ">
                                                        <div class="form-group">
                                                            <label>Customer Name</label>
                                                            <input type="text" name="name" required="" class="form-control" placeholder="Customer Name" value="" />
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="input-group input-group-flush mb-3">
                                                                <input type="text" class="form-control form-control-prepended" placeholder="Mobile Number">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">
                                                                        <span class="mdi mdi-phone">+91</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <ul class="nav nav-pills center-content-between wizard m-b-30 float-right">
                                            <li class="nav-item previous">
                                            <button input="submit" name="createorder" class="btn btn-sm m-b-15 ml-2 mr-2 btn-success">Create Order</button>
                                            </li>
                                            <li class="nav-item next">
                                            <a class="btn btn-sm m-b-15 ml-2 mr-2 btn-danger" href="">Cancel</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>