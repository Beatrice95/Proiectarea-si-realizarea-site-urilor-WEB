<!doctype html>
<html lang="ro">
<head>
    <meta charset="utf-8">
    <title>6. Ultima cifră a pătratului</title>
</head>
<body>
<h1>6. Ultima cifră a pătratului</h1>
<?php
function adaugaInLista($lista, $numar) {
    if ($lista == '') {
        return (string) $numar;
    }
    return $lista . ', ' . $numar;
}

function rezolva() {
    $lista = '';
    for ($n = 0; $n <= 99; $n++) {
        $patrat = $n * $n;
        $ultima = $n - 10 * (integer) ($n / 10);
        $ultimaPatrat = $patrat - 10 * (integer) ($patrat / 10);
        if ($ultima == $ultimaPatrat) {
            $lista = adaugaInLista($lista, $n);
        }
    }
    return $lista;
}

echo '<p>' . rezolva() . '</p>';
?>
</body>
</html>
