<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_agentes_cumpleanos.inc.php';

	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],42)===false || !isset($_GET['id']) ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}


	if(isset($_POST['b_guardar'])){
		$cum=new Cumpleanos;
		$cum->modificar((int)$_POST['c_id']);
		exit;
	}


	$id_modificar=(int)$_GET['id'];

	$cum=new Cumpleanos;
	$registro=$cum->obtener_registro($id_modificar);

	if(count($registro)==0){
		echo "<script>javascript:history.back(1)</script>";exit;
	}

	$param=$_GET['param']??"Todos";
	$bus=$_GET['bus']??"Todos";
	$pagina=$_GET['pagina']??0;

?>
<!DOCTYPE html>
<html lang="es">

	<head>
		<?php require_once "../../App/metas.php"; ?>
		<link rel="stylesheet" href="<?php echo dominio; ?>/css/imagen_previa.css">
		<script>
			function validar_formulario()
			{
					var error="";
					var cont_error=0;

					var nombre = $("#c_nombre").val();
					var fecha_nacimiento = $("#c_fecha_nacimiento").val();

					 var agencia = $("#c_agencia").val();
					 var agencias=$("#list_agencias").find("option[value='"+agencia+"']");
					 if(agencias !=null && agencias.length>0){
						  cont_error= cont_error;
					 }
					 else
					 {
						error+="El Valor No Existe Dentro de la Lista de <b>Agencias</b><br>";cont_error++;
					 }

					 var agente = $("#c_agente").val();
					 var agentes=$("#list_agentes").find("option[value='"+agente+"']");
					 if(agentes !=null && agentes.length>0){
						  cont_error= cont_error;
					 }
					 else
					 {
						error+="El Valor No Existe Dentro de la Lista de <b>Agentes</b><br>";cont_error++;
					 }

					//Nombre
					 if(nombre==""){
						error+="Capture el <b>Nombre</b> Por favor! <br>";cont_error++;
						if ($("#div_nombre").hasClass('has-success')){$("#div_nombre").removeClass("has-success");}
						$("#div_nombre").addClass("has-error");
					 }
					else{
						if ($("#div_nombre").hasClass('has-error')){$("#div_nombre").removeClass("has-error");}
						$("#div_nombre").addClass("has-success");
					}

				  	//Fecha de nacimiento
					 if(fecha_nacimiento==""){
						error+="Capture la <b>Fecha de Nacimiento</b> Por favor! <br>";cont_error++;
						if ($("#div_fecha_nacimiento").hasClass('has-success')){$("#div_fecha_nacimiento").removeClass("has-success");}
						$("#div_fecha_nacimiento").addClass("has-error");
					 }
					 else{
						if ($("#div_fecha_nacimiento").hasClass('has-error')){$("#div_fecha_nacimiento").removeClass("has-error");}
						$("#div_fecha_nacimiento").addClass("has-success");
					 }

					if(cont_error>0){
						$("#Msg_Error").html(error);
						$('#errorForm').modal('show');
						return false;
					}
				}
		</script>

	</head>

	<body>

			<?php	require_once("../../App/Elementos/nav-modulos.php"); 	?>

			<!-- Page Content -->
	    <div class="row">



				<!-- Container -->
				<div class='col-md-12'>

					<div class='col-md-3'></div>

					<div class='col-md-9'>

						<h3 class='animated pulse infinite'>
							<span class='glyphicon glyphicon-align-left'></span>
								Editar Cumpleaños
						</h3>


					<?php	require_once('../../App/Mensajes/mensajes.php');	?>

					<form method='post' autocomplete="off" enctype="multipart/form-data">

						<div class="panel panel-default wow bounceInRight">

							<div class="panel-heading">
								<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
								<span class='titulo_panel'>&nbsp;&nbsp;Editar Cumpleaños
								<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
							</div>


							<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >

									<input type="hidden" class="form-control" name='c_id' value="<?php echo $registro[0]['id_cumpleanos']; ?>">


									<datalist id="list_agencias">
										<?php
											$cum=new Cumpleanos;
											$lista_agencias=$cum->listar_agencias();
											for($i=0;$i<sizeof($lista_agencias);$i++)
											{
												?>
												 <option value="<?php echo $lista_agencias[$i]['nombre']; ?>">
												<?php
											}

											$cum=new Cumpleanos;
											$nombre_agencia=$cum->obtener_nombre((int)$registro[0]['id_agencia']);

											$cum=new Cumpleanos;
											$nombre_agente=$cum->obtener_nombre_agente((int)$registro[0]['id_agente']);
										?>
									</datalist>
									<div class="col-md-6">
										<div id='div_agencia' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Agencia: </b></div>
											 	<input list="list_agencias" name='c_agencia' id='c_agencia' onchange='listar_agentes_x_agencia()' class="form-control" placeholder="Seleccione la Agencia" value="<?php echo $nombre_agencia; ?>">
											</div>
										</div>
									</div>


									<datalist id="list_agentes">
										<?php
											$cum=new Cumpleanos;
											$lista_agentes=$cum->listar_agentes_por_agencia($nombre_agencia);
											for($i=0;$i<sizeof($lista_agentes);$i++)
											{
												?>
												 <option value="<?php echo $lista_agentes[$i]['nombre']; ?>">
												<?php
											}
										?>
									</datalist>
									<div class="col-md-6">
										<div id='div_agente' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Agente: </b></div>
											 	<input list="list_agentes" name='c_agente' id='c_agente' class="form-control" placeholder="Seleccione el Agente" value="<?php echo $nombre_agente; ?>">
											</div>
										</div>
									</div>


									<div class="col-md-6">
										<div id='div_nombre' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Nombre: </b></div>
											  <input type="text" name='c_nombre' id='c_nombre'  value='<?php echo $registro[0]['nombre']; ?>' class="form-control" placeholder="Nombre">
											</div>
										</div>
									</div>


									<div class="col-md-6">
										<div id='div_apellido' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Apellido: </b></div>
											  <input type="text" name='c_apellido' id='c_apellido'  value='<?php echo $registro[0]['apellido']; ?>' class="form-control" placeholder="Apellido">
											</div>
										</div>
									</div>


									<div class="col-md-6">
										<div id='div_fecha_nacimiento' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Fecha de Nacimiento: </b></div>
											  <input type="date" name='c_fecha_nacimiento' id='c_fecha_nacimiento' value='<?php echo $registro[0]['fecha_nacimiento']; ?>' class="form-control">
											</div>
										</div>
									</div>


									<div class="col-md-6">
										<div id='div_correo' class="form-group">
											<div class="input-group">
												<div class="input-group-addon"><b> Correo: </b></div>
												<input type="text" name='c_correo' id='c_correo' class="form-control" value='<?php echo $registro[0]['correo']; ?>' placeholder="Correo Electronico">
											</div>
										</div>
									</div>


									<div class="col-md-6">
										<div id='div_telefono' class="form-group">
											<div class="input-group">
												<div class="input-group-addon"><b> Telefono: </b></div>
												<input type="text" name='c_telefono' id='c_telefono' class="form-control" value='<?php echo $registro[0]['telefono']; ?>' placeholder="Telefono">
											</div>
										</div>
									</div>



									<div class="col-md-6">
										<div class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Estatus: </b></div>
												<select name='c_estatus' class="form-control">
													<option <?php if($registro[0]['estatus']==1){echo "selected";} ?> value="1">Activo</option>
													<option <?php if($registro[0]['estatus']==0){echo "selected";} ?> value="0">Inactivo</option>
												</select>
											</div>
										</div>
									</div>


							</div><!--fin de body del Panel -->
							<div class="panel-footer text-right">
								<!-- Divicion de Botones de Accion -->
									<!-- Guardar -->
									<button type="submit" onclick='return validar_formulario()' name='b_guardar' class="btn btn-default">Aplicar Cambios</button>
									<!-- Cancelar -->
									<button onClick="window.location='../Ventas/AgentesCumpleanos?pagina=<?php echo urlencode($pagina); ?>&bus=<?php echo urlencode($bus); ?>&param=<?php echo urlencode($param); ?>#mytable'" type="button" class="btn btn-danger">Cancelar</button>
							</div>

						</div><!-- Panel -->
					</form>






					</div><!-- col-md-9 -->



					<!--******************************************************************************************** -->
					<?php	require_once('../../gadgets_modulos.php');	?>


				</div>
				<!--Fin del Container -->



	  </div>
		<!-- /.container -->



		<?php require_once "../../App/scripts.php"; ?>
		<script>
			function listar_agentes_x_agencia() {
				var nombre_agencia = document.getElementById("c_agencia").value;
				$.ajax({
					url: "../Core/Ajax/ajax_listar_agentes_x_agencia.php",
					type: "POST",
					data: {
						nombre_agencia: nombre_agencia
					},
					success: function(data) {
						data = JSON.parse(data);
						num_agentes = data.length || 0;
						option = "";
						for (i = 0; num_agentes > i; i++) {
							option += `<option value="` + data[i]['nombre'] + `">`;
						}
						document.getElementById("list_agentes").innerHTML = option;
						document.getElementById("c_agente").value = "";
					}
				});
			}
		</script>
		<?php	require_once('../../gadget_scripts_modulos.php');	?>
	</body>

</html>