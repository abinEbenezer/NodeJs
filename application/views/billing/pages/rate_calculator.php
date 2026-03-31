<?php
$plan->plan_name = strtolower($plan->plan_name);
?>

<div class="row">
    <div class="col-sm-6">
        <div class="card border">
            <div class="card-body">
                <form id="pricing_calculator_form" method="post" action="<?= base_url('billing/calculate_b2c_pricing'); ?>">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h5 class="m-b-0" style="text-align:center;">
                                B2C Calculator
                            </h5>
                            <input type="hidden" name="order_type_user" class="form-control" value="ecom">
                        </div>
                    </div>
                    <div class="row m-t-20">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Origin Pincode</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="mdi mdi-map-marker"></i></div>
                                    </div>
                                    <input type="text" name="origin" class="form-control" required="" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Destination Pincode</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="mdi mdi-map-marker"></i></div>
                                    </div>
                                    <input type="text" name="destination" class="form-control" required="" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Weight (KG)</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">Kg</div>
                                    </div>
                                    <input type="text" name="weight" class="form-control" required="" value="0.5" placeholder="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>L(cm)</label>
                                <input type="text" name="length" class="form-control" required="" value="10" placeholder="cm">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>H(cm)</label>
                                <input type="text" name="height" class="form-control" required="" value="10" placeholder="cm">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>B(cm)</label>
                                <input type="text" name="breadth" class="form-control" required="" value="10" placeholder="cm">
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Order Value</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">&#8377;</div>
                                    </div>
                                    <input type="text" name="cod_amount" class="form-control" placeholder="e.g 1000">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Order type</label>
                                <select required="" name="cod" class="form-control">
                                    <option value="no">Prepaid</option>
                                    <option value="yes">Cod</option>
                                </select>
                            </div>
                        </div>

                    </div>


                    <div class="col-sm-12 text-center">
                        <button type="submit" style="margin-top: 8px;margin-left: 15px;" name="submit" class="btn btn-primary"><i class="mdi mdi-calculator"></i> Calculate</button>
                    </div>



                    <div class="table-responsive m-t-30">
                        <table class="table table-bordered table-sm text-left  table-hover " id="calculated_price" style="display:none;">
                            <thead>
                                <tr>
                                    <th style="text-align: center">S.No</th>
                                    <th style="text-align: center">Provider</th>
                                    <th style="text-align: center">Courier Charges</th>
                                    <th style="text-align: center">COD Charges</th>
                                    <th style="text-align: center">Total Charges</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="card border">
            <div class="card-body">
                <form id="pricing_calculator_form_b2b" method="post" action="<?= base_url('billing/calculate_b2c_pricing'); ?>">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h5 class="m-b-0" style="text-align:center;">
                                B2B Calculator
                            </h5>
                        </div>
                        <input type="hidden" name="order_type_user" class="form-control" value="cargo">
                    </div>
                    <div class="row m-t-20">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Origin Pincode</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="mdi mdi-map-marker"></i></div>
                                    </div>
                                    <input type="text" name="origin" class="form-control" required="" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Destination Pincode</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="mdi mdi-map-marker"></i></div>
                                    </div>
                                    <input type="text" name="destination" class="form-control" required="" placeholder="">
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Total Weight</label>
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">Kg</div>
                                    </div>
                                    <input type="text" name="weight" class="form-control" value="0.5" placeholder="">
                                </div>
                            </div>
                        </div>


                    </div>

                    <div class="kanban-list row">

                        <div class=" col-sm-2">
                            <div class="form-group">
                                <label>No of boxes</label>
                                <div class="input-group mb-2">

                                    <input type="text" name="no_of_boxes[]" class="form-control no_box1" value="1" required="" placeholder="">
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>L(cm)</label>
                                <input type="text" name="length[]" class="form-control length1" required="" value="10" placeholder="cm">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>H(cm)</label>
                                <input type="text" name="height[]" class="form-control height1" required="" value="10" placeholder="cm">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>B(cm)</label>
                                <input type="text" name="breadth[]" class="form-control breadth1" required="" value="10" placeholder="cm">
                            </div>
                        </div>


                        <div class="col-sm-1">
                            <div class="form-group">
                                <br>
                                <a class="btn btn-primary btn-sm addmorefields" id="addmorefields" href="javascript:void(0);" title="Product"><i class="mdi mdi-plus-one"></i></a>

                            </div>



                        </div>
                        <div class="col-sm-12">
                            <div class="row kanban-list-wrapper">

                            </div>
                        </div>


                        <div class="col-sm-12 text-center">
                            <button type="submit" style="margin-top: 8px;margin-left: 15px;" name="submit" class="btn btn-primary"><i class="mdi mdi-calculator"></i> Calculate</button>
                        </div>




                        <div class="table-responsive m-t-30">
                            <table class="table table-bordered table-sm text-left  table-hover " id="calculated_price_b2b" style="display:none;">
                                <thead>
                                    <tr>

                                        <th style="text-align: center">Provider</th>
                                        <th>Courier Charges (Bifurcation)</th>

                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                </form>

            </div>
        </div>
    </div>
    <div class="col-sm-12 p-all-15 border-top m-t-15" style="display:none">
        <div class="col-sm-8">
            <p><b>Terms & Conditions:</b></p>
            <ul style="text-align:justify;">
                <li>Above prices are inclusive of GST.</li>
                <li>Chargeable Weight will be Physical / Dead Weight or Volumetric Weight whichever is Higher.</li>
                <li>COD Charges will be fixed COD charge or COD % of the order value whichever is Higher.</li>
                <li>Volumetric Weight (Kilogram) calculation as per IATA - Length (cm) x Breadth (cm) x Height (cm) / 5000</li>
                <li>Other Charges like Octroi charges, state entry tax and fees, address correction charges if applicable shall be charged extra.</li>
                <li>RTO (return to origin) shipment will be charged separately from the forward delivery rate, which will be same as Forward Rates.</li>
                <li>For any queries a ticket has to be raised on : wallet@xpressbees.com</li>
                <li>The maximum liability if any is limited to Rs. 1000/- in event of a claim by the Merchant, provided such claim is raised by the Merchant within one (1) month from the date of such damage or loss or theft.</li>
                <li>The Merchant shall not book / handover or allows to be handed over any Product which is banned, restricted, illegal, prohibited, stolen, infringing of any third-party rights, liquid materials, hazardous or dangerous or in breach of any law or regulation in force in India for the purpose of the logistics or delivery services</li>
                <li>Other terms and conditions will be applicable as defined in the agreement.</li>
            </ul>
        </div>
    </div>
