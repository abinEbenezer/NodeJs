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
            ;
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
    <?php
    $i = '1';

    foreach ($shipments as $orders) {
        $gstmatch = 0;
        $padding_top = "-20px";
       if (strtolower($orders->shipment_details->origin_state_code) == strtolower($orders->shipment_details->destination_state_code)) {
            $gstmatch = 1;
        }
        if (!empty($orders->order->shipping_charges)) {
            $padding_top = "-40px";
        }
        if (!empty($orders->order->cod_charges)) {
            $padding_top = "-40px";
        }
        if (!empty($orders->order->discount)) {
            $padding_top = "-40px";
        }
        if (!empty($orders->order->shipping_charges) && !empty($orders->order->cod_charges) && !empty($orders->order->discount)) {
            $padding_top = "-80px";
        } 
    ?>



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
                    <td width="49%" style="padding: 20px; ">
                        <?php if (!empty($orders->company_details->cmp_logo)) { ?>
                            <img src="<?php echo base_url() . 'assets/seller_company_logo/' . $orders->company_details->cmp_logo; ?>" width="200" height="60" alt="" align="center" border="0">

                        <?php } ?>
                    </td>
                    <td width="2%">&nbsp;</td>
                    <td width="49%" style="float:right;text-align:right">
                        <h4 style="margin-left: 93px;font-size:16px;">Invoice</h4><br>
                        <P style="margin-top: -19px;line-height:1.7;font-size:14px;">Invoice Number - <?= $orders->order->order_id; ?></P><br>
                        <P style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: -13px;">Invoice Date - <?= date('M d, Y',  $orders->shipment_details->invoice_date) ?></P>
                    </td>
                </tr>
            </table>
            <hr>
            <table width="100%" cellpadding="10">
                <tr>
                    <td width="49%">
                        <h4 style="font-size:16px;padding:5px;">Shipping Address:</h4> <br>
                        <p style="margin-top: -19px;line-height:2.7;font-size:14px;padding:5px;"><?php echo ucwords($orders->order->shipping_fname . ' ' . $orders->order->shipping_lname); ?></p><br>
                        <p style="margin-top: -19px;line-height:2.7;font-size:14px;padding:5px;"><?= ucwords($orders->order->shipping_address . ', ' . $orders->order->shipping_address_2) ?></p><br>
                        <p style="margin-top: -19px;line-height:2.7;font-size:14px;padding:5px;"><?= ucwords($orders->order->shipping_city . ', ' . $orders->order->shipping_state) ?></p><br>
                        <p style="margin-top: -19px;line-height:2.7;font-size:14px;padding:5px;"><?= $orders->order->shipping_zip ?></p>
                        <?php if (!empty($orders->shipment_details->destination_state_code)) { ?> <br>
                            <p style="margin-top: -19px;line-height:2.7;font-size:14px;padding:5px;"> State Code :
                                <?= $orders->shipment_details->destination_state_code; ?></p>
                        <?php } ?>
                    </td>
                    <td width="2%">&nbsp;</td>

                    <td width="49%" style="float:right;text-align:right">
                        <h4 style="margin-left: 79px;font-size:16px;padding:5px;">Sold By:</h4> <br>
                        <?php if (!empty($orders->company_details->cmppanname)) { ?>
                            <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: 89px;padding:5px;">
                                <?php echo ucwords($orders->company_details->cmppanname); ?>
                            </p><?php } ?>
                        <br>
                        <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: 12px;padding:5px;"><?php echo $orders->warehouse->name; ?></p>
                        <br>
                        <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: 35px;padding:5px;">
                            <?= ucwords($orders->warehouse->address_1 . ', ' . $orders->warehouse->address_2 . ', ' . $orders->warehouse->city . ',' . $orders->warehouse->zip) ?></p>
                        <?php if (!empty($orders->warehouse->gst_number)) { ?> <br>
                            <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: 35px;padding:5px;"> GST :
                                <?= $orders->warehouse->gst_number ?></p>
                        <?php } ?>
                        <?php if (!empty($orders->shipment_details->origin_state_code)) { ?> <br>
                            <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: 35px;padding:5px;"> State Code :
                                <?= $orders->shipment_details->origin_state_code ?></p>
                        <?php } ?>

                    </td>

                </tr>
            </table>
            <table width="100%" cellpadding="10">
                <tr>
                    <td width="49%">
                        <span style="margin-top: -35px; font-size:15px;"><b>Payment Method:</b><span style="font-size:13px;"> <?php echo ucwords($orders->order->order_payment_type); ?></span><br></span>
                        <br>&nbsp;</br>
                        <span style="margin-top: -35px; font-size:15px;"><b>AWB No:</b><span style="font-size:13px;"> <?php echo ucwords($orders->shipment_details->awb_number); ?></span><br></span>

                    </td>
                    <td width="2%">&nbsp;</td>

                    <td width="49%" style="float:right;text-align:right">
                        <span style="margin-left: 2px;margin-top: -35px; font-size:15px;"><b>Order Date:</b><span style="font-size:13px;"> <?= date('M d, Y',  $orders->order->order_date) ?></span><br></span>
                        <br>&nbsp;</br>
                        <span style="margin-left: 2px;margin-top: -35px; font-size:15px;"><b>Shipped By:</b><span style="font-size:13px;"> <?php echo ucwords($orders->courier->display_name); ?></span><br></span>

                    </td>
                </tr>
            </table>
            <table width="100%" cellpadding="10">
                <tr>
                    <td width="49%" style="padding: 20px; ">
                    <td width="2%">&nbsp;</td>

                    </td>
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

                        <td width="25%" style="text-align: left;background-color:#cec6c6;"><strong>
                                <center style="padding:10px;">Box Name</center>
                            </strong></td>
                        <td width="9%" style="text-align: left;background-color:#cec6c6;"><strong>
                                <center style="padding:10px;">HSN</center>
                            </strong></td>
                        <td width="12%" style="text-align: left;background-color:#cec6c6;"><strong>
                                <center style="padding:10px;">No of Boxes</center>
                            </strong></td>
                        <td width="12%" style="text-align: left;background-color:#cec6c6;"><strong>
                                <center style="padding:10px;">Unit Price</center>
                            </strong></td>

                        <td width="12%" style="text-align: left;background-color:#cec6c6;"><strong>
                                <center style="padding:10px;">TAX Amount</center>
                            </strong></td>
                        <?php if (!empty($gstmatch)) { ?>
                            <td width="12%" style="text-align: left;background-color:#cec6c6;"><strong>
                                    <center style="padding:10px;">CGST (Value | %)</center>

                                </strong></td>
                            <td width="12%" style="text-align: left;background-color:#cec6c6;"><strong>
                                    <center style="padding:10px;">SGST (Value | %)</center>
                                </strong></td>

                        <?php } else { ?>
                            <td width="12%" style="text-align: left;background-color:#cec6c6;"><strong>
                                    <center style="padding:10px;">IGST (Value | %)</center>

                                </strong></td>
                        <?php } ?>
                        <td width="12%" style="text-align: left;background-color:#cec6c6;"><strong>
                                <center style="padding:10px;">TOTAL</center>
                                (Including GST)
                            </strong></td>

                    </tr>
                </thead>
                <tbody>
                    <?php
                    $k = 0;
                    $taxproducts = $igst = $igstfinal = $total_product = $totalproductPrice = $productsprice = 0;
                    foreach ($orders->products as $details) {
                        $totalproductPrice = $details->product_qty * $details->product_price;
                        $igstfinal = $details->igst + 100;
                        $productsprice = ($totalproductPrice * 100) / $igstfinal;
                        $igst = $totalproductPrice - $productsprice;
                        $productsprice = $productsprice / $details->product_qty;
                    ?>
                        <tr>
                            <td style="padding: 10px 7px; line-height: 20px;">
                                <center><?php echo $details->product_name; ?></center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo $details->hsn_code; ?> </center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo $details->product_qty; ?></center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo round($productsprice, 2); ?></center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php if (!empty($igst)) echo round($igst, 2); ?></center>
                            </td>
                            <?php if (!empty($gstmatch)) {
                                $newgst = $details->igst / 2;
                            ?>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo round($newgst, 2); ?></center>
                            </td>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo round($newgst, 2); ?></center>
                            </td>
                            <?php } else {
                            ?>
                            <td style="padding: 10px 7px; line-height: 20px;background-color:#eee;">
                                <center><?php echo round($details->igst, 2); ?></center>
                            </td>
                            <?php } ?>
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
            <table width="100%" style=" font-size: 12px;margin-top: <?php echo $padding_top; ?>;">
                <tr>
                    <td>
                        <table width="60%" align="left" style=" font-size: 12px;">
                            <?php if ($orders->order->shipping_charges > 0) { ?>
                                <tr>
                                    <td style="padding: 0px; line-height: 20px;">&nbsp;<br></td>
                                </tr>
                            <?php } ?>
                            <?php if ($orders->order->cod_charges > 0) { ?>
                                <tr>
                                    <td style="padding: 0px; line-height: 20px;">&nbsp;<br></td>
                                </tr>
                            <?php } ?>
                            <?php if ($orders->order->discount > 0) { ?>
                                <tr>
                                    <td style="padding: 0px; line-height: 20px;">&nbsp;<br></td>
                                </tr>
                            <?php } ?>

                            <tr>
                                <td style="padding: 0px; line-height: 20px;">&nbsp;<br></td>
                            </tr>
                        </table>
                        <table width="40%" align="right" style="font-size: 12px;">
                            <?php if ($orders->order->shipping_charges > 0) { ?>
                                <tr>
                                    <td><strong style="margin-left:171px;">Shipping Charges</strong><br></td>
                                    <td align="right">
                                        <center style="margin-left:-61px;"> &nbsp;&nbsp; <?= round($orders->order->shipping_charges, 2); ?></center><br>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if ($orders->order->cod_charges > 0) { ?>
                                <tr>
                                    <td><strong style="margin-left:171px;">COD Charges</strong><br></td>
                                    <td align="right">
                                        <center style="margin-left:-61px;">&nbsp;&nbsp; <?= round($orders->order->cod_charges, 2); ?></center><br>
                                    </td>
                                </tr>
                            <?php } ?>

                            <?php if ($orders->order->discount > 0) { ?>
                                <tr>
                                    <td><strong style="margin-left:171px;">Discount</strong><br></td>
                                    <td align="right">
                                        <center style="margin-left:-61px;"> &nbsp;&nbsp; <?= round($orders->order->discount, 2); ?></center><br>
                                    </td>
                                </tr>
                            <?php } ?>
                            <tr>
                                <td><strong style="margin-left:171px;">Total Amount</strong><br></td>
                                <td align="center">
                                    <center style="margin-left:-61px;">Rs &nbsp;&nbsp; <?= round($orders->order->order_amount, 2); ?></center><br>
                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>
            </table>

            <?php if (!empty($orders->company_details->cmp_signatureimg)) { ?>
                <table class="items" width="30%" style="margin-left:30px;background-color:#eee;">
                    <tr>
                        <td> <img src="<?php echo base_url() . 'assets/seller_company_signatureimg/' . $orders->company_details->cmp_signatureimg; ?>" width="200" height="60" alt="" align="center" border="0"></td>
                    </tr>
                </table>
                <h4 style="font-size:14px;margin-left:30px;">Signature</h4>



            <?php } ?>

        </div>

    <?php
        $i++;
    }
    ?>
</body>

</html>