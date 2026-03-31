<!DOCTYPE html>
<html lang="en">
    <?php
    $session = $this->session->userdata();
    $user = $session['user_info']->user_id;
    $id=$this->config->item('Cargo_pincode_access_Userid');
    $controller = $this->uri->segment(1);
    $mehtod = $this->uri->segment(2);
    $mehtod1 = $this->uri->segment(3);
    if ($controller != '')
        if (!empty($mehtod))
        {
            if (!empty($mehtod1))
            {
                $url = $controller . '/' . $mehtod . '/' . $mehtod1;
            }
            else
            {
                $url = $controller . '/' . $mehtod;
            }
        }
        else
        {
            $url = $controller;
        }
    ?>
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0" name="viewport">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-touch-fullscreen" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title><?php echo $page_title; ?></title>
    <base href="/">
    <link rel="icon" type="image/x-icon" href="<?= $this->config->item("s3_base_url");  ?>assets/favicon.png" />
    <link rel="icon" href="<?= $this->config->item("s3_base_url");  ?>assets/favicon.png" type="image/png" sizes="16x16">
    <link rel="stylesheet" href="assets/vendor/pace/pace.css">
    <script src="assets/vendor/pace/pace.min.js"></script>
    <!--vendors-->
    <link rel="stylesheet" type="text/css" href="assets/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendor/jquery-scrollbar/jquery.scrollbar.css">
    <link rel="stylesheet" href="assets/vendor/select2/css/select2.min.css">
    <link rel="stylesheet" href="assets/vendor/jquery-ui/jquery-ui.min.css">
    <link rel="stylesheet" href="assets/vendor/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="assets/vendor/timepicker/bootstrap-timepicker.min.css">
    <!-- <link href="https://fonts.googleapis.com/css?family=Hind+Vadodara:400,500,600" rel="stylesheet"> -->
    <link rel="stylesheet" href="assets/fonts/jost/jost.css">
    <link rel="stylesheet" type="text/css" href="assets/fonts/materialdesignicons/materialdesignicons.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/atmos.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/custom.css">
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .admin-sidebar {
            background-color: #006e99 !important;
            color: #fff;
        }

        .container {
            /*width: 100% !important;
                max-width: none !important;*/
        }

        .admin-sidebar .menu .menu-item.active {
            background: #1a1f33 !important;
        }

        .admin-sidebar .menu .menu-item.opened .sub-menu {
            border-top: 1px solid rgba(255, 255, 255, .07) !important;
            border-bottom: 1px solid rgba(255, 255, 255, .07) !important;
            background: #1a1f33 !important;
        }

        .text-right {
            text-align: right !important;
        }

        .text-left {
            text-align: left !important;
        }

        table {
            font-weight: 500;
        }

        .action_row_selected {
            top: 65px;
            background-color: #fff !important;
            z-index: 995;

        }

        .admin-sidebar .menu .menu-item .menu-link .menu-label {
            display: table-cell;
            vertical-align: middle;
            color: #fff;
            font-weight: bold;
        }

        .admin-sidebar .menu .menu-item>.menu-link:hover .icon-placeholder,
        .admin-sidebar .menu .menu-item>.menu-link:hover .menu-label {
            color: #fff !important;
        }

        .admin-sidebar .menu .menu-item .menu-link .menu-icon {
            position: relative;
            display: table-cell;
            width: 40px;
            height: 40px;
            margin-top: auto;
            margin-bottom: auto;
            margin-left: auto;
            text-align: center;
            vertical-align: middle;
            border-radius: .25rem;
            background: #006e99;
            color: #fff;
            font-size: 22px;
        }

        .container {
            /*width: 100% !important;
                max-width: none !important;*/
        }

        .admin-sidebar .menu .menu-item.opened .sub-menu {
            border-top: 1px solid rgba(255, 255, 255, .07) !important;
            border-bottom: 1px solid rgba(255, 255, 255, .07) !important;
            background: #1a1f33 !important;
        }

        div#load_screen {
            background: #000;
            opacity: 0.5;
            position: fixed;
            z-index: 10;
            top: 0px;
            width: 100%;
            height: 1600px;
        }

        div#load_screen>div#loading {
            color: #fff;
            width: 120px;
            height: 24px;
            margin: 300px auto;
        }

        #back2Top {
            overflow: hidden;
            z-index: 999;
            display: none;
            cursor: pointer;
            -moz-transform: rotate(270deg);
            -webkit-transform: rotate(270deg);
            -o-transform: rotate(270deg);
            -ms-transform: rotate(270deg);
            transform: rotate(270deg);
            position: fixed;
            background-color: #004080;
            color: #fff;
            text-align: center;
            text-decoration: none;
            font-size: 26px;
            bottom: 59px;
            right: 15px;
            width: 35px;
            line-height: 35px;
        }

        #back2Top:hover {
            background-color: #004080;
            color: #fff;
        }
    </style>