</div>

<script>
    var x = 1;
    $(document).on("click", ".addmorefields", function(e) {
        e.preventDefault();
        var no_box = $(".no_box1").val();
        var length1 = $(".length1").val();
        var height1 = $(".height1").val();
        var breadth1 = $(".breadth1").val();
        $(this).parents('.kanban-list').find(".kanban-list-wrapper").append('<div class="kanban-item-create reomve_dice' + x + '" col-sm-12"><div class="row"><div class=" col-sm-2"><div class="form-group"> <label>No of boxes</label> <div class="input-group mb-2"> <input type="text" name="no_of_boxes[]" class="form-control no_of_boxes' + x + '" value="' + no_box + '" required="" placeholder=""> </div>  </div></div>  <div class="col-sm-2">  <div class="form-group">  <label>L(cm)</label> <input type="text"  name="length[]" class="form-control lengths' + x + '" required="" value="' + length1 + '" placeholder="cm">  </div>   </div>  <div class="col-sm-2"> <div class="form-group"> <label>H(cm)</label> <input type="text" name="height[]" class="form-control heights' + x + '" required="" value="' + height1 + '" placeholder="cm">  </div> </div> <div class="col-sm-2"> <div class="form-group">  <label>B(cm)</label>   <input type="text" name="breadth[] "class="form-control breadths' + x + '" required="" value="' + breadth1 + '" placeholder="cm">\
 </div> </div><div class=" col-sm-2"><div class="form-group"> <br> <a href="javascript:void(0);" class="btn btn-danger btn-sm" id="remove_button" href="javascript:void(0);" onclick="removediv(' + x + ');"  title="Remove Field" ><i class="mdi mdi-minus-circle-outline"></i></a> </div></div></div></div>');
        x++;
    });

    function removediv(id) {
        $(".lengths" + id).val('');
        $(".heights" + id).val('');
        $(".no_of_boxes" + id).val('');
        $(".breadths" + id).val('');
        $(".reomve_dice" + id).css("display", "none");
    }
</script>