<style>
    table {
        font-size: 10px;
    }
    p {
        font-size: 10px;
        font-family: Times New Roman, serif !important;
    }
    footer {
        position: fixed;
        bottom: 0cm;
        left: 0cm;
        right: 0cm;
        height: 2cm;
    }
</style>
<table style="width: 100%;border-bottom: 2px solid;">
    <tbody>
        <tr>
            <td style="margin-top: 0px;display: block; width: 60%">
                <p><b>To:</b></p>
                <p><b><?= ucwords($order_info->shipping_fname . ' ' . $order_info->shipping_lname); ?></b></p>
                <?php if (!empty($order_info->shipping_company_name)) { ?>
                    <p><?= ucwords($order_info->shipping_company_name); ?></p>
                <?php } ?>
                <p><?= ucwords($order_info->shipping_address . ', ' . $order_info->shipping_address_2 . ', ' . $order_info->shipping_city . ', ' . $order_info->shipping_state . ', ' . $order_info->shipping_country . ' - ' . $order_info->shipping_zip) ?> </p>
                <?php if ($warehouse->hide_customer_contact == '1')
                {
                ?>
                
                <?php
                }
                else{
                ?>
                <!-- <p>MOBILE NO: <b><?= $order_info->shipping_phone; ?></b></p> -->
                <?php
                }
                ?>
            </td>
            <td style="width:40%; text-align: center;">
            <?php if (($user->is_franchise == 'yes') && ($aftership->show_label == '1') && !empty($aftership->logo)) 
            {
            ?>
            <img src="<?php echo base_url() . 'assets/aftership/' .$aftership->logo; ?>" width="150" height="30">
            <?php
            }
            else { ?>
                <img src="<?= base_url('assets/company_logo/Logo.png'); ?>" width="150" height="30">
            <?php }
            // else if (!empty($company->cmp_logo))
            // {
             ?>
            <!--<img src="<?php //echo (strpos($company->cmp_logo, "amazonaws.com") !== false) ? ($company->cmp_logo) : (base_url() . 'assets/seller_company_logo/' . $company->cmp_logo); ?>" width="80" height="80">-->
             <?php
            // }
            ?>
            </td>
        </tr>
    </tbody>
</table>
<table style="width: 100%;border-bottom: 1px solid;">
    <tbody>
        <tr>
            <td style="width:40%; text-align: center;">
                <?php if (strtolower($order_info->order_payment_type) == 'cod') { 
                    if($order_info->collectable_amount > 0){
                        $collectableamount = $order_info->collectable_amount;
                    }else{
                        $collectableamount = $order_info->order_amount;
                    }
                    ?>
                    <!-- <p style="font-size:18px;"><?= strtoupper($order_info->order_payment_type); ?></p>
                    <p style="font-size:14px;">&#8377;<?= round($collectableamount, 2); ?></p> -->
                <?php
                } elseif (strtolower($order_info->order_payment_type) == 'reverse') {
                ?>
                    <!-- <p style="font-size:18px;">PICKUP</p> -->
                <?php
                }
                else
                {
                ?>
                <!-- <p style="font-size:18px;">PAID</p> -->
                <?php
                }
                ?>
                
            </td>
            <td style="text-align:center; width: 60%">
            <?php if ($user->is_franchise == 'yes') { ?>
                <p style="text-align:center;font-size:18px;">SD</p>
                <?php
                } ?>
            </td>
        </tr>
    </tbody>
</table>
<table style="width: 100%;border-bottom: 2px solid;">
    <tbody>
        <tr>
            <td style="margin-top: 0px;display: block; width: 60%">
                
                <p><b>Order No:</b> <?= $order_info->order_id; ?></p>
                <p><b>Order Date: </b><?= date('M d, Y', $order_info->order_date) ?></p>

            </td>
            <td style="margin-top: 20px; width:40%; text-align: center;">
                <p>
                    <?php
                    $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                    echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($order_info->order_id, $generator::TYPE_CODE_128)) . '" style="white-space:nowrap" height="30px" width="85px">';
                    ?>
                </p>
                <p><?= $order_info->order_id; ?></p>
            </td>
        </tr>
    </tbody>
</table>
<!-- <table style="width: 100%;border-bottom: 0px solid;">
    <tbody>
        <tr>
            <td style="margin-top: 0px;display: block; width: 60%">
              
            <?php if (!empty($courier->delivery_area_code)) { ?>
                    <p><b>Fwd Destination Code: </b> <?= ucwords($courier->delivery_area_code); ?> </p>
                <?php } ?>
                <?php if ($user->is_franchise == 'yes') { ?>
                <p><b>Courier Name: </b>
                <?= strtoupper($courier->name); ?></p>
                <?php
                } ?>
            </td>
            <td style="margin-top: 20px; width:40%; text-align: center;">
              <p><?php
                    $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                    echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($shipment->awb_number, $generator::TYPE_CODE_128)) . '" style="white-space:nowrap" height="45px" width="185px">';
                    ?>
                </p>
               
            </td>
        </tr>
        <tr>
            <td style="margin-top: 0px;display: block; width: 60%">
              
           
            </td>
            <td style="margin-top: 20px; width:40%; text-align: center;">
              
                
                <p ><?= $shipment->awb_number; ?></p>
            </td>
        </tr>
    </tbody>
