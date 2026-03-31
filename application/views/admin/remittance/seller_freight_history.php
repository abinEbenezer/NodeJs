<style>
    .modal_scroll {

        max-height:  400px;
        overflow-y: scroll; /* Add the ability to scroll */
    }


</style>

<div class="modal-header">
    <h5 class="modal-title" id="mySmallModalLabel">Freight Adjustments</h5>
</div>

<div class="modal-body modal_scroll"   >
    <?php if (!empty($history)) { ?>
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Source</th>
                        <th>Amount</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $his) { ?>
                        <tr>
                            <td><?= date('Y-m-d H:i:s', $his->created); ?></td>
                            <td><?php
                                switch ($his->txn_for) {
                                    case 'cod':
                                        echo 'COD Adjustment';
                                        break;
                                    case 'recharge':
                                        echo 'Recharge - Razorpay';
                                        break;
                                    case 'neft':
                                        echo 'Recharge - NEFT';
                                        break;
                                }
                                ?></td>
                            <td>&#8377;<?= round($his->amount); ?></td>
                            <td><?= $his->notes ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <div class="alert alert-danger fade show" role="alert">
            <?= !empty($error) ? $error : 'No Records found'; ?>
        </div>
    <?php } ?>
</div>

