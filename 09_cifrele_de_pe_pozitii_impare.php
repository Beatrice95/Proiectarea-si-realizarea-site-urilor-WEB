<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>9. Cifrele de pe poziții impare</title>
</head>
<body>
<h1>9. Cifrele de pe poziții impare</h1>
<form method="post">
    <p><label>Număr natural <input name="n" value="1234" required></label></p>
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
    $text = $n . ' ';
    $rezultat = '';
    $pozitieImpara = true;
    for ($i = 0; $text[$i] != ' '; $i++) {
        if ($pozitieImpara) {
            $rezultat = $rezultat . $text[$i];
        }
        $pozitieImpara = !$pozitieImpara;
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
