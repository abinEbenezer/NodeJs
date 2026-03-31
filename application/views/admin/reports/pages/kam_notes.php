<div class="modal-body">
    <div class="row">

        <input type="hidden" name="seller_id" id="id_seller" value="">

    </div>

    <div class="form-group">
        <label>Select Issue</label>
        <select name="issue" required class="form-control">
            <option value="">Choose one</option>
            <option value="ops issue">Ops Issue</option>
            <option value="billing issue">Billing Issue</option>
            <option value="business close">Business Close</option>
            <option value="cod remittance issue">COD Remittance Issue</option>
            <option value="commercial issue">Commercial Issue</option>
            <option value="dip in sales - covid impact">Dip in Sales - Covid Impact</option>
            <option value="duplicate account">Duplicate Account</option>
            <option value="multiple account">Multiple Account</option>
            <option value="overall business down (ads,stock,wh)">Overall Business Down (ads,stock,WH)</option>
            <option value="potential seller">Potential Seller</option>
            <option value="retention">Retention</option>
            <option value="sales need to check - no volume">Sales Need to Check - No Volume</option>
            <option value="sales need to check - seller not contactable">Sales Need to check - Seller Not Contactable</option>
            <option value="tech issue">Tech Issue</option>
            <option value="temporary stopped business - covid impact">Temporary stopped business - Covid impact</option>
            <option value="weight issue">Weight Issue</option>

        </select>
    </div>
    <div class="form-group">
        <label>Remarks (Optional)</label>
        <textarea class="form-control" id="remarktextarea" required name="remarks" maxlength="300" placeholder="Enter Remark"><?= set_value('remarks', ''); ?></textarea>
        <input type="hidden" name="user_id" value="<?= $user_details->id; ?>">
        <span style="color: #8b0001;font-weight: 500;"><span class="countdown"></span> / 300 Character(s) Remaining</span>
    </div>

</div>
<div class="modal-footer">
    <button type="Submit" class="btn btn-primary">Save changes</button>
</div>