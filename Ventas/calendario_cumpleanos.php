<?php
	require_once "../../App/Configuracion/config.php";

Conectar::Seguridad_Modular();
if (Helper::buscar_valor_en_array($_SESSION['mis_privilegios'], 27) === false) {
	echo "<script>javascript:history.back(1)</script>";
	exit;
}

$cal_config = array(
	'titulo' => 'Calendario de Agentes',
	'subtitulo' => 'Consulta los cumpleaños de los agentes por agencia, mes por mes.',
	'url' => dominio . '/Core/Ajax/ajax_agentes_calendario.php',
	'grupo_campo' => 'agencia',
	'grupo_todos' => 'Todas las agencias',
	'grupo_vacio' => 'Sin agencia',
	'mostrar_agente' => true,
	'buscar' => 'Buscar por nombre...'
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<?php require_once "../../App/metas.php"; ?>
</head>
<body>
	<?php
		require("../../App/Elementos/nav-modulos.php");
		require_once("../../App/Elementos/calendario-cumpleanos.php");
	?>

	<?php	require_once('../../App/Mensajes/mensajes.php');	?>
	<?php	require_once('../../gadgets_modulos.php');	?>
	<?php require_once "../../App/scripts.php"; ?>
	<?php	require_once('../../gadget_scripts_modulos.php');	?>
</body>
</html>
