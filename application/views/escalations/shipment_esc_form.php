<div class="container-fluid pull-up">
    <div class="row">
        <div class="col-lg-6">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="m-b-0">
                        Shipment Related Issues
                    </h5>
                    <p class="m-b-0 text-muted">
                        Fill the form below to raise request.
                    </p>
                </div>
                <div class="card-body ">
                    <form method="post" action="<?= current_url(); ?>" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="alert bg-gray-400">
                                    <div class="form-group">
                                        <input type="hidden" id="esc_shipment_id" value="" name="shipment_id">
                                        <label>AWB Numbers (Comma Separated)</label>
                                        <textarea class="form-control" id='textarea' required rows="4" name="awb_numbers" placeholder="Comma Separated"><?= set_value('awb_numbers', ''); ?></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Select Issue Category</label>
                                    <select name="sub_issue_category"  id="issue_type" required class="form-control" onclick="getissuetype()">
                                        <option value="">Choose one</option>
                                        <option value="request">Request</option>
                                        <option value="complaint">Complaint</option>
                                        <option value="query">Query</option>
                                        
                                    </select>
                                </div>


                                <div class="form-group">
                                    <label>Select Issue Type</label>
                                    <select name="issue" id="issue" required class="form-control">
                                        <option value="">Choose one</option>
                                        <!-- <option value="proof of delivery">Proof of Delivery</option>
                                        <option value="re-attempt">Re-attempt</option>
                                        <option value="self collect - branch address required">Self Collect - Branch Address Required</option>
                                        <option value="forward stuck in transit">Forward Stuck In Transit</option>
                                        <option value="forward delivery dispute">Forward Delivery Dispute</option>
                                        <option value="rto stuck in transit">RTO Stuck In Transit</option>
                                        <option value="rto delivery dispute">RTO Delivery Dispute</option>
                                        <option value="hold shipment">Hold Shipment</option>
                                        <option value="rto instruction">RTO Instruction</option>
                                        <option value="change payment type">Change Payment Type - COD/Prepaid</option>
                                        <option value="reverse pickup delivery issue">Reverse Pickup Delivery Issue</option>
                                        <option value="status mismatch">Status Mismatch</option>
                                        <option value="other">Other</option> -->
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Remarks (Optional)</label>
                                    <textarea class="form-control" id="remarktextarea" name="remarks" maxlength="300" placeholder="Enter Remark"><?= set_value('remarks', ''); ?></textarea>
                                    <span style="color: #8b0001;font-weight: 500;"><span class="countdown"></span> / 300 Character(s) Remaining</span>
                                </div>

                                <div class="form-group files">
                                    <label>Attachments (If any) </label>
                                    <input type="file" name="importFile[]" id="filetoupload" class="form-control" multiple="">
                                    <small>Maximum file size : 5 MB</small>
                                </div>

                                <div class="form-group text-right">
                                    <button type="submit" class="btn btn-info">Submit</button>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function getissuetype()
    {
        
        var selectedValue = $("#issue_type").val();
        document.getElementById('issue').options.length = 1;
        if(selectedValue=='request')
        {
        requestarray=["OTP request","Urgent Delivery","Reattempt","RTO instruction","Self collect - Branch address required","Alternate contact / address","POD required","Tech Error"];
        
            // for (var i = 0; i < requestarray.length; i++) {
            //     var select = document.getElementById("issue");
            //     var option = document.createElement('option');
            //     option.text =
            //      option.value = 
            //      requestarray[i];
            //     select.add(option);
            // }
            var select = document.getElementById("issue");
            var option = document.createElement('option');
            option.text ="OTP request" 
            option.value ="OTP request";
            select.add(option);

            var option = document.createElement('option');
            option.text ="Urgent Delivery" 
            option.value ="urgent delivery";
            select.add(option);

            var option = document.createElement('option');
            option.text ="Reattempt" 
            option.value ="re-attempt";
            select.add(option);

            var option = document.createElement('option');
            option.text ="RTO Instruction" 
            option.value ="RTO instruction";
            select.add(option);

            var option = document.createElement('option');
            option.text ="Self collect - Branch address required" 
            option.value ="self collect - branch address required";
            select.add(option);

            var option = document.createElement('option');
            option.text ="Alternate contact / address" 
            option.value ="alternate contact / address";
            select.add(option);

            var option = document.createElement('option');
            option.text ="POD required" 
            option.value ="POD required";
            select.add(option);

            var option = document.createElement('option');
            option.text ="Tech Error" 
            option.value ="tech-error";
            select.add(option);

            var option = document.createElement('option');
            option.text ="Hold shipment" 
            option.value ="hold shipment";
            select.add(option);



        
        }  
        if(selectedValue=='complaint')
        {
           // complaintarray=["Fake NDR","Forward stuck in transit","RTO stuck in transit","Fake delivery updated","Fake delivery updated","Wrong product received"]
           var select = document.getElementById("issue");
            var option = document.createElement('option');
            option.text ="Fake NDR" 
            option.value ="fake NDR";
            select.add(option);

            var option = document.createElement('option');
            option.text ="Forward stuck in transit" 
            option.value ="forward stuck in transit";
            select.add(option);

            var option = document.createElement('option');
            option.text ="RTO stuck in transit" 
            option.value ="RTO stuck in transit";
            select.add(option);

            var option = document.createElement('option');
            option.text ="Fake delivery updated" 
            option.value ="fake delivery updated";
            select.add(option);

            var option = document.createElement('option');
            option.text ="RTO undelivered" 
            option.value ="RTO undelivered";
            select.add(option);

            var option = document.createElement('option');
            option.text ="Wrong product received" 
            option.value ="wrong product received";
            select.add(option);
            
        }
        if(selectedValue=='query')
        {
            var select = document.getElementById("issue");
            var option = document.createElement('option');
            option.text ="Shipment Status" ;
            option.value ="shipment status";
            select.add(option);

            var option = document.createElement('option');
            option.text ="Claim Status" 
            option.value ="claim status";
            select.add(option);


        }
         
         
    }
    </script>