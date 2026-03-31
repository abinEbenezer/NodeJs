<?php
$item='';
 if(isset($order->business_type) && $order->business_type =='B2C_section') 
{
    
    $business_type= 'B2C';
        $invoice = $order->invoice ?? [];
        foreach($order->products as $k=> $p){ 
            $item .="<ul>";
            $item .="<li>Item Name: <span>".$p['product_name'] ?? ''."</span></li>";
            $item .="<li>Item Quantity: <span>".$p['product_qty'] ?? ''."</span></li>";
            $item .="<li>SKU Code: <span>".$p['product_sku'] ?? ''."</span></li>";
            $item .="</ul>";
        }
        $item .="<ul>";
        $item .="<li>Item Weight: <span>".$order->weight ?? ''."</span></li>";
        $item .="<li>Item Length: <span>".$order->length ?? ''."</span></li>";
        $item .="<li>Item Breadth: <span>".$order->breadth ?? ''."</span></li>";
        $item .="<li>Item Height: <span>".$order->height ?? ''."</span></li>";
        $item .="</ul>";


}
elseif(isset($order->business_type) && $order->business_type =='B2C_heavy_section')
{
    $business_type= 'B2C Heavy'; 
    $invoice = $order->invoice ?? [];
        foreach($order->products as $k=> $p){ 
            $item .="<ul>";
            $item .="<li>Item Name: <span>".$p['product_name'] ?? ''."</span></li>";
            $item .="<li>HSN Code: <span>".$p['product_hsn_code'] ?? ''."></span></li>";
            $item .="<li>LBH Unit: <span>". $p['product_lbh_unit'] ?? ''."</span></li>";
            $item .="<li>LBH: ".$p['product_length']."-".$p['product_breadth']."-".$p['product_height']."</li>";
            $item .="<li>Weight Unit: ". $p['product_weight_unit'] ?? ''."</li>";
            $item .="<li>Weight: ". $p['product_weight'] ?? ''."</li>";
            $item .="<li>Invoice Number: ".$invoice[$k]['invoice_number'] ?? '' ."</li>";
            $item .="<li>Invoice Date: ".$invoice[$k]['invoice_date'] ?? '' ."</li>";
            $item .="<li>Invoice Amount: ".$invoice[$k]['invoice_value'] ?? '' ."</li>";
            $item .="<li>EBN Number: ".$invoice[$k]['ebill_number'] ?? '' ."</li>";
            $item .="<li>EBN Expiry: ".$invoice[$k]['ebill_expiry_date'] ?? '' ."</li>";
            $item .="</ul>";
         } 
} 
else 
{ 
    $business_type= 'B2C'; 
    $invoice = $order->invoice ?? [];
        foreach($order->products as $k=> $p){ 
            $item .="<ul>";
            $item .="<li>Item Name: <span>".$p['product_name'] ?? ''."</span></li>";
            $item .="<li>HSN Code: <span>".$p['product_hsn_code'] ?? ''."></span></li>";
            $item .="<li>LBH Unit: <span>". $p['product_lbh_unit'] ?? ''."</span></li>";
            $item .="<li>LBH: ".$p['product_length']."-".$p['product_breadth']."-".$p['product_height']."</li>";
            $item .="<li>Weight Unit: ". $p['product_weight_unit'] ?? ''."</li>";
            $item .="<li>Weight: ". $p['product_weight'] ?? ''."</li>";
            $item .="<li>Invoice Number: ".$invoice[$k]['invoice_number'] ?? '' ."</li>";
            $item .="<li>Invoice Date: ".$invoice[$k]['invoice_date'] ?? '' ."</li>";
            $item .="<li>Invoice Amount: ".$invoice[$k]['invoice_value'] ?? '' ."</li>";
            $item .="<li>EBN Number: ".$invoice[$k]['ebill_number'] ?? '' ."</li>";
            $item .="<li>EBN Expiry: ".$invoice[$k]['ebill_expiry_date'] ?? '' ."</li>";
            $item .="</ul>";
        } 
} 

?>

<div class="col-md-12">
    <div class="row">
        <div class="col-lg-4">
            <div class="card mb-2">
                <div class="card-header">
                <h5 class="m-b-0">
                    Order Information
                </h5>
                </div>
                <div class="card-body summary-box">
                    <ul>
                        <li>Order ID : <span><?=$order->order_id; ?></span> </li>
                        <li>Order Type: <span><?=$order->payment_method; ?></span></li>
                    </ul>
                    </div>
                    <div class="card-header">
                        <h5 class="m-b-0">
                            Consignor Information
                        </h5>
                    </div>
                    <div class="card-body summary-box">
                    <ul>
                        <li>Consignor Name: <span><?= $order->seller_name; ?></span></li>
                        <li>Phone: <span><?= $order->seller_phone; ?></span></li>
                        <li>Pincode: <span><?= $order->seller_pincode; ?></span></li>
                        <li>City: <span><?= $order->seller_city; ?></span></li>
                        <li>State: <span><?= $order->seller_state; ?></span></li>
                        <li>Consignor Address: <span><?= $order->seller_address; ?></span> </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="m-b-0">
                        Consignee Information
                    </h5>
                </div>
                <div class="card-body summary-box">
                    <ul>
                        <li>Consignee Name: <span><?= $order->consignee_city; ?></span></li>
                        <li>Phone: <span><?= $order->consignee_phone; ?></span></li>
                        <li>Pincode: <span><?= $order->consignee_pincode; ?></span></li>
                        <li>City: <span><?= $order->consignee_city; ?></span></li>
                        <li>State: <span><?= $order->consignee_state; ?></span></li>
                        <li>Consignor Address: <span><?= $order->consignee_address; ?></span> </li>
                    </ul>
                    <h6>  <?= $business_type?> </h6>
                </div>
                <?php if(isset($order->invoice_value) || isset($order->no_of_boxes)){ ?>
                <div class="card-header">
                    <h5 class="m-b-0">  Invoices Details </h5>
                </div>
                <div class="card-body summary-box">
                    
                    <ul>
                        <!-- <li>Number of Invoices: <span></span></li> -->
                        <li>Total Shipment Declared Value:
                            <span><?= $order->invoice_value ?? ''; ?></span></li>
                        <li>Number of Items: <span><?= $order->no_of_boxes ?? '';?></span></li>
                    </ul>

                </div>
                <?php } ?>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="m-b-0">Item Details </h5>
                </div>
                <div class="card-body summary-box">
                    <?= $item; ?>
                </div>
            </div>
        </div>
    </div>
</div>