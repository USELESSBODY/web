<?php
class Patrat {
    public $latura;

    public function __construct($l) {
        $this->latura = $l;
    }

    public function perimetru() {
        return 4 * $this->latura;
    }

    public function arie() {
        return $this->latura * $this->latura;
    }

    public function diagonala() {
        return $this->latura * sqrt(2);
    }

    public function afisare() {
        echo "Latura: $this->latura <br>";
        echo "Perimetru: " . $this->perimetru() . "<br>";
        echo "Arie: " . $this->arie() . "<br>";
        echo "Diagonala: " . $this->diagonala() . "<br>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $l = $_POST["latura"];
    $p = new Patrat($l);
    $p->afisare();
}
?>
