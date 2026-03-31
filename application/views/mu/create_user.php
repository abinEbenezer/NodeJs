<div class="row">

    <div class="col-lg-6">
        <div class="card m-b-30">
            <div class="card-header border-bottom">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 class="m-b-0">
                            <i class="mdi mdi-settings"></i> Sub Accounts
                        </h4>
                    </div>
                    <div class="col-md-6 text-right">
                        <div class="col-sm-12">
                            <a class="text-info" href="mu">Back to Users</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body ">
                <form method="post" action="<?= current_url(); ?>">
                    <div class="form-group">
                        <label>Company Name</label>
                        <input type="text" required class="form-control" name="company_name" placeholder="Company Name" value="<?= set_value('company_name', !empty($user->company_name) ? $user->company_name : ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" required class="form-control" name="fname" placeholder="First Name" value="<?= set_value('fname', !empty($user->fname) ? $user->fname : ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" required class="form-control" name="lname" placeholder="Last Name" value="<?= set_value('lname', !empty($user->lname) ? $user->lname : ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" required class="form-control" name="email" placeholder="Email" value="<?= set_value('email', !empty($user->email) ? $user->email : ''); ?>" />
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" required class="form-control" name="phone" placeholder="Phone" value="<?= set_value('phone', !empty($user->phone) ? $user->phone : ''); ?>" />
                    </div>

                    <div class="form-group">
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>