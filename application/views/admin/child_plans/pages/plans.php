<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <!-- <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Awb Lists
                        </h4> -->
                    </div>
                    <div class="col-sm-6 text-right">
                       
                         <a href="admin/child_plans/v/add_plan" class="btn btn-info">Create Child Plan</a>
                     
                       <!--  <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>

                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button> -->
                    </div>
                </div>
            </div>
            <div class="card-body">
            <form method="get" action="<?= base_url('admin/child_plans/v/plans') ?>">
          

          <!-- <div class="row m-b-10" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
              <div class="col-sm-12">
                  <div class="row m-b-10">

                              <div class="form-group col-sm-3" style="margin-top:2px;">
                                  <label for="email">Select Consigner </label>
                                    <select name='filter[consigner_id]' id="consigner_filter" class="form-control js-select2" style="width: 100% !important;">
                                    <option value="">Select Consigner</option>
                                    <?php
                                  $consigner_id = '';
                                  if (!empty($filter['consigner_id']))
                                          $consigner_id = $filter['consigner_id'];
                                  else
                                          $consigner_id = $is_child_account;

                                    foreach ($customer as $a) {

                                    ?>
                                    <option <?php if ($consigner_id == $a->id) { ?> selected <?php } ?> value="<?php echo $a->id; ?>"><?= ucfirst($a->username).'-'.$a->fname . '-' . $a->phone; ?></option>
                                    <?php } ?>
                                    </select>
                              </div>

                              <input type="hidden" autocomplete="off" id="date-max" name="filter[awb_type]" value="<?= !empty($filter['awb_type']) ? $filter['awb_type'] : 'unallocated' ?>"  >
                    
                  
                      <div class="col-sm-2 m-t-40">
                          <button type="submit" class="btn btn-sm btn-success">Apply</button>
                          <a href="<?= base_url('admin/child_plans/v/plans'); ?>" class="btn btn-sm btn-primary">Clear</a>
                      </div>
                  </div>
              </div>
          </div> -->
      
          </form>
       

                    <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                            <th>Plan Name</th>
                           
                            <th>Action</th>
                               
                            </tr>
                        </thead>

                    <tbody>
                        <?php if (!empty($plans)) { foreach ($plans as $plan) { ?>
                        <tr>
                            <td><?= ucwords($plan->plan_name); ?></td>

                            <td class="align-middle">
                                <div class="input-groupss">
                                    <div class="input-group-prepend">
                                        <a href="admin/child_plans/v/view_pricing/<?= $plan->id; ?>" class="btn btn-white">View</a>
                                        <button type="button" class="btn btn-white dropdown-toggle dropdown-toggle-split rounded-right" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <span class="sr-only">Toggle Dropdown</span>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(133px, 36px, 0px);">
                                           
                                                <a href="admin/child_plans/v/import_tariff/<?= $plan->id; ?>" class="dropdown-item">Import Tariff Rate</a>
                                            
                                                <a href="admin/child_plans/v/view_pricing/<?= $plan->id; ?>" class="dropdown-item">View Tariff Rate</a>
                                           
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
            <div class="row">
                    <div class="col-md-1">
                        <?php
                        $per_page_options = array(
                            '10' => '10',
                            '20' => '20',
                            '50' => '50',
                            '100' => '100',
                            '200' => '200',
                            '500' => '500',
                        );

                        $js = "class='form-control' onchange='per_page_records(this.value)'";
                        echo form_dropdown('per_page', $per_page_options, $limit, $js);
                        ?>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
                    </div>
                    <div class="col-sm-12 col-md-6">
                        <ul class="pagination" style="float: right;
                            margin-right: -50px;">
                            <?php if (isset($pagination)) { ?>
                                <?php echo $pagination ?>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
        </div>
    </div>
    </div>
    </div>
</div>
<script>
    <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
        var page_url = '<?= base_url('admin/child_plans/v/plans') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }
</script>