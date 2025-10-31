<?php 
require_once('identifier.php');
require_once('connexion.php');
require_once('nbagence.php');
require_once('nbcentre.php');
require_once('nbsouscripteur.php');
require_once('nbmedecin.php');
require_once('nbbene.php');
require_once('nbutilisateur.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>index</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index.php" class="logo d-flex align-items-center">
        <img src="assets/img/logo.png" alt="">
        <span class="d-none d-lg-block">Gest_Ass</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item d-block d-lg-none">
          <!-- Add your search bar or other items here if needed -->
        </li><!-- End Search Icon-->
        <?php require_once('navbar.php'); ?>
      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item">
        <a class="nav-link " href="index.php">
          <i class="bi bi-grid"></i>
          <span>Accueil</span>
        </a>
      </li><!-- End Dashboard Nav -->
      <?php require_once('menu.php'); ?>
    </ul>
  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Accueuil</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">
        <!-- Left side columns -->
        <div class="col-lg-8">
          <div class="row">

            <!-- Sales Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card sales-card">
                <div class="card-body">
                  <h5 class="card-title">
                    <a href="agence.php">Agences</a> 
                    <span>|</span>
                  </h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-buildings"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo $nbAg; ?></h6>
                      <span class="text-success small pt-1 fw-bold"><?php echo $nbAg; ?>%</span>
                      <span class="text-muted small pt-2 ps-1">Total</span>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Sales Card -->

            <!-- Revenue Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card revenue-card">
                <div class="card-body">
                  <h5 class="card-title">
                    <a href="centredesante.php">Centre de santé</a>
                    <span>|</span>
                  </h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-bank2"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo $nbC; ?></h6>
                      <span class="text-success small pt-1 fw-bold"><?php echo $nbC; ?>%</span>
                      <span class="text-muted small pt-2 ps-1">Total</span>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Revenue Card -->

            <?php if ($_SESSION['user']['role']=='ADMIN') { ?>
            <!-- Customers Card -->
            <div class="col-xxl-4 col-xl-12">
              <div class="card info-card customers-card">
                <div class="card-body">
                  <h5 class="card-title">
                    <a href="souscripteur.php">Souscripteurs</a>
                    <span>|</span>
                  </h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-people"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo $nbSous; ?></h6>
                      <span class="text-danger small pt-1 fw-bold"><?php echo $nbSous; ?>%</span>
                      <span class="text-muted small pt-2 ps-1">Total</span>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Customers Card -->
            <?php } ?>

            <!-- Medecins Card -->
            <div class="col-xxl-4 col-xl-12">
              <div class="card info-card customers-card">
                <div class="card-body">
                  <h5 class="card-title">
                    <a href="medecin.php">Medecins</a>
                    <span>|</span>
                  </h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-people"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo $nbB; ?></h6>
                      <span class="text-danger small pt-1 fw-bold"><?php echo $nbB; ?>%</span>
                      <span class="text-muted small pt-2 ps-1">Total</span>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Medecins Card -->

            <?php if ($_SESSION['user']['role']=='ADMIN') { ?>
            <!-- Beneficiaire Card -->
            <div class="col-xxl-4 col-xl-12">
              <div class="card info-card customers-card">
                <div class="card-body">
                  <h5 class="card-title">
                    <a href="beneficiaire.php">Beneficiaire</a>
                    <span>|</span>
                  </h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-people"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo $nbB; ?></h6>
                      <span class="text-danger small pt-1 fw-bold"><?php echo $nbB; ?>%</span>
                      <span class="text-muted small pt-2 ps-1">Total</span>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Beneficiaire Card -->

            <!-- Utilisateur Card -->
            <div class="col-xxl-4 col-xl-12">
              <div class="card info-card customers-card">
                <div class="card-body">
                  <h5 class="card-title">
                    <a href="utilisateur.php">Utilisateur</a>
                    <span>|</span>
                  </h5>
                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-people"></i>
                    </div>
                    <div class="ps-3">
                      <h6><?php echo $nbUser; ?></h6>
                      <span class="text-primary small pt-1 fw-bold"><?php echo $nbUser; ?>%</span>
                      <span class="text-muted small pt-2 ps-1">Total</span>
                    </div>
                  </div>
                </div>
              </div>
            </div><!-- End Utilisateur Card -->
            <?php } ?>
          </div><!-- End Left side inner columns -->
          <div class="card-body">
                  <h5 class="card-title">Statistiques <span></span></h5>

                  <!-- Line Chart -->
                  <div id="reportsChart"></div>

                  <script>
                    document.addEventListener("DOMContentLoaded", () => {
                      new ApexCharts(document.querySelector("#reportsChart"), {
                        series: [{
                          name: 'agence',
                          data: [31, 40, 28, 51, 42, 82, 56],
                        }, {
                          name: 'centre de santé',
                          data: [11, 32, 45, 32, 34, 52, 41]
                        }, {
                          name: 'medecin',
                          data: [15, 11, 32, 18, 9, 24, 11]
                        }],
                        chart: {
                          height: 350,
                          type: 'area',
                          toolbar: {
                            show: false
                          },
                        },
                        markers: {
                          size: 4
                        },
                        colors: ['#4154f1', '#2eca6a', '#ff771d'],
                        fill: {
                          type: "gradient",
                          gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.3,
                            opacityTo: 0.4,
                            stops: [0, 90, 100]
                          }
                        },
                        dataLabels: {
                          enabled: false
                        },
                        stroke: {
                          curve: 'smooth',
                          width: 2
                        },
                        xaxis: {
                          type: 'datetime',
                          categories: ["2018-09-19T00:00:00.000Z", "2018-09-19T01:30:00.000Z", "2018-09-19T02:30:00.000Z", "2018-09-19T03:30:00.000Z", "2018-09-19T04:30:00.000Z", "2018-09-19T05:30:00.000Z", "2018-09-19T06:30:00.000Z"]
                        },
                        tooltip: {
                          x: {
                            format: 'dd/MM/yy HH:mm'
                          },
                        }
                      }).render();
                    });
                  </script>
                  <!-- End Line Chart -->

                </div>
        </div><!-- End Left side columns -->

        <!-- Right side column -->
        <div class="col-lg-4">
          <div class="card" style="width: 100%;">
            <img class="card-img-top" src="../img/assma.jpg" alt="Card image" style="width: 100%;">
            <div class="card-body">
              <h4 class="card-title">Gest-Ass</h4>
              <p class="card-text">Visualiser toutes vos agences et centre de santé disponible .</p>
              <a href="nouvelUtilisateur.php" class="btn btn-primary">inscrivez vous</a>
            </div>
          </div>
          <div class="card" style="width: 100%;">
            <img class="card-img-top" src="../img/fam.jpg" alt="Card image" style="width: 100%;">
            <div class="card-body">
              <h4 class="card-title">Gest-Ass</h4>
              <p class="card-text">Avec un compte administrateur  gérez vos inscriptions et attributions de beneficiaire en toute simplicité .</p>
              <a href="nouvelUtilisateur.php" class="btn btn-primary">inscrivez vous</a>
            </div>
          </div>
        </div><!-- End Right side column -->
      </div><!-- End Row -->
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>NiceAdmin</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>
</html>
