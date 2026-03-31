<style>

</style>
<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0"><i class="mdi mdi-checkbox-intermediate"></i> My Contract Dashboard</h4>
                    </div>
                    <div class="col-sm-6 text-right">
                    <?php
                    if (in_array('my_contract_export', $user_details->permissions))
                    {
                    ?>
                        <a href="<?= base_url('admin/my_contract_dashboard/exportCSV'); ?><?php if (!empty($filter)){echo "?" . http_build_query($_GET);}?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                    <?php 
                    }
                    ?>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>
                        <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>
                    </div>
                </div>

            </div>
            <div class="card-body">
                <form method="get" action="<?= base_url('admin/my_contract_dashboard/all') ?>">
                    <div class="row" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                    <div class="col-sm-12">
                            <div class="card m-b-30">
                                <div class="card-body">
                                    <div class="form-row">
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
                                        <label for="email">User Created Date:</label>
                                            <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                                            <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                            <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                                        </div>
                                       
                                        <div class="form-group col-sm-3" style="margin-top:32px;">
                                            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                            <a href="<?= base_url('admin/my_contract_dashboard/all'); ?>" class="btn btn-sm btn-default">Clear</a>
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
                            <th>User Name</th>
                                <th>Email</th>
                                <th>State</th>
                                <th>Agreement Status</th>
                                <th>Second Party</th>
                                <th>First Party</th>
                                <th>Final Agreement Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($contract)) {
                                foreach ($contract as $value) {

                                   
                            ?>
                                   <tr>
                                <td> <?php echo $value->fname.' '.$value->lname?> </td>
                                <td> <?php echo $value->user_email; ?> </td>
                                 <td> <?php echo ucfirst(strtolower($value->state)); ?> </td>
                                 <?php if(!empty($value->status)) { ?>
                                <td>  <button type="button" class="btn btn-sm   <?php if( !empty($value->status) && $value->status==1){ echo "btn-success";}else{echo "btn-danger";} ?>" ><?php if( !empty($value->status) && $value->status==1){ echo "Confirm";}else{echo "Pending";

                                        } ?></button></td>

                                        <td> <button type="button"  onclick="apply_signatory(<?php echo $value->user_id; ?>)"  class="btn btn-sm second_party   <?php if( !empty($value->status_first_party) && $value->status_first_party=="confirm"){ echo "btn-success";}else{echo "btn-danger";} ?>" ><?php if( !empty($value->status_first_party) ){ echo $value->status_first_party;}else{echo "Pending";} ?>
                                        <?php 
                                        
                                        if(($value->status==1 && $value->status_first_party !='confirm') && (in_array('my_contract_send_mail', $user_details->permissions))){
                                            ?>
                                        
                                        <i class="icon-placeholder mdi mdi-send" ></i><?php } ?></button> </td>

                           <td>  <button type="button"   class="btn btn-sm   <?php if( !empty($value->status_second_party) && $value->status_second_party=="confirm"){ echo "btn-success";}else{echo "btn-danger";} ?>" ><?php if( !empty($value->status_second_party) ){ echo $value->status_second_party;}else{echo "Pending";} ?></button> </td>

                        <td> <button type="button" class="btn btn-sm  <?php if( !empty($value->signatory_content)){ echo "btn-success";}else{echo "btn-danger";} ?>" ><?php if( !empty($value->signatory_content) ){ echo 'Completed';}else{echo "Pending";} ?></button></td>  
                        <?php } else { ?>

                            <td style="text-align:left;">N/A</td>
                            <td style="text-align:left;">N/A</td>
                            <td style="text-align:left;">N/A</td>
                            <td style="text-align:left;">N/A</td>

                            <?php } ?>

                        
                        
                        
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
        var page_url = '<?= base_url('admin/my_contract_dashboard/all') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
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
    function apply_signatory(id){
     
     $.ajax({
         url: 'quickkyc/apply_signatory',
         type: "POST",
         data: {
             id: id,
         },
         datatype: "JSON",
         cache: false,
         success: function (data) {
            
             if (data.success){
             alert('Email send Successfully.');
                 location.reload();
             }
             else if (data.error){
                 alert(data.error);
             }
         }
     });
 }

</script>

