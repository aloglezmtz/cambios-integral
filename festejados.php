<?php
   require_once "./App/Configuracion/config.php";
   require_once 'Core/Principal.inc.php';

  Conectar::seguridad();
  date_default_timezone_set('America/Monterrey');

  $cal_config = array(
    'titulo' => 'Cumpleaños Imacop',
    'subtitulo' => 'Consulta los cumpleaños del equipo Imacop, mes por mes.',
    'url' => dominio . '/Core/Ajax/ajax_festejados_calendario.php',
    'grupo_campo' => 'area',
    'grupo_todos' => 'Todas las áreas',
    'grupo_vacio' => 'Sin área',
    'mostrar_agente' => false,
    'buscar' => 'Buscar por colaborador...'
  );
?>
<!DOCTYPE html>
<html lang='es' class=''>

	<head>
		<?php require_once "./App/metas.php"; ?>
	</head>
	<body>
		<?php
			require_once("App/Elementos/nav-principal.php");
			require_once('App/Mensajes/mensajes.php');
			require_once("App/Elementos/calendario-cumpleanos.php");
		?>

				<?php	require_once 'gadgets.php'; ?>

    		<?php
          require_once "./App/scripts.php";
    			require_once 'gadget_scripts.php';
    		?>

	</body>
</html>