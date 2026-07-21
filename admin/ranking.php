<?php

include("../config/sesiones.php");
include("../config/conexion.php");

?>


<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>
Ranking EcoPuntos
</title>


<link rel="stylesheet" href="../css/dashboard.css">

<link rel="stylesheet" href="../css/ranking.css">


</head>


<body>


<?php include("../includes/sidebar.php"); ?>


<div class="contenido">


<?php include("../includes/admin_navbar.php"); ?>



<div class="bienvenida">


<h1>
🏆 Ranking EcoPuntos
</h1>


<p>
Clasificación de las secciones participantes.
</p>


</div>



<div class="ranking-container">



<?php


$sql = "

SELECT *

FROM secciones

ORDER BY puntos_totales DESC

";



$resultado = $conexion->query($sql);



$puesto = 1;



while($fila = $resultado->fetch(PDO::FETCH_ASSOC)){



$medalla="";


if($puesto==1){

$medalla="🥇";

}

elseif($puesto==2){

$medalla="🥈";

}

elseif($puesto==3){

$medalla="🥉";

}

else{

$medalla="🏅";

}



?>


<div class="ranking-card">


<div class="puesto">

<?php echo $medalla; ?>

</div>


<div class="datos">


<h2>

<?php echo $fila['nombre_seccion']; ?>

</h2>


<p>

⭐ <?php echo $fila['puntos_totales']; ?> puntos

</p>


<p>

♻️ <?php echo $fila['kg_totales']; ?> kg reciclados

</p>


</div>


</div>



<?php


$puesto++;

}



?>



</div>


</div>



</body>

</html>