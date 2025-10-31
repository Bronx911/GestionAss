<?php 
    session_start();
    if(isset($_SESSION['user'])) {
    require_once('connexion.php');
    $ida=isset($_GET['ida'])?$_GET['ida']:0;

    $reqsous="select count(*) countsous from souscripteur where idagence=$ida";

    $resous=$PDO->query($reqsous);
    $tabCountsous=$resous->fetch();
    $nbrSous=$tabCountsous['countsous'];

    if($nbrSous==0){
            $req="delete from agence where idagence=?";
            $params=array($ida);
            $res=$PDO->prepare($req);
            $res->execute($params);
            header('location:agence.php');
        }else{
            $msg="suppression impossible: vous devez supprimer tous les souscripteurs inscrit dans cette agence";
            header("location:alerte.php?message= $msg");
        }
    }else{
        header('location:login.php');
    }
?>