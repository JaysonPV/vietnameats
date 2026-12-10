<?php
// Contrat commun de l'API : requêtes POST avec le jeton dans le champ HTTP_AUTHORIZATION, réponses JSON.

function exigerRequeteApiAutorisee()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        repondreJson(405, array('message' => 'Méthode non autorisée'));
    }
    $jeton = $_POST['HTTP_AUTHORIZATION'] ?? '';
    if (!is_string($jeton) || !hash_equals(lireConfig('API_TOKEN'), $jeton)) {
        repondreJson(401, array('message' => 'Jeton invalide'));
    }
}

function idDemande()
{
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    return $id ?: null;
}

function repondreJson($codeHttp, $donnees)
{
    http_response_code($codeHttp);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}
