<?php
session_start();

$_SESSION['nom'] = "Maria";
$_SESSION['edat'] = 25;

echo "Nom de la sessio: " . $_SESSION['nom'] . "<br>";
echo "Edat de la sessio: " . $_SESSION['edat'];
echo "<br><strong>Santiago Alexandroff</strong>";
?>