</table> -->
 <table style="width: 100%;border-bottom: 0px solid;">
    <tbody>
        <tr><td></td></tr>
        <tr>
            <td style="margin-top: 0px;display: block;">
            <?php if (!empty($courier->delivery_area_code)) { ?>
                    <p><b>Fwd Destination Code: </b> <?= ucwords($courier->delivery_area_code); ?> </p>
                <?php } ?>
                <?php if ($user->is_franchise == 'yes') { ?>
                <p><b>Courier Name: </b>
                <?= strtoupper($courier->name); ?></p>
                <?php
                } ?>
            </td> 
                </tr>
            <tr>  
            <td style="text-align:center;margin-top:20px;">
                <p><?php
                    $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                    echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($shipment->awb_number, $generator::TYPE_CODE_128)) . '" style= height="45px" width="185px">';
                    ?>
                </p>
              </td>
           </tr>
        <tr>  
            <td style="text-align:center;margin-top:20px;">
                <p><?= $shipment->awb_number; ?></p>
            </td>
        </tr>

    </tbody>

<?php if ($warehouse->hide_label_products != '1') { ?>
    <table style="width: 100%;">
    <tbody>
        <tr>
            <td align="left" style="margin-top: 0px;display: block;">
            <p>Product Details: </p>
            </td> 
            </tr>
    </tbody>
   
           </table>
    <table style="width: 100%;border-collapse: collapse;">
        <thead>
            <tr>
                <th style="text-align:center;border: 1px solid black;font-size:8px">SKU</th>
                <th style="text-align:center;border: 1px solid black;font-size:8px">Item Name</th>
                <th style="text-align:center;border: 1px solid black;font-size:8px">Qty.</th>
                <!-- <th style="text-align:center;border: 1px solid black;font-size:8px">Amount</th> -->
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($products)) {
                foreach ($products as $product) {
            ?>
                    <tr>
                        <td style="text-align:left;border: 1px solid black;font-size:8px">
                            <?= strtoupper((!empty($product->product_sku)) ? $product->product_sku : 'N/A'); ?>
                        </td>
                        <td style="text-align:left;border: 1px solid black;font-size:8px">
                            <?= ucwords($product->product_name); ?>
                        </td>
                        <td style="text-align:center;border: 1px solid black;font-size:8px">
                            <?= $product->product_qty; ?>
                        </td>
                        <!-- <td style="text-align:center;border: 1px solid black;font-size:8px">
                            &#8377;<?= round($product->product_price, 2);
                            // round($product->product_price * $product->product_qty, 2); 
                            ?>
                        </td> -->
                    </tr>
            <?php
                }
            }
            ?>
            <?php if (!empty($order_info->shipping_charges) && $order_info->shipping_charges > 0) { ?>
                <!-- <tr>
                    <td style="text-align:center;border: 1px solid black;">

                    </td>
                    <td style="text-align:center;border: 1px solid black;font-size:8px">
                        Shipping Charges
                    </td>
                    <td style="text-align:center;border: 1px solid black;">

                    </td>
                    <td style="text-align:center;border: 1px solid black;font-size:8px">
                        &#8377;<?= round($order_info->shipping_charges, 2); ?>
                    </td>
                </tr> -->
            <?php } ?>

            <?php if (!empty($order_info->cod_charges) && $order_info->cod_charges > 0) { ?>
                <!-- <tr>
                    <td style="text-align:center;border: 1px solid black;">

                    </td>
                    <td style="text-align:center;border: 1px solid black;font-size:8px">
                        COD Charges
                    </td>
                    <td style="text-align:center;border: 1px solid black;">

                    </td>
                    <td style="text-align:center;border: 1px solid black;font-size:8px">
                        &#8377;<?= round($order_info->cod_charges, 2); ?>
                    </td>
                </tr> -->
            <?php } ?>

            <?php if (!empty($order_info->discount) && $order_info->discount > 0) { ?>
                <!-- <tr>
                    <td style="text-align:center;border: 1px solid black;">

                    </td>
                    <td style="text-align:center;border: 1px solid black;font-size:8px">
                        Discount Applied
                    </td>
                    <td style="text-align:center;border: 1px solid black;">

                    </td>
                    <td style="text-align:center;border: 1px solid black;font-size:8px">
                        &#8377;<?= round($order_info->discount, 2); ?>
                    </td> -->
                </tr>
            <?php } ?>
            <!-- <tr>
                <td style="text-align:center;border: 1px solid black;">

                </td>
                <td style="text-align:center;border: 1px solid black;font-size:8px">
                    Order Total
                </td>
                <td style="text-align:center;border: 1px solid black;">

                </td>
                <td style="text-align:center;border: 1px solid black;font-size:8px">
                    &#8377;<?= round($order_info->order_amount, 2); ?>
                </td>
            </tr> -->

        </tbody>
    </table>

