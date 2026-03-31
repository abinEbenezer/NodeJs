<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-home-circle"></i> Warehouse List
                        </h4>
                    </div>

                    <div class="col-md-6 text-right">
                    <!-- <a href="warehouse/add" class="btn btn-default btn-sm"> <i class="mdi mdi-plus"></i> New Warehouse</a> -->
                     <?php if($user_details->is_franchise == 'yes') 
                    {
                    ?>
                        
                    <?php
                    }
                    else
                    {
                    ?>
                    <a href="warehouse/add" class="btn btn-default btn-sm"> <i class="mdi mdi-plus"></i> New Warehouse</a>
                    <?php
                    }
                    ?>
                    <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (!empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-filter"></i> Filters</button>

                    <button type="button" class="btn btn-outline-dark show_hide_filter btn-sm" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>><i class="icon-placeholder mdi mdi-close"></i> Close</button>

                    </div>
                </div>
            </div>
            <div class="card-body">
            <form method="get" action="<?= base_url('warehouse') ?>">
            <div class="row m-b-10" id="filter_row" <?php if (empty($_GET['filter'])) { ?> style="display:none;" <?php } ?>>
                        <div class="col-sm-12">
                            <div class="row m-b-10">
                            <div class="form-group col-sm-3" style="margin-top:2px;">
                                            <label for="email">Warehouse Type:</label>
                                            <select name="filter[warehouse_type]" id="warehouse_type" class="form-control js-select2" style="width: 100% !important;">
                                                <?php
                                                $warehouse_type = '';
                                                if (!empty($filter['warehouse_type']))
                                                    $warehouse_type = $filter['warehouse_type'];
                                                ?>
                                                <option <?php if ($warehouse_type == '') { ?> selected <?php } ?> value="">All</option>
                                                <option <?php if ($warehouse_type == 'primary') { ?> selected <?php } ?>  value="primary">Primary</option>
                                                
                                            </select>
                                        </div>
                                <div class="col-sm-2 m-t-40">
                                    <button type="submit" class="btn btn-sm btn-success">Apply</button>
                                    <a href="<?= base_url('warehouse'); ?>" class="btn btn-sm btn-primary">Clear</a>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Warehouse Name</th>
                                <th>Contact Person</th>
                                <th>Warehouse Details</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($warehouses)) {
                                foreach ($warehouses as $warehouse) {
                                    ?>
                                    <tr>
                                        <td><?= ucfirst($warehouse->name); ?></td>
                                        <td><?= ucfirst($warehouse->contact_name); ?><br/>
                                            <i class="mdi mdi-cellphone"></i> <?= $warehouse->phone; ?></td>
                                        <td><?= $warehouse->address_1 . '<br/> ' . $warehouse->address_2 ?><br/>
                                            <?= $warehouse->city . ', ' . $warehouse->state ?><br/>
                                            <?= $warehouse->country . ' - ' . $warehouse->zip ?><br/>
                                            GST No: <?= $warehouse->gst_number ?>
                                        </td>
                                        <td>
                                            <a href="warehouse/add/<?= $warehouse->id; ?>" class="btn  btn-outline-primary btn-sm"><i class="mdi mdi-lead-pencil"></i> Edit</a>
                                            <?php if ($warehouse->active == '1') { ?>
                                                <a href="warehouse/toggle_status/<?= $warehouse->id; ?>"  class="btn btn-outline-success btn-sm"><i class="mdi mdi-check"></i>Active</a>
                                            <?php } else { ?>
                                                <a href="warehouse/toggle_status/<?= $warehouse->id; ?>" class="btn btn-outline-danger btn-sm"><i class="mdi mdi-close"></i> Inactive</a>
                                            <?php } ?>
                                            <?php if ($warehouse->is_default == '1') { ?>
                                                <a href="warehouse/toggle_default/<?= $warehouse->id; ?>" class="btn  btn-outline-primary btn-sm"><i class="mdi mdi-check"></i> Primary</a>
                                            <?php } else { 
                                                //if($user_details->is_franchise!='yes')  { ?>
                                                <a href="warehouse/toggle_default/<?= $warehouse->id; ?>" class="btn  btn-outline-secondary btn-sm"><i class="mdi mdi-check"></i> Make Primary</a>
                                            <?php //}
                                         } ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="4">No Records found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>