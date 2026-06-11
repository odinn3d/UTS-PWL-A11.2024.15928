<?= $this->extend('layout_clear') ?>

<?= $this->section('main') ?>
<div class="pagetitle">
  <h1>Data Tables</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
      <li class="breadcrumb-item active">Profile</li>
    </ol>
  </nav>
</div><section class="section profile">
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-body pt-3">
          <h5 class="card-title">Profile</h5>
          
          <div class="profile-overview">
            <h5 class="card-title">Profile Information</h5>

            <div class="row mb-3">
              <div class="col-lg-3 col-md-4 label text-primary">Username</div>
              <div class="col-lg-9 col-md-8"><?= $username ?></div>
            </div>

            <div class="row mb-3">
              <div class="col-lg-3 col-md-4 label text-primary">Role</div>
              <div class="col-lg-9 col-md-8">
                <span class="badge bg-danger"><?= $role ?></span>
              </div>
            </div>

            <div class="row mb-3">
              <div class="col-lg-3 col-md-4 label text-primary">Email</div>
              <div class="col-lg-9 col-md-8 text-info"><?= $email ?></div>
            </div>

            <div class="row mb-3">
              <div class="col-lg-3 col-md-4 label text-primary">Login Time</div>
              <div class="col-lg-9 col-md-8"><?= $login_time ?></div>
            </div>

            <div class="row mb-3">
              <div class="col-lg-3 col-md-4 label text-primary">Status</div>
              <div class="col-lg-9 col-md-8">
                <span class="badge bg-success">
                  <i class="bi bi-check-circle me-1"></i> Sudah Login
                </span>
              </div>
            </div>

          </div>
        </div>
        
        <div class="card-footer text-center text-muted small">
            &copy; Copyright <strong>Toko</strong>. All Rights Reserved<br>
            Designed by <span class="text-primary">BootstrapMade</span>
        </div>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>