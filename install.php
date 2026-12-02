<?php include("includes/config.php");

//Anslutning till databas
$db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

//Skapar tabeller
$sql = "CREATE TABLE IF NOT EXISTS bucketlist(
id INT PRIMARY KEY AUTO_INCREMENT,
name VARCHAR(60) NOT NULL,
description TEXT NOT NULL,
priority TINYINT UNSIGNED NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
)";

//Skickar SQL-fråga till servern
if($db->query($sql)) {
    echo "Tabell skapad!";
} else {
    echo "Fel vid skapande av tabell!";
}