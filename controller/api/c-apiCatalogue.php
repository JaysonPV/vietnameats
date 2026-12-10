<?php

require_once __DIR__ . '/c-api.php';

function APIListe()
{
    global $bdd;
    exigerRequeteApiAutorisee();
    $request = $bdd->query(
        "SELECT produit.id, produit.identifiant, produit.nom, produit.description, produit.prix, tva.taux, produit.stock, produit.image
         FROM produit JOIN tva ON tva.id = produit.id_tva
         WHERE produit.statut = 1"
    );
    repondreJson(200, $request->fetchAll());
}
