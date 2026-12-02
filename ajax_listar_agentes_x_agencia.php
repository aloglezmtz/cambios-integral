<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_agentes_cumpleanos.inc.php';
	if(isset($_POST))
	{
		$nombre_agencia=$_POST['nombre_agencia']??"";

		if($nombre_agencia!="")
		{
			$cum=new Cumpleanos();
			echo json_encode($cum->listar_agentes_por_agencia($nombre_agencia));
		}

	}
?>