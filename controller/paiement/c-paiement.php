<?php
// Paiement par redirection vers la plateforme e-Transactions du Crédit Agricole.

const PREFIXE_REFERENCE = 'vietnameats-';
const DEVISE_EURO = '978';
const CENTIMES_PAR_EURO = 100;
// Variables renvoyées par la banque ; la signature (K) doit rester la dernière.
const VARIABLES_RETOUR_BANQUE = 'Mt:M;Ref:R;Auto:A;Erreur:E;Carte:j;Heure:Q;Date:W;NumTrans:S;CodePays:Y;Sign:K';

function paiement()
{
    $commande = commandeEnAttenteDeLaSession();
    if (!$commande) {
        header('Location: /panier/');
        exit();
    }

    $lstLigne = lignesDeCommande($commande['id']);
    $totalTTC = totalTTC($lstLigne);
    $urlPlateforme = lireConfig('PAYMENT_URL');
    $champsPaiement = champsPaiement($commande, $totalTTC);

    require_once('vue/inc/inc.head.php');
    require_once('vue/inc/inc.header.php');
    require_once('vue/paiement/v-paiement.php');
    require_once('vue/inc/inc.footer.php');
}

function commandeEnAttenteDeLaSession()
{
    if (!isset($_SESSION['idCommande'])) {
        return false;
    }
    $commande = commandeDuClient($_SESSION['idCommande'], $_SESSION['idClient']);
    if (!$commande || (int) $commande['statut'] !== STATUT_COMMANDE_EN_ATTENTE) {
        return false;
    }
    return $commande;
}

function referencePaiement($idCommande)
{
    return PREFIXE_REFERENCE . $idCommande;
}

function idCommandeDepuisReference($reference)
{
    if (!str_starts_with($reference, PREFIXE_REFERENCE)) {
        return null;
    }
    $id = substr($reference, strlen(PREFIXE_REFERENCE));
    return ctype_digit($id) ? (int) $id : null;
}

function champsPaiement($commande, $totalTTC)
{
    $champs = array(
        'PBX_SITE' => lireConfig('PAYMENT_SITE'),
        'PBX_RANG' => lireConfig('PAYMENT_RANG'),
        'PBX_IDENTIFIANT' => lireConfig('PAYMENT_IDENTIFIANT'),
        'PBX_TOTAL' => (string) round($totalTTC * CENTIMES_PAR_EURO),
        'PBX_DEVISE' => DEVISE_EURO,
        'PBX_CMD' => referencePaiement($commande['id']),
        'PBX_PORTEUR' => $commande['email'],
        'PBX_RETOUR' => VARIABLES_RETOUR_BANQUE,
        'PBX_HASH' => 'SHA512',
        'PBX_EFFECTUE' => urlAbsolue('/paiementeffectue/'),
        'PBX_REFUSE' => urlAbsolue('/paiementrefuse/'),
        'PBX_ANNULE' => urlAbsolue('/paiementannule/'),
        'PBX_ATTENTE' => urlAbsolue('/paiementattente/'),
        'PBX_REPONDRE_A' => urlAbsolue('/paiementinfo/'),
        'PBX_RUF1' => 'POST',
        'PBX_TIME' => date('c'),
    );
    $champs['PBX_HMAC'] = signerChampsPaiement($champs, lireConfig('PAYMENT_HMAC_KEY'));
    return $champs;
}

// La banque recalcule ce HMAC avec la clé secrète du commerçant pour s'assurer que le montant n'a pas été modifié.
function signerChampsPaiement($champs, $cleHexadecimale)
{
    $message = array();
    foreach ($champs as $nom => $valeur) {
        $message[] = $nom . '=' . $valeur;
    }
    return strtoupper(hash_hmac('sha512', implode('&', $message), pack('H*', $cleHexadecimale)));
}
