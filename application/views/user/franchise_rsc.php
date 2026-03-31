<div class="row">
    <div class="col" style="margin:50px;">
        <h2 class="text">Take the Next Step Towards</h2>
        <h1 class="heading">BUSINESS GROWTH</h1>
            <div class="secondsection">
                <img style="display: block;margin-left: auto;margin-right: auto;width: 70%;margin-top:55px;" src="<?php echo base_url();?>assets/signup/images/Illustration.png"/>
            </div>
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            
        </div>
    </div>
    <div class="col signup box" style="margin:20px;padding: 25px;border-radius:5px;">
        <h2 style="text-align: center;">Sign Up</h2>
        <p style="text-align: center;font-size: 14px;color: #004085;">Please Share Some basic details about your current business to become a Xpressbees franchise</p>
        <?php if (!empty($error)) { ?>
            <div class="formerror"><?= $error; ?></div><br>
        <?php } ?>
        <?php if (!empty($success)) { ?>
            <div class="formsuccess"><?= $success; ?></div><br>
        <?php } ?>
        <form action="<?= current_url(); ?>" method="post">
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="usr">Name*</label>
                    <input type="text" class="form-control" id="usr" name="franchisename" value="<?= set_value('franchisename'); ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="usr">Company Name*</label>
                    <input type="text" class="form-control" id="usr" name="fcompname" value="<?= set_value('fcompname'); ?>">
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="mobile">Mobile No*</label>
                    <input type="text" class="form-control" id="mobile" name="franchisemobile" value="<?= set_value('franchisemobile'); ?>" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="email">Email ID*</label>
                    <input type="email" class="form-control" id="email" name="franchiseemail" value="<?= set_value('franchiseemail'); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-12">
                    <label for="mobile">Password*</label>
                    <input type="password" class="form-control" id="password" name="franchisepass" value="<?= set_value('franchisepass'); ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-12">
                    <label for="mobile">RSC Code*</label>
                    <input type="text" class="form-control" id="rsccode" name="franchisersccode" value="<?= set_value('franchisersccode'); ?>" required>
                </div>
            </div>
            <h6>State and pincode where office is located*</h6>
            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <input type="text" class="form-control" name="state" placeholder="State" id="usr" value="<?= set_value('state'); ?>" required>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <input type="text" class="form-control" name="city" placeholder="City" id="usr" value="<?= set_value('city'); ?>" required>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <input type="text" class="form-control" name="area" placeholder="Area" id="usr" value="<?= set_value('area'); ?>" required>
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <input type="text" class="form-control" name="pincode" placeholder="Pincode" id="usr" value="<?= set_value('pincode'); ?>" required>
                    </div>
                </div>
            </div>
            <div class="text-center">
            <button class="button" type="submit" name="submit" >Submit</button>
            </div>
        </form>
    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script>
//Interest script//
$('#typebox').hide();
$("input[id$='otherradio']").click(function() {
  $('#typebox').show();
});
$("input[id$='withradio']").click(function() {
  $('#typebox').hide();
});
$("input[id$='withradio2']").click(function() {
  $('#typebox').hide();
});

$('#typeoffice').hide();
$("input[id$='otherradiooffice']").click(function() {
  $('#typeoffice').show();
});
$("input[id$='withradiooffice']").click(function() {
  $('#typeoffice').hide();
});
$("input[id$='withradiooffice2']").click(function() {
  $('#typeoffice').hide();
});
$("input[id$='withradiooffice3']").click(function() {
  $('#typeoffice').hide();
});

$('#typeinfra').hide();
$("input[id$='otherradioinfra']").click(function() {
  $('#typeinfra').show();
});
$("input[id$='withradioinfra']").click(function() {
  $('#typeinfra').hide();
});
$("input[id$='withradioinfra2']").click(function() {
  $('#typeinfra').hide();
});
</script>