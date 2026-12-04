<?php
$title = "Bucketlist";
include("includes/header.php"); ?>

<?php 
//Kontroll att data har skickats

?>

<h2>Bucketlist</h2>

<form method="POST">
    <h3>Lägg till i bucketlist</h3>

    <label for="item">Mål eller aktivitet</label>
    <input type="text" id="item" name="item">

    <label for="description">Beskrivning</label>
    <textarea id="description" name="description"></textarea>

    <label for="priority">Prioritet</label>
    <select id="priority" name="priority">
        <option value="" disabled selected>Välj prioritet</option>
        <option value="1">Hög</option>
        <option value="2">Medel</option>
        <option value="3">Låg</option>
    </select>

    <button type="submit" class="btn" name="submit">Lägg till</button>


</form>

<?php include("includes/footer.php"); ?>