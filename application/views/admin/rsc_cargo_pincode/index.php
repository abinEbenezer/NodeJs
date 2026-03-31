<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header">
                <div class="row">
                    <div class="col-sm-6">
                        <h6><i class="mdi mdi-checkbox-intermediate"></i>RSC Cargo Pincodes</h6>
                    </div>
                    <div class="col-sm-6 text-right">
                    </div>
                </div>
            </div>
            <div class="card-body" style="margin-top: -15px;">
                <ul class="nav nav-tabs m-b-30">
                <?php 
                   ?>
                 <?php  ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view_page == 'list') ? 'active' : '' ?>" href="admin/rsc_cargo_pincodes/v/list"><i class="mdi mdi-map-marker"></i>RSC Pincode List</a>
                    </li>
                <?php  ?>
                    <?php if (in_array('rsc_cargo_import_pincodes', $user_details->permissions)) { ?>
                        <?php
                         ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($view_page == 'upload') ? 'active' : '' ?>" href="admin/rsc_cargo_pincodes/v/upload"><i class="mdi mdi-upload"></i> Import/Upload Pincodes</a>
                        </li>
                    <?php } ?>
                </ul>
                <?= $inner_content; ?>
            </div>
        </div>
    </div>
</div>