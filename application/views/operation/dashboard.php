<div class="row">
    <div class="col-sm-12">
        <div class="row">

            <div class="col-sm-6">
                <div class="table-responsive">
                    <table class="table table-hover table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>NDR Reason</th>
                                <th>Total Count</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (!empty($ndr_data)) {
                                foreach ($ndr_data as $single) {
                                    $url =
                                        array(
                                            'filter' => array(
                                                'start_date' => '2019-10-01',
                                                'end_date' => date('Y-m-d', strtotime('tomorrow midnight') - 1),
                                                'ndr_id' => $single['ndr_ids']
                                            )
                                        );
                            ?>
                                    <tr>
                                        <td><?= $single['ndr_remarks']; ?></td>
                                        <td><?= $single['total_count']; ?></td>
                                        <td>
                                            <a href="ndr?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View Here</a>
                                            <a href="ndr/exportCSV?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="mdi mdi-download"></i></a></td>

                                        </td>


                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="3" class="text-center">No Records Found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>