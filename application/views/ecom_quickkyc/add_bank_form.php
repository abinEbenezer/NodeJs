<div class="modal-body">
    <div class="form-row">
        <div class="form-group col-sm-12">
            <label>Idenitier</label>
            <select name="identifier" required class="form-control js-select2" style="width: 100% !important;">
                <option value="">Select Idenitier</option>
                <option value="I">Axis Bank Account</option>
                <option value="N">Other Bank's Account</option>
            </select>
        </div>
        <!-- <div class="form-group col-sm-6">
            <label>Account Type</label>
            <select name="acc_type" class="form-control js-select2" style="width: 100% !important;">
                <option value="">Select Account Type</option>
                <option value="10">10</option>
                <option value="11">11</option>
            </select>
        </div> -->
    </div>
    <div class="form-row">
        <div class="form-group col-md-12">
            <label>Bank Name</label>
            <input type="text" name="bankname" class="form-control" placeholder="Enter Bank Name">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-6">
            <label>IFSC Code</label>
            <input type="text" name="ifsccode" class="form-control" placeholder="Enter IFSC Code">
        </div>
        <div class="form-group col-md-6">
            <label>Branch</label>
            <input type="text" name="branch" class="form-control" placeholder="Enter Branch">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-12">
            <label>Bank Address</label>
            <textarea name="bank_add" class="form-control" placeholder="Enter Address"></textarea>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-6">
            <label>City</label>
            <input type="text" name="bank_city" class="form-control" placeholder="Enter Bank City">
        </div>
        <div class="form-group col-md-6">
            <label>District</label>
            <input type="text" name="bank_district" class="form-control" Placeholder="Enter Bank District">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-6">
            <label>state</label>
            <input type="text" name="bank_state" class="form-control" Placeholder="Enter Bank State">
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="submit" name="form_filled" class="btn btn-success">Save</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
</div>