<?php

class Bucketlist
{
    //Propterties
    private mysqli $db;
    private string $name;
    private string $description;
    private int $priority;

    //Constructor
    public function __construct()
    {
        //Anslutning till databas
        $this->db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);
        if ($this->db->connect_errno > 0) {
            die("Connection failed: " . $this->db->connect_error);
        }
    }

    //Hämta alla mål i bucketlist
    public function getItems(): array
    {

        //SQl-fråga
        $sql = "SELECT id, name, description, priority, DATE(created_at) as created_at FROM bucketlist ORDER BY priority ASC, name ASC";
        $result = mysqli_query($this->db, $sql);

        //Om datan inte kunde hämtas
        if (!$result) return [];

        //Returnerar data i en associativ array
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    //Lägga till mål i bucketlist
    public function addItem(string $name, string $description, int $priority): bool
    {
        //Kontrollera set-metoder
        if (!$this->setName($name)) return false;
        if (!$this->setDescription($description)) return false;
        if (!$this->setPriority($priority)) return false;

        //SQL-fråga med skydd mot SQL-injections
        $sql = "INSERT INTO bucketlist (name, description, priority) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($this->db, $sql);

        //Om SQL-frågan misslyckas
        if (!$stmt) return false;

        //Binder klassens egenskaper till frågetecknen i SQL-frågan 
        mysqli_stmt_bind_param($stmt, "ssi", $this->name, $this->description, $this->priority);

        return mysqli_stmt_execute($stmt);
    }

    //Kontroll om det redan finns lagrat
    public function itemExists(string $name): bool
    {
        //SQL-fråga med skydd mot SQL-injection som kontrollerar namnet om det finns lagrat    
        $sql = "SELECT id FROM bucketlist WHERE name = ? LIMIT 1";

        //Kör frågan och lagrar värde i $results
        $result =  $this->db->execute_query($sql, [$name]);

        //Om resultatet innehåller en rad så namnet i databasen 
        return $result->num_rows > 0;
    }

    //Set-metoder 
    public function setName(string $name): bool
    {
        //Kontroll att item har minst två tecken
        if (mb_strlen($name) < 2) {
            return false;
        } else {
            $this->name = $name;
            return true;
        }
    }

    public function setDescription(string $description): bool
    {

        //Kontroll av beskrivning inte är mer än 500 tecken
        if (mb_strlen($description) > 500) {
            return false;
        } else {
            $this->description = $description;
            return true;
        }
    }


    public function setPriority(int $priority): bool
    {
        //Kontroll att priority mellan 1 -3
        if ($priority < 1 || $priority > 3) {
            return false;
        } else {
            $this->priority = $priority;
            return true;
        }
    }


    //Ta bort från bucketlist
    public function deleteItem(int $id): bool
    {
        //SQL-fråga med skydd mot SQL-injection som kontrollerar namnet om det finns lagrat    
        $sql = "DELETE FROM bucketlist WHERE id = ?";

        //Skickar SQL-frågan tillsammans med id på raden som ska raderas.
        $result =  $this->db->execute_query($sql, [$id]);

        //Returnera true SQL-frågan lyckas, annars false
        return $result;
    }




    //Destructor
    public function __destruct()
    {
        //Stänger anslutning till databas
        mysqli_close($this->db);
    }
}
