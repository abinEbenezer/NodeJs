<form method="post" action="<?= current_url(); ?>">
    <p>Please update your mobile number for order delivery</p>
    <div class="form-group">
        <label>Mobile Number</label>
        <input type="number" required class="form-control" name="remarks" placeholder="">
        <input type="hidden" required  name="action" value="re-attempt">
    </div>
    <div class="row action_buttons">
        <div class="col-sm-12 text-center">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
</form>