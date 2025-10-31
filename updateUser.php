<?php 
require_once('identifier.php');
require_once('connexion.php');

// Récupération des données POST
$id = isset($_POST['id']) ? $_POST['id'] : 0;
$login = isset($_POST['login']) ? $_POST['login'] : "";
$email = isset($_POST['email']) ? $_POST['email'] : "";


// Préparation de la requête de mise à jour
$req = "UPDATE utilisateur SET login=?, email=? WHERE iduser=?";
$params = array($login, $email, $id);

// Exécution de la requête
$res = $PDO->prepare($req);
$res->execute($params);

// Redirection vers la page utilisateur.php
header('Location: login.php');
exit(); // Assurez-vous de toujours appeler exit après une redirection
?>
