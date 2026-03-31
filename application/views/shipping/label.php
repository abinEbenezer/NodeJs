<?php
$i = '1';

foreach ($shipments as $order) {
    if ($format == 'thermal') {
        $html = '<div style="width: 100%; height: 100%; padding: 15px;height:6.20in;border: 2px solid;">';
    } else {
        if ($i % 2 == 0)
            $float = 'float:right';
        else
            $float = 'float:left';

        $html = '<div style="width: 48%; height: 48%; border: 1px solid; margin: 2px; margin-bottom:20px; ' . $float . '" >';
    }
    echo $html;
    $order_info = $order->order;
    $shipment = $order->shipment;
    $products = $order->products;
    $courier = $order->courier;
    $warehouse = $order->warehouse;
    $rto_warehouse = $order->rto_warehouse;
    $company = $order->company;
    $user = $order->user;
    $company_user = $order->company_user;
    $aftership = $order->aftership;



    if ($shipment->label != '') {
        $label_path = base_url() . 'assets/labels/standard/' . $shipment->label;
        if ($format == 'thermal')
            echo "<img src='{$label_path}'>";
        else
            echo "<img src='{$label_path}' style='height:100%; width: 100%;'>";
    } else {
        include VIEWPATH . 'shipping/label/xpressbees.php';
        /*switch ($courier->id) {
            case '1':
            case '2':
            case '3':
            case '4':
            case '5':
            case '6':
            case '7':
            case '9':
                include VIEWPATH . 'shipping/label/xpressbees.php';
                break;
            default:
                include VIEWPATH . 'shipping/label/common.php';
        }*/
    }
?>

    </div>
<?php
    $i++;
}
?>