<!DOCTYPE html>
<html>
<body>

<h2>Fibonacci</h2>

<form method="post">
<input type="number" name="num">
<button>Calcular</button>
</form>

<?php
if($_POST){
$n = $_POST['num'];

$a = 0;
$b = 1;

for($i=0; $i < $n; $i++){
echo $a . " ";
$temp = $a + $b;
$a = $b;
$b = $temp;
}
}
?>

</body>
</html>