<?php 
require_once('identifier.php');
require_once('connexion.php');

// Récupération des données POST
$idben = isset($_POST['idben']) ? $_POST['idben'] : 0;
$nomB = isset($_POST['nom']) ? $_POST['nom'] : "";
$prenomB = isset($_POST['prenom']) ? $_POST['prenom'] : "";
$sexeB = isset($_POST['sexe']) ? $_POST['sexe'] : "";
$adresseB = isset($_POST['adresse']) ? $_POST['adresse'] : "";
$matricule = isset($_POST['matricule']) ? $_POST['matricule'] : "";
$photo = isset($_FILES['photo']['name']) ? $_FILES['photo']['name'] : "";
$imageTemp = isset($_FILES['photo']['tmp_name']) ? $_FILES['photo']['tmp_name'] : "";

if ($photo && $imageTemp) {
    move_uploaded_file($imageTemp, "../img/" . $photo);
}

  if(!empty($photo))  {
    $req = "UPDATE beneficiaire SET nom=?, prenom=?, sexe=?, adresse=?, matricule=?,photo=? WHERE idbeneficiaire=?";
    $params = array($nomB, $prenomB, $sexeB, $adresseB, $matricule, $photo, $idben);

}else{
    $req = "UPDATE beneficiaire SET nom=?, prenom=?, sexe=?, adresse=?, matricule=? WHERE idbeneficiaire=?";
    $params = array($nomB, $prenomB, $sexeB, $adresseB, $matricule, $idben);
}
$ress = $PDO->prepare($req);
$ress->execute($params);

header('Location: beneficiaire.php');
exit(); 
?>
