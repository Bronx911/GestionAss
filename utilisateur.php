<?php 
require_once('identifier.php');
require_once('connexion.php');
   
$login = isset($_GET['login']) ? $_GET['login'] : "";

$size = isset($_GET['size']) ? $_GET['size'] : 6;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $size;

$reqUser = "SELECT * FROM utilisateur WHERE login like '%$login%'";
$reqCount = "SELECT COUNT(*) countU FROM utilisateur";


$resU = $PDO->query($reqUser);
$resCount = $PDO->query($reqCount);
$tabCount = $resCount->fetch();
$nbUser = $tabCount['countU'];
$reste = $nbUser % $size; 

if ($reste == 0)
    $nbPage = $nbUser / $size;
else
    $nbPage = floor($nbUser / $size) + 1; 
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Utilisateur</title>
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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


  <style>
        .custom-panel {
            background-color: white; /* Couleur de fond blanche */
            border-radius: 8px; /* Coins arrondis */
            padding: 20px; /* Espacement interne */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Ombre légère */
        

            
        }
        #container2{
          background-color: white; /* Couleur de fond blanche */
            border-radius: 8px; /* Coins arrondis */
            padding: 20px; /* Espacement interne */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Ombre légère */
            justify-content: center;
            /* Optionnel : ajustez la largeur du conteneur si nécessaire */
            width: 100%; 
        }
    </style>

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

  <!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          
          
          </a>
        </li><!-- End Search Icon-->

        
          <!-- End Notification Icon -->


          </ul><!-- End Notification Dropdown Items -->

        </li><!-- End Notification Nav -->

        <?php require_once('navbar.php'); ?>

          </a><!-- End Messages Icon -->

      
          </ul><!-- End Messages Dropdown Items -->

        </li><!-- End Messages Nav -->

  
          </a><!-- End Profile Iamge Icon -->

        
          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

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

      <!-- End Components Nav -->

      <!-- End Forms Nav -->
<!-- End Tables Nav -->

<!-- End Charts Nav -->
<!-- End Icons Nav -->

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
    <div class="container mt-5">
    <div class="custom-panel">
        <div class="panel-heading fw-bold fs-5 mb-3">Rechercher des utilisateurs</div>
        <div class="panel-body">
            <form method="get" action="utilisateur.php" class="row gx-3 gy-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" name="login" placeholder="login" class="form-control" value="<?php echo $login; ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-search"></i> Rechercher
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

        <!-- Left side columns -->
        <div class="container mt-5" id="container2">
        <div class="panel-heading fw-bold fs-5 mb-3">Liste des utilisateurs (<?php echo $nbUser; ?> Utulisateur(s))</div>
            <!-- Reports -->
            <!-- Default Table -->
            <table class="table table-striped table-bordered mt-3">
                    <thead>
                        <tr >
                            <th scope="col">Login</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($User = $resU->fetch()) { ?>
                              <tr class="<?php echo $User['etat'] == 1 ? 'table-success' : 'table-danger'; ?>">
                                  <td><?php echo $User['login']; ?></td>
                                  <td><?php echo $User['email']; ?></td>
                                  <td><?php echo $User['role']; ?></td>
                                  <?php if ($_SESSION['user']['role'] == 'ADMIN') { ?>
                                  <td>
                                      <!-- Icône d'édition -->
                                      <a href="editerUsers.php?id=<?php echo $User['iduser']; ?>">
                                          <i class="bi bi-pencil-square"></i>
                                      </a>
                                      &nbsp;&nbsp;
                                      <!-- Icône de suppression -->
                                      <a onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')" href="supprimerUser.php?idUser=<?php echo $User['iduser']; ?>">
                                          <i class="bi bi-trash"></i>
                                      </a>
                                      &nbsp;&nbsp;
                                      <!-- Icône d'activation/désactivation -->
                                      <a href="activerUser.php?idUser=<?php echo $User['iduser']; ?>&etat=<?php echo $User['etat'] ?>">
                                          <?php 
                                              if ($User['etat'] == 1) {
                                                  echo '<i class="bi bi-x-circle"></i>'; // Icône pour désactiver
                                              } else {
                                                  echo '<i class="bi bi-check-circle"></i>'; // Icône pour activer
                                              }
                                          ?>
                                      </a>
                                  </td>
                                  <?php } ?>
                              </tr>
                      <?php } ?>

                    </tbody>
                </table>
              <div>
              <ul class="pagination">
                        <?php for ($i = 1; $i <= $nbPage; $i++) { ?>
                            <li class="<?php if ($i == $page) echo 'active'; ?>"><a href="utilisateur.php?page=<?php echo $i; ?>&login=<?php echo $login; ?>"><?php echo $i; ?></a></li>
                        <?php } ?>
                    </ul>
                </div>
              <!-- End Default Table Example -->

              <!-- End Default Table Example -->
            </div>
          </div>

                  <!-- End Line Chart -->

                </div>

              </div>
            </div><!-- End Reports -->
            <!-- End Reports -->

            <!-- Recent Sales -->
            <!-- End Recent Sales -->


          </div>
        </div><!-- End Left side columns -->

        <!-- Right side columns -->
        <!-- End Right side columns -->

      </div>
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>Gest-Ass</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      <!-- All the links in the footer should remain intact. -->
      <!-- You can delete the links only if you purchased the pro version. -->
      <!-- Licensing information: https://bootstrapmade.com/license/ -->
      <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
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