<?php include("includes/config.php");

//Anslutning till databas
$db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

//Skapar tabeller
$sql = "DROP TABLE IF EXISTS bucketlist;";
$sql .= "CREATE TABLE bucketlist(
id INT PRIMARY KEY AUTO_INCREMENT,
name VARCHAR(60) NOT NULL,
description TEXT NOT NULL,
priority TINYINT UNSIGNED NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
);";


//Lägg till exempeldata
$sql .= "INSERT INTO bucketlist(name, description, priority)VALUES('Resa till Japan', 'Gå på TGS, åka tåg, äta sushi', 3);";
$sql .= "INSERT INTO bucketlist(name, description, priority)VALUES('Bli webbutvecklare', 'Ta examen, jobba som webbutvecklare och skapa awesome applikationer', 1);";
$sql .= "INSERT INTO bucketlist(name, description, priority)VALUES('GamesCom', 'Gå på spelmässan GamesCom i Köln', 2);";

//Skickar SQL-fråga till servern
if($db->multi_query($sql)) {
    echo "Tabell skapad!";
} else {
    echo "Fel vid skapande av tabell!";
}