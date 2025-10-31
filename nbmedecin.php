<?php
require_once('identifier.php');
require_once('connexion.php');

$nomPrenom = isset($_GET['nomPrenom']) ? $_GET['nomPrenom'] : "";
$idcentre = isset($_GET['idcentre']) ? $_GET['idcentre'] : "0";
$size = isset($_GET['size']) ? $_GET['size'] : 6;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $size;

try {
    $reqS = "SELECT * FROM centredesante";
    $stmtS = $PDO->query($reqS);

    if ($idcentre == 0) {
        $reqB = $PDO->prepare("SELECT s.idmedecin, s.nom, s.prenom, s.specialite, s.email, s.cellulaire, s.idcentre,s.photo
                               FROM centredesante AS a, medecin AS s 
                               WHERE a.idcentre = s.idcentre 
                               AND (s.nom LIKE :nomPrenom OR s.prenom LIKE :nomPrenom)
                               LIMIT :size OFFSET :offset");
        $reqB->bindValue(':nomPrenom', '%' . $nomPrenom . '%', PDO::PARAM_STR);
        $reqB->bindValue(':size', (int) $size, PDO::PARAM_INT);
        $reqB->bindValue(':offset', (int) $offset, PDO::PARAM_INT);

        $reqCount = $PDO->prepare("SELECT COUNT(*) countS 
                                   FROM medecin 
                                   WHERE nom LIKE :nomPrenom OR prenom LIKE :nomPrenom");
        $reqCount->bindValue(':nomPrenom', '%' . $nomPrenom . '%', PDO::PARAM_STR);
    } else {
        $reqB = $PDO->prepare("SELECT s.idmedecin, s.nom, s.prenom, s.specialite, s.email, s.cellulaire, s.idcentre,s.photo 
                               FROM centredesante AS a, medecin AS s 
                               WHERE a.idcentre = s.idcentre 
                               AND (s.nom LIKE :nomPrenom OR s.prenom LIKE :nomPrenom)
                               AND a.idcentre = :idcentre
                               LIMIT :size OFFSET :offset");
        $reqB->bindValue(':nomPrenom', '%' . $nomPrenom . '%', PDO::PARAM_STR);
        $reqB->bindValue(':idcentre', $idcentre, PDO::PARAM_INT);
        $reqB->bindValue(':size', (int) $size, PDO::PARAM_INT);
        $reqB->bindValue(':offset', (int) $offset, PDO::PARAM_INT);

        $reqCount = $PDO->prepare("SELECT COUNT(*) countS 
                                   FROM medecin 
                                   WHERE (nom LIKE :nomPrenom OR prenom LIKE :nomPrenom)
                                   AND idcentre = :idcentre");
        $reqCount->bindValue(':nomPrenom', '%' . $nomPrenom . '%', PDO::PARAM_STR);
        $reqCount->bindValue(':idcentre', $idcentre, PDO::PARAM_INT);
    }

    $reqB->execute();
    $reqCount->execute();

    $medecins = $reqB->fetchAll(PDO::FETCH_ASSOC);
    $tabCount = $reqCount->fetch(PDO::FETCH_ASSOC);
    $nbB = $tabCount['countS'];
    $nbPage = ceil($nbB / $size);

} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
?>