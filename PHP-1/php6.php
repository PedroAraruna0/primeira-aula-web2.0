<?php

$capital = $_POST['capital'];
$taxa = $_POST['taxa'];
$tempo = $_POST['tempo'];

$taxaDecimal = $taxa / 100;

$juros = $capital * $taxaDecimal * $tempo;

echo "<h1>Juros Simples</h1>";
echo "<p>Capital: R$ " . number_format($capital, 2) . "</p>";
echo "<p>Taxa: $taxa% ao mês</p>";
echo "<p>Tempo: $tempo meses</p>";
echo "<p>Juros: R$ " . number_format($juros, 2) . "</p>";
echo "<p>Montante final: R$ " . number_format($capital + $juros, 2) . "</p>";
?>