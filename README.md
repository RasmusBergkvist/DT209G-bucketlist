# Laboration 2: Bucketlist
En webbapplikation som är byggd med PHP och MySQLi där mål och aktiviteter kan läggas i en bucketlist och lagras i en databas.

## URL till applikationen
https://studenter.miun.se/~rabe2502/writeable/DT209G/bucketlist/

## Funktioner
* Mål och aktiviteter: Visas sorterade efter prioritering (1-3) och bokstavsordning.
* Lägg till i bucketlist: Namn och prioritet är obligatoriska. Beskrivning är valfri.
* Validering och säkerhet: Kontrollerar längden på text från input-fält, förhindrar att dubbletter läggs till och använder prepared statements för skydd mot SQL-injections.
* Radera: Ta bort mål eller aktivitet från listan.

## Tekniker
* HTML
* CSS
* PHP
* Objektorienterad programmering
* MySQLi
* Prepared statements
* XAMPP
* Apache

## Kom igång lokalt
1. Klona ner repot. Lägg det i htdocs-katalogen i XAMPP.
2. Starta Apache och MySql i XAMPP.
3. Skapa en ny databas i phpMyAdmin (ex. bucketlist)
3. Skapa en config.php (se example.config.php).
4. Kör install.php för att skapa databastabellen.
5. Gå till localhost/bucketlist för att använda applikationen.