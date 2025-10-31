<?php 
require_once('identifier.php');
require_once('connexion.php');

// Récupération des données POST
$idM = isset($_POST['idM']) ? $_POST['idM'] : 0;
$nomM = isset($_POST['nomM']) ? $_POST['nomM'] : "";
$prenomM = isset($_POST['prenomM']) ? $_POST['prenomM'] : "";
$specialiteM = isset($_POST['specialiteM']) ? $_POST['specialiteM'] : "";
$emailM = isset($_POST['emailM']) ? $_POST['emailM'] : "";
$cellulaire = isset($_POST['cellulaire']) ? $_POST['cellulaire'] : "";
$idcentre = isset($_POST['idcentre']) ? $_POST['idcentre'] : "";
$photo = isset($_FILES['photo']['name']) ? $_FILES['photo']['name'] : "";
$imageTemp = isset($_FILES['photo']['tmp_name']) ? $_FILES['photo']['tmp_name'] : "";

if ($photo && $imageTemp) {
    move_uploaded_file($imageTemp, "../img/" . $photo);
}

if(!empty($photo))  {
        $req = "UPDATE medecin SET nom=?, prenom=?, specialite=?, email=?, cellulaire=?, idcentre=?, photo=? WHERE idmedecin=?";
        $params = array($nomM, $prenomM, $specialiteM, $emailM, $cellulaire, $idcentre, $photo, $idM);
}else{

    $req = "UPDATE medecin SET nom=?, prenom=?, specialite=?, email=?, cellulaire=?, idcentre=? WHERE idmedecin=?";
    $params = array($nomM, $prenomM, $specialiteM, $emailM, $cellulaire, $idcentre, $idM);
}

$ress = $PDO->prepare($req);
$ress->execute($params);

header('Location: medecin.php');
exit(); 
?>
