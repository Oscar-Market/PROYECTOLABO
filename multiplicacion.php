<!DOCTYPE html>
<html>
<body>

<h2>Multiplicación</h2>

<form method="post">
<input type="number" name="a" placeholder="Número 1">
<input type="number" name="b" placeholder="Número 2">
<button>Calcular</button>
</form>

<?php
if($_POST){
echo "Resultado: " . ($_POST['a'] * $_POST['b']);
}
?>

<h2>Suma de cuadrados</h2>

<form method="post">
<input type="number" name="x">
<input type="number" name="y">
<button name="cuad">Calcular</button>
</form>

<?php
if(isset($_POST['cuad'])){
echo "Resultado: " . ($_POST['x']*$_POST['x'] + $_POST['y']*$_POST['y']);
}
?>

</body>
</html>