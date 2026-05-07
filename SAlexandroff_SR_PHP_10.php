<?php
echo "Variables d'entorn:<br>";
print_r($_ENV);

echo "<br><br>";
if (isset($_ENV['PATH'])) {
    echo "PATH: " . $_ENV['PATH'];
} else {
    echo "La variable PATH no esta disponible en aquest entorn";
}
echo "<br><strong>Santiago Alexandroff</strong>";
?>
