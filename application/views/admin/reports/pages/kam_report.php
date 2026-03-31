<style>
    .dataTables_filter {
        display: none;
        width: 50%;
        float: right;
        text-align: right;
    }

    .dataTables_paginate {
        float: right;
        text-align: right;
    }
</style>
<div class="row m-t-10 action_row_default">

    <div class="col-sm-9">
        <form method="get" action="<?= base_url('admin/reports/v/kam_report') ?>">
            <div class="row" id="filter_row">
                <div class="form-group col-sm-3" style="margin-top:2px;">
                    <label class="font-secondary">Multiple Seller Name</label>
                    <select name="filter[sellers_id][]" multiple class="form-control js-select2 getUserlist" style="width: 100% !important;">
                    <?php
                                              
                                              if(!empty($seller_name)){
                                                foreach ($seller_name as $values) {
                                        ?>
                                        <option value="<?php echo $values->id; ?>" <?php if (!empty($filter['sellers_id']) && in_array($values->id, $filter['sellers_id'])) { ?> selected <?php } ?>><?php echo $values->id .' '.ucwords($values->user_fname . ' ' . $values->user_lname); ?> (<?php echo ucwords($values->company_name) ?>)</option>
                            
                                           <?php
                                        }
                                    }
                                   ?>
                    </select>
                </div>
                <div class="form-group col-sm-3" style="margin-top:2px;">
                    <label class="font-secondary">Account Manager</label>
                    <select name="filter[manager_id]" class="form-control js-select2" style="width: 100% !important;">
                        <option value="">Select Manager</option>
                        <?php foreach ($admin_users as $a_user) {
                            $manager_id = '';
                            if (!empty($filter['manager_id']))
                                $manager_id = $filter['manager_id'];
                        ?>
                            <option <?php if ($manager_id == $a_user->id) { ?> selected <?php } ?> value="<?php echo $a_user->id; ?>"><?php echo ucwords($a_user->fname . ' ' . $a_user->lname); ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group col-sm-3" style="margin-top:2px;">
                    <label class="font-secondary">Plan</label>
                    <select name="filter[plan]" class="form-control js-select2" style="width: 100% !important;">
                        <option value="">Select Plans</option>
                        <?php foreach ($plans as $plans) {
                            $plan_id = '';
                            if (!empty($filter['plan']))
                                $plan_id = $filter['plan'];
                        ?>
                            <option <?php if ($plan_id == $plans->plan_name) { ?> selected <?php } ?> value="<?php echo $plans->plan_name; ?>"><?php echo ucwords($plans->plan_name); ?></option>
                        <?php  } ?>
                    </select>
                </div>
                <!-- <div class="form-group col-sm-3" style="margin-top:2px;">
                    <label class="font-secondary">Sales Manager</label>
                    <select name="filter[sale_manager_id]" class="form-control js-select2" style="width: 100% !important;">
                        <option value="">Select Sales Manager</option>
                        <?php foreach ($admin_users as $a_user) {
                            $manager_id = '';
                            if (!empty($filter['sale_manager_id']))
                                $manager_id = $filter['sale_manager_id'];
                        ?>
                            <option <?php if ($manager_id == $a_user->id) { ?> selected <?php } ?> value="<?php echo $a_user->id; ?>"><?php echo ucwords($a_user->fname . ' ' . $a_user->lname); ?></option>
                        <?php } ?>
                    </select>
                </div> -->
                <div class="col-sm-3" style="margin-top:32px;">
                    <button type="submit" class="btn btn-sm btn-outline-success">Apply</button>
                    <a href="<?= base_url('admin/reports/v/kam_report'); ?>" class="btn btn-sm btn-outline-primary">Clear</a>
                </div>

            </div>
        </form>
    </div>



    <div class="col-sm-3 text-right">
        <!--input type="text" id="searchDatatable" autocomplete="off" class="form-control form-control-sm" placeholder="Search by seller name"-->
        <a href="<?= base_url('admin/reports/v/kam_report_export'); ?><?php if (!empty($_GET['filter'])) {
                                                                            echo "?" . http_build_query($_GET);
                                                                        } ?>" class="btn btn-outline-dark btn-sm"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
    </div>
</div>


