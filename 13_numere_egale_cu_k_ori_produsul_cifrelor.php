<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>13. Numărul egal cu k ori produsul cifrelor</title>
</head>
<body>
<h1>13. Numărul egal cu k ori produsul cifrelor</h1>
<form method="post">
    <p><label>Număr de cifre n (1–9) <input name="n" type="number" min="1" max="9" value="3" required></label></p>
    <p><label>Factor k (1–1000) <input name="k" type="number" min="1" max="1000" value="5" required></label></p>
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

function adaugaInLista($lista, $numar) {
    if ($lista == '') {
        return (string) $numar;
    }
    return $lista . ', ' . $numar;
}

function rezolva($n, $k) {
    $produse = array(1);
    for ($pozitie = 1; $pozitie <= $n; $pozitie++) {
        $urmatoare = array();
        foreach ($produse as $produs) {
            for ($cifra = 1; $cifra <= 9; $cifra++) {
                $nou = $produs * $cifra;
                $urmatoare[$nou] = $nou;
            }
        }
        $produse = $urmatoare;
    }
    $solutii = array();
    $cate = 0;
    if ($n == 1) {
        $solutii[0] = 0;
        $cate = 1;
    }
    foreach ($produse as $produs) {
        $numar = $k * $produs;
        $text = $numar . ' ';
        $produsCifre = 1;
        $lungime = 0;
        for ($i = 0; $text[$i] != ' '; $i++) {
            $produsCifre = $produsCifre * (integer) $text[$i];
            $lungime++;
        }
        if ($lungime == $n && $produsCifre == $produs) {
            // Introducem numărul la locul lui în lista de soluții.
            for ($j = $cate; $j > 0 && $solutii[$j - 1] > $numar; $j = $j - 1) {
                $solutii[$j] = $solutii[$j - 1];
            }
            $solutii[$j] = $numar;
            $cate++;
        }
    }
    if ($cate == 0) {
        return 'Niciun rezultat.';
    }
    $lista = '';
    foreach ($solutii as $solutie) {
        $lista = adaugaInLista($lista, $solutie);
    }
    return $lista;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST + array('n' => '', 'k' => '');
    $n = citesteIntreg($date['n']);
    $k = citesteIntreg($date['k']);
    if (gettype($n) == 'integer' && $n >= 1 && $n <= 9 && gettype($k) == 'integer' && $k >= 1 && $k <= 1000) {
        echo '<p>' . htmlspecialchars((string) rezolva($n, $k)) . '</p>';
    } else {
        echo '<p>Verifică datele introduse.</p>';
    }
}
?>
</body>
</html>
