<!DOCTYPE html>
<html>
<body>
<form method="POST">
    Nom: <input type="text" name="nom"><br>
    Edat: <input type="text" name="edat"><br>
    <input type="submit" value="Enviar POST">
</form>

<?php
echo "GET:<br>";
print_r($_GET);

echo "<br>POST:<br>";
print_r($_POST);
?>
<p><strong>Santiago Alexandroff</strong></p>
</body>
</html>
