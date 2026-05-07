<?php
setcookie("usuari", "Joan", time() + 3600);
setcookie("color", "blau", time() + 3600);

if (isset($_COOKIE['usuari'])) {
    echo "Usuari guardat: " . $_COOKIE['usuari'] . "<br>";
}
if (isset($_COOKIE['color'])) {
    echo "Color preferit: " . $_COOKIE['color'];
}
echo "<br><strong>Santiago Alexandroff</strong>";
?>
