<?php
require_once('identifier.php');
require_once('connexion.php');

$nomPrenom = isset($_GET['nomPrenom']) ? $_GET['nomPrenom'] : "";
$matricule = isset($_GET['matricule']) ? $_GET['matricule'] : "0";
$size = isset($_GET['size']) ? $_GET['size'] : 6;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $size;

try {
    $reqS = "SELECT * FROM souscripteur";
    $stmtS = $PDO->query($reqS);

    if ($matricule == 0) {
        $reqB = $PDO->prepare("SELECT s.idbeneficiaire, s.nom, s.prenom, s.sexe, s.adresse, s.matricule, s.photo  
                               FROM souscripteur AS a, beneficiaire AS s 
                               WHERE a.matricule = s.matricule 
                               AND (s.nom LIKE :nomPrenom OR s.prenom LIKE :nomPrenom)
                               LIMIT :size OFFSET :offset");
        $reqB->bindValue(':nomPrenom', '%' . $nomPrenom . '%', PDO::PARAM_STR);
        $reqB->bindValue(':size', (int) $size, PDO::PARAM_INT);
        $reqB->bindValue(':offset', (int) $offset, PDO::PARAM_INT);

        $reqCount = $PDO->prepare("SELECT COUNT(*) countS 
                                   FROM beneficiaire 
                                   WHERE nom LIKE :nomPrenom OR prenom LIKE :nomPrenom");
        $reqCount->bindValue(':nomPrenom', '%' . $nomPrenom . '%', PDO::PARAM_STR);
    } else {
        $reqB = $PDO->prepare("SELECT s.idbeneficiaire, s.nom, s.prenom, s.sexe, s.adresse, s.matricule, s.photo  
                               FROM souscripteur AS a, beneficiaire AS s 
                               WHERE a.matricule = s.matricule 
                               AND (s.nom LIKE :nomPrenom OR s.prenom LIKE :nomPrenom)
                               AND a.matricule = :matricule
                               LIMIT :size OFFSET :offset");
        $reqB->bindValue(':nomPrenom', '%' . $nomPrenom . '%', PDO::PARAM_STR);
        $reqB->bindValue(':matricule', $matricule, PDO::PARAM_INT);
        $reqB->bindValue(':size', (int) $size, PDO::PARAM_INT);
        $reqB->bindValue(':offset', (int) $offset, PDO::PARAM_INT);

        $reqCount = $PDO->prepare("SELECT COUNT(*) countS 
                                   FROM beneficiaire 
                                   WHERE (nom LIKE :nomPrenom OR prenom LIKE :nomPrenom)
                                   AND matricule = :matricule");
        $reqCount->bindValue(':nomPrenom', '%' . $nomPrenom . '%', PDO::PARAM_STR);
        $reqCount->bindValue(':matricule', $matricule, PDO::PARAM_INT);
    }

    $reqB->execute();
    $reqCount->execute();

    $beneficiaires = $reqB->fetchAll(PDO::FETCH_ASSOC);
    $tabCount = $reqCount->fetch(PDO::FETCH_ASSOC);
    $nbB = $tabCount['countS'];
    $nbPage = ceil($nbB / $size);

} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
?>