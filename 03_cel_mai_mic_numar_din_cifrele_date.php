<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>3. Cel mai mic număr format cu aceleași cifre</title>
</head>
<body>
<h1>3. Cel mai mic număr format cu aceleași cifre</h1>
<form method="post">
    <p><label>Număr natural <input name="n" value="30027" required></label></p>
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

function rezolva($n) {
    if ($n == '0') {
        return '0';
    }
    $frecventa = array(0, 0, 0, 0, 0, 0, 0, 0, 0, 0);
    $text = $n . ' ';
    for ($i = 0; $text[$i] != ' '; $i++) {
        $cifra = (integer) $text[$i];
        $frecventa[$cifra]++;
    }
    $rezultat = '';
    for ($cifra = 1; $cifra <= 9; $cifra++) {
        if ($rezultat == '' && $frecventa[$cifra] > 0) {
            $rezultat = (string) $cifra;
            $frecventa[$cifra] = $frecventa[$cifra] - 1;
        }
    }
    for ($cifra = 0; $cifra <= 9; $cifra++) {
        for ($j = 0; $j < $frecventa[$cifra]; $j++) {
            $rezultat = $rezultat . $cifra;
        }
    }
    return $rezultat;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST + array('n' => '');
    $n = cifreleNumarului($date['n']);
    if ($n != '' && $date['n'][0] != '-') {
        echo '<p>' . htmlspecialchars((string) rezolva($n)) . '</p>';
    } else {
        echo '<p>Verifică datele introduse.</p>';
    }
}
?>
</body>
</html>
