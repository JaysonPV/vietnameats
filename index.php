<?php
session_start();

require_once('model/model.php');
require_once('controller/c-accueil.php');
require_once('controller/c-actualite.php');
require_once('controller/c-produit.php');
require_once('controller/c-test-produit.php');
require_once('controller/panier/c-panier.php');
require_once('controller/commander/c-commander.php');
require_once('controller/api/c-apiCommande.php');
require_once('controller/c-test-api-commande.php');
require_once('controller/paiement/c-paiement.php');
require_once('controller/api/c-apiPaiement.php');
require_once('controller/paiement/c-paiementRetour.php');
require_once('controller/paiement/c-paiementInfo.php');
require_once('controller/c-mentions-legales.php');
require_once('controller/api/c-apiCatalogue.php');

$_SESSION['idClient'] = 1;

$monPanier = verifierPanier($_SESSION['idClient']);

if (isset($_GET['page']) && $_GET['page']) {
    switch ($_GET['page']) {
        case "actualite": actualite(); break;
        case "produit": produit(); break;
        case "test": testProduit(); break;
        case "panier": panier(); break;
        case "commander": commander(); break;
        case "paiement": paiement(); break;
        case "paiementeffectue": effectue(); break;
        case "paiementannule": annule(); break;
        case "paiementrefuse": refuse(); break;
        case "paiementattente": attente(); break;
        case "paiementinfo": paiementinfo(); break;
        case "mentionslegales": mentionsLegales(); break;
        default: accueil(); break;
    }
} elseif (isset($_GET['pageAPI']) && $_GET['pageAPI']) {
    switch ($_GET['pageAPI']) {
        case "commande": APICommande(); break;
        case "testApiCommande": testerAPICommande(); break;
        case "paiement": APIPaiement(); break;
        default: APIListe() ; break;
    }
} else {
    accueil();
}
?>
