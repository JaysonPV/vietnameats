<?php
// Toute la configuration vient de l'environnement : aucun secret dans le dépôt (voir .env.example).

const FICHIER_ENV = __DIR__ . '/../.env';

function chargerFichierEnv($chemin)
{
    if (!is_file($chemin)) {
        return;
    }
    foreach (file($chemin, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $ligne) {
        $ligne = trim($ligne);
        if (str_starts_with($ligne, '#') || !str_contains($ligne, '=')) {
            continue;
        }
        [$nom, $valeur] = array_map('trim', explode('=', $ligne, 2));
        // Une variable déjà définie par le serveur garde la priorité sur le fichier.
        if (getenv($nom) === false) {
            putenv("$nom=$valeur");
        }
    }
}

function lireConfig($nom)
{
    $valeur = getenv($nom);
    if ($valeur === false || $valeur === '') {
        throw new RuntimeException("Variable d'environnement manquante : $nom (voir .env.example).");
    }
    return $valeur;
}

function urlAbsolue($chemin)
{
    return rtrim(lireConfig('APP_URL'), '/') . $chemin;
}

chargerFichierEnv(FICHIER_ENV);
