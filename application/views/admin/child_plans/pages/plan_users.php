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
                        <?php if($plan->plan_name != ''){ ?>
                        <tr>
                            <td><b><?= ucwords($plan->plan_name); ?></b></td>
                            <td><!--<a target="_blank" href="customer?<?php echo http_build_query(array('filter' => array('child_pricing_plan_id' => $plan->child_pricing_plan_id))); ?>">--><?= $plan->total; ?> <!--<i class="mdi mdi-link-variant"></i></a>--></td>
                        </tr>
                        <?php } } } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<!-- user count list by user  -->
<div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-dark text-white" >
                <h5>Child Plan Details</h5>
                <div class="card-controls">
                <?php  //if (in_array('orders_export', $user_details->permissions)) { ?>
                            <a href="<?= base_url('admin/child_plans/exportChildPlan'); ?>
                           " class="btn btn-sm btn-primary text-white"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                        <?php //} ?>
                </div> 
            </div>
            <div class="card-body row_scroll" style="max-height: 300px;
    overflow-y: scroll;">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Consignor Code</th>
                                <th>Consignor Name</th>
                                <th>Franchise id</th>
                                <th>Franchise Name</th>
                                <th>Plan Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                             if (!empty($plans_details)) {
                                 foreach ($plans_details as $plans_detail) {
                                    //  if (array_key_exists($courier_stat->courier_id, $courier_list)) {
                                         ?>
                                         <tr>
                                        <td style="max-width: 120px;"><?= ucwords($plans_detail->username); ?></td>
                                        <td><?= ucwords($plans_detail->fname); ?></td>
                                        <td><?= $plans_detail->seller_id; ?></td>
                                       <td><?= ucwords($plans_detail->company_name); ?></td>
                                       <td><?= ucwords($plans_detail->plan_name); ?></td>
                                       
                                     </tr>
                                     <?php
                            //         }
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="6" align="center">No records found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    
</div>