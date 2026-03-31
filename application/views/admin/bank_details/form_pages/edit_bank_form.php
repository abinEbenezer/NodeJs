<div class="modal-body">
    <div class="form-row">
    <input type="hidden" name="bank_id" id="getibankid" class="form-control" placeholder="Enter Bank Name">
        <div class="form-group col-sm-6">
            <label>Idenitier:</label>
            <select name="identifier"   required class="form-control" id="getpaymentidentifierbyids" style="width: 100% !important;">
            <option></option>  
            <option value="I">I</option>
            <option value="N">N</option>
            </select>
        </div>
       
</select>
        <div class="form-group col-sm-6">
            <label>Account Type</label>
            <select name="acc_type" class="form-control" id="getacctypebyids"  style="width: 100% !important;">
            <option></option>   
            <option value="10">10</option>
                <option value="11">11</option>
            </select>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-12">
            <label>Bank Name</label>
            <input type="text" name="bankname" id="getbankname" class="form-control" placeholder="Enter Bank Name">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-6">
            <label>IFSC Code</label>
            <input type="text" name="ifsccode" id="getbankifsc"  class="form-control" placeholder="Enter IFSC Code">
        </div>
        <div class="form-group col-md-6">
            <label>Branch</label>
            <input type="text" name="branch" id="getbankbranch" class="form-control" placeholder="Enter Branch">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-12">
            <label>Bank Address</label>
            <textarea name="bank_add" class="form-control" id="getbankaddress" placeholder="Enter Address"></textarea>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-6">
            <label>City</label>
            <input type="text" name="bank_city" class="form-control" id="getbankcity" placeholder="Enter Bank City">
        </div>
        <div class="form-group col-md-6">
            <label>District</label>
            <input type="text" name="bank_district" class="form-control" id="getbankdistrict" Placeholder="Enter Bank District">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-6">
            <label>state</label>
            <input type="text" name="bank_state" class="form-control" id="getbankstate" Placeholder="Enter Bank State">
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="submit" name="form_filled" class="btn btn-success">Save</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>