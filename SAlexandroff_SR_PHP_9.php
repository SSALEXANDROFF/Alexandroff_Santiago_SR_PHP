<!DOCTYPE html>
<html>
<body>
<form method="POST">
    Nom: <input type="text" name="nom"><br>
    <input type="submit" value="Enviar">
</form>

<?php
if (isset($_REQUEST['nom'])) {
    echo "Nom via REQUEST: " . $_REQUEST['nom'];
}
?>

<br><br>
<a href="?nom=Joan">Prova amb GET</a>
<p><strong>Santiago Alexandroff</strong></p>
</body>
</html>
