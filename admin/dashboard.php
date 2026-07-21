<?php

include("../config/sesiones.php");
include("../config/conexion.php");


// TOTAL DE KG

$sql = "SELECT COALESCE(SUM(kilogramos),0) AS total FROM registros";
$resultado = $conexion->query($sql);
$totalKg = $resultado->fetch(PDO::FETCH_ASSOC);


// TOTAL DE PUNTOS

$sql = "SELECT COALESCE(SUM(puntos_generados),0) AS total FROM registros";
$resultado = $conexion->query($sql);
$totalPuntos = $resultado->fetch(PDO::FETCH_ASSOC);


// SECCIÓN LÍDER

$sql = "

SELECT nombre_seccion, puntos_totales

FROM secciones

ORDER BY puntos_totales DESC

LIMIT 1

";

$resultado = $conexion->query($sql);
$lider = $resultado->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard EcoPuntos</title>

<link rel="stylesheet" href="../css/dashboard.css">

</head>

<body>

<?php include("../includes/sidebar.php"); ?>

<div class="contenido">

<?php include("../includes/admin_navbar.php"); ?>


<div class="bienvenida">

<h1>

Bienvenido,

<?php echo $_SESSION['nombre']; ?>

🌱

</h1>

<p>

Administra el reciclaje y controla los EcoPuntos de las secciones.

</p>

</div>




<div class="tarjetas">



<div class="tarjeta">

<h3>
♻️
</h3>

<p>
Total reciclado
</p>

<h2>

<?php echo number_format($totalKg['total'],2); ?>

Kg

</h2>

</div>




<div class="tarjeta">

<h3>
⭐
</h3>

<p>
EcoPuntos acumulados
</p>

<h2>

<?php echo $totalPuntos['total']; ?>

</h2>

</div>





<div class="tarjeta">

<h3>
🏆
</h3>

<p>
Sección líder
</p>

<h2>

<?php

if($lider){

echo $lider['nombre_seccion'];

}else{

echo "Sin datos";

}

?>

</h2>

<p>

<?php

if($lider){

echo "⭐ ".$lider['puntos_totales']." puntos";

}

?>

</p>

</div>



</div>


</div>


</body>

</html>