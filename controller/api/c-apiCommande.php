<?php

require_once __DIR__ . '/c-api.php';

function APICommande()
{
    global $bdd;
    exigerRequeteApiAutorisee();
    $id = idDemande();
    if ($id === null) {
        repondreJson(200, $bdd->query("SELECT * FROM commande ORDER BY id DESC")->fetchAll());
    }

    $request = $bdd->prepare("SELECT * FROM commande WHERE id = :id");
    $request->execute(array('id' => $id));
    $commande = $request->fetch();
    if (!$commande) {
        repondreJson(404, array('message' => 'Commande non trouvée'));
    }
    $commande['produits'] = lignesDeCommande($id);
    repondreJson(200, $commande);
}
