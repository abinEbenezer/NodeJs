<div class="row m-t-20">
    <div class="col-sm-12">
        <form method="get" action="<?= current_url(); ?>" class="date_filter_form">
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <input type="text" autocomplete="off" data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" class="form-control date-range-picker col-sm-12">
                        <input type="hidden" autocomplete="off" id="date-min" name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                        <input type="hidden" autocomplete="off" id="date-max" name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="col-sm-12">

        <div class="row">
            <div class="col-3">
                <div class="list-group" id="list-tab" role="tablist">
                    <a class="list-group-item list-group-item-action active" id="list-home-list" data-toggle="list" href="#list-date" role="tab" aria-controls="home">Date Wise B2C</a>
                    <a class="list-group-item list-group-item-action" id="list-profile-list" data-toggle="list" href="#list-seller" role="tab" aria-controls="profile">Seller Wise B2C</a>
                 <!--   <a class="list-group-item list-group-item-action" id="list-messages-list" data-toggle="list" href="#list-courier" role="tab" aria-controls="messages">Courier Wise B2C</a>-->
               
                    <a class="list-group-item list-group-item-action " id="list-home-list" data-toggle="list" href="#list-date1" role="tab" aria-controls="home1" style="margin: 16px 0 0 0;">Date Wise B2B</a>
                    <a class="list-group-item list-group-item-action" id="list-profile-list" data-toggle="list" href="#list-seller1" role="tab" aria-controls="profile1">Seller Wise B2B</a>
                  <!--  <a class="list-group-item list-group-item-action" id="list-messages-list" data-toggle="list" href="#list-courier1" role="tab" aria-controls="messages1">Courier Wise B2B</a>-->
                </div>
            </div>
            <div class="col-9">
                <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="list-date" role="tabpanel" aria-labelledby="list-home-list">
                        <?php include 'dash_date_wise.php'; ?>
                    </div>
                    <div class="tab-pane fade" id="list-seller" role="tabpanel" aria-labelledby="list-profile-list">
                        <?php include 'dash_seller_wise.php'; ?>
                    </div>
                   <!-- <div class="tab-pane fade" id="list-courier" role="tabpanel" aria-labelledby="list-messages-list">
                        <?php //include 'dash_courier_wise.php'; ?>
                    </div>-->
                    <div class="tab-pane fade show " id="list-date1" role="tabpanel" aria-labelledby="list-home-list1">
                        <?php include 'dash_date_wise_b2b.php'; ?>
                    </div>
                    <div class="tab-pane fade" id="list-seller1" role="tabpanel" aria-labelledby="list-profile-list1">
                        <?php include 'dash_seller_wise_b2b.php'; ?>
                    </div>
                  <!--  <div class="tab-pane fade" id="list-courier1" role="tabpanel" aria-labelledby="list-messages-list1">
                        <?php //include 'dash_courier_wise_b2b.php'; ?>
                    </div>-->
                    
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
    });
</script>