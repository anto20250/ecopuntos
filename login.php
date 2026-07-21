<?php

include("includes/header.php");

?>


<link rel="stylesheet" href="css/login.css">


<div class="login-container">


<div class="login-box">


<img src="img/logo.png">


<h2>
EcoPuntos
</h2>


<p>
Acceso para encargados
</p>


<form action="validar_login.php" method="POST">


<input 
type="text"
name="usuario"
placeholder="Usuario"
required>


<input 
type="password"
name="password"
placeholder="Contraseña"
required>


<button>
Ingresar
</button>


</form>


</div>


</div>


<?php

include("includes/footer.php");

?>