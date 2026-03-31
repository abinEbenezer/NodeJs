<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-account-multiple"></i> Consignor / Customer
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <button type="button" class="btn btn default btn-sm"  data-toggle="modal" data-target=".link_popup">Login</button>
                        <button type="button" class="btn btn default btn-sm "  data-toggle="modal" data-target=".create_new_employee" onclick="$('.create_new_form').find('input,select').val('');"> <i class="mdi mdi-plus"></i>Add New Consignor / Customer</button>
                    </div>

                </div>
            </div>
            <div class="card-body">
            <div class="row p-t-10 border-top  p-b-10 action_row_selected sticky-top border-bottom" style="display: none;">
             <div class="col-sm-12">
                 <div class="input-group">
                     <div class="input-group-prepend">
                         <span class="input-group-text  border-dark"> <b class="multiple_select_count">0</b>&nbsp;selected</span>
                     </div>
                     <div class="input-group-append">
                         <button type="button" class="btn btn-outline-dark bulk-delete-customer-button"><i class="mdi mdi-cancel text-danger"></i> Delete</button>
                     </div>
  
                 </div>
             </div>
	         </div>

                <div class="row">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-hover table-sm">
                                <thead>
                                    <tr>
                                    <th><input data-switch="true" id="select_all_checkboxes" type="checkbox"></th>
                                        <th>Name</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Address</th>
                                        <th>Pricing Plan</th>
                                        <!-- <th>Login Permission</th> -->
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php //pr($employees,1);
                                    if (!empty($employees)) {
                                        foreach ($employees as $employee) {
                                            ?>
                                            <tr>
                                            <td><input value="<?= $employee->id; ?>" type="checkbox" class="multiple_checkboxes" name="customer_id"></td>
	                                  
                                                <td><?= ucwords($employee->fname); ?></td>
                                                <td><?= $employee->username; ?></td>
                                                <td><?= $employee->email; ?></td>
                                                <td><?= $employee->phone; ?></td>
                                                <td><?= $employee->address; ?></td>
                                                <td>
                                                <?php if(!empty($employee->plan_name) && !empty($employee->child_pricing_plan_id)) { ?>
                                                    <a href="<?= base_url('customer/plan_list/'.$employee->id); ?>" target="_blank" data-username-name="<?= $employee->username; ?>" class="btn btn-sm btn-dark" data-placement="top" data-toggle="tooltip"  data-original-title="<?= ucwords($employee->plan_name); ?>" >
                                               
                                                    <?php echo "View Plan"; ?>
                                                </a>
                                                    <?php } ?>
                                                </td>
                                                <!-- <td><?=$employee->is_login==1?'Yes':'NO'; ?></td> -->
                                                <td><button data-employee-id="<?= $employee->id; ?>" class="btn btn-sm btn-outline-info edit-button"><i class="mdi mdi-pencil"></i> Edit</button></td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="6" class="text-center">No Records Found</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


<div class="modal fade create_new_employee"  tabindex="-1" role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content" id="fulfillment_info">
            <form method="post" class="create_new_form" id="create_new_form" >
                <?php include VIEWPATH . 'customer/add_new_form.php'; ?>
            </form>
        </div>
    </div>
</div>

<div class="modal fade link_popup"  tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="mdi mdi-account"></i>Customer Login Page</h5>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group col-sm-12">
                        <label class="control-label">URL (Copy URL to Share)</label>
                        <div class="input-group">
                            <input type="text" id="shareurl" value="https://ship.xpressbees.com/users/login/customer" class="form-control">
                            <div class="input-group-append">
                            <button class="btn btn-primary" id="button" onclick="copyToClipboard();">Copy</button>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div>




<script>

    function copyToClipboard()
    {
        var textBox = document.getElementById("shareurl");
        textBox.select();
        document.execCommand("copy");
        var change = document.getElementById("button");
        if (change.innerHTML == "Copy")
        {
            change.innerHTML = "Copied";
        }
        else {
            change.innerHTML = "Copy";
        }
    }

    $(".create_new_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'customer/add',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                    location.reload();
                else if (data.error)
                    alert(data.error);
            }
        });
    });

    $('.edit-button').on('click', function(e) {
        var employee_id = $(this).attr('data-employee-id');
        $.ajax({
            url: 'customer/edit/' + employee_id,
            type: "GET",
            cache: false,
            success: function(data) {
                $('.create_new_employee').modal('show');
                $('#create_new_form').html(data);
            }
        });

    });

    $('input[name="pincode"]').change(function(){

    $('#city').val('');
    $('#state').val('');
    pincode = $(this).val();
    if(pincode != "")
    {
       
        $.ajax({
        type: 'POST',
        url: "orders/getcitystate", //file which read zip code excel file
        data: { 'pincode' : pincode },
        success: function(data){
            if(data == ''){
                $('#city').val('');
                $('#state').val('');
                // document.getElementById('errormsg').innerHTML = "Pincode not available";
			    // $('#pincode').focus();
			    // return false;
            } else {
                getData = JSON.parse(data);
                $('#city').val(getData.district);
                $('#state').val(getData.state.toLowerCase());
            }
        },
        });
    }
});


    $("#assign_child_pricing_plan").on('click', function(e) {
			var plan_id = $('select#plan_id option:selected').val();
            var courier_type = $('select#courier_type option:selected').val();

			e.preventDefault();
			var verifyConfirm = confirm("Are you sure");
            
			if (verifyConfirm == true) {
				var cus_id = $('#cus_id').val();
			
				$.ajax({
					url: 'customer/assign_plans',
					type: "POST",
					data: {
						cus_id: cus_id,
						plan_id: plan_id
					},
					cache: false,
					success: function(data) {
						if (data.success){
							//location.reload();
                            $('.js-error').html('<div class="alert alert-success alert-dismissible fade show" role="alert">Plan Change Successfully<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
                            $("html, body").animate({
                            scrollTop: 5
                            }, "slow");
                            location.reload(10000);
                        }else if (data.error){
							alert(data.error);
                        }
					}
				});
			}
		});

        $(".bulk-delete-customer-button").on('click', function (event) {
         event.preventDefault();
         if (!confirm('are you sure?'))
             return;
         var customer_ids = [];
         $.each($("input[class='multiple_checkboxes']:checked"), function () {
             customer_ids.push($(this).val());
         });
         //console.log(customer_ids);
         $.ajax({
             url: 'customer/bulk_delete',
             type: "POST",
             data: {
                 customer_ids: customer_ids,
             },
             cache: false,
             success: function (data) {
                 if (data.success)
                     location.reload();
                 else if (data.error)
                     alert(data.error);
             }
         });
	     });

</script>