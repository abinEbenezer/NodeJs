<style>
    table {
        font-family: Verdana, Geneva, Tahoma, sans-serif;
        font-size: 14px;
    }
    span {
        font-weight: 500;
        font-size: 30px;
        padding: 4px;
        font-family: Verdana, Geneva, Tahoma, sans-serif;
        line-height: 30px;
    }
    strong {
        padding: 4px;
        font-size: 30px;
        font-family: Verdana, Geneva, Tahoma, sans-serif;
    }
    p {
        padding: 4px;
        font-size: 26px;
        font-family: Verdana, Geneva, Tahoma, sans-serif;
    }
</style>
<?php


foreach ($shipments as $shipment) {
 
    ?>
     <table width="100%" cellpadding="0"  cellspacing="0" style="font-size: 11px; margin: auto; font-family: Verdana, Geneva, Tahoma, sans-serif;">  
   
            <tr>
                <th width="100%" style="padding: 10px;">
                    <table style="width: 100%;border:1px solid #909090;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="40%" style="text-align:left;padding:15px"><img width="100%" height="90px" src="<?php echo base_url().'assets/company_logo/XB_Logo.jpg'?>" alt=""></td>
                            <th width="40%" height="80" valign="middle" align="left">
                                <p style="margin-left:12px;font-size: 30px;font-family: Verdana, Geneva, Tahoma, sans-serif;padding:10px">
                                    <?php echo $cmpaddress['company_name'] ; ?><br/>
                                    <span style="color:#54504b; font-weight:500;font-size: 30px;line-height: 22px;display: block;"><?php echo $cmpaddress['cmp_address']; ?>, <?php echo $cmpaddress['cmp_city']; ?>,<?php echo $cmpaddress['cmp_state']; ?>, <?php echo $cmpaddress['cmp_pincode']; ?></span>
                                </p>
                            </th>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td width="50%" height="40" align="left" style="border-top:1px solid #909090;border-bottom:1px solid #909090; border-right:1px solid #909090; padding: 10px;"><strong> Date: </strong><span style="font-size:26px"><?= $shipment['shipping_date']?></span> </td>
                                        <td height="28" align="center" style="border-top:1px solid #909090;border-bottom:1px solid #909090;text-align: center; padding: 10px;"><strong> CONSIGNOR COPY </strong></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td>
                                            <table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td align="left" height="40" colspan="2 " style="border-right:1px solid #909090; text-align: center; padding: 10px;"><strong> Shipment Details</strong></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 "  height="40" style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 10px;"><span>No of Boxes: </span><span style="font-size:26px"><?= $shipment['no_of_boxes']?></span></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 "  height="40" style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 10px;"><span>Decl Values: </span><span style="font-size:26px"><?= $shipment['decl_value']?></span></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 "  height="40" style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 10px;"><span>Entered Wt: </span><span style="font-size:26px"><?= is_numeric($shipment['order_weight']) ? round($shipment['order_weight'] / 1000, 2) : '0'; ?> Kg </span></td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td  width="50%" >
                                         <!-- <img src="<?php //echo base_url().'assets/barcode.png'?>" width="100%" height="70px" style="margin-bottom:10px"> -->
                                        <?php
                                     $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                                    echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($shipment['parent_awb_number'], $generator::TYPE_CODE_128)) . '" width="100%"  height="90px" style="margin:0px;margin-bottom:12px">';
                                    ?>
                                        <br/><strong><span style="font-size: 25px;"><?= $shipment['parent_awb_number']?></span></strong> </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border-top:1px solid #909090;">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <tr>
                                            <td valign="top" height="28" align="left" colspan="2" style="padding: 10px;"><strong> Sender Details </strong></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style=" border-top:1px solid #909090; padding: 10px;"><span>Name:</span> <span style="font-size:26px"><?= $shipment['consigner_fname']?></span> </td>
                                        </tr>
                                        <!-- <tr>
                                            <td valign="top" align="left" colspan="2" style="border-top:1px solid #909090; padding: 4px;"><span>Company:</span></td>
                                        </tr> -->
                                        <tr>
                                            <td valign="top" align="left" height="100" colspan="2" style="border-top:1px solid #909090; padding: 10px;"><span>Address:</span> <span style="font-size:26px"><?= $shipment['consigner_address']?></span> </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style="border-top:1px solid #909090; padding: 10px; "><span>Mobile: </span><span style="font-size:26px"><?= $shipment['consigner_phone']?></span></td>
                                        </tr>
                                        <tr>
                                            <td align="left" style="border-right:1px solid #909090; border-top:1px solid #909090; padding: 10px;"><span>City:</span> <span style="font-size:26px"><?= $shipment['consigner_city']?></span></td>

                                            <td align="left" style="border-top:1px solid #909090; padding: 10px;"><span>Pin Code:<span> <span style="font-size:26px"><?= $shipment['consigner_zip']?></span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" height="28" align="left" style=" border-top:1px solid #909090; padding: 10px;"><strong> Receiver Details </strong></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" colspan="2 " style="border-top:1px solid #909090; padding: 10px;"><span>Name:</span> <span style="font-size:26px"><?= $shipment['shipping_fname']?></span></td>
                                        </tr>
                                        <!-- <tr>
                                            <td valign="top " align="left" colspan="2 " style="border-top:1px solid #909090; padding: 4px; "><span>Company: <?= $shipment['shipping_company_name']?></span></td>
                                        </tr> -->
                                        <tr>
                                            <td valign="top " align="left" height="100" colspan="2 " style="border-top:1px solid #909090; padding: 10px; "><span>Address: </span><span style="font-size:26px"><?= $shipment['shipping_address']?></span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2 " align="left" style="border-top:1px solid #909090; padding: 10px;"><span>Mobile:</span> <span style="font-size:26px"> <?= $shipment['shipping_phone']?></span></td>
                                        </tr>
                                        <tr>
                                            <td width="50%" align="left" style="border-right:1px solid #909090; border-top:1px solid #909090; padding: 10px; "><span>City: </span> <span style="font-size:26px"><?= $shipment['shipping_city']?></span></td>

                                            <td width="50%" align="left" style="border-top:1px solid #909090; padding: 10px;"><span>Pin Code:</span><span style="font-size:26px"><?= $shipment['shipping_zip']?></span></td>
                                        </tr>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <!-- <td colspan="2 " height="16" style="border-top:1px solid #909090; padding: 4px;"><span><br/></span></td> -->
                        </tr>
                    </table>
                </th>
               
            </tr>
         
    
    </table>
      
              
<?php } ?>
   
