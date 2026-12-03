<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>4. Mulțimea M</title>
</head>
<body>
<h1>4. Mulțimea M</h1>
<form method="post">
    <p><label>Număr de elemente <input name="n" type="number" min="1" value="10" required></label></p>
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
    $m = array(1);
    $i = 0;
    $j = 0;
    $lista = '1';
    for ($pozitie = 1; $pozitie < $n; $pozitie++) {
        $a = 2 * $m[$i] + 1;
        $b = 3 * $m[$j] + 1;
        $urmator = $a;
        if ($b < $a) {
            $urmator = $b;
        }
        $m[$pozitie] = $urmator;
        $lista = $lista . ', ' . $urmator;
        if ($urmator == $a) {
            $i++;
        }
        if ($urmator == $b) {
            $j++;
        }
    }
    return $lista;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST + array('n' => '');
    $n = citesteIntreg($date['n']);
    if (gettype($n) == 'integer' && $n >= 1) {
        echo '<p>' . htmlspecialchars((string) rezolva($n)) . '</p>';
    } else {
        echo '<p>Verifică datele introduse.</p>';
    }
}
?>
</body>
</html>
