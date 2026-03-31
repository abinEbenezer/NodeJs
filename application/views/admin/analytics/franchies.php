
<style>
    .row_scroll {

        max-height: 300px;
        overflow-y: scroll;
        /* Add the ability to scroll */
    }

    /* Hide scrollbar for Chrome, Safari and Opera */
    .row_scroll::-webkit-scrollbar {
        display: none;
    }

    /* Hide scrollbar for IE and Edge */
    .row_scroll {
        -ms-overflow-style: none;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-3 ">
                        <form method="get" action="<?= current_url(); ?>" class="date_filter_form">
                            <div class="form-group">
                                <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker-user col-sm-12">
                                <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                                <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                            </div>
                        </form>
                    </div>
                    <div class="col-md-3"></div>
                    <div class="col-sm-6 text-right">
                        <h4 class="m-b-0"><i class="mdi mdi-checkbox-intermediate"></i> Dashboard</h4>
                    </div>
                </div>

            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="card text-white bg-secondary mb-3">
                            <div class="card-body">
                                <h2 class="card-title"><?= (!empty($total_orders)) ? $total_orders : '0'; ?></h2>
                                <p class="card-text"><i class="mdi mdi-package-variant-closed"></i> Total Orders<br>
                                    (Value of Total Orders)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-body">
                                <h2 class="card-title"><?= (!empty($total_shipments)) ? $total_shipments : '0'; ?></h2>
                                <p class="card-text" style="margin-bottom: 0rem !important;"><i class="mdi mdi-truck-fast"></i> Total Shipments</p>
                                <small style="font-size: 10px;letter-spacing: -.1px;font-weight: bold;">  Avg. Per Day <?= (!empty($avg_shipments)) ? round($avg_shipments) : '0'; ?> / Est.This Month <?= (!empty($projected_shipment)) ? round($projected_shipment) : '0'; ?></small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card text-white bg-info mb-3">
                            <div class="card-body">
                                <h2 class="card-title"><?= (!empty($active_users)) ? $active_users : '0'; ?> / <?= (!empty($total_users)) ? $total_users : '0'; ?></h2>
                                <p class="card-text"><i class="mdi mdi-account-multiple"></i> Active / New Users<br />
                                    (New Signups)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card text-white bg-primary mb-3">
                            <div class="card-body">
                                <h2 class="card-title"><?= (!empty($total_payments)) ? round($total_payments) : '0'; ?></h2>
                                <p class="card-text"><i class="mdi mdi-currency-inr"></i> Total Payments<br>
                                    (Value of wallet recharge)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">

    <div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5>Orders B2C</h5>
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive order_b2c">
                    
                </div>
            </div>
        </div>

    </div>
    <div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5>Shipments B2C</h5>
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive shipment_b2c">

                    
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row m-t-15">

    <div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5>Orders B2B</h5>
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive order_b2b">
                    
                </div>
            </div>
        </div>

    </div>
    <div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5>Shipments B2B</h5>
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive shipment_b2b">
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row m-t-15">
    <div class="col-sm-6">

        <div class="card">
         
            <div class="card-header bg-dark text-white">
                <h5>Courier Wise Load</h5>
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive courier_wise_load">

                    
                </div>
            </div>
              
            
        </div>
    </div>


    <div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5>Courier Wise Status</h5>
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive courier_wise_status">
                   
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        dateRangeFunction = function() {
            $('.date_filter_form').submit();
        }
        get_analytics('order_b2c');
        get_analytics('shipment_b2c');

        get_analytics('order_b2b');
        get_analytics('shipment_b2b');

        get_analytics('courier_wise_load');
        get_analytics('courier_wise_status');

    });

    function get_analytics(type)
    {
        if(type)
        {
            $.ajax({
                url: 'admin/franchies/get_analytics/' + type +'?<?=http_build_query($_GET)?>',
                type: "GET",
                datatype: "JSON",
                cache: false,
                success: function (data) {
                    if(data)
                        $('.'+ type).html(data);
                }
            });
        }
    }
</script>