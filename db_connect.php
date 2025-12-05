<?php
// db_connect.php

// Detect if running on InfinityFree (live server)
$isLive = strpos($_SERVER['HTTP_HOST'], 'infinity') !== false ||
          strpos($_SERVER['HTTP_HOST'], 'kesug') !== false ||
          strpos($_SERVER['HTTP_HOST'], 'epizy') !== false;

// Localhost settings
$localConfig = [
    "host" => "localhost",
    "user" => "root",
    "password" => "",
    "database" => "portfolio"
];

// InfinityFree remote settings
$remoteConfig = [
    "host" => "sql100.infinityfree.com",
    "user" => "if0_40605830",
    "password" => "57B9WckMk2",
    "database" => "if0_40605830_portfolio" // <-- replace with your real DB name
];

// USE REMOTE DB IF LIVE
if ($isLive) {
    $connection = new mysqli(
        $remoteConfig['host'],
        $remoteConfig['user'],
        $remoteConfig['password'],
        $remoteConfig['database']
    );
} else {
    // USE LOCALHOST IF DEVELOPING LOCALLY
    $connection = new mysqli(
        $localConfig['host'],
        $localConfig['user'],
        $localConfig['password'],
        $localConfig['database']
    );
}

// CHECK FOR ERRORS
if ($connection->connect_error) {
    die("Database connection failed: " . $connection->connect_error);
}
?>
