<style>
    .modal_scroll {

        max-height:  400px;
        overflow-y: scroll; /* Add the ability to scroll */
    }


</style>
<div class="modal-header">
    <h5 class="modal-title" id="mySmallModalLabel">IVR History</h5>
</div>

<div class="modal-body modal_scroll"   >
    <?php if (!empty($error)) { ?>
        <div class="alert alert-danger fade show" role="alert">
            <?= $error; ?>
        </div>
    <?php } else { ?>
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>From No.</th>
                        <th>To No.</th>
                        <th>Status</th>
                        <th>Recording</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($records)) {
                        foreach ($records as $record) {
                            ?>
                            <tr>
                                <td><?= date('Y-m-d H:i', $record->created); ?></td>
                                <td><?= $record->from_no; ?></td>
                                <td><?= $record->to_no; ?></td>
                                <td><?= $record->call_status; ?></td>
                                <td>
                                    <?php if (!empty($record->recording_url)) { ?>
                                        <audio style="width:250px !important; height:25px !important;" class="ex-inbox-cl-audio-mask" controls="" preload="metadata">
                                            <source src="<?= $record->recording_url; ?>" type="audio/mpeg">
                                            <a href="<?= $record->recording_url; ?>" target="_blank">Click Here</a>
                                        </audio>
                                    <?php } ?>
                                </td>

                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="5" class="text-center">No records found</td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
        </div>
    <?php } ?>

</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>
