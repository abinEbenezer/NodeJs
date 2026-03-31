<div>
    <div class="list-unstyled">
        <div class="media">
            <div class="media-body text-right">
                <button type="button" class="btn btn-outline-dark show_hide_remark_form btn-sm"><i class="icon-placeholder mdi mdi-message"></i> Add New Remark</button>
            </div>
        </div>
        <div class="media" id="add_remarks_div_box" style="display: none;">
            <div class="media-body">
                <h6 class="mt-0 mb-1"> <b>Add New remarks</b>
                </h6>
                <p>
                    <form id="escalation_comment_form">
                        <div class="form-group">
                            <?php
                            $status = array(
                                '' => 'Choose Action',
                                'escalated to operation' => 'Escalated to operation',
                                'pending from seller' => 'Pending from Seller',
                                'follow up'=>'Follow up',
                                'cancelled' => 'Cancelled',
                                'closed' => 'Closed',
                                'deleted' => 'Deleted'
                            );
                            if (!in_array($escalation->type, array('shipment', 'pickup', 'weight'))) {
                                unset($status['escalated to operation']);
                                $status = array_slice($status, 0, 1, true) +
                                    array("assigned" => "Assigned") +
                                    array_slice($status, 1, count($status) - 1, true);
                            }
                            $js = "class='form-control' required";
                            echo form_dropdown('status', $status, !empty($escalation->escalation_status) ? $escalation->escalation_status : '', $js);
                            ?>
                        </div>
                        <div class="form-group">
                            <input type="hidden" name="escalation_ids" value="<?= $escalation_id; ?>">

                            <textarea required class="form-control" name="remarks" placeholder="Add your message here" rows="2"></textarea>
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
        <hr>
        <?php if (!empty($actions))
            foreach ($actions as $action) {
                if ($action->remarks != '') {
        ?>
                <div class="media">
                    <div class="media-body">
                        <h6 class="mt-0 mb-1">
                            <b><?php echo ($action->is_admin == '1') ? 'Xpressbees' .' - '. ucwords($action->fname . ' ' . $action->lname) : 'Seller' .' - '. ucwords($action->fname . ' ' . $action->lname);?></b> <span class="text-muted ml-3 small"><?= date('d M, Y H:i', $action->created); ?></span>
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

    </div>
</div>

<script>
    $("#escalation_comment_form").submit(function(event) {
        event.preventDefault();
        var form_data = new FormData(this);
        $.ajax({
            url: 'admin/escalations/add_remarks',
            data: form_data,
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                if (data.success) {
                    alert('Remarks Added');
                    $('.escalation_remarks_modal').modal('hide');
                } else if (data.error)
                    alert(data.error);
            }
        });
    });

    $('.show_hide_remark_form').on('click', function(event) {
        event.preventDefault();
        $("#add_remarks_div_box").show();

    });
</script>