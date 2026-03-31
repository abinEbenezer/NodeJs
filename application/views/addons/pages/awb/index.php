<?php
$is_child_account = $this->session->userdata('user_info')->is_child ?? 0;

?>

<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Awb Lists
                        </h4>
                    </div>
                    <div class="col-sm-6 text-right">
                       
                        <a href="<?= base_url('pincode_serviceability/exportCSV'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET); } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>

                     
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>

                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="get" action="<?= base_url('pincode_serviceability/v/Awb_allocated') ?>">
          

                    <div class="row m-b-10" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                        <div class="col-sm-12">
                            <div class="row m-b-10">
                            <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Courier Type:</label>
                                            <select name="filter[courier_type]" id="courier_type" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                                $courier_type = '';
                                                if (!empty($filter['courier_type']))
                                                    $courier_type = $filter['courier_type'];
                                                ?>
                                                <!--<option <?php if ($courier_type == '') { ?> selected <?php } ?> value="">All</option>-->
                                                <option <?php if ($courier_type == 'b2c') { ?> selected <?php } ?>  value="b2c">B2C</option>
                                                <!--<option <?php if ($courier_type == 'b2b') { ?> selected <?php } ?>  value="b2b">B2B</option>-->
                                               
                                            </select>
                                        </div>


                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Courier Mode:</label>
                                            <select name="filter[courier_mode]" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                               
                                                $courier_mode = '';
                                                if (!empty($filter['courier_mode']))
                                                    $courier_mode = $filter['courier_mode'];
                                                ?>
                                                <option <?php if ($courier_mode == '') { ?> selected <?php } ?> value="">All</option>
                                                <option <?php if ($courier_mode == 'air') { ?> selected <?php } ?> value="air">Air</option>
                                                <option <?php if ($courier_mode == 'surface') { ?> selected <?php } ?> value="surface">Surface</option>
                                            </select>
                                        </div>
 

                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Select Consignor </label>
                                              <select name='filter[consigner_id]' id="consigner_filter" class="form-control js-select2" style="width: 100% !important;">
                                              <option value="">Select Consignor</option>
                                              <?php
                                            $consigner_id = '';
                                            if (!empty($filter['consigner_id']))
                                                    $consigner_id = $filter['consigner_id'];
                                            else
                                                    $consigner_id = $is_child_account;

                                              foreach ($customer as $a) {

                                              ?>
                                              <option <?php if ($consigner_id == $a->id) { ?> selected <?php } ?> value="<?php echo $a->id; ?>"><?= ucfirst($a->username).'-'.$a->fname . '-' . $a->phone; ?></option>
                                              <?php } ?>
                                              </select>
                                        </div>

                                        <input type="hidden" autocomplete="off" id="date-max" name="filter[awb_type]" value="<?= !empty($filter['awb_type']) ? $filter['awb_type'] : 'unallocated' ?>"  >
                              
                            
                                <div class="col-sm-2 m-t-40">
                                    <button type="submit" class="btn btn-sm btn-success">Apply</button>
                                    <a href="<?= base_url('pincode_serviceability/v/Awb_allocated'); ?>" class="btn btn-sm btn-primary">Clear</a>
                                </div>
                            </div>
                        </div>
                    </div>
                
                    </form>
              


                    <div class="row border-top p-t-10 p-b-10 action_row_default">
                    <div class="col-sm-10">
                        <div class="btn-group " role="group">
                            <?php
                             $applied_filters = !empty($_GET) ? $_GET : array('filter' => array());
                             $status_filters = $applied_filters;
                             $status_filters['filter']['awb_type'] = 'unallocated';
                             $btn_class = 'btn-default';

                           if($is_child_account == 0){
                            ?>
                                <a href="<?= base_url('pincode_serviceability/v/Awb_allocated') . '?' . http_build_query($status_filters); ?>" class="btn  <?= (!isset($_GET['filter']['awb_type']) || $_GET['filter']['awb_type'] == 'unallocated') ? 'btn-dark' : 'btn-outline-dark'; ?>">Unallocated</a>
                            <?php
                            $status_filters['filter']['awb_type'] = 'allocated';
                            ?>
                                 <a href="<?= base_url('pincode_serviceability/v/Awb_allocated') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['awb_type']) && $_GET['filter']['awb_type'] == 'allocated') ? 'btn-dark' : 'btn-outline-dark'; ?>"> Allocated </a>

                            <?php
                            $status_filters['filter']['awb_type'] = 'all';
                            ?>
                                 <a href="<?= base_url('pincode_serviceability/v/Awb_allocated') . '?' . http_build_query($status_filters); ?>" class="btn <?= (isset($_GET['filter']['awb_type']) && $_GET['filter']['awb_type'] == 'all') ? 'btn-dark' : 'btn-outline-dark'; ?>">All </a>
                            <?php }else{ 
                                 $status_filters['filter']['awb_type'] = 'allocated'; ?>
                                 <a href="<?= base_url('pincode_serviceability/v/Awb_allocated') . '?' . http_build_query($status_filters); ?>" class="btn btn-dark"> Allocated </a>

                          <?php  } ?>
                        </div>
                    </div>
                </div>

                    <div class="row p-t-10 border-top  p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
                        <div class="col-sm-12">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
                                </div>
                                <div class="input-group-append">
                                                                    
                                <button type="button" class="btn btn-outline-dark bulk-ship-consigner-button" data-toggle="modal" data-target=".bd-example-modal-sm-id"><i class="mdi mdi-package-variant-closed"></i>Assign Consignor</button>
                                
                                </div>
                            </div>
                        </div>
 
                
               
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th>
                                <th>Awb Number</th>
                                <th>Consignor / Customer Name</th>
                                <th> Courier Mode </th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($awb_lists)) {
                                foreach ($awb_lists as $awb_list) {
                                   // pr($awb_list); die;
                            ?>
                                    <tr>
                                        <td><?php if(!$awb_list->user_child_id) { ?>
                                            <input value="<?= $awb_list->id; ?>" type="checkbox" class="multiple_checkboxes" name="shipping_ids">
                                            <?php } ?></td>

                                         
                                        <td>
                                            <?= $awb_list->awb_number; ?>
                                        </td>

                                        <td>
                                        <?= ucfirst($awb_list->username).'-'.$awb_list->fname.' '.$awb_list->lname.'-'.$awb_list->phone; ?>
                                        </td>

                                        <td>
                                        <?= ucfirst($awb_list->api_field_7); ?>
                                        </td>
                                         
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="11" class="text-center">
                                        No Records Found.
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="col-md-1">
                        <?php
                        $per_page_options = array(
                            '10' => '10',
                            '20' => '20',
                            '50' => '50',
                            '100' => '100',
                            '200' => '200',
                            '500' => '500',
                        );

                        $js = "class='form-control' onchange='per_page_records(this.value)'";
                        echo form_dropdown('per_page', $per_page_options, $limit, $js);
                        ?>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <ul class="pagination" style="float: right;
                            margin-right: -50px;">
                            <?php if (isset($pagination)) { ?>
                                <?php echo $pagination ?>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--customer Popup start here-->
<div class="modal fade " id="account_manager-modal" role="dialog" aria-labelledby="slideRightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="slideRightModalLabel"> Add Consignor / Customer</h5>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">

                        <form method="post" id="apply_manager_form" action="admin/cargo_users/apply_manager">
                            <div class="form-group">

                                <select required name='consigner_id' id="consigner_id" class="form-control js-select2" style="width: 100% !important;">
                                    <option value="">Select Consignor</option>
                                    <?php

                                    foreach ($customer as $a) {

                                    ?>
                                        <option value="<?= $a->id; ?>"><?= ucfirst($a->username).'-'.$a->fname . '-' . $a->phone; ?></option>
                                    <?php } ?>
                                </select>
                                <div class="modal-footer">
                                    <input type="hidden" id="esc_ids" value="" name="escalation_ids">
                                    <button type="submit" class="btn btn-primary" id="assign_child_id_by_awb_number">Submit</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                        Close
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>




<script>
    <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
        var page_url = '<?= base_url('pincode_serviceability/v/Awb_allocated') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }

    $('.bulk-ship-consigner-button').on('click', function(e) {
        var escalation_ids = [];
        $.each($("input[class='multiple_checkboxes']:checked"), function() {
            escalation_ids.push($(this).val());
        });
        if (escalation_ids.length < 1) {
            alert('Please select records');
            return;
        }

        $("#esc_ids").val(escalation_ids);
        $('#account_manager-modal').modal('show');
    });

    $("#assign_child_id_by_awb_number").on('click', function(e) {
			var consigner_id = $('select#consigner_id option:selected').val();
            var courier_type = $('select#courier_type option:selected').val();

			e.preventDefault();
			var verifyConfirm = confirm("Are you sure");
            
			if (verifyConfirm == true) {
				var awb_id = $('#esc_ids').val();
			
				$.ajax({
					url: 'pincode_serviceability/assign_consigner',
					type: "POST",
					data: {
						awb_id: awb_id,
						consigner_id: consigner_id,
                        courier_type:courier_type
					},
					cache: false,
					success: function(data) {
						if (data.success){
							//location.reload();
                            $('.js-error').html('<div class="alert alert-success alert-dismissible fade show" role="alert">Awb Number Assign Successfully<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                            $("html, body").animate({
                            scrollTop: 5
                            }, "slow");
                            location.reload(3000);
                        }else if (data.error){
							alert(data.error);
                        }
					}
				});
			}
		});

  

</script>