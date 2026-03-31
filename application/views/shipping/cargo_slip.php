<html>
    <head>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Sofia">
        <style>
            body {

                padding: 259px;
                margin-top: -230px;
                font-family: "Poppins", sans-serif;
                font-size: 4px;
                background-color: #eee;
            }

            p {
                margin: 0pt;
                line-height: 1.9;
            }

            table.items {
                border: 0.1mm solid #e7e7e7;
            }

            td {
                vertical-align: top;
            }

            .items td {
                border-left: 0.1mm solid #e7e7e7;
                border-right: 0.1mm solid #e7e7e7;
            }

            table thead td {
                text-align: center;
                border: 0.1mm solid #e7e7e7;
            }

            .items td.blanktotal {
                background-color: #EEEEEE;
                border: 0.1mm solid #e7e7e7;
                background-color: #FFFFFF;
                border: 0mm none #e7e7e7;
                border-top: 0.1mm solid #e7e7e7;
                border-right: 0.1mm solid #e7e7e7;
            }

            .items td.totals {
                text-align: right;
                border: 0.1mm solid #e7e7e7;
            }

            .items td.cost {
                text-align: "."center;
            }

            .abc {
                border: 1px solid #eee;
            }

            .vl {
                border-left: 1px solid #9e9292;
                height: 227px;
            }

            .abc {
                background-color: #fff;
                border-radius: 8px;
                height: 1200px;
            }
        </style>
    </head>

    <body>
        <?php foreach ($shipments as $orders) { ?>
        <div class="abc">
            <table width="100%" cellpadding="10">
                <tr>
                    <td width="100%" style="padding: 20px; ">
                        <h3>
                            <center style="font-size:15px;">TAX INVOICE</center>
                        </h3>
                    </td>
                </tr>
            </table>
            <table width="100%" cellpadding="10">
                <tr>
                    <td width="49%">
                        <?php if (!empty($orders->company_details->cmp_logo)) { ?>
                            <img src="<?php echo base_url() . 'assets/seller_company_logo/' . $orders->company_details->cmp_logo; ?>" width="200" height="60" alt="" align="center" border="0">
                        <?php } ?>
                        <h4 style="margin-left: 93px;font-size:16px;">Order Information</h4><br>
                        <p style="margin-top: -19px;line-height:1.7;font-size:14px;"><b>Order Reference :</b> <?= $orders->order->order_id; ?></p><br>
                        <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: -13px;"><b>AWB Number :</b> <?= $orders->shipment_details->awb_number; ?></p>
                    </td>
                    <td width="2%">&nbsp;</td>
                    <td width="49%" style="float:right; text-align:right;">
                        <h4 style="margin-left: 93px;font-size:16px;">Invoice</h4><br>
                        <p style="margin-top: -19px;line-height:1.7;font-size:14px;"><b>Invoice Number :</b> <?= $orders->shipment_details->invoice_number; ?></p><br>
                        <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: -13px;"><b>Invoice Date :</b> <?= date('M d, Y',  $orders->shipment_details->invoice_date) ?></p>
                    </td>
                </tr>
            </table>
            <hr>
            <table width="100%" cellpadding="10">
                <tr>
                    <td width="49%">
                        <h4 style="font-size:16px;padding:5px;">Sold By:</h4> <br>
                        <?php if (!empty($orders->user->company_name)) { ?>
                            <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: 89px;padding:5px;">
                                <?php echo ucwords($orders->user->company_name); ?>
                            </p>
                        <?php } ?>
                        <br>
                        <?php if (!empty($orders->company_details)) { ?>
                            <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: 35px;padding:5px;"><?= ucwords($orders->company_details->cmp_address) ?></p><br>
                            <p style="margin-top: -19px;line-height:2.7;font-size:14px;padding:5px;"><?= ucwords($orders->company_details->cmp_city . ', ' . $orders->company_details->cmp_state) ?></p><br>
                            <p style="margin-top: -19px;line-height:2.7;font-size:14px;padding:5px;"><?= $orders->company_details->cmp_pincode ?></p><br>
                            <?php if (!empty($orders->company_details->cmp_gstno)) { ?> <br>
                                <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: 35px;padding:5px;"> GST :
                                    <?= $orders->company_details->cmp_gstno ?></p>
                            <?php } ?>
                        <?php } else { ?>
                            <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: 12px;padding:5px;"><?php echo $orders->warehouse->name; ?></p>
                            <br>
                            <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: 35px;padding:5px;">
                                <?= ucwords($orders->warehouse->address_1 . ', ' . $orders->warehouse->address_2 . ', ' . $orders->warehouse->city . ', ' . $orders->warehouse->zip) ?></p>
                            <?php if (!empty($orders->warehouse->gst_number)) { ?> <br>
                                <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: 35px;padding:5px;"> GST :
                                    <?= $orders->warehouse->gst_number ?></p>
                            <?php } ?>
                        <?php } ?>
                    </td>

                    <td width="2%">&nbsp;</td>

                    <td width="49%" style="float:right;text-align:right">
                        <h4 style="margin-left: 79px;font-size:16px;padding:5px;">Billed To:</h4> <br>
                        <p style="margin-top: -19px;line-height:2.7;font-size:14px;padding:5px;"><?php echo ucwords($orders->seller->seller_name); ?></p><br>
                        <p style="margin-top: -19px;line-height:2.7;font-size:14px;padding:5px;"><?= ucwords($orders->seller->seller_address) ?></p><br>
                        <p style="margin-top: -19px;line-height:2.7;font-size:14px;padding:5px;"><?= ucwords($orders->seller->seller_city . ', ' . $orders->seller->seller_state) ?></p><br>
                        <p style="margin-top: -19px;line-height:2.7;font-size:14px;padding:5px;"><?= $orders->seller->seller_pincode ?></p>
                    </td>
                </tr>
            </table>

            <br />
            <table width="100%" cellpadding="10">
                <tr>
                    <td width="49%" style="padding: 20px; ">
                    <td width="2%">&nbsp;</td></td>
                    <td width="2%">&nbsp;</td>
                    <td width="49%" style="float:right;">
                    <td width="2%">&nbsp;</td>
                    </td>
                </tr>
            </table>
            <p>
            <table class="items" width="100%" style="font-size: 12px;margin-top:-35px; border-collapse: collapse;">
                <thead>
                    <tr>
                        <td width="18%" style="text-align: left;background-color:#cec6c6;">
                            <strong>
                                <center style="padding:10px;">Box Name</center>
                            </strong>
                        </td>
                        <td width="10%" style="text-align: left;background-color:#cec6c6;">
                            <strong>
                                <center style="padding:10px;">HSN Code</center>
                            </strong>
                        </td>
                        <td width="8%" style="text-align: left;background-color:#cec6c6;">
                            <strong>
                                <center style="padding:10px;">No. Of MPS</center>
                            </strong>
                        </td>
                        <td width="8%" style="text-align: left;background-color:#cec6c6;">
                            <strong>
                                <center style="padding:10px;">LBH Unit</center>
                            </strong>
                        </td>
                        <td width="8%" style="text-align: left;background-color:#cec6c6;">
                            <strong>
                                <center style="padding:10px;">Length</center>
                            </strong>
                        </td>
                        <td width="8%" style="text-align: left;background-color:#cec6c6;">
                            <strong>
                                <center style="padding:10px;">Breadth</center>
                            </strong>
                        </td>
                        <td width="8%" style="text-align: left;background-color:#cec6c6;">
                            <strong>
                                <center style="padding:10px;">Height</center>
                            </strong>
                        </td>
                        <td width="8%" style="text-align: left;background-color:#cec6c6;">
                            <strong>
                                <center style="padding:10px;">Weight Unit</center>
                            </strong>
                        </td>
                        <td width="8%" style="text-align: left;background-color:#cec6c6;">
                            <strong>
                                <center style="padding:10px;">Weight</center>
                            </strong>
                        </td>
                        <!-- <td width="8%" style="text-align: left;background-color:#cec6c6;">
                            <strong>
                                <center style="padding:10px;">No of Boxes</center>
                            </strong>
                        </td> -->
                        <td width="8%" style="text-align: left;background-color:#cec6c6;">
                            <strong>
                                <center style="padding:10px;">Total</center>
                            </strong>
                        </td>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $k = 0;
                    $total_product = $totalproductPrice = $productsprice = 0;
                    foreach ($orders->products as $details) {
                        $shipmentData = $this->shipping_lib->getByParentAWBNoWithOrderProductId($orders->shipment_details->awb_number, $details->order_id, $details->id);

                        $totalproductPrice = $details->product_price;
                        $productsprice = $details->product_price / $details->product_qty;

                        if(strtolower($details->product_lbh_unit) == 'inch') {
                            $details->length = ceil($details->length/2.54);
                            $details->breadth = ceil($details->breadth/2.54);
                            $details->height = ceil($details->height/2.54);
                        }

                        if(strtolower($details->product_weight_unit) == 'kg') {
                            $details->product_weight = ceil($details->product_weight/1000);
                        }
                    ?>
                        <tr>
                            <td style="padding: 10px 7px; line-height: 20px;">
                                <center><?php echo $details->product_name; ?></center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo $details->hsn_code; ?> </center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo !empty($details->product_qty) ? $details->product_qty : ''; ?> </center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo $details->product_lbh_unit; ?></center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo $details->length; ?></center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo $details->breadth; ?></center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo $details->height; ?></center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo $details->product_weight_unit; ?></center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo $details->product_weight; ?></center>
                            </td>
                            <!-- <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo $details->product_qty; ?></center>
                            </td> -->
                            <td style="padding:10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?= round($totalproductPrice, 2); ?></center>
                            </td>
                        </tr>
                    <?php
                        $k++;
                    }
                    ?>
                </tbody>
            </table>
            <p>&nbsp;<p> <p>&nbsp;<p>

            <table width="100%" cellpadding="10">
                <tr>
                    <td width="49%" style="padding: 20px;">
                        <td width="2%">&nbsp;</td>
                    </td>
                    <td width="2%">&nbsp;</td>
                    <td width="49%" style="float:right;">
                        <td width="2%">&nbsp;</td>
                    </td>
                </tr>
            </table>
            <br />

            <p>
            <?php 
            $gst = $orders->shipment_details->updated_charges - ($orders->shipment_details->updated_charges * (100 / (118 ) ) );
            $base_price = $orders->shipment_details->updated_charges - $gst;
            ?>
            <table class="items" width="100%" style="font-size: 12px;margin-top:-35px; border-collapse: collapse;">
                <thead>
                    <tr>
                        <td width="40%" colspan="6" style="text-align: left;background-color:#cec6c6;">
                            <strong>
                                <span style="padding:10px;">Shipping Charges</span>
                            </strong>
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">HSN Code </center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;"> Base Amount</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">CGST @9%</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">SGST\UTGST @9%</center></strong>
                        </th>
                        <!-- <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">UTGST @0%</center></strong>
                        </th> -->
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">Net Payable</center></strong>
                        </th>
                    </tr>    
                </thead>
                <tbody>
                    <tr>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center>996812</center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center><?=round($base_price, 2); ?></center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center><?=round($gst/2 , 2); ?></center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center><?=round($gst/2, 2); ?></center></td>
                        <!-- <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center>0</center></td> -->
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center><?php echo $orders->shipment_details->updated_charges; ?></center></td>
                    </tr>
                
                </tbody>
            </table>
            <p>&nbsp;<p> <p>&nbsp;<p>

            <?php if (!empty($orders->company_details->cmp_signatureimg)) { ?>
                <!-- <table class="items" width="30%" style="margin-left:30px;background-color:#eee;">
                    <tr>
                        <td> <img src="<?php //echo base_url() . 'assets/seller_company_signatureimg/' . $orders->company_details->cmp_signatureimg; ?>" width="200" height="60" alt="" align="center" border="0"></td>
                    </tr>
                </table>
                <h4 style="font-size:14px;margin-left:30px;">Signature</h4> -->
            <?php } ?>
        </div>
        <?php } ?>
     
    </body>
</html>