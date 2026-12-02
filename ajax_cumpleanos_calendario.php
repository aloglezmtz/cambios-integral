<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_agentes_cumpleanos.inc.php';

	header('Content-Type: application/json; charset=utf-8');

	$mis_privilegios=$_SESSION['mis_privilegios']??array();
	$privilegios_permitidos=array(42,27,50,51,52,63);
	$puede_ver=false;
	foreach($privilegios_permitidos as $privilegio){
		if(Helper::buscar_valor_en_array($mis_privilegios,$privilegio)!==false){$puede_ver=true;break;}
	}
	if(!$puede_ver){ echo json_encode(array()); exit; }

	$cum = new Cumpleanos();
	echo json_encode($cum->listar_para_calendario(), JSON_UNESCAPED_UNICODE);
?>