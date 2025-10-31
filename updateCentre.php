<?php 
require_once('identifier.php');
require_once('connexion.php');
$idC=isset($_POST['idC'])?$_POST['idC']:0;
$nomC=isset($_POST['nomC'])?$_POST['nomC']:"";
$adresseC=isset($_POST['adresseC'])?$_POST['adresseC']:"";
$celulaire=isset($_POST['celulaire'])?$_POST['celulaire']:"";

$req="update centredesante set nomcentre=?,adressecentre=?,cellulaire=? where idcentre=?";
$params=array($nomC,$adresseC,$celulaire,$idC);
$res=$PDO->prepare($req);
$res->execute($params);

header('location:centredesante.php');
?>