<?php

include("../config/sesiones.php");
include("../config/conexion.php");


// Total kilos reciclados

$sql = "

SELECT SUM(kilogramos) AS total

FROM registros

";

$resultado = $conexion->query($sql);

$totalKg = $resultado->fetch(PDO::FETCH_ASSOC);




// Total puntos

$sql = "

SELECT SUM(puntos_generados) AS total

FROM registros

";


$resultado = $conexion->query($sql);

$totalPuntos = $resultado->fetch(PDO::FETCH_ASSOC);



?>


<!DOCTYPE html>

<html lang="es">


<head>


<meta charset="UTF-8">


<title>
Estadísticas EcoPuntos
</title>


<link rel="stylesheet" href="../css/dashboard.css">


<link rel="stylesheet" href="../css/estadisticas.css">



<!-- Chart.js -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


</head>


<body>



<?php include("../includes/sidebar.php"); ?>


<div class="contenido">


<?php include("../includes/admin_navbar.php"); ?>



<div class="bienvenida">


<h1>
📊 Estadísticas EcoPuntos
</h1>


<p>
Datos generales del reciclaje.
</p>


</div>




<div class="estadisticas-cards">


<div class="estadistica">

<h3>
♻️ Kg reciclados
</h3>


<h2>

<?php echo $totalKg['total'] ?? 0; ?>

Kg

</h2>


</div>



<div class="estadistica">


<h3>
⭐ Puntos generados
</h3>


<h2>

<?php echo $totalPuntos['total'] ?? 0; ?>

</h2>


</div>


</div>





<div class="graficos">


<div class="grafico-box">

<h2>
Materiales reciclados
</h2>


<canvas id="materialesChart"></canvas>


</div>



<div class="grafico-box">


<h2>
Puntos por sección
</h2>


<canvas id="seccionesChart"></canvas>


</div>


</div>



</div>



<script src="../js/estadisticas.js"></script>


</body>

</html>