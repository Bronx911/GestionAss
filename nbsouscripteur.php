<?php
    require_once('identifier.php');
    require_once('connexion.php');

    $nomPrenom = isset($_GET['nomPrenom']) ? $_GET['nomPrenom'] : "";
    $agents = isset($_GET['agents']) ? $_GET['agents'] : "0";
    $size = isset($_GET['size']) ? $_GET['size'] : 6;
    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $offset = ($page - 1) * $size;

    $reqAg = "SELECT * FROM agence";

    if ($agents == 0) {
        $reqsous = "SELECT matricule, nom, prenom, date, typedepiece, situationmatrimoniale, email, celulaire, s.idagence, s.photo FROM agence AS a, souscripteur AS s WHERE a.idagence = s.idagence AND (nom LIKE '%$nomPrenom%' OR prenom LIKE '%$nomPrenom%') LIMIT $size OFFSET $offset";
        $reqCount = "SELECT COUNT(*) countS FROM souscripteur WHERE nom LIKE '%$nomPrenom%' OR prenom LIKE '%$nomPrenom%'";
    } else {
        $reqsous = "SELECT matricule, nom, prenom, date, typedepiece, situationmatrimoniale, email, celulaire, s.idagence, s.photo FROM agence AS a, souscripteur AS s WHERE a.idagence = s.idagence AND (nom LIKE '%$nomPrenom%' OR prenom LIKE '%$nomPrenom%') AND a.idagence = $agents LIMIT $size OFFSET $offset";
        $reqCount = "SELECT COUNT(*) countS FROM souscripteur WHERE (nom LIKE '%$nomPrenom%' OR prenom LIKE '%$nomPrenom%') AND idagence = $agents";
    }

    $resAg = $PDO->query($reqAg);
    $ress = $PDO->query($reqsous);
    $resCount = $PDO->query($reqCount);
    $tabCount = $resCount->fetch();
    $nbSous = $tabCount['countS'];
    $reste = $nbSous % $size;

    if ($reste == 0) {
        $nbPage = $nbSous / $size;
    } else {
        $nbPage = floor($nbSous / $size) + 1;
    }
?>