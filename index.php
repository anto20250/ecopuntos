<?php
include("config/conexion.php");

include("includes/header.php");
include("includes/navbar.php");
?>
<section class="hero">
<div class="container">
<div class="row align-items-center">
<div class="col-md-6">
<h1>
Transforma el reciclaje en <span>EcoPuntos</span>
</h1>
<p>
Un sistema que motiva a reciclar, competir y cuidar el medio ambiente.
</p>

<a href="#" class="btn btn-success btn-lg">
Ver Ranking
</a>
</div>
<div class="col-md-6 text-center">

<img src="img/logo.png" class="hero-logo">
</div>
</div>
</div>
</section>
<section class="container cards">
<div class="card-eco">
<h3>♻️ Reciclaje</h3>
<p>
Registra papel, botellas y tapas recicladas.
</p>
</div>

<div class="card-eco">

<h3>🏆 Competencia</h3>

<p>
Las secciones acumulan puntos automáticamente.
</p>

</div>
<div class="card-eco">

<h3>⭐ EcoPuntos</h3>
<p>
Cada kilo reciclado genera puntos.
</p>
</div>
</section>

<section id="premios" class="premios-section py-5">
    <div class="container">
        <div class="text-center mb-4">
            <span class="emoji-premios">🎁</span>
            <h2>PREMIOS</h2>
            <p class="lead-text">¡Participa para ganar grandes premios!</p>
        </div>
        <ul class="premios-list">
            <li>UN DIPLOMA POR SALÓN</li>
            <li>UNA MEDALLA POR SALÓN</li>
            <li>CAJA SORPRESA DE ANTOJOS</li>
            <li>RECONOCIMIENTO PREMIADO AL FINAL DE AÑO AL MAYOR COLECCIONADOR DE MEDALLAS</li>
        </ul>
        <p class="premios-note">AL FIN DE MES SE HARÁ LA ENTREGA DE LOS PREMIOS</p>
    </div>
</section>

<section class="como-funciona container my-5">
    <h2 class="text-center mb-4">¿Cómo participar en EcoPuntos?</h2>
    <div class="row text-center">
        <div class="col-md-4">
            <div class="paso">
                <div class="numero-paso">1</div>
                <h4>Separa</h4>
                <p>Junta papel, botellas plásticas y tapas en tu salón de clases.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="paso">
                <div class="numero-paso">2</div>
                <h4>Pesa y Registra</h4>
                <p>Lleva los materiales al centro de acopio del colegio para pesarlos.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="paso">
                <div class="numero-paso">3</div>
                <h4>Suma Puntos</h4>
                <p>¡Tu sección acumula EcoPuntos y sube en el ranking escolar!</p>
            </div>
        </div>
    </div>
</section>

<section id="estadisticas" class="guia-aceptados bg-light py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="emoji-exito">✅</span>
            <h2 class="titulo-exito">¡Todo esto SÍ suma EcoPuntos!</h2>
            <p class="text-muted lead">Revisa los materiales permitidos y cómo debes traerlos desde casa o recolectarlos en el aula:</p>
        </div>
        
        <div class="row">
            <!-- Botellas plásticas -->
            <div class="col-md-4 mb-4">
                <div class="si-material-box p-4 border rounded shadow-sm h-100">
                    <h5 class="text-success">✔ Botellas de Plástico (PET 1)</h5>
                    <p>Botellas de agua, gaseosas, jugos o rehidratantes que compras en el kiosco o traes en tu lonchera. Recuerda enjuagarlas y, lo más importante: **¡aplastarlas por completo!** para que ocupen menos espacio.</p>
                </div>
            </div>
            
            <!-- Papel y cuadernos -->
            <div class="col-md-4 mb-4">
                <div class="si-material-box p-4 border rounded shadow-sm h-100">
                    <h5 class="text-success">✔ Cuadernos y Libros Viejos</h5>
                    <p>Cuadernos de años pasados que ya no uses, libros de actividades resueltos, hojas de exámenes antiguas, hojas de block impresas o cartulinas de proyectos anteriores. El papel debe estar seco.</p>
                </div>
            </div>
            
            <!-- Tapitas -->
            <div class="col-md-4 mb-4">
                <div class="si-material-box p-4 border rounded shadow-sm h-100">
                    <h5 class="text-success">✔ Tapitas Plásticas</h5>
                    <p>Todas las tapas de botellas de refresco, agua o envases de leche. Son ideales porque son pequeñas, fáciles de recolectar en un bidón dentro del aula y suelen dar puntos extra por kilo.</p>
                </div>
            </div>
        </div>

        <div class="row mt-2">
            <!-- Archivos de oficina/profesores -->
            <div class="col-md-6 mb-4">
                <div class="si-material-box p-4 border rounded shadow-sm h-100">
                    <h5 class="text-success">✔ Hojas de Impresora y Periódicos</h5>
                    <p>Hojas bond blancas o de colores que hayan sido impresas por un solo lado (sirven para reciclar), periódicos viejos, revistas de la biblioteca en desuso y folletos escolares de eventos pasados.</p>
                </div>
            </div>

            <!-- Cajas de cartón -->
            <div class="col-md-6 mb-4">
                <div class="si-material-box p-4 border rounded shadow-sm h-100">
                    <h5 class="text-success">✔ Cajas y Cartón Limpio</h5>
                    <p>Cajas de cartón corrugado de embalajes, cajas de cereales, cajas de zapatos o carpetas de cartulina antigua. Para entregarlas, debes **desarmar las cajas y dejarlas completamente planas**.</p>
                </div>
            </div>
        </div>

    </div>
