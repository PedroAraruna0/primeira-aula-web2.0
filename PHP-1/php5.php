<?php

$a = $_POST['a'];
$b = $_POST['b'];

if ($b != 0) {
    $divisao = $a / $b;
    echo "<h1>Resultado: $a ÷ $b = " . number_format($divisao, 2) . "</h1>";
} else {
    echo "<h1>Erro: Divisão por zero não é permitida!</h1>";
}
?>