
<div class="row">
    <div class="col-md-12 m-b-40">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> <?= ($order_type == 'cargo') ? "Cargo Orders" : "Orders"; ?>
                        </h4>
                    </div>
                    
                </div>
            </div>

            <?php
            $row_cls_width_style = 'style="max-width: 25%;"';
            ?>

            
                <div class="card-body">
                    
                    <div class="table-responsive">
                        <table class="table m-t-50">
                            <thead>
                                <tr>                                    
                                    <th class="text-left">Box Name</th>
                                    <th class="text-left">HSN Code</th>
                                    <th class="text-left">MPS No</th>
                                    <th class="text-left">LBH Unit</th>
                                    <th class="text-left">Length</th>
                                    <th class="text-left">Breadth</th>
                                    <th class="text-left">Height</th>
                                    <th class="text-left">Weight Unit</th>
                                    <th class="text-left">Weight</th>
                                    <th class="text-left">Tax</th>
                                    <th class="text-left">Price</th>
                            
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $k = 0;
                                if($order_type && in_array($order_type, array('cargo')) && $cargo_sellers) {
                                    foreach ($products as $details) {
                                        if(strtolower($details->product_lbh_unit) == 'inch') {
                                            $details->product_length = ceil($details->product_length/2.54);
                                            $details->product_breadth = ceil($details->product_breadth/2.54);
                                            $details->product_height = ceil($details->product_height/2.54);
                                        }

                                        if(strtolower($details->product_weight_unit) == 'kg') {
                                            $details->product_weight = round(($details->product_weight/1000), 2);
                                        }
                                        ?>
                                    <tr>
                                        <td class="text-left"><?php echo $details->product_sku ; ?></td>
                                        <td class="text-left"><?php echo $details->product_hsn_code; ?></td>
                                        <td class="text-left">
                                            <?php if(!empty($details->awb_number)) {
                                                $mpsArr = explode(",", $details->awb_number);
                                                foreach($mpsArr as $mps) {
                                            ?>
                                            <!-- <div><a class="text-info" href="shipping/tracking/<?= $mps; ?>" target="blank"><?= $mps; ?></a></div> -->
                                            <div><?= $mps; ?></div>
                                            <?php } } ?>
                                        </td>
                                        <td class="text-left"><?php echo $details->product_lbh_unit; ?></td>
                                        <td class="text-left"><?php echo $details->product_length; ?></td>
                                        <td class="text-left"><?php echo $details->product_breadth; ?></td>
                                        <td class="text-left"><?php echo $details->product_height; ?></td>
                                        <td class="text-left"><?php echo $details->product_weight_unit; ?></td>
                                        <td class="text-left"><?php echo $details->product_weight; ?></td>
                                        <td class="text-left"><?php echo $details->product_tax_per; ?></td>
                                        <td class="text-left"><?php echo $details->product_price; ?></td>
                                        <!-- <td class="text-right"><?php echo $details->product_qty; ?></td> -->
                                        <!-- <td class="text-right"></td> -->
                                    </tr>
                                <?php
                                    $k++;
                                    }
                                 ?>                                
                                
                                <?php } 
                                else{?>
                                    <td colspan="9" class="text-center">No data Found</td>                              
                               <?php } ?>                               
                            </tbody>
                        </table>
                    </div>
                    
                </div>
           
        </div>
    </div>
</div>
<div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" id="fulfillment_info">

        </div>
    </div>
</div>