<div class="row m-t-15">
    <div class="col-sm-12">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($history)) {
                        $i = 1;
                        foreach ($history as $his) {
                            ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= date('Y-m-d', $his->created); ?></td>
                                <td><a href="assets/mktg_spends/<?= $his->file_name;?>" class="btn btn-info btn-sm"><i class="mdi mdi-download"></i></a></td>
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