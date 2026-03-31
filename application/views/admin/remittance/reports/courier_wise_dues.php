<div class="row m-t-10">
    <p> - Includes only COD Delivered Orders</p>
    <div class="table-responsive">
        <table class="table table-hover table-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Courier Name</th>
                    <th>Expected Due</th>
                    <th>Download</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($records)) {
                    $i = 1;
                    foreach ($records as $record) {
                        ?>
                        <tr>
                            <td><?= $i; ?></td>
                            <td><?= $record->courier_name; ?></td>
                            <td><?= round($record->due_total); ?></td>
                            <td><a href="admin/remittance/exportExpectedDues/courier/<?= $record->courier_id; ?>" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a></td>
                        </tr>
                        <?php
                        $i++;
                    }
                }
                ?>

            </tbody>
        </table>
    </div>
</div>