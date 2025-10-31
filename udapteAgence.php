<?php 
require_once('identifier.php');
require_once('connexion.php');
$ida=isset($_POST['ida'])?$_POST['ida']:0;
$noms=isset($_POST['noms'])?$_POST['noms']:"";
$agent=isset($_POST['agent'])?$_POST['agent']:"";

$req="update agence set nom_agence=?,ville=? where idagence=?";
$params=array($noms,$agent,$ida);
$res=$PDO->prepare($req);
$res->execute($params);

header('location:agence.php');
?>