<?php
// Reçoit le formulaire d'inscription (POST) et l'enregistre dans la base.

require __DIR__ . '/connexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    repondre(['erreur' => 'Méthode non permise.'], 405);
}

function champ(string $nom): string
{
    $valeur = $_POST[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

$nom = champ('nom');
$prenom = champ('prenom');
$courriel = strtolower(champ('courriel'));
$programme = champ('programme');
$sessions = filter_var(champ('session'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 12]]);
$activite = champ('activite');
$participation = champ('participation');
$commentaire = champ('commentaire');
$preferences = array_intersect(['rappel', 'infolettre'], (array) ($_POST['preferences'] ?? []));

// On revérifie tout ici : la validation du navigateur peut être contournée.
if (!preg_match('/^.{1,40}$/u', $nom) || !preg_match('/^.{1,40}$/u', $prenom)) {
    repondre(['erreur' => 'Le nom et le prénom sont obligatoires (40 caractères maximum).'], 422);
}
if (!filter_var($courriel, FILTER_VALIDATE_EMAIL) || substr($courriel, -8) !== '@uqtr.ca') {
    repondre(['erreur' => 'Veuillez utiliser une adresse courriel valide se terminant par @uqtr.ca.'], 422);
}
if (!in_array($programme, ['', 'informatique', 'genie', 'administration', 'sciences', 'autre'], true)) {
    repondre(['erreur' => "Ce programme d'études n'existe pas."], 422);
}
if ($sessions === false) {
    repondre(['erreur' => 'Le nombre de sessions doit être entre 0 et 12.'], 422);
}
if (!isset(ACTIVITES[$activite])) {
    repondre(['erreur' => 'Veuillez choisir une activité.'], 422);
}
if (!in_array($participation, ['seul', 'groupe'], true)) {
    repondre(['erreur' => 'Veuillez indiquer comment tu participes.'], 422);
}
// Les retours de ligne sont envoyés en \r\n, mais le navigateur les compte pour un caractère.
$commentaire = str_replace("\r\n", "\n", $commentaire);
if (!preg_match('/^.{0,300}$/us', $commentaire)) {
    repondre(['erreur' => 'Le commentaire est trop long (300 caractères maximum).'], 422);
}

try {
    // INSERT OR IGNORE : la même personne ne peut pas s'inscrire deux fois à la même activité.
    $requete = connexion()->prepare('INSERT OR IGNORE INTO inscriptions
        (nom, prenom, courriel, programme, sessions, activite, participation,
         preferences, commentaire, date_inscription, texte_recherche)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $requete->execute([
        $nom, $prenom, $courriel, $programme, $sessions, $activite, $participation,
        implode(',', $preferences), $commentaire, date('Y-m-d H:i:s'),
        normaliser($prenom . ' ' . $nom . ' ' . ACTIVITES[$activite]),
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    repondre(['erreur' => "L'inscription n'a pas pu être enregistrée. Réessaie plus tard."], 500);
}

if ($requete->rowCount() === 0) {
    repondre(['erreur' => 'Ce courriel est déjà inscrit à cette activité.'], 409);
}

repondre(['message' => "Merci $prenom ! Ton inscription à « " . ACTIVITES[$activite] . ' » a bien été enregistrée.'], 201);
