<?php
// Fonctions communes : connexion à la base SQLite, texte de recherche, réponse JSON.

ini_set('display_errors', '0'); // une erreur affichée rendrait le JSON illisible
date_default_timezone_set('America/Toronto');

const ACTIVITES = [
    'conference' => "Conférence : l'IA en éducation",
    'atelier'    => 'Atelier CV et entrevue',
    'soccer'     => 'Tournoi de soccer intérieur',
    'culture'    => 'Soirée culturelle internationale',
    'benevolat'  => 'Collecte de denrées (bénévolat)',
];

// Ouvre la base. Le fichier et la table sont créés à la première utilisation.
function connexion(): PDO
{
    $bd = new PDO('sqlite:' . __DIR__ . '/../data/campushub.sqlite');
    $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $bd->exec("CREATE TABLE IF NOT EXISTS inscriptions (
        id               INTEGER PRIMARY KEY AUTOINCREMENT,
        nom              TEXT NOT NULL,
        prenom           TEXT NOT NULL,
        courriel         TEXT NOT NULL,
        programme        TEXT NOT NULL,
        sessions         INTEGER NOT NULL,
        activite         TEXT NOT NULL,
        participation    TEXT NOT NULL,
        preferences      TEXT NOT NULL,
        commentaire      TEXT NOT NULL,
        date_inscription TEXT NOT NULL,
        texte_recherche  TEXT NOT NULL,
        UNIQUE (courriel, activite)
    )");

    return $bd;
}

// Enlève accents et majuscules, pour que « elodie » trouve « Élodie ».
function normaliser(string $texte): string
{
    return strtolower(strtr($texte, [
        'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ã' => 'a',
        'À' => 'a', 'Â' => 'a', 'Ä' => 'a', 'Á' => 'a', 'Ã' => 'a',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'É' => 'e', 'È' => 'e', 'Ê' => 'e', 'Ë' => 'e',
        'î' => 'i', 'ï' => 'i', 'í' => 'i', 'Î' => 'i', 'Ï' => 'i', 'Í' => 'i',
        'ô' => 'o', 'ö' => 'o', 'ó' => 'o', 'õ' => 'o',
        'Ô' => 'o', 'Ö' => 'o', 'Ó' => 'o', 'Õ' => 'o',
        'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ú' => 'u',
        'Ù' => 'u', 'Û' => 'u', 'Ü' => 'u', 'Ú' => 'u',
        'ç' => 'c', 'Ç' => 'c', 'ñ' => 'n', 'Ñ' => 'n',
        'œ' => 'oe', 'Œ' => 'oe', 'æ' => 'ae', 'Æ' => 'ae', '’' => "'",
    ]));
}

// Envoie une réponse JSON et arrête le script.
function repondre(array $donnees, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    exit;
}
