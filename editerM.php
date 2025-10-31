<?php 
    require_once('identifier.php');
    require_once('connexion.php');

    $idM = isset($_GET['idM']) ? $_GET['idM'] : 0;
    $req = "SELECT * FROM medecin WHERE idmedecin = ?";
    $res = $PDO->prepare($req);
    $res->execute([$idM]);
    $medecin = $res->fetch(PDO::FETCH_ASSOC);

    if ($medecin) {
        $nomM = $medecin['nom'];
        $prenomM = $medecin['prenom'];
        $specialiteM = $medecin['specialite'];
        $emailM = $medecin['email'];
        $cellulaire = $medecin['cellulaire'];
        $idcentre = $medecin['idcentre'];
        $photo = $medecin['photo'];
    } else {
        echo "Aucun medecin trouvé avec l'idmedecin $idM";
        exit;
    }

    // Corrected to fetch from 'centredesante' instead of 'souscripteur'
    $reqa = "SELECT * FROM centredesante";
    $resa = $PDO->query($reqa);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Editer Medecin</title>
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

        .agent{
        margin-top:20px;
          font-weight: 500;
          font-size: 1.1rem;
          margin-bottom: 10px;
          text-shadow: 2px 2px 4px rgba(0, 0, 0, .2);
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

        <li class="nav-item dropdown">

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
        <div class="panel-heading fw-bold fs-5 mb-3"> Edition Medecin</div>
        <div class="panel-body">
        <form method="post" action="updateMedecin.php" class="form" enctype="multipart/form-data">
                    <div class="form-group">
                    <label for="idM" class="agent">Id Medecin: <?php echo htmlspecialchars($idM); ?></label>
                        <input type="hidden" name="idM" class="form-control" value="<?php echo htmlspecialchars($idM); ?>" readonly>
                    </div>
                    <div class="form-group">
                    <label for="nomM" class="agent">Nom:</label>
                        <input type="text" name="nomM" placeholder="Nom du Medecin" class="form-control" value="<?php echo htmlspecialchars($nomM); ?>">
                    </div>
                    <div class="form-group">
                    <label for="prenomM" class="agent">Prénom:</label>
                        <input type="text" name="prenomM" placeholder="Prénom du Medecin" class="form-control" value="<?php echo htmlspecialchars($prenomM); ?>">
                    </div>
                    <div class="form-group">
                    <label for="specialiteM" class="agent">Specialite:</label>
                        <input type="text" name="specialiteM" placeholder="Specialite " class="form-control" value="<?php echo htmlspecialchars($specialiteM); ?>">
                    </div>
                    <div class="form-group">
                    <label for="emailM" class="agent">Email:</label>
                        <input type="email" name="emailM" placeholder="Email" class="form-control" value="<?php echo htmlspecialchars($emailM); ?>">
                    </div>
                    <div class="form-group">
                    <label for="cellulaire" class="agent">Cellulaire:</label>
                        <input type="text" name="cellulaire" placeholder="Cellulaire" class="form-control" value="<?php echo htmlspecialchars($cellulaire); ?>">
                    </div>
                    <div class="form-group">
                    <label for="idcentre" class="agent">Centre de Santé:</label>
                       <select name="idcentre" class="form-control" id="idcentre">
                         <?php while ($centredesante = $resa->fetch(PDO::FETCH_ASSOC)) { ?>
                                <option value="<?php echo htmlspecialchars($centredesante['idcentre']); ?>" <?php if ($idcentre == $centredesante['idcentre']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($centredesante['nomcentre']); // Assuming there's a 'nom' field for display ?>
                                </option>
                         <?php } ?>
                       </select>
                       <div class="form-group">
                    <label for="Photo" class="agent">Photo:</label><br>
                        <input type="file" name="photo">
                    </div><br>
                    </div>
                    <button type="submit" class="btn btn-success"><span class="glyphicon glyphicon-save"></span> Enregistrer</button>
                </form>
        </div>
    </div>
</div>

    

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