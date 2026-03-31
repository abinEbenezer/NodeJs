
<div class="modal-header">
    <h5 class="modal-title" id="mySmallModalLabel">Make an IVR Call</h5>
</div>

<div class="modal-body"   >
    <?php if (!empty($error)) { ?>
        <div class="alert alert-danger fade show" role="alert">
            <?= $error; ?>
        </div>
    <?php } else { ?>
        <div class="row">
            <div class="col-sm-12 text-center font-weight-bold m-b-20">Call is being made between</div>
            <div class="col-sm-5 text-center font-weight-bold text-success">
                <i class="mdi mdi-phone-outgoing"></i> <?= $from; ?>
            </div>
            <div class="col-sm-2 text-center font-weight-bold">
                <i class="mdi mdi-tumblr-reblog"></i>
            </div>
            <div class="col-sm-5 text-center font-weight-bold text-info">
                <i class="mdi mdi-phone-incoming"></i> <?= $to; ?>
            </div>
            <div class="col-sm-12 m-t-20">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Accept call received on mobile <span class="text-success"><?= $from; ?></span> and wait while call is connected to customer. </li>


                </ul>
            </div>
        </div>
    <?php } ?>

</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>
