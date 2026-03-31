<?php
if($user_details->is_franchise) {
    $this->load->config('pricing');
    $mrp_markup = $this->config->item('mrp_markup');
    $surface_min = !empty($mrp_markup['surface']['percentage']['min']) ? $mrp_markup['surface']['percentage']['min'] : '100';
    $surface_max = !empty($mrp_markup['surface']['percentage']['max']) ? $mrp_markup['surface']['percentage']['max'] : '100';
    $air_min = !empty($mrp_markup['air']['percentage']['min']) ? $mrp_markup['air']['percentage']['min'] : '100';
    $air_max = !empty($mrp_markup['air']['percentage']['max']) ? $mrp_markup['air']['percentage']['max'] : '100';
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-calculator"></i> MRP Markup
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row m-t-30">
                    <div class="col-sm-12">
                        <p><b>Set your shipping mrp markup percentage</b></p>
                        <form method="post" action="<?= current_url(); ?>">
                            <div class="col-md-6">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Surface (%)</label>
                                        <input type="number" name="surface" value="<?= set_value('surface', !empty($mrp_markup_data[0]->flat_percentage) ? $mrp_markup_data[0]->flat_percentage : '') ?>" class="form-control" placeholder="Surface %" min="<?= $surface_min; ?>" max="<?= $surface_max; ?>">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Air (%)</label>
                                        <input type="number" name="air" value="<?= set_value('air', !empty($mrp_markup_data[1]->flat_percentage) ? $mrp_markup_data[1]->flat_percentage : '') ?>" class="form-control" placeholder="Air %" min="<?= $air_min; ?>" max="<?= $air_max; ?>">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <button class="btn btn-primary">Save Changes</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>