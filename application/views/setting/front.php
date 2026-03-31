<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-settings"></i> Settings
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                    </div>
                </div>
            </div>
            <div class="card-body bg-secondary">
                <div class="row">
                    <?php if (in_array('settings', $user_details->permissions)) { ?>
                        <div class="col-lg-4">
                            <a href="allocation">
                                <div class="card m-b-30">
                                    <div class="card-header bg-dark text-white">
                                        <h5>Allocation</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="mdi mdi-store mdi-48px"></i>
                                        <h6 class="card-subtitle mb-2 text-muted">Allocate The Rule According to Your Courier's</h6>
                                    </div>
                                </div>
                            </a> 
                        </div>
                        <div class="col-lg-4">
                            <a href="channels">
                                <div class="card m-b-30">
                                    <div class="card-header bg-dark text-white">
                                        <h5>Channels</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="mdi mdi-store mdi-48px"></i>
                                        <h6 class="card-subtitle mb-2 text-muted">Import orders from your online store</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4">
                            <a href="warehouse">
                                <div class="card m-b-30">
                                    <div class="card-header bg-dark text-white">
                                        <h5>Warehouse</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="mdi mdi-map-marker-multiple mdi-48px"></i>
                                        <h6 class="card-subtitle mb-2 text-muted">Manage your pickup locations</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class=" col-lg-4">
                            <a href="webhook">
                                <div class="card m-b-30">
                                    <div class="card-header bg-dark text-white">
                                        <h5>Webhooks</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="mdi mdi-webhook mdi-48px"></i>
                                        <h6 class="card-subtitle mb-2 text-muted">Receive shipment status notification on URL</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4">
                            <a href="employees">
                                <div class="card m-b-30">
                                    <div class="card-header bg-dark text-white">
                                        <h5>Employees</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="mdi mdi-account-multiple mdi-48px"></i>
                                        <h6 class="card-subtitle mb-2 text-muted">Allow access to team members</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4">
                            <?php
                            if($user_details->is_franchise == 'yes' || $user_details->login_role == '1'){
                            ?>
                                <!-- <a href="profile/franchiseKyc"> -->
                                <a href="Quickkyc">
                                    <div class="card m-b-30">
                                        <div class="card-header bg-dark text-white">
                                            <h5>Company Profile</h5>
                                        </div>
                                        <div class="card-body text-center">
                                            <i class="mdi mdi-face-profile mdi-48px"></i>
                                            <h6 class="card-subtitle mb-2 text-muted">Your company profile</h6>
                                        </div>
                                    </div>
                                </a>
                            <?php
                            }
                            else{
                            ?>
                            <a href="ecomquickkyc">
                                <div class="card m-b-30">
                                    <div class="card-header bg-dark text-white">
                                        <h5>Company Profile</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="mdi mdi-face-profile mdi-48px"></i>
                                        <h6 class="card-subtitle mb-2 text-muted">Your company profile</h6>
                                    </div>
                                </div>
                            </a>
                            <?php
                            }
                            ?>
                        </div>
                    <?php } ?>
                    <?php if (in_array('shipments', $user_details->permissions)) { ?>
                        <div class="col-lg-4">
                            <a href="setting/label">
                                <div class="card m-b-30">
                                    <div class="card-header bg-dark text-white">
                                        <h5>Label Settings</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="mdi mdi-printer-settings mdi-48px"></i>
                                        <h6 class="card-subtitle mb-2 text-muted">Set your shipping label format</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php } ?>
                    <div class="col-lg-4">
                        <a href="setting">
                            <div class="card m-b-30">
                                <div class="card-header bg-dark text-white">
                                    <h5>Account Settings</h5>
                                </div>
                                <div class="card-body text-center">
                                    <i class="mdi mdi-account-edit mdi-48px"></i>
                                    <h6 class="card-subtitle mb-2 text-muted">Update profile or password</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php /*if ($user_details->is_franchise == 'yes') { ?>
                        <div class="col-lg-4">
                            <a href="setting/mrp_markup">
                                <div class="card m-b-30">
                                    <div class="card-header bg-dark text-white">
                                        <h5>MRP Markup</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="mdi mdi-calculator mdi-48px"></i>
                                        <h6 class="card-subtitle mb-2 text-muted">Set your shipping percentage markup</h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php }*/ ?>
                    <?php 
                    $is_child= $this->session->userdata('user_info')->is_child ?? 0;
                    $is_session_franchaise= $this->session->userdata('user_info')->is_franchise ?? 'no';
                    if ($user_details->is_franchise == 'yes' && $is_child == 0 && $is_session_franchaise== 'yes') { ?>
                        <div class="col-lg-4">
                            <a href="customer">
                                <div class="card m-b-30">
                                    <div class="card-header bg-dark text-white">
                                        <h5> Consignor / Customer Name </h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="mdi mdi-account-multiple mdi-48px"></i>
                                        <h6 class="card-subtitle mb-2 text-muted">Allow access to Consignor / Customer Name </h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php }
                     if($user_details->login_role == '1'){
                     ?>
                      <div class="col-lg-4">
                             <a href="customer">
                                 <div class="card m-b-30">
                                     <div class="card-header bg-dark text-white">
                                         <h5> Consignor / Customer Name </h5>
                                     </div>
                                     <div class="card-body text-center">
                                         <i class="mdi mdi-account-multiple mdi-48px"></i>
                                         <h6 class="card-subtitle mb-2 text-muted">Allow access to Consignor / Customer Name </h6>
                                     </div>
                                 </div>
                             </a>
                         </div>
                    <?php } ?>

                    <div class="col-lg-4">
                            <a href="apps/aftership/v/settings">
                                <div class="card m-b-30">
                                    <div class="card-header bg-dark text-white">
                                        <h5> Custom Tracking </h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <i class="mdi mdi-truck-fast mdi-48px"></i>
                                        <h6 class="card-subtitle mb-2 text-muted">Manage Custom Tracking </h6>
                                    </div>
                                </div>
                            </a>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>