</section>

<section class="guia-no-aceptados bg-white py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="emoji-alerta">⚠️</span>
            <h2 class="titulo-alerta">¡Todo esto NO se acepta EcoPuntos!</h2>
            <p class="text-muted lead">Para que los EcoPuntos de tu salón sean válidos y no dañemos la limpieza del colegio, evita traer estos materiales:</p>
        </div>
        
        <div class="row">
            <!-- Caso típico del recreo -->
            <div class="col-md-4 mb-4">
                <div class="no-material-box p-4 border rounded shadow-sm h-100">
                    <h5 class="text-danger">❌ Restos de Comida o Kiosco</h5>
                    <p>Cáscaras de fruta, restos de sándwiches, bolsas de papitas, chicles o empaques de golosinas. Estos van directo a los basureros comunes del patio, nunca a las cajas de reciclaje del aula.</p>
                </div>
            </div>
            
            <!-- El problema del jugo/gaseosa en el aula -->
            <div class="col-md-4 mb-4">
                <div class="no-material-box p-4 border rounded shadow-sm h-100">
                    <h5 class="text-danger">❌ Botellas con Líquido o Yogur</h5>
                    <p>No guardes botellas que aún tengan jugo, gaseosa, lácteos o agua. Si dejas líquido dentro, el contenedor olerá mal, atraerá hormigas al salón y arruinará el esfuerzo de toda la sección.</p>
                </div>
            </div>
            
            <!-- Útiles escolares que NO se reciclan -->
            <div class="col-md-4 mb-4">
                <div class="no-material-box p-4 border rounded shadow-sm h-100">
                    <h5 class="text-danger">❌ Papel de Limpieza Usado</h5>
                    <p>Servilletas del almuerzo, pañuelos desechables con los que te limpiaste la nariz o papel usado para limpiar la pizarra. Por higiene y salud de tus compañeros, este material está prohibido.</p>
                </div>
            </div>
        </div>

        
    </div>
</section>












<section id="ranking" class="ranking-preview">

<h2>
🏆 Ranking de Secciones
</h2>


<?php


$sql = "

SELECT *

FROM secciones

ORDER BY puntos_totales DESC

LIMIT 10

";


$resultado = $conexion->query($sql);


$ranking=[];


while($fila=$resultado->fetch(PDO::FETCH_ASSOC)){

$ranking[]=$fila;

}


?>



<div class="podio">


<?php if(isset($ranking[1])): ?>

<div class="puesto segundo">

<div class="medalla">
🥈
</div>

<h3>

<?php echo $ranking[1]['nombre_seccion']; ?>

</h3>


<p>

⭐ <?php echo $ranking[1]['puntos_totales']; ?> puntos

</p>

</div>

<?php endif; ?>

<?php if(isset($ranking[0])): ?>

<div class="puesto primero">

<div class="medalla">
🥇
</div>


<h3>
<?php echo $ranking[0]['nombre_seccion']; ?>
</h3>

<p>
⭐ <?php echo $ranking[0]['puntos_totales']; ?> puntos
</p>

</div>
<?php endif; ?>
<?php if(isset($ranking[2])): ?>

<div class="puesto tercero">


<div class="medalla">

🥉

</div>
<h3>
<?php echo $ranking[2]['nombre_seccion']; ?>

</h3>
<p>

⭐ <?php echo $ranking[2]['puntos_totales']; ?> puntos

</p>
</div>


<?php endif; ?>

</div>

<!-- TABLA DEL RESTO -->

<div class="tabla-ranking">
<table>
<tr>

<th>
Posición
</th>


<th>
Sección
</th>


<th>
Kg reciclados
</th>

<th>
Puntos
</th>
</tr>
<?php

for($i=3;$i<count($ranking);$i++){
?>
<tr>
<td>
<?php echo $i+1; ?>
</td>
<td>
<?php echo $ranking[$i]['nombre_seccion']; ?>
</td>
<td>
<?php echo $ranking[$i]['kg_totales']; ?> kg
</td>
<td>

⭐ <?php echo $ranking[$i]['puntos_totales']; ?>
</td>

</tr>

<?php
}

?>
</table>
</div>
</section>
<section class="reflexion-verde py-5">
    <div class="container text-center max-width-800">
        <span class="emoji-header">🌱</span>
        <h2 class="mb-4">Una huella para el futuro</h2>
        
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <p class="lead-text mb-4">
                    Cada botella que decides aplastar, cada hoja de cuaderno que no termina en la basura ordinaria y cada tapita que guardas, cuenta una historia diferente para nuestro planeta. 
                </p>
                
                <div class="frase-destacada p-4 mb-4">
                    <p class="mb-0">
                        "La Tierra no es una herencia de nuestros padres, sino un préstamo de nuestros hijos." 
                        <br><small class="text-muted">— Proverbio indígena</small>
                    </p>
                </div>

                <p class="body-text mb-5">
                    EcoPuntos no nació solo para premiar a la sección que junte más kilos. Nació para recordarnos que el colegio es nuestro segundo hogar y que las pequeñas acciones colectivas tienen el poder de transformar el mundo. Cuando reciclas con tus compañeros de aula, estás aprendiendo empatía, constancia y respeto por la vida.
                </p>

                
            </div>
        </div>
    </div>
</section>


<?php

include("includes/footer.php");

?>