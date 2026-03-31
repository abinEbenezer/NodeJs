<form method="post" action="<?= current_url(); ?>">
    <div class="row">
        <div class="col-lg-6">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="m-b-0">
                        Payment Mode
                    </h5>
                </div>
                <div class="card-body ">
                    <div class="form-group">
                        <label>AWB Number</label>
                        <input type="text" class="form-control" name="awb_number" placeholder="AWB Number" onChange="current_mode(this.value)">
                    </div>
                    <div id="payment_show" style="display: none;">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Seller Id : </label>
                            <span id="seller_id" style="color:#ff0000"></span>
                            <input type='hidden' name="seller_id" id="seller_id_form"/>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Seller Name : </label>
                            <span id="sellername" style="color:#ff0000"></span>
                        </div>
                        <div class="form-group col-md-6">
                            <label>company Name : </label>
                            <span id="compnyname" style="color:#ff0000"></span>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Current Payment Mode : </label>
                            <span id="current_mode" style="color:#ff0000"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Zone Area : </label>
                            <span id="zone" style="color:#ff0000"></span>
                        </div>
                        <div class="form-group col-md-6">
                            <label>COD Charges : </label>
                            <span id="codcharge" style="color:#ff0000"></span>
                            <input type='hidden' name="cod_charges" id="cod_charges"/>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Freight Charges : </label>
                            <span id="freightcharge" style="color:#ff0000"></span>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Total Charges : </label>
                            <span id="totalcharge" style="color:#ff0000"></span>
                            <input type='hidden' name="total_charges" id="total_charges"/>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Shipment Status : </label>
                            <span id="ship_status" style="color:#ff0000"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Change Payment Mode</label>
                           <select name="mode" id="mode" class="form-control" style="width: 100% !important;"></select>
                    </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-2" style="margin-top: 10px;padding: 0px !important;">
                            <button type="submit" class="btn btn-outline-dark btn-sm">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
function current_mode(awb_number)
{
        event.preventDefault();
      
        $.ajax({
            url: 'admin/shipping/check_payment_mode',
            type: "POST",
            data: {'awb_number':awb_number},
            cache: false,
            success: function(data)
            {
                if(data!='')
                {
                    $('#payment_show').show();
                    var details = JSON.parse(data);
                    $('#seller_id').html(details['seller_id']);
                    document.getElementById("seller_id_form").setAttribute('value', details['seller_id']);
                    document.getElementById("cod_charges").setAttribute('value', details['cod_fees']);
                    document.getElementById("total_charges").setAttribute('value', details['total_fees']);
                    $('#sellername').html(details['seller_name']);
                    $('#compnyname').html(details['company_name']);
                    $('#current_mode').html(details['payment_mode']);
                    $('#current_status').html(details['shipment_status']);
                    $('#pickup_zip').html(details['pickup_zip']);
                    $('#desitnation_zip').html(details['desitnation_zip']);
                    $('#zone').html(details['zone']);
                    $('#freightcharge').html(details['frieght_fees']);
                    $('#codcharge').html(details['cod_fees']);
                    $('#totalcharge').html(details['total_fees']);
                    $('#ship_status').html(details['shipment_status']);
                    if(details['payment_mode'] =='COD')
                    {
                        $('#mode').html('<option value="PrePaid">PREPAID<option>');
                    }
                    else
                    {
                        $('#mode').html('<option value="COD">COD<option>');   
                    }
                }
                else
                {
                      alert('Shipment not available');
                      $('#payment_show').hide();
                }
            }
        });

}
</script>