<?php 
        session_start();
        if(isset($_SESSION['user'])) {
        require_once('connexion.php');
        $idben=isset($_GET['idben'])?$_GET['idben']:0;


                $req="delete from beneficiaire where idbeneficiaire=?";
                $params=array($idben);
                $res=$PDO->prepare($req);
                $res->execute($params);
                header('location:beneficiaire.php');
    } else {
        header('location:login.php');
    }

?>