<div class="row">

    <div class="col-sm-6">
        <div class="table-responsive">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Plan Name</th>
                            <th>Users Count</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($plans)) {
                            foreach ($plans as $plan) {
                        ?>
                                <tr>
                                    <td><b><?= ucwords($plan->pricing_plan); ?></b></td>
                                    <td><a target="_blank" href="admin/users/all?<?php echo http_build_query(array('filter' => array('pricing_plan' => $plan->pricing_plan))); ?>"><?= $plan->total; ?> <i class="mdi mdi-link-variant"></i></a></td>
                                </tr>

                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>