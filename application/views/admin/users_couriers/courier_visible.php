<div class="row">
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    Courier Select for Seller
                </h5>
            </div>
            <div class="card-body">
            <div class="row m-t-30">
                <div class="col-sm-12 border-bottom p-b-5">
                Seller : <b><?= $user->company_name; ?>(<?= $user->fname . ' ' . $user->lname; ?>)</b>
                </div>
                <div class="col-sm-12">
                    <form method="post" action="<?= base_url('admin/users_courier/enabledisableform/'.$user->id);?>">
                        <div class="form-group">
                        <label>Enable Courier Id</label>
                        <select name="enabledid[]" multiple class="form-control js-select2">
						<?php
						$enablevalue = " ";
						$enablevalue = explode(',', $courierrecords->courier_ids);
						foreach ($couriers as $cr){
						?>
						<option value="<?= $cr->id; ?>" <?php if (!empty($enablevalue) && in_array($cr->id, $enablevalue)) { ?> selected <?php } ?>><?= $cr->id . ' - ' . ucwords($cr->name); ?></option>
						<?php
						}
						?>
                        </select>
						</div>                
                        <div class="form-group">
                        <label>Disable Courier Id</label>
                        <select name="disableid[]" multiple class="form-control js-select2">
						<?php
						$disablevalue = " ";
						$disablevalue = explode(',', $courierrecords->disabled_couriers);
						foreach ($couriers as $cr){
						?>
						<option value="<?= $cr->id; ?>" <?php if (!empty($disablevalue) && in_array($cr->id, $disablevalue)) { ?> selected <?php } ?>><?= $cr->id . ' - ' . ucwords($cr->name); ?></option>
						<?php
						}
						?>
                        </select>
                        </div> 
                        <div class="form-group">
                        <button type="submit" style="margin-top: 20px;" class="btn btn-primary">Submit</button>
						<a href="admin/users_courier/all" style="margin-top: 20px;" class="btn btn-secondry">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>