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
</style>
<?php 
    foreach($cmpaddress as $cmpaddress)
    {
        for($i =1; $i<=100; $i++)
        {
    ?>
    <table width="100%" cellpadding="0" align="left" cellspacing="5" style="font-size: 11px; margin: auto; font-family: Verdana, Geneva, Tahoma, sans-serif;">  
    <thead style="font-size: 13px; text-align: left;">
            <tr>
                <th width="50%" style="padding: 10px;">
                    <table style="width: 100%;border:1px solid #909090;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="40%" style="text-align:left;padding:15px"><img src="<?php echo base_url().'assets/company_logo/XB_Logo.jpg'?>" alt=""></td>
                            <th width="40%" height="80" valign="middle" align="left">
                                <p style="margin-left:12px;font-size: 30px;font-family: Verdana, Geneva, Tahoma, sans-serif;">
                                    <?php echo $cmpaddress['company_name'] ; ?><br/>
                                    <span style="color:#54504b; font-weight:500;font-size: 30px;line-height: 22px;display: block;"><?php echo character_limiter($cmpaddress['cmp_address'],50); ?>, <?php echo $cmpaddress['cmp_city']; ?>,<?php echo $cmpaddress['cmp_state']; ?>, <?php echo $cmpaddress['cmp_pincode']; ?></span>
                                </p>
                            </th>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td width="50%" height="28" align="left" style="border-top:1px solid #909090;border-bottom:1px solid #909090; border-right:1px solid #909090; padding: 4px;"><strong> Date: </strong></td>
                                        <td height="28" align="center" style="border-top:1px solid #909090;border-bottom:1px solid #909090;text-align: center; padding: 4px;"><strong> SHIPPER COPY </strong></td>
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
                                                    <td align="left" height="28" colspan="2 " style="border-right:1px solid #909090; text-align: center; padding: 4px;"><strong> Shipment Details</strong></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 " style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 4px;"><span>No of Pkgs: </span></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 " style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 4px;"><span>Decl Values: </span></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 " style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 4px;"><span>Total Wt: </span></td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td  width="60%" valign="top" align="left" style="padding: 4px;"><strong>Order Id: </strong> </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border-top:1px solid #909090;">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <tr>
                                            <td valign="top" height="28" align="left" colspan="2" style="padding: 4px;"><strong> Sender Details </strong></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style=" border-top:1px solid #909090; padding: 4px;"><span>Name:</span> </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style="border-top:1px solid #909090; padding: 4px;"><span>Company:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" height="100" colspan="2" style="border-top:1px solid #909090; padding: 4px;"><span>Address:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style="border-top:1px solid #909090; padding: 4px; "><span>Mobile:</span></td>
                                        </tr>
                                        <tr>
                                            <td align="left" style="border-right:1px solid #909090; border-top:1px solid #909090; padding: 4px;"><span>City:</span></td>
                                            <td align="left" style="border-top:1px solid #909090; padding: 4px;"><span>Pin Code:</span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" height="28" align="left" style=" border-top:1px solid #909090; padding: 4px;"><strong> Receiver Details </strong></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" colspan="2 " style="border-top:1px solid #909090; padding: 4px;"><span>Name:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" colspan="2 " style="border-top:1px solid #909090; padding: 4px; "><span>Company:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" height="100" colspan="2 " style="border-top:1px solid #909090; padding: 4px; "><span>Address:</span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2 " align="left" style="border-top:1px solid #909090; padding: 4px;"><span>Mobile:</span></td>
                                        </tr>
                                        <tr>
                                            <td width="50%" align="left" style="border-right:1px solid #909090; border-top:1px solid #909090; padding: 4px; "><span>City:</span></td>
                                            <td width="50%" align="left" style="border-top:1px solid #909090; padding: 4px;"><span>Pin Code:</span></td>
                                        </tr>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2 " height="16" style="border-top:1px solid #909090; padding: 4px;"><span><br/></span></td>
                        </tr>
                    </table>
                </th>
                <th width="50%"  style="padding: 10px;">
                    <table style="width: 100%;border:1px solid #909090;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="40%" style="text-align:left;padding:15px"><img src="<?php echo base_url().'assets/company_logo/XB_Logo.jpg'?>" alt=""></td>
                            <th width="40%" height="80" valign="middle" align="left">
                                <p style="margin-left:12px;font-size: 30px;font-family: Verdana, Geneva, Tahoma, sans-serif;">
                                <?php echo $cmpaddress['company_name'] ; ?><br/>
                                    <span style="color:#54504b; font-weight:500;font-size: 30px;line-height: 22px;display: block;"><?php echo character_limiter($cmpaddress['cmp_address'],50); ?>, <?php echo $cmpaddress['cmp_city']; ?>,<?php echo $cmpaddress['cmp_state']; ?>, <?php echo $cmpaddress['cmp_pincode']; ?></span>
                                </p>
                            </th>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td width="50%" height="28" align="left" style="border-top:1px solid #909090;border-bottom:1px solid #909090; border-right:1px solid #909090; padding: 4px;"><strong> Date: </strong></td>
                                        <td height="28" align="center" style="border-top:1px solid #909090;border-bottom:1px solid #909090;text-align: center; padding: 4px;"><strong> CONSIGNOR COPY </strong></td>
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
                                                    <td align="left" height="28" colspan="2 " style="border-right:1px solid #909090; text-align: center; padding: 4px;"><strong> Shipment Details</strong></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 " style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 4px;"><span>No of Pkgs: </span></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 " style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 4px;"><span>Decl Values: </span></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 " style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 4px;"><span>Total Wt: </span></td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td width="60%" valign="top" align="left"  style="padding: 4px;"><strong>Order Id: </strong> </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border-top:1px solid #909090;">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <tr>
                                            <td valign="top" height="28" align="left" colspan="2" style="padding: 4px;"><strong> Sender Details </strong></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style=" border-top:1px solid #909090; padding: 4px;"><span>Name:</span> </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style="border-top:1px solid #909090; padding: 4px;"><span>Company:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" height="100" colspan="2" style="border-top:1px solid #909090; padding: 4px;"><span>Address:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style="border-top:1px solid #909090; padding: 4px; "><span>Mobile:</span></td>
                                        </tr>
                                        <tr>
                                            <td align="left" style="border-right:1px solid #909090; border-top:1px solid #909090; padding: 4px;"><span>City:</span></td>
                                            <td align="left" style="border-top:1px solid #909090; padding: 4px;"><span>Pin Code:</span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" height="28" align="left" style=" border-top:1px solid #909090; padding: 4px;"><strong> Receiver Details </strong></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" colspan="2 " style="border-top:1px solid #909090; padding: 4px;"><span>Name:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" colspan="2 " style="border-top:1px solid #909090; padding: 4px; "><span>Company:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" height="100" colspan="2 " style="border-top:1px solid #909090; padding: 4px; "><span>Address:</span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2 " align="left" style="border-top:1px solid #909090; padding: 4px;"><span>Mobile:</span></td>
                                        </tr>
                                        <tr>
                                            <td width="50%" align="left" style="border-right:1px solid #909090; border-top:1px solid #909090; padding: 4px; "><span>City:</span></td>
                                            <td width="50%" align="left" style="border-top:1px solid #909090; padding: 4px;"><span>Pin Code:</span></td>
                                        </tr>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" align="left" height="16" style="border-top:1px solid #909090; padding: 4px;"><span>SIGN:</span></td>
                        </tr>
                    </table>
                </th>
            </tr>
            <tr>
                <th width="50%"  style="padding: 10px;">
                    <table style="width: 100%;border:1px solid #909090;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="40%" style="text-align:left;padding:15px"><img src="<?php echo base_url().'assets/company_logo/XB_Logo.jpg'?>" alt=""></td>
                            <th width="40%" height="80" valign="middle" align="left">
                                <p style="margin-left:12px;font-size: 30px;font-family: Verdana, Geneva, Tahoma, sans-serif;">
                                <?php echo $cmpaddress['company_name'] ; ?><br/>
                                    <span style="color:#54504b; font-weight:500;font-size: 30px;line-height: 22px;display: block;"><?php echo character_limiter($cmpaddress['cmp_address'],50); ?>, <?php echo $cmpaddress['cmp_city']; ?>,<?php echo $cmpaddress['cmp_state']; ?>, <?php echo $cmpaddress['cmp_pincode']; ?></span>
                                </p>
                            </th>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td width="50%" height="28" align="left" style="border-top:1px solid #909090;border-bottom:1px solid #909090; border-right:1px solid #909090; padding: 4px;"><strong> Date: </strong></td>
                                        <td height="28" align="center" style="border-top:1px solid #909090;border-bottom:1px solid #909090;text-align: center; padding: 4px;"><strong> SHIPPER COPY </strong></td>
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
                                                    <td align="left" height="28" colspan="2 " style="border-right:1px solid #909090; text-align: center; padding: 4px;"><strong> Shipment Details</strong></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 " style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 4px;"><span>No of Pkgs: </span></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 " style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 4px;"><span>Decl Values: </span></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 " style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 4px;"><span>Total Wt: </span></td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td width="60%" valign="top" align="left" style="padding: 4px;"><strong>Order Id: </strong> </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border-top:1px solid #909090;">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <tr>
                                            <td valign="top" height="28" align="left" colspan="2" style="padding: 4px;"><strong> Sender Details </strong></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style=" border-top:1px solid #909090; padding: 4px;"><span>Name:</span> </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style="border-top:1px solid #909090; padding: 4px;"><span>Company:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" height="100" colspan="2" style="border-top:1px solid #909090; padding: 4px;"><span>Address:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style="border-top:1px solid #909090; padding: 4px; "><span>Mobile:</span></td>
                                        </tr>
                                        <tr>
                                            <td align="left" style="border-right:1px solid #909090; border-top:1px solid #909090; padding: 4px;"><span>City:</span></td>
                                            <td align="left" style="border-top:1px solid #909090; padding: 4px;"><span>Pin Code:</span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" height="28" align="left" style=" border-top:1px solid #909090; padding: 4px;"><strong> Receiver Details </strong></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" colspan="2 " style="border-top:1px solid #909090; padding: 4px;"><span>Name:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" colspan="2 " style="border-top:1px solid #909090; padding: 4px; "><span>Company:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" height="100" colspan="2 " style="border-top:1px solid #909090; padding: 4px; "><span>Address:</span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2 " align="left" style="border-top:1px solid #909090; padding: 4px;"><span>Mobile:</span></td>
                                        </tr>
                                        <tr>
                                            <td width="50%" align="left" style="border-right:1px solid #909090; border-top:1px solid #909090; padding: 4px; "><span>City:</span></td>
                                            <td width="50%" align="left" style="border-top:1px solid #909090; padding: 4px;"><span>Pin Code:</span></td>
                                        </tr>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2 " height="16" style="border-top:1px solid #909090; padding: 4px;"><span><br/></span></td>
                        </tr>
                    </table>
                </th>
                <th width="50%"  style="padding: 10px;">
                    <table style="width: 100%;border:1px solid #909090;" cellpadding="0" cellspacing="0">
                        <tr>
                            <td width="40%" style="text-align:left;padding:15px"><img src="<?php echo base_url().'assets/company_logo/XB_Logo.jpg'?>" alt=""></td>
                            <th width="40%" height="80" valign="middle" align="left">
                                <p style="margin-left:12px;font-size: 30px;font-family: Verdana, Geneva, Tahoma, sans-serif;">
                                <?php echo $cmpaddress['company_name'] ; ?><br/>
                                    <span style="color:#54504b; font-weight:500;font-size: 30px;line-height: 22px;display: block;"><?php echo character_limiter($cmpaddress['cmp_address'],50); ?>, <?php echo $cmpaddress['cmp_city']; ?>,<?php echo $cmpaddress['cmp_state']; ?>, <?php echo $cmpaddress['cmp_pincode']; ?></span>
                                </p>
                            </th>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td width="50%" height="28" align="left" style="border-top:1px solid #909090;border-bottom:1px solid #909090; border-right:1px solid #909090; padding: 4px;"><strong> Date: </strong></td>
                                        <td height="28" align="center" style="border-top:1px solid #909090;border-bottom:1px solid #909090;text-align: center; padding: 4px;"><strong> CONSIGNOR COPY </strong></td>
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
                                                    <td align="left" height="28" colspan="2 " style="border-right:1px solid #909090; text-align: center; padding: 4px;"><strong> Shipment Details</strong></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 " style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 4px;"><span>No of Pkgs: </span></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 " style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 4px;"><span>Decl Values: </span></td>
                                                </tr>
                                                <tr>
                                                    <td align="left" colspan="2 " style="border-top:1px solid #909090;border-right:1px solid #909090; padding: 4px;"><span>Total Wt: </span></td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td valign="top" align="left" width="60%" style="padding: 4px;"><strong>Order Id: </strong> </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border-top:1px solid #909090;">
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <tr>
                                            <td valign="top" height="28" align="left" colspan="2" style="padding: 4px;"><strong> Sender Details </strong></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style=" border-top:1px solid #909090; padding: 4px;"><span>Name:</span> </td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style="border-top:1px solid #909090; padding: 4px;"><span>Company:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" height="100" colspan="2" style="border-top:1px solid #909090; padding: 4px;"><span>Address:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top" align="left" colspan="2" style="border-top:1px solid #909090; padding: 4px; "><span>Mobile:</span></td>
                                        </tr>
                                        <tr>
                                            <td align="left" style="border-right:1px solid #909090; border-top:1px solid #909090; padding: 4px;"><span>City:</span></td>
                                            <td align="left" style="border-top:1px solid #909090; padding: 4px;"><span>Pin Code:</span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" height="28" align="left" style=" border-top:1px solid #909090; padding: 4px;"><strong> Receiver Details </strong></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" colspan="2 " style="border-top:1px solid #909090; padding: 4px;"><span>Name:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" colspan="2 " style="border-top:1px solid #909090; padding: 4px; "><span>Company:</span></td>
                                        </tr>
                                        <tr>
                                            <td valign="top " align="left" height="100" colspan="2 " style="border-top:1px solid #909090; padding: 4px; "><span>Address:</span></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2 " align="left" style="border-top:1px solid #909090; padding: 4px;"><span>Mobile:</span></td>
                                        </tr>
                                        <tr>
                                            <td width="50%" align="left" style="border-right:1px solid #909090; border-top:1px solid #909090; padding: 4px; "><span>City:</span></td>
                                            <td width="50%" align="left" style="border-top:1px solid #909090; padding: 4px;"><span>Pin Code:</span></td>
                                        </tr>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" align="left" height="16" style="border-top:1px solid #909090; padding: 4px;"><span>SIGN:</span></td>
                        </tr>
                    </table>
                </th>
            </tr>
    </thead>
    </table>
<?php } } ?>