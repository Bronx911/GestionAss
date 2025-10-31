<?php 
require_once('identifier.php');
require_once('connexion.php');
$code=isset($_POST['code'])?$_POST['code']:0;
$nature=isset($_POST['nature'])?$_POST['nature']:"";
$date=isset($_POST['date'])?$_POST['date']:"";
$montant=isset($_POST['montant'])?$_POST['montant']:"";

$req="update soins set nature=?,date=?,montant=? where code=?";
$params=array($nature,$date,$montant,$code);
$res=$PDO->prepare($req);
$res->execute($params);

header('location:listesoins.php');
?>