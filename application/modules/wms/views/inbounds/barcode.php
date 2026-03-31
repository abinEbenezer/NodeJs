<table style="width:100%;padding:10px;text-align: center;vertical-align: middle;">
    <tbody>
        <tr>
            <?php for ($i = 1; $i <= $inbound->quantity; $i++) { ?>
                <td style="padding: 50px;">
                    <?php
                    $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                    echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($catalog->master_sku, $generator::TYPE_CODE_128)) . '" style="white-space:nowrap" height="60px" width="170px">';
                    ?>
                    <p><?= $catalog->product_name; ?></p>
                </td>
            <?php
                if (fmod($i, 3) == 0)
                    echo '</tr><tr>';
            } ?>
        </tr>
    </tbody>
</table>