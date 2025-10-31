<?php 
    require_once('identifier.php');
    require_once('connexion.php');

    $noms=isset($_POST['noms'])?$_POST['noms']:"";
    $agent=isset($_POST['agent'])?$_POST['agent']:"";

    $req="insert into agence(nom_agence,ville) values(?,?)";
    $params=array($noms,$agent);
    $res=$PDO->prepare($req);
    $res->execute($params);

    header('location:agence.php');
?>