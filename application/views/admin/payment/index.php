<div class="row">
     <div class="col-lg-12">
         <div class="card m-b-30">
             <div class="card-header">
                 <div class="row">
                     <div class="col-sm-6">
                         <h6><i class="mdi mdi-checkbox-intermediate"></i> Payment Gateway</h6>
                     </div>
                     <div class="col-sm-6 text-right">
 
                     </div>
                 </div>
             </div>
             <div class="card-body" style="margin-top: -15px;">
                 <?php //echo $payment_gateway; ?>
             <form method="post" action="<?= current_url(); ?>">
                             <div class="row">
                                 <div class="col-sm-4">
                                     <div class="alert alert-success fade show" role="alert">
                                         <div class="custom-control custom-radio">
                                             <input type="radio" required="" id="customRadio1" name="gateway" class="custom-control-input courier_priority" value="razorpay" <?php echo ((!empty($payment_gateway) && $payment_gateway == 'razorpay') ? 'checked' : ''); ?>>
                                             <label class="custom-control-label" for="customRadio1">Razorpay</label>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="col-sm-4">
                                     <div class="alert alert-success fade show" role="alert">
                                         <div class="custom-control custom-radio">
                                             <input type="radio" required="" id="customRadio2" name="gateway" class="custom-control-input courier_priority" value="payu" <?php echo ((!empty($payment_gateway) && $payment_gateway == 'payu') ? 'checked' : ''); ?>>
                                             <label class="custom-control-label" for="customRadio2">Payu</label>
                                         </div>
                                     </div>
                                 </div>
                             </div>
 
                             <div class="row m-t-20">
                                 <div class="col-sm-12 text-center">
                                     <button type="submit" class="btn btn-primary">Submit</button>
                                 </div>
                             </div>
                         </form>
             </div>
         </div>
     </div>
 </div>