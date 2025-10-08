

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

                    <div class="row">
                        <div class="col-lg-6">
                            <?= $this->session->flashdata('message'); ?>
                        </div>
                    </div>
                    <div class="card mt-2 col-lg-2" >
                        <img class="card-img-top" src="<?= base_url('assets/img/profile/') . $user['image'] ?>" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-title"><?= $user['name'] ?></h5>
                            <p class="card-text"><?= $user['email'] ?></p>
                            <span href="#" class="badge badge-success">Member since <?= date('d F Y', $user['date_created']) ?></span>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

           