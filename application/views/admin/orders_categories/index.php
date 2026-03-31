<style>

</style>
<div class="row">
    <div class="col-md-6">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-12">
                        <h6 class="m-b-0"><i class="mdi mdi-checkbox-intermediate"></i> Add New Categories Details</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-sm-6">
                        <form method="post" class="add_orders_categories">
                        <label>Categories Name</label>
                        <input type="text"  class="form-control" name="catname" value=""/>
                    </div>
                    <!-- <div class="form-group col-sm-6">
                        <label>Status</label>
                        
                    </div> -->
                    <div class="row">
                    <div class="form-group col-sm-6">
                    <label></label>
                    <br>
                    <button style="position:relative; margin-top : 7px;" type="submit" name="submit" class="btn btn-primary">Save</button>
</div>    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6 class="m-b-0"><i class="mdi mdi-checkbox-intermediate"></i> Categories List</h6>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Edit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($categories)) {
                                foreach ($categories as $cat) {
                            ?>
                                    <tr>
                                        <td>
                                            <?php static $i=1;echo $i++; ?>
                                        </td>
                                        <td><?= $cat->categories_name; ?></td>
                                        <td onclick="return order_categories_status('<?= $cat->id; ?>','<?= $cat->status; ?>')"><?= ($cat->status == '0') ? '<span style="padding:5px;color:#fff;background:#0d1c2f;border-radius: 5px;">Enabled</span>' : '<span style="padding:5px;color:#fff;background:#8b0001;border-radius: 5px;">Disabled</span>';?></td>
                                        <td>
                                        <button type="button" class="btn btn-outline-primary shipnowbtn btn-sm" data-toggle="modal" data-target="#exampleModalCenteredit" onclick="return editankid('<?= $cat->id; ?>','<?= $cat->categories_name; ?>')">Edit</button>
                                        <!-- <button type="button" class="btn btn-outline-danger btn-sm " onclick="delete_order_categories('<?= $cat->id; ?>')">Delete</button> -->
                                        </td> 
                                    </tr>
                                <?php
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="11" class="text-center">No Records found</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!--add bank popup start-->
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Add Bank Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" class="all_bank_details">
                    <?php include VIEWPATH . 'admin/bank_details/form_pages/add_bank_form.php'; ?>
                </form>
            </div>
        </div>
    </div>
    <!--add bank popup stop-->
    <!--edit bank popup start-->

    <div class="modal fade" id="exampleModalCenteredit" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Edit Orders Categories</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" class="edit_orders_categories">
                    <?php include VIEWPATH . 'admin/orders_categories/edit_order_categories.php'; ?>
                </form>
            </div>
        </div>
    </div>

    <!--add bank popup0 stop-->

    <a id="back2Top" title="Back to top" href="#">&#10148;</a>
</div>
<script type="text/javascript">
function editankid(bankid,paymentidentifier)
{
 
    $('#getibankid').val(bankid);
    $('#getpaymentidentifierbyids').val(paymentidentifier);
    
    
}



    <?php unset($_GET['perPage']); ?>

    function per_page_records(per_page = false) {
        var page_url = '<?= base_url('admin/bank_details/all') . '?' . http_build_query($_GET) . '&perPage=' ?>' + per_page;
        window.location.href = page_url;
    }

    $(window).scroll(function() {
        var height = $(window).scrollTop();
        if (height > 100) {
            $('#back2Top').fadeIn();
        } else {
            $('#back2Top').fadeOut();
        }
    });
    $(document).ready(function() {
        $("#back2Top").click(function(event) {
            event.preventDefault();
            $("html, body").animate({
                scrollTop: 0
            }, "slow");
            return false;
        });
    });
</script>