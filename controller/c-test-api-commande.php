<?php
// Inclusion des fichiers nécessaires pour la gestion des commandes et de l'API
require_once 'commander/c-commander.php';
require_once 'api/c-apiCommande.php';

$testResults = [];

// Fonction pour appeler une API donnée avec des paramètres facultatifs
function callApi($url, $param = null) {
    // Construction de l'URL complète de l'API
    $url = urlAbsolue('/api/' . $url . '/');

    // Ajout de l'autorisation HTTP aux paramètres
    if (isset($param) && $param) {
        $param += array('HTTP_AUTHORIZATION' => lireConfig('API_TOKEN'));
    } else {
        $param = array('HTTP_AUTHORIZATION' => lireConfig('API_TOKEN'));
    }

    // Initialisation de cURL
    $curl = curl_init();
    // Configuration de cURL
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($param));
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    // Exécution de la requête cURL
    $response = curl_exec($curl);
    // Fermeture de cURL
    curl_close($curl);

    // Vérification et décodage de la réponse JSON
    if ($response === false) {
        return false;
    } else {
        return json_decode($response, true);
    }
}

// Test pour récupérer toutes les commandes
function testGetAllOrders() {
    // Appel à l'API pour récupérer toutes les commandes
    $result = callApi('commande');
    // Vérification du résultat
    if (is_array($result)) {
        saveTestResult('testGetAllOrders', 'SUCCESS', 'Api/commande/');
        return "Test Get All Orders: SUCCESS\n";
    } else {
        saveTestResult('testGetAllOrders', 'FAILURE', 'Api/commande/');
        return "Test Get All Orders: FAILURE\n";
    }
}

// Test pour récupérer une commande par ID
function testGetOrderById($idCommande) {
    // Appel à l'API pour récupérer une commande spécifique par ID
    $result = callApi('commande/' . $idCommande);
    // Vérification du résultat
    if (is_array($result) && !empty($result)) {
        saveTestResult('testGetOrderById', 'SUCCESS', 'Api/commande/' . $idCommande);
        return "Test Get Order By ID ($idCommande): SUCCESS\n";
    } else {
        saveTestResult('testGetOrderById', 'FAILURE', 'Api/commande/' . $idCommande);
        return "Test Get Order By ID ($idCommande): FAILURE\n";
    }
}

// Test pour vérifier la réponse pour une commande inexistante
function testGetNonExistentOrder() {
    // Appel à l'API pour récupérer une commande avec un ID supposé inexistant
    $result = callApi('commande/999999'); // Assurez-vous que cet ID n'existe pas
    // Vérification du résultat
    if (isset($result['message']) && $result['message'] === 'Commande non trouvée') {
        saveTestResult('testGetNonExistentOrder', 'SUCCESS', 'Api/commande/999999');
        return "Test Get Non Existent Order: SUCCESS\n";
    } else {
        saveTestResult('testGetNonExistentOrder', 'FAILURE', 'Api/commande/999999');
        return "Test Get Non Existent Order: FAILURE\n";
    }
}

// Test pour vérifier que la méthode GET n'est pas autorisée
function testMethodNotAllowed() {
    // Initialisation de cURL pour une requête GET sur une ressource POST
    $ch = curl_init(urlAbsolue('/api/commande/'));
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // Exécution de la requête cURL
    $response = curl_exec($ch);
    // Récupération du code de réponse HTTP
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    // Fermeture de cURL
    curl_close($ch);
    // Vérification du code de réponse
    if ($httpCode === 405) {
        saveTestResult('testMethodNotAllowed', 'SUCCESS', 'Api/commande/');
        return "Test Method Not Allowed: SUCCESS\n";
    } else {
        saveTestResult('testMethodNotAllowed', 'FAILURE', 'Api/commande/');
        return "Test Method Not Allowed: FAILURE\n";
    }
}

// Fonction pour sauvegarder les résultats des tests
function saveTestResult($testName, $result, $page) {
    global $testResults;
    $testResults[] = "$testName: $result";
}

// Fonction pour sauvegarder tous les résultats des tests dans la base de données
function saveAllTestResults() {
    global $bdd, $testResults;
    $contenu = implode("\n", $testResults);
    $page = 'Api/commande';
    // Préparation de la requête pour insérer les résultats des tests
    $stmt = $bdd->prepare("INSERT INTO test (datetest, contenu, page) VALUES (CURRENT_DATE, :contenu, :page)");
    // Exécution de la requête
    $stmt->execute(array(':contenu' => $contenu, ':page' => $page));
}

// Fonction principale pour exécuter tous les tests API
function testerAPICommande() {
    echo testGetAllOrders();
    echo testGetOrderById(12); // Assurez-vous qu'il y a une commande avec ID 12
    echo testGetNonExistentOrder();
    echo testMethodNotAllowed();
    // Sauvegarde de tous les résultats des tests
    saveAllTestResults();
}
?>
