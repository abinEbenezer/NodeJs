<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6><i class="mdi mdi-checkbox-intermediate"></i> Zonal Head</h6>
                    </div>
                    <div class="col-sm-6 text-right">

                    </div>
                </div>
            </div>
            <div class="card-body" style="margin-top: -15px;">
                <ul class="nav nav-tabs m-b-30">
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'list') ? 'active' : '' ?>" href="admin/zonal_head/v/list"><i class="mdi mdi-amazon-clouddrive"></i> Zonal head List</a>
                    </li>
                    <?php if (in_array('import_pincodes', $user_details->permissions)) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'upload') ? 'active' : '' ?>" href="admin/zonal_head/v/upload"><i class="mdi mdi-upload"></i> Import/Upload Zonal Head</a>
                        </li>
                    <?php } ?>


                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>