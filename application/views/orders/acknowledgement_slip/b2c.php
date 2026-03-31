<style>
table, td, th {
  border: 1px solid #3a383859;
}

table {
  width: 100%;
  border-collapse: collapse;
}
th, td 
{
    padding-left:10px;
    font-size:10px;
    text-align:center;
}
h5 { font-size:11.5px;text-align:right; }
p { font-size:12px; }
img { float:left; width:90px; margin-top:2.3px; }
</style>
<img src="assets/company_logo/Logo.png"><h5>PICKUP ACKNOWLEDGEMENT RECEIPT</h5>
<p><b>Booking Details: <?=$order[0]['name']; ?>-<?=$order[0]['phone']; ?>  <br>
                </b>
</p>
                
<table cellspacing="0" cellpadding="0" width="384px">
        <tbody>
        <tr>
            <th>S. No.</th>
            <th>AWB No. </th>
            <th>Order Date</th>
            <th>Origin Pincode </th>
            <th>Destination Pincode </th>
        </tr>
        <?php foreach($order as $k=> $row ){ 
            $awb = json_decode($row['awb_numbers']);
        ?>
        <tr>
            <td><?= $k+1; ?> </td>
            <td><?= $awb->awb_numbers[0]; ?> </td>
            <td><?=date('d-m-Y', $order[0]['order_date']); ?></td>
            <td><?=$order[0]['origin_pincode']; ?> </td>

            <td><?=$order[0]['destination_pincode']; ?> </td>
        </tr>
        <?php } ?>
    </tbody>
</table>