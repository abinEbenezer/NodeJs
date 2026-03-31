<?php 
$q=$this->db->get('payment_gateway');
$getway = $q->row();

$getpermission =$getway->payment_gateway;
$userids = array(6046, 27345, 24);
 if ($getpermission=='payu') { 
    $key=!empty($this->config->item('payu_merchant_key'))? $this->config->item('payu_merchant_key'):'BLZ94I';
 ?>
    <form action="/payu/checkout" method="post">
    <!-- <form action="https://test.payu.in/_payment" method="post" id="payuForm" name="payuForm"> -->
                        <input type="hidden" name="key" id ="key" value="<?=$key?>" />
                        <input type="hidden" name="hash" id="hash" value=""/>
                        <input type="hidden" name="txnid" id="txnid" value="" />
<p>Enter the amount for your recharge</p>
<div class="form-group row">
    <label for="inputPassword" class="col-sm-3 text-right col-form-label">Amount</label>
    <div class="col-sm-6">
        
    <input type="text" autocomplete="off" name="filter[order_ids]"  class="form-control" required=""  id="recharge_wallet_amountpayu" value="500" placeholder="Enter Amount">
   <input type="hidden"  id="recamt" name="amount" value="500" />
    </div>
    <div class="col-sm-12 text-center m-t-20">
        <button type="button" class="btn btn-outline-success btn-sm set_recharge_amountpayu" data-amount="500">500</button>
        <button type="button" class="btn btn-outline-success btn-sm set_recharge_amountpayu" data-amount="1000">1000</button>
        <button type="button" class="btn btn-outline-success btn-sm set_recharge_amountpayu" data-amount="2000">2000</button>
        <button type="button" class="btn btn-outline-success btn-sm set_recharge_amountpayu" data-amount="5000">5000</button>
        <button type="button" class="btn btn-outline-success btn-sm set_recharge_amountpayu" data-amount="10000">10000</button>
        <input type="hidden" class="form-control" name="firstname" id="firstname" value="<?php echo $user_details->fname.' '.$user_details->lname; ?>" readonly/>
        <input type="hidden" class="form-control" name="email" id="email" value="<?php echo $user_details->email; ?>" readonly/>
        <input type="hidden" class="form-control" name="phone" id="phone" value="<?php echo $user_details->phone; ?>" readonly />
        <input type="hidden" class="form-control" name="productinfo" id="productinfo"  value="Recharge Wallet" readonly>
        <input type="hidden" name="surl" value="<?=base_url('payment/payustatus')?>" id="surl" size="64" type="hidden" />
        <input type="hidden" name="furl" value="<?=base_url('payment/payustatus')?>" id="furl" size="64" type="hidden" /> 
    </div>
</div>

<div class="row">
    <div class="col-sm-12 text-center">
       
     
        <!-- <button type="button" class="btn btn-primary recharge_wallet_payu" id="gethash">Recharge</button> -->
        <button type="submit" class="btn btn-primary" id="conf" >Recharge</button>
</form>
    </div>
</div>
<script>
     $('#recharge_wallet_amountpayu').on('change', function(e){
       var amt= $('#recharge_wallet_amountpayu').val();
       if(amt!=''){
        $('#recamt').val(amt);
       }
     })
        $('.set_recharge_amountpayu').on('click', function(e) {
        var recharge_amount = $(this).attr('data-amount');
       
        $('#recharge_wallet_amountpayu').val(recharge_amount);
        $('#recamt').val(recharge_amount);
       
    });
     $('#conf').on('click', function(e) {
    var reamt=$('#recharge_wallet_amount').val();
    var amt=$('#recamt').val();
    

    if(amt=='' && reamt==''){
        alert('Please Select Recharge Amount');
    }
});
    </script>
<?php }
 else if ($getpermission=='razorpay') { 
?>
<p>Enter the amount for your recharge</p>
<div class="form-group row">
    <label for="inputPassword" class="col-sm-3 text-right col-form-label">Amount</label>
    <div class="col-sm-6">
        <input type="text" autocomplete="off" name="filter[order_ids]"  class="form-control" required=""  id="recharge_wallet_amount" placeholder="Enter Amount" value="500">
    </div>
    <div class="col-sm-12 text-center m-t-20">
        <button type="button" class="btn btn-outline-success btn-sm set_recharge_amount" data-amount="500">500</button>
        <button type="button" class="btn btn-outline-success btn-sm set_recharge_amount" data-amount="1000">1000</button>
        <button type="button" class="btn btn-outline-success btn-sm set_recharge_amount" data-amount="2000">2000</button>
        <button type="button" class="btn btn-outline-success btn-sm set_recharge_amount" data-amount="5000">5000</button>
        <button type="button" class="btn btn-outline-success btn-sm set_recharge_amount" data-amount="10000">10000</button>
    </div>
</div>

<div class="row">
    <div class="col-sm-12 text-center">
        <button type="button" class="btn btn-primary recharge_wallet_button">Recharge</button>
    </div>
</div>
<form id="rzp_success_form" method="post" action="<?= base_url('payment/response/razorpay'); ?>">
    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
</form>
<script src="https://checkout.razorpay.com/v1/checkout.js?v=1.0.0"></script>
<script>

    function pay_razorpay(amount = 0, payment_id = false, order_id = false) {
        if (payment_id == '')
            return false;
        var options = {
            "key": "<?= $this->config->item('razorpay_key'); ?>", // Enter the Key ID generated from the Dashboard
            "order_id": order_id,
            "amount": amount * 100,
            "currency": "INR",
            "name": "Xpressbees",
            "description": "Recharge wallet",
            "handler": rzp_response,
            "prefill": {
                "name": "<?= $user_details->fname . ' ' . $user_details->lname; ?>",
                "email": "<?= $user_details->email; ?>",
                "contact": "<?= $user_details->phone ?>"
            },
            "notes": {
                 "seller_id" : "<?= $user_details->id?>",
                "payment_id": payment_id,
                "order_id": "F_"+order_id,
            },
            "theme": {
                "color": "#12263f"
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.open();

    }


    function rzp_response(response) {
        document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
        document.getElementById('rzp_success_form').submit();
    }
</script>
<?php } ?>