<div class="row">
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    Create Warehouse Hub Details
                </h5>
            </div>
            <div class="card-body">
                <form method="post" action="<?= current_url(); ?>">
					<div class="form-group" style="margin-top:2px;">
						<label class="font-secondary">Enter Pincode</label>
						<input type="text" class="form-control" name="pincode" placeholder="Enter Pincode">
					</div>
					<div class="form-group" style="margin-top:2px;">
						<label for="email">Courier:</label>
						<select name="courier_id" class="form-control js-select2" style="width: 100% !important;">
							<option value="">Select Courier</option>
							<?php if (!empty($couriers)) foreach ($couriers as $courier)
							{
							?>
							<option value="<?= $courier->id; ?>"><?= ucwords($courier->name); ?></option>
							<?php
							}
							?>
						</select>
					</div>
					<div class="form-group">
						<label>Hub Person Name</label>
						<input type="text" class="form-control" name="person_name" placeholder="Enter Person Name">
					</div>
					<div class="form-group">
						<label>Hub Email</label>
						<input type="email" class="form-control" name="person_email" placeholder="Enter Hub Email">
					</div>
                    <div class="form-group">
                        <label>Hub Phone</label>
                        <input type="text" class="form-control" name="person_phone" placeholder="Enter Hub Phone">
                    </div>
					<div class="form-group">
                        <label>Hub Address</label>
						<textarea class="form-control" required="" name="hub_address" placeholder="Enter Hub Address"></textarea>
                    </div>
					<div class="form-group">
                        <label>Boy Name</label> <span style ="color:#f71616;">('Like Delivery Boy or Pickup Boy')</span>
                        <input type="text" class="form-control" name="boy_name" placeholder="Enter Boy Name">
                    </div>
					<div class="form-group">
                        <label>Other Contact</label> <span style ="color:#f71616;">('Like Delivery Boy or Pickup Boy')</span>
                        <input type="text" class="form-control" name="boy_contact" placeholder="Other Contact">
                    </div>
                    <div class="form-group">
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header">
                <h5 class="m-b-0">
                    Upload Warehouse Hub File
                </h5>
            </div>
            <div class="card-body">
				<div class="col-sm-12 p-b-10" style="margin-left: -15px;">
                Download sample file : <a class="text-info" href="<?= base_url('assets/hub_file.csv'); ?>">Download</a>
                </div>
                <form method="post" action="<?php echo base_url('admin/warehouse_hub/uploadfile');?>" enctype="multipart/form-data">
					<div class="form-group" style="margin-top:2px;">
						<label class="font-secondary">Upload</label>
						<input type="file" class="form-control" name="hubfileImport" required accept='.xls,.xlsx'>
					</div>
					<div class="form-group">
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
