<?php 
require_once('identifier.php');
require_once('connexion.php');

// Récupération des données POST
$mats = isset($_POST['mats']) ? $_POST['mats'] : 0;
$nomS = isset($_POST['nomS']) ? $_POST['nomS'] : "";
$prenomS = isset($_POST['prenomS']) ? $_POST['prenomS'] : "";
$dateS = isset($_POST['dateS']) ? $_POST['dateS'] : "";
$tdpS = isset($_POST['tdpS']) ? $_POST['tdpS'] : "";
$smS = isset($_POST['smS']) ? $_POST['smS'] : "";
$emailS = isset($_POST['emailS']) ? $_POST['emailS'] : "";
$celulaireS = isset($_POST['celulaireS']) ? $_POST['celulaireS'] : "";
$idagenceS = isset($_POST['idagenceS']) ? $_POST['idagenceS'] : 1;
$photoS = isset($_FILES['photoS']['name']) ? $_FILES['photoS']['name'] : "";
$imageTemp = isset($_FILES['photoS']['tmp_name']) ? $_FILES['photoS']['tmp_name'] : "";

if ($photoS && $imageTemp) {
    move_uploaded_file($imageTemp, "../img/" . $photoS);
}

// Préparation de la requête de mise à jour
if (!empty($photoS)) {
    $req = "UPDATE souscripteur SET nom=?, prenom=?, date=?, typedepiece=?, situationmatrimoniale=?, email=?, celulaire=?, idagence=?, photo=? WHERE matricule=?";
    $params = array($nomS, $prenomS, $dateS, $tdpS, $smS, $emailS, $celulaireS, $idagenceS, $photoS, $mats);
} else {
    $req = "UPDATE souscripteur SET nom=?, prenom=?, date=?, typedepiece=?, situationmatrimoniale=?, email=?, celulaire=?, idagence=? WHERE matricule=?";
    $params = array($nomS, $prenomS, $dateS, $tdpS, $smS, $emailS, $celulaireS, $idagenceS, $mats);
}

// Exécution de la requête
$ress = $PDO->prepare($req);
$ress->execute($params);

// Redirection vers la page souscripteur.php
header('Location: souscripteur.php');
exit(); // Assurez-vous de toujours appeler exit après une redirection
?>
