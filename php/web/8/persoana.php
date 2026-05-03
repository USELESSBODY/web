<?php
class Persoana {
    public $nume;
    public $telefon;
    public $email;
    public $dataNasterii;

    public function __construct($nume, $telefon, $email, $data) {
        $this->nume = $nume;
        $this->telefon = $telefon;
        $this->email = $email;
        $this->dataNasterii = $data;
    }

    public function varsta() {
        $dataN = new DateTime($this->dataNasterii);
        $azi = new DateTime();
        return $azi->diff($dataN)->y;
    }

    public function afisare() {
        echo "Nume: $this->nume <br>";
        echo "Telefon: $this->telefon <br>";
        echo "Email: $this->email <br>";
        echo "Varsta: " . $this->varsta() . "<br>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p = new Persoana(
        $_POST["nume"],
        $_POST["telefon"],
        $_POST["email"],
        $_POST["data"]
    );

    $p->afisare();
}
?>