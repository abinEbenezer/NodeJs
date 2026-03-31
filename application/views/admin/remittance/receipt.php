    <div class="row">
		<div class="col-md-12">
			<div class="card m-b-30">
				<div class="card-header">
					<div class="row">
						<div class="col-sm-10">
							<h6 class="m-b-0">
							<i class="mdi mdi-checkbox-intermediate"></i> Receipt #<?= $receipt->id; ?>
							</h6>
						</div>
						<div class="col-sm-2">
						<a class="text-info" href="admin/remittance/reports/receipt_history"> < Back to History</a>
						</div>
					</div>
				</div>
				<div class="card-body">
					<ul class="nav nav-tabs">
						<li class="nav-item">
							<a class="nav-link <?= ($report_type == 'awb') ? 'active' : '' ?>" href="admin/remittance/receipt/<?= $receipt->id; ?>/awb">AWB Report</a>
						</li>
						<li class="nav-item">
							<a class="nav-link <?= ($report_type == 'seller') ? 'active' : '' ?>" href="admin/remittance/receipt/<?= $receipt->id; ?>/seller">Seller Report</a>
						</li>
					</ul>
					<?= $inner_content; ?>
				</div>
			</div>
		</div>
    </div>
        