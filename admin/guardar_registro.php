<?php


include("../config/sesiones.php");

include("../config/conexion.php");



$seccion = $_POST['seccion'];

$material = $_POST['material'];

$kilogramos = $_POST['kilogramos'];





// Obtener puntos del material

$sql = "

SELECT puntos_por_kg

FROM materiales

WHERE id_material = ?

";


$stmt=$conexion->prepare($sql);


$stmt->execute([$material]);



$materialData=$stmt->fetch(PDO::FETCH_ASSOC);



$puntosKg=$materialData['puntos_por_kg'];



// Calcular puntos

$puntos=$kilogramos * $puntosKg;



// Guardar registro

$sql="

INSERT INTO registros

(
id_seccion,
id_material,
kilogramos,
puntos_generados,
id_usuario
)

VALUES

(?,?,?,?,?)

";



$stmt=$conexion->prepare($sql);



$stmt->execute([

$seccion,

$material,

$kilogramos,

$puntos,

$_SESSION['id_usuario']

]);




// Actualizar puntos y kilos de la sección


$sql="

UPDATE secciones

SET

kg_totales = kg_totales + ?,

puntos_totales = puntos_totales + ?

WHERE id_seccion = ?

";


$stmt=$conexion->prepare($sql);



$stmt->execute([

$kilogramos,

$puntos,

$seccion

]);




echo "

<script>

alert('Reciclaje registrado correctamente');

window.location='registrar.php';

</script>

";


?>