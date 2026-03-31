<?php
   $i = 1;
   foreach($orders as $order)
   {
    $oid=explode(",",$order);
    
?>
<table cellspacing="0" cellpadding="4">
        <tr>
            <td width="50%">
                <table cellspacing="0" cellpadding="0" style="padding:0px 0px; border:1px dashed black; margin:5px;">
                    <tbody>
                        <tr>
                        <td colspan="2" style="text-align:center;"><img src="<?php echo base_url().'assets/company_logo/XB_Logo.jpg'?>" width="30%" alt=""></td>
                        <td rowspan="2"  style="transform: rotate(180deg);writing-mode: vertical-lr; text-align:center; font-size:28px;" text-rotate="180" dir="rtl">
                            <h4 style="margin:0px;font-size:10px; font-weight:800; text-align:center; letter-spacing: .9px; font-family: Verdana, Geneva, Tahoma, sans-serif;font-weight: bold;"><?php echo $oid['1'];?></h4></td>
                        </tr>
                        <tr>
                        <td colspan="2" align="center">
                        <?php
                        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                        echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($oid['0'], $generator::TYPE_CODE_128)) . '" style="white-space:nowrap;margin:10px" height="30px" width="160">';
                        ?>
                        <h4 style="font-size:10px; font-weight: 800; margin: 0; font-family: Verdana, Geneva, Tahoma, sans-serif;font-weight: bold;"><?php echo $oid['0']; ?></h4>
                        </td>
                        </tr>
                    </tbody>
                </table>
            </td>
            <td width="50%">
                <table cellspacing="0" cellpadding="0" style="padding:0px 0px; border:1px dashed black; margin:5px;">
                    <tbody>
                        <tr>
                        <td colspan="2" style="text-align:center;"><img src="<?php echo base_url().'assets/company_logo/XB_Logo.jpg'?>" width="30%" alt=""></td>
                        <td rowspan="2"  style="transform: rotate(180deg);writing-mode: vertical-lr; text-align:center; font-size:28px;" text-rotate="180" dir="rtl">
                            <h4 style="margin:0px;font-size:10px; font-weight:800; text-align:center; letter-spacing: .9px; font-family: Verdana, Geneva, Tahoma, sans-serif;font-weight: bold;"><?php echo $oid['1'];?></h4></td>
                        </tr>
                        <tr>
                        <td colspan="2" align="center">
                            <?php
                        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                        echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($oid['0'], $generator::TYPE_CODE_128)) . '" style="white-space:nowrap;margin:10px" height="30px" width="160px">';
                        ?>
                        <h4 style="font-size:10px; font-weight: 800; margin: 0; font-family: Verdana, Geneva, Tahoma, sans-serif;font-weight: bold;"><?php echo $oid['0']; ?></h4>
                        </td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
</table>

   
<?php 
 $i++;
}
?>