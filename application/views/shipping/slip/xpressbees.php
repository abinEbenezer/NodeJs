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

<table style="width: 100%;">
    <tbody>
        <tr>
            <td style="margin-top: 0px; text-align: center;">
                <p><b>CARGO SLIP</b></p>
            </td>
        </tr>
    </tbody>
</table>

<table style="width: 100%; border-bottom: 2px solid; margin-top: 20px;">
    <tbody>
        <tr>
            <td style="margin-top: 0px; display: block; width: 48%;">
                <p><b>To:</b></p>
                <p><b><?= ucwords($order_info->shipping_fname . ' ' . $order_info->shipping_lname); ?></b></p>
                <?php if (!empty($order_info->shipping_company_name)) { ?>
                    <p><?= ucwords($order_info->shipping_company_name); ?></p>
                <?php } ?>
                <p><?= ucwords($order_info->shipping_address) ?> </p>
                <p><?= ucwords($order_info->shipping_address_2) ?> </p>
                <p><?= ucwords($order_info->shipping_city . ', ' . $order_info->shipping_state . ', ' . $order_info->shipping_country . ' - ' . $order_info->shipping_zip) ?> </p>
            </td>

            <!-- <td style="margin-top: 0px; width:48%; vertical-align: top;">
                <p><b>From:</b></p>
                <p><b><?= ucwords($order_info->shipping_fname . ' ' . $order_info->shipping_lname); ?></b></p>
                <?php if (!empty($order_info->shipping_company_name)) { ?>
                    <p><?= ucwords($order_info->shipping_company_name); ?></p>
                <?php } ?>
                <p><?= ucwords($order_info->shipping_address) ?> </p>
                <p><?= ucwords($order_info->shipping_address_2) ?> </p>
                <p><?= ucwords($order_info->shipping_city . ', ' . $order_info->shipping_state . ', ' . $order_info->shipping_country . ' - ' . $order_info->shipping_zip) ?> </p>
            </td> -->
        </tr>
    </tbody>
</table>


<table style="width: 100%;padding: 10px;border-collapse: collapse; margin-top: 20px;">
    <thead>
        <tr>
            <th style="text-align:center;border: 1px solid black;">Shipping Fees</th>
            <th style="text-align:center;border: 1px solid black;">Updated Fees</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="text-align:center;border: 1px solid black;">
                &#8377;<?= round($shipment->total_fees, 2); ?>
            </td>
            <td style="text-align:center;border: 1px solid black;">
                &#8377;<?= round($shipment->updated_charges, 2); ?>
            </td>
        </tr>
    </tbody>
</table>


<footer>
    <div style="width:4.15in;height:0.02in;border-bottom: 1px solid;"></div>
    <p style="font-size:7px;">
        This is computer generated document,hence does not required signature.<br>
        <b>Note:</b> All disputes are subject to Delhi jurisdiction.Goods once sold will only be taken back or exchanged as per the store's exchange/return policy
    </p>
</footer>