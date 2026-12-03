<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>8. Numere prime cu prefixe prime</title>
</head>
<body>
<h1>8. Numere prime cu prefixe prime</h1>
<form method="post">
    <p><label>Număr de cifre <input name="n" type="number" min="1" value="2" required></label></p>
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

function adaugaInLista($lista, $numar) {
    if ($lista == '') {
        return (string) $numar;
    }
    return $lista . ', ' . $numar;
}

function rezolva($n) {
    $prefixe = array(2, 3, 5, 7);
    for ($lungime = 1; $lungime < $n; $lungime++) {
        $urmatoare = array();
        foreach ($prefixe as $prefix) {
            foreach (array(1, 3, 7, 9) as $cifra) {
                $candidat = $prefix * 10 + $cifra;
                if (estePrim($candidat)) {
                    $urmatoare[] = $candidat;
                }
            }
        }
        if ($urmatoare == array()) {
            return 'Niciun rezultat.';
        }
        $prefixe = $urmatoare;
    }
    $lista = '';
    foreach ($prefixe as $numar) {
        $lista = adaugaInLista($lista, $numar);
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
