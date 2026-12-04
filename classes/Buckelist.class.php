<?php

class Bucketlist
{
    //Propterties
    private mysqli $db;
    private string $item;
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
        $sql = "SELECT * FROM bucketlist ORDER BY priority ASC, item ASC";
        $result = mysqli_query($this->db, $sql);

        //Om datan inte kunde hämtas
        if (!$result) return [];

        //Returnerar data i en associativ array
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    //Lägga till mål i bucketlist
    public function addItem(string $item, string $description, int $priority): bool
    {
        //Kontrollera set-metoder
        if (!$this->setItem($item)) return false;
        if (!$this->setDescription($description)) return false;
        if (!$this->setPrority($priority)) return false;

        //SQL-fråga
        $sql = "INSERT INTO bucketlist (item, description, priority) VALUES (?, ?, ?)";

        //Skydd mot SQL-injektion
        $stmt = mysqli_prepare($this->db, $sql);

        //Om SQL-frågan misslyckas
        if(!$stmt) return false;

        //Binder klassens egenskaper till frågetecknen i SQL-frågan 
        mysqli_stmt_bind_param($stmt, "ssi", $this->item, $this->description, $this->priority);
        
        return mysqli_stmt_execute($stmt);
    }

    //Set-metoder 
    public function setItem(string $item): bool
    {
        //Kontroll att item har minst två tecken
        if (mb_strlen($item) < 2) {
            return false;
        } else {
            $this->item = $item;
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


    public function setPrority(int $priority): bool
    {
        //Kontroll att priority mellan 1 -3
        if ($priority < 1 || $priority > 3) {
            return false;
        } else {
            $this->priority = $priority;
            return true;
        }
    }

    //Destructor
    public function __destruct()
    {
        //Stänger anslutning till databas
        mysqli_close($this->db);
    }
}
