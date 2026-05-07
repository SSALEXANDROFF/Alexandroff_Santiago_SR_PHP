<?php
$x = 10;
$y = 5;

function suma() {
    $GLOBALS['resultat'] = $GLOBALS['x'] + $GLOBALS['y'];
}

function multiplicar() {
    $GLOBALS['producte'] = $GLOBALS['x'] * $GLOBALS['y'];
}

suma();
multiplicar();

echo "Suma: " . $resultat . "<br>";
echo "Multiplicacio: " . $producte;
echo "<br><strong>Santiago Alexandroff</strong>";
?>
