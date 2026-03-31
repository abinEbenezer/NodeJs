<div class="row">
    <div class="col-sm-12">
        <div class="table-responsive" style="margin-top: 20px;">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>Invoice No. #</th>
                        <th>Invoice State</th>
                        <th>Invoice Type</th>
                        <th>Invoice Date</th>
                        <th>Invoice Period</th>
                        <th>Invoice Amount</th>
                        <th>Action</th>
                        <?php if(isset($invoices[0]->wallet_limit) && $invoices[0]->wallet_limit != '0'){ ?>
                            <th>To Pay</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                //   echo "url--".  $this->uri->segment('4');
                        $getUrl = ($this->uri->segment('4')) ? $this->uri->segment('4') :'pagination';
                    // pr($invoices,1);
                    if (!empty($invoices)) {
                        foreach ($invoices as $i=>$invoice) {

                            if (!empty($invoice->invoice_no)) {
                                $invoice_no = $invoice->invoice_no;
                            } else {
                                if (strtotime($this->config->item("invice_fr_date")) < $invoice->created) {

                                    if ($invoice->is_franchise == 'yes' && $invoice->is_rsc == 'no') {
                                        $invoice_no = 'BLS/M/WF/'.sprintf('%03d', $invoice->id);
                                    } else if ($invoice->is_franchise == 'yes' && $invoice->is_rsc == 'yes') {
                                        $invoice_no = 'BLS/M/WR/'.sprintf('%03d', $invoice->id);
                                    } else {
                                        $invoice_no = 'BLS/MH/WE/'.sprintf('%03d', $invoice->id);
                                    }
                                } else {
                                    $invoice_no = 'BLS/MH/WE/'.sprintf('%03d', $invoice->id);
                                }
                            }
                           
                            ?>
                            <tr>
                                <td><?= $invoice_no; ?></td>
                                <td>
                                    <?= ucfirst(strtolower($invoice->state)); ?>
                                </td>
                                <td>
                                    <?= ucfirst(strtolower($invoice->order_data)); ?>
                                </td>
                                <td><?= date('Y-m-d', $invoice->created); ?></td>
                                <td><?= ucwords($invoice->month); ?></td>
                                <td>&#8377;<?= $invoice->total_amount; ?></td>
                                <td>

                                <a target="_blank" href="<?= $this->config->item("s3_base_url");  ?>assets/invoices/invoice/<?= $invoice->csv_file; ?>" class="btn btn-sm btn-outline-primary"><i class="mdi mdi-file-excel"></i></a>
                                    <a target="_blank" href="<?= $this->config->item("s3_base_url");  ?>assets/invoices/invoice/<?= $invoice->pdf_file; ?>" class="btn btn-sm btn-outline-danger"><i class="mdi mdi-file-pdf"></i></a>

                                    <!-- <a target="_blank" href="assets/invoice/<?= $invoice->csv_file; ?>" class="btn btn-sm btn-outline-primary"><i class="mdi mdi-file-excel"></i></a>
                                    <a target="_blank" href="assets/invoice/<?= $invoice->pdf_file; ?>" class="btn btn-sm btn-outline-danger"><i class="mdi mdi-file-pdf"></i></a> -->
                                
                                </td>
                                <!-- <td>  -->
                                    <?php
                                    // if(isset($invoices[0]->wallet_limit) && $invoice->wallet_limit != '0'){
                                    
                                    //         if($invoice->invoice_total_amount > $invoice->recharge_total_amount){
                                    //                 $remaingAmount = $invoice->invoice_total_amount - $invoice->recharge_total_amount;

                                            ?>
                                            <!-- <button class="btn btn-sm btn-success set_recharge_amount" style="background:#12263f!important;border: 1px solid #12263f!important;" data-toggle="modal" data-target=".recharge_wallet_form" data-amount=" <?php //echo round($remaingAmount,2); ?>">₹ <?php //echo round($remaingAmount,2); ?></button> -->
                                            <?php //}else{ ?>
                                                <!-- <button class="btn btn-sm btn-success" style="background:#12263f!important;border: 1px solid #12263f!important;" disabled="disabled">Paid</button> -->
                                            <?php //} 
                                       // } ?>
                                <!-- </td> -->

                                <td> 
                                    <?php
                                    if(isset($invoices[0]->wallet_balance) && $invoice->wallet_balance < '0'){
                                    
                                            if($i == 0){
                                                $topay_amount = abs($invoice->wallet_balance) - $invoice->recharge_total_amount;
                                                $total_amount = $invoice->total_amount;
                                            }else{
                                                $topay_amount = (round($topay_amount, 2) - round($invoices[$i-1]->total_amount, 2));
                                            }?>

                                            <?php if($topay_amount > 0 && ($getUrl =='pagination')){?>
                                                    <button class="btn btn-sm btn-success set_recharge_amount" style="background:#12263f!important;border: 1px solid #12263f!important;" data-toggle="modal" data-target=".recharge_wallet_form" data-amount=" <?php echo round($topay_amount,2); ?>">₹ <?php echo round($topay_amount,2); ?></button>
                                               <?php  }else{?>
                                                <button class="btn btn-sm btn-success" style="background:#12263f!important;border: 1px solid #12263f!important;" disabled="disabled">Paid</button>
                                             <?php  }
                                                ?>
                                           
										<?php } ?>
                                    
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="8" class="text-center">No records found</td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="row">

    <div class="col-sm-12 col-md-6">
        <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
    </div>
    <div class="col-sm-12 col-md-6">
        <ul class="pagination" style="float: right;">
            <?php if (isset($pagination)) { ?>
                <?php echo $pagination ?>
            <?php } ?>
        </ul>

    </div>
</div>