<div class="row m-t-10">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-hover table-sm datatable table-bordered">
                <thead>
                    <tr>
                        <th rowspan="3" class="text-center">Seller Id</th>
                        <th rowspan="3" class="text-center">Company name(Seller Name)</th>
                        <th rowspan="3" class="text-center">Plan</th>
                        <th rowspan="3" class="text-center">Status</th>
                        <th rowspan="3" class="text-center">Account Manager</th>
                        <th rowspan="3" class="text-center">Sales Manager</th>
                        <?php
                        $loop_date = date("Y-m-d"); //date('Y-m', strtotime("0 Months"));
                        $noOfWeek = date('W', strtotime(date('Y-m-d'))) - date('W', strtotime(date('Y-m-01')));
                        while (date('Y-m', strtotime($loop_date)) >= date('Y-m', strtotime(date('Y-m-01')))) {
                            $colspan = ($noOfWeek + 1) * 2; //noOfWeek
                            echo "<th colspan='$colspan'  class='row-fixed text-center'>" . date('F - Y', strtotime($loop_date)) . "</th>";
                            $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
                        }
                        $loop_date = date('Y-m',  strtotime("-1 Months"));
                        while (date('Y-m', strtotime($loop_date)) >= date('Y-m',  strtotime("-3 Months"))) {
                            echo "<th colspan='2' rowspan='2' style='vertical-align: top;' class='row-fixed text-center'>" . date('F - Y', strtotime($loop_date)) . "</th>";

                            $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
                        }
                        // echo "<th rowspan='3' class=' row-fixed text-center'><i class='mdi mdi-note'></i>Notes</th>";
                        ?>
                    </tr>
                    <tr>
                        <?php
                        /*$loop_date = date("Y-m-t");
                        while (date('Y-W', strtotime($loop_date)) >= date('Y-W', strtotime(date('Y-m-01')))) {
                            echo "<th colspan='2' class=' row-fixed text-center'>" . date('dM', strtotime('this week sunday', strtotime($loop_date))) . "-" . date('dM', strtotime('this week monday', strtotime($loop_date))) . "</th>";
                            $loop_date = date('Y-m-d', strtotime('last week monday', strtotime($loop_date)));
                        }*/
                        $loop_date = date("Y-m-d");
                        while (date('Y-W', strtotime($loop_date)) >= date('Y-W', strtotime(date('Y-m-01')))) {
                            $end = date('m', strtotime('this week sunday', strtotime($loop_date)));

                            $start = date('m', strtotime('this week monday', strtotime($loop_date)));
                            if ($end === date('m') and $start === date('m')) {
                                echo "<th colspan='2' class=' row-fixed text-center'>" . date('dM', strtotime('this week sunday', strtotime($loop_date))) . "-" . date('dM', strtotime('this week monday', strtotime($loop_date))) . "</th>";
                            }
                            if ($start < date('m')) {
                                $firstday =  date('dM', strtotime(date('Y-m-01')));
                                $loopday = date('dM', strtotime('this week sunday', strtotime($loop_date)));
                                echo "<th colspan='2' class=' row-fixed text-center'>" . $loopday . "-" . $firstday . "</th>";
                            }
                            if ($end > date('m')) {
                                $lastday =  date('dM', strtotime(date('Y-m-t')));
                                $loopday = date('dM', strtotime('this week monday', strtotime($loop_date)));
                                echo "<th colspan='2' class=' row-fixed text-center'>" . $lastday . "-" . $loopday . "</th>";
                            }
                            $loop_date = date('Y-m-d', strtotime('last week monday', strtotime($loop_date)));
                        }

                        ?>
                    </tr>
                    <tr>
                        <?php
                        $loop_date = date("Y-m-d");
                        while (date('Y-W', strtotime($loop_date)) >= date('Y-W', strtotime(date('Y-m-01')))) {
                            echo "<th  class=' row-fixed'>Orders</th>
                <th  class=' row-fixed'>Shipments</th>";
                            $loop_date = date('Y-m-d', strtotime('last week monday', strtotime($loop_date)));
                        }
                        $loop_date = date('Y-m',  strtotime("-1 Months"));
                        while (date('Y-m', strtotime($loop_date)) >= date('Y-m',  strtotime("-3 Months"))) {

                            echo "<th  class=' row-fixed'>Orders</th>
                <th  class=' row-fixed'>Shipments</th>";

                            $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
                        }

                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($records)) {
                        foreach ($records as $record) {
                            // pr($record);
                            //die;
                            $seller_id = $record->seller_id;
                            // if (isset($records_mon->$seller_id->ord_mon) || isset($record->ord) || isset($records_mon->$seller_id->ship_mon) || isset($record->ship)) {
                    ?>
                            <tr>
                                <td><?= $record->seller_id; ?></td>
                                <td><?= ucwords($record->company_name . '(' . $record->fname . ' ' . $record->lname . ')'); ?><br>
                                    <?= $record->phone; ?>
                                </td>
                                <td><?= $record->pricing_plan; ?></td>
                                <td><?= $record->status == 1 ? 'Active' : 'Inactive'; ?></td>
                                <td><?= ucwords($record->am_name); ?></td>
                                <td><?= ucwords($record->sm_name); ?></td>
                                <?php
                                $loop_date = date("Y-m-d");
                                while (date('Y-W', strtotime($loop_date)) >= date('Y-W', strtotime(date('Y-m-01')))) {
                                    $week = date('W', strtotime($loop_date));
                                    echo "<td>";
                                    echo (isset($record->ord->{$week})) ?  $record->ord->{$week} : '0';
                                    echo "</td><td>";
                                    echo (isset($record->ship->{$week})) ?  $record->ship->{$week} : '0';
                                    echo "</td>";
                                    $loop_date = date('Y-m-d', strtotime('last week monday', strtotime($loop_date)));
                                }
                                $loop_date = date('Y-m', strtotime("-1 Months"));
                                while (date('Y-m', strtotime($loop_date)) >= date('Y-m', strtotime("-3 Months"))) {
                                    $month = strtolower(date('F', strtotime($loop_date)));
                                    echo "<td>";
                                    //echo (isset($records_mon->$seller_id->ord_mon->{$month})) ?  $records_mon->$seller_id->ord_mon->{$month} : '0';
                                    echo (isset($record->ord_mon->{$month})) ?  $record->ord_mon->{$month} : '0';
                                    echo "</td><td>";
                                    //echo (isset($records_mon->$seller_id->ship_mon->{$month})) ?  $records_mon->$seller_id->ship_mon->{$month} : '0';
                                    echo (isset($record->ship_mon->{$month})) ?  $record->ship_mon->{$month} : '0';
                                    echo "</td>";
                                    $loop_date = date('Y-m-d', strtotime('first day of last month', strtotime($loop_date)));
                                }
                                // echo '<td><a class="btn btn-outline-info btn-sm show_kam_notes_button" data-seller-id="' . $record->seller_id . '"><i class="mdi mdi-note-text"></i></a></td>';
                                ?>


                        <?php
                            // }
                        }
                    }
                        ?>
                </tbody>
            </table>
        </div>

        <!-- Modal -->
        <div class="modal fade selller_notes_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="slideRightModalLabel">Notes Details</h5>
                            <div class="text-right">
                                <a href="#" style="float:initial;font-size:10px;font-weight:bold; margin-left:160px;" id="add_notes" class="btn btn-sm btn-info">ADD NOTES</a>
                            </div>

                        </div>

                        <div id="NotedetailsModal">
                            <div class="text-right" role="alert" id="add_notes_success_id" style="width: 96%;margin: auto;"></div>
                            <div class="modal-header">
                                <h6 class="modal-title" id="exampleModalLabel">Add Notes</h6>

                            </div>
                            <form method="post" id="add_notes_form" enctype="multipart/form-data">
                                <?php include VIEWPATH . 'admin/reports/pages/kam_notes.php'; ?>
                            </form>
                        </div>

                        <div class="modal-body row_scroll" id="selller_notes_modal_data">

                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>
