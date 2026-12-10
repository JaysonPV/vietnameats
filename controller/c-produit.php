<?php

function produit() {
    global $bdd;
    // Traitement : avant tout affichage, pour que la redirection après ajout au panier fonctionne.

    if (isset($_GET['identifiant']) && $_GET['identifiant']) {
        $request = $bdd->prepare("SELECT produit.*, tva.taux FROM produit JOIN tva ON tva.id = produit.id_tva WHERE identifiant = :identifiant AND statut = 1");
        $request->execute(array('identifiant' => $_GET['identifiant']));
        $monProduit = $request->fetch();

        if ($monProduit && $_SERVER['REQUEST_METHOD'] === 'POST') {
            // Définir les options de validation
            $options = array(
                'options' => array(
                    'min_range' => 1,
                    'max_range' => $monProduit['stock']
                )
            );

            // Sécuriser la quantité
            $quantite = filter_input(INPUT_POST, 'quantite', FILTER_VALIDATE_INT, $options);

            if ($quantite === false) {
                $erreur = 'Quantité invalide!';
            } else {
                // Vérifier l'existence du panier pour le client
                $monPanier = verifierPanier($_SESSION['idClient']);

                if (!$monPanier) {
                    // Créer un nouveau panier si aucun n'existe
                    $monPanier = creationPanier($_SESSION['idClient']);
                }

                if ($monPanier) {
                    // Vérifier si le stock est suffisant
                    if ($monProduit['stock'] >= $quantite) {
                        // Déduire la quantité du stock
                        $nouveauStock = $monProduit['stock'] - $quantite;
                        $request = $bdd->prepare("UPDATE produit SET stock = :stock WHERE id = :id");
                        $request->execute(array(
                            "stock" => $nouveauStock,
                            "id" => $monProduit['id']
                        ));

                        // Vérifier si le produit est déjà dans le panier
                        $inPanier = verifierProduitDansPanier($monPanier['id'], $monProduit['id']);

                        if ($inPanier) {
                            // Mettre à jour la quantité du produit dans le panier
                            $request = $bdd->prepare("UPDATE panier_produit SET quantite = quantite + :quantite WHERE id_panier = :id_panier AND id_produit = :id_produit");
                            $request->execute(array(
                                "quantite" => $quantite,
                                "id_panier" => $monPanier['id'],
                                "id_produit" => $monProduit['id']
                            ));
                        } else {
                            // Ajouter le produit au panier
                            $request = $bdd->prepare("INSERT INTO panier_produit(id_panier, id_produit, quantite) VALUES (:id_panier, :id_produit, :quantite)");
                            $request->execute(array(
                                "id_panier" => $monPanier['id'],
                                "id_produit" => $monProduit['id'],
                                "quantite" => $quantite
                            ));
                        }

                        $_SESSION['messagePanier'] = $monProduit['nom'] . ' a été ajouté à votre panier.';
                        // Redirection pour réactualiser la page
                        header("Location: " . $_SERVER['REQUEST_URI']);
                        exit();
                    } else {
                        // Afficher un message d'erreur si le stock est insuffisant
                        $erreur = 'Stock insuffisant pour ce produit !';
                    }
                }
            }
        }

        require_once('vue/inc/inc.head.php');
        require_once('vue/inc/inc.header.php');
        unProduit($monProduit, isset($erreur) ? $erreur : null);
    } else {
        $request = $bdd->query("SELECT produit.*, tva.taux FROM produit JOIN tva ON tva.id = produit.id_tva WHERE statut = 1");
        $lstProduit = $request->fetchAll();
        require_once('vue/inc/inc.head.php');
        require_once('vue/inc/inc.header.php');
        lstProduit($lstProduit);
    }

    require_once('vue/inc/inc.footer.php');
}

function unProduit($monProduit, $erreur = null) {
    require_once('vue/produit/v-produit.php');
}

function verifierProduitDansPanier($id_panier, $id_produit) {
    global $bdd;
    $request = $bdd->prepare("SELECT COUNT(*) AS count FROM panier_produit WHERE id_panier = :id_panier AND id_produit = :id_produit");
    $request->execute(array(
        "id_panier" => $id_panier,
        "id_produit" => $id_produit
    ));
    $result = $request->fetch();
    return ($result['count'] > 0) ? true : false;
}

function creationPanier($idClient) {
    global $bdd;
    // Création d'un nouveau panier pour le client
    $request = $bdd->prepare("INSERT INTO panier (id_client) VALUES (:id_client)");
    $request->execute(array(
        "id_client" => $idClient
    ));
    // Récupération de l'ID du panier créé
    $idPanier = $bdd->lastInsertId();
    return array("id" => $idPanier);
}

function monProduit($monProduit) {
    require_once('vue/produit/v-produit.php');
}

function lstProduit($lstProduit) {
    require_once('vue/produit/v-lstProduit.php');
}

function ajouterAuPanier($monProduit, $quantite)
{
    global $bdd;
    try {
        if (isset($monProduit['id']) && $monProduit['id'] && $quantite){
            $monPanier = verifierPanier($_SESSION['idClient']);

            if (!$monPanier) {
                // Créer un nouveau panier si aucun n'existe
                $monPanier = creationPanier($_SESSION['idClient']);
            }

            if ($monPanier) {
// Vérifier si le stock est suffisant
                if ($monProduit['stock'] >= $quantite) {
                    // Déduire la quantité du stockp
                    $nouveauStock = $monProduit['stock'] - $quantite;
                    $request = $bdd->prepare("UPDATE produit SET stock = :stock WHERE id = :id");
                    $request->execute(array(
                        "stock" => $nouveauStock,
                        "id" => $monProduit['id']
                    ));

                    // Vérifier si le produit est déjà dans le panier
                    $inPanier = verifierProduitDansPanier($monPanier['id'], $monProduit['id']);

                    if ($inPanier) {
                        // Mettre à jour la quantité du produit dans le panier
                        $request = $bdd->prepare("UPDATE panier_produit SET quantite = quantite + :quantite WHERE id_panier = :id_panier AND id_produit = :id_produit");
                        $request->execute(array(
                            "quantite" => $quantite,
                            "id_panier" => $monPanier['id'],
                            "id_produit" => $monProduit['id']
                        ));
                        if($bdd->errorCode() == '00000') return 1;
                        else return 0;
                    } else {
                        // Ajouter le produit au panier
                        $request = $bdd->prepare("INSERT INTO panier_produit(id_panier, id_produit, quantite) VALUES (:id_panier, :id_produit, :quantite)");
                        $request->execute(array(
                            "id_panier" => $monPanier['id'],
                            "id_produit" => $monProduit['id'],
                            "quantite" => $quantite
                        ));
                        if($bdd->errorCode() == '00000') return 1;
                        else return 0;
                    }
                }
            }else return 0;
        }else return 0;
    }catch(Exception $ex){
        return 0;
    }
}
?>
