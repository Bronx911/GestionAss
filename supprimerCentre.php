<?php 
    session_start();
    if(isset($_SESSION['user'])) {
    require_once('connexion.php');
    $idC=isset($_GET['idC'])?$_GET['idC']:0;

    $reqC="select count(*) countC from medecin where idcentre=$idC";

    $resC=$PDO->query($reqC);
    $tabCountsous=$resC->fetch();
    $nbrC=$tabCountsous['countC'];

    if($nbrC==0){
            $req="delete from centredesante where idcentre=?";
            $params=array($idC);
            $res=$PDO->prepare($req);
            $res->execute($params);
            header('location:centredesante.php');
        }else{
            $msg="suppression impossible: vous devez supprimer tous les medecins lié au centre de santé";
            header("location:alerte.php?message= $msg");
        }
    }else{
        header('location:login.php');
    }
?>