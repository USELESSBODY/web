<?php
class Segment {
    public $x1, $y1, $x2, $y2;

    public function __construct($x1, $y1, $x2, $y2) {
        $this->x1 = $x1;
        $this->y1 = $y1;
        $this->x2 = $x2;
        $this->y2 = $y2;
    }

    public function lungime() {
        return sqrt(pow($this->x2 - $this->x1, 2) + pow($this->y2 - $this->y1, 2));
    }

    public function afisare() {
        echo "Segment: ($this->x1,$this->y1) - ($this->x2,$this->y2)";
        echo " Lungime: " . $this->lungime() . "<br>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $s1 = new Segment($_POST["x1"], $_POST["y1"], $_POST["x2"], $_POST["y2"]);
    $s2 = new Segment($_POST["x3"], $_POST["y3"], $_POST["x4"], $_POST["y4"]);

    $segmente = [$s1, $s2];

    usort($segmente, function($a, $b) {
        return $a->lungime() <=> $b->lungime();
    });

    foreach ($segmente as $s) {
        $s->afisare();
    }
}
?>