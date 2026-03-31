<?php   //  foreach($shipments as $key2 => $orders_id) { pr($orders_id,1);   }  ?>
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
        <?php 
        
        

        
        
        foreach ($shipment_data1 as $key => $orders) { ?>
        <div class="abc">
            <table width="100%" cellpadding="10">
                <tr>
                    <td width="100%" style="padding: 20px;">
                        <h3>
                            <center style="font-size:15px;">Invoice Summary</center>
                        </h3>
                    </td>
                </tr>
            </table>
            <hr>
            <table width="100%" cellpadding="10">
                <tr>
                    <td width="49%">
                        <p style="margin-top: -19px;line-height:1.7;font-size:14px;"><b>Customer Name :</b> <?= $orders->fname; ?> <?= $orders->lname; ?></p><br>
                        <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: -13px;"><b>Phone No :</b> <?= $orders->phone; ?></p>
                    </td>
                    <td width="2%">&nbsp;</td>
                    <td width="49%" style="float:right; text-align:right;">
                        <p style="margin-top: -19px;line-height:1.7;font-size:14px;"><b>Email :</b> <?= $orders->email; ?></p><br>
                        <p style="margin-top: -19px;line-height:1.7;font-size:14px;margin-left: -13px;"><b>Date :</b> <?= date("d-m-Y", strtotime($orders->created)); ?> - <?=   date("d-m-Y", strtotime($orders->modified)); ?> </p>
                    </td>
                </tr>
            </table>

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

            <table class="items" width="100%" style="font-size: 12px;margin-top:-35px; border-collapse: collapse;" >
                <thead>
                    <tr>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">S.No</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">AWB</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">Shipping Type</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">Booking Date</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">Destination Pincode</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">Invoice Number</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">Weight</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">Base Amount</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">IGST</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">CGST</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">SGST/UTGST</center></strong>
                        </th>
                        <th style="text-align: left;background-color:#cec6c6;">
                            <strong><center style="padding:10px;">Amount</center></strong>
                        </th> 
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    foreach($shipments as $key2 => $orders_id) {
                        if($orders->id == $orders_id['order']->customer_id) {
                            if($orders_id['order']->courier_mode == '') {
                                $courier_data = 'surface';
                            } else {
                                $courier_data = $orders_id['order']->courier_mode;
                            }

                            $gst = $orders_id['order']->updated_charges-($orders_id['order']->updated_charges * (100 / (118 ) ) );
                            $base_price = $orders_id['order']->updated_charges - $gst;

                            if(!empty($orders_id['order']->cargo_charges)) {
                                $franchies=  json_decode($orders_id['order']->cargo_charges);
               
                                if($orders_id['pincode'][$key2]->state_code==$orders_id['pincode2'][$key2]->state_code){
                                    $cgst = round($gst/2,2);
                                    $sgst = round($gst/2,2); 
                                    $igst = '-';
                                } else {
                                    $igst = round($gst,2);
                                    $cgst='-';
                                    $sgst = '-';
                                }
                            }
                    ?>
                    <tr>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center> <?= $i++; ?> </center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center> <?= $orders_id['order']->awb_number; ?> </center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center> <?= $orders_id['order']->order_payment_type; ?> </center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center> <?= date('d-m-Y',$orders_id['order']->created); ?> </center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center> <?= $franchies->destination; ?> </center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center> <?= $orders_id['shipment_details']->invoice_number; ?> </center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center> <?= $orders_id['order']->package_weight;?> </center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center> <?= round($base_price,2); ?> </center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center> <?= $igst; ?> </center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center> <?= $cgst; ?> </center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;"><center> <?= $sgst; ?> </center></td>
                        <td style="padding:10px 7px; line-height: 20px;background-color:#eee;font-size:15px"><center> <?= round($orders_id['order']->updated_charges,2); ?> </center></td>
                    </tr>
                    <?php } } ?>
                </tbody>
            </table>
        </div>
        <?php } ?>
    </body>
</html>