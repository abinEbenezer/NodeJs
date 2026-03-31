<form method="post" action="<?= current_url(); ?>">
    <p>Please provide delivery instruction for order delivery</p>
    <div class="form-group">
        <label>Delivery Instructions</label>
        <input type="hidden" required  name="action" value="re-attempt">
        <textarea class="form-control" required="" name="remarks" placeholder="Enter here"></textarea>
    </div>
    <div class="row action_buttons">
        <div class="col-sm-12 text-center">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
</form>