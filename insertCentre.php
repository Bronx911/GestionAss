<?php 
    require_once('identifier.php');
    require_once('connexion.php');

    
    $nomC=isset($_POST['nomC'])?$_POST['nomC']:"";
    $adresseC=isset($_POST['adresseC'])?$_POST['adresseC']:"";
    $celulaireC=isset($_POST['celulaireC'])?$_POST['celulaireC']:"";
    

    $req="insert into centredesante(nomcentre,adressecentre,cellulaire) values(?,?,?)";
    $params=array($nomC,$adresseC,$celulaireC);
    $res=$PDO->prepare($req);
    $res->execute($params);

    header('location:centredesante.php');
?>