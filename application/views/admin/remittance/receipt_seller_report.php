<div class="row">
    <div class="table-responsive">
        <table class="table table-hover table-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Company Name</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($records)){ $i = 1;
                    foreach ($records as $record) {?>
                        <tr>
                            <td><?= $i; ?></td>
                            <td><?= !empty($record->user_company) ? $record->user_company : $record->user_fname.' '.$record->user_lname; ?></td>
                            <td><?= $record->receipt_amount; ?></td>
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