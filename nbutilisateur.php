<?php 
require_once('identifier.php');
require_once('connexion.php');
   
$login = isset($_GET['login']) ? $_GET['login'] : "";

$size = isset($_GET['size']) ? $_GET['size'] : 6;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $size;

$reqUser = "SELECT * FROM utilisateur WHERE login like '%$login%'";
$reqCount = "SELECT COUNT(*) countU FROM utilisateur";


$resU = $PDO->query($reqUser);
$resCount = $PDO->query($reqCount);
$tabCount = $resCount->fetch();
$nbUser = $tabCount['countU'];
$reste = $nbUser % $size; 

if ($reste == 0)
    $nbPage = $nbUser / $size;
else
    $nbPage = floor($nbUser / $size) + 1; 
?>