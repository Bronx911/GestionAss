<?php 
require_once('identifier.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/mnstyle.css">
    <script src="../js/jquery-3.3.1.js"></script>
    <script src="../js/monjs.js"></script>
    <style>
    /* Global Container Style */
    .editpwd-page {
        max-width: 500px;
        margin: 50px auto;
        padding: 30px;
        background-color: #f8f9fa;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Form Title */
    .editpwd-page h1,
    .editpwd-page h2 {
        margin-bottom: 30px;
        color: #007bff;
        font-weight: bold;
    }

    /* Input Container Styles */
    .input-container {
        position: relative;
        margin-bottom: 20px;
    }

    .input-container input {
        width: 95%; /* Make input fields full width */
        padding-right: 40px;
        height: 45px;
        border-radius: 5px;
        border: 1px solid #ced4da;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .input-container input:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* Eye Icon Style */
    .input-container i {
        position: absolute;
        top: 10px;
        right: 10px;
        color: #6c757d;
        cursor: pointer;
        transition: color 0.2s;
    }

    .input-container i:hover {
        color: #495057;
    }

    /* Submit Button */
    .btn-block {
        background-color: #28a745;
        color: #fff;
        padding: 10px;
        font-size: 16px;
        border: none;
        border-radius: 5px;
        transition: background-color 0.2s, transform 0.2s;
        width: 100%; /* Make button full width */
    }

    .btn-block:hover {
        background-color: #218838;
        transform: scale(1.02);
    }
</style>

    <title>Editer mot de passe</title>
</head>
<body>
<div class="container editpwd-page">
    <h1 class="text-center">Changement de mot de passe</h1>

    <h2 class="text-center">Compte : <?php echo $_SESSION['user']['login'] ?></h2>

    <form class="form-horizontal" method="post" action="updatePwd.php">
        <!-- ***************** Début Ancien mot de passe  ***************** -->
        <div class="input-container">
            <input class="form-control oldpwd"
                   type="password"
                   name="oldpwd"
                   autocomplete="new-password"
                   placeholder="Taper votre Ancien Mot de passe"
                   required>
            <i class="fa fa-eye fa-2x show-old-pwd clickable"></i>
        </div>
        <!-- ***************** Fin Ancien mot de passe ***************** -->

        <!--  ***************** Début Nouveau mot de passe ***************** -->
        <div class="input-container">
            <input minlength="4"
                   class="form-control newpwd"
                   type="password"
                   name="newpwd"
                   autocomplete="new-password"
                   placeholder="Taper votre Nouveau Mot de passe"
                   required>
            <i class="fa fa-eye fa-2x show-new-pwd clickable"></i>
        </div>
        <!--  ***************** Fin Nouveau mot de passe ***************** -->

        <!--  ***************** Start Submit Field ***************** -->
        <input type="submit" value="Enregistrer" class="btn btn-primary btn-block"/>
        <!--   ***************** End Submit Field ***************** -->
    </form>
</div>
</body>
</html>
