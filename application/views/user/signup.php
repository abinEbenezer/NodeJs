<style>
	.job-tag {
background: #000;
padding: 25px 0px;
max-width: 90%;
font-weight: 500;
position: relative;
box-shadow: -6px 4px 6px #333;
}

.job-tag-right {
position: absolute;
top: 0px;
right: -30px;
border-top: 55px solid #33333300;
border-left: 30px solid #000000;
border-right: 0px solid transparent;
border-bottom: 55px solid #146f7900;
}

.job-tag-left {
position: absolute;
width: 100%;
height: 100%;
background: #000;
left: -100%;
top: 0px;
box-shadow: -4px 4px 6px #333;
}

.job-tag .text-box {
color: #fff;
}

.job-tag .text-box h4 {
font-weight: 600;
}

.job-tag .text-box p {
margin-bottom: 0px;
;
}

.job-tag .text-box a {
color: #fcbc2d !important;
}

.whychooice-box {
background: #fff;
padding: 40px;
text-align: center;
height: 230px;
margin: 30px 0px;
}

.testimonial-sec {
padding: 50px 0px; background: #fff;
}

.testimonial-sec h2 {
font-weight: 600;
font-size: 36px;
margin-bottom: 25px;
color: 000;
}

.footer-sec {
padding: 30px 0px; text-align: center;
}
.footer-sec h2{font-weight: 600; font-size: 30px; color: #000; margin-bottom: 20px; line-height: 34px;}
.footer-sec p{margin-bottom: 2px; font-size: 24px; font-weight: 600;}
.footer-sec p a{ color: #ff6600 !important ;}

.btn-dark {
margin-top: 5px;
color: #fff;
background-color: #000000;
border-color: #000000;
text-transform: uppercase;
font-weight: 600;
letter-spacing: 1;
border-radius: 6px;
}

.btn-dark:hover {
color: #16110d;
background-color: #ffbe2e;
border-color: #ffbe2e;
}

.formbb p {
margin-top: 8px;
margin-bottom: 0px;
}

.formbb p a {
color: #f58220 !important;
}

.counter-sec {
background: #fff;
padding: 20px 0px;
}

.whyus-sec {
padding: 50px 0px;
}

@media(max-width:767px) {
.job-tag {
max-width: 100%;
width: 100%;
position: absolute;
left: 0px;
top: -130px;
box-shadow: inherit;
padding: 15px;
text-align: center;
}

.tq.tra {
text-align: center;
}

.job-tag-right,
.job-tag-left {
display: none;
}

.text-box h4 {
font-size: 18px;
}

.testimonial-sec {
background: #ffbe2e;
}
.header{height:200px;}
.signupform .v_button{display: block;width: 100%;}
.v_button .col-sm-6{margin-top: 15px;max-width: 100%;}
.whychooice-box{background: transparent;}
.footer-sec p{font-size: 18px;}
.footer-sec p i{display: none;}
.whyus-sec{padding: 20px 0px;}
.radio-toolbar label{font-size: .95rem;}

}
.formerror {
color: #cc0033 !important;
margin-left: 17px;
}

.formerror p {
color: #cc0033 !important;
font-weight: 600;
font-family: sans-serif;
}
		</style>
		<section class="sectionclass" id="one">
			<div class="container containersection">
				<div class="row abc">
					<div class="col-md-7">
						<div class="left_section">
							<h3>Delivering Happiness</h3>
							<ul class="firstsection">
								<li><i class="icons"><img src="<?php echo base_url();?>assets/signup/images/icons/1.png"></i> Shipping @ Rs. 25*
								</li>
								<li><i class="icons"><img src="<?php echo base_url();?>assets/signup/images/icons/2.png"></i> 18000+ Pin Codes &
									2500+ Network Cities</li>
								<li><i class="icons"><img src="<?php echo base_url();?>assets/signup/images/icons/3.png"></i> Xpress Delivery In
									24hrs*</li>
								<li><i class="icons"><img src="<?php echo base_url();?>assets/signup/images/icons/4.png"></i> 24 x 7 Customer
									Support</li>
								<li><i class="icons"><img src="<?php echo base_url();?>assets/signup/images/icons/5.png"></i> Best Warehousing &
									Cross Border Services</li>
								<li><i class="icons"><img src="<?php echo base_url();?>assets/signup/images/icons/6.png"></i> 35,000 Feet On
									Street For The Best Output</li>
							</ul>

						</div>
						<div class="job-tag">
							<div class="job-tag-left"></div>
							<div class="job-tag-right"></div>
							<div class="text-box">
								<h4>For Franchise & Jobs Enquiry, Email Us</h4>
								<p>
									<span><a href="mailto:franchise@xpressbees.com">franchise@xpressbees.com,</a></span>
									<span><a
											href="mailto:recruitment@xpressbees.com">recruitment@xpressbees.com</a></span>
								</p>
							</div>
						</div>
					</div>
					<div class="col-md-5 right_section">
						<div class="signupform">
							<div class="firstsection" id="myDiv">Sign Up</div>
							<?php if (!empty($error)) { ?>
							<div class="formerror" style="display: block;">
								<?= $error; ?>
							</div>
							<?php } ?>
							<?php if (!empty($success)) { ?>
							<div class="formsuccess" style="display: block;">
								<?= $success; ?>
							</div>
							<?php } ?>
							<form action="<?= current_url(); ?>" method="post">
								<p class="tq tra">Select your monthly shipping
									volume<span style="color:red;">*</span> </p>
								<div class="radio-toolbar te row justify-content-center">
									<div class="col-4 col-sm-4">
										<input type="radio" id="radioApple" name="shipping_volume" value="1-100" <?php echo set_radio('shipping_volume', '1-100'); ?>>
										<label class="moa" for="radioApple">1-100</label>
									</div>
									<div class="col-4 col-sm-4">
										<input type="radio" id="radioBanana" name="shipping_volume" value="101-1000" <?php echo set_radio('shipping_volume', '101-1000'); ?>>
										<label class="mob" for="radioBanana">101-1000</label>
									</div>
									<div class="col-4 col-sm-4">
										<input type="radio" id="radioOrange" name="shipping_volume" value="Above 1000" <?php echo set_radio('shipping_volume', 'Above 1000'); ?>>
										<label class="moc" for="radioOrange">Above 1000</label>
									</div>
								</div>
								<div class="row">
									<div class="v_button">
										<div class="col-sm-6">
											<label for="text">First Name</label><span class="required" style="color:red;">*</span>
											<input type="text" name="fname" value="<?= set_value('fname'); ?>" required>
										</div>
										<div class="col-sm-6">
											<label for="text">Last Name</label><span class="required" style="color:red;">*</span>
											<input type="text" name="lname" value="<?= set_value('lname'); ?>" required>
										</div>
									</div>

									<div class="v_button">
										<div class="col-sm-6">
											<label for="email">Email ID</label><span class="required" style="color:red;">*</span>
											<input type="text" name="email" value="<?= set_value('email'); ?>" required>
										</div>

										<div class="col-sm-6">
											<label for="psw">Password</label><span class="required"
												style="color:red;">*</span>
											<input type="password" name="password" value="<?= set_value('password'); ?>" required="">
										</div>
									</div>
									<div class="v_button_1">
										<div class="col-sm-12">
											<label for="text">Company Name</label><span class="required" style="color:red;">*</span>
											<input type="text" name="companyname" value="<?= set_value('companyname'); ?>" required>
										</div>
									</div>
									<div class="v_button_1">
										<div class="col-sm-12">
											<label for="text">Phone No.</label><span class="required" style="color:red;">*</span>
											<input type="text" name="phone" value="<?= set_value('phone'); ?>" required>
										</div>
									</div>
									<div class="v_button_1">
										<div class="col-md-12 tc">
											<input type="checkbox" name="aggreetc" id="checktc" value="1" checked>
											<label class="checkmark" for="checktc" ><span>By submitting this form, you agree to
												XpressBees' User <a href="#">Privacy Statement.</a></span></label>
										</div>
									</div>
									<div class="col-md-12 formbb text-center">
										<button type="submit" class="btn btn-dark">Start Shipping</button>
										<p>Have an account? <a href="">Login Now</a></p>
									</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>

		<section class="two counter-sec text-center">
			<div class="container">
				<div class="row row-cols-5">
					<div class="col">
						<div class="counters">
							<div class="icon">3 M+</div>
							<div class="iconone">Shipment Handling Per Day</div>
						</div>
					</div>
					<div class="col">
						<div class="counters">
							<div class="icon"> 3,000+</div>
							<div class="iconone">Offices & Service Centres</div>
						</div>
					</div>
					<div class="col">
						<div class="counters">
							<div class="icon"> 52+</div>
							<div class="iconone"> Airport Connections</div>
						</div>
					</div>
					<div class="col">
						<div class="counters">
							<div class="icon">35,000+</div>
							<div class="iconone">Feet on Street</div>
						</div>
					</div>
					<div class="col">
						<div class="counters last-box">
							<div class="icon"> 2,500+</div>
							<div class="iconone">Network Cities</div>
						</div>
					</div>
				</div>
			</div>

		</section>
		<section class="two whyus-sec">
			<div class="container">
				<div class="row">
					<div class="col-12" style="text-align:center;font-size:36px;font-weight: 600;">
						Why Us?</div>
				</div>
				<div id="myCarousel" class="carousel slide w-100" data-ride="carousel">
					<div class="carousel-inner w-100" role="listbox">
						<div class="carousel-item active">
							<div class="col-lg-4 col-md-6">
								<div class="whychooice-box">
									<img src="<?php echo base_url();?>assets/signup/images/icon1.png">
									<div class="whynimbus">Grow<br></div>
									<div class="whynimbusone">Your Business Instantly With Us</div>
								</div>
							</div>
						</div>
						<div class="carousel-item">
							<div class="col-lg-4 col-md-6">
								<div class="whychooice-box">
									<img src="<?php echo base_url();?>assets/signup/images/icon2.png">
									<div class="whynimbus">Reach<br></div>
									<div class="whynimbusone">Out To Your Customers 24*7</div>

								</div>
							</div>
						</div>
						<div class="carousel-item">
							<div class="col-lg-4 col-md-6">
								<div class="whychooice-box">
									<img src="<?php echo base_url();?>assets/signup/images/icon3.png">
									<div class="whynimbus"> Enhance <br></div>
									<div class="whynimbusone">Your Profitability Through Our Tech-Empowered
										Solutions</div>
								</div>

							</div>
						</div>
					</div>

					<a class="carousel-control-prev w-auto" href="#myCarousel" role="button" data-slide="prev">
						<span class="carousel-control-prev-icon" aria-hidden="true"></span>
						<span class="sr-only">Previous</span>
					</a>
					<a class="carousel-control-next w-auto" href="#myCarousel" role="button" data-slide="next">
						<span class="carousel-control-next-icon" aria-hidden="true"></span>
						<span class="sr-only">Next</span>
					</a>

				</div>

				<div style="text-align: center;">
					<button onclick="window.scrollTo({top: 0, behavior: 'smooth'});" class="btn btn-dark" type="submit"
						style="border-radius:7px;width: auto; margin-left: 0px !important; padding: 10px 60px;">Start
						Shipping</button>
				</div>
			</div>
		</section>

		<section class="four testimonial-sec">
			<div class="container">
				<div class="row">
					<div class="col-12 text-center font-weight-bold">
						<h2>Testimonials</h2>
					</div>
				</div>
				<div id="Testimonial" class="carousel slide w-100" data-ride="carousel">
					<div class="carousel-inner w-100" role="listbox">
						<div class="carousel-item active">
							<div class="col-md-4 text-center">
								<div class="seller_portfolio" style="background: #ffbe2e;">
									<img src="<?php echo base_url();?>assets/signup/images/ViditAatrey.png">
									<div class="testimonialtwo" style="text-align:justify;">“Our relationship with
										XpressBees has been great for the last 2 years. Very responsive to business
										needs, open to feedback, and great service.”</div>
									<div class="testimonial">VIDIT AATREY</div> 
									<div class="testimonialone">Founder & CEO - Meesho</div>
									<div><img src="<?php echo base_url();?>assets/signup/images/stars.png" />
									</div>
								</div>
							</div>
						</div>
						<div class="carousel-item">
							<div class="col-md-4 text-center">
								<div class="seller_portfolio" style="background: #ffbe2e;">
									<img src="<?php echo base_url();?>assets/signup/images/VijayShekhar.png">
									<div class="testimonialtwo" style="text-align:justify;">“XpressBees has been a key
										partner for PayTM Mall since inception. Its reach and service quality ensures
										that millions of our customers receive their orders on time, every time.”</div>

									<div class="testimonial">VIJAY SHEKHAR SHARMA</div> 
									<div class="testimonialone">Founder & CEO - PayTM </div>
									<div><img src="<?php echo base_url();?>assets/signup/images/stars.png" />
									</div>
								</div>
							</div>
						</div>
						<div class="carousel-item">
							<div class="col-md-4 text-center">
								<div class="seller_portfolio" style="background: #ffbe2e;">
									<img src="<?php echo base_url();?>assets/signup/images/Pardeep.png">
									<div class="testimonialtwo" style="text-align:justify;">“Netmeds.com has depended on
										Xpressbees since our inception. They are an important courier partner and help
										us satisfy millions of customers in thousands of PIN codes all across India.”
									</div>

									<div class="testimonial">PRADEEP DADHA</div> 
									<div class="testimonialone">Founder & CEO - Netmeds.com</div>
									<center><img src="<?php echo base_url();?>assets/signup/images/stars.png">
									</center>
								</div>
							</div>
						</div>
					</div>
					<a class="carousel-control-prev w-auto" href="#Testimonial" role="button" data-slide="prev">
						<span class="carousel-control-prev-icon" aria-hidden="true"></span>
						<span class="sr-only">Previous</span>
					</a>
					<a class="carousel-control-next w-auto" href="#Testimonial" role="button" data-slide="next">
						<span class="carousel-control-next-icon" aria-hidden="true"></span>
						<span class="sr-only">Next</span>
					</a>
				</div>
			</div>
		</section>
		<section style="background: #f8f8f8;">
			<div class="container">
				<div class="footer-sec">
					<h2>For Enquiries and Feedback</h2>
					<p><i class="icons"><img src="<?php echo base_url();?>assets/signup/images/call.png"></i> <a href="tel:(020) 4911 6100"> (020) 4911 6100</a></p>
					<p><i class="icons"><img src="<?php echo base_url();?>assets/signup/images/email.png"></i> <a href="mailto:customercare@xpressbees.com">customercare@xpressbees.com</a></p>
					
				</div>
			</div>
		</section>