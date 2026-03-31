<div class="row">
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    RSC Pincode Select for Sellers
                </h5>
            </div>
            <div class="card-body">
            <div class="row m-t-30">
                <div class="col-sm-12 border-bottom p-b-5">
                Seller : <b><?= $user->company_name; ?>(<?= $user->fname . ' ' . $user->lname; ?>)</b>
                </div>
                <div class="col-sm-12">
                    <form method="post" action="<?= base_url('admin/users_rsc_pincode/enabledisableform/'.$user->id);?>">
                        <div class="form-group">
                        <label>Enable RSC Pincode</label>
                        <select name="enabledid[]" multiple id="enable-select2-multi" class="form-control js-select2" onchange='show_change(this.value)'>
						<?php
						$enablevalue = " ";
						$enablevalue = explode(',', $courierrecords->rsc_pincode);
						foreach ($rscpincode as $cr){
						?>
						<option value="<?= $cr->pincode; ?>" <?php if (!empty($enablevalue) && in_array($cr->pincode, $enablevalue)) { ?> selected <?php } ?>><?= $cr->pincode; ?></option>
						<?php
						}
						?>
                        </select>
						</div>                
                        <div class="form-group">
                        <label>Disable RSC Pincode</label>
                        <!-- <select name="disableid[]" multiple class="form-control js-select2" onchange='show_change2(this.value)' id="disable-select2-multi" > -->
                        <select name="disableid[]" multiple class="form-control js-select2"  id="disable-select2-multi">
						<?php
						$disablevalue = " ";
						$disablevalue = explode(',', $courierrecords->disabled_rsc_pincode);
						foreach ($rscpincode as $cr){
						?>
						<option value="<?= $cr->pincode; ?>" <?php if (!empty($disablevalue) && in_array($cr->pincode, $disablevalue)) { ?> selected <?php } ?>><?= $cr->pincode; ?></option>
						<?php
						}
						?>
                        </select>
                        </div> 
                        <div class="form-group">
                        <button type="submit" style="margin-top: 20px;" class="btn btn-primary">Submit</button>
						<a href="admin/users_rsc_pincode/all" style="margin-top: 20px;" class="btn btn-secondry">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    //show_change()
    const a=[];
    function show_change() {
      var values = $('#enable-select2-multi').val();
      $("#disable-select2-multi").empty();
      $.ajax({
            url: 'admin/users_rsc_pincode/show_disable_courier',
            type: "POST",
            data: {
                pincode: values,
            },
            success: function(data) {
                var pincode_list = data.res;
                
                    if (pincode_list.length>0){
                      var selectElement = document.getElementById('disable-select2-multi');
                     
                        for (var i = 0; i < pincode_list.length; i++) {

                            //selectElement.add(new Option(pincode_list[i]['id'], pincode_list[i]['name']));
                            var option = document.createElement("option");
                          //  console.log(option);
                            option.value = pincode_list[i]['pincode'];
                           // let text1 = pincode_list[i]['id'];
                            let text2 = pincode_list[i]['pincode'];
                         //   console.log(text2);
                            let result =  text2;
                            option.text = result;
                            selectElement.appendChild(option);
                            console.log(selectElement.appendChild(option));
                           
                        }
                    }

              //  $('#fulfillment_info').html(data);
            }
        });
    }
    
</script>