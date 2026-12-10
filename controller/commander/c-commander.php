<?php

const STATUT_COMMANDE_EN_ATTENTE = 1;
const STATUT_COMMANDE_PAYEE = 2;
const STATUT_COMMANDE_REFUSEE = 3;
const STATUT_COMMANDE_ANNULEE = 4;

const CHAMPS_FACTURATION = array('nom', 'prenom', 'email', 'telephone', 'adresse', 'complement', 'code_postal', 'ville');
const CHAMPS_FACULTATIFS = array('complement');

function commander()
{
    $monPanier = verifierPanier($_SESSION['idClient']);
    $lstProduitPanier = $monPanier ? lignesDuPanier($monPanier['id']) : array();
    if (empty($lstProduitPanier)) {
        header('Location: /panier/');
        exit();
    }

    $valeurs = array();
    $erreurs = array();
    $livraisonDifferente = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $livraisonDifferente = isset($_POST['livraison_differente']);
        $valeurs = lireAdresse('');
        $erreurs = validerAdresse($valeurs, '');
        if ($livraisonDifferente) {
            $valeurs += lireAdresse('_livraison');
            $erreurs += validerAdresse($valeurs, '_livraison');
        }

        if (empty($erreurs)) {
            $_SESSION['idCommande'] = enregistrerCommande($valeurs, $livraisonDifferente, $lstProduitPanier);
            header('Location: /paiement/');
            exit();
        }
    }

    $totalTTC = totalTTC($lstProduitPanier);

    require_once('vue/inc/inc.head.php');
    require_once('vue/inc/inc.header.php');
    require_once('vue/commander/v-commander.php');
    require_once('vue/inc/inc.footer.php');
}

function lireAdresse($suffixe)
{
    $adresse = array();
    foreach (CHAMPS_FACTURATION as $champ) {
        $adresse[$champ . $suffixe] = trim($_POST[$champ . $suffixe] ?? '');
    }
    return $adresse;
}

function validerAdresse($valeurs, $suffixe)
{
    $erreurs = array();
    foreach (CHAMPS_FACTURATION as $champ) {
        $nom = $champ . $suffixe;
        if ($valeurs[$nom] === '' && !in_array($champ, CHAMPS_FACULTATIFS, true)) {
            $erreurs[$nom] = 'Champ obligatoire.';
        }
    }
    if (!isset($erreurs['email' . $suffixe]) && !filter_var($valeurs['email' . $suffixe], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email' . $suffixe] = 'Adresse e-mail invalide.';
    }
    if (!isset($erreurs['code_postal' . $suffixe]) && !preg_match('/^\d{5}$/', $valeurs['code_postal' . $suffixe])) {
        $erreurs['code_postal' . $suffixe] = 'Code postal à 5 chiffres.';
    }
    return $erreurs;
}

function enregistrerCommande($valeurs, $livraisonDifferente, $lstProduitPanier)
{
    global $bdd;
    $suffixeLivraison = $livraisonDifferente ? '_livraison' : '';
    $parametres = array('id_client' => $_SESSION['idClient']);
    foreach (CHAMPS_FACTURATION as $champ) {
        $parametres[$champ] = $valeurs[$champ];
        $parametres[$champ . '_livraison'] = $valeurs[$champ . $suffixeLivraison];
    }
    $parametres['statut'] = STATUT_COMMANDE_EN_ATTENTE;

    $bdd->beginTransaction();
    $request = $bdd->prepare(
        "INSERT INTO commande(id_client, nom, prenom, email, telephone, adresse, complement, code_postal, ville,
            nom_livraison, prenom_livraison, email_livraison, telephone_livraison, adresse_livraison,
            complement_livraison, code_postal_livraison, ville_livraison, date_creation, date_visibilite, statut)
         VALUES (:id_client, :nom, :prenom, :email, :telephone, :adresse, :complement, :code_postal, :ville,
            :nom_livraison, :prenom_livraison, :email_livraison, :telephone_livraison, :adresse_livraison,
            :complement_livraison, :code_postal_livraison, :ville_livraison, NOW(), NOW(), :statut)"
    );
    $request->execute($parametres);
    $idCommande = $bdd->lastInsertId();

    $request = $bdd->prepare(
        "INSERT INTO commande_produit(id_commande, id_produit, quantite, prix_unitaire, id_tva)
         VALUES (:id_commande, :id_produit, :quantite, :prix_unitaire, :id_tva)"
    );
    foreach ($lstProduitPanier as $ligne) {
        $request->execute(array(
            'id_commande' => $idCommande,
            'id_produit' => $ligne['id'],
            'quantite' => $ligne['quantite'],
            'prix_unitaire' => $ligne['prix'],
            'id_tva' => $ligne['id_tva'],
        ));
    }
    $bdd->commit();

    return $idCommande;
}

function commandeDuClient($idCommande, $idClient)
{
    global $bdd;
    $request = $bdd->prepare("SELECT * FROM commande WHERE id = :id AND id_client = :id_client");
    $request->execute(array('id' => $idCommande, 'id_client' => $idClient));
    return $request->fetch();
}

function lignesDeCommande($idCommande)
{
    global $bdd;
    $request = $bdd->prepare(
        "SELECT produit.nom, commande_produit.quantite, commande_produit.prix_unitaire AS prix, tva.taux
         FROM commande_produit
         JOIN produit ON produit.id = commande_produit.id_produit
         JOIN tva ON tva.id = commande_produit.id_tva
         WHERE commande_produit.id_commande = :id_commande"
    );
    $request->execute(array('id_commande' => $idCommande));
    return $request->fetchAll();
}

function changerStatutCommande($idCommande, $statut)
{
    global $bdd;
    // Seule une commande en attente change de statut : une notification rejouée ne modifie rien.
    $request = $bdd->prepare("UPDATE commande SET statut = :statut WHERE id = :id AND statut = :en_attente");
    $request->execute(array('statut' => $statut, 'id' => $idCommande, 'en_attente' => STATUT_COMMANDE_EN_ATTENTE));
}
