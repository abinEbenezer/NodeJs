<table width="78%" cellpadding="0" cellspacing="0" style="font-size: 12px; border-collapse: collapse; margin: auto; margin-bottom: 30px;">
            <thead style="text-align: left;">
                <tr>
                    <th>
                        <table cellpadding="0" cellspacing="0" style="width: 100%;border: 1px solid #606060;">
                            <tr>
                                <th width="50%" style="padding:4px; border-right: 1px solid #606060;" valign="middle" height="40"><img src="<?php echo base_url().'assets/company_logo/XB_Logo.jpg'?>" alt="" style="vertical-align: middle;width: 200px;"></th>
                                <th colspan="2" valign="middle" style="text-align:right;padding: 2px 4px;font-size: 11px; font-weight: 800;">
                                    <p style="margin:4px; margin-bottom: 0px;font-size: 12px; font-family: Verdana, Geneva, Tahoma, sans-serif;">Order ID : <span style="color:#54504b; font-weight:500;"><?= $order['order_id']; ?></span></p>
                                    <p style="margin:4px; margin-bottom: 0px;font-size: 12px; font-family: Verdana, Geneva, Tahoma, sans-serif;">Order Date : <span style="color:#54504b; font-weight:500; font-size: 13px;"><?= $order['created']; ?></span></p>
                                </th>
                            </tr>
                        </table>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <table cellpadding="0" cellspacing="0" style="width: 100%;border: 1px solid #606060;">
                            <tr>
                                <td align="center">
                                    <h4 style="margin:4px;text-align:center; padding: 4px;font-size:16px; font-weight:600; font-family: Verdana, Geneva, Tahoma, sans-serif;font-weight: bold;">Xpressbees
                                        <Span>B2C Heavies</Span>
                                    </h4>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table cellpadding="0" cellspacing="0" style="width: 100%;border: 1px solid #606060;">
                            <tr>
                                <td width="50%">
                                    <table width="100%"  cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td valign="middle" style="border-right: 1px solid #606060;border-bottom: 1px solid #606060; padding: 4px;">
                                                <p style="margin:4px;font-size: 12px; font-weight: 600; font-family: Verdana, Geneva, Tahoma, sans-serif;">MPS Group ID : <span style="color:#54504b; font-weight:500;font-family: Verdana, Geneva, Tahoma, sans-serif;"><?= $order['parent_awb_number']; ?></span></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="middle" style="border-bottom: 1px solid #606060;border-right: 1px solid #606060;padding: 4px;">
                                                <!-- <p style="margin: 4px;font-size: 12px; font-weight: 600; font-family: Verdana, Geneva, Tahoma, sans-serif;">Source : <span style="color:#54504b; font-weight:500; "><?= $order['source'];?>/<?= $order['pincode']; ?></span></p> -->
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="middle" style="border-right: 1px solid #606060;border-bottom: 1px solid #606060; padding: 4px;">
                                               <p style="margin: 4px;font-size: 12px; font-weight: 600; font-family: Verdana, Geneva, Tahoma, sans-serif;">Destination Code : <span style="color:#54504b; font-weight:500; "><?= $order['destination'];?>/<?= $order['dis_pincode']; ?></span></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td valign="middle" style="border-right: 1px solid #606060; padding: 4px;">
                                               <p style="margin: 4px;font-size: 12px; font-weight: 600; font-family: Verdana, Geneva, Tahoma, sans-serif;"><strong>BOX : </strong><span style="color:#54504b; font-weight:500; "><?= $order['pieces']; ?></span></p>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                                <td width="50%">
                                    <table width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="text-align: center;">
                                            <p style="font-size:18px;">PAID</p>
                                            <p><strong>AWB No : </strong><?= $order['awb_number']; ?></p>
                                            <?php
                                                $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                                                echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($order['awb_number'], $generator::TYPE_CODE_128)) . '" style="white-space:nowrap" height="30px" width="185px">';
                                                ?>
                                                <p style="margin:4px;font-size: 12px; font-weight: 600; font-family: Verdana, Geneva, Tahoma, sans-serif;"><?= $order['awb_number']; ?></p>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td>
                        <table cellpadding="0" cellspacing="0" style="width: 100%;border: 1px solid #606060;">
                            <tr>
                                <td style="border-bottom: 1px solid #606060;padding:4px;">
                                    <h4 style="margin:4px; margin-bottom:10px;  font-size: 12px; font-weight: 600; font-family: Verdana, Geneva, Tahoma, sans-serif;">Shipping address :</h4>
                                    <p style="margin:4px; font-size: 11px; font-weight: 500; font-family: Verdana, Geneva, Tahoma, sans-serif;line-height: 20px;">
                                        <strong><?php echo ucwords($order['shipping_fname'] . ' ' . $order['shipping_lname']); ?>,</strong> <br><?= $order['shipping_address']; ?>, <?= $order['shipping_city'];?>,<?= $order['shipping_state'];?> <?= $order['shipping_country'];?> - <?= $order['shipping_zip'];?><br> Mobile No: <?= $order['shipping_phone'];?>
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <td style="border-bottom: 1px solid #606060;padding:4px;">
                                    <h4 style="margin:4px; margin-bottom:10px;  font-size: 12px; font-weight: 600; font-family: Verdana, Geneva, Tahoma, sans-serif;">Pickup and Return Address:</h4>
                                    <p style="margin:4px; font-size: 11px; font-weight: 500; font-family: Verdana, Geneva, Tahoma, sans-serif;line-height: 20px;">
									  <strong><?php echo ucwords($order['name']); ?>,</strong> <br><?= $order['address_1']; ?>, <?= $order['city'];?>,<?= $order['state'];?> <?= $order['country'];?> - <?= $order['zip'];?><br> Mobile No: <?= $order['phone'];?>
                                  
								    </p>
                                </td>
                            </tr>
                            <tr>
                                <td  style="padding:4px;text-align:center;">
                                    <p style="margin:4px; font-size: 12px;font-family: Verdana, Geneva, Tahoma, sans-serif;font-weight: bold;"> www.xpressbees.com </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tbody>
</table>