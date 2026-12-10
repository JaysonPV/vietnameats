<?php
// Pages où la banque renvoie le client. Elles affichent l'issue ; le statut payé vient de paiementinfo().

function effectue()
{
    $monPanier = verifierPanier($_SESSION['idClient']);
    if ($monPanier) {
        viderPanier($monPanier['id']);
    }
    afficherRetourPaiement(array(
        'classe' => 'retour--accepte',
        'icone' => 'fa-circle-check',
        'titre' => 'Merci pour votre commande !',
        'message' => 'Votre paiement a bien été accepté. Nous préparons vos plats avec soin.',
        'lien' => array('href' => '/', 'libelle' => 'Retour à l’accueil'),
    ));
}

function annule()
{
    if (isset($_SESSION['idCommande'])) {
        changerStatutCommande($_SESSION['idCommande'], STATUT_COMMANDE_ANNULEE);
    }
    afficherRetourPaiement(array(
        'classe' => 'retour--annule',
        'icone' => 'fa-circle-xmark',
        'titre' => 'Paiement annulé',
        'message' => 'Vous avez annulé le paiement. Votre panier est conservé.',
        'lien' => array('href' => '/panier/', 'libelle' => 'Revenir au panier'),
    ));
}

function refuse()
{
    afficherRetourPaiement(array(
        'classe' => 'retour--refuse',
        'icone' => 'fa-triangle-exclamation',
        'titre' => 'Paiement refusé',
        'message' => 'La banque a refusé le paiement. Aucun montant n’a été débité.',
        'lien' => array('href' => '/panier/', 'libelle' => 'Réessayer depuis le panier'),
    ));
}

function attente()
{
    afficherRetourPaiement(array(
        'classe' => 'retour--attente',
        'icone' => 'fa-hourglass-half',
        'titre' => 'Paiement en attente',
        'message' => 'La banque traite encore votre paiement. Vous recevrez une confirmation par e-mail.',
        'lien' => array('href' => '/', 'libelle' => 'Retour à l’accueil'),
    ));
}

function afficherRetourPaiement($retour)
{
    $reference = isset($_SESSION['idCommande']) ? referencePaiement($_SESSION['idCommande']) : null;

    require_once('vue/inc/inc.head.php');
    require_once('vue/inc/inc.header.php');
    require_once('vue/paiement/v-paiementretour.php');
    require_once('vue/inc/inc.footer.php');
}
