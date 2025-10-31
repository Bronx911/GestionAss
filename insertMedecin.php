<?php 
    require_once('identifier.php');
    require_once('connexion.php');

    $nomM = isset($_POST['nomM']) ? $_POST['nomM'] : "";
    $prenomM = isset($_POST['prenomM']) ? $_POST['prenomM'] : "";
    $specialiteM= isset($_POST['specialiteM']) ? $_POST['specialiteM'] : "";
    $emailM = isset($_POST['emailM']) ? $_POST['emailM'] : "";
    $cellulaire = isset($_POST['cellulaire']) ? $_POST['cellulaire'] : "";
    $idcentre = isset($_POST['idcentre']) ? $_POST['idcentre'] : 1;
    $photo = isset($_FILES['photo']['name']) ? $_FILES['photo']['name'] : "";
    $imageTemp = isset($_FILES['photo']['tmp_name']) ? $_FILES['photo']['tmp_name'] : "";

    if ($photo && $imageTemp) {
        move_uploaded_file($imageTemp, "../img/" . $photo);
    }

    $reqs = "INSERT INTO medecin (nom, prenom, specialite, email, cellulaire, idcentre, photo) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $params = array($nomM, $prenomM, $specialiteM, $emailM, $cellulaire, $idcentre, $photo);

   
    $ress = $PDO->prepare($reqs);
    $ress->execute($params);

    header('Location: medecin.php');
    exit();
?>
