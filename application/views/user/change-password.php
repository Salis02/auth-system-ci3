<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="row">
        <div class="col-lg">

            <?= $this->session->flashdata('message') ?>
            
            <form action="<?= base_url('user/changepassword') ?>" method="post">
                <div class="form-group row">
                    <label for="current_password" class="col-sm-2 col-form-label">Old Password</label>
                    <div class="col-sm-10">
                        <input type="password" class="form-control" id="current_password" name="current_password">
                        <?= form_error('current_password', '<small class="text-danger">', '</small>') ?: '<small>Make sure you remember your current password!</small>' ?>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="new_password1" class="col-sm-2 col-form-label">New Password</label>
                    <div class="col-sm-10">
                        <input type="password" class="form-control" id="new_password1" name="new_password1">
                        <?= form_error('new_password1', '<small class="text-danger">', '</small>') ?: '<small>Enter your new password!</small>' ?>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="new_password2" class="col-sm-2 col-form-label">Repeat your password</label>
                    <div class="col-sm-10">
                        <input type="password" class="form-control" id="new_password2" name="new_password2">
                        <?= form_error('new_password2', '<small class="text-danger">', '</small>') ?: '<small>Make sure you remember your new password!</small>' ?>
                    </div>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        Change Password
                    </button>
                </div>
            </form>
        </div>
    </div>


</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->