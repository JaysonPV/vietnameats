<?php

require_once __DIR__ . '/c-api.php';

function APIPaiement()
{
    global $bdd;
    exigerRequeteApiAutorisee();
    $id = idDemande();
    if ($id === null) {
        repondreJson(200, $bdd->query("SELECT * FROM paiements ORDER BY id DESC")->fetchAll());
    }

    $request = $bdd->prepare("SELECT * FROM paiements WHERE id = :id");
    $request->execute(array('id' => $id));
    $paiement = $request->fetch();
    if (!$paiement) {
        repondreJson(404, array('message' => 'Paiement non trouvé'));
    }
    repondreJson(200, $paiement);
}
