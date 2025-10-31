<?php 
    session_start();
    if(isset($_SESSION['user'])) {
    require_once('connexion.php');
    $mats=isset($_GET['mats'])?$_GET['mats']:0;

    $reqben="select count(*) countben from beneficiaire where matricule=$mats";

    $resben=$PDO->query($reqben);
    $tabCountben=$resben->fetch();
    $nbrben=$tabCountben['countben'];

    if($nbrben==0){
            $req="delete from souscripteur where matricule=?";
            $params=array($mats);
            $res=$PDO->prepare($req);
            $res->execute($params);
            header('location:souscripteur.php');
        }else{
            $msg="suppression impossible: vous devez supprimer tous les bénéficiaires inscrit liés aux souscripteurs";
            header("location:alerte.php?message= $msg");
        }
    }else{
        header('location:login.php');
    }
?>