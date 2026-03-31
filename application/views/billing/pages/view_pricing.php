<style>
    .verticaltext {
        writing-mode: vertical-rl;
        text-orientation: mixed;
    }
    .sticky-top {
        z-index: 10;
    }

    table 
    {
    border-collapse: collapse;
    width: 100%;
    }

    td, th {
    border: 1px solid #dddddd;
    text-align: left;
    padding: 8px;
    }
</style>
<div class="row m-t-15">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-12">
            <ul class="nav nav-tabs m-b-15">
                <li class="nav-item">
                <a class="nav-link <?= ($view_page == 'plan_users') ? 'active' : '' ?> " href="billing/v/plan_users">Pricing Plans</a>
                </li>
                <li class="nav-item">
                <a class="nav-link <?= ($view_page == 'tariff_view_rate') ? 'active' : '' ?> " href="billing/v/tariff_view_rate">Tariff View Rate</a>
                </li>    
            </ul>
            <?= $inner_content; ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr class="p-t-10 sticky-top">                               
                                <th>Name</th>
                                <th>Charges</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $i=0;
                                if(!empty($landing_price)) 
                                { foreach ($landing_price as $landing) {
                            ?>
                                <tr>                                  
                                    <td>
                                        <?= str_replace(['Cft', 'Fov', 'Fod', 'Gst', 'Oda', 'Rto'], ['CFT', 'FOV', 'FOD', 'GST', 'ODA', 'RTO'], ucwords(str_replace(array('_'), array(' '), $landing->field_name))); ?>
                                    </td>
                                    <td>
                                        <?= $landing->field_value; ?>
                                    </td>
                                </tr>
                                <?php $i++; }}else{ ?>
                                <tr>
                                    <td colspan="2">No Data Found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>