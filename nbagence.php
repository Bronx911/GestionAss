<?php 
    require_once('identifier.php');
    require_once('connexion.php');

    $noma = isset($_GET['noma']) ? $_GET['noma'] : "";
    $agent = isset($_GET['agent']) ? $_GET['agent'] : "all";

    $size = isset($_GET['size']) ? $_GET['size'] : 6;
    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $offset = ($page - 1) * $size;

    if ($agent == "all") {
        $req = "SELECT * FROM agence
                WHERE nom_agence LIKE '%$noma%'
                LIMIT $size OFFSET $offset";

        $reqCount = "SELECT COUNT(*) countF FROM agence
                    WHERE nom_agence LIKE '%$noma%'";
    } else {
        $req = "SELECT * FROM agence
                WHERE nom_agence LIKE '%$noma%'
                AND ville = '$agent'
                LIMIT $size OFFSET $offset";

        $reqCount = "SELECT COUNT(*) countF FROM agence
                    WHERE nom_agence LIKE '%$noma%'
                    AND ville = '$agent'";
    }

    $res = $PDO->query($req);
    $resCount = $PDO->query($reqCount);
    $tabCount = $resCount->fetch();
    $nbAg = $tabCount['countF'];
    $reste = $nbAg % $size;

    if ($reste == 0) {
        $nbPage = $nbAg / $size;
    } else {
        $nbPage = floor($nbAg / $size) + 1;
    }
?>