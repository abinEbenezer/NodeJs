<!DOCTYPE html
    <head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>B2B</title>

<link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.7.1/css/all.css">
</head>

<body>
    <?php
    $copies = ['Shipper Copy', 'Consignee Copy', 'Account Copy', 'POD Copy'];
    foreach ($shipments as $shipment) {
        foreach ($copies as $copy) {
    ?>

            <table style="border-collapse:collapse; margin: 0 auto; margin-top:  6pt;" cellspacing="0">
                <tr style="height:31pt">
                    <td style="width:597pt;border-top-style:solid;border-top-width:2pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt; padding-bottom: 6pt; padding-left: 6pt;"
                        colspan="15" rowspan="2">
                        <p style="text-align: left; padding-bottom: 6pt; padding-left: 6pt;">
                            <span>
                                <table border="0" cellspacing="0" cellpadding="0">
                                    <tr>
                                        <td><img width="150" height=""
                                                src="https://stage.ship.xpressbees.com/assets/company_logo/Logo.png" />
                                        </td>
                                        <td>
                                            <p class="s1"
                                                style="padding-left: 10pt;padding-right: 278pt;text-align: left;padding-top: 15pt;">&nbsp;&nbsp;
                                                Busybees Logistics Solutions Pvt.Ltd.Cerebrum IT Park,B1,Kalayni
                                                Nagar,Pune-411014</p>
                                        </td>

                                    </tr>
                                </table>
                            </span>
                        </p>

                    </td>
                    <td
                        style="width:88pt;border-top-style:solid;border-top-width:2pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt">
                        <p style="padding-top: 1pt;text-align: left;"><br /></p>
                        <p class="s2" style="padding-left: 3pt;text-align: left;">ORIGIN HUB</p>
                    </td>
                    <td
                        style="width:89pt;border-top-style:solid;border-top-width:2pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt">
                        <p style="padding-top: 1pt;text-align: left;"><br /></p>
                        <p class="s2" style="padding-left: 3pt;text-align: left;">DESTINATION HUB</p>
                    </td>
                </tr>
                <tr style="height:30pt">
                    <td
                        style="width:88pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt">
                        <p style="padding-top: 1pt;text-align: left;"><br /></p>
                        <p class="s1" style="padding-left: 3pt;text-align: left;"><?= $hubdetail['hubname'] ?> </p>
                    </td>
                    <td
                        style="width:89pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt">
                        <p style="padding-top: 1pt;text-align: left;"><br /></p>
                        <p class="s1" style="padding-left: 3pt;text-align: left;"><?= $hubdetail['hubname'] ?></p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="border-left-style:solid;border-left-width:2pt;" rowspan="1" colspan="10">
                        <p class="s1"
                            style="padding-top: 3pt;padding-right: 4pt;text-align: center;  letter-spacing: 10px;">
                            S H I P P
                            E R</p>
                    </td>

                    <td style="border-left-style:solid;border-left-width:1pt;" rowspan="1" colspan="5">
                        <p class="s1"
                            style="padding-top: 3pt;padding-right: 4pt;text-align: center;  letter-spacing: 10px;">
                            C O N S I
                            G N E E </p>
                    </td>

                    <td style="border-left-style:solid;border-left-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="10">
                        <p class="s1"
                            style="padding-top: 3pt;padding-right: 1pt;text-align: center;  letter-spacing: 10px;">
                            SFC CARGO
                        </p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:261pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="10">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">Customer
                            Code : </p>
                    </td>
                    <td style="width:336pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="5">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">Customer
                            Code : </p>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p class="s1" style="padding-top: 3pt;text-align: center;">SHIPMENT
                            DETAILS</p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="border-left-style:solid;border-left-width:2pt" colspan="10">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">Company :
                        <?= $shipment['consigner_fname'] . $shipment['consigner_lname']; ?></p>
                    </td>
                    <td style="border-left-style:solid;border-left-width:1pt;" colspan="5">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">Company :  
                             <?= $shipment['shipping_company_name']; ?>
                        </p>
                    </td>
                    <td style="width:88pt;border-left-style:solid;border-left-width:1pt;">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">No of Pkgs
                        </p>
                    </td>
                    <td
                        style="width:89pt;border-left-style:solid;border-left-width:1pt;border-right-style:solid;border-right-width:2pt">
                        <p style="text-align: left;"><br /> <?= $shipment['no_of_boxes']; ?></p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:261pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="10">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            Sender : <?= $shipment['consigner_fname'] . $shipment['consigner_lname']; ?>
                        </p>
                    </td>
                    <td style="width:336pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="5">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">
                            Receiver : <?= $shipment['shipping_fname'] . $shipment['shipping_lname']; ?>
                        </p>
                    </td>
                    <td
                        style="width:88pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">
                            Decl Value
                        </p>
                    </td>
                    <td
                        style="width:89pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">
                            <?= $shipment['decl_value']; ?>
                        </p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:261pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="10">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            Address : <?= $shipment['consigner_address']; ?>
                        </p>
                    </td>
                    <td style="width:336pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="5">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">
                            Address : <?= $shipment['shipping_address']; ?>
                        </p>
                    </td>
                    <td
                        style="width:88pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">
                            Actual Wt(kg)
                        </p>
                    </td>
                    <td
                        style="width:89pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt">
                        <p style="text-align: left;"><br /> <?= $shipment['order_weight'] / 1000; ?></p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:98pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="4">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            City : <?= $shipment['consigner_city']; ?>
                        </p>
                    </td>
                    <td style="width:163pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="6">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            Pincode : <?= $shipment['consigner_zip']; ?>
                        </p>
                    </td>
                    <td style="width:195pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">
                            City : <?= $shipment['shipping_city']; ?>
                        </p>
                    </td>
                    <td style="width:141pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">
                            Pincode : <?= $shipment['shipping_zip']; ?>
                        </p>
                    </td>
                    <td
                        style="width:88pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">
                            DIM Wt(kg)
                        </p>
                    </td>
                    <td
                        style="width:89pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt">
                        <p style="text-align: left;"><br /> &nbsp;<?= $shipment['dimweight']; ?> </p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:98pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="4">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            Mobile No. : <?= $shipment['consigner_phone']; ?>
                        </p>
                    </td>
                    <td style="width:163pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="6">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            GST No : <?= $shipment['gst_number']; ?>
                        </p>
                    </td>
                    <td style="width:195pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">
                            Mobile No. : <?= $shipment['shipping_phone']; ?> 
                        </p>
                    </td>
                    <td style="width:141pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">
                            GST No : <?= $shipment['shipping_gst_number']; ?>
                        </p>
                    </td>
                    <td
                        style="width:88pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">
                            Charged Wt(kg)
                        </p>
                    </td>
                    <td
                        style="width:89pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt">
                        <p style="text-align: left;"><br /> &nbsp;<?= $shipment['charged_weight']; ?> </p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:261pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="10">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            E-mail :
                        </p>
                    </td>
                    <td style="width:336pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="5">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">
                            E-mail :
                        </p>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p class="s1" style="padding-top: 3pt;padding-left: 44pt;text-align: left;">
                            AMT TO BE COLLECTED
                        </p>
                    </td>
                </tr>
                <tr style="height:26pt">
                    <td
                        style="width:42pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt">
                        <p style="text-align: left;"><br /></p>
                        <p class="s1" style="padding-left: 4pt;text-align: left;">
                            Origin
                        </p>
                    </td>
                    <td
                        style="width:24pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt">
                        <p style="text-align: left;"><br /></p>
                        <p class="s1" style="padding-left: 4pt;text-align: left;">Sc</p>
                    </td>
                    <td style="width:32pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">
                        <p style="text-align: left;"><br /></p>
                        <p class="s1" style="padding-left: 4pt;text-align: left;">Dst.</p>
                    </td>
                    <td style="width:48pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <p style="text-align: left;"><br /></p>
                        <p class="s1" style="padding-left: 4pt;text-align: left;">Sc</p>
                    </td>
                    <td style="width:59pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">
                        <p style="text-align: left;"><br /></p>
                        <p class="s1" style="padding-left: 4pt;text-align: left;">P/U</p>
                    </td>
                    <td
                        style="width:56pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt">
                        <p style="text-align: left;"><br /></p>
                        <p class="s1" style="padding-left: 3pt;text-align: left;">W/I</p>
                    </td>
                    <td style="width:336pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt; text-align: center;"
                        colspan="5" rowspan="3">
                        <?php
                        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                        echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($shipment['parent_awb_number'], $generator::TYPE_CODE_128)) . '"style="width: 300px;margin: 0 auto;">';
                        ?>
                        <br /><span class="s4" style="text-align: center;"><?= $shipment['parent_awb_number'] ?></span>

                        <!-- <img src="https://static.vecteezy.com/system/resources/thumbnails/005/449/913/small_2x/barcode-on-white-background-illustration-vector.jpg"
                    style="width: 300px;margin: 0 auto;" />
                <p class="s4" style="text-align: center;">94447180000075</p> -->

                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt;"
                        rowspan="1" colspan="15">
                        <p style="text-align: left;"><br /></p>
                        <p class="s1" style="padding-left: 3pt;text-align: left;">FTC</p>
                    </td>
                </tr>
                <tr style="height:26pt">
                    <td
                        style="width:42pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt">
                        <p style="text-align: left;"><br /></p>
                    </td>
                    <td
                        style="width:24pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt">
                        <p style="text-align: left;"><br /></p>
                    </td>
                    <td style="width:32pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">
                        <p style="text-align: left;"><br /></p>
                    </td>
                    <td style="width:48pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <p style="text-align: left;"><br /></p>
                    </td>
                    <td style="width:59pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">
                        <p style="text-align: left;"><br /></p>
                    </td>
                    <td
                        style="width:56pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt">
                        <p style="text-align: left;"><br /></p>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p style="text-align: left;"><br /></p>
                        <p class="s1" style="padding-left: 3pt;text-align: left;">VTC</p>
                    </td>
                </tr>
                <tr style="height:36pt">
                    <td style="width:98pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="4">
                        <p class="s3" style="padding-left: 7pt;text-align: left;  padding-top: 10pt;">
                            <i class="fa-regular fa-square-check"></i>
                            <span class="s1">DOX</span>
                        </p>
                    </td>
                    <td style="width:163pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="6">

                        <p class="s3" style="padding-left: 7pt;text-align: left;  padding-top: 10pt;">
                            <i class="fa-regular fa-square-check"></i>
                            <span class="s1">NON DOX</span>
                        </p>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p style="padding-top: 4pt;text-align: left;"><br /></p>
                        <p class="s2" style="padding-left: 57pt;text-align: left;">BOOKING MODE</p>
                    </td>
                </tr>
                <tr style="height:22pt">
                    <td style="width:98pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="4">
                        <p class="s1" style="padding-top: 6pt;padding-left: 4pt;text-align: left;">P/U Date:
                        </p>
                    </td>
                    <td style="width:163pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="6">
                        <p class="s1" style="padding-top: 6pt;padding-left: 4pt;text-align: left;">Time :</p>
                    </td>
                    <td style="width:336pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="5">
                        <p class="s2" style="padding-top: 6pt;text-align: center;">SHIPMENT DIMENSION (cm.)</p>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p class="s3" style="padding-top: 6pt;padding-left: 6pt;text-align: left;">
                            <i class="fa-solid fa-square-check"></i>
                            <span class="s1">Credit</span>
                        </p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:98pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="4">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            P/U Emp# :
                        </p>
                    </td>
                    <td style="width:163pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="6">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            Ship Date :
                        </p>
                    </td>
                    <td style="width:195pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <p class="s1" style="padding-top: 3pt;text-align: center;">
                            Dimension
                        </p>
                    </td>
                    <td style="width:141pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">
                        <p class="s1" style="padding-top: 3pt;text-align: center;">
                            No. of Pcs.
                        </p>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p class="s2" style="padding-top: 3pt;padding-left: 54pt;text-align: left;">
                            TRANSPORTER ID
                        </p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:98pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="4">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            Name
                        </p>
                    </td>
                    <td style="width:163pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="6">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            Sign
                        </p>
                    </td>
                    <td style="width:195pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <?php
                        if (!empty($shipment['orderProducts'][0])) {
                            $val = $shipment['orderProducts'][0]; // Access the first element
                            ?>
                            <p style="text-align: left;"> <?= $val->product_length . 'x' . $val->product_breadth . 'x' . $val->product_height ?> </p>
                            <?php
                        }
                        ?>

                    </td>
                    <td style="width:141pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">

                        <?php
                        if (!empty($shipment['orderProducts'][0])) {
                            $val = $shipment['orderProducts'][0]; // Access the first element
                            ?>
                            <p style="text-align: left;"> <?= $val->product_qty ?> </p>
                            <?php
                        }
                        ?>                        
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p class="s1" style="padding-top: 3pt;padding-left: 52pt;text-align: left;">

                        </p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:261pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="10">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            Shipper&#39;s Name :
                        </p>
                    </td>
                    <td style="width:195pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <?php
                        if (!empty($shipment['orderProducts'][1])) {
                            $val = $shipment['orderProducts'][1]; // Access the first element
                            ?>
                            <p style="text-align: left;"> <?= $val->product_length . 'x' . $val->product_breadth . 'x' . $val->product_height ?> </p>
                            <?php
                        }
                        ?>
                    </td>
                    <td style="width:141pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">
                        <?php
                        if (!empty($shipment['orderProducts'][1])) {
                            $val = $shipment['orderProducts'][1]; // Access the first element
                            ?>
                            <p style="text-align: left;"> <?= $val->product_qty ?> </p>
                            <?php
                        }
                        ?>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p class="s2" style="padding-top: 3pt;padding-right: 1pt;text-align: center;">
                            PAN NO.
                        </p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:261pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="10">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">
                            Shipper&#39;s Sign :
                        </p>
                    </td>
                    <td style="width:195pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <?php
                        if (!empty($shipment['orderProducts'][2])) {
                            $val = $shipment['orderProducts'][2]; // Access the first element
                            ?>
                            <p style="text-align: left;"> <?= $val->product_length . 'x' . $val->product_breadth . 'x' . $val->product_height ?> </p>
                            <?php
                        }
                        ?>
                    </td>
                    <td style="width:141pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">
                        <?php
                        if (!empty($shipment['orderProducts'][2])) {
                            $val = $shipment['orderProducts'][2]; // Access the first element
                            ?>
                            <p style="text-align: left;"> <?= $val->product_qty ?> </p>
                            <?php
                        }
                        ?> 
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p class="s1" style="padding-top: 3pt;padding-right: 1pt;text-align: center;">
                        </p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:98pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="4">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">PPWK
                            RECEIVED</p>
                    </td>
                    <td style="width:163pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="6" rowspan="3">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">Special
                            Instructions</p>
                    </td>
                    <td style="width:195pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <?php
                        if (!empty($shipment['orderProducts'][3])) {
                            $val = $shipment['orderProducts'][3]; // Access the first element
                            ?>
                            <p style="text-align: left;"> <?= $val->product_length . 'x' . $val->product_breadth . 'x' . $val->product_height ?> </p>
                            <?php
                        }
                        ?>
                    </td>
                    <td style="width:141pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">
                        <?php
                        if (!empty($shipment['orderProducts'][3])) {
                            $val = $shipment['orderProducts'][3]; // Access the first element
                            ?>
                            <p style="text-align: left;"> <?= $val->product_qty ?> </p>
                            <?php
                        }
                        ?> 
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p class="s2" style="padding-top: 3pt;padding-right: 1pt;text-align: center;">PO NO.
                        </p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:98pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="4">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">Tax Invoice
                        </p>
                    </td>
                    <td style="width:195pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <?php
                        if (!empty($shipment['orderProducts'][4])) {
                            $val = $shipment['orderProducts'][4]; 
                            ?>
                            <p style="text-align: left;"> <?= $val->product_length . 'x' . $val->product_breadth . 'x' . $val->product_height ?> </p>
                            <?php
                        }
                        ?>
                    </td>
                    <td style="width:141pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">
                        <?php
                        if (!empty($shipment['orderProducts'][4])) {
                            $val = $shipment['orderProducts'][4]; 
                            ?>
                            <p style="text-align: left;"> <?= $val->product_qty ?> </p>
                            <?php
                        }
                        ?> 
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p style="text-align: left;"><br /></p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:98pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="4">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">Declaration
                        </p>
                    </td>
                    <td style="width:195pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <p class="s1" style="padding-top: 3pt;text-align: center;">Total</p>
                    </td>
                    <td style="width:141pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2">
                        <p style="text-align: left;"><br /> <?= $shipment['totalproductsum']; ?></p>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p style="text-align: left;"><br /></p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:98pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="4">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">E-waybill
                        </p>
                    </td>
                    <td style="width:163pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:2pt;border-right-style:solid;border-right-width:1pt"
                        colspan="6" rowspan="6">
                        <p style="text-align: left;"><br /></p>
                        <p class="s2" style="padding-left: 4pt;line-height: 8pt;text-align: left;">Date of
                            Print: <?= date('Y-m-d H:i:s'); ?> <span class="s1"></span></p>
                        <p class="s2" style="padding-left: 4pt;line-height: 8pt;text-align: left;">Print
                            Location: <?= $shipment['shipping_city']; ?> <span class="s1"></span></p>
                        <p style="padding-left: 4pt;line-height: 8pt;text-align: left;"><a
                                href="mailto:Souvik.Basu@xpressbees.com"
                                style=" color: black; font-family:Arial, sans-serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 7.5pt;"
                                target="_blank">Printed By: <?= $shipment['shipping_fname'] . $shipment['shipping_lname']; ?> </p>
                    </td>
                    <td style="width:336pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="5">
                        <p style="text-align: left;"><br /></p>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p style="text-align: left;"><br /></p>
                    </td>
                </tr>
                <tr style="height:15pt">
                    <td style="width:98pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="4">
                        <p class="s1" style="padding-top: 3pt;padding-left: 4pt;text-align: left;">Add&#39;l
                            Doc</p>
                    </td>
                    <td style="width:336pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="5">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">Contain</p>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p style="text-align: left;"><br /></p>
                    </td>
                </tr>
                <tr style="height:15pt">
                    <td style="width:98pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:2pt;border-bottom-style:solid;border-bottom-width:2pt;border-right-style:solid;border-right-width:1pt"
                        colspan="4" rowspan="4">
                        <p style="text-align: left;"><br /></p>
                        <p class="s2" style="padding-left: 4pt;text-align: left;"> <?= strtoupper($copy); ?></p>
                    </td>
                    <td style="width:336pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="5">
                        <p class="s2" style="padding-top: 3pt;text-align: center;">FOR USE AT THE TIME OF
                            DELIVERY</p>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p style="text-align: left;"><br /></p>
                    </td>
                </tr>
                <tr style="height:15pt">
                    <td style="width:195pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">Name</p>
                    </td>
                    <td style="width:141pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:2pt;border-right-style:solid;border-right-width:1pt"
                        colspan="2" rowspan="3">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">Stamp</p>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="1" colspan="15">
                        <p style="text-align: left;"><br /></p>
                    </td>
                </tr>
                <tr style="height:15pt">
                    <td style="width:195pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:1pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">Signature
                        </p>
                    </td>
                    <td style="width:177pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:2pt;border-right-style:solid;border-right-width:2pt"
                        rowspan="2" colspan="15">
                        <p style="text-align: left;"><br /></p>
                    </td>
                </tr>
                <tr style="height:16pt">
                    <td style="width:195pt;border-top-style:solid;border-top-width:1pt;border-left-style:solid;border-left-width:1pt;border-bottom-style:solid;border-bottom-width:2pt;border-right-style:solid;border-right-width:1pt"
                        colspan="3">
                        <p class="s1" style="padding-top: 3pt;padding-left: 3pt;text-align: left;">Date</p>
                    </td>
                </tr>
            </table>
    <?php }
    } ?>
</body>

</html>

