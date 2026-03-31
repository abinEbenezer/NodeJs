<script>
    $("#submit_form").submit(function (event) {
            event.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                url: "admin/users/action",
                type: "POST",
                data: formData,
                cache: false,
                success: function (data) {
                    if (data.success) location.reload();
                    else if (data.error) alert(data.error);
                },
                contentType: false,
                processData: false
            });
        });

    $(function() {
        $('#approve_remark').hide(); 
        //$('#reject_remark').hide(); 
        $('#others_remark').hide(); 
        $('#action_type').change(function(){
            if($('#action_type').val() == '0') {
                $('#approve_remark').show(); 
                $('#reject_remark').hide(); 
                $('#others_remark').hide();
            } else if($('#action_type').val() == '1'){
                $('#reject_remark').show();
                $('#approve_remark').hide(); 
                $('#others_remark').hide();
            } 
        });


        $('#approve_type').change(function(){
            if($('#approve_type').val() == 'others') {
                $('#others_remark').show(); 
            } else{
                $('#others_remark').hide(); 
            }
        });

        $('#reject_type').change(function(){
            if($('#reject_type').val() == 'others') {
                $('#others_remark').show(); 
            } else{
                $('#others_remark').hide(); 
            }
        });
        
    });

</script>
<div class="modal-content" style="height:auto;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="slideRightModalLabel">Approve Blocked User</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form method="post" action="<?= base_url('admin/users/action'); ?>" id="submit_form">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <input type="hidden"  value="<?php echo $user->user_id;?>" name="user_id">
                                            <select name="action" class="form-control" id="action_type">
                                                <option <?php if($user->block_status == '0'){ ?> selected <?php } ?> value="0">Approved</option>
                                                <option <?php if($user->block_status == '1'){ ?> selected <?php } ?> value="1">Reject</option>
                                            </select>
                                        </div>
                                        <div class="form-group" id= "approve_remark">
                                            <select name="approve_remark" class="form-control" id="approve_type">
                                                <option value="">Choose Approved Remark</option>
                                                <option value="The wrong KYC was updated in the previous account">The wrong KYC was updated in the previous account</option>
                                                <option value="Approval from the Sales Team">Approval from the Sales Team</option>
                                                <option value="others">Others</option>
                                            </select>
                                        </div>
                                        <div class="form-group" id= "reject_remark">
                                            <select name="reject_remark" class="form-control" id="reject_type">
                                                <option value="">Choose Reject Remark</option>
                                                <option value="Outstanding pending against the previous account">Outstanding pending against the previous account</option>
                                                <option value="others">Others</option>
                                            </select>
                                        </div>
                                        <div class="form-group" id="others_remark">
                                            <label>Remark </label>
                                            <textarea class="form-control" name="remarks" placeholder="Enter Remark"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                            Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>