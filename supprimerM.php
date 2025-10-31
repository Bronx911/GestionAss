<?php 
        session_start();
        if(isset($_SESSION['user'])) {
        require_once('connexion.php');
        $idM=isset($_GET['idM'])?$_GET['idM']:0;


                $req="delete from medecin where idmedecin=?";
                $params=array($idM);
                $res=$PDO->prepare($req);
                $res->execute($params);
                header('location:medecin.php');
    } else {
        header('location:login.php');
    }

?>