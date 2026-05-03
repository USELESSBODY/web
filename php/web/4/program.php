<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// تابع‌ها
function cube($n){
    return $n * $n * $n;
}

function perimeter($l, $w){
    return 2 * ($l + $w);
}

function area($l, $w){
    return $l * $w;
}

function max2($a, $b){
    return ($a > $b) ? $a : $b;
}

function sumDigits($n){
    $sum = 0;
    while ($n > 0){
        $sum += $n % 10;
        $n = intval($n / 10);
    }
    return $sum;
}

function power($x, $y){
    $p = 1;
    for ($i = 0; $i < $y; $i++){
        $p *= $x;
    }
    return $p;
}

function divisible($x, $k){
    return $x % $k == 0;
}

function divisors($n){
    $count = 0;
    for ($i = 1; $i <= $n; $i++){
        if ($n % $i == 0) $count++;
    }
    return $count;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Functions Exercises</title>
</head>
<body>

<h2>Enter Inputs</h2>

<form method="post" action="">
    n: <input type="number" name="n" value="<?php echo isset($_POST['n']) ? $_POST['n'] : ''; ?>" required><br><br>
    a: <input type="number" name="a" value="<?php echo isset($_POST['a']) ? $_POST['a'] : ''; ?>" required><br><br>
    b: <input type="number" name="b" value="<?php echo isset($_POST['b']) ? $_POST['b'] : ''; ?>" required><br><br>
    c: <input type="number" name="c" value="<?php echo isset($_POST['c']) ? $_POST['c'] : ''; ?>" required><br><br>
    k: <input type="number" name="k" value="<?php echo isset($_POST['k']) ? $_POST['k'] : ''; ?>" required><br><br>
    length: <input type="number" name="length" value="<?php echo isset($_POST['length']) ? $_POST['length'] : ''; ?>" required><br><br>
    width: <input type="number" name="width" value="<?php echo isset($_POST['width']) ? $_POST['width'] : ''; ?>" required><br><br>
    <input type="submit" value="Run Program">
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = intval($_POST['n']);
    $a = intval($_POST['a']);
    $b = intval($_POST['b']);
    $c = intval($_POST['c']);
    $k = intval($_POST['k']);
    $length = intval($_POST['length']);
    $width = intval($_POST['width']);

    echo "<h3>1. Cube of n</h3>";
    echo cube($n);

    echo "<h3>2. Rectangle Perimeter and Area</h3>";
    echo "Perimeter = " . perimeter($length, $width) . "<br>";
    echo "Area = " . area($length, $width);

    echo "<h3>3. Maximum of three numbers</h3>";
    echo max2(max2($a, $b), $c);

    echo "<h3>4. Sum of digits of n</h3>";
    echo sumDigits($n);

    echo "<h3>5. Perfect squares between a and b</h3>";
    for ($i = $a; $i <= $b; $i++) {
        $r = sqrt($i);
        if ($r == intval($r)) {
            echo $i . " ";
        }
    }

    echo "<h3>6. a^b + b^a</h3>";
    echo power($a, $b) + power($b, $a);

    echo "<h3>7. Numbers divisible by k between a and b</h3>";
    for ($i = $a; $i <= $b; $i++) {
        if (divisible($i, $k)) {
            echo $i . " ";
        }
    }

    echo "<h3>8. Numbers with exactly 3 divisors (up to a)</h3>";
    for ($i = 1; $i <= $a; $i++) {
        if (divisors($i) == 3) {
            echo $i . " ";
        }
    }

    echo "<h3>9. Array: 1, 2, 4, ..., 2^n</h3>";
    $arr = [];
    for ($i = 0; $i <= $n; $i++) {
        $arr[] = pow(2, $i);
    }
    echo implode(" ", $arr);

    echo "<h3>10. n x n matrix with components equal to i+j+1</h3>";
    echo "<pre>";
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n; $j++) {
            echo ($i + $j + 1) . " ";
        }
        echo "\n";
    }
    echo "</pre>";
}
?>

</body>
</html>