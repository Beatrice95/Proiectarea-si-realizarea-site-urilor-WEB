<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>11. Număr special</title>
</head>
<body>
<h1>11. Număr special</h1>
<form method="post">
    <p><label>Număr natural <input name="n" type="number" min="0" value="1235" required></label></p>
    <button>Calculează</button>
</form>
<?php
function citesteIntreg($text) {
    if (gettype($text) != 'string' || $text != (string) (integer) $text) {
        return false;
    }
    // Adunarea cu zero transformă textul numeric în număr.
    $numar = $text + 0;
    if (gettype($numar) == 'integer') {
        return $numar;
    }
    return false;
}

function sumaCifrelor($numar) {
    $text = $numar . ' ';
    $suma = 0;
    for ($i = 0; $text[$i] != ' '; $i++) {
        $suma = $suma + (integer) $text[$i];
    }
    return $suma;
}

function rezolva($n) {
    $text = $n . ' ';
    $cifre = 0;
    for ($i = 0; $text[$i] != ' '; $i++) {
        $cifre++;
    }
    // Suma cifrelor unui candidat nu poate depăși 9 ori numărul de cifre.
    $start = $n - 9 * $cifre;
    if ($start < 0) {
        $start = 0;
    }
    for ($m = $start; $m <= $n; $m++) {
        $suma = sumaCifrelor($m);
        if ($n - $m == $suma) {
            return "Da. $n = $m + $suma.";
        }
        if ($m == $n) {
            return 'Numărul nu este special.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST + array('n' => '');
    $n = citesteIntreg($date['n']);
    if (gettype($n) == 'integer' && $n >= 0) {
        echo '<p>' . htmlspecialchars((string) rezolva($n)) . '</p>';
    } else {
        echo '<p>Verifică datele introduse.</p>';
    }
}
?>
</body>
</html>
