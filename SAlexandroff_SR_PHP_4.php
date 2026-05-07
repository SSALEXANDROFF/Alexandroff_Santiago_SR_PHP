<!DOCTYPE html>
<html>
<body>
<form method="POST">
    Usuari: <input type="text" name="usuari"><br>
    Password: <input type="password" name="password"><br>
    <input type="submit" value="Enviar">
</form>

<?php
if (isset($_POST['usuari']) && isset($_POST['password'])) {
    echo "Usuari: " . $_POST['usuari'] . "<br>";
    echo "Password: " . $_POST['password'];
}
?>
<p><strong>Santiago Alexandroff</strong></p>
</body>
</html>
