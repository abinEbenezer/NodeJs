<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-webhook"></i> Webhooks
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <a href="webhook/add" class="btn btn-default btn-outline-dark btn-sm"> <i class="mdi mdi-plus"></i> New Webhook</a>
                    </div>
                </div>
            </div>
            <div class="card-body">

                <div class="row m-t-10 m-b-10">
                    <div class="col-sm-12">
                        <p><b>Webhooks are event notifications sent to URLs of your choice. Use these to receive real time shipment updates in your system.</b></p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>URL</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($webhooks)) {
                                foreach ($webhooks as $webhook) {
                            ?>
                                    <tr>
                                        <td><?= ucfirst($webhook->name); ?></td>
                                        <td><?= $webhook->url; ?></td>
                                        <td><?php
                                            switch ($webhook->status) {
                                                case '1':
                                                    echo 'Active';
                                                    break;
                                                case '0':
                                                    echo 'Paused';
                                                    break;
                                                case '2':
                                                    echo 'Disabled';
                                                    break;
                                            }

                                            ?></td>
                                        <td class="align-middle">
                                            <button class="btn btn-sm btn-outline-info dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Action
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(1269px, 243px, 0px);">
                                                <a href="webhook/add/<?= $webhook->id ?>" class="dropdown-item">Edit</a>
                                                <a onclick="return confirm('Are you sure?')" href="webhook/delete/<?= $webhook->id ?>" class="dropdown-item">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="4" class="text-center">No Records found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>