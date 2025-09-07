<?php 
function generaPassword($lunghezza, $upper, $lower, $digits, $symbols)
{
    $maiuscole = range('A', 'Z');
    $minuscole = range('a', 'z');
    $cifre = range(0, 9);
    $simboli = str_split('!@#$%^&*()-_=+[]{};:,.<>?/|\\`~');


    $pool = [];
    if ($upper) {
        $pool = array_merge($pool, $maiuscole);
    }
    if ($lower) {
        $pool = array_merge($pool, $minuscole);
    }
    if ($digits) {
        $pool = array_merge($pool, $cifre);
    }
    if ($symbols) {
        $pool = array_merge($pool, $simboli);
    }
    if (empty($pool)) {
        $pool = array_merge($maiuscole, $minuscole, $cifre, $simboli);
    }

    $maiuscolaRandom = $maiuscole[random_int(0, count($maiuscole) - 1)];
    $minuscolaRandom = $minuscole[random_int(0, count($minuscole) - 1)];
    $cifraRandom = $cifre[random_int(0, count($cifre) - 1)];
    $simboloRandom = $simboli[random_int(0, count($simboli) - 1)];



    $passwordCasuale = '';
    if ($upper) {
        $passwordCasuale .= $maiuscolaRandom;
    }
    if ($lower) {
        $passwordCasuale .= $minuscolaRandom;
    }
    if ($digits) {
        $passwordCasuale .= $cifraRandom;
    }
    if ($symbols) {
        $passwordCasuale .= $simboloRandom;
    }

    $shufflePassword = str_split($passwordCasuale);
    shuffle($shufflePassword);
    $passwordCasuale = implode('', $shufflePassword);

    $dagenerare = $lunghezza - strlen($passwordCasuale);

    for ($i = 0; $i < $dagenerare; $i++) {
        $randomIndex = random_int(0, sizeof($pool) - 1);
        $passwordCasuale .= $pool[$randomIndex];
    }

    return $passwordCasuale;
}
?>
