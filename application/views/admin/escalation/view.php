<style>
    .row_scroll {

        max-height: 350px;
        overflow-y: scroll;
        /* Add the ability to scroll */
    }

    /* Hide scrollbar for Chrome, Safari and Opera */
    /* .row_scroll::-webkit-scrollbar {
        display: none;
    } */

    /* Hide scrollbar for IE and Edge */
    .row_scroll {
        -ms-overflow-style: none;
    }
</style>

<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4>Escalations <?php
                                        switch ($view_page) {
                                            case 'dash':
                                                echo ' - Dashboard';
                                                break;
                                            case 'pickups':
                                                echo ' - Pickups';
                                                break;
                                            case 'shipments':
                                                echo ' - Shipments';
                                                break;

                                            default:
                                        }
                                        ?>
                        </h4>
                    </div>
                    <div class="col-sm-6 text-right">
                    </div>
                </div>
            </div>
            <div class="card-body" style="margin-top: -15px;">
                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'dash') ? 'active' : '' ?>" href="admin/escalations/v/dash"><i class="mdi mdi-file-find"></i> Search</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'stats') ? 'active' : '' ?>" href="admin/escalations/v/stats">Statistics</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'pickups') ? 'active' : '' ?>" href="admin/escalations/v/pickups">Pickups</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'shipments') ? 'active' : '' ?>" href="admin/escalations/v/shipments">Shipments</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'billing') ? 'active' : '' ?>" href="admin/escalations/v/billing">Billing & Remittance</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'weight') ? 'active' : '' ?>" href="admin/escalations/v/weight">Weight Issues</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'tech') ? 'active' : '' ?>" href="admin/escalations/v/tech">Tech Issues</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'callback') ? 'active' : '' ?>" href="admin/escalations/v/callback">Callback Requests</a>
                    </li>
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>


<div class="modal fade escalation_remarks_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel">Remarks History of Escalation Number - <span id="escalation_id"></span></h5>
                <!-- <p id="close_date"></p> -->
            </div>
            <div class="modal-body row_scroll" id="escalation_remarks_modal_data">
            </div>
        </div>
    </div>
</div>

<!--Remark Popup start here-->
<div class="modal fade " id="pickup-remarks-modal" tabindex="-1" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel">Set Escalation Status</h5>
            </div>
            <div class="modal-body">
                <form method="post" id="pickup_remarks">
                    <div class="row">
                        <div class="col-lg-12">
                            <input type="hidden" id="esc_ids" value="" name="escalation_ids">
                            <div class="form-group">
                                <select name="status" required class="form-control">
                                    <option value="">Choose Action</option>
                                    <option value="escalated to operation">Escalated to Operation</option>
                                    <option value="pending from seller">Pending from Seller</option>
                                    <option value="follow up">Follow up</option>
                                    <option value="cancelled">Cancelled</option>
                                    <option value="closed">Closed</option>
                                    <option value="deleted">Deleted</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Remarks (Visible to Sellers)</label>
                                <textarea class="form-control" required name="remarks" placeholder="Enter Remark"></textarea>
                            </div>
                            <div class="form-group files">
                                <label>Attachments (If any) </label>
                                <input type="file" name="importFile[]" id="filetoupload" class="form-control" multiple="">
                                <small>Maximum file size : 5 MB</small>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade make_ivr_call_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content" id="ivr_call_modal">

        </div>
    </div>
</div>


<div class="modal fade ivr_history_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content" id="ivr_history_data">

        </div>
    </div>
</div>


<script>
    <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
        var page_url = '<?= current_url() . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }


    $('.show_escalation_remarks_button').on('click', function(event) {
        event.preventDefault();
        var escalation_id = $(this).attr('data-escalation-id');
        $.ajax({
            url: 'admin/escalations/escalation_history/' + escalation_id,
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function(data)
            {
                $('#escalation_remarks_modal_data').html(data);
                $('.escalation_remarks_modal').modal('show');
                document.getElementById('escalation_id').innerHTML = escalation_id;
            }
        });
    });

    $('.add_pickup_remarks').on('click', function(e) {
        var escalation_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            escalation_ids.push($(this).val());
        });
        if (escalation_ids.length < 1) {
            alert('Please select records');
            return;
        }

        $("#esc_ids").val(escalation_ids);
        $('#pickup-remarks-modal').modal('show');
    });

    
   
//     $('.add_department_remarks').click(function() {
//     $('#add_department_remarks_box').modal('show');
   
// });
    $("#pickup_remarks").submit(function(event) {
        event.preventDefault();
        var form_data = new FormData(this);
        $.ajax({
            url: 'admin/escalations/add_remarks',
            type: "POST",
            data: form_data,
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });
//FOR DEPARTMENT CHANGE
$('.add_department_remarks').on('click', function(e) {
        var escalation_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            escalation_ids.push($(this).val());
        });
        if (escalation_ids.length < 1) {
            alert('Please select record');
            return;
        }
		  if (escalation_ids.length > 1) {
            alert('You can not select more than one record');
            return;
        }

        $("#new_esc_ids").val(escalation_ids);
        $('#add_department_remarks_box').modal('show');
    });
    $("#pickup_remarks_department").submit(function(event) {
        event.preventDefault();
        var form_data = new FormData(this);
        $.ajax({
            url: 'admin/escalations/change_department',
            type: "POST",
            data: form_data,
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                if (data.success)
				{
                    alert(data.success);
					location.reload();
				}
                else{ 
			alert(data.error);
                    
            }
			}
        });
    });

    $('.change-escalation-priority').on('click', function(e) {
        e.preventDefault();
        var escalation_id = $(this).attr('data-escalation-id');
        var priority = $(this).attr('data-escalation-priority');
        $.ajax({
            url: 'admin/escalations/set_priority',
            type: "POST",
            data: {
                id: escalation_id,
                priority: priority
            },
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });

    $('.make_ivr_call').on('click', function(e) {
        e.preventDefault();
        var escalation_id = $(this).attr('data-escalation-id');
        $.ajax({
            url: 'apps/ivrcalls/call_escalation',
            type: "POST",
            data: {
                escalation_id: escalation_id,
            },
            cache: false,
            success: function(data) {
                $('#ivr_call_modal').html(data);

            }
        });
    });

    $('.view_ivr_history').on('click', function(e) {
        e.preventDefault();
        var escalation_id = $(this).attr('data-escalation-id');
        $.ajax({
            url: 'apps/ivrcalls/escalation_history',
            type: "POST",
            data: {
                escalation_id: escalation_id,
            },
            cache: false,
            success: function(data) {
                $('#ivr_history_data').html(data);

            }
        });
    });
// for selection of field
    function selectedvalue(fielddata)
    {
var getvalue=fielddata.value;
if(getvalue=='shipment')
{
    
  $(".awbnumbersshow").show();

  $(".manifestshow").hide();
  

  $(".manifesthide").show();


}
else if(getvalue=='pickup')
{
    $(".manifestshow").show();
    
    $(".manifesthide").hide();

    $(".awbnumbersshow").hide();
    
}
else
{
 
        $(".awbnumbersshow").hide();
        $(".manifesthide").show();

}
    }
</script>