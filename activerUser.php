<?php 
    session_start();
    if(isset($_SESSION['user'])) {
    require_once('connexion.php');

    $idUser = isset($_GET['idUser']) ? $_GET['idUser'] : 0;
    $etat = isset($_GET['etat']) ? $_GET['etat'] : 0;

    if($etat==1)
    $newEtat=0;
    else
        $newEtat=1;

    $req = "UPDATE utilisateur SET etat=? WHERE iduser=?";
    $params = array($newEtat, $idUser);


    $res = $PDO->prepare($req);
    $res->execute($params);

        header('Location: utilisateur.php');
    } else {
        header('location:login.php');
    }
?>
