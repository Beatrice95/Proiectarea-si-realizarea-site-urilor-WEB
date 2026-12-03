<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>2. Puterile mai mici decât k</title>
</head>
<body>
<h1>2. Puterile mai mici decât k</h1>
<form method="post">
    <p><label>Baza n <input name="n" type="number" value="5" required></label></p>
    <p><label>Limita k <input name="k" type="number" value="100" required></label></p>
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
    if ($n < -1) {
        return 'Există infinit de multe puteri mai mici decât limita.';
    }
    $lista = '';
    if ($n <= 1) {
        if (1 < $k) {
            $lista = '1';
        }
        if ($n != 1 && $n < $k) {
            $lista = adaugaInLista($lista, $n);
        }
    } else {
        for ($putere = 1; $putere < $k; $putere = $putere * $n) {
            $lista = adaugaInLista($lista, $putere);
        }
    }
    if ($lista == '') {
        return 'Niciun rezultat.';
    }
    return $lista;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST + array('n' => '', 'k' => '');
    $n = citesteIntreg($date['n']);
    $k = citesteIntreg($date['k']);
    if (gettype($n) == 'integer' && gettype($k) == 'integer') {
        echo '<p>' . htmlspecialchars((string) rezolva($n, $k)) . '</p>';
    } else {
        echo '<p>Verifică datele introduse.</p>';
    }
}
?>
</body>
</html>