<?php } ?>

<table style="width:100%;">
    <tbody><tr><td align="left" style="padding-top:12px">
<footer>
<?php if ($user->is_franchise == 'yes' || $user->login_role == '1')
{
    ?>
    <?php if(empty($company_user->hide_label_name) || empty($company_user->hide_label_address) || empty($company_user->hide_label_pickup_mobile))
    {
    ?>
        <?php
        if($user->id == '77174')
        {
        ?>
            
        <?php
        }
        else
        {
            $company_user_fname=!empty($company_user->fname)?ucwords($company_user->fname):"";
            $company_user_address=!empty($company_user->address)?ucwords($company_user->address):"";
            $company_user_city=!empty($company_user->city)?ucwords($company_user->city):"";
            $company_user_country=!empty($company_user->country)?ucwords($company_user->country):"";
            $company_user_state=!empty($company_user->state)?ucwords($company_user->state):"";
            $company_user_pincode=!empty($company_user->pincode)?ucwords($company_user->pincode):"";
            $company_user_phone=!empty($company_user->phone)?ucwords($company_user->phone):"";
        if(!empty($company_user_fname) && ($warehouse->hide_label_consignor_address!='1')) {
        ?>
        
            <p>
                <b style="font-size:10px;">Consignor Information:</b><br />
                <?php if(empty($company_user->hide_label_name)){?>
                <b><?= $company_user_fname; ?></b><br />
                <?php } ?>
                <?php if(empty($company_user->hide_label_address)){?>
                <?= $company_user_address . ' ' . $company_user_city . ', ' . $company_user_state . ', ' . $company_user_country . ' - ' . $company_user_pincode; ?><br>
                <?php } ?>
                <?php if(empty($company_user->hide_label_pickup_mobile)){?>
                    <?php if($user->id == '82719'){?>
                        <?php }else{?>
                Mobile No.: <?= $company_user_phone; }} ?>
            </p>
         <?php
        }
         }
         ?>
    <?php
    }
    ?> 
<?php
}
?>
    <?php if ($warehouse->hide_label_address != '1') { ?>
        <p>
            <?php if ($shipment->is_rto_different) { ?>
                <br /><b style="font-size:10px;">Pickup Address:</b><br />
            <?php } else { ?>
                <br /><b style="font-size:10px;">Pickup and Return Address:</b><br />
            <?php } ?>
            <?= ucwords($warehouse->contact_name) . ' ' . $warehouse->address_1 . ' ' . $warehouse->address_2 . ' ' . $warehouse->city . ', ' . $warehouse->state . ', ' . $warehouse->country . ' - ' . $warehouse->zip; ?><br>
            <?php if ($warehouse->hide_label_pickup_mobile != '1') { ?>
                Mobile No.: <?= $warehouse->phone; ?>
            <?php } ?>
            <?php if (!empty($warehouse->gst_number)) { ?> &nbsp; GST No: <?= strtoupper($warehouse->gst_number) ?> <?php } ?>
        </p>
        <?php if ($shipment->is_rto_different) { ?>
            <p>
                <b style="font-size:10px;">Return Address:</b><br />
                <?= ucwords($rto_warehouse->contact_name) . ' ' . $rto_warehouse->address_1 . ' ' . $rto_warehouse->address_2 . ' ' . $rto_warehouse->city . ', ' . $rto_warehouse->state . ', ' . $rto_warehouse->country . ' - ' . $rto_warehouse->zip; ?><br>
                <?php if ($rto_warehouse->hide_label_pickup_mobile != '1') { ?>
                    Mobile No.: <?= $rto_warehouse->phone; ?>
                <?php } ?>
            </p>
        <?php } ?>
    <?php } ?>
    <?php if (!empty($warehouse->support_phone) || !empty($warehouse->support_email)) {  ?>
        <p>
            <b style="font-size:10px;">For any query please contact:</b><br />
            <?= !empty($warehouse->support_phone) ? '<b>Mobile:</b> ' . $warehouse->support_phone : '';  ?> <?= !empty($warehouse->support_email) ? ' <b>Email:</b> ' . $warehouse->support_email : '';  ?>
        </p>
    <?php } ?>
    </footer>
</td> </tr></tbody>
</table>
</table>