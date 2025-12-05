<?php
// db_connect.php

// Localhost credentials
$localConfig = [
    "host" => "localhost",
    "user" => "root",
    "password" => "",
    "database" => "portfolio"
];

// InfinityFree credentials (replace with your own)
$remoteConfig = [
    "host" => "sql100.infinityfree.com",
    "user" => "if0_40605830",
    "password" => "57B9WckMk2",
    "database" => "if0_40605830_portfolio"
];

// Try connecting to localhost first
$connection = new mysqli(
    $localConfig['host'],
    $localConfig['user'],
    $localConfig['password'],
    $localConfig['database']
);

// If localhost fails, fallback to InfinityFree
if ($connection->connect_error) {
    $connection = new mysqli(
        $remoteConfig['host'],
        $remoteConfig['user'],
        $remoteConfig['password'],
        $remoteConfig['database']
    );

    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    } else {
        // Optional: notify that remote database is being used
        // echo "Connected to remote database!";
    }
} else {
    // Optional: notify that local database is being used
    // echo "Connected to local database!";
}
?>
