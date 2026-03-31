<div class="container ">
    <div class="row">
        <div class="col-8 m-auto text-white p-t-10 ">
            <h1 class="fw-300 text-center" style="color: #393f4d !important;">Having an issue?
            </h1>
        </div>
    </div>
    <div class="row m-b-20 m-t-40">
        <div class="col-sm-12 m-b-20 text-center">
            <h4>Select Escalation Type</h4>
        </div>
        <div class="col-lg-3 col-md-6">
            <a href="escalations/new/shipment" class="card shadow-lg guide-item m-b-30  bg-primary">
                <div class="card-body text-white">
                    <h4 class=" p-t-20 ">Shipments related issues</h4>
                    <p>
                        Escalate here
                    </p>
                </div>
                <div class="text-center">
                    <img class="card-img" src="assets/img/guides/random-01.svg" alt="">
                </div>
            </a>

        </div>
        <div class="col-lg-3 col-md-6">
            <?php
            $url =
                array(
                    'filter' => array(
                        'start_date' => date('Y-m-d', strtotime('-10 days')),
                        'end_date' => date('Y-m-d'),
                        'pickup_done' => 'no'
                    ),
                    'success_msg' => 'Click on escalate button to raise a request.',
                );
            ?>

            <a href="pickups/?<?= http_build_query($url) ?>" target="_blank" class="card shadow-lg guide-item m-b-30  bg-success">
                <div class="card-body text-white">

                    <h4 class=" p-t-20 ">Pickups related issues</h4>
                    <p>
                        Escalate here
                    </p>

                </div>
                <div class="text-center">
                    <img class="card-img" src="assets/img/guides/random-02.svg" alt="">
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6">
            <a href="escalations/new/billing" class="card shadow-lg guide-item m-b-30  bg-info">
                <div class="card-body text-white">

                    <h4 class=" p-t-20 ">Billing & Remittance</h4>
                    <p>
                        Escalate here
                    </p>
                </div>
                <div class="text-center">
                    <img class="card-img" src="assets/img/guides/random-03.svg" alt="">
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6">
            <a href="billing/v/weight_reconciliation" class="card shadow-lg guide-item m-b-30  bg-danger">
                <div class="card-body text-white">

                    <h4 class=" p-t-20 ">Weight Related Issues</h4>
                    <p>
                        Escalate here
                    </p>

                </div>
                <div class="text-center">
                    <img class="card-img" src="assets/img/guides/random-04.svg" alt="">
                </div>
            </a>

        </div>
        <div class="col-lg-3 col-md-6">
            <a href="escalations/new/tech" class="card shadow-lg guide-item m-b-30  bg-info">
                <div class="card-body text-white">

                    <h4 class=" p-t-20 ">Tech Related Issues</h4>
                    <p>
                        Escalate here
                    </p>
                </div>
                <div class="text-center">
                    <img class="card-img" src="assets/img/guides/random-05.svg" alt="">
                </div>
            </a>
        </div>
        <!-- <div class="col-lg-6 col-md-6">
            <div class="card shadow-lg guide-item m-b-30  bg-success">
                <div class="card-body text-white">
                    <form method="post" id="request_callback_form">
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class=" p-t-20 "><i class="mdi mdi-phone-incoming"></i> Request a callback</h4>
                            </div>

                            <div class="form-group col-sm-6">
                                <label for="inputPassword" class="col-form-label">Your Mobile No.</label>
                                <input type="number" class="form-control" required="" name="mobile" value="<?= $user_details->phone; ?>">
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="inputPassword" class="col-form-label">Query Related To:</label>
                                <select name="issue_type" required class="form-control">
                                    <option value="">Select</option>
                                    <option value="shipment">Shipment</option>
                                    <option value="pickup">Pickup</option>
                                    <option value="billing">Billing & Remittance</option>
                                    <option value="weight">Weight</option>
                                    <option value="tech">Tech</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="form-group col-sm-12">
                            <label>Add your message</label>
                            <textarea class="form-control" required="" rows="2" name="remarks" placeholder="Add here"></textarea>
                            </div>
                            <div class="form-group text-right col-sm-12 align-bottom">
                            <button class=" btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div> -->
    </div>
    <div class="row m-b-90 m-t-20">
        <div class="col-sm-12 text-center">
            <div class="card">
                <div class="card-body">
                <?php
if($users->is_franchise=='yes'){
$email='franchise.support@xpressbees.com';
}else{
    $email='wallet.support@xpressbees.com';
}

?>
                    For Urgent Support Connect us at <b> 02067294261 </b> | Email : <a class="text-info" href="mailto:<?php echo $email; ?>"><b><?php echo $email; ?></b></a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $("#request_callback_form").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'escalations/request_callback',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success) {
                    alert('Callback request placed successfully.');
                } else if (data.error)
                    alert(data.error);
            }
        });
    });
</script>