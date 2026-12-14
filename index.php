<?php
$title = "Startsida";
include("includes/header.php");
?>


<img src="images/php.jpg" width="1280" height="853" loading="lazy" alt="en person som håller fram bild av PHP-logo som består av en elefant och texten PHP.">
<div class="page">
    <h2>Om uppgiften</h2>
    <p>Detta är en uppgift i kursen DT209G Webbutveckling för Wordpress där en webbapplikation ska skapas med PHP och objektorienterad programmering. Applikationen ska bestå av en startsida och två undersidor. På en undersida ska man kunna lägga till saker i en bucketlist som lagras i en databas. Man ska även kunna radera sakerna som finns i listan. På den andra undersidan ska det beskrivas vilka AI-stöd som används vid utvecklingen av applikationen. </p>
    <p>Fördelar med PHP är att man kan anropa metoder och dess funktionalitet i samma fil som HTML-koden. På så vis samlar man sidans kod på ett ställe, vilket underlättar vid felsökning och uppdatering av koden. En annan för del är man kan skapa modulära projekt genom att bryta ner applikationens olika delar som exempelvis header, navigering och footer som separata delkomponenter (partials), som sedan inkluderas till sidorna. Detta underlättar om man exempelvis ska lägga till en länk i navigationen, så behövs det endast uppdateras på en fil istället för flera.</p>
    <p>Samtidigt kan koden snabbt kan bli rörig på sidor där HMTL- och PHP-kod blandas i större uträckning, vilken är en nackdel. Det krävs därför att koden struktureras upp på ett tydligt sätt för att den ska vara lätt att förstå. </p>
</div>

<?php include("includes/footer.php"); ?>