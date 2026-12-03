<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>1. Cifra de control</title>
</head>
<body>
<h1>1. Cifra de control</h1>
<form method="post">
    <p><label>Număr întreg <input name="n" value="1971" required></label></p>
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

function sumaCifrelor($numar) {
    $text = $numar . ' ';
    $suma = 0;
    for ($i = 0; $text[$i] != ' '; $i++) {
        $suma = $suma + (integer) $text[$i];
    }
    return $suma;
}

function rezolva($n) {
    $suma = sumaCifrelor($n);
    for (; $suma >= 10; ) {
        $suma = sumaCifrelor($suma);
    }
    return $suma;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST + array('n' => '');
    $n = cifreleNumarului($date['n']);
    if ($n != '') {
        echo '<p>' . htmlspecialchars((string) rezolva($n)) . '</p>';
    } else {
        echo '<p>Verifică datele introduse.</p>';
    }
}
?>
</body>
</html>
