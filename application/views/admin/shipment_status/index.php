<form method="post" action="<?= current_url(); ?>">
    <div class="row">
        <div class="col-lg-6">
            <div class="card m-b-30">
                <div class="card-header">
                    <h5 class="m-b-0">
                        Shipment Status
                    </h5>
                </div>
                <div class="card-body ">
                    <div class="form-group">
                        <label>Status</label>
                        <select id="shipmentstatus" name="shipmentstatus" class="form-control">
                            <option value="">Select Status</option>
                            <option value="booked">Booked</option>
                            <option value="pending pickup">Pending Pickup</option>
                            <option value="in transit">In Transit</option>
                            <option value="out for delivery">Out For Delivery</option>
                            <option value="delivered">Delivered</option>
                            <option value="lost">Lost</option>
                            <option value="damaged">Damaged</option>
                            <option value="rto in transit">RTO In Transit</option>
                            <option value="rto delivered">RTO Delivered</option>
                            <option value="rto lost">RTO Lost</option>
                            <option value="rto damaged">RTO Damaged</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>AWB Number</label>
                        <textarea class="form-control" name="awbnumbers" placeholder="AWB Numbers by comma"></textarea>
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