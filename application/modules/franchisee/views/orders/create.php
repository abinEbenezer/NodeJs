<style>
    #btn1 {
        margin-top: 32px;
        height: 30px;
        width: 30px;
        border-radius: 50%;
        border: 1px solid #116bf2;
        background-color: #116bf2;
        color: #fff;

    }

    .option-box-column label {
        width: 150%;
    }

    .docclass {
        display: block;
        margin-left: auto;
        margin-right: auto;
        width: 40%;
    }

    .doccss {
        display: block;
        padding: 15px;
        transition: all ease .2s;
        color: #12263f;
        border-bottom-right-radius: .25rem;
        border-bottom-left-radius: .25rem;
        background-color: #e3ebf6;
        text-align: center;
    }

    .cargoclass {
        height: 100px;
        margin-bottom: 15px;
    }

    .input-group-text {
        background-color: #dce4ec !important;
    }

    .card {
        box-shadow: none;
    }

    .card:hover {
        box-shadow: none;
    }

    .card-header {
        padding: 10px;
    }

    .table tfoot th,
    .table thead th {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: unset;
        text-transform: initial;
        color: #95aac9;
        border-bottom-width: 1px;
        background-color: #f9fbfd;
        text-align: center;
    }

    .text_size {
        font-size: 12px;
    }

    /* .input-group>.form-control {
        flex: none;
        width: 15%;
        margin-left: auto;
        margin-right: auto;
        border-radius: 5px !important;
    } */
