é<?php
    $peso = 43;
    $altura = 1.58;

    $imc = $peso / ($altura * $altura);

    echo "Seu IMC é $imc <br>";
    if ($imc <= 16) {
        echo "Magreza grau III"; }
    elseif ($imc >= 16 && $imc < 16.9) {
        echo "Magreza grau II"; }
    elseif ($imc >= 17 && $imc < 18.4) {
        echo "Magreza grau I"; }
    elseif ($imc >= 18.5 && $imc < 24.9) {
        echo "Eutrofia"; }
    elseif ($imc >= 25 && $imc < 29.9) {
        echo "Pré-Obesidade"; }
    elseif ($imc >= 30 && $imc < 34.9) {
        echo "Obresidade moderada (grau I)"; }
    elseif ($imc >= 35 && $imc < 39.9) {
        echo "Obesidade severa (grau II)"; }
    else {
        echo "Obesidade muito severa (grau III)"; }

?>