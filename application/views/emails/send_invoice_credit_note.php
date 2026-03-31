Hi <?= ucwords($user->company_name) ?>,<br />
<br />
<?php

    if (strtotime($this->config->item("invice_fr_date")) < $invoice->created) { 
        if($invoice->is_franchise =='yes' && $invoice->is_rsc =='no'){
        
            $invoice_no ='BB/M/FCN/';
        }else if($invoice->is_franchise =='yes' && $invoice->is_rsc =='yes'){
            $invoice_no ='BB/M/RCN/';
        }else{
            $invoice_no='BB/MH/WCN/';
        }
    }else{
        $invoice_no='BB/MH/WCN/';
    }

//  if($invoice->order_type=='ecom'){
//     $invoice_no='BLS/MH/WE/CN/';
// }
// else if($invoice->order_type=='cargo'){
//     $invoice_no='BLS/MH/WC/CN/';
// }else{
//     $invoice_no='BLS/MH/WE/CN/';
// }

?>
Please find attached the Credit Note No. <?= $invoice_no.$invoice->id ?></br />
<br /><br />
In case of any discrepancies kindly get back within 6 working days from receipt of this email. <br /><br />
Thanks & Regards<br />
BusyBees Logistics Solutions Pvt. Ltd.