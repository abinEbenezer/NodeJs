<div class="row">
    <div class="col-sm-5">
        <form id="pincode_serviceblity_form" method="POST" action="">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="m-b-0" style="text-align:center;">
                        Check Pincode Serviceability
                    </h5>
                </div>
            </div>
            <div class="row m-t-20">
            <div class="col-sm-12">
                    <div class="form-group">
                        <label>Shipment Mode</label>
                        <div class="input-group mb-2">
                        <select name="shipment_mode" class="form-control" onchange="check_shipment_mode(this.value)">
                            <option>Select</option>
                            <option value="b2c">B2C</option>
                            <option value="b2b">B2B</option>
                        </select>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Origin Pincode</label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="mdi mdi-map-marker"></i></div>
                            </div>
                            <input type="text" name="origin_pincode" class="form-control" required="" placeholder="Enter Origin Pincode">
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Destination Pincode</label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <div class="input-group-text"><i class="mdi mdi-map-marker"></i></div>
                            </div>
                            <input type="text" name="destination_pincode" class="form-control" required="" placeholder="Enter Destination Pincode">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group" id="bsc_id">
                    <label>Payment Type</label>
                        <select  name="payment_type" class="form-control">
                            <option>Select</option>
                            <option value="cod">Cod</option>
                            <option value="prepaid">Prepaid</option>
                        </select>
                    </div> 
                </div>
                <div class="col-sm-12">
                    <div class="form-group" id="bsb_id" style="display:none">
                    </div> 
                </div>
                <div class="row m-t-20">
                    <div class="col-sm-12 text-center">
                        <button type="submit" style="margin-top: 8px;margin-left: 15px;" name="submit" class="btn btn-primary">Check</button>
                    </div>
                </div>
                <div id="myData" style="margin:29px;"></div>
            </div>
        </form>
    </div>
</div>

<script>
    $("#pincode_serviceblity_form").submit(function(event) {
        event.preventDefault();   
        var formData = new FormData(this);     
        $.ajax({
            url: 'pincode_serviceability/pincode_service1',
            type: "POST",
            data: formData,
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                if (data.message) {  
                    var x = data.message;
                    document.getElementById("myData").innerHTML = "<p style='background-color:#ccf5eb!important;color: #0c9!important;padding: 10px;'><b>Result</b>: " + x+'</p>';
                } else if (data.error)
                {
                    var x = data.error;
                    document.getElementById("myData").innerHTML = "<p style='background-color:#fcddde!important;color: #f2545b!important;padding: 10px;'><b>Result</b>: " + x+'</p>';
                }else{
                    alert(data.errors);
                }
            }
        });
    });

    function check_shipment_mode(shipment_mode) {
        if (shipment_mode == 'b2b') {
            $("#bsc_id").css("display", "none");
            $("#bsb_id").css("display", "block");
            $("#bsb_id").html('<label>Payment Type</label><select class="form-control" name="payment_type" required>' + '<option selected = "" value = "" > Select </option>' +
                '<option value = "prepaid" > Prepaid </option>' +
                '</select>');
        }else{
            $("#bsc_id").css("display", "block");
            $("#bsb_id").css("display", "none");
        }
    }


</script>