</style>
<section class="admin-content">
    <div class="container-fuild">
        <div class="row m-h-100 align-items-center justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-lg">
                    <div class="p-all-25">
                        <form id="commentForm" method="get" action="forms-wizard.html" class="form-horizontal">
                            <div id="rootwizard">
                                <!--<ul class="nav nav-pills nav-justified">
                                    <li class="nav-item"><a class="nav-link active show" href="#tab1" id="tab1id" data-toggle="tab">1</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#tab2" id="activeid2" data-toggle="tab">2</a></li>
                                    <li class="nav-item"><a class="nav-link" href="#tab3" id="activeid" data-toggle="tab">3</a></li>
                                </ul>-->
                                <div class="tab-content">
                                    <div class="tab-pane p-t-20 p-b-20 active show" id="tab_values">
                                        <div class="row">
                                            <div class="col m-b-60">
                                                <a href="javascript:;" id="docform">
                                                    <div class="option-box-column" style="width: 100%;border: 1px solid #ccc;border-radius: 5px;">
                                                        <img src="assets/img/doc.png" alt="Document Orders" class="docclass m-t-10 m-b-10">
                                                        <!-- <span class="list-group">
                                                            <span class="list-group-item" style="text-align: center;margin: 20px;">Below 2 Kg</span>
                                                        </span> -->
                                                        <span class="doccss">Documents</span>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col m-b-60">
                                                <a href="franchisee/orders/create_cargo" id="cargoform">
                                                    <div class="option-box-column" style="width: 100%;border: 1px solid #ccc;border-radius: 5px;">
                                                        <img src="assets/img/doc.png" alt="Document Orders" class="docclass m-t-10 m-b-10">
                                                        <!-- <span class="list-group">
                                                            <span class="list-group-item" style="text-align: center;margin: 20px;">Above 2 Kg</span>
                                                        </span> -->
                                                        <span class="doccss">
                                                            Cargo
                                                        </span>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane p-t-20 p-b-20" id="document_form_div" style="display:none;">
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

                                    <div class="tab-pane p-t-20 p-b-20" id="cargo_form_div" style="display:none;">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="card m-b-30 border">
                                                    <div class="card-header bg-dark text-white">
                                                        <h5 class="m-b-0">
                                                            Seller Information
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>Seller Name</label>
                                                                <input type="text" name="sellername" required="" class="form-control" placeholder="Enter Seller Name" value="">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>Company Name</label>
                                                                <input type="text" name="sellercompany" required="" class="form-control" placeholder="Enter seller Company" value="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Seller Address</label>
                                                            <textarea name="selleradd" class="form-control" placeholder="Enter Seller Address"></textarea>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>Phone</label>
                                                                <input type="text" name="sellerphone" required="" class="form-control" placeholder="Enter Seller Phone" value="">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>Email (Optional)</label>
                                                                <input type="text" name="selleremail" required="" class="form-control" placeholder="Enter seller Email" value="">
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>City</label>
                                                                <input type="text" name="sellercity" required="" class="form-control" placeholder="Enter seller City" value="">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>State</label>
                                                                <input type="text" name="sellercity" required="" class="form-control" placeholder="Enter seller City" value="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Pincode</label>
                                                            <input type="text" name="sellercity" required="" class="form-control" placeholder="Enter seller City" value="">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>GST Number</label>
                                                            <input type="text" name="sellergst" required="" class="form-control" placeholder="Enter GST Number" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="card m-b-30 border">
                                                    <div class="card-header bg-dark text-white" style="background: #4c66fb !important;">
                                                        <h5 class="m-b-0">
                                                            Consignee Information
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>Consignee Name</label>
                                                                <input type="text" name="consigneename" required="" class="form-control" placeholder="Enter Consignee Name" value="">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>Company Name</label>
                                                                <input type="text" name="consigneecompany" required="" class="form-control" placeholder="Enter Consignee Company" value="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Consignee Address</label>
                                                            <textarea name="consigneeadd" class="form-control" placeholder="Enter Seller Address"></textarea>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>Phone</label>
                                                                <input type="text" name="consigneephone" required="" class="form-control" placeholder="Enter Consignee Phone" value="">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>Email (Optional)</label>
                                                                <input type="text" name="consigneeemail" required="" class="form-control" placeholder="Enter Consignee Email" value="">
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-sm-6">
                                                                <label>City</label>
                                                                <input type="text" name="consigneecity" required="" class="form-control" placeholder="Enter Consignee City" value="">
                                                            </div>
                                                            <div class="form-group col-sm-6">
                                                                <label>State</label>
                                                                <input type="text" name="consigneecity" required="" class="form-control" placeholder="Enter Consignee State" value="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Pincode</label>
                                                            <input type="text" name="consigneecity" required="" class="form-control" placeholder="Enter Consignee Pincode" value="">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>GST Number</label>
                                                            <input type="text" name="consigneegst" required="" class="form-control" placeholder="Enter GST Number" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table invoice-detail-table create-invoice com-create-sales-table product_det_table">
                                                    <thead>
                                                        <tr>
                                                            <th class="bg-info text-white">SKU 1</th>
                                                            <th class="bg-info text-white">HSN Code</th>
                                                            <th class="bg-info text-white">Dimension(cm)</th>
                                                            <th class="bg-info text-white">Weight(G)</th>
                                                            <th class="bg-info text-white">Invoice Value</th>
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
                                                                        <input type="text" id="sku_ids<?php echo $k; ?>" name="products[<?= $k; ?>][sku_ids]" required="" class="form-control text_size" placeholder="SKU-1" value="<?= set_value('sku_ids', !empty($details->sku_ids) ? $details->sku_ids : 'SKU-1') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="hsn_code<?php echo $k; ?>" name="products[<?= $k; ?>][hsn_code]" required="" class="form-control text_size" placeholder="HSN Code" value="<?= set_value('hsn_code', !empty($details->hsn_code) ? $details->hsn_code : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <div class="input-group">
                                                                            <input type="text" id="lenght<?php echo $k; ?>" name="products[<?= $k; ?>][lenght]" required="" class="form-control text_size" placeholder="L" value="<?= set_value('lenght', !empty($details->lenght) ? $details->lenght : '') ?>">
                                                                            <input type="text" id="breadth<?php echo $k; ?>" name="products[<?= $k; ?>][breadth]" required="" class="form-control text_size" placeholder="B" value="<?= set_value('breadth', !empty($details->breadth) ? $details->breadth : '') ?>">
                                                                            <input type="text" id="height<?php echo $k; ?>" name="products[<?= $k; ?>][height]" required="" class="form-control text_size" placeholder="h" value="<?= set_value('height', !empty($details->height) ? $details->height : '') ?>">
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="weight<?php echo $k; ?>" name="products[<?= $k; ?>][weight]" required="" class="form-control text_size" placeholder="weight(G)" value="<?= set_value('weight', !empty($details->weight) ? $details->weight : '') ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" id="invoicevalue<?php echo $k; ?>" name="products[<?= $k; ?>][invoicevalue]" required="" class="form-control text_size" placeholder="Invoice Value" value="<?= set_value('invoicevalue', !empty($details->invoicevalue) ? $details->invoicevalue : '') ?>">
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
                                                                    <input type="text" id="sku_ids<?php echo $k; ?>" name="products[<?= $k; ?>][sku_ids]" required="" class="form-control text_size" value="<?= set_value('sku_ids', !empty($details->sku_ids) ? $details->sku_ids : 'SKU-1') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="hsn_code0" name="products[<?= $k; ?>][hsn_code]" required="" class="form-control text_size" placeholder="HSN Code" value="<?= set_value("products[{$k}][hsn_code]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <div class="input-group">
                                                                        <input type="text" id="lenght0" name="products[<?= $k; ?>][lenght]" class="form-control text_size" required="" placeholder="L" value="<?= set_value("products[{$k}][lenght]", '') ?>">
                                                                        <input type="text" id="breadth0" name="products[<?= $k; ?>][breadth]" required="" class="form-control text_size" placeholder="B" value="<?= set_value("products[{$k}][breadth]", '') ?>">
                                                                        <input type="text" id="height0" name="products[<?= $k; ?>][height]" class="form-control text_size" placeholder="H" value="<?= set_value("products[{$k}][height]", '') ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="weight0" name="products[<?= $k; ?>][weight]" required="" class="form-control text_size" placeholder="Weight(G)" value="<?= set_value("products[{$k}][weight]", '') ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" id="invoicevalue0" name="products[<?= $k; ?>][invoicevalue]" required="" class="form-control text_size" placeholder="Invoice Value" value="<?= set_value("products[{$k}][invoicevalue]", '') ?>">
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
                                        <div class="form-group text-right">
                                            <a class="btn btn-dark" href="javascript:void(0);" id="previoussection">Back</a>
                                            <button type="submit" class="btn btn-success" id="couriernext">Next</button>
                                        </div>
                                    </div>

                                    <!--Courier Section-->
                                    <div class="tab-pane p-t-20 p-b-20" id="courier_section" style="display:none;">
                                        <div class="card-header">
                                            <h5 class="m-b-0">
                                                Ship Your Package Now
                                            </h5>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="alert alert-success  fade show" role="alert">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" required="" id="customRadioautoship" name="courier_id" class="custom-control-input" value="autoship">
                                                        <label class="custom-control-label" for="customRadioautoship"><i class="mdi mdi-flash"></i> Autoship </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="alert alert-success  fade show" role="alert">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" required="" id="customRadio1" name="courier_id" class="custom-control-input" value="1">
                                                        <label class="custom-control-label" for="customRadio1">Delhivery Air (₹79.89) </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="alert alert-success  fade show" role="alert">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" required="" id="customRadio6" name="courier_id" class="custom-control-input" value="6">
                                                        <label class="custom-control-label" for="customRadio6">Delhivery Surface (₹75.52) </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="alert alert-success  fade show" role="alert">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" required="" id="customRadio13" name="courier_id" class="custom-control-input" value="13">
                                                        <label class="custom-control-label" for="customRadio13">Delhivery Surface 10 K.G (₹379.96) </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="alert alert-success  fade show" role="alert">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" required="" id="customRadio7" name="courier_id" class="custom-control-input" value="7">
                                                        <label class="custom-control-label" for="customRadio7">Delhivery Surface 2 K.G (₹136.88) </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="alert alert-success  fade show" role="alert">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" required="" id="customRadio11" name="courier_id" class="custom-control-input" value="11">
                                                        <label class="custom-control-label" for="customRadio11">Delhivery Surface 5 K.G (₹241.9) </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group text-right">
                                            <a class="btn btn-dark" href="javascript:void(0);" id="previoussection_2">Back</a>
                                            <button type="submit" class="btn btn-primary">Ship</button>
                                            <a class="btn btn-secondary" href="<?php echo base_url(); ?>franchise">Close</a>
                                        </div>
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
<script src="https://code.jquery.com/jquery-1.4.2.min.js" integrity="sha256-4joqTi18K0Hrzdj/wGed9xQOt/UuHuur+CeogYJkPFk=" crossorigin="anonymous"></script>
<script>
    jQuery(document).ready(function() {
        jQuery('#docform').live('click', function(event) {
            // jQuery('#document_form_div').toggle('show');
            // jQuery('#tab_values').toggle('hide');
        });
        jQuery('#cargoform').live('click', function(event) {
            jQuery('#cargo_form_div').toggle('show');
            jQuery('#tab_values').toggle('hide');
        });

        jQuery('#couriernext').live('click', function(event) {
            jQuery('#courier_section').toggle('show');
            jQuery('#cargo_form_div').toggle('hide');
        });
        jQuery('#previoussection').live('click', function(event) {
            jQuery('#tab_values').toggle('show');
            jQuery('#cargo_form_div').toggle('hide');
        });
        jQuery('#previoussection_2').live('click', function(event) {
            //jQuery('#tab_values').toggle('show');
            jQuery('#courier_section').toggle('hide');
            jQuery('#cargo_form_div').toggle('show');
        });
    });
</script>


<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.5/jquery.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        var addButton = $('#addmorefields');
        var wrapper = $('#field_wrapper');
        var x = <?= $k; ?>;
        $(addButton).click(function() {
            var fieldHTML = '<tr id="customerfield' + x + '">\
<td>\
<input type="text" id="sku_ids' + x + '" name="products[' + x + '][sku_ids]" required="" class="form-control text_size" placeholder="SKU 2">\
</td>\
<td>\
<input type="text" id="hsn_code' + x + '" name="products[' + x + '][hsn_code]" required="" class="form-control text_size"   placeholder="HSN Code">\
</td>\
<td>\
<div class="input-group">\
<input type="text" id="lenght' + x + '" name="products[' + x + '][lenght]" required="" class="form-control text_size" placeholder="L">\
<input type="text" id="breadth' + x + '" name="products[' + x + '][breadth]" required="" class="form-control text_size" placeholder="B">\
<input type="text" id="height' + x + '" name="products[' + x + '][height]" required="" class="form-control text_size" placeholder="H">\
</div>\
</td>\
<td>\
<input type="text" id="weight' + x + '" name="products[' + x + '][weight]" required="" class="form-control text_size" placeholder="Weight(G)">\
</td>\
<td>\
<input type="text" id="invoicevalue' + x + '" name="products[' + x + '][invoicevalue]" required="" class="form-control text_size" placeholder="Invoice Value">\
</td>\
<td>\
<a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removediv(' + x + ');"  title="Remove Field" ><i class="mdi mdi-minus-circle-outline"></i></a></td>\
</tr>';
            x++;
            $(wrapper).append(fieldHTML);
            $('.js-example-data-array').select2();
        });
    });

    function removediv(id) {
        var element = document.getElementById("customerfield" + id);
        element.parentNode.removeChild(element);
    }
</script>