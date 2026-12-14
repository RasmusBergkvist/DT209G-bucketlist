<?php
$sitename = " | Laboration 2";

$devMode = true;

if ($devMode) {
    //aktivera felmeddelande
    error_reporting(-1);
    ini_set("display_errors", 1);
}

//Aktivera stöd för automatiskt inkludera klassfiler
spl_autoload_register(function ($class_name) {
    include("classes/" . $class_name . ".class.php");
});


if($devMode) {
    //Lokal databasanslutning
    define("DB_HOST", "localhost");
    define("DB_USER", "ditt_användarnamn");
    define("DB_PASSWORD", "ditt_lösenord");
    define("DB_DATABASE", "bucketlist");    
} else {
    //Publik databasanslutning
    define("DB_HOST", "din_publika_host");
    define("DB_USER", "ditt_användarnamn");
    define("DB_PASSWORD", "ditt_lösenord");
    define("DB_DATABASE", "din_publika_databas");    
}