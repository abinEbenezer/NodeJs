<div class="row">
    <div class="col-sm-12 text-right">
        <?php if (in_array('franchise_plans_create', $user_details->permissions)) { ?>
            <a href="admin/franchise_plans/v/add_plan" class="btn btn-info">Create Franchise Plan</a>
        <?php } ?>
    </div>
    <div class="col-sm-6">
        <div class="table-responsive">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Plan Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($plans)) { foreach ($plans as $plan) { ?>
                        <tr>
                            <td><b><?= ucwords($plan->plan_name); ?></b></td>
                            <td class="align-middle">
                                <div class="input-groupss">
                                    <div class="input-group-prepend">
                                        <a href="admin/franchise_plans/v/view_pricing/<?= $plan->id; ?>" class="btn btn-white">View</a>
                                        <button type="button" class="btn btn-white dropdown-toggle dropdown-toggle-split rounded-right" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(133px, 36px, 0px);">
                                            <?php if (in_array('franchise_plans_create', $user_details->permissions)) { ?>
                                                <a href="admin/franchise_plans/v/import_tariff/<?= $plan->id; ?>" class="dropdown-item">Import Tariff Rate</a>
                                            <?php } ?>
                                            <?php if (in_array('franchise_tariff', $user_details->permissions)) { ?>
                                                <a href="admin/franchise_plans/v/view_pricing/<?= $plan->id; ?>" class="dropdown-item">View Tariff Rate</a>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php } } else { ?>
                        <tr><td colspan="8" class="text-center">No Records Found</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>