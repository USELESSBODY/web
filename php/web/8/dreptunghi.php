<?php
class Dreptunghi {
    public $a;
    public $b;

    // constructor
    public function __construct($a, $b) {
        $this->a = $a;
        $this->b = $b;
    }

    // arie
    public function arie() {
        return $this->a * $this->b;
    }

    // perimetru
    public function perimetru() {
        return 2 * ($this->a + $this->b);
    }

    // afișare
    public function afisare() {
        echo "Lungime: $this->a <br>";
        echo "Latime: $this->b <br>";
        echo "Arie: " . $this->arie() . "<br>";
        echo "Perimetru: " . $this->perimetru() . "<br>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST["a"];
    $b = $_POST["b"];

    $d = new Dreptunghi($a, $b);
    $d->afisare();
}
?>