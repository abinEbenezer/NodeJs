<form method="post" action="<?= current_url(); ?>">
    <p>Please provide your complete address for order delivery</p>
    <div class="form-group">
        <label>Delivery Address</label>
        <input type="hidden" required  name="action" value="re-attempt">
        <textarea class="form-control" required="" name="remarks" placeholder="Enter your address here"></textarea>
    </div>
    <div class="row action_buttons">
        <div class="col-sm-12 text-center">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
</form>