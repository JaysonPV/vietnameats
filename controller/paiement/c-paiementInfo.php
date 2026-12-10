<?php
// Notification serveur à serveur de la banque (PBX_REPONDRE_A) : seule source de vérité du paiement.
// Les pages de retour n'ont qu'un rôle d'affichage, puisque n'importe qui peut ouvrir leur URL.

const CODE_ERREUR_PAIEMENT_ACCEPTE = '00000';
const SEPARATEUR_SIGNATURE = '&Sign=';

function paiementinfo()
{
    $corps = file_get_contents('php://input');
    $retour = verifierNotificationBanque($corps);
    if ($retour === null) {
        http_response_code(403);
        error_log('Notification de paiement rejetée : signature absente ou invalide.');
        exit();
    }

    $idCommande = idCommandeDepuisReference($retour['Ref'] ?? '');
    if ($idCommande === null) {
        http_response_code(400);
        error_log('Notification de paiement rejetée : référence inconnue « ' . ($retour['Ref'] ?? '') . ' ».');
        exit();
    }

    enregistrerPaiement($idCommande, $retour);
    $estAccepte = ($retour['Erreur'] ?? '') === CODE_ERREUR_PAIEMENT_ACCEPTE;
    changerStatutCommande($idCommande, $estAccepte ? STATUT_COMMANDE_PAYEE : STATUT_COMMANDE_REFUSEE);
    http_response_code(200);
    exit();
}

// Renvoie les variables de la notification si la signature RSA de la banque est valide, sinon null.
function verifierNotificationBanque($corps)
{
    $position = strrpos($corps, SEPARATEUR_SIGNATURE);
    if ($position === false) {
        return null;
    }
    $donneesSignees = substr($corps, 0, $position);
    $signature = base64_decode(urldecode(substr($corps, $position + strlen(SEPARATEUR_SIGNATURE))), true);
    $clePublique = openssl_pkey_get_public(file_get_contents(lireConfig('PAYMENT_PUBLIC_KEY_PATH')));
    if ($signature === false || $clePublique === false) {
        return null;
    }
    if (openssl_verify($donneesSignees, $signature, $clePublique, OPENSSL_ALGO_SHA1) !== 1) {
        return null;
    }
    parse_str($donneesSignees, $retour);
    return $retour;
}

function enregistrerPaiement($idCommande, $retour)
{
    global $bdd;
    $request = $bdd->prepare(
        "INSERT INTO paiements(id_commande, montant, reference, autorisation, erreur, transaction,
            date_traitement, heure_traitement, numero_carte, code_pays)
         VALUES (:id_commande, :montant, :reference, :autorisation, :erreur, :transaction,
            :date_traitement, :heure_traitement, :numero_carte, :code_pays)"
    );
    $request->execute(array(
        'id_commande' => $idCommande,
        'montant' => ((int) ($retour['Mt'] ?? 0)) / CENTIMES_PAR_EURO,
        'reference' => $retour['Ref'],
        'autorisation' => $retour['Auto'] ?? null,
        'erreur' => $retour['Erreur'] ?? null,
        'transaction' => $retour['NumTrans'] ?? null,
        'date_traitement' => $retour['Date'] ?? null,
        'heure_traitement' => $retour['Heure'] ?? null,
        'numero_carte' => $retour['Carte'] ?? null,
        'code_pays' => $retour['CodePays'] ?? null,
    ));
}
