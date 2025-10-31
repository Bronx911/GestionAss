<?php 
    require_once('identifier.php');
    require_once('connexion.php');

    $nomB = isset($_POST['nomB']) ? $_POST['nomB'] : "";
    $prenomB = isset($_POST['prenomB']) ? $_POST['prenomB'] : "";
    $sexeB= isset($_POST['sexeB']) ? $_POST['sexeB'] : "";
    $adresseB = isset($_POST['adresseB']) ? $_POST['adresseB'] : "";
    $matricule = isset($_POST['matricule']) ? $_POST['matricule'] : 1;
    $photo = isset($_FILES['photo']['name']) ? $_FILES['photo']['name'] : "";
    $imageTemp = isset($_FILES['photo']['tmp_name']) ? $_FILES['photo']['tmp_name'] : "";

    if ($photo && $imageTemp) {
        move_uploaded_file($imageTemp, "../img/" . $photo);
    }

    $reqs = "INSERT INTO beneficiaire (nom, prenom, sexe, adresse, matricule, photo) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $params = array($nomB, $prenomB, $sexeB, $adresseB, $matricule, $photo);

   
    $ress = $PDO->prepare($reqs);
    $ress->execute($params);

    header('Location: beneficiaire.php');
    exit();
?>
