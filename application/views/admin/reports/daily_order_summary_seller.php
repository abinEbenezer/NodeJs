<table class=" table table-secondary p-t-0">
    <thead>
        <tr>
            <th>Seller Name</th>
            <th>Shipment Picked</th>
            <th>In Transit</th>
            <th>Exception</th>
            <th>Delivered</th>
            <th>RTO</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (!empty($shipments)) {
            foreach ($shipments as $shipment) {
              
                ?>
                <tr>
                    <td><?= $shipment->fname;?> <?= $shipment->lname;?> (<?= $shipment->company_name;?>)</td>
                    <td><?= $shipment->total; ?></td>
                    <td><?= $shipment->in_transit; ?> (<?= ($shipment->in_transit > 0) ? round(($shipment->in_transit / $shipment->total) * 100, 2) : 0; ?>%)</td>
                    <td><?= $shipment->exception; ?> (<?= ($shipment->exception > 0) ? round(($shipment->exception / $shipment->total) * 100, 2) : 0; ?>%)</td>
                    <td><?= $shipment->delivered; ?> (<?= ($shipment->delivered > 0) ? round(($shipment->delivered / $shipment->total) * 100, 2) : 0; ?>%)</td>
                    <td><?= $shipment->rto; ?> (<?= ($shipment->rto > 0) ? round(($shipment->rto / $shipment->total) * 100, 2) : 0; ?>%)</td>
                </tr>
                <?php
            }
        } else {
            ?>
            <tr>
                <td colspan="6" class="text-center">No Records Found</td>
            </tr>
        <?php } ?>
    </tbody>
</table>
