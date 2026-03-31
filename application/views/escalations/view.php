<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row m-b-5">
                        <div class="col-md-12 my-auto">
                            <?php
                            switch ($escalation->type) {
                                case 'shipment':
                            ?>
                                    <h4 class="m-0">Escalation #<?= $escalation->id; ?> - Shipment - <?= ucwords($escalation->sub_type) ?></h4>
                                <?php
                                    break;
                                case 'pickup':
                                ?>
                                    <h4 class="m-0">Escalation #<?= $escalation->id; ?> - Pending Pickup</h4>
                                <?php
                                    break;
                                case 'weight':
                                ?>
                                    <h4 class="m-0">Escalation #<?= $escalation->id; ?> - <?= (!empty($escalation->subject) ? ucfirst($escalation->subject) : 'Weight Dispute') ?></h4>
                                <?php
                                    break;
                                default:
                                ?>
                                    <h4 class="m-0">Escalation #<?= $escalation->id; ?> - <?= (!empty($escalation->subject) ? ucfirst($escalation->subject) : '') ?></h4>
                            <?php
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </div>
            <div class="row m-t-10">
                <div class="col-lg-8">
                    <!-- Single post-->
                    <div class="card m-b-30">
                        <div class="card-header border-bottom">
                            <div class="media">
                                <div class="media-body m-auto">
                                    <h6 class="m-0">
                                        <?php
                                        switch ($escalation->type) {
                                            case 'pickup':
                                        ?>
                                                Pickup Done: <b><?= (($escalation->pickup_done == '1') ? 'Yes' : 'No'); ?></b>
                                            <?php
                                                break;
                                            case 'shipment':
                                            ?>
                                                AWB#: <b><a href="shipping/tracking/<?= $escalation->awb_number; ?>" style="color:#004080;font-weight: bold;" target="_blank"><?= $escalation->awb_number; ?></a></b> | Current Status: <b><?= ucwords($escalation->ship_status); ?></b>
                                                <?php
                                                break;
                                            case 'weight':
                                                if (!empty($escalation->awb_number)) {
                                                ?>
                                                    AWB#: <b><a href="shipping/tracking/<?= $escalation->awb_number; ?>" style="color:#004080;font-weight: bold;" target="_blank"><?= $escalation->awb_number; ?></a></b> | Current Status: <b><?= ucwords($escalation->ship_status); ?></b> | Charged Weight <b><?= ucwords($escalation->charged_weight); ?>g</b>
                                        <?php
                                                }
                                                break;
                                            default:
                                        }
                                        ?>
                                    </h6>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row m-t-20">
                                <div class="col-sm-12">
                                    <div>
                                        <div class="list-unstyled">
                                            <?php if (!empty($actions))
                                                foreach ($actions as $action) {
                                                    if ($action->remarks != '') {
                                            ?>
                                                    <div class="media">
                                                        <div class="media-body">
                                                            <h6 class="mt-0 mb-1"> <b>
                                                                    <?php
                                                                    if ($action->action_by == 'seller') {
                                                                        echo 'You';
                                                                    } else {
                                                                        echo 'Xpressbees';
                                                                    }
                                                                    ?>
                                                                </b> <span class="text-muted ml-3 small"><?= date('d M, Y H:i', $action->created); ?></span>
                                                            </h6>
                                                            <p>
                                                                <?= $action->remarks; ?>
                                                            </p>
                                                            <?php if (!empty($action->attachments)) {
                                                                $attachments = explode(',', $action->attachments);
                                                            ?>
                                                                <p>
                                                                    <?php
                                                                    $i = 1;
                                                                    foreach ($attachments as $attach) {
                                                                    ?>
                                                                        <a class="text-info" target="_blank" href="download/force?type=escalation&file=<?= $attach; ?>">Attachment <?= $i; ?></a>,
                                                                    <?php
                                                                        $i++;
                                                                    }
                                                                    ?>
                                                                </p>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                                    <hr>
                                            <?php
                                                    }
                                                } ?>
                                            <div class="media">
                                                <div class="media-body">
                                                    <div class="row">
                                                        <div class="col-sm-12 bg-gray-200 p-all-25">
                                                            <h6 class="mt-0 mb-1"> <b>Add New remarks</b>
                                                            </h6>
                                                            <p>
                                                                <form id="escalation_comment_form" enctype="multipart/form-data">
                                                                    <div class="form-group">
                                                                        <input type="hidden" name="escalation_id" value="<?= $escalation->id; ?>">

                                                                        <textarea required class="form-control" name="remarks" placeholder="Add your message here" rows="3"></textarea>
                                                                    </div>
                                                                    <div class="form-group files">
                                                                        <label>Attachments (If any) </label>
                                                                        <input type="file" name="importFile[]" id="filetoupload" class="form-control" multiple="">
                                                                        <small>Maximum file size : 5 MB</small>
                                                                    </div>
                                                                    <div class="form-group text-right">
                                                                        <button class="btn btn-info" type="submit">Submit</button>
                                                                    </div>
                                                                </form>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="card m-b-30">
                        <div class="card-header">
                            <div class="card-title">
                                Escalation Info
                            </div>
                            <div class="card-controls">
                                <?php switch ($escalation->type) {
                                    case 'pickup':
                                        $url =
                                            array(
                                                'filter' => array(
                                                    'start_date' => '2019-10-01',
                                                    'end_date' => date('Y-m-d'),
                                                    'pickup_id' => $escalation->pickup_id
                                                )
                                            );
                                ?>
                                        <a href="pickups?<?= http_build_query($url) ?>" class="btn btn-sm btn-info" target="_blank"> <i class="mdi mdi-link"></i> View Pickup</a>
                                        <?php
                                        break;
                                    default:
                                        if (!empty($escalation->awb_number)) {
                                            $url =
                                                array(
                                                    'filter' => array(
                                                        'start_date' => '2019-10-01',
                                                        'end_date' => date('Y-m-d'),
                                                        'awb_no' => $escalation->awb_number
                                                    )
                                                );
                                        ?>
                                            <a href="shipping/all?<?= http_build_query($url) ?>" class="btn btn-sm btn-info" target="_blank"><i class="mdi mdi-link"></i> View Shipment</a>
                                <?php
                                        }
                                } ?>
                            </div>
                        </div>
                        <div class="list-group list  list-group-flush">
                            <div class="list-group-item p-all-15 h6 ">
                                <i class="mdi mdi-clock"></i> Raised at: <strong> <?= date('d M, Y', $escalation->created); ?></strong>
                            </div>
                            <div class="list-group-item p-all-15 h6 ">
                                <i class="mdi mdi-briefcase"></i> Status: <strong> <?= ucwords($escalation->escalation_status); ?></strong>
                            </div>

                        </div>

                    </div>



                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $("#escalation_comment_form").submit(function(event) {
        event.preventDefault();
        var form_data = new FormData(this);
        $.ajax({
            url: 'escalations/add_remarks',
            type: "POST",
            data: form_data,
            processData: false,
            cache: false,
            contentType: false,
            success: function(data) {
                if (data.success) {
                    location.reload();
                } else if (data.error)
                    alert(data.error);
            }
        });
    });
</script>