</head>

<body class="pace-done">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-brand">
            <p><img src="assets/company_logo/Logo.png" width="100" alt="Xpressbees"></p>
            <div class="ml-auto">
                <a href="#" class="admin-pin-sidebar btn-ghost btn btn-rounded-circle pinned"></a>
                <a href="#" class="admin-close-sidebar"></a>
            </div>
        </div>
        <div class="admin-sidebar-wrapper js-scrollbar">
            <ul class="menu">
                <li class="menu-item">
                    <a href="#" class="open-dropdown menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Dashboard
                                <span class="menu-arrow"></span>
                            </span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-view-dashboard"></i>
                        </span>
                    </a>
                    <!--submenu-->
                    <ul class="sub-menu">
                        <!-- <li class="menu-item">
                            <a href="admin" target="blank" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Admin 
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-view-dashboard"></i>
                                </span>
                            </a>
                        </li> -->
                        <?php if (in_array('franchies_dashboard', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="franchise_dashboard" target="blank" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Franchise Dashboard
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-view-dashboard"></i>
                                </span>
                            </a>
                            <!--submenu-->
                        </li>
                        <?php } ?>
                        <?php if (in_array('franchies_rsc_dashboard', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="rsc_franchise_dashboard" target="blank" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">RSC Dashboard</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-view-dashboard"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>
                        <?php if (in_array('my_contract_dashboard', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/my_contract_dashboard/all" target="blank" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">My Contract Dashboard</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-view-dashboard"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>
                    </ul>
                </li>
                <li class="menu-item">
                    <a href="#" class="open-dropdown menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Order's
                                <span class="menu-arrow"></span>
                            </span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-package-variant-closed"></i>
                        </span>
                    </a>
                    <!--submenu-->
                    <ul class="sub-menu">
                        <?php if (in_array('orders', $user_details->permissions)) { ?>
                            <!-- <li class="menu-item">
                                <a href="admin/orders/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Order's List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-package-variant-closed"></i>
                                    </span>                                    </span>

                                </a>
                                
                            </li> -->
                        <?php } ?>
                        <?php if (in_array('orders_categories', $user_details->permissions)) { ?>
                            <!-- <li class="menu-item">
                                <a href="admin/orders_categories" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Reverse Order Categories</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-note"></i>
                                    </span>
                                </a>
                                
                            </li> -->
                        <?php } ?>

                        <?php if (in_array('franchise_orders_view', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/franchies_ordres/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name"> Franchise B2C List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-package-variant-closed"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>
                        
                        <?php if (in_array('franchise_rsc_orders_view', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/franchise_rsc_orders/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">  Rsc B2C List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-package-variant-closed"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>

                        <?php if (in_array('cargo_orders_view', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/cargo_orders/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Franchise B2B List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-package-variant-closed"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>

                        <?php if (in_array('cargo_orders_view', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/fba_orders/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">FBA B2B Order</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-package-variant-closed"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>


                        <?php if (in_array('cargo_rsc_orders_view', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/cargo_rsc_orders/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name"> Rsc B2B List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-package-variant-closed"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>
                        <?php if (in_array('b2ch_orders_view', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/franchies_b2ch_ordres/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name"> Franchise B2CH List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-package-variant-closed"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>
                    </ul>
                </li>

                <li class="menu-item">
                    <a href="#" class="open-dropdown menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Shipment's
                                <span class="menu-arrow"></span>
                            </span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-truck-fast"></i>
                        </span>
                    </a>
                    <!--submenu-->
                    <ul class="sub-menu">
                        <?php if (in_array('shipments', $user_details->permissions)) { ?>
                            <!-- <li class="menu-item">
                                <a href="admin/shipping/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Shipment's List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-truck-fast"></i>
                                    </span>
                                </a>
                                <submenu>
                            </li> -->
                        <?php } ?>

                        <?php if (in_array('franchise_shipments', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/franchies_shipping/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Franchise B2C List </span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-truck-fast"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>
                        
                        <?php if (in_array('franchise_rsc_shipments', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/franchise_shipping_rsc/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name"> Rsc B2C List </span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-truck-fast"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>

                        <?php if (in_array('cargo_shipments', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/cargo_shipping/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Franchise B2B List </span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-truck-fast"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>

                        <?php if (in_array('cargo_shipments', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/fba_shipping/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">FBA B2B List </span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-truck-fast"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>

                        <?php if (in_array('cargo_rsc_shipments', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/cargo_rsc_shipping/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name"> Rsc B2B List </span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-truck-fast"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>

                        <?php if (in_array('b2ch_shipment', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/franchies_b2ch_shipping/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name"> B2CH List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-package-variant-closed"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>
                        <?php if (in_array('shipment_change_status', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/shipmentstatus/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Change Status</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-package-variant-closed"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>
                    </ul>
                </li>

                <li class="menu-item">
                    <a href="#" class="open-dropdown menu-link">
                        <span class="menu-label">
                            <span class="menu-name">User's
                                <span class="menu-arrow"></span>
                            </span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-account"></i>
                        </span>
                    </a>
                    <!--submenu-->
                    <ul class="sub-menu">
                        <?php if (in_array('users', $user_details->permissions)) { ?>
                            <!-- <li class="menu-item">
                                <a href="admin/users/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">User's List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-account"></i>
                                    </span>
                                </a>
                              
                            </li> -->
                        <?php } ?>

                        <?php if (in_array('cargo_users', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/cargo_users/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Franchise User List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-account"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>

                        <?php if (in_array('cargo_users', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/Fba_users/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">FBA User List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-account"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>

                        <?php if (in_array('Franchise_rsc_users', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/franchise_rsc_user/all" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name"> Rsc User List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-account"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>

                        <?php if (in_array('duplicate_users', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/users/duplicate" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Duplicate User List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-account"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>
                        <?php if (in_array('duplicate_blocked_users_list', $user_details->permissions)) { ?>
                            <li class="menu-item">
                                <a href="admin/users/blockedUsersList" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Duplicate Blocked Users List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-account"></i>
                                    </span>
                                </a>
                                <!--submenu-->
                            </li>
                        <?php } ?>
                    </ul>
                </li>

                <?php if (in_array('franchise', $user_details->permissions)) { ?>
                    <?php if (in_array('franchise_courier_view', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/franchise/index" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Franchisee Couriers</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                            <!--submenu-->
                        </li>
                    <?php } ?>            
                <?php } ?>
                    <?php if (in_array('edit_marketplace', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/channels/marketplace" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Franchisee Marketplace</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                            <!--submenu-->
                        </li>
                    <?php } ?>            
                
                <li class="menu-item">
                    <a href="admin/escalations" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Escalations</span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-message-text-outline"></i>
                        </span>
                    </a>
                    <!--submenu-->
                </li>
                <?php if (in_array('rsc_user_pincode', $user_details->permissions)) { ?>
                <li class="menu-item">
                    <a href="admin/users_rsc_pincode/all" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">RSC User Pincode</span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-shield-remove"></i>
                        </span>
                    </a>
                    <!--submenu-->
                </li>
                <?php } ?>
             <?php if (in_array('warehouse_list', $user_details->permissions)) { ?>
                <li class="menu-item">
                    <a href="admin/warehouse/showlist" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Pickup Warehouse</span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-message-text-outline"></i>
                        </span>
                    </a>
                    <!--submenu-->
                </li>
                <?php } ?>
                <li class="menu-item">
                    <a href="#" class="open-dropdown menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Operations
                                <span class="menu-arrow"></span>
                            </span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-onenote"></i>
                        </span>
                    </a>
                    <!--submenu-->
                    <ul class="sub-menu">
                        <li class="menu-item">
                            <a href="#" class="open-dropdown menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Exception
                                        <span class="menu-arrow"></span>
                                    </span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-onenote"></i>
                                </span>
                            </a>
                            <ul class="sub-menu">
                                <?php if (in_array('ndr', $user_details->permissions)) { ?>
                                    <!-- <li class="menu-item">
                                        <a href="admin/ndr" class="menu-link">
                                            <span class="menu-label">
                                                <span class="menu-name">Exception's List</span>
                                            </span>
                                            <span class="menu-icon">
                                                <i class="mdi mdi-shield-remove"></i>
                                            </span>
                                        </a>
                                        <submenu>
                                    </li> -->
                                <?php } ?>
                                <?php if (in_array('franchise_ndr', $user_details->permissions)) { ?>
                                    <li class="menu-item">
                                        <a href="admin/franchise_ndr" class="menu-link">
                                            <span class="menu-label">
                                                <span class="menu-name"> Franchise B2C List</span>
                                            </span>
                                            <span class="menu-icon">
                                                <i class="mdi mdi-shield-remove"></i>
                                            </span>
                                        </a>
                                        <!--submenu-->
                                    </li>
                                <?php } ?>
                                <?php if (in_array('franchise_rsc_ndr', $user_details->permissions)) { ?>
                                    <li class="menu-item">
                                        <a href="admin/franchise_rsc_ndr" class="menu-link">
                                            <span class="menu-label">
                                                <span class="menu-name"> Rsc B2C List</span>
                                            </span>
                                            <span class="menu-icon">
                                                <i class="mdi mdi-shield-remove"></i>
                                            </span>
                                        </a>
                                        <!--submenu-->
                                    </li>
                                <?php } ?>
                                <?php if (in_array('cargo_ndr', $user_details->permissions)) { ?>
                                    <li class="menu-item">
                                        <a href="admin/cargo_ndr" class="menu-link">
                                            <span class="menu-label">
                                                <span class="menu-name"> Franchise B2B List</span>
                                            </span>
                                            <span class="menu-icon">
                                                <i class="mdi mdi-shield-remove"></i>
                                            </span>
                                        </a>
                                        <!--submenu-->
                                    </li>
                                <?php } ?>
                                <?php if (in_array('fba_ndr', $user_details->permissions)) { ?>
                                     <li class="menu-item">
                                         <a href="admin/fba_ndr" class="menu-link">
                                             <span class="menu-label">
                                                 <span class="menu-name"> FBA B2B List</span>
                                             </span>
                                             <span class="menu-icon">
                                                 <i class="mdi mdi-shield-remove"></i>
                                             </span>
                                         </a>
                                         <!--submenu-->
                                     </li>
                                 <?php } ?>
                                <?php if (in_array('cargo_rsc_ndr', $user_details->permissions)) { ?>
                                    <li class="menu-item">
                                        <a href="admin/cargo_rcs_ndr" class="menu-link">
                                            <span class="menu-label">
                                                <span class="menu-name"> Rsc B2B List</span>
                                            </span>
                                            <span class="menu-icon">
                                                <i class="mdi mdi-shield-remove"></i>
                                            </span>
                                        </a>
                                        <!--submenu-->
                                    </li>
                                <?php } ?>
                                </li>
                            </ul>
                            <?php if (in_array('pickups', $user_details->permissions))
                            {
                            ?>
                            <li class="menu-item">
                                <a href="admin/pickups/v/list" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Pickups</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-bus-side"></i>
                                    </span>
                                </a>
                            </li>
                            <?php
                            }
                            ?>
                            <?php if (in_array('pincodes', $user_details->permissions))
                            {
                            ?>
                            <li class="menu-item">
                                <a href="admin/pincodes" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Pincode List</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-cash"></i>
                                    </span>
                                </a>
                            </li>
                            <?php
                            }
                            ?>
                            <?php if (in_array('zonalheads', $user_details->permissions))
                            {
                            ?>
                            <li class="menu-item">
                                <a href="admin/zonal_head" class="menu-link">
                                    <span class="menu-label">
                                        <span class="menu-name">Zonal Head Directory</span>
                                    </span>
                                    <span class="menu-icon">
                                        <i class="mdi mdi-cash"></i>
                                    </span>
                                </a>
                            </li>
                            <?php
                            }
                            ?>
                            <?php if (in_array('franchise_pincodes', $user_details->permissions))
                            {
                            ?>
                                <li class="menu-item">
                                    <a href="admin/franchise_pincodes" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">Franchise Pincode List</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-cash"></i>
                                        </span>
                                    </a>
                                </li>
                            <?php
                            }
                            ?>
                            <?php  if (in_array('cargo_pincodes', $user_details->permissions))
                            {
                            ?>
                                <li class="menu-item">
                                    <a href="admin/cargo_pincodes" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">Cargo Pincode List</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-cash"></i>
                                        </span>
                                    </a>
                                </li>
                            <?php
                            }
                            ?>
                             <?php  if (in_array('rsc_cargo_pincodes', $user_details->permissions))
                            {
                            ?>
                                <li class="menu-item">
                                    <a href="admin/rsc_cargo_pincodes" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">RSC Cargo Pincode List</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-cash"></i>
                                        </span>
                                    </a>
                                </li>
                            <?php
                            }
                            ?>
                              <?php if (in_array('b2ch_pincodes', $user_details->permissions))
                            {
                            ?>
                                <li class="menu-item">
                                    <a href="admin/b2ch_pincodes" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">B2ch Pincode List</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-cash"></i>
                                        </span>
                                    </a>
                                </li>
                            <?php
                            }
                            ?>
                            <?php if (in_array('awb_records', $user_details->permissions))
                            {
                            ?>
                                <li class="menu-item">
                                    <a href="admin/awb_records" class="menu-link">
                                        <span class="menu-label">
                                            <span class="menu-name">AWB Records</span>
                                        </span>
                                        <span class="menu-icon">
                                            <i class="mdi mdi-cash"></i>
                                        </span>
                                    </a>
                                </li>
                            <?php
                            }
                            ?>
                        </ul>
                </li>

            <li class="menu-item">
                <a href="#" class="open-dropdown menu-link">
                    <span class="menu-label">
                        <span class="menu-name">Accounts
                            <span class="menu-arrow"></span>
                        </span>
                    </span>
                    <span class="menu-icon">
                        <i class="mdi mdi-onenote"></i>
                    </span>
                </a>
                <!--submenu-->
                <ul class="sub-menu">
                    <?php if (in_array('weight', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/weight" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Weight Reconciliation</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-weight"></i>
                                </span>
                            </a>
                            <!--submenu-->
                        </li>
                    <?php } ?>

                    <?php if (in_array('billing', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/billing" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Billing</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                            <!--submenu-->
                        </li>
                    <?php } ?>
                    <?php if (in_array('credit_notes', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/credit_notes" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Credit Notes</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-credit-card-plus"></i>
                                </span>
                            </a>
                            <!--submenu-->
                        </li>
                    <?php } ?>

                    <?php if (in_array('remittance', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/remittance/reports" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Remittance</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('account_bank_details', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/bank_details/all" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Bank List</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('razorpay_details', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/razorpay_logs/all" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Razorpay Logs</span>
                                </span>
                                <span class="menu-icon">
                                     <i class="mdi mdi-note"></i>
                                </span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if (in_array('oracle_supplier_customer', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/oracle_supplier_customer/all" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Oracle Supplier & Customer</span>
                                </span>
                                <span class="menu-icon">
                                     <i class="mdi mdi-note"></i>
                                </span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </li>

            <?php if (in_array('control_tower', $user_details->permissions)) { ?>
                <li class="menu-item">
                    <a href="admin/operation" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Control Tower
                            </span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-desktop-tower"></i>
                        </span>
                    </a>
                    <!--submenu-->
                </li>
            <?php } ?>

            <li class="menu-item">
                <a href="#" class="open-dropdown menu-link">
                    <span class="menu-label">
                        <span class="menu-name">Report's
                            <span class="menu-arrow"></span>
                        </span>
                    </span>
                    <span class="menu-icon">
                        <i class="mdi mdi-package-variant-closed"></i>
                    </span>
                </a>
                <!--submenu-->
                <ul class="sub-menu">

                    <?php if (in_array('reports', $user_details->permissions)) { ?>
                        <!-- <li class="menu-item">
                            <a href="admin/reports" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Reports List</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                        </li> -->
                    <?php } ?>
                    
                    <?php if (in_array('franchise_reports', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/franchies_reports" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Franchise B2C List</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                        </li>
                    <?php } ?>

                    <?php if (in_array('franchise_rsc_reports', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/franchise_rsc_reports" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">RSC B2C List</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                        </li>
                    <?php } ?>

                    <?php if (in_array('cargo_reports', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/cargo_report" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">Franchise B2B List</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                        </li>
                    <?php } ?>

                    <?php if (in_array('cargo_rsc_reports', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/cargo_rsc_report" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">RSC B2B List</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                        </li>
                    <?php } ?>

                    <?php if (in_array('fba_reports', $user_details->permissions)) { ?>
                        <li class="menu-item">
                            <a href="admin/fba_report" class="menu-link">
                                <span class="menu-label">
                                    <span class="menu-name">FBA B2B List</span>
                                </span>
                                <span class="menu-icon">
                                    <i class="mdi mdi-cash"></i>
                                </span>
                            </a>
                        </li>
                    <?php } ?>

                    


                </ul>
            </li>



            <?php if (in_array('salesreports', $user_details->permissions)) { ?>
                <li class="menu-item">
                    <a href="admin/sales" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Sales Dashboard</span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-cash"></i>
                        </span>
                    </a>
                </li>
            <?php } ?>
            <?php if (in_array('plans_view', $user_details->permissions)) { ?>
                <!-- <li class="menu-item">
                    <a href="admin/plans" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Pricing Plans</span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-cash"></i>
                        </span>
                    </a>
                    <submenu>
                </li> -->
            <?php } ?>
            <?php if (in_array('cargo_plans_view', $user_details->permissions)) { ?>
                <li class="menu-item">
                    <a href="admin/cargo_plans" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Cargo Pricing Plans</span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-cash"></i>
                        </span>
                    </a>
                    <!--submenu-->
                </li>
            <?php } ?>

            <?php if (in_array('franchise_plans_view', $user_details->permissions)) { ?>
                <li class="menu-item">
                    <a href="admin/franchise_plans" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Franchise Pricing Plans</span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-cash"></i>
                        </span>
                    </a>
                    <!--submenu-->
                </li>
            <?php } ?>

            <?php if (in_array('b2ch_plans_view', $user_details->permissions)) { ?>
                <li class="menu-item">
                    <a href="admin/b2ch_plans" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">B2ch Pricing Plans</span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-cash"></i>
                        </span>
                    </a>
                    <!--submenu-->
                </li>
            <?php } ?>
            

            <?php if (in_array('child_pricing_plan', $user_details->permissions)) { ?>
                <li class="menu-item">
                    <a href="admin/child_plans" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Child Pricing Plan
                            </span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-twitch"></i>
                        </span>
                    </a>
                    <!--submenu-->
                </li>
            <?php } ?>

            <?php if (in_array('staff', $user_details->permissions)) { ?>
                <li class="menu-item">
                    <a href="admin/staff" class="menu-link">
                        <span class="menu-label">
                            <span class="menu-name">Admin Users</span>
                        </span>
                        <span class="menu-icon">
                            <i class="mdi mdi-cash"></i>
                        </span>
                    </a>
                    <!--submenu-->
                </li>
            <?php } ?>
            </ul>
        </div>
    </aside>
    <main class="admin-main">
        <header class="admin-header">
            <a href="#" class="sidebar-toggle" data-toggleclass="sidebar-open" data-target="body"> </a>
            <nav class=" ml-auto">
                <ul class="nav align-items-center">
                    <li class="nav-item m-r-10"> 
                        <?php
                        if($controller == 'shipping' && !empty($filter['search_for']))
                        {
                            $search_for  = $filter['search_for'];
                        }
                        else if($controller == 'shipping' && !empty($filter['search_for']))
                        {
                            $search_for  = $filter['search_for'];
                        }
                        else
                        {
                            $search_for  = 'shipment B2C';
                            $url = 'shipping/all';
                        } 
                        $search_url = base_url('admin/franchies_shipping/all');
                        $validate="global-search-awb-validate";
                        ?>
                        <form method="get" action="<?=  $search_url  ?>" id="AwbSerach">
                            <div class="input-group search-panel">
                                    <div class="input-group-prepend">
                                    <button id="btnvalue" class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span id="search_concept"><?php echo empty($search_for) ? 'Shipment' : (($search_for == 'ndr') ? strtoupper($search_for) : ucfirst(str_replace('_', ' ', $search_for))); ?></span></button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item searchByAwb" href="#shipment_(B2C)" value="franchise_B2C">Franchise (B2C)</a>
                                        <a class="dropdown-item searchByAwb" href="#franchise_(B2B)" value="franchise_B2C">Franchise (B2B)</a>
                                        <a class="dropdown-item searchByAwb" href="#rsc_(B2C)" value="rsc_B2C">RSC (B2C)</a>
                                        <a class="dropdown-item searchByAwb" href="#rsc_(B2B)" value="rsc_B2C">RSC (B2B)</a>
                                        <a class="dropdown-item searchByAwb" href="#b2ch" value="rsc_B2C">B2CH</a>                                
                                    </div>
                                </div>
                                <input type="text" class="form-control input-sm <?=$validate?>" autocomplete="off" name="filter[awb_no]" id="global-search-awb" placeholder="AWB Number(s)" required>
                                <input type="hidden" autocomplete="off" name="filter[start_date]" value="2019-01-01" placeholder="from">
                                <input type="hidden" autocomplete="off" name="filter[end_date]" value="<?php echo date('Y-m-d'); ?>" placeholder="to">
                                <input type="hidden" name="filter[search_for]" id="search_for" value="<?= $search_for ?>">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-sm btn-dark"><span class="mdi mdi-magnify" style="font-size: initial;"></span></btton>
                                </div>
                            </div>  
                        </form>
                    </li>

                
                    <li class="nav-item">
                        <a target="_blank" style="text-decoration:blink;" href="setting/pincodes" class="btn btn-sm btn-info"><i class="mdi mdi-download"></i> Download Pincode List</a>
                    </li>
                    <li class="nav-item dropdown ">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <div class="avatar avatar-sm avatar-online">
                                <span class="avatar-title rounded-circle bg-dark">N</span>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(-77px, 56px, 0px);">
                            <a class="dropdown-item" href="dash">Back To User</a>
                            <a class="dropdown-item" href="users/logout">Logout</a>
                        </div>
                    </li>
                </ul>
            </nav>
        </header>
        <?php if (!empty($success) || !empty($error)) { ?>
            <div class="container m-t-20">
                <?php if (!empty($success)) { ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $success; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php } ?>
                <?php if (!empty($error)) { ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $error; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
        <section class="admin-content">
            <div class="bg-dark m-b-30" style="margin-bottom: 0px !important;">
                <div class="container">
                    <div class="row p-b-60 p-t-60" style="padding-bottom: 60px !important;padding-top: 0px !important;">
                        <div class="col-md-12 m-auto text-white p-b-20">
                            &nbsp;
                        </div>

                    </div>
                </div>
            </div>
            <div class="container-fluid pull-up">
                <?= $maincontent; ?>
            </div>
        </section>
    </main>
    <script src="assets/vendor/jquery-ui/jquery-ui.min.js"></script>
    <script src="assets/vendor/popper/popper.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/vendor/select2/js/select2.full.min.js"></script>
    <script src="assets/vendor/jquery-scrollbar/jquery.scrollbar.min.js"></script>
    <script src="assets/vendor/listjs/listjs.min.js"></script>
    <script src="assets/vendor/moment/moment.min.js"></script>
    <script src="assets/vendor/daterangepicker/daterangepicker.js"></script>
    <script src="assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
    <script src="assets/vendor/bootstrap-notify/bootstrap-notify.min.js"></script>
    <script src="assets/js/atmos.min.js"></script>
    <script src="assets/vendor/DataTables/datatables.min.js"></script>
    <script src="assets/vendor/apexchart/apexcharts.min.js"></script>
    <script src="assets/js/admin_custom.js?v=4.17"></script>
    <script src="assets/vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="assets/js/chartjs-util.js"></script>
    <script src="assets/js/chartjs-data.js?v=1"></script>
    <script src="assets/js/loader.js"></script>
    <link href="assets/css/loader.css" rel="stylesheet">
    <script>
        $(document).ready(function()
        {
            $(".searchByAwb").on('click', function()
            {
                var url = $(this).attr("href").replace("#", "");
                $('#search_for').val(url);
                switch (url) {
                    case "shipment_(B2C)":
                        $("#AwbSerach").attr('action', '<?= base_url('admin/franchies_shipping/all') ?>');
                        break;
                    case "franchise_(B2B)":
                        $("#AwbSerach").attr('action', '<?= base_url('admin/cargo_shipping/all') ?>');
                        break;
                    case "rsc_(B2C)":
                        $("#AwbSerach").attr('action', '<?= base_url('admin/franchise_shipping_rsc/all') ?>');
                        break;
                    case "rsc_(B2B)":
                        $("#AwbSerach").attr('action', '<?= base_url('admin/cargo_rsc_shipping/all') ?>');
                        break;
                    case "b2ch":
                        $("#AwbSerach").attr('action', '<?= base_url('admin/franchies_b2ch_shipping/all') ?>');
                        break;
                    default:
                        $("#AwbSerach").attr('action', '<?= base_url('admin/franchies_shipping/all') ?>');
                }
            });
            $('.search-panel .dropdown-menu').find('a').click(function(e) {
            e.preventDefault();
            var param = $(this).attr("href").replace("#", "");
            var concept = $(this).html();
            $('.search-panel span#search_concept').html(concept);
            $('#search_for').val(param);
            });
        });
    </script>
</body>

</html>