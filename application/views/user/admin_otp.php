<div class="row">
                <div class="col-md-7 mobile" style="background: #ffbe2e;height:635px;">
<div class="container">
  <div class="row" style="margin-top: 57px;">
    <div class="col-sm">
	<center><img src="<?php echo base_url(); ?>assets/login/images/grow.png"><center>
      <div><center> <h3><b><center>Grow</center></b></h3></center></div>
                    <div class="whynimbusone"><center>Your Business <br>Instantly With Us</center></div>
    </div>
	<div class="vl"></div>
    <div class="col-sm">
	<center><img src="<?php echo base_url(); ?>assets/login/images/icon2.png"  ></center>
      <div class="whynimbus"><center><h3><b>Reach</b></h3></center></div>
                    <div class="whynimbusone"><center>Out To Your<br> Customers 24*7</center></div>
    </div>
	<div class="vl"></div>
    <div class="col-sm">
	<center><img src="<?php echo base_url(); ?>assets/login/images/grow.png" ></center>
     <div class="whynimbus"><center><h3><b>Enhance</b></h3></center></div>
                    <div class="whynimbusone"><center>Your Profitability<br> Through Our Tech-<br>Empowered Solutions</center></div>
    </div>
  </div>
</div>
                    <img style="display: block;margin-left: auto;margin-right: auto;width: 55%;margin-top:40px;" src="<?php echo base_url(); ?>assets/login/images/Illustration.png"/>
                </div>
                
                <div class="col-md-5 abc" style="margin-top: 50px;display: block;margin-left: auto;margin-right: auto;">
                    <img src="<?php echo base_url(); ?>assets/login/images/logo.png" alt="Italian Trulli" style="width:50%;"><br>
                    <div id="login" style="padding: 25px;">
                        <div class="welcome"> Welcome back!<br></div>
                        <div class="login" >Login to Your Account<br></div>
                        <form action="<?= current_url(); ?>" method="post" id="submit_form">
                            <input type="hidden" name="resend" id="resend" value="" />
                            <?php if (!empty($error)) { ?>
                                <div class="formerror"><?= $error; ?></div><br>
                            <?php } ?>
                            <?php if (!empty($success)) { ?>
                                <div class="formsuccess"><?= $success; ?></div><br>
                            <?php } ?>
                            <div class="container" style="margin-top:-14px;">
                                <div class="row" style="margin-top:50px;">
                                    <div class="col-sm-12 v_button label" >
                                        <label for="text" style="color: #333333;font-family: Poppins;font-size: 18px;">Enter Your OTP</label>
                                        <input type="text" name="entered_otp" style="width: 100%;font-size: 18px;border: none;margin: 5px 0 22px;display: inline-block;border-bottom: 1px solid #c2aeae;font-weight: 400;font-family: poppins;" required>
                                    </div>
                                    <div timer id='timer' style="text-align: end;"></div>
                                    <div class="col-12 col-md-12 col-sm-12 col-lg-12 col-xl-12 formbb" style="text-align: end;">
                                        <a href="javascript:void(0)" onclick="resend_otp()"  id="re-btn"></a>
                                        <p id="timmer" style="display:none"></p>
                                    </div>
                                <div class="col-12 col-md-12 col-sm-12 col-lg-12 col-xl-12 formbb" >
                                    <button type="button btn" style="border-radius:7px;margin-top: 20px;">Submit</button>
                                </div>
                                <div class="account">Don't have an account?</div>
                                <div class="forgeta"><a style="color: #ff9600 !important;" href="users/signup">&nbsp;Sign Up Now</a></div>
                            </div>
                        </form>
                    </div>
                </div>		
                </div>
            </div>
<script type='text/javascript'>
$(document).ready(function()
{
    setTimeout(function()
    {
        var timeleft = 20;
        var downloadTimer = setInterval(function()
        {
            if(timeleft <= 0)
            {
                clearInterval(downloadTimer);
                document.getElementById('timmer').style.display = 'none';
                document.getElementById('re-btn').innerHTML ='Resend';
            }
            else
            {
                document.getElementById('timmer').style.display = 'block';
                document.getElementById('timmer').innerHTML = timeleft + " Seconds";
            }
            timeleft -= 1;
        }, 1000);
        
    }, 1000)
});
function resend_otp()
{
    document.getElementById('re-btn').innerHTML ='';
    document.getElementById('resend').value='re-send';
    $('#entered_otp').removeAttr('required');
    document.getElementById('submit_form').submit();  
}
</script>