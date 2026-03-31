<?php
$count = count($shipments) - 1;
$total_row =count($shipments);

//echo '<table width="100%" border="0" cellspacing="0" cellpadding="0"> <tbody> <tr> <td>'
foreach ($shipments as $k => $order) {
    $current_row= $k+1;
    //$next = ($k < $count) ? true : false;
   
// echo $total_row;
//     pr($order,1);
    include VIEWPATH . 'shipping/label/b2ch.php';
    echo '<div style="page-break-before: always;"></div>';  
    // if ($current_row % 2 == 0) 
    // { 
        
    //   }
    
}
echo '<div style="page-break-before: always;"></div>';
?>