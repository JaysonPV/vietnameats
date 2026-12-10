<?php

require_once __DIR__ . '/../config/config.php';

$bdd = new PDO(
    sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        lireConfig('DB_HOST'),
        lireConfig('DB_PORT'),
        lireConfig('DB_NAME')
    ),
    lireConfig('DB_USER'),
    lireConfig('DB_PASSWORD'),
    array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    )
);
