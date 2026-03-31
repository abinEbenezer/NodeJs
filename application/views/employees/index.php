<div class="row">
    <div class="col-lg-12">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-account-multiple"></i> Employees
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <button type="button" class="btn btn default btn-sm "  data-toggle="modal"
                                data-target=".create_new_employee"> <i class="mdi mdi-plus"></i>Add New Employee</button>
                    </div>

                </div>
            </div>
            <div class="card-body">

                <div class="row">
                    <div class="col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-hover table-sm">
                                <thead>
                                    <tr>

                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Permission</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($employees)) {
                                        foreach ($employees as $employee) {
                                            ?>
                                            <tr>
                                                <td><?= ucwords($employee->fname); ?></td>
                                                <td><?= $employee->email; ?></td>
                                                <td><?= ucwords($employee->permissions); ?></td>
                                                <td><button data-employee-id="<?= $employee->id; ?>" class="btn btn-sm btn-outline-info edit-employee-button"><i class="mdi mdi-pencil"></i> Edit</button></td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="4" class="text-center">No Records Found</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


<div class="modal fade create_new_employee"  tabindex="-1" role="dialog"
     aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content" id="fulfillment_info">
            <form method="post" class="create_new_employee_form" id="create_new_employee_form" >
                <?php include VIEWPATH . 'employees/add_new_form.php'; ?>
            </form>
        </div>
    </div>
</div>
