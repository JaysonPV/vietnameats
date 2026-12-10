<?php
// creationPanier() et verifierProduitDansPanier() sont dans controller/c-produit.php.

function panier()
{
    $monPanier = verifierPanier($_SESSION['idClient']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idProduit = filter_input(INPUT_POST, 'id_produit', FILTER_VALIDATE_INT);
        if ($monPanier && $idProduit) {
            modifierLigneDuPanier($monPanier['id'], $idProduit, $_POST['action'] ?? '');
        }
        // Redirection après POST : un rafraîchissement ne renvoie pas le formulaire.
        header('Location: /panier/');
        exit();
    }

    $lstProduitPanier = $monPanier ? lignesDuPanier($monPanier['id']) : array();
    $totalTTC = totalTTC($lstProduitPanier);

    require_once('vue/inc/inc.head.php');
    require_once('vue/inc/inc.header.php');
    require_once('vue/panier/v-panier.php');
    require_once('vue/inc/inc.footer.php');
}

function verifierPanier($idClient)
{
    global $bdd;
    $request = $bdd->prepare("SELECT * FROM panier WHERE id_client = :id_client");
    $request->execute(array('id_client' => $idClient));
    return $request->fetch();
}

function lignesDuPanier($idPanier)
{
    global $bdd;
    $request = $bdd->prepare(
        "SELECT produit.id, produit.identifiant, produit.nom, produit.image, produit.prix, produit.id_tva,
                tva.taux, panier_produit.quantite
         FROM panier_produit
         JOIN produit ON produit.id = panier_produit.id_produit
         JOIN tva ON tva.id = produit.id_tva
         WHERE panier_produit.id_panier = :id_panier
         ORDER BY produit.nom"
    );
    $request->execute(array('id_panier' => $idPanier));
    return $request->fetchAll();
}

function prixTTC($prixHT, $tauxTVA)
{
    return round($prixHT * $tauxTVA, 2);
}

function totalTTC($lignes)
{
    $total = 0;
    foreach ($lignes as $ligne) {
        $total += prixTTC($ligne['prix'], $ligne['taux']) * $ligne['quantite'];
    }
    return round($total, 2);
}

function formaterPrix($montant)
{
    return number_format($montant, 2, ',', ' ') . ' €';
}

// Le stock est réservé à l'ajout au panier (voir c-produit.php) : il est rendu quand la quantité baisse.
function modifierLigneDuPanier($idPanier, $idProduit, $action)
{
    global $bdd;
    $request = $bdd->prepare("SELECT quantite FROM panier_produit WHERE id_panier = :id_panier AND id_produit = :id_produit");
    $request->execute(array('id_panier' => $idPanier, 'id_produit' => $idProduit));
    $ligne = $request->fetch();
    if (!$ligne) {
        return;
    }

    $variations = array('plus' => 1, 'moins' => -1, 'supprimer' => -$ligne['quantite']);
    if (!isset($variations[$action])) {
        return;
    }
    $variation = $variations[$action];

    $bdd->beginTransaction();
    if ($variation > 0) {
        $request = $bdd->prepare("UPDATE produit SET stock = stock - 1 WHERE id = :id AND stock > 0");
        $request->execute(array('id' => $idProduit));
        if ($request->rowCount() === 0) {
            $bdd->rollBack();
            return;
        }
    } else {
        $request = $bdd->prepare("UPDATE produit SET stock = stock + :quantite WHERE id = :id");
        $request->execute(array('quantite' => -$variation, 'id' => $idProduit));
    }

    $nouvelleQuantite = $ligne['quantite'] + $variation;
    if ($nouvelleQuantite > 0) {
        $request = $bdd->prepare("UPDATE panier_produit SET quantite = :quantite WHERE id_panier = :id_panier AND id_produit = :id_produit");
        $request->execute(array('quantite' => $nouvelleQuantite, 'id_panier' => $idPanier, 'id_produit' => $idProduit));
    } else {
        $request = $bdd->prepare("DELETE FROM panier_produit WHERE id_panier = :id_panier AND id_produit = :id_produit");
        $request->execute(array('id_panier' => $idPanier, 'id_produit' => $idProduit));
    }
    $bdd->commit();
}

// Après un paiement accepté : les plats sont vendus, le stock reste décompté.
function viderPanier($idPanier)
{
    global $bdd;
    $request = $bdd->prepare("DELETE FROM panier_produit WHERE id_panier = :id_panier");
    $request->execute(array('id_panier' => $idPanier));
}
