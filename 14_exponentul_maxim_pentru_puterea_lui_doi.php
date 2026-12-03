<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>14. Cea mai mare putere a lui 2 care încape în n</title>
</head>
<body>
<h1>14. Cea mai mare putere a lui 2 care încape în n</h1>
<form method="post">
    <p><label>Număr natural <input name="n" type="number" min="0" value="133" required></label></p>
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

function rezolva($n) {
    if ($n == 0) {
        return 'Nu există un exponent natural pentru n = 0.';
    }
    $putere = 1;
    $p = 0;
    for (; $putere <= $n - $putere; $p++) {
        $putere = 2 * $putere;
    }
    return "p = $p (2^$p = $putere).";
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
