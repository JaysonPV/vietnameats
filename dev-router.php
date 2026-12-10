<?php
// Routeur du serveur intégré de PHP (php -S), qui ne lit pas le .htaccess : mêmes règles de réécriture.

chdir(__DIR__);

$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($chemin !== '/' && is_file(__DIR__ . $chemin)) {
    return false;
}

if (!str_ends_with($chemin, '/')) {
    header('Location: ' . $chemin . '/', true, 301);
    exit();
}

$segments = array_values(array_filter(explode('/', $chemin), 'strlen'));

if (($segments[0] ?? '') === 'api') {
    $_GET['pageAPI'] = $segments[1] ?? 'liste';
    if (isset($segments[2]) && ctype_digit($segments[2])) {
        $_GET['id'] = $segments[2];
    }
} elseif (isset($segments[0])) {
    $_GET['page'] = $segments[0];
    if (isset($segments[1])) {
        $_GET[ctype_digit($segments[1]) ? 'id' : 'identifiant'] = $segments[1];
    }
}

require __DIR__ . '/index.php';
