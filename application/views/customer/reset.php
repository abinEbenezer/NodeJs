    <div class="row">
        <div class="col-md-8 mobile" style="background: #ffbe2e;height: 637px;">
            <h3 style="text-align: center;margin-top: 65px;display: block;margin-left: auto;margin-right: auto;">Delivering <b style="font-size: 50px;font-family: 'Poppins';">Happiness</b></h3>
            <img style="display: block;margin-left: auto;margin-right: auto;width: 55%;margin-top:55px;" src="<?php echo base_url();?>assets/login/images/Illustration.png">
        </div>
                
        <div class="col-md-4 abc" style="margin-top: 50px;display: block;margin-left: auto;margin-right: auto;">
            <img src="<?php echo base_url();?>assets/login/images/Logo.png" alt="Italian Trulli" style="width:50%;"><br>
            <div id="login" style="padding: 25px;">
                <div class="login">Reset Your Password<br></div>
                <?php if (!empty($error)) { ?>
                    <div class="formerror"><?= $error; ?></div><br>
                <?php } ?>
                <?php if (!empty($success)) { ?>
                    <div class="formsuccess"><?= $success; ?></div><br>
                <?php } ?>
                <form action="<?= current_url(); ?>" method="post">
                    <div class="container" style="margin-top:-14px;">
                        <div class="row" style="margin-top:50px;">
                            <div class="col-sm-12 v_button label" >
                                <label for="text" style="color: #333333;font-family: Poppins;font-size: 18px;">Enter Your New Password</label>
                                <input type="password" name="password" style="border-radius:0px;" required="" style="font-size: 18px;font-weight: 400;font-family: poppins;width: 100%;padding: 8px 20px;margin: 8px 0;display: inline-block;border: 1px solid #ccc;border-radius: 4px;box-sizing: border-box;background: #ccc;" placeholder="Enter New Password"/>
                            </div>
                            <div class="col-sm-12  v_button label">
                                <label for="email" style="color: #333333;font-family: Poppins;font-size: 18px;">Password</label>
                                <input type="password" name="passconf" style="font-size: 18px;font-weight: 400;font-family: poppins;width: 100%;padding: 8px 20px;margin: 8px 0;display: inline-block;border: 1px solid #ccc;border-radius: 4px;box-sizing: border-box;background: #ccc;" required="" placeholder="Enter Again"/>
                        </div>
                        <div class="col-12 col-md-12 col-sm-12 col-lg-12 col-xl-12 formbb" >
                            <button type="button btn" style="border-radius:7px;margin-top: 20px;">Reset Password</button>
                        </div>
                        <!-- <div class="account" style="margin-left: 76px;">Don't have an account?</div>
                        <div class="forgeta"><a style="color: #ff9600 !important;" href="users/signup">&nbsp;Sign Up Now</a></div> -->
                    </div>
                </form>
            </div>
        </div>		
    </div>