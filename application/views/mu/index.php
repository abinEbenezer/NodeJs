<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row m-b-10">
                        <div class="col-md-6 my-auto">
                            <h4 class="m-0">Sub Accounts</h4>
                        </div>
                        <div class="col-md-6 text-right my-auto">
                            <a href="mu/create_user" class="btn btn-info btn-sm"><i class="mdi mdi-plus"></i> Create New User</a>
                        </div>
                    </div>
                    <div class="row ">
                        <div class="col-md-12">

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="">
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">User</th>
                                            <th scope="col">Created On</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($users)) {
                                            foreach ($users as $user) { ?>
                                                <tr>
                                                    <td>
                                                        <?= $user->id; ?>
                                                    </td>
                                                    <td class="align-left">
                                                        <?= $user->company_name; ?> (<?= $user->fname . ' ' . $user->lname; ?>)<br />
                                                    </td>
                                                    <td class="align-center">
                                                        <?= date('M d, Y', strtotime($user->created)) ?>
                                                    </td>

                                                    <td class="align-middle">
                                                        <div class="input-group ">
                                                            <div class="input-group-prepend">
                                                                <a href="mu#" class="btn btn-white">Action</a>
                                                                <button type="button" class="btn btn-white dropdown-toggle dropdown-toggle-split rounded-right" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <span class="sr-only">Toggle Dropdown</span>
                                                                </button>
                                                                <div class="dropdown-menu dropdown-menu-right">
                                                                    <a class="dropdown-item" href="mu/create_user/<?= $user->id; ?>">Edit</a>
                                                                    <a class="dropdown-item" href="#">Pricing</a>

                                                                </div>
                                                            </div>

                                                        </div>
                                                    </td>
                                                </tr>
                                        <?php }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row">

                                <div class="col-sm-12 col-md-6">
                                    <div class="dataTables_info" id="example-multi_info" role="status" aria-live="polite">Showing <?= $offset + 1; ?> to <?= $offset + $limit; ?> of <?= $total_records; ?> entries</div>
                                </div>
                                <div class="col-sm-12 col-md-6">
                                    <ul class="pagination" style="float: right;
                            margin-right: 0px;">
                                        <?php if (isset($pagination)) { ?>
                                            <?php echo $pagination ?>
                                        <?php } ?>
                                    </ul>

                                </div>
                            </div>
                        </div>


                    </div>


                </div>
            </div>
        </div>
    </div>
</div>