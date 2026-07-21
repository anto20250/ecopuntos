<?php

include("../config/sesiones.php");
include("../config/conexion.php");

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>
Registrar reciclaje - EcoPuntos
</title>


<link rel="stylesheet" href="../css/dashboard.css">

<link rel="stylesheet" href="../css/registrar.css">


</head>


<body>


<?php include("../includes/sidebar.php"); ?>


<div class="contenido">

<?php include("../includes/admin_navbar.php"); ?>

<div class="bienvenida">

<h1>
♻️ Registrar reciclaje
</h1>

<p>
Registra los kilos entregados por cada sección.
</p>

</div>

<div class="form-box">


<form action="guardar_registro.php" method="POST">



<label>
Sección participante
</label>


<select name="seccion" required>


<option value="">
Seleccione una sección
</option>

<?php

$sql="
SELECT *
FROM secciones
ORDER BY nombre_seccion
";


$resultado=$conexion->query($sql);



while($fila=$resultado->fetch(PDO::FETCH_ASSOC)){


echo "

<option value='".$fila['id_seccion']."'>
".$fila['nombre_seccion']."
</option>

";


}


?>


</select>




<label>
Material reciclado
</label>


<select name="material" required>


<option value="">
Seleccione material
</option>


<?php


$sql="
SELECT *
FROM materiales
";


$resultado=$conexion->query($sql);



while($fila=$resultado->fetch(PDO::FETCH_ASSOC)){


echo "

<option value='".$fila['id_material']."'>
".$fila['nombre']." - ".$fila['puntos_por_kg']." puntos/kg
</option>

";


}


?>


</select>





<label>
Cantidad (Kg)
</label>


<input 
type="number"
name="kilogramos"
step="0.01"
min="0.01"
required
>



<button type="submit">

Guardar reciclaje

</button>



</form>


</div>



</div>



</body>

</html>