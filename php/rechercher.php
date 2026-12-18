<?php
// Renvoie les inscriptions qui correspondent au texte tapé : rechercher.php?q=awa
// La recherche est publique : on ne renvoie jamais le courriel ni le commentaire.

require __DIR__ . '/connexion.php';

$q = $_GET['q'] ?? '';
$q = is_string($q) ? trim(substr($q, 0, 100)) : '';

if ($q === '') {
    repondre([]);
}

// Chaque mot tapé doit être présent, peu importe l'ordre.
$mots = preg_split('/\s+/', normaliser($q));
$conditions = [];
$valeurs = [];
foreach ($mots as $mot) {
    $conditions[] = "texte_recherche LIKE ? ESCAPE '\\'";
    $valeurs[] = '%' . addcslashes($mot, '\\%_') . '%';
}

try {
    $requete = connexion()->prepare('SELECT prenom, nom, activite FROM inscriptions WHERE '
        . implode(' AND ', $conditions) . ' ORDER BY id DESC LIMIT 8');
    $requete->execute($valeurs);
    $inscriptions = $requete->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    repondre(['erreur' => 'La recherche est indisponible.'], 500);
}

foreach ($inscriptions as &$inscription) {
    $inscription['activiteNom'] = ACTIVITES[$inscription['activite']] ?? $inscription['activite'];
}
unset($inscription);

repondre($inscriptions);
