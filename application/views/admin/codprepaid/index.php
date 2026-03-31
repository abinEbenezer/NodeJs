	<div class="row">
			<div class="col-md-12">
				<div class="card m-b-30">
					<div class="card-header">
						<div class="row">
							<div class="col-sm-10">
								<h6 class="m-b-0">
									<i class="mdi mdi-checkbox-intermediate"></i> Orders
								</h6>
							</div>
							<div class="col-md-2 m-auto">
								<div class="form-group">
								<select id="paymenttype" required="" name="payment_method" onchange="window.location = '<?= current_url() ?>?date_range=' + this.value" class="form-control">
									<option <?php if ($date_range == '' || empty($date_range)) { ?> selected="" <?php } ?> value="all">All</option>
									<option <?php if ($date_range == 'today') { ?> selected="" <?php } ?> value="today">Today</option>
									<option <?php if ($date_range == 'yesterday') { ?> selected="" <?php } ?> value="yesterday">Yesterday</option>
									<option <?php if ($date_range == 'last7') { ?> selected="" <?php } ?> value="last7">Last 7 Days</option>
									<option <?php if ($date_range == 'last30') { ?> selected="" <?php } ?> value="last30" >Last 30 Days</option>
									<option <?php if ($date_range == 'this_month') { ?> selected="" <?php } ?> value="this_month">This Month</option>
									<option <?php if ($date_range == 'last_month') { ?> selected="" <?php } ?> value="last_month">Last Month</option>
								</select>
								</div>
							</div>
						</div>
					</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-hover table-sm">
								<thead>
									<tr>
										<th>Seller</th>
										<th>Company Name</th>
										<th>COD</th>
										<th>Prepaid</th>
										<th>Total Shipments</th>
									</tr>
								</thead>
								<tbody>
								<?php
								$status_array= array();
								foreach($paymenttype as $pt)
								{
									$status_array[$pt->id]['name'] = $pt->firstname.' '.$pt->lastname;
									$status_array[$pt->id]['company_name'] = $pt->company_name;
									if($pt->payment_type=='COD')
									$status_array[$pt->id]['cod'] = $pt->total;
									if($pt->payment_type=='prepaid' ||$pt->payment_type=='Prepaid')
									$status_array[$pt->id]['prepaid'] = $pt->total;
								}
								foreach($status_array as $val){
								?>
								<tr>
								<td>
								<?php echo ucwords($val['name']);?><br>
								</td>
								<td>
								<?php echo ucwords($val['company_name']);?><br>
								</td>
								<td>
								<?= !empty($val['cod']) ? $val['cod'] : '0'; ?>
								</td>
								<td>
								<?php echo !empty($val['prepaid']) ? $val['prepaid'] : '0';?><br>
								</td>
								<td>
								<?php echo (!empty($val['cod']) ? $val['cod'] : '0') + (!empty($val['prepaid']) ? $val['prepaid'] : '0');?><br>
								</td>
								</tr>
								<?php
								}
								?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>