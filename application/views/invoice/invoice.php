<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title><?php
    // if($invoice->is_franchise =='yes' && $invoice->is_rsc =='no'){
    //     $invoice_no='BLS/M/WF/';
    // }else if($invoice->is_franchise =='yes' && $invoice->is_rsc =='yes'){
    //     $invoice_no='BLS/M/WR/';
    // }
// if($invoice->order_data=='ecom'){
//     $invoice_no='BLS/MH/WE/';
// }
// else if($invoice->order_data=='cargo'){
//     $invoice_no='BLS/MH/WC/';
// }else{
//     $invoice_no='BLS/MH/WE/';
// }
?><?= $invoice_no; ?></title>

    <style>
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 1px rgba(0, 0, 0, .15);
            font-size: 16px;
            line-height: 24px;
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #555;
        }

        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }

        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }

        .invoice-box table tr td:nth-child(2) {
            text-align: right;
        }

        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.top table td.title {
            font-size: 45px;
            line-height: 45px;
            color: #333;
        }

        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }

        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }

        .invoice-box table tr.details td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
        }

        .invoice-box table tr.item.last td {
            border-bottom: none;
        }

        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }

        @media only screen and (max-width: 600px) {
            .invoice-box table tr.top table td {
                width: 100%;
                display: block;
                text-align: center;
            }

            .invoice-box table tr.information table td {
                width: 100%;
                display: block;
                text-align: center;
            }
        }

        /** RTL **/
        .rtl {
            direction: rtl;
            font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
        }

        .rtl table {
            text-align: right;
        }

        .rtl table tr td:nth-child(2) {
            text-align: left;
        }

        .line-break {
            border-bottom: 1px solid #eee;
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2" style="text-align:center;">
                    <h3><u>Tax Invoice</u></h3>
                </td>
            </tr>
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td class="title">
                                <img src="<?= base_url('assets/company_logo/Logo.png'); ?>" style="width:80%; max-width:250px; max-height: 50px;">
                            </td>

                            <td>
                                <b>Invoice #:</b><?= $invoice_no ?><br>
                                <b>Invoice Date:</b> <?= date('d M Y', $invoice->created); ?><br>
                                <?php
                                if ($invoice->first_day_month != '0' && $invoice->last_day_month != '0') {
                                ?>
                                    <b>Invoice Period:</b> <?= date('d', $invoice->first_day_month); ?> To <?= date('d M Y', $invoice->last_day_month); ?><br>
                                <?php
                                } else {
                                ?>
                                    <b>Invoice Period:</b> <?= ucwords($invoice->month) ?><br>
                                <?php
                                }
                                ?>

                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td width="50%">
                                <?php if (!empty($Xb_gst_dateils)) { 
                                      $extraState = array('Manipur', 'Nagaland', 'Andaman & Nicobar', 'Ladakh', 'Lakshadweep');
                                      if (in_array($Xb_gst_dateils->state, $extraState)) {
                                          $Xb_gst_dateils_state = 'Maharashtra';
                                      }else{
                                        $Xb_gst_dateils_state = $Xb_gst_dateils->state;
                                      }
                                      ?>
                                    <b>From:</b><br />
                                    <?= !empty($Xb_gst_dateils->company_name) ? ucwords(strtolower($Xb_gst_dateils->company_name)) : ''; ?><br>
                                    <?= !empty($Xb_gst_dateils->address) ? ucwords($Xb_gst_dateils->address) : ''; ?><br>
                                    <?= !empty($Xb_gst_dateils->city) ? ucwords($Xb_gst_dateils->city) : ''; ?><br />
                                    <?= !empty($Xb_gst_dateils_state) ? ucwords($Xb_gst_dateils_state) : ''; ?> - <?= !empty($Xb_gst_dateils->pincode) ? ucwords($Xb_gst_dateils->pincode) : ''; ?><br />
                                    GSTIN: <?= !empty($Xb_gst_dateils->gstin_number) ? ucwords($Xb_gst_dateils->gstin_number) : ''; ?><br />
                                    CIN: U74999PN2015PTC156176
                                <?php } else { ?>
                                    BusyBees Logistics Solutions Pvt. Ltd.<br>
                                    Unit 1A & 501A, Building B-1,<br>
                                    Cerebrum IT Park, Kalyani Nagar,<br>
                                    Vadgaonsheri, Pune Maharashtra 411014<br>
                                    GSTIN: 27AAGCB3904P1ZD<br>
                                    CIN: U74999PN2015PTC156176

                                <?php } ?>
                            </td>

                            <td style="max-width:40%">
                                <b>To:</b><br />
                                <?= !empty($company->company_name) ? ucwords($company->company_name) : ''; ?><br>
                                <?= !empty($company->cmp_address) ? ucwords($company->cmp_address) : ''; ?><b r>
                                    <?= !empty($company->cmp_city) ? ucwords($company->cmp_city) : ''; ?><br />
                                    <?= !empty($company->cmp_state) ? ucwords($company->cmp_state) : ''; ?> - <?= !empty($company->cmp_pincode) ? ucwords($company->cmp_pincode) : ''; ?><br />
                                    GSTIN: <?= !empty($company->cmp_gstno) ? ucwords($company->cmp_gstno) : ''; ?><br />
                                    <?= !empty($user->phone) ? 'Mobile: ' . $user->phone : ''; ?><br />
                                    <!-- Place of supply: <?= !empty($place_of_supply) ? ucwords($place_of_supply) : ''; ?><br />
                                    State Code: <?= !empty($state_code) ? ucwords($state_code) : ''; ?><br /> -->
                                   <?php if (in_array($Xb_gst_dateils->state, $extraState)) { ?>
                                    Place of supply: Maharashtra <br />
                                    State Code: 27
                                <?php }else {  ?>
                                   
                                    Place of supply: <?= !empty($Xb_gst_dateils->state) ? ucwords($Xb_gst_dateils->state) : ''; ?><br />
                                    State Code: <?= !empty($Xb_gst_dateils->gstin_number) ? substr($Xb_gst_dateils->gstin_number, 0, 2) : ''; ?>
                                <?php } ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>


            <tr class="heading">
                <td>
                    Description
                </td>

                <td>
                    Amount
                </td>
            </tr>

            <tr class="item">
                <td>
                    <?php
                    echo ($invoice->order_data == 'ecom') ? 'Shipping Charges (HSN Code - 996812)' : 'Transportation Charges (HSN Code - 996812)';
                    ?>
                </td>

                <td>
                    &#8377;<?= $invoice->pre_gst; ?>
                </td>
            </tr>

            <tr class="item">
                <td>
                    IGST @ 18%
                </td>

                <td>
                    &#8377;<?= $invoice->igst; ?>
                </td>
            </tr>

            <tr class="item last">
                <td>
                   SGST/UTGST @ 9%
                </td>

                <td>
                    &#8377;<?= $invoice->sgst; ?>
                </td>
            </tr>
            <tr class="item last">
                <td>
                    CGST @ 9%
                </td>

                <td>
                    &#8377;<?= $invoice->cgst; ?>
                </td>
            </tr>

            <tr class="total">
                <td></td>

                <td>
                    Net Payable: &#8377;<?= $invoice->total_amount; ?>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="line-break">
                </td>
            </tr>

            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                Kindly remit the net payable amount to the below mentioned account (Ignore if already paid):<br /><br />
                                <b>Kindly Login to https://ship.xpressbees.com using your registered user ID and password and recharge your wallet with net payable amount.</b>
                            </td>
                            <td style="vertical-align: bottom;">
                                <img src="<?= base_url('assets/img/xbsignature.jpg'); ?>" style="max-width: 200px; max-height: 150px;">
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="line-break">
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center;">
                    <small><b>Regd. Office:</b> BusyBees Logistics Solutions Private Limited Unit 1A & 501A, Building B-1, Cerebrum IT Park, Kalyani Nagar, Vadgaonsheri, Pune 411014 <br /></small>
                    <small>This is a computer generated invoice no signature is required</small>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>