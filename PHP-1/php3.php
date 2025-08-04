<?php
$raio = $_POST['raio'];
$area = pi() * ($raio ** 2);

echo "<h1>A área da pizza com raio de $raio cm é: " . number_format($area, 2) . " cm²</h1>";
?>