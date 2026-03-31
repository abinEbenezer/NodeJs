<?php
$config['admin_permissions'] = array(
    'dashboard' => array(
        'dashboard' => 'View Dashboard',
    ),
    'orders' => array(
        'orders' => 'View Orders',
        'orders_export' => 'Export Orders',
        'orders_categories' => 'Reverse Order Categories View',
    ),
    'shipments' => array(
        'shipments' => 'View Shipments',
        'cancel_shipment' => 'Cancel Shipments',
        'shipments_export' => 'Export Shipments',
        'shipment_change_status' => 'Change Shipment Status',
        'change_payment_status' => 'Change Payment Mode',
        'shipment_escalate' => 'Escalate Shipment',
        'b2ch_shipment' => 'B2ch Shipments', 
    ),
    'ndr' => array(
        'ndr' => 'View NDR',
        'ndr_export' => 'Export NDR',
    ),
    'cargo ndr' => array(
        'cargo_ndr' => 'View NDR',
        'cargo_ndr_export' => 'Export NDR',
    ),

    'cargo rsc ndr' => array(
        'cargo_rsc_ndr' => 'View NDR',
        'cargo_rsc_ndr_export' => 'Export NDR',
    ),
    'Franchise ndr' => array(
        'franchise_ndr' => 'View NDR',
        'franchise_ndr_export' => 'Export NDR',
    ),
    'Franchise rsc ndr' => array(
        'franchise_rsc_ndr' => 'View NDR',
        'franchise_rsc_ndr_export' => 'Export NDR',
    ),
    'users' => array(
        'users' => 'Users',
        'users_login' => 'Login to User Account',
        'users_verify' => 'Verify User',
        'users_export' => 'Export Users',
        'users_edit_details' => 'Modify Seller Details',
        'users_bank_details' => 'Modify Bank Details',
        'users_kyc_details' => 'Modify KYC Details',
        'users_referral_details' => 'Change Referral Settings',
        'users_remittance_cycle' => 'Update Remittance Cycle',
        'users_wallet_limit' => 'Adjust Wallet Limit',
        'users_pricing_plan' => 'Change Pricing Plan',
        'users_account_manager' => 'Assign Account Manager',
        'users_sales_manager' => 'Assign Sales Manager',
        'lead_source'       => 'Lead Source',
        'duplicate_users'   => 'Duplicate User List',
        'duplicate_users_export'=>'Export Duplicate Users',
        'users_tag' => 'User Tags',
    ),
    'weight' => array(
        'weight' => 'Weight Rec.',
        'weight_upload' => 'Weight Upload',
        'weight_upload_history' => 'Upload History',
        'weight_apply' => 'Apply Weight',
        'weight_pending' => 'View Pending Weight',
        'cargo_weight_pending' => 'View Franchise Pending Weight',
        'cargo_weight_pending_rsc' => 'View Rsc Pending Weight',
        'weight_applied' => 'View Applied Weight',
        'weight_applied_export' => 'Export Applied Weight',
        'weight_apply_pending_charges' => 'Apply Pending Weight Charges',
        'weight_revert_charges' => 'Revert Weight Charges',
        'weight_product_report' => 'Product Weight Report',
        'weight_upload_credits' => 'Credits Upload',
        'weight_view_credit_notes' => 'View Credit Notes',
    ),
    'billing' => array(
        'billing' => 'Access Billing Section',
        'billing_recharge_logs' => 'Recharge Logs',
        'billing_recharge_logs_export' => 'Recharge Logs Export',
        'billing_shipping_charges' => 'Shipping Charges',
        'billing_shipping_charges_export' => 'Shipping Charges Export',
        'billing_invoices' => 'Invoices',
        'billing_invoices_export' => 'Export Invoices',
        'billing_wallet_adjustment' => 'Wallet Adjustments',
        'billing_wallet_adjustment_bulk' => 'Wallet Adjustments Bulk Upload',
        'billing_consolidated_wallet' => 'Consolidated Wallet',
        'freight_reversal' => 'Freight Reversal',
        'security_deposit_log' => 'Security Deposit Log',
        'security_deposit_export' => 'Security Deposit Log Export',
        'security_wallet' => 'Security Wallet',
        // 'payment_gateway'=>array(
        //     'razorpay' =>'Razorpay',
        //     'payu'     => 'Payu'
        // ),
    ),
    'credit_notes' => array(
        'credit_notes' => 'Credit Notes',
        'lost_damaged_cn' => 'Lost & Damaged CN',
        'wallet_to_bank_transfer' => 'Wallet to Bank Transfer',
        'lost_damage_list' => 'Lost Damage List',
    ),
    'remittance' => array(
        'remittance' => 'View Remittance Section',
        'remittance_receipt_upload' => 'Receipt Upload',
        'remittance_receipt_history' => 'Receipt History',
        'remittance_receipt_export' => 'Receipt History Export',
        'remittance_analysis' => 'Remittance Analysis',
        'create_remittance' => 'Create Remittance',
        'remittance_history' => 'Remittance History',
        'remittance_history_export' => 'Remittance History Export',
        'remittance_history_bulkexport' => 'Remittance History Bulk Export',
        'remittance_upload_utr' => 'Remittance Upload UTR',
        'remittance_courier_expected' => 'Courier Expected Dues',
        'account_bank_details'=> 'Bank Account Details List',
        'razorpay_details'=> 'Razorpay Logs List',
        'razorpay_logs_export'=> 'Razorpay Logs Export',
        'oracle_supplier_customer' => 'Oracle  Supplier & Customer'

    ),
    'pickups' => array(
        'pickups_ecom_dashboard'=>' Ecom Dashboard',
        'pickups_franchise_dashboard'=>' Franchise Dashboard',
        'pickups_rsc_dashboard'=>' Rsc Dashboard',
        'pickups' => 'View Pickups',
        'pickups_export' => 'Export Pickups',
        'pickups_escalate' => 'Escalate Pickup',
    ),
    'pincodes' => array(
        'pincodes' => 'View Pincodes',
        'pincodes_export' => 'Export Pincodes',
        'import_pincodes' => 'Import Pincodes',
    ),
    'zonal heads' => array(
        'zonalheads' => 'View Zonal Head',
        'zonalhead_export' => 'Export Zonal Heads',
        'import_zonalhead' => 'Import Zonal Heads',
    ),
     'franchise pincodes' => array(
        'franchise_pincodes' => 'View Pincodes',
        'franchise_pincodes_export' => 'Export Pincodes',
        'franchise_import_pincodes' => 'Import Pincodes',
    ),
    'control tower' => array(
        'control_tower' => 'Control Tower',
        'stuck_shipments' => 'Stuck Shipments',
    ),
    'reports' => array(
        'reports' => 'Reports',
        'seller_report' => 'Seller Report',
        'kam_report' => 'Kam Report',
    ),

    'Franchise reports' => array(
        'franchise_reports' => ' Reports',
      ),

      'Franchise rsc reports' => array(
        'franchise_rsc_reports' => ' Reports',
      ),
    'cargo reports' => array(
        'cargo_reports' => ' Reports',
        
        
    ),
    'cargo rsc reports' => array(
        'cargo_rsc_reports' => ' Reports',
        
        
    ),

    'fba reports' => array(
        'fba_reports' => ' Reports',
    ),

    'Sales' => array(
        'salesreports' => 'Dashboard',
    ),
    'awb Records' => array(
        'awb_records' => 'AWB Dashboard',
    ),
    'pricing plans' => array(
        'plans_view' => 'View Plans Section',
        'plans_view_price' => 'View Price',
        'plans_create' => 'Create/Edit Price',
        'plans_edit_landing' => 'Edit Landing',
        'plan_users_count' => 'Plans Users Count',
    ),
    'staff' => array(
        'staff' => 'Manage Admins',

    ),
    'cargo_orders_view' => array(
        'cargo_orders_view' => 'View Cargo Orders',
        'cargo_orders_export' => 'Export Cargo Orders',
    ),

    'cargo_rsc_orders_view' => array(
        'cargo_rsc_orders_view' => 'View Cargo Rsc Orders',
        'cargo_rsc_orders_export' => 'Export Cargo Rsc Orders',
    ),
    'franchise_orders_view' => array(
        'franchise_orders_view' => 'View Franchise Orders',
        'franchise_orders_export' => 'Export Franchise Orders',
    ),
    'franchise_rsc_orders_view' => array(
        'franchise_rsc_orders_view' => 'View Franchise Rsc Orders',
        'franchise_rsc_orders_export' => 'Export Franchise Rsc Orders',
    ),
    'cargo_shipments' => array(
        'cargo_shipments' => 'View Shipments',
        'cargo_cancel_shipment' => 'Cancel Shipments',
        'cargo_shipments_export' => 'Export Shipments',
        'cargo_shipment_escalate' => 'Escalate Shipment',
    ),
    'cargo_rsc_shipments' => array(
        'cargo_rsc_shipments' => 'View Shipments',
        'cargo_rsc_cancel_shipment' => 'Cancel Shipments',
        'cargo_rsc_shipments_export' => 'Export Shipments',
        'cargo_rsc_shipment_escalate' => 'Escalate Shipment',
    ),
    'franchise_shipments' => array(
        'franchise_shipments' => 'View Shipments',
        'franchise_cancel_shipment' => 'Cancel Shipments',
        'franchise_shipments_export' => 'Export Shipments',
        'franchise_shipments_escalate' => 'Escalate Shipment',
    ),
    'franchise_rsc_shipments' => array(
        'franchise_rsc_shipments' => 'View Shipments',
        'franchise_rsc_cancel_shipment' => 'Cancel Shipments',
        'franchise_rsc_shipments_export' => 'Export Shipments',
        'franchise_rsc_shipments_escalate' => 'Escalate Shipment',
    ),
    'cargo_users' => array(
        'cargo_users' => 'Cargo Users',
        'cargo_users_login' => 'Login to Cargo User Account',
        'cargo_users_verify' => 'Verify Cargo User',
        'cargo_users_export' => 'Export Cargo Users',
        'cargo_users_edit_details' => 'Modify Seller Details',
        'cargo_users_bank_details' => 'Modify Bank Details',
        'cargo_users_kyc_details' => 'Modify KYC Details',
        'cargo_users_referral_details' => 'Change Referral Settings',
        'cargo_users_remittance_cycle' => 'Update Remittance Cycle',
        'cargo_users_wallet_limit' => 'Adjust Wallet Limit',
        'cargo_users_pricing_plan' => 'Change Cargo Pricing Plan',
        'cargo_users_account_manager' => 'Assign Account Manager',
        'cargo_users_zonal' => 'Zonal Manager',
        'cargo_users_sales_manager' => 'Assign Sales Manager',
        'cargo_lead_source'       => 'Lead Source',
        'cargo_minimum_revenue_guarantee' => 'Minimum Revenue Guarantee',
        'convert_to_franchise' => 'Convert To Franchise',
        'users_edit_franchise' => 'User Edit Franchise',
        'cargo_users_franchise_address' => 'User Edit Franchise Address',
        'international_login_access' => 'International Login Access',
        'drop_off_user' => 'Drop Off user',
        'fba_ndr' => 'FBA NDR',
    ),

    'Franchise_rsc_users' => array(
        'Franchise_rsc_users' => 'Franchise Rsc Users',
        'Franchise_rsc_users_login' => 'Login to Franchise Rsc User Account',
        'Franchise_rsc_users_verify' => 'Verify Franchise Rsc User',
        'Franchise_rsc_users_export' => 'Export Franchise Rsc Users',
        'Franchise_rsc_users_edit_details' => 'Modify Seller Details',
        'Franchise_rsc_users_bank_details' => 'Modify Bank Details',
        'Franchise_rsc_users_kyc_details' => 'Modify KYC Details',
        'Franchise_rsc_users_referral_details' => 'Change Referral Settings',
        'Franchise_rsc_users_remittance_cycle' => 'Update Remittance Cycle',
        'Franchise_rsc_users_wallet_limit' => 'Adjust Wallet Limit',
        'Franchise_rsc_users_pricing_plan' => 'Change Franchise Rsc Pricing Plan',
        'Franchise_rsc_users_account_manager' => 'Assign Account Manager',
        'Franchise_rsc_users_sales_manager' => 'Assign Sales Manager',
        'Franchise_rsc_lead_source'       => 'Lead Source',
        'Franchise_rsc_minimum_revenue_guarantee' => 'Minimum Revenue Guarantee',
        'Franchise_rsc_convert_to_franchise' => 'Convert To Franchise',
        'Franchise_rsc_users_edit_franchise' => 'User Edit Franchise',
        'Franchise_rsc_users_franchise_address' => 'User Edit Franchise Rsc Address',
    ),
    'cargo_pincodes' => array(
        'cargo_pincodes' => 'View Cargo Pincodes',
        'cargo_pincodes_export' => 'Export Cargo Pincodes',
        'cargo_import_pincodes' => 'Import Cargo Pincodes',
    ),
    'rsc_users' => array(
        'rsc_users' => 'View RSC Users',
        'rsc_user_pincode' => 'RSC Users Pincode',
        'rsc_cargo_pincodes' => 'View RSC Cargo Pincodes',
        'rsc_cargo_pincodes_export' => 'RSC Export Cargo Pincodes',
        'rsc_cargo_import_pincodes' => 'RSC Import Cargo Pincodes',
        'rsc_pincodes_export' => 'Export Pincodes',
        'rsc_import_pincodes' => 'Import Pincodes',
    ),
    'duplicate_blocked_users_list' => array(
        // 'approve_users' => 'Approve Users',
        // 'reject_users' => 'Reject Users',
       // 'export_finance_users' => 'Export Finance Users',
        'duplicate_blocked_users_list' => 'Duplicate Blocked Users List',
        //'blocked_users_list' => 'Blocked Users List',
    ),
    'cargo_plans_view' => array(
        'cargo_plans_view' => 'View Plans Section',
        'cargo_plans_view_price' => 'View Price',
        'cargo_plans_create' => 'Create/Edit Price',
        'cargo_plans_edit_landing' => 'Edit Landing',
        'cargo_plan_users_count' => 'Plans Users Count',
        'cargotariff' => 'Cargo Tariff Rate List',
        'cargo_plans_import_landing' => 'Import Landing Price',
    ),
    'franchise' => array(
        'franchise' => 'Franchise Module',
        'franchise_courier_view' => 'View Franchise Courier',
        'franchise_courier_create' => 'Create/Edit Franchise Courier',
        /*'franchise_pincode_import' => 'Import Franchise Pincode',*/
        'franchise_awb_import' => 'Import Franchise AWBs',
    ),
    'franchies_dashboard' => array(
        'franchies_dashboard' => 'View Franchies Dashboard',
    ),
    'franchies_rsc_dashboard' => array(
        'franchies_rsc_dashboard' => 'View Franchies Dashboard',
    ),
    
    'franchies_fba_dashboard' => array(
        'franchies_fba_dashboard' => 'View FBA Franchies Dashboard',
    ),

    'my_contract_dashboard' => array(
        'my_contract_dashboard' => 'My Contract Dashboard',
        'my_contract_send_mail' => 'My Contract Singing Mail',
        'my_contract_export'    => 'My Contract Export',
    ),

    'cargo_xb_empcode' => array(
        'cargo_xb_employee_code' => 'Set Xpressbees Employee code',
    ),
    'franchies_rsc_xb_empcode' => array(
        'res_xb_employee_code' => 'Set Xpressbees Employee code',
    ),

    'franchise_plans_view' => array(
        'franchise_plans_view' => 'View Plans Section',
        'franchise_plans_view_price' => 'View Price',
        'franchise_plans_create' => 'Create/Edit Price',
        'franchise_tariff' => 'Franchise Tariff Rate List',
        'franchise_plans_import_landing' => 'Import Landing Price',
        'franchise_users_pricing_plan' => 'Change Franchise Pricing Plan',
        'franchise_plan_users_count' => 'Franchise Plans Users Count',
    ),
    
    'billing_block_status' => array(
        'billing_block_status_tat' => 'Set Billing Block Status',
        'billing_block_cl_status' => 'Set Credit Limit Status',
    ),

    'generate_awb_number' => array(
        'manual_generate_awb_number' => 'Generated B2c Awb Number',
        'manual_generate_b2ch_awb_number' => 'Generated B2ch Awb Number',
    ),

    'child_pricing_plan' => array(
        'child_pricing_plan' => 'Child Pricing Plan',
        'child_consignor_listing'  => 'Consignor Listing',
        "child_plan_count" => "Plan Users Count",
    ),
    'escalations'=> array(
        'allocate_agent'=>'Allocate Agent',
    ),
    'b2c_heavy'=> array(
        'b2c_heavy'=>'B2C Heavy',
    ),

    'b2ch_plans_view' => array(
        'b2ch_plans_view' => 'View Plans Section',
        'b2ch_plans_view_price' => 'View Price',
        'b2ch_plans_create' => 'Create/Edit Price',
        'b2ch_tariff' => 'B2ch Tariff Rate List',
        'b2ch_plans_import_landing' => 'Import Landing Price',
        'b2ch_users_pricing_plan' => 'Change B2ch Pricing Plan',
        'b2ch_plan_users_count' => 'B2ch Plans Users Count',
    ),
    'b2ch pincodes' => array(
        'b2ch_pincodes' => 'View Pincodes',
        'b2ch_pincodes_export' => 'Export Pincodes',
        'b2ch_import_pincodes' => 'Import Pincodes',
    ),
    'b2ch_orders_view' => array(
        'b2ch_orders_view' => 'View B2ch Orders',
        'b2ch_orders_export' => 'Export B2ch Orders',
    ),
    
    'generate_cargo_awb_number' => array(
        'manual_generate_cargo_awb_number' => 'Generated Awb Number',
        'delete_AWB' => 'Delete Awb Number',
    ),
    'franchise_marketplace' => array(
        'edit_marketplace' => 'Franchisee Marketplace',
    ),
    'escaltion_agent_access' => array(
        'allocate_agent' => 'Permission to Allocate Agent',

    ),
    'warehouse' => array(
        'warehouse_list' => 'View warehouse list',
        'warehouse_export' => 'Export Warehouse list')

);