<?php

function testProduit()
{
    global $bdd;
    $lstRetour = array();

    $request = $bdd->query("SELECT * FROM produit");
    $lstProduit = $request->fetchAll(); // Récupérer toutes les lignes de résultat

    foreach ($lstProduit as $unProduit) {
        $quantite = rand(0, 10);
        $lstRetour = execTestPdt($unProduit, $quantite, $lstRetour);
    }
    $lstRetour = execTestPdt(1, 1, $lstRetour);
    $lstRetour = execTestPdt(1, 0, $lstRetour);

    $request = $bdd->prepare("INSERT INTO test(datetest,contenu,page) VALUES (:datetest, :contenu, :page)");
    $request->execute(array(
        'datetest' => date('Y-m-d H:i:s'),
        'contenu' => json_encode($lstRetour),
        'page' => 'cTestProduit'
    ));
}

function execTestPdt($unProduit, $quantite, $lstRetour)
{
    $retour = ajouterAuPanier($unProduit, $quantite);

    if(!isset($unProduit['id']) || !$unProduit['id']){
        unset($unProduit);
        $unProduit['id'] = 0;
        $unProduit['nom'] = "Test produit invalide";
    }
    $temp=array(
        "id"=>$unProduit['id'],
        "nom"=>$unProduit['nom'],
        "quantite"=>$quantite,
        "retour"=>$retour
    );

    array_push($lstRetour,$temp);
    return $lstRetour;
}

function produit_test() {
    global $bdd;
    // Traitement

    $request = $bdd->query("SELECT * FROM produit");
    $mesProduits = $request->fetchAll(); // Récupérer toutes les lignes de résultat

    $quantite = rand(0,10);

    // Vérifier l'existence du panier pour le client
    $monPanier = verifierPanier($_SESSION['idClient']);

    if (!$monPanier) {
        // Créer un nouveau panier si aucun n'existe
        $monPanier = creationPanier($_SESSION['idClient']);
    }

    if ($monPanier) {
        foreach ($mesProduits as $unProduit) {
            if ($unProduit['stock'] >= $quantite) {
                // Déduire la quantité du stock
                $nouveauStock = $unProduit['stock'] - $quantite;
                $request = $bdd->prepare("UPDATE produit SET stock = :stock WHERE id = :id");
                $request->execute(array(
                    "stock" => $nouveauStock,
                    "id" => $unProduit['id']
                ));

                // Vérifier si le produit est déjà dans le panier
                $inPanier = verifierProduitDansPanier($monPanier['id'], $unProduit['id']);

                if ($inPanier) {
                    // Mettre à jour la quantité du produit dans le panier
                    $request = $bdd->prepare("UPDATE panier_produit SET quantite = quantite + :quantite WHERE id_panier = :id_panier AND id_produit = :id_produit");
                    $request->execute(array(
                        "quantite" => $quantite,
                        "id_panier" => $monPanier['id'],
                        "id_produit" => $unProduit['id']
                    ));
                    if($request->rowCount()){
                        $request = $bdd->prepare("UPDATE panier_produit SET quantite = quantite - :quantite WHERE id_panier = :id_panier AND id_produit = :id_produit");
                        $request->execute(array(
                            "quantite" => $quantite,
                            "id_panier" => $monPanier['id'],
                            "id_produit" => $unProduit['id']
                        ));
                        $tabResultat = $unProduit['id'] . " " . $unProduit['nom'] ." réussite";
                    } else {
                        $tabResultat = $unProduit['id'] . " " . $unProduit['nom'] ." échec";
                    }
                } else {
                    // Ajouter le produit au panier
                    $request = $bdd->prepare("INSERT INTO panier_produit(id_panier, id_produit, quantite) VALUES (:id_panier, :id_produit, :quantite)");
                    $request->execute(array(
                        "id_panier" => $monPanier['id'],
                        "id_produit" => $unProduit['id'],
                        "quantite" => $quantite
                    ));
                    if($bdd->lastInsertId()){
                        $request = $bdd->prepare("DELETE FROM panier_produit WHERE id_panier = :id_panier AND id_produit = :id_produit");
                        $request->execute(array(
                            "id_panier" => $monPanier['id'],
                            "id_produit" => $unProduit['id']
                        ));
                        $tabResultat = $unProduit['id'] . " " . $unProduit['nom'] ." réussite";
                    } else {
                        $tabResultat = $unProduit['id'] . " " . $unProduit['nom'] ." échec";
                    }
                }
                $request = $bdd->prepare("INSERT INTO test(datetest, contenu, page) VALUES (CURRENT_DATE, :contenu, :page)");
                $request->execute(array(
                    ":contenu"=>$tabResultat,
                    ":page"=>"CtestProduit"
                ));
            } else {
                // Afficher un message d'erreur si le stock est insuffisant
                $erreur = 'Stock insuffisant pour ce produit !';
            }
        }
    }
}
