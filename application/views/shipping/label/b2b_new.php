
<table width="100%" height="100%" border="0" cellspacing="0" cellpadding="0" style="padding:0px 20px;border: 1px solid #000;">
            <tbody>
                <tr>
                   
                    <td  width="20" text-rotate="180" dir="rtl" style="font-size:28px;padding-right:15px;border-right: 2px solid #333;margin:20px 10px 20px 12px;">
                    <div style="letter-spacing: 1px; font-family: Arial, Helvetica, sans-serif; "><strong><?= $order['parent_awb_number']; ?></strong></div></td>
                    <!-- <td style="padding:20px;">
                        <table><tr><td style="border-right:2px solid #333">
                        <div style="letter-spacing: 1px; font-family: Arial, Helvetica, sans-serif; "><strong>9163230123994</strong></div>
                        </td></tr></table></td> -->
                    <td style="padding:20px">
                        <table width="100%" cellspacing="0" cellpadding="0"style="margin-left:20px;">
                            <tr>
                                <td height="45" align="center" style="text-align: center;"><img src="<?php echo base_url().'assets/company_logo/XB_Logo.jpg'?>" width="80%" alt=""></td>
                            </tr>
                            <tr>
                                <td align="center" style="text-align: center;padding-top:5px">
                                <!-- <img src="<?php //echo base_url().'assets/barcode.png'?>" width="100%" height="40px" alt="" /> -->
                                <?php
                                    $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                                    echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($order['awb_number'], $generator::TYPE_CODE_128)) . '" width="100%" height="40px">';
                                    ?> 
                            </td>
                            </tr>
                            <tr>
                                <td height="46" style="font-size:24px; text-align: center; font-weight: bold; font-family: Arial, Helvetica, sans-serif;"><?= $order['awb_number']; ?></td>
                            </tr>

                            <tr>
                                <td height="36" style="font-size:18px; font-weight: bold; font-family: Arial, Helvetica, sans-serif;">Source: <?= $order['source'];?></td>
                            </tr>
                            <tr>
                                <td height="36" style="font-size:18px; font-weight: bold; font-family: Arial, Helvetica, sans-serif;">Dest Hub: <?= $order['destination'];?></td>
                            </tr>
                            <tr>
                                <td height="36" style="font-size:18px; font-weight: bold; font-family: Arial, Helvetica, sans-serif;">Dest Pin Code: <?= $order['dis_pincode']; ?> </td>
                            </tr>
                            <tr>
                                <td height="36" style="font-size:16px; font-weight: bold; font-family: Arial, Helvetica, sans-serif;">Pieces: <?= $order['pieces']; ?></td>
                            </tr>
                        </table>
                    </td>
                    <td  width="20" text-rotate="180" dir="rl" style="padding-top:80px;">
                        <h4 style="margin:0px 10px 0px 10px; padding-top:14px; font-size:14px; text-align: left; font-weight: bold; font-family: Arial, Helvetica, sans-serif;"><span style="margin: 10px 0px;">Surface</span> <span>Prepaid</span> </h4>
                    </td>
                </tr>
            </tbody>
        </table>


    