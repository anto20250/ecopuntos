<?php

session_start();

include("config/conexion.php");


$usuario = $_POST['usuario'];
$password = $_POST['password'];


$sql = "
SELECT *
FROM usuarios
WHERE usuario = ?
AND password = ?
";


$stmt = $conexion->prepare($sql);

$stmt->execute([
    $usuario,
    $password
]);


$usuarioEncontrado = $stmt->fetch(PDO::FETCH_ASSOC);



if($usuarioEncontrado){


    $_SESSION['id_usuario'] = $usuarioEncontrado['id_usuario'];
    $_SESSION['nombre'] = $usuarioEncontrado['nombre'];
    $_SESSION['rol'] = $usuarioEncontrado['rol'];


    header("Location: admin/dashboard.php");


}else{


echo "

<script>
alert('Usuario o contraseña incorrectos');
window.location='login.php';
</script>

";


}

?>