<?php
$title = "Bucketlist";
include("includes/header.php"); ?>

<?php
//Kontroll att data har skickats

?>

<h2>Bucketlist</h2>

<?php
$bucketlist = new Bucketlist();

$items = $bucketlist->getItems();


?>

<div class="bucketlist-container">
    <form method="POST">
        <h3>Lägg till i bucketlist</h3>

        <label for="name">Mål eller aktivitet</label>
        <input type="text" id="name" name="name">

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

    <section class="my-bucketlist">
        <h3>Min bucketlist</h3>

        <!--Loopar ut allt i bucketlist  -->
        <?php
        foreach ($items as $item) {
        ?>

            <article class="cards">
                <div class="card-header">
                    <h4><?= $item['name']; ?></h4>
                    <span>Prio: <?= $item['priority'] ?></span>
                </div>
                <p><?= $item['description'] ?></p>
            </article>
        <?php
        }
        ?>
    </section>
</div>

<?php include("includes/footer.php"); ?>