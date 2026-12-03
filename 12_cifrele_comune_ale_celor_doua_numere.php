<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>12. Cifre comune</title>
</head>
<body>
<h1>12. Cifre comune</h1>
<form method="post">
    <p><label>Primul număr <input name="a" value="21348" required></label></p>
    <p><label>Al doilea număr <input name="b" value="14513" required></label></p>
    <button>Calculează</button>
</form>
<?php
function cifreleNumarului($text) {
    if (gettype($text) != 'string' || $text == '') {
        return '';
    }
    $citit = '';
    $inceput = 0;
    if ($text[0] == '+' || $text[0] == '-') {
        $citit = $text[0];
        $inceput = 1;
    }
    if ($citit === $text) {
        return '';
    }
    $cifre = '';
    for ($i = $inceput; $citit !== $text; $i++) {
        $cifra = $text[$i];
        if ($cifra < '0' || $cifra > '9') {
            return '';
        }
        $citit = $citit . $cifra;
        if ($cifre != '' || $cifra != '0') {
            $cifre = $cifre . $cifra;
        }
    }
    if ($cifre == '') {
        return '0';
    }
    return $cifre;
}

function adaugaInLista($lista, $numar) {
    if ($lista == '') {
        return (string) $numar;
    }
    return $lista . ', ' . $numar;
}

function cifrePrezente($numar) {
    $gasite = array(false, false, false, false, false, false, false, false, false, false);
    $text = $numar . ' ';
    for ($i = 0; $text[$i] != ' '; $i++) {
        $cifra = (integer) $text[$i];
        $gasite[$cifra] = true;
    }
    return $gasite;
}

function rezolva($a, $b) {
    $prima = cifrePrezente($a);
    $aDoua = cifrePrezente($b);
    $cate = 0;
    $lista = '';
    for ($cifra = 0; $cifra <= 9; $cifra++) {
        if ($prima[$cifra] && $aDoua[$cifra]) {
            $cate++;
            $lista = adaugaInLista($lista, $cifra);
        }
    }
    if ($cate == 0) {
        return '0 cifre comune.';
    }
    return "$cate cifre comune. " . $lista;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST + array('a' => '', 'b' => '');
    $a = cifreleNumarului($date['a']);
    $b = cifreleNumarului($date['b']);
    if ($a != '' && $b != '') {
        echo '<p>' . htmlspecialchars((string) rezolva($a, $b)) . '</p>';
    } else {
        echo '<p>Verifică datele introduse.</p>';
    }
}
?>
</body>
</html>
