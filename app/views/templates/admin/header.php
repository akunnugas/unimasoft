<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?= $data['judul']; ?></title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="<?= BASEURL; ?>/vendors/feather/feather.css">
  <link rel="stylesheet" href="<?= BASEURL; ?>/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="<?= BASEURL; ?>/vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="<?= BASEURL; ?>/vendors/typicons/typicons.css">
  <link rel="stylesheet" href="<?= BASEURL; ?>/vendors/simple-line-icons/css/simple-line-icons.css">
  <link rel="stylesheet" href="<?= BASEURL; ?>/vendors/css/vendor.bundle.base.css">
  <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
  <link rel="stylesheet" href="<?= BASEURL; ?>/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="<?= BASEURL; ?>/js/select.dataTables.min.css">
  <!-- inject:css -->
  <link rel="stylesheet" href="<?= BASEURL; ?>/css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="<?= BASEURL; ?>/img/LOGO UNIMASOFT-new.png" />
</head>

<body>
  <div class="container-scroller">

    <!-- navbar -->
    <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
        <div class="me-3">
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
            <span class="icon-menu"></span>
          </button>
        </div>
        <div>
          <a class="navbar-brand brand-logo" href="<?= BASEURL; ?>/">
            <img src="<?= BASEURL; ?>/img/LOGO UNIMASOFT.png" alt="logo" />
          </a>
          <a class="navbar-brand brand-logo-mini" href="<?= BASEURL; ?>/">
            <img src="<?= BASEURL; ?>/img/LOGO UNIMASOFT.png" alt="logo" />
          </a>
        </div>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-top">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown d-none d-lg-block user-dropdown">
            <a class="nav-link" id="UserDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
              <img class="img-xs rounded-circle" src="<?= BASEURL; ?>/img/profile.jpg" alt="Profile image"> </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
              <div class="dropdown-header text-center">
                <?php foreach( $data['user'] as $user ) : ?>
                <p class="mb-1 mt-3 font-weight-semibold"><?= $user['fullname']; ?></p>
                <p class="fw-light text-muted mb-0"><?= $user['email']; ?></p>
                <?php endforeach?>
              </div>
              <a href="<?= BASEURL; ?>/AuthController/logout" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-power text-dark me-2"></i>Sign Out</a>
            </div>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
          data-bs-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav><!-- end navbar -->
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial -->
      <!-- sidebar -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="<?= BASEURL; ?>/dashboard">
              <i class="mdi mdi-grid-large menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="<?= BASEURL; ?>/homeAdmin">
              <i class="menu-icon mdi mdi-home-outline"></i>
              <span class="menu-title">Home</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="<?= BASEURL; ?>/aboutus">
              <i class="menu-icon mdi mdi-information-outline"></i>
              <span class="menu-title">About Us</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="<?= BASEURL; ?>/services">
              <i class="menu-icon mdi mdi-toolbox-outline"></i>
              <span class="menu-title">Services</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#portfolio" aria-expanded="false" aria-controls="portfolio">
              <i class="menu-icon mdi mdi-file-document-outline"></i>
              <span class="menu-title">Portfolio</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="portfolio">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"><a class="nav-link" href="<?= BASEURL; ?>/portfolio">Website</a></li>
              </ul>
            </div>
            <div class="collapse" id="portfolio">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"><a class="nav-link" href="<?= BASEURL; ?>/portfolioGame">Games</a></li>
              </ul>
            </div>
            <div class="collapse" id="portfolio">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"><a class="nav-link" href="<?= BASEURL; ?>/portfolioAnimasi">Animation</a></li>
              </ul>
            </div>
          </li>

          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#footer" aria-expanded="false" aria-controls="footer">
              <i class="menu-icon mdi mdi-card-text-outline"></i>
              <span class="menu-title">Footer</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="footer">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"><a class="nav-link" href="<?= BASEURL; ?>/footer">Deskripsi</a></li>
              </ul>
            </div>
            <div class="collapse" id="footer">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"><a class="nav-link" href="<?= BASEURL; ?>/open">Opening Hours</a></li>
              </ul>
            </div>
            <div class="collapse" id="footer">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"><a class="nav-link" href="<?= BASEURL; ?>/contact">Contact Us</a></li>
              </ul>
            </div>
          </li>
        </ul>
      </nav><!-- end sidebar -->

      <div class="main-panel">