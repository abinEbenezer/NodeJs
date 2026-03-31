<form method="post" class="add_rsc_cargo_pincode">
    <div class="modal-body">
        <div class="row">
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Pincodes</label>
                <input type="text" class="form-control" name="pincode" value="" require>

            </div>
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Hub Name</label>
                <input type="text" class="form-control" name="hubname" value="" require>
            </div>         
        </div>
        <div class="row">
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Area Code</label>
                <input type="text" class="form-control" name="area_code" value="">
            </div>
           
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Svc Code</label>
                <input type="text" class="form-control" name="svccode" value="">
            </div>
        </div>   
        <div class="row">                      
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Hub Zone Name</label>
                <input type="text" class="form-control" name="hubzonename" value="">
            </div>
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">City</label>
                <input type="text" class="form-control" name="city" value="">
            </div>
        </div>

        <div class="row">
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">State Code</label>
                <input type="text" class="form-control" name="state_code" value="">
            </div>
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Business Unit</label>
                <input type="text" class="form-control" name="businessunit" value="">
            </div>
        </div>
        <div class="row">            
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Business Flow</label>
                <input type="text" class="form-control" name="businessflow" value="">
            </div>
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Business Service</label>
                <input type="text" class="form-control" name="businessservice" value="">
            </div>
        </div>
        <div class="row">
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">COD Delivery</label>
                <select class="form-control" name="cod">
                    <option value="0" selected>N</option>
                    <option value="1">Y</option>
                </select>
            </div>
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Prepaid Delivery</label>
                <select class="form-control" name="prepaid">
                    <option value="0" selected>N</option>
                    <option value="1">Y</option>
                </select>
            </div>
        </div>        
        <div class="row">
        <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Pickup</label>
                <select class="form-control" name="pickup">
                    <option value="N" selected>N</option>
                    <option value="Y">Y</option>
                </select>
            </div>
        <div class="form-group col-sm-6 ">
            <label for="inputPassword" class="col-form-label">Reverse service</label>
            <select class="form-control" name="reverse_service">
                <option value="0" selected>N</option>
                <option value="1">Y</option>
            </select>
        </div>       
        </div>

        <div class="row">
        <div class="form-group col-sm-6">
                <label for="inputPassword" class="col-form-label">Oda</label>
                <select class="form-control" name="oda">
                    <option value="N" selected>N</option>
                    <option value="Y">Y</option>
                </select>
            </div>
            <div class="form-group col-sm-6">
                <label for="inputPassword" class="col-form-label">On Approval</label>
                <select class="form-control" name="on_approval">
                    <option value="N" selected>N</option>
                    <option value="Y">Y</option>
                </select>
            </div>
       
        </div>

        <div class="row">   
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label"> Is Future Deactive</label>
                <select class="form-control" name="isfuturedeactive">
                    <option value="0" selected>N</option>
                    <option value="1">Y</option>
                </select>
            </div>         
            <div class="form-group col-sm-6 ">
                <label for="inputPassword" class="col-form-label">Billing Zone</label>
                <input type="text" class="form-control" name="billingzone" value="">
            </div>

        </div>
 </div>
    <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
    </div>
</form>

<script>
    $(".add_rsc_cargo_pincode").submit(function(event) {
        event.preventDefault();
        $.ajax({
            url: 'admin/rsc_cargo_pincodes/add_pincode',
            type: "POST",
            data: $(this).serialize(),
            cache: false,
            success: function(data) {
                if (data.success)
                {
                   alert(data.success);
                    location.reload();
                
                }
                else if (data.error)
                    alert(data.error);
            }
        });
    });
</script>