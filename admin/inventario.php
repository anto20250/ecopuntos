<?php

include("../config/sesiones.php");
include("../config/conexion.php");

?>


<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>
Inventario EcoPuntos
</title>


<link rel="stylesheet" href="../css/dashboard.css">

<link rel="stylesheet" href="../css/inventario.css">


</head>


<body>


<?php include("../includes/sidebar.php"); ?>


<div class="contenido">


<?php include("../includes/admin_navbar.php"); ?>



<div class="bienvenida">


<h1>
📦 Inventario EcoPuntos
</h1>


<p>
Cantidad total de materiales reciclados.
</p>


</div>




<div class="inventario-container">


<?php


$sql = "

SELECT 

m.nombre,

SUM(r.kilogramos) AS total_kg,

SUM(r.puntos_generados) AS total_puntos


FROM registros r


INNER JOIN materiales m

ON r.id_material = m.id_material


GROUP BY m.nombre


ORDER BY total_kg DESC


";


$resultado = $conexion->query($sql);



while($fila = $resultado->fetch(PDO::FETCH_ASSOC)){


?>


<div class="inventario-card">


<h2>

♻️

<?php echo $fila['nombre']; ?>

</h2>



<h3>

<?php echo $fila['total_kg']; ?> Kg

</h3>


<p>

⭐ <?php echo $fila['total_puntos']; ?> puntos generados

</p>


</div>


<?php

}

?>


</div>



</div>


</body>

</html>