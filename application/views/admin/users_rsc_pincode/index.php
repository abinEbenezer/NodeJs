<div class="row">
	<div class="col-lg-6">
		<div class="card m-b-30">
			<div class="card-header">
				<h5 class="m-b-0">
				RSC Pincode Select for Sellers
				</h5>
			</div>
			<div class="card-body">
			<div class="form-group">
			<select name="filter[seller_id]" class="form-control js-select2 form-control-sm" onchange='show_user_page(this.value)' style="width: 100% !important;">
			<option value="">Select Seller</option>
			<?php
				foreach ($users as $values) {
			?>
			<option value="<?php echo $values->id; ?>"><?= $values->id; ?> - <?php echo ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
			<?php
			}
			?>
			</select>
			</div>
			</div>
		</div>
	</div>
</div>
<script>
    function show_user_page(user_id = false) {
        var page_url = '<?= current_url(); ?>/' + user_id;
        window.location.href = page_url;
    }
</script>