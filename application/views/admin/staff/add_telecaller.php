<div class="row m-t-15">
    <div class="col-sm-12">
        <form action="<?= current_url(); ?>" method="post" class="needs-validation" onsubmit="return confirm('Do you really want to make it telecaller?')">
            <div class="row">
                <div class="col-sm-4 ">
                    <h5 class="text-left p-b-10 fw-400">Add Telecaller</h5>

                    <div class="form-group  col-md-12">
                        <label>Choose user for admin access</label>
                        <select required name="user_id" class="form-control js-select2">
                            <option value="">Select User</option>
                            <?php
                            foreach ($users as $user) {
                            ?>
                                <option value="<?= $user->id; ?>"><?= $user->id . ' - ' . ucwords($user->fname . ' ' . $user->lname) . ' (' . $user->email . ')'; ?></option>
                            <?php
                            }
                            ?>
                        </select>

                    </div>
                    <div class="form-row">
                        <div class="form-group text-right  col-md-12">
                            <button type="submit" class="btn btn-primary btn-md">Make Telecaller</button>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>