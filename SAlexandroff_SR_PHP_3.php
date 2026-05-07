<!DOCTYPE html>
<html>
<body>
<form method="GET">
    Nom: <input type="text" name="nom"><br>
    Edat: <input type="text" name="edat"><br>
    <input type="submit" value="Enviar">
</form>

<?php
if (isset($_GET['nom'])) {
    echo "Hola " . $_GET['nom'] . "!<br>";
}
if (isset($_GET['edat'])) {
    echo "Tens " . $_GET['edat'] . " anys.";
}
?>
<p><strong>Santiago Alexandroff</strong></p>
</body>
</html>