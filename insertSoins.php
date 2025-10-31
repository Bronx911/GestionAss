<?php 
    require_once('identifier.php');
    require_once('connexion.php');

    $natureS = isset($_POST['natureS']) ? $_POST['natureS'] : "";
    $dateS= isset($_POST['dateS']) ? $_POST['dateS'] : "";
    $montantS = isset($_POST['montantS']) ? $_POST['montantS'] : "";
 

    $reqs = "INSERT INTO soins (nature, date, montant) 
            VALUES (?, ?, ?)";
    $params = array($natureS, $dateS, $montantS);

   
    $ress = $PDO->prepare($reqs);
    $ress->execute($params);

    header('Location: medecin.php');
    exit();
?>
