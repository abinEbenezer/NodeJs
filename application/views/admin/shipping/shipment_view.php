		<link rel="stylesheet" href="assets/css/popup_style.css">
		<?php
		/*pr($this->data['order']);
        pr($this->data['warehouse']);
        pr($this->data['products']);
        pr($this->data['shipping']);
        pr($this->data['shippinghistory']);
		pr($this->data['courier']);*/
		?>
		<?php
		if (empty($order->package_length && $order->package_height && $order->package_breadth)) {
			$dim = "Null";
		} else {
			$dim = $order->package_length . ' x ' . $order->package_height . ' x ' . $order->package_breadth;
		}
		$packageWeight = is_numeric($order->package_weight) ? round($order->package_weight / 1000, 2) : 0;
		$chargedWeight = is_numeric($shipping->charged_weight) ? round($shipping->charged_weight / 1000, 2) : 0;
		$appliedWeight = is_numeric($order->package_weight) ? round($order->package_weight / 1000, 2) : '0';
		$revvalue = ($order->order_payment_type == 'reverse') ? 'Reverse' : 'No';
		$rtodate	= ($shipping->rto_date == '0') ? 'Not In RTO' : date('M d, Y', $shipping->rto_date);
		?>
		<div class="modal right fade show" id="shipment-view-modal" tabindex="-1" role="dialog" aria-modal="true" style="padding-right: 5px; display: block;">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close xs-close" data-dismiss="modal">×</button>
						<div class="row w-100">
							<div class="col-md-4 account d-flex">
								<div>
									<span class="modal-title">View Page</span>
								</div>
							</div>
						</div>
					</div>
					<div class="card due-dates">
						<div class="card-body">
							<div class="row">
								<div class="table-responsive" style="margin-top: 15px;">
									<table class="table table-hover table-sm">
										<thead>
											<tr>
												<th>Shipment ID</th>
												<th>Shipment Date</th>
												<th>Courier Name</th>
												<th>AWB No</th>
												<th>Shipment status</th>
											</tr>
										</thead>
										<tbody>
											<?php
											if (!empty($shippinghistory)) {
												foreach ($shippinghistory as $shiphistory) {
											?>
													<tr>
														<td><?php echo $shiphistory->shipping_id ?></td>
														<td><?= date('d-m-Y', $shiphistory->shipping_created); ?></td>
														<td><?= $shiphistory->courier_name; ?></td>
														<td><?= strtoupper($shiphistory->awb_number); ?></td>
														<td>
															<?php if ($shiphistory->ship_status == 'new') { ?>
																<button <?php if (!empty($shiphistory->ship_message)) { ?> data-toggle="tooltip" data-html="true" title="<?= $shiphistory->ship_message; ?>" <?php } ?> type="button" class="btn btn-outline-warning btn-sm">Processing</button>
															<?php } else if ($shiphistory->ship_status == 'booked') { ?>
																<button type="button" class="btn btn-outline-success btn-sm">Booked</button>
															<?php } elseif ($shiphistory->ship_status == 'pending pickup') { ?>
																<button type="button" class="btn btn-outline-info btn-sm">Waiting for Pickup</button>
															<?php } elseif (in_array($shiphistory->ship_status, array('lost', 'damaged'))) {
															?>
																<button type="button" class="btn btn-outline-warning btn-sm"><?= ucwords($shiphistory->ship_status) ?></button>
															<?php } elseif ($shiphistory->ship_status == 'cancelled') {
															?>
																<button type="button" class="btn btn-outline-danger btn-sm">Cancelled</button>
															<?php } elseif ($shiphistory->ship_status == 'exception') { ?>
																<button <?php if (!empty($shiphistory->ship_message)) { ?> data-toggle="tooltip" data-html="true" title="<?= $shiphistory->ship_message; ?>" <?php } ?> type="button" class="btn btn-outline-warning btn-sm">Exception</button>
															<?php } else { ?>
																<button type="button" class="btn btn-outline-info btn-sm"><?= $shiphistory->ship_status; ?></button>
															<?php } ?>
														</td>
													</tr>
												<?php
												}
											} else {
												?>
												<tr>
													<td colspan="11" class="text-center">No Records found</td>
												</tr>
											<?php } ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-body">
						<div class="task-infos">
							<ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified">
								<li class="nav-item"><a class="nav-link active" href="#orders-details" data-toggle="tab">Order Details</a></li>
								<li class="nav-item"><a class="nav-link" href="#billing-related" data-toggle="tab">Billing Details</a></li>
							</ul>
							<div class="tab-content">
								<div class="tab-pane active" id="orders-details">
									<!--Vikalp Sharma-->
									<div class="card m-b-30" style="border: none !important;">
										<div class="card-body">
											<div class="accordion " id="accordionExample3">
												<div class="card" style="border: 1px solid #d3e0e9;">
													<div class="card-header" id="exampleOne">
														<h5 class="mb-0">
															<a href="#!" class="d-block" data-toggle="collapse" data-target="#example3-collapseOne" aria-expanded="true" aria-controls="collapseOne">
																<i class="mdi mdi-home"></i> Order
															</a>
														</h5>
													</div>
													<div id="example3-collapseOne" class="collapse" aria-labelledby="exampleOne" data-parent="#accordionExample3">
														<div class="card-body">
															<table class="table" id="ordertable">
																<tbody>
																	<tr>
																		<td>Order:</td>
																		<td><?php echo $order->order_id; ?></td>
																	</tr>
																	<tr>
																		<td>Order Date:</td>
																		<td><?php echo  date('M d, Y', $order->order_date); ?></td>
																	</tr>
																	<tr>
																		<td>Payment Type:</td>
																		<td><?php echo ucwords($order->order_payment_type); ?></td>
																	</tr>
																	<tr>
																		<td>Order Amount:</td>
																		<td><?php echo ucwords($order->order_amount); ?> ₹</td>
																	</tr>
																	<tr>
																		<td>Weight:</td>
																		<td><?php echo $packageWeight; ?> Kg</td>
																	</tr>
																	<tr>
																		<td>Dimension:</td>
																		<td><?php echo $dim; ?></td>
																	</tr>
																</tbody>
															</table>
														</div>
													</div>
												</div>
												<div class="card" style="border: 1px solid #d3e0e9;">
													<div class="card-header" id="exampleTwo">
														<h5 class="mb-0">
															<a href="#!" class="d-block collapsed" data-toggle="collapse" data-target="#example3-collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
																<i class="mdi mdi-message"></i> Product
															</a>
														</h5>
													</div>
													<div id="example3-collapseTwo" class="collapse" aria-labelledby="exampleTwo" data-parent="#accordionExample3">
														<div class="card-body">
															<div class="customer_address">
																<table class="customertable">
																	<thead>
																		<tr>
																			<td>Name: </td>
																			<td style="font-weight: 500;"><?php echo ucwords($order->shipping_fname . ' ' . $order->shipping_lname); ?></td>
																		</tr>
																		<tr>
																			<td>Address: </td>
																			<td style="font-weight: 500;"><?php echo $order->shipping_address . ' ' . $order->shipping_address_2 . ' ' . $order->shipping_city . ' ' . $order->shipping_state . ' ' . $order->shipping_zip . ' ' . $order->shipping_country; ?></td>
																		</tr>
																		<tr>
																			<td>Phone:</td>
																			<td style="font-weight: 500;"><?php echo $order->shipping_phone; ?></td>
																		</tr>
																	</thead>
																</table>
															</div>
															<div class="seller_address">
																<table class="sellertable">
																	<thead>
																		<tr>
																			<td>Warehouse:</td>
																			<td style="font-weight: 500;"><?php echo $warehouse->name; ?></td>
																		</tr>
																		<tr>
																			<td>Phone:</td>
																			<td style="font-weight: 500;"><?php echo $warehouse->phone; ?></td>
																		</tr>
																		<tr>
																			<td>Address:</td>
																			<td style="font-weight: 500;"><?php echo $warehouse->address_1 . ' ' . $warehouse->address_2 . ' ' . $warehouse->city . ' ' . $warehouse->state . ' ' . $warehouse->country . ' ' . $warehouse->zip; ?></td>
																		</tr>
																		<tr>
																			<td>GST No:</td>
																			<td style="font-weight: 500;"><?php echo $warehouse->gst_number; ?></td>
																		</tr>
																	</thead>
																</table>
															</div>
															<table class="producttable">
																<thead>
																	<tr>
																		<th id="first-th"> # </th>
																		<th id="second-th"> Item &amp; Description </th>
																		<th id="third-th"> Qty </th>
																		<th id="fourth-th"> Rate </th>
																		<th id="fifth-th"> SKU </th>
																	</tr>
																</thead>
																<tbody class="product-body">
																	<?php
																	$i = 1;
																	foreach ($products as $details) {
																	?>
																		<tr>
																			<td><?php echo $i; ?></td>
																			<td><?php echo $details->product_name; ?></td>
																			<td><?php echo $details->product_qty; ?></td>
																			<td><?php echo $details->product_price; ?> ₹</td>
																			<td><?php echo $details->product_sku; ?></td>
																		</tr>
																	<?php
																		$i++;
																	}
																	?>
																</tbody>
															</table>
															<div class="product-div">
																<div class="product-left">
																</div>
																<div class="product-right">
																	<table>
																		<tbody>
																			<tr>
																				<td id="first-value"><strong> Shipping Charge </strong></td>
																				<td id="second-value"><strong><?php echo  $order->shipping_charges; ?> ₹</strong><br></td>
																			</tr>
																			<tr>
																				<td id="third-value"> Discount </td>
																				<td id="fourth-value"><strong><?php echo  $order->discount; ?> ₹</strong><br></td>
																			</tr>
																			<tr>
																				<td id="fifth-value"> <strong> Total </strong></td>
																				<td id="sixth-value"><strong><?php echo  $order->order_amount; ?> ₹</strong><br></td>
																			</tr>
																		</tbody>
																	</table>
																</div>
															</div>
														</div>
													</div>
												</div>
												<!--<div class="card" style="border: 1px solid #d3e0e9;">
							<div class="card-header" id="fullfillmentexample">
								<h5 class="mb-0">
									<a href="#!" class="d-block collapsed" data-toggle="collapse" data-target="#fullfillmentexample-fullfillmentexampleThree" aria-expanded="false" aria-controls="fullfillmentexampleThree">
									<i class="mdi mdi-lock"></i> Fullfillment Status
									</a>
								</h5>
							</div>
							<div id="fullfillmentexample-fullfillmentexampleThree" class="collapse" aria-labelledby="fullfillmentexample" data-parent="#accordionExample3">
								<div class="card-body">
									<table class="table" id="ordertable">
										<tbody>
										<tr>
										<td>Fullfillment:</td>
										<td><?php echo $order->order_id; ?></td>
										</tr>
										<tr>
										<td>Message Sendor Status:</td>
										<td>
										<?php
										if ($shipping->in_transit_sms == '0') {
										?>
											<a href="#" class="btn btn-outline-warning btn-sm">Send Message</a>
										<?php
										} else {
										?>
											<button class="btn btn-outline-info btn-sm">Sent</button>
										<?php
										}
										?>
										</td>
										</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>-->
											</div>
										</div>
									</div>
								</div>
								<div class="tab-pane task-related" id="billing-related">
									<div class="card m-b-30" style="border: none !important;">
										<div class="card-body">
											<div class="accordion " id="BillingExample3">
												<div class="card" style="border: 1px solid #d3e0e9;">
													<div class="card-header" id="Billing">
														<h5 class="mb-0">
															<a href="#!" class="d-block collapsed" data-toggle="collapse" data-target="#Billing-BillingThree" aria-expanded="false" aria-controls="BillingThree"><i class="mdi mdi-lock"></i> Billing Details
															</a>
														</h5>
													</div>
													<div id="Billing-BillingThree" class="collapse" aria-labelledby="Billing" data-parent="#BillingExample3">
														<div class="card-body">
															<table class="table" id="ordertable">
																<tbody>
																	<tr>
																		<td>Weight:</td>
																		<td><?php echo $packageWeight; ?> Kg</td>
																	</tr>
																	<tr>
																		<td>Charge Weight:</td>
																		<td><?php echo $chargedWeight; ?> Kg</td>
																	</tr>
																	<tr>
																		<td>Dimension:</td>
																		<td><?php echo $dim; ?></td>
																	</tr>
																	<tr>
																		<td>COD Fees:</td>
																		<td><?php echo $shipping->cod_fees; ?> ₹</td>
																	</tr>
																	<tr>
																		<td>Total Fees:</td>
																		<td><?php echo $shipping->total_fees; ?> Kg</td>
																	</tr>
																	<tr>
																		<td>Reversed:</td>
																		<td><?php echo $revvalue; ?></td>
																	</tr>
																	<tr>
																		<td>Applied Weight:</td>
																		<td><?php echo $appliedWeight; ?> Kg</td>
																	</tr>
																	<tr>
																		<td>Weight Charged:</td>
																		<td><?php echo $shipping->charged_weight; ?> ₹</td>
																	</tr>
																	<tr>
																		<td>RTO Charged:</td>
																		<td><?php echo $shipping->rto_charges; ?> ₹</td>
																	</tr>
																	<tr>
																		<td>Extra Charged Weight:</td>
																		<td><?php echo $shipping->rto_extra_weight_charges; ?> ₹</td>
																	</tr>
																	<tr>
																		<td>RTO Date:</td>
																		<td><?php echo $rtodate; ?></td>
																	</tr>
																	<tr>
																		<td>Extra Charged Weight:</td>
																		<td><?php echo $shipping->extra_weight_charges; ?> Kg</td>
																	</tr>
																</tbody>
															</table>
														</div>
													</div>
												</div>

												<div class="card" style="border: 1px solid #d3e0e9;">
													<div class="card-header" id="exampleThree">
														<h5 class="mb-0">
															<a href="#!" class="d-block collapsed" data-toggle="collapse" data-target="#example3-collapseThree" aria-expanded="false" aria-controls="collapseThree"><i class="mdi mdi-lock"></i> Remittance Details
															</a>
														</h5>
													</div>
													<div id="example3-collapseThree" class="collapse" aria-labelledby="exampleThree" data-parent="#accordionExample3">
														<div class="card-body">
															<table class="table" id="ordertable">
																<tbody>
																	<tr>
																		<td>Receipt Id:</td>
																		<td><?= $shipping->receipt_id; ?></td>
																	</tr>
																	<tr>
																		<td>Receipt Amount:</td>
																		<td><?= $shipping->receipt_amount; ?> ₹</td>
																	</tr>
																	<tr>
																		<td>Remittance Id:</td>
																		<td><?= $shipping->remittance_id; ?></td>
																	</tr>
																	<tr>
																		<td>Fees Refunded:</td>
																		<td><?= $shipping->fees_refunded; ?> ₹</td>
																	</tr>
																</tbody>
															</table>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>