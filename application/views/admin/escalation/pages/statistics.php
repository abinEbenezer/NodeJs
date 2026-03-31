
<style>
    .row_scroll {

        max-height:  300px;
        overflow-y: scroll; /* Add the ability to scroll */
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
<!-- <div class="row">
    <div class="col-md-12">
         <div class="card m-b-30"> -->
            <!-- <div class="card-header">
                

            </div>
            
        </div>
    </div>
</div> -->
<div class="row m-t-20">
					<div class="col-md-3 ">
                    <form method="get" action="<?= current_url(); ?>" class="date_filter_form">
                        <div class="form-group">
                            <input type="text" autocomplete="off"  data-start-date="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" data-end-date="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>"  class="form-control date-range-picker-user col-sm-12">
                            <input type="hidden" autocomplete="off" id="date-min"  name="filter[start_date]" value="<?= !empty($filter['start_date']) ? $filter['start_date'] : '' ?>" placeholder="from">
                            <input type="hidden" autocomplete="off" id="date-max"  name="filter[end_date]" value="<?= !empty($filter['end_date']) ? $filter['end_date'] : '' ?>" placeholder="to">
                        </div>
                    </form>
					</div>
					<div class="col-md-3"></div>
			    </div>

<div class="row">

    <div class="col m-b-30">
        <div class="card">
            <div class="text-center card-body">
                <div class="avatar avatar-sm ">
                    <span class="avatar-title rounded-circle bg-info">
                            <i class="mdi mdi-script mdi-18px"></i>
                        </span>
                </div>
                <div class="mt-2 text-center">
                    <h5 class="fw-600 mb-0"><?= (!empty($total_tickets)) ? $total_tickets : '0'; ?></h5>
                    <p class="m-b-0"> Total Tickets</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col m-b-30">
        <div class="card">
            <div class="text-center card-body">
                <div class="avatar avatar-sm ">
                    <span class="avatar-title rounded-circle bg-success ">
                            <i class="mdi mdi-folder-open mdi-18px"></i>
                        </span>
                </div>
                <div class="mt-2 text-center">
                    <h5 class="fw-600 mb-0"><?= (!empty($total_tickets_open)) ? $total_tickets_open : '0'; ?></h5>
                    <p class="m-b-0">Open Tickets</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col m-b-30">
        <div class="card">
            <div class="text-center card-body">
                <div class="avatar avatar-sm ">
                    <span class="avatar-title rounded-circle bg-dark">
                            <i class="mdi mdi-folder mdi-18px"></i>
                        </span>
                </div>
                <div class="mt-2 text-center">
                    <h5 class="fw-600 mb-0"><?= (!empty($total_tickets_close)) ? $total_tickets_close : '0'; ?></h5>
                    <p class="m-b-0">Closed Tickets</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col m-b-30">
        <div class="card">
            <div class="text-center card-body">
                <div class="avatar avatar-sm ">
                    <span class="avatar-title rounded-circle bg-warning">
                            <i class="mdi mdi-account-clock-outline mdi-18px"></i>
                        </span>
                </div>
                <div class="mt-2 text-center">
                    <h5 class="fw-600 mb-0"><?= (!empty($total_tickets_pending_from_seller)) ? round($total_tickets_pending_from_seller) : '0'; ?></h5>
                    <p class="m-b-0">Pending From Sellers</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col m-b-30">
        <div class="card">
            <div class="text-center card-body">
                <div class="avatar avatar-sm ">
                    <span class="avatar-title rounded-circle" style="background: #7140D1;">
                            <i class="mdi mdi-message-reply-text mdi-18px"></i>
                        </span>
                </div>
                <div class="mt-2 text-center">
                    <h5 class="fw-600 mb-0"><?= (!empty($total_tickets_replied_from_seller)) ? round($total_tickets_replied_from_seller) : '0'; ?></h5>
                    <p class="m-b-0">Seller Replied</p>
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
            <div class="card-header bg-dark text-white" >              
            <h5>Escalation Type</h5> 
            <div class="card-controls">
                <?php ?>
                    <a href="<?= base_url('admin/escalations/exportescalationtype'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET);} ?>" class="btn btn-sm btn-primary text-white"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a>
                <?php ?>
                </div> 
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Escalation Type</th>
                                <th style="">Total Tickets</th>
                                <th>Open</th>
                                <th>Closed</th>
                                <th>Pending from sellers</th>
                                <th>Seller Replied</th>

                            </tr>
                        </thead>
                        <tbody>
                            
                                    <tr>
                                        <td>Shipments</td>
                                        <td><?= $shipment_total_tickets; ?></td>
                                        <td><?= $shipment_total_tickets_open; ?></td>
                                        <td><?= $shipment_total_tickets_close; ?></td>
                                        <td><?= $shipment_total_tickets_pending_from_seller; ?></td>
                                        <td><?= $shipment_total_tickets_replied_from_seller; ?></td>
                                    </tr>

                                    <tr>
                                        <td>Pickup</td>
                                        <td><?= $pickup_total_tickets; ?></td>
                                        <td><?= $pickup_total_tickets_open; ?></td>
                                        <td><?= $pickup_total_tickets_close; ?></td>
                                        <td><?= $pickup_total_tickets_pending_from_seller; ?></td>
                                        <td><?= $pickup_total_tickets_replied_from_seller; ?></td>
                                    </tr>

                                    <tr>
                                        <td>Remittance</td>
                                        <td><?= $billing_total_tickets; ?></td>
                                        <td><?= $billing_total_tickets_open; ?></td>
                                        <td><?= $billing_total_tickets_close; ?></td>
                                        <td><?= $billing_total_tickets_pending_from_seller; ?></td>
                                        <td><?= $billing_total_tickets_replied_from_seller; ?></td>
                                    </tr>

                                    <tr>
                                        <td>Weight</td>
                                        <td><?= $weight_total_tickets; ?></td>
                                        <td><?= $weight_total_tickets_open; ?></td>
                                        <td><?= $weight_total_tickets_close; ?></td>
                                        <td><?= $weight_total_tickets_pending_from_seller; ?></td>
                                        <td><?= $weight_total_tickets_replied_from_seller; ?></td>
                                    </tr>

                                    <tr>
                                        <td>Tech</td>
                                        <td><?= $tech_total_tickets; ?></td>
                                        <td><?= $tech_total_tickets_open; ?></td>
                                        <td><?= $tech_total_tickets_close; ?></td>
                                        <td><?= $tech_total_tickets_pending_from_seller; ?></td>
                                        <td><?= $tech_total_tickets_replied_from_seller; ?></td>
                                    </tr>
                                   
                                   
                           
                                <!-- <tr>
                                    <td colspan="4">No records found</td>
                                </tr> -->
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-dark text-white" >
                <h5>TAT Breached</h5>
                <div class="card-controls">
                <?php ?><a href="<?= base_url('admin/escalations/export_tatbreach'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET); } ?>" class="btn btn-sm btn-primary text-white"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a><?php ?>
                </div> 
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive ">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Escalation Type</th>
                                <th>24 Hrs</th>
                                <th>48 Hrs</th>
                                <th>72 Hrs</th>
                                <th>7 days</th>
                                <!-- <th>15 days</th> -->
                                
                            </tr>
                        </thead>
                        <tbody>
                            
                          
                                    <tr>
                                        <td>Shipments</td>
                                        <td style=""><?= $shipment_less_than_1?></td>
                                        <td><?= $shipment_less_than_2?></td>
                                        <td><?= $shipment_less_than_3?></td>
                                        <td><?= $shipment_less_than_7?></td>
                                        <!-- <td><?= $shipment_less_than_15?></td> -->
                                    </tr>

                                    <tr>
                                        <td>Pickup</td>
                                        <td style=""><?= $pickup_less_than_1?></td>
                                        <td><?= $pickup_less_than_2?></td>
                                        <td><?= $pickup_less_than_3?></td>
                                        <td><?= $pickup_less_than_7?></td>
                                        <!-- <td><?= $pickup_less_than_15?></td> -->
                                    </tr>
                                    <tr>
                                        <td>Remittance</td>
                                        <td style=""><?= $billing_less_than_1?></td>
                                        <td><?= $billing_less_than_2?></td>
                                        <td><?= $billing_less_than_3?></td>
                                        <td><?= $billing_less_than_7?></td>
                                        <!-- <td><?= $billing_less_than_15?></td> -->
                                    </tr>
                                    <tr>
                                        <td>Weight</td>
                                        <td style=""><?= $weight_less_than_1?></td>
                                        <td><?= $weight_less_than_2?></td>
                                        <td><?= $weight_less_than_3?></td>
                                        <td><?= $weight_less_than_7?></td>
                                        <!-- <td><?= $weight_less_than_15?></td> -->
                                    </tr>

                                    <tr>
                                        <td>Tech</td>
                                        <td style=""><?= $tech_less_than_1?></td>
                                        <td><?= $tech_less_than_2?></td>
                                        <td><?= $tech_less_than_3?></td>
                                        <td><?= $tech_less_than_7?></td>
                                        <!-- <td><?= $tech_less_than_15?></td> -->
                                    </tr>
                                    
                           
                                    
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row m-t-15">
<div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-dark text-white" >
                <h5>Priority wise Ticket Status</h5>
                <!-- <div class="card-controls">
                <?php ?><a href="<?= base_url('admin/escalations/export_tatbreach'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET); } ?>" class="btn btn-sm btn-primary text-white"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a><?php ?>
                </div>  -->
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive ">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Escalation Type</th>
                                <th></th>
                                <th>Total Tickets</th>
                                <th>Open Tickets</th>
                                <th>Closed Tickets</th>
                                <th>Pending From Sellers</th>
                                <th>Seller Replied</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            
                          
                                    <tr>
                                        <td>Shipments</td>
                                       <td> P1 <br>
                                        P2</br>
                                        P3</br>
                                       </td>
                                      <td>
                                      <?=!empty($prioritywise_shipment_total_tickets->total_p1)?$prioritywise_shipment_total_tickets->total_p1:0?></br>
                                      <?=!empty($prioritywise_shipment_total_tickets->total_p2)?$prioritywise_shipment_total_tickets->total_p2:0?></br>
                                      <?=!empty($prioritywise_shipment_total_tickets->total_p3)?$prioritywise_shipment_total_tickets->total_p3:0?>
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_shipment_total_tickets_open->total_p1)?$prioritywise_shipment_total_tickets_open->total_p1:0?> <br>
                                      <?=!empty($prioritywise_shipment_total_tickets_open->total_p2)?$prioritywise_shipment_total_tickets_open->total_p2:0?><br>
                                      <?=!empty($prioritywise_shipment_total_tickets_open->total_p3)?$prioritywise_shipment_total_tickets_open->total_p3:0?>
                                     </td>
                                      <td>
                                      <?=!empty($prioritywise_shipment_total_tickets_close->total_p1)?$prioritywise_shipment_total_tickets_close->total_p1:0?> <br>
                                      <?=!empty($prioritywise_shipment_total_tickets_close->total_p2)?$prioritywise_shipment_total_tickets_close->total_p2:0?> <br>
                                      <?=!empty($prioritywise_shipment_total_tickets_close->total_p3)?$prioritywise_shipment_total_tickets_close->total_p3:0?> 
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_shipment_total_tickets_pending->total_p1)?$prioritywise_shipment_total_tickets_pending->total_p1:0?><br>
                                      <?=!empty($prioritywise_shipment_total_tickets_pending->total_p2)?$prioritywise_shipment_total_tickets_pending->total_p2:0?><br>
                                      <?=!empty($prioritywise_shipment_total_tickets_pending->total_p3)?$prioritywise_shipment_total_tickets_pending->total_p3:0?>
                                      
                                    </td>
                                      <td>
                                      <?=!empty($prioritywise_shipment_total_tickets_replied->total_p1)?$prioritywise_shipment_total_tickets_replied->total_p1:0?><br>
                                      <?=!empty($prioritywise_shipment_total_tickets_replied->total_p2)?$prioritywise_shipment_total_tickets_replied->total_p2:0?><br>
                                      <?=!empty($prioritywise_shipment_total_tickets_replied->total_p3)?$prioritywise_shipment_total_tickets_replied->total_p3:0?>
                                      
                                      </td>
                                    </tr>

                                    <tr>
                                    <td>Pickup</td>
                                    <td> P1 <br>
                                        P2</br>
                                        P3</br>
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_pickup_total_tickets->total_p1)?$prioritywise_pickup_total_tickets->total_p1:0?></br>
                                      <?=!empty($prioritywise_pickup_total_tickets->total_p2)?$prioritywise_pickup_total_tickets->total_p2:0?></br>
                                      <?=!empty($prioritywise_pickup_total_tickets->total_p3)?$prioritywise_pickup_total_tickets->total_p3:0?>
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_pickup_total_tickets_open->total_p1)?$prioritywise_pickup_total_tickets_open->total_p1:0?></br>
                                      <?=!empty($prioritywise_pickup_total_tickets_open->total_p2)?$prioritywise_pickup_total_tickets_open->total_p2:0?></br>
                                      <?=!empty($prioritywise_pickup_total_tickets_open->total_p3)?$prioritywise_pickup_total_tickets_open->total_p3:0?>
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_pickup_total_tickets_close->total_p1)?$prioritywise_pickup_total_tickets_close->total_p1:0?></br>
                                      <?=!empty($prioritywise_pickup_total_tickets_close->total_p2)?$prioritywise_pickup_total_tickets_close->total_p2:0?></br>
                                      <?=!empty($prioritywise_pickup_total_tickets_close->total_p3)?$prioritywise_pickup_total_tickets_close->total_p3:0?>
                                    
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_pickup_total_tickets_pending->total_p1)?$prioritywise_pickup_total_tickets_pending->total_p1:0?></br>
                                      <?=!empty($prioritywise_pickup_total_tickets_pending->total_p2)?$prioritywise_pickup_total_tickets_pending->total_p2:0?></br>
                                      <?=!empty($prioritywise_pickup_total_tickets_pending->total_p3)?$prioritywise_pickup_total_tickets_pending->total_p3:0?>
                                    
                                   
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_pickup_total_tickets_replied->total_p1)?$prioritywise_pickup_total_tickets_replied->total_p1:0?></br>
                                      <?=!empty($prioritywise_pickup_total_tickets_replied->total_p2)?$prioritywise_pickup_total_tickets_replied->total_p2:0?></br>
                                      <?=!empty($prioritywise_pickup_total_tickets_replied->total_p3)?$prioritywise_pickup_total_tickets_replied->total_p3:0?>
                                    
                                   
                                      </td>
                                    </tr> 
                                    <tr>
                                    <td>Remittance</td>
                                    <td> P1 <br>
                                        P2</br>
                                        P3</br>
                                        
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_billing_total_tickets->total_p1)?$prioritywise_billing_total_tickets->total_p1:0?></br>
                                      <?=!empty($prioritywise_billing_total_tickets->total_p2)?$prioritywise_billing_total_tickets->total_p2:0?></br>
                                      <?=!empty($prioritywise_billing_total_tickets->total_p3)?$prioritywise_billing_total_tickets->total_p3:0?>
                                      
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_billing_total_tickets_open->total_p1)?$prioritywise_billing_total_tickets_open->total_p1:0?></br>
                                      <?=!empty($prioritywise_billing_total_tickets_open->total_p2)?$prioritywise_billing_total_tickets_open->total_p2:0?></br>
                                      <?=!empty($prioritywise_billing_total_tickets_open->total_p3)?$prioritywise_billing_total_tickets_open->total_p3:0?>
                                     
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_billing_total_tickets_close->total_p1)?$prioritywise_billing_total_tickets_open->total_p1:0?></br>
                                      <?=!empty($prioritywise_billing_total_tickets_close->total_p2)?$prioritywise_billing_total_tickets_open->total_p2:0?></br>
                                      <?=!empty($prioritywise_billing_total_tickets_close->total_p3)?$prioritywise_billing_total_tickets_open->total_p3:0?>
                                     
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_billing_total_tickets_pending->total_p1)?$prioritywise_billing_total_tickets_pending->total_p1:0?></br>
                                      <?=!empty($prioritywise_billing_total_tickets_pending->total_p2)?$prioritywise_billing_total_tickets_pending->total_p2:0?></br>
                                      <?=!empty($prioritywise_billing_total_tickets_pending->total_p3)?$prioritywise_billing_total_tickets_pending->total_p3:0?>
                                     

                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_billing_total_tickets_replied->total_p1)?$prioritywise_billing_total_tickets_replied->total_p1:0?></br>
                                      <?=!empty($prioritywise_billing_total_tickets_replied->total_p2)?$prioritywise_billing_total_tickets_replied->total_p2:0?></br>
                                      <?=!empty($prioritywise_billing_total_tickets_replied->total_p3)?$prioritywise_billing_total_tickets_replied->total_p3:0?>
                                     
                                      </td>
                                    </tr> 
                                    <tr>
                                    <td>Weight</td>
                                    <td> P1 <br>
                                        P2</br>
                                        P3</br>
                                        
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_weight_total_tickets->total_p1)?$prioritywise_weight_total_tickets->total_p1:0?></br>
                                      <?=!empty($prioritywise_weight_total_tickets->total_p2)?$prioritywise_weight_total_tickets->total_p2:0?></br>
                                      <?=!empty($prioritywise_weight_total_tickets->total_p3)?$prioritywise_weight_total_tickets->total_p3:0?>
                                      
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_weight_total_tickets_open->total_p1)?$prioritywise_weight_total_tickets_open->total_p1:0?></br>
                                      <?=!empty($prioritywise_weight_total_tickets_open->total_p2)?$prioritywise_weight_total_tickets_open->total_p2:0?></br>
                                      <?=!empty($prioritywise_weight_total_tickets_open->total_p3)?$prioritywise_weight_total_tickets_open->total_p3:0?>
                                      

                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_weight_total_tickets_close->total_p1)?$prioritywise_weight_total_tickets_close->total_p1:0?></br>
                                      <?=!empty($prioritywise_weight_total_tickets_close->total_p2)?$prioritywise_weight_total_tickets_close->total_p2:0?></br>
                                      <?=!empty($prioritywise_weight_total_tickets_close->total_p3)?$prioritywise_weight_total_tickets_close->total_p3:0?>
                                      
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_weight_total_tickets_pending->total_p1)?$prioritywise_weight_total_tickets_pending->total_p1:0?></br>
                                      <?=!empty($prioritywise_weight_total_tickets_pending->total_p2)?$prioritywise_weight_total_tickets_pending->total_p2:0?></br>
                                      <?=!empty($prioritywise_weight_total_tickets_pending->total_p3)?$prioritywise_weight_total_tickets_pending->total_p3:0?>
                                     
                                      </td>
                                      <td>

                                      <?=!empty($prioritywise_weight_total_tickets_replied->total_p1)?$prioritywise_weight_total_tickets_replied->total_p1:0?></br>
                                      <?=!empty($prioritywise_weight_total_tickets_replied->total_p2)?$prioritywise_weight_total_tickets_replied->total_p2:0?></br>
                                      <?=!empty($prioritywise_weight_total_tickets_replied->total_p3)?$prioritywise_weight_total_tickets_replied->total_p3:0?>
                                     
                                      </td>
                                    </tr>  
                                    <tr>
                                    <td>Tech</td>
                                    <td> P1 <br>
                                        P2</br>
                                        P3</br>
                                        
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_tech_total_tickets->total_p1)?$prioritywise_tech_total_tickets->total_p1:0?></br>
                                      <?=!empty($prioritywise_tech_total_tickets->total_p2)?$prioritywise_tech_total_tickets->total_p2:0?></br>
                                      <?=!empty($prioritywise_tech_total_tickets->total_p3)?$prioritywise_tech_total_tickets->total_p3:0?>
                                     
                                      
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_tech_total_tickets_open->total_p1)?$prioritywise_tech_total_tickets_open->total_p1:0?></br>
                                      <?=!empty($prioritywise_tech_total_tickets_open->total_p2)?$prioritywise_tech_total_tickets_open->total_p2:0?></br>
                                      <?=!empty($prioritywise_tech_total_tickets_open->total_p3)?$prioritywise_tech_total_tickets_open->total_p3:0?>
                                     
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_tech_total_tickets_close->total_p1)?$prioritywise_tech_total_tickets_close->total_p1:0?></br>
                                      <?=!empty($prioritywise_tech_total_tickets_close->total_p2)?$prioritywise_tech_total_tickets_close->total_p1:0?></br>
                                      <?=!empty($prioritywise_tech_total_tickets_close->total_p3)?$prioritywise_tech_total_tickets_close->total_p3:0?>
                                     
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_tech_total_tickets_pending->total_p1)?$prioritywise_tech_total_tickets_pending->total_p1:0?></br>
                                      <?=!empty($prioritywise_tech_total_tickets_pending->total_p2)?$prioritywise_tech_total_tickets_pending->total_p2:0?></br>
                                      <?=!empty($prioritywise_tech_total_tickets_pending->total_p3)?$prioritywise_tech_total_tickets_pending->total_p3:0?>
                                     
                                      </td>
                                      <td>
                                      <?=!empty($prioritywise_tech_total_tickets_replied->total_p1)?$prioritywise_tech_total_tickets_replied->total_p1:0?></br>
                                      <?=!empty($prioritywise_tech_total_tickets_replied->total_p2)?$prioritywise_tech_total_tickets_replied->total_p2:0?></br>
                                      <?=!empty($prioritywise_tech_total_tickets_replied->total_p3)?$prioritywise_tech_total_tickets_replied->total_p3:0?>
                                     
                                      </td>
                                  </tr>  

                                    
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> 
    <div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-dark text-white" >
                <h5>User wise Status</h5>
                <div class="card-controls">
                <?php ?><a href="<?= base_url('admin/escalations/export_userwise'); ?><?php if (!empty($filter)) { echo "?" . http_build_query($_GET); } ?>" class="btn btn-sm btn-primary text-white"><i class="mdi mdi-arrow-down-bold-circle"></i> Export</a><?php ?>
                </div> 
            </div>
            <div class="card-body row_scroll">
                <div class="table-responsive ">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Agent Name</th>
                                <th></th>
                                <th>Total Tickets</th>
                                <th>Open Tickets</th>
                                <th>Closed Tickets</th>
                                <th>Pending From Sellers</th>
                                <th>Seller Replied</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            
                        <?php
                            if (!empty($userwisedata)) {
                                foreach ($userwisedata as $userwisedata)
                                 {
                            ?>
                                    <tr>
                                        <td><?=$userwisedata->fname." ".$userwisedata->lname?></td>
                                       <td> P1 <br>
                                        P2</br>
                                        P3</br>
                                       </td>
                                       <td>
                                      <?=$userwisedata->total_p1?><br>
                                      <?=$userwisedata->total_p2?><br>
                                      <?=$userwisedata->total_p3?>
                                      
                                      </td>
                                      <td>
                                      <?=$userwisedata->total_open_p1?></br>
                                      <?=$userwisedata->total_open_p2?></br>
                                      <?=$userwisedata->total_open_p3?>
                                      </td>
                                      <td>
                                      <?=$userwisedata->total_closed_p1?> <br>
                                      <?=$userwisedata->total_closed_p2?><br>
                                      <?=$userwisedata->total_closed_p3?>
                                     </td>
                                      <td>
                                      <?=$userwisedata->total_pending_p1?> <br>
                                      <?=$userwisedata->total_pending_p2?> <br>
                                      <?=$userwisedata->total_pending_p3?> 
                                      </td>
                                      <td>
                                      <?=$userwisedata->total_replied_p1?><br>
                                      <?=$userwisedata->total_replied_p2?><br>
                                      <?=$userwisedata->total_replied_p3?>
                                      
                                    </td>
                                     
                                    </tr>
                                    <?php
                                }
                            } 
                            else { ?>
                                <tr>
                                    <td class="text-center" colspan="6">No Records Found</td>
                                </tr>
                            <?php } ?>


                                    
                                    
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> 

</div>


<!-- <div class="row m-t-20">
  
</div> -->


<script>
    $(document).ready(function () {
        dateRangeFunction = function () {
            $('.date_filter_form').submit();
        }
    });
</script>