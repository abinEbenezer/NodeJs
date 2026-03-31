<form method="post" action="<?= current_url(); ?>">
    <p>Please choose a delivery date for your order:</p>
    <div class="form-group">
        <label>Deliver on</label>
        <input type="hidden" required  name="action" value="re-attempt">
        <select name="remarks" required="" class="form-control">
            <option value="">Choose Day</option>
            <option value="Deliver it Today">Today</option>
            <option value="Deliver it tomorrow">Tomorrow</option>
            <option value="Deliver it after 2 days">After 2 Days</option>
        </select>
    </div>
    <div class="row action_buttons">
        <div class="col-sm-12 text-center">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
</form>