<?php
$title = "Bucketlist";
include("includes/header.php"); 

?>


<h2>Bucketlist</h2>
<p class="ingress">Här kan du skapa din egen buckelist med dina mål och drömaktiviteter.</p>

<?php
//Skapar ny instans
$bucketlist = new Bucketlist();

//Ta bort från bucketlist
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    if ($bucketlist->deleteItem($id)) {
        echo "<p class='message'>Målet eller aktiviteten har raderats från buckelist.</p>";
    } else {
        echo "<p class='error message'>Det gick inte att ta bort målet eller aktiviteten. Prova igen senare.</p>";
    }
}

//Rensar tidigare värden
$name = "";
$description = "";
$priority = "";


//Array till felmeddelande
$errors = [];


if (isset($_POST['name'])) {
    //Läs in värde från formulär
    $name = $_POST['name'];
    $priority = (int)($_POST['priority'] ?? 0);
    $description = $_POST['description'];


    //Kontroll av input 
    if (!$bucketlist->setName($name)) {
        array_push($errors, "Mål eller aktivitet måste bestå av  minst 2 tecken.");

        //Kontroll om namet redan finns i listan
    } elseif ($bucketlist->itemExists($name)) {
        array_push($errors, "Mål eller aktivitet finns redan i listan.");
    }

    if (!$bucketlist->setDescription($description)) {
        array_push($errors, "Beskrivningen kan max vara 500 tecken.");
    }
    if (!$bucketlist->setPriority($priority)) {
        array_push($errors, "Välj en prioritet (Hög, Medel, Låg)");
    }


    //Om input valideras korrekt
    if (empty($errors)) {

        //Anropa metod för att lagra värde
        if ($bucketlist->addItem($name, $description, $priority)) {
            echo "<p class='message'>$name har lagts till i bucketlist.</p>";

            //Rensar värden från formulär
            $name = "";
            $description = "";
            $priority = "";
        } else {
            echo "<p class='error message'>Fel vid lagring. Försök igen senare. </p>";
        }
    } else {
        //Felmeddelanden
?>
        <ul class="error message">
            <?php
            foreach ($errors as $error) {
                echo "<li>" . $error . "</li>";
            }
            ?>
        </ul>
<?php
    }
}

//Hämtar datan
$items = $bucketlist->getItems();

?>

<div class="bucketlist-container">
    <form method="POST" class="add-form">
        <h3>Lägg till i bucketlist</h3>

        <label for="name">Mål eller aktivitet</label>
        <input type="text" id="name" name="name" value="<?= $name ?>">

        <label for="description">Beskrivning</label>
        <textarea id="description" name="description"><?= $description ?></textarea>

        <label for="priority">Prioritet</label>
        <select id="priority" name="priority">
            <option value="" <?= $priority == '' ? 'selected' : '' ?>>Välj prioritet</option>
            <option value="1" <?= $priority == '1' ? 'selected' : '' ?>>Hög</option>
            <option value="2" <?= $priority == '2' ? 'selected' : '' ?>>Medel</option>
            <option value="3" <?= $priority == '3' ? 'selected' : '' ?>>Låg</option>
        </select>

        <button type="submit" class="btn" name="submit">Lägg till</button>
    </form>

    <section class="my-bucketlist">
        <h3>Min bucketlist</h3>

         <!--Om bucketlist är tom   -->
        <?php if (empty($items)) { ?>
            <p class="bucketlist-text">Din bucketlist är tom.</p>

        <?php } else { ?>

            <!--Om buckelist har innehåll -->
            <?php
            foreach ($items as $item) {
            ?>

                <article class="cards">
                    <div class="card-header">
                        <h4><?= $item['name']; ?></h4>
                        <span>Prio: <?= $item['priority'] ?></span>
                    </div>
                    <p><?= $item['description'] ?></p>
                    <p class="created">Skapad: <?= $item['created_at'] ?></p>

                    <!-- Knapp för ta bort från bucktlist -->
                    <form method="POST">
                        <button type="submit" class="btn delete" name="id" value="<?= $item['id'] ?>">Ta bort</button>
                    </form>
                </article>
        <?php
            }
        }
        ?>
    </section>
</div>

<?php include("includes/footer.php"); ?>