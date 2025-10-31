<?php 
require_once('connexion.php');
require_once("../les_fonctions/fonctions.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Nettoyage des entrées utilisateur
    $login = htmlspecialchars(trim($_POST['login']), ENT_QUOTES, 'UTF-8');
    $pwd1 = $_POST['pwd1'];
    $pwd2 = $_POST['pwd2'];
    $email = htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8');

    $validationErrors = array();

    // Validation du login
    if (isset($login)) {
        if (strlen($login) < 4) {
            $validationErrors[] = "Erreur!!! Le login doit contenir au moins 4 caractères";
        }
    }

    // Validation du mot de passe
    if (isset($pwd1) && isset($pwd2)) {
        if (empty($pwd1)) {
            $validationErrors[] = "Erreur!!! Le mot de passe ne doit pas être vide";
        }
        if ($pwd1 !== $pwd2) {
            $validationErrors[] = "Erreur!!! Les mots de passe ne sont pas identiques";
        } elseif (strlen($pwd1) < 3) {
            $validationErrors[] = "Erreur!!! Le mot de passe doit contenir au moins 3 caractères";
        }
    }

    // Validation de l'email
    if (isset($email)) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $validationErrors[] = "Erreur!!! Email non valide";
        }
    }

    // Vérification des erreurs de validation
    if (empty($validationErrors)) {
        if (rechercher_par_login($login) == 0 && rechercher_par_email($email) == 0) {
            $requete = $PDO->prepare("INSERT INTO utilisateur(login,email,pwd,role,etat) 
                                      VALUES(:plogin, :pemail, :ppwd, :prole, :petat)");

            $hashedPwd = password_hash($pwd1, PASSWORD_DEFAULT); // Hachage du mot de passe

            $requete->execute(array(
                'plogin' => $login,
                'pemail' => $email,
                'ppwd' => $hashedPwd,
                'prole' => 'VISITEUR',
                'petat' => 0
            ));

            $success_msg = "Félicitations, votre compte a été créé, mais est temporairement inactif jusqu'à activation par l'admin.";
        } else {
            if (rechercher_par_login($login) > 0) {
                $validationErrors[] = 'Désolé, le login existe déjà';
            }
            if (rechercher_par_email($email) > 0) {
                $validationErrors[] = 'Désolé, cet email existe déjà';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/css/bootstrap.min.css">
    <style>
        /* Styles personnalisés pour améliorer l'apparence du formulaire */
        body {
            background-color: #f8f9fa;
        }

        .form-container {
            background-color: #fff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }

        .form-container h1 {
            font-size: 1.8rem;
            margin-bottom: 30px;
            color: #333;
        }

        .input-container {
            position: relative;
            margin-bottom: 20px;
        }

        .input-container input {
            padding-right: 40px; /* Ajoute de l'espace pour l'icône */
        }

        .input-container .input-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
    </style>
    <title>Créer un Compte Utilisateur</title>
</head>
<body>

<div class="container col-md-6 offset-md-3">
    <div class="form-container">
        <h1 class="text-center">Création d'un nouveau compte utilisateur</h1>

        <form class="form" method="post">
            <div class="input-container">
                <input type="text"
                       required="required"
                       minlength="4"
                       title="Le login doit contenir au moins 4 caractères..."
                       name="login"
                       placeholder="Taper votre nom d'utilisateur"
                       autocomplete="off"
                       class="form-control">
                <i class="bi bi-person-fill input-icon"></i>
            </div>

            <div class="input-container">
                <input type="password"
                       required="required"
                       minlength="3"
                       title="Le mot de passe doit contenir au moins 3 caractères..."
                       name="pwd1"
                       placeholder="Taper votre mot de passe"
                       autocomplete="new-password"
                       class="form-control">
                <i class="bi bi-lock-fill input-icon"></i>
            </div>

            <div class="input-container">
                <input type="password"
                       required="required"
                       minlength="3"
                       name="pwd2"
                       placeholder="Retaper votre mot de passe pour le confirmer"
                       autocomplete="new-password"
                       class="form-control">
                <i class="bi bi-lock-fill input-icon"></i>
            </div>

            <div class="input-container">
                <input type="email"
                       required="required"
                       name="email"
                       placeholder="Taper votre email"
                       autocomplete="off"
                       class="form-control">
                <i class="bi bi-envelope-fill input-icon"></i>
            </div>

            <input type="submit" class="btn btn-primary w-100" value="Enregistrer">
        </form>
        
        <br>

        <!-- Affichage des messages d'erreur ou de succès -->
        <?php
        if (isset($validationErrors) && !empty($validationErrors)) {
            foreach ($validationErrors as $error) {
                echo '<div class="alert alert-danger">' . $error . '</div>';
            }
        }

        if (isset($success_msg) && !empty($success_msg)) {
            echo '<div class="alert alert-success">' . $success_msg . '</div>';

            // Redirection après affichage du message
            echo "<script>
                    setTimeout(function(){
                        window.location.href = 'login.php';
                    }, 5000);
                  </script>";
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
