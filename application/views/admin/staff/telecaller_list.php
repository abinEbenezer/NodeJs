
<div class="row m-t-15">
    <div class="col-sm-12">
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($admin_users)) {
                        $i = 1;
                        foreach ($admin_users as $user) {
                    ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= ucwords($user->fname . ' ' . $user->lname); ?></td>
                                <td><?= $user->email; ?></td>
                                
                                <td>
                                    <button class="btn btn-sm btn-info dropdown-toggle" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>

                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">

                                        <a href="admin/staff/v/telecaller_rules/<?= $user->id; ?>" class="dropdown-item">Edit</a>
                                        <a href="admin/staff/removeTelecaller/<?= $user->id; ?>" onclick="return confirm('Are you sure?')" class="dropdown-item">Remove</a>

                                    </div>
                                </td>

                            </tr>
                    <?php
                            $i++;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>