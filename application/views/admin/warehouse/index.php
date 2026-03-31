<style>

</style>
<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0"><i class="mdi mdi-checkbox-intermediate"></i> Warehouse List</h4>
                    </div>
                    <div class="col-sm-6 text-right">
                    <?php
                    if (in_array('warehouse_export', $user_details->permissions))
                    {
                    ?>
                        <a href="<?= base_url('admin/warehouse/exportCSV'); ?><?php if (!empty($filter)){echo "?" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                    <?php 
                   }
                    ?>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>

            </div>
            <div class="card-body">
                <form method="get" action="<?= base_url('admin/warehouse/showlist') ?>">
                    <div class="row" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                    <div class="col-sm-12">
                            <div class="card m-b-30">
                                <div class="card-body">
                                    <div class="form-row">
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                        <label for="email">User Created Date </label>
                                            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                                            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label class="font-secondary">Multiple Seller Name </label>

                                            <select name="filter[seller_id][]" multiple class="allsellername form-control" style="width: 100% !important;">    
                                      
                                                 <?php
                                                    if(!empty($seller_name)){
                                                        foreach ($seller_name as $values) {
                                                            
                                                ?>
                                                <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['seller_id']) && in_array($values->id, $filter['seller_id'])) { ?> selected <?php } ?>><?php echo $values->id .' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
									
                                                   <?php
                                                }
                                            }
                                           ?>
                                            </select>
                                        </div>

                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                        <label for="email">User Type</label>
                                        <select class="form-control" name="filter[user_type]">
                                        <?php
                                     
                                        if (!empty($filter['user_type']))
                                            $user_type = $filter['user_type'];
                                            else
                                            $user_type="";
                                        ?> 
                                           <option value="">All</option>
                                            <option value="rsc" <?php if ($user_type == 'rsc') { ?> selected <?php } ?>>Rsc</option>
                                            <option value="franchise" <?php if ($user_type == 'franchise') { ?> selected <?php } ?>>Franchise</option>
                                        </select>
                                            
                                        </div>

                                        <div class="form-group col-sm-3" style="margin-top:32px;">
                                                                    <?php
                                        $comparison = array(
                                            'seller' => 'Seller Wise',
                                            'warehouse' => 'Warehouse Wise',
                                        );
                                        $js = "class='form-control'";
                                        echo form_dropdown("filter[view_by]", $comparison, (!empty($filter['view_by'])) ? $filter['view_by'] : 'seller', $js);
                                        ?>
                                            
                                        </div>
                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                        <label class="font-secondary">Warehouse City </label>
                                         <input type="text"  class="form-control" name="filter[city]" value="<?= !empty($filter['city']) ? $filter['city'] : ''?>" >
                                        </div>

                                        <div class="form-group col-sm-3" style="margin-top:2px;">
                                        <label class="font-secondary">Warehouse Pincode </label>
                                         <input type="text"  class="form-control" name="filter[pincode]" value="<?= !empty($filter['pincode']) ? $filter['pincode'] : ''?>" >
                                        </div>
                                        
                                       
                                        <div class="form-group col-sm-3" style="margin-top:32px;">
                                            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                            <a href="<?= base_url('admin/warehouse/showlist'); ?>" class="btn btn-sm btn-default">Clear</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </form>
                

                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                            <th>SELLER ID</th>
                            <th>SELLER Name</th>
                            <th>Warehouse Count</th>
                            <th>Action</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($warehouses)) {
                                foreach ($warehouses as $value) {
                                   
                                    $url = array(
                                        'filter' => array(
                                            'seller_id' => $value['user_id'],
                                            'view_by'=>'warehouse',
                                            'city'=>!empty($filter['city']) ? $filter['city'] : '',
                                            'pincode'=>!empty($filter['pincode']) ? $filter['pincode'] : ''
                                            
                                        )
                                    );
                                   
                            ?>
                                   <tr>
                                  
                                <td>
                                    <?php if($value['is_franchise']=='yes' && $value['is_rsc']=='no') { ?>
                                     <a href="<?php echo base_url('admin/cargo_users/viewuser/').$value['user_id']?>" target="_blank;" style="color: #004080;font-weight:bold;"><?php echo $value['user_id']; ?></a>
                                     <?php } else { ?>
                                        <a href="<?php echo base_url('admin/franchise_rsc_user/viewuser/').$value['user_id']?>" target="_blank;" style="color: #004080;font-weight:bold;"><?php echo $value['user_id']; ?></a>
                                        <?php } ?>
                                    
                                    </td>
                                <td> <?php echo $value['company_name']."  (".$value['user_fname'].''.$value['user_lname'].")"?> </td>
                                <!-- <td> <?php echo $value['email']; ?> </td> -->
                                <td> <?php echo $value['no_of_warehouse']; ?> </td>
                                <td> <a href="admin/warehouse/list?<?= http_build_query($url) ?>" target="_blank" class="btn btn-sm btn-info">View Here</a></td>
                                
                             
                        </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="11" class="text-center">No Records found</td>
                                </tr>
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
                    <div class="col-sm-12 col-md-7">
                        <ul class="pagination" style="float: right;margin-right: 40px;">
                            <?php if (isset($pagination)) { ?>
                                <?php echo $pagination ?>
                            <?php } ?>
                        </ul>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <a id="back2Top" title="Back to top" href="#">&#10148;</a>
</div>
<script>
    <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
        var page_url = '<?= base_url('admin/warehouse/all') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }

    $(window).scroll(function() {
        var height = $(window).scrollTop();
        if (height > 100) {
            $('#back2Top').fadeIn();
        } else {
            $('#back2Top').fadeOut();
        }
    });
    $(document).ready(function() {
        $("#back2Top").click(function(event) {
            event.preventDefault();
            $("html, body").animate({
                scrollTop: 0
            }, "slow");
            return false;
        });
    });
  
</script>

