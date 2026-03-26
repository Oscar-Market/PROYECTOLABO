<!DOCTYPE html>
<html>
<body>

<h2>Factorial</h2>

<form method="post">
<input type="number" name="n">
<button>Calcular</button>
</form>

<?php
if($_POST){
$n = $_POST['n'];
$f = 1;

for($i=1; $i <= $n; $i++){
$f *= $i;
}

echo "Resultado: " . $f;
}
?>

</body>
</html>