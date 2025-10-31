<?php 
    session_start();
    if(isset($_SESSION['user'])) {
    require_once('connexion.php');
    $code=isset($_GET['code'])?$_GET['code']:0;


            $req="delete from soins where code=?";
            $params=array($code);
            $res=$PDO->prepare($req);
            $res->execute($params);
            header('location:listesoins.php');
        
    }
?>