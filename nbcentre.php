<?php 
    require_once('identifier.php');
    require_once('connexion.php');

    $nomC = isset($_GET['nomc']) ? $_GET['nomC'] : "";
    $agent = isset($_GET['agent']) ? $_GET['agent'] : "all";

    $size = isset($_GET['size']) ? $_GET['size'] : 6;
    $page = isset($_GET['page']) ? $_GET['page'] : 1;
    $offset = ($page - 1) * $size;

    if ($agent == "all") {
        $req = "SELECT * FROM centredesante
                WHERE nomcentre LIKE '%$nomC%'
                LIMIT $size OFFSET $offset";

        $reqCount = "SELECT COUNT(*) countC FROM centredesante
                    WHERE nomcentre LIKE '%$nomC%'";
    } else {
        $req = "SELECT * FROM centredesante
                WHERE nomcentre LIKE '%$nomC%'
                
                LIMIT $size OFFSET $offset";

        $reqCount = "SELECT COUNT(*) countC FROM centredesante
                    WHERE nomcentre LIKE '%$nomC%'";
                    
    }

    $res = $PDO->query($req);
    $resCount = $PDO->query($reqCount);
    $tabCount = $resCount->fetch();
    $nbC = $tabCount['countC'];
    $reste = $nbC % $size;

    if ($reste == 0) {
        $nbPage = $nbC / $size;
    } else {
        $nbPage = floor($nbC / $size) + 1;
    }
?>