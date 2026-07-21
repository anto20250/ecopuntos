<div class="sidebar" id="sidebar">
  <!-- Botón hamburguesa para abrir/cerrar -->
  <button class="menu-toggle" id="menuToggle">☰</button>

  <h3 class="sidebar-title"><span>🌱︎ EcoPuntos</span></h3>

  <!-- Enlaces de navegación con PHP activo dinámico -->
  <?php 
    // Detectamos la página actual para pintar la clase .active automáticamente
    $pagina_actual = basename($_SERVER['PHP_SELF']); 
  ?>

  <nav class="sidebar-menu">
    <a href="dashboard.php" class="<?= ($pagina_actual == 'dashboard.php') ? 'active' : ''; ?>">
      <span class="icon">📊︎</span>
      <span class="text">Dashboard</span>
    </a>
    <a href="registrar.php" class="<?= ($pagina_actual == 'registrar.php') ? 'active' : ''; ?>">
      <span class="icon">♻︎</span>
      <span class="text">Registrar reciclaje</span>
    </a>
    <a href="inventario.php" class="<?= ($pagina_actual == 'inventario.php') ? 'active' : ''; ?>">
      <span class="icon">⌸</span>
      <span class="text">Inventario</span>
    </a>
    <a href="ranking.php" class="<?= ($pagina_actual == 'ranking.php') ? 'active' : ''; ?>">
      <span class="icon">⚔</span>
      <span class="text">Ranking</span>
    </a>
    <a href="estadisticas.php" class="<?= ($pagina_actual == 'estadisticas.php') ? 'active' : ''; ?>">
      <span class="icon">Δ</span>
      <span class="text">Estadísticas</span>
    </a>
  </nav>

  <!-- Botón de salida empujado al fondo -->
  <a href="../logout.php" class="sidebar-logout">
    <span class="icon">➔</span>
    <span class="text">Cerrar sesión</span>
  </a>
</div>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const sidebar = document.getElementById("sidebar");
  const menuToggle = document.getElementById("menuToggle");

  // 1. Leer el estado guardado en las cookies al cargar la página
  const sidebarStatus = document.cookie.split('; ').find(row => row.startsWith('sidebar='));
  
  if (sidebarStatus) {
    const isExpanded = sidebarStatus.split('=')[1] === 'expanded';
    if (isExpanded) {
      sidebar.classList.add("expanded");
    } else {
      sidebar.classList.remove("expanded");
    }
  }

  // 2. Escuchar el clic para alternar el menú y guardar la nueva preferencia
  menuToggle.addEventListener("click", () => {
    sidebar.classList.toggle("expanded");
    
    // Guardamos el estado actual en una cookie que dura 30 días
    const status = sidebar.classList.contains("expanded") ? "expanded" : "collapsed";
    document.cookie = `sidebar=${status}; path=/; max-age=${60*60*24*30}`;
  });
});
</script>

