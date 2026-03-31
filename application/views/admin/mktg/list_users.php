<div class="row m-t-15">
    <div class="col-sm-12">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Ads Account Name</th>
                        <th>Ads Account ID</th>
                        <th>BM Name</th>
                        <th>BM ID</th>
                        <th>Joining URL</th>
                        <th>Backup URL</th>
                        <th>Card No</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($accounts)) {
                        $i = 1;
                        foreach ($accounts as $account) {
                            ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= ucwords($account->name); ?></td>
                                <td><?= ucwords($account->ad_account_name); ?></td>
                                <td><?= $account->ad_account_id; ?></td>
                                <td><?= ucwords($account->bm_name); ?></td>
                                <td><?= $account->bm_id; ?></td>
                                <td><?= $account->joining_url; ?></td>
                                <td><?= $account->backup_url; ?></td>
                                <td><?= $account->card_no; ?></td>
                                <td><?= ($account->status == '1') ? 'Active' : 'Inactive'; ?></td>
                                <td><a href="admin/mktg/v/edit_user/<?= $account->id;?>" class="btn btn-info btn-sm">Edit</a></td>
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
</div>