<script>

    $('.show_kam_notes_button').on('click', function(event) {
        event.preventDefault();
        var seller_id = $(this).attr('data-seller-id');
        $("#NotedetailsModal").hide();
        ajax_notes_reload(seller_id);
    });

    //add_notes
    $('#add_notes').on('click', function(event) {
        event.preventDefault();
        $("#NotedetailsModal").show();

    });
    $(function() {

        $('#add_notes_form').on('submit', function(e) {

            e.preventDefault();
            //$('#add_notes_success_id').hide();
            $.ajax({
                type: 'post',
                url: 'admin/users/notesdetailsedit',
                data: $('#add_notes_form').serialize(),
                success: function(data) {
                    var closetag = '';
                    $('#add_notes_success_id').html(closetag + data.success);
                    $('#add_notes_success_id').addClass("alert alert-success alert-dismissible fade show");
                    $('#add_notes_success_id').show();
                    setTimeout(function() {
                        $('#add_notes_success_id').hide();
                    }, 3000);
                    var seller_id = $("#id_seller").val();

                    ajax_notes_reload(seller_id);
                    document.getElementById("add_notes_form").reset();
                }
            });

        });

    });

    function ajax_notes_reload(seller_id) {
        if (seller_id == '') {
            return false;
        }
        $.ajax({
            url: 'admin/reports/seller_notes/' + seller_id,
            type: "GET",
            datatype: "JSON",
            cache: false,
            success: function(data) {
                $('#selller_notes_modal_data').html(data);
                $('.selller_notes_modal').modal('show');
                $("#id_seller").val(seller_id);
            }
        });
    }
</script>