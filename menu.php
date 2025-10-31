<li class="nav-heading">Pages</li>

<li class="nav-item">
  <a class="nav-link collapsed" href="agence.php">
    <i class="bi bi-bank"></i>
    <span>Agence</span>
  </a>
</li><!-- End Profile Page Nav -->
<?php if ($_SESSION['user']['role']=='ADMIN') { ?>
<li class="nav-item">
  <a class="nav-link collapsed" href="souscripteur.php">
    <i class="bi bi-person"></i>
    <span>Souscripteur</span>
  </a>
</li><!-- End F.A.Q Page Nav -->


<li class="nav-item">
  <a class="nav-link collapsed" href="Beneficiaire.php">
    <i class="bi bi-person"></i>
    <span>Beneficiaire</span>
  </a>
</li><!-- End Contact Page Nav -->
<?php } ?>

<li class="nav-item">
  <a class="nav-link collapsed" href="medecin.php">
    <i class="bi bi-person"></i>
    <span>Medecin</span>
  </a>
</li><!-- End Register Page Nav -->

<li class="nav-item">
  <a class="nav-link collapsed" href="centredesante.php">
    <i class="bi bi-bank2"></i>
    <span>Centre de santé</span>
  </a>
</li><!-- End Login Page Nav -->

<?php if ($_SESSION['user']['role']=='ADMIN') { ?>
<li class="nav-item">
  <a class="nav-link collapsed" href="utilisateur.php">
    <i class="bi bi-person"></i>
    <span>Utilisateur</span>
  </a>
</li><!-- End Error 404 Page Nav -->
<?php } ?>
