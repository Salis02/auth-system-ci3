<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="row">

        <?php if (validation_errors()): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= validation_errors(); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        
        <div class="col-lg">
            <?= $this->session->flashdata('message') ?>
            <a href="" class="mb-3 btn btn-primary" data-toggle="modal" data-target="#newSubMenuModal">
                <i class="fas fa-plus-square"></i>
                Add New Sub Menu
            </a>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Title</th>
                        <th scope="col">Menu</th>
                        <th scope="col">URL</th>
                        <th scope="col">Icon</th>
                        <th scope="col">Status</th>
                        <th scope="col">Handle</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($subMenu as $sm) : ?>
                        <tr>
                            <th scope="row"><?= $i++ ?></th>
                            <td><?= $sm['title'] ?></td>
                            <td><?= $sm['menu'] ?></td>
                            <td><?= $sm['url'] ?></td>
                            <td><?= $sm['icon'] ?></td>
                            <td><?= $sm['is_active'] ?></td>
                            <td class="m-2">
                                <a href="" class="btn btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="" class="btn btn-danger">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

<!-- Modal -->
<div class="modal fade" id="newSubMenuModal" tabindex="-1" role="dialog" aria-labelledby="newSubMenuModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newSubMenuModalLabel">Add New Sub Menu</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('menu/submenu') ?>" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" class="form-control" id="title" name="title" aria-describedby="menuHelp" placeholder="Input New Sub Menu">
                        <small id="menuHelp" class="form-text text-muted">The new sub menu will be displayed in <b>Sub Menu Management</b></small>
                    </div>
                    <div class="form-group">
                        <select name="menu_id" id="menu_id" class="form-control">
                            <option value="">--Choose Menu--</option>
                            <?php foreach ($menu as $m): ?>
                                <option value="<?= $m['id'] ?>"><?= $m['menu'] ?></option>

                            <?php endforeach; ?>
                        </select>
                        <small id="subMenuHelp" class="form-text text-muted">Choose which menu to be considered</small>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" id="url" name="url" aria-describedby="menuHelp" placeholder="Input URL Menu">
                        <small id="menuHelp" class="form-text text-muted">URL is a reference to a resource that specifies its location on a computer network</small>
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" id="icon" name="icon" aria-describedby="menuHelp" placeholder="Input Icon Menu">
                        <small id="menuHelp" class="form-text text-muted">Icon used to visualization your sub menu</small>
                    </div>
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" name="is_active" id="is_active" checked>
                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                        </div>
                        <small id="menuHelp" class="form-text text-muted">Is your sub menu want to be activated?</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>