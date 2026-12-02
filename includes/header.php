<?php include("includes/config.php"); ?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
    <title><?= $title; ?><?= $sitename; ?></title>
</head>

<body>
    <div class="container">
        <header>
            <h1>Laboration 2: Bucketlist</h1>

            <nav>
                <ul>
                    <li><a href="index.php">Startsida</a></li>
                    <li><a href="bucketlist.php">Bucketlist</a></li>
                    <li><a href="ai.php">AI-stöd</a></li>
                </ul>
            </nav>
        </header>
        <main>