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
                    <img src="<?php echo base_url(); ?>assets/login/images/Logo.png" alt="Italian Trulli" style="width:50%;"><br>
                    <div id="login" style="padding: 25px;">
                        <div class="welcome"> Welcome back!<br></div>
                        <div class="login" >Login to Your Account<br></div>
                        <form action="<?= current_url(); ?>" method="post">
                            <?php if (!empty($error)) { ?>
                                <div class="formerror"><?= $error; ?></div><br>
                            <?php } ?>
                            <?php if (!empty($success)) { ?>
                                <div class="formsuccess"><?= $success; ?></div><br>
                            <?php } ?>
                            <div class="container" style="margin-top:-14px;">
                                <div class="row" style="margin-top:50px;">
                                    <div class="col-sm-12 v_button label" >
                                        <label for="text" style="color: #333333;font-family: Poppins;font-size: 18px;">Enter Your Email</label>
                                        <input type="email" name="email" style="width: 100%;
    font-size: 18px;
    border: none;
    margin: 5px 0 22px;
    display: inline-block;
    border-bottom: 1px solid #c2aeae;
    font-weight: 400;
    font-family: poppins;" required>
                                    </div>
                                    <div class="col-sm-12  v_button label">
                                        <label for="email" style="color: #333333;font-family: Poppins;font-size: 18px;">Password</label>
                                        <input type="password" style="width: 100%;
    font-size: 18px;
    border: none;
    margin: 5px 0 22px;
    display: inline-block;
    border-bottom: 1px solid #c2aeae;
    font-weight: 400;
    font-family: poppins;" name="password" required>
                                </div>
                                <div class="forget resp">
                                    <a style="color: #ff9600 !important;" href="users/forgot">Forgot Password?</a>
                                </div>
                                <div class="col-12 col-md-12 col-sm-12 col-lg-12 col-xl-12 formbb" >
                                    <button type="button btn" style="border-radius:7px;margin-top: 20px;">Login</button>
                                </div>
                                <div class="account">Don't have an account?</div>
                                <div class="forgeta">
                                    <!-- <a style="color: #ff9600 !important;" href="users/signup">&nbsp;Sign Up Now</a> -->
                                    <a style="color: #ff9600 !important;" href="https://shipment.xpressbees.com/users/signup">&nbsp;Sign Up Now</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>		
                </div>
            </div>
<?php

if (!empty($_GET['register']) && $_GET['register'] == 'success') {
?>
    <!-- Event snippet for Sign-up conversion page -->
    <script>
        gtag('event', 'conversion', {
            'send_to': 'AW-369022235/63U2CIfG95ICEJuq-68B'
        });
    </script>
<?php
}
?>