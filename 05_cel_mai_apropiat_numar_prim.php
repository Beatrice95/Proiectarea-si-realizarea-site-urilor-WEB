<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>5. Cel mai apropiat număr prim</title>
</head>
<body>
<h1>5. Cel mai apropiat număr prim</h1>
<form method="post">
    <p><label>Număr întreg <input name="n" type="number" value="22" required></label></p>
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

function estePrim($n) {
    if ($n < 2) {
        return false;
    }
    for ($d = 2; $d * $d <= $n; $d++) {
        $cat = (integer) ($n / $d);
        if ($cat * $d == $n) {
            return false;
        }
    }
    return true;
}

function rezolva($n) {
    if ($n <= 2) {
        return 2;
    }
    for ($distanta = 0; ; $distanta++) {
        if (estePrim($n - $distanta)) {
            return $n - $distanta;
        }
        $vecin = $n + $distanta;
        if (gettype($vecin) == 'integer' && estePrim($vecin)) {
            return $vecin;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST + array('n' => '');
    $n = citesteIntreg($date['n']);
    if (gettype($n) == 'integer') {
        echo '<p>' . htmlspecialchars((string) rezolva($n)) . '</p>';
    } else {
        echo '<p>Verifică datele introduse.</p>';
    }
}
?>
</body>
</html>
