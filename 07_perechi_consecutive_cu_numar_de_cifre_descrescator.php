<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>7. Perechi consecutive cu mai puține cifre</title>
</head>
<body>
<h1>7. Perechi consecutive cu mai puține cifre</h1>
<form method="post">
    <p><label>Șir de întregi, terminat cu 0 <input name="sir" value="182 457 341 497 5597 1335 15 38 5 0" required></label></p>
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

function rezolva($sir) {
    $sir = $sir . ' #';
    $rezultat = 0;
    $token = '';
    $lungimeAnterioara = 0;
    for ($i = 0; $sir[$i] != '#'; $i++) {
        $c = $sir[$i];
        if ($c == ' ' || $c == ',' || $c == ';' || $c == "\t" || $c == "\n" || $c == "\r") {
            if ($token != '') {
                $cifre = cifreleNumarului($token);
                if ($cifre == '') {
                    return 'Introdu numere întregi.';
                }
                if ($cifre == '0') {
                    return $rezultat;
                }
                $cifre = $cifre . ' ';
                $lungime = 0;
                for ($j = 0; $cifre[$j] != ' '; $j++) {
                    $lungime++;
                }
                if ($lungimeAnterioara > $lungime) {
                    $rezultat++;
                }
                $lungimeAnterioara = $lungime;
                $token = '';
            }
        } else {
            $token = $token . $c;
        }
    }
    return 'Încheie șirul cu 0.';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST + array('sir' => '');
    $sir = $date['sir'];
    if (gettype($sir) == 'string') {
        echo '<p>' . htmlspecialchars((string) rezolva($sir)) . '</p>';
    } else {
        echo '<p>Verifică datele introduse.</p>';
    }
}
?>
</body>
</html>
