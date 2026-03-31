<script src="assets/vendor/jquery/jquery.min.js"></script>
 	<div class="row">
         <div class="col-md-2"></div>  
         <div class="col-md-8">
         	<div class="card">
         		
         		<div class="card-body">
                     <?php //pr($data); ?>
						<?php $action_url = rtrim($action, '/') . '/_payment'; ?>
						<?php if (empty($hash) || empty($amount) || empty($tid)) { ?>
					<div class="alert alert-danger">Payment initiation failed: missing required fields (txnid, amount or hash).</div>
					<?php $auto_submit = false; ?>
				<?php } else { ?>
						<form action="<?php echo $action_url; ?>" method="post" id="payuForm" name="payuForm" enctype="multipart/form-data">
					<?php $auto_submit = true; ?>
				<?php } ?>
 		                <input type="hidden" name="key" value="<?php echo $mkey; ?>" />
 		                <input type="hidden" name="hash" value="<?php echo $hash; ?>"/>
 		                <input type="hidden" name="txnid" value="<?php echo $tid; ?>" />
 		                <div class="form-group">
 		                  
 		                    <input type="hidden" class="form-control" name="amount" value="<?php echo $amount; ?>"  readonly/>
 		                </div>
 		                <div class="form-group">
 		                 
 		                    <input  type="hidden"class="form-control" name="firstname" id="firstname" value="<?php echo $name; ?>" readonly/>
 		                </div>
 		                <div class="form-group">
 		                
 		                    <input type="hidden" class="form-control" name="email" id="email" value="<?php echo $mailid; ?>" readonly/>
 		                </div>
 		                <div class="form-group">
 		                 
 		                    <input type="hidden" class="form-control" name="phone" value="<?php echo $phoneno; ?>" readonly />
 		                </div>
 		                <div class="form-group">
 		               
 		                    <input type="hidden" class="form-control" name="productinfo" value="<?php echo $productinfo; ?>" readonly>
 		                </div>
 		         
 		                <div class="form-group">
 		                    <input name="surl" value="<?=base_url('Payment_Security_Deposit/payustatus'); ?>" size="64" type="hidden" />
 		                    <input name="furl" value="<?=base_url('Payment_Security_Deposit/payustatus'); ?>" size="64" type="hidden" />  
 		                    <!--for test environment comment  service provider   -->
 		                 
 		                </div>
 
 						<input type="hidden" id="udf1" name="udf1" value="<?php echo $udf1; ?>" />
 						<input type="hidden" id="udf2" name="udf2" value="<?php echo $udf2; ?>" />
 						<input type="hidden" id="udf3" name="udf3" value="<?php echo $udf3; ?>" />
 						<input type="hidden" id="udf4" name="udf4" value="<?php echo $udf4; ?>" />
 						<input type="hidden" id="udf5" name="udf5" value="<?php echo $udf5; ?>" />
 		                <div class="form-group float-right">
 		                	<!-- <input type="submit" value="Pay Now" class="btn btn-success" /> -->
 		                </div>
 		            </form> 
         		</div>
         	</div>
         	                                   
         </div>
         <div class="col-md-2"></div>
     </div>
 	<script>
 
	window.onload = function () {
		if (<?php echo (!empty($auto_submit) && $auto_submit) ? 'true' : 'false'; ?>) {
			var f = document.forms['payuForm'];
			if (f) f.submit();
		}
	};
 </script>
 
 