Hi <?= ucwords($user->company_name) ?>,<br />
<br />
<?php
// $invoice_no='BLS/MH/WF/';

if($invoice->is_franchise =='yes' && $invoice->is_rsc =='no'){
    $invoice_no='BLS/MH/WF/';
}else if($invoice->is_franchise =='yes' && $invoice->is_rsc =='yes'){
    $invoice_no='BLS/MH/WR/';
}
// if($invoice->order_data=='ecom'){
//     $invoice_no='BLS/MH/WE/';
// }
// else if($invoice->order_data=='cargo'){
//     $invoice_no='BLS/MH/WC/';
// }else{
//     $invoice_no='BLS/MH/WE/';
// }
?>
Please find attached the Invoice No.  <?= $invoice_no.$invoice->id ?></br />
<br /><br />
In case of any discrepancies kindly get back within 6 working days from receipt of this email.<br /> Request you to clear the payment before the due date of <?= date('M d, Y', strtotime("+6 days", $invoice->created)) ?> (Ignore if already paid) <br /><br />
Thanks & Regards<br />
Xpressbees