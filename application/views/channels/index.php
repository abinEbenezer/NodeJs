<div class="row">
    <div class="col-md-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-checkbox-intermediate"></i> Channel List
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <a href="channels/add" class="btn btn-default btn-sm"> <i class="mdi mdi-plus"></i> New Channel</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>Channel Image</th>
                                <th>Channel Name</th>
                                <th>Store Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($channels)) {
                                foreach ($channels as $channel) {
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="avatar avatar-sm ">
                                                <?php
                                                switch (strtolower($channel->channel)) {
                                                    case 'storehippo':
                                                        echo '<img src="assets/channel_icons/storehippo.png" class="avatar-img avatar-sm rounded-circle" alt="">';
                                                        break;
                                                    case 'shopify':
                                                        echo '<img src="assets/channel_icons/shopify.jpg" class="avatar-img avatar-sm rounded-circle" alt="">';
                                                        break;
                                                    case 'magento2':
                                                        echo '<img src="assets/channel_icons/magento.png" class="avatar-img avatar-sm rounded-circle" alt="">';
                                                        break;
                                                    case 'woocommerce':
                                                        echo '<img src="assets/channel_icons/woocommerce.png" class="avatar-img avatar-sm rounded-circle" alt="">';
                                                        break;
                                                    case 'kartrocket':
                                                        echo '<img src="assets/channel_icons/kartrocket.png" class="avatar-img avatar-sm rounded-circle" alt="">';
                                                        break;
                                                    case 'kwikfunnels':
                                                        echo '<img src="assets/channel_icons/kwikfunnels.png" class="avatar-img avatar-sm rounded-circle" alt="">';
                                                        break;
                                                    case 'amazon':
                                                        echo '<img src="assets/channel_icons/amazon.jpg" class="avatar-img avatar-sm rounded-circle" alt="">';
                                                        break;    
                                                }
                                                ?>
                                            </div>
                                        </td>
                                        <td><?= ucfirst($channel->channel); ?></td>
                                        <td><?= ucfirst($channel->channel_name); ?></td>
                                        <td>
                                            <?php if($channel->status==0 && $channel->channel=='amazon') { ?>
                                            <button type="button" class="btn btn-outline-warning btn-sm" ><span data-toggle="tooltip" data-html="true" title="" data-original-title="Order will Sync with in 24 Hours">Pending</span></button></td>
                                            <?php } else if($channel->status==1 && $channel->channel=='amazon') { ?>
                                                <button type="button" class="btn btn-outline-success btn-sm" >Success</button></td>
                                                <?php } else if($channel->status==2 && $channel->channel=='amazon') { ?>
                                                <button type="button" class="btn btn-outline-danger btn-sm" >Deleted</button></td>
                                                <?php } else if($channel->status==0 && $channel->channel!='amazon') { ?>
                                                    <button type="button" class="btn btn-outline-success btn-sm" >Success</button></td>
                                               <?php } ?>
                                        <td> 
                                            <a href="channels/edit/<?= $channel->id; ?>" class="btn  btn-primary btn-sm"><i class="mdi mdi-lead-pencil"></i> Edit</a>
                                            <?php if($channel->channel=='amazon') { ?>
                                                <a href="channels/delete/<?= $channel->id; ?>" onclick=" return confirm('Are you sure?');" class="btn btn-danger btn-sm"><i class="mdi mdi-delete-forever"></i> Delete</a>
                                       
                                                <?php } else { ?>
                                            <a href="channels/delete/<?= $channel->id; ?>" onclick=" return confirm('Are you sure?');" class="btn btn-danger btn-sm"><i class="mdi mdi-delete-forever"></i> Delete</a>
                                          <?php } ?>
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