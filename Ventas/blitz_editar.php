<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_blitz.inc.php';


	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],34)===false || !isset($_GET['id']) ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}


	if(isset($_POST['b_guardar'])){
		$bli=new Blitz;
		$bli->modificar($_POST['c_id']);
		exit;
	}

	$id_modificar=strip_tags($_GET['id']);
	$bli=new Blitz;
	$registro=$bli->obtener_registro($id_modificar);#obtener los datos del Usuario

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

						var titulo = $("#c_titulo").val();
						var ruta = $("#c_ruta").val();
						var descripcion = $("#c_descripcion").val();
						var avisos = $("#c_avisos").val();

						if(titulo==""){
						 error+="Capture el <b>Titulo</b> Por favor! <br>";cont_error++;
						 $("#div_titulo").addClass("has-error");
						}
						else
						{
							if ($("#div_titulo").hasClass('has-error')){
								$("#div_titulo").removeClass("has-error");
							}
						}


						 if(ruta==""){
							error+="Capture la <b>Ruta del Video</b> Por favor! <br>";cont_error++;
							$("#div_ruta").addClass("has-error");
						 }
						 else
						 {
							 if ($("#div_ruta").hasClass('has-error')){
								 $("#div_ruta").removeClass("has-error");
							 }
						 }


						 if(descripcion==""){
							error+="Capture la <b>Descripcion</b> Por favor! <br>";cont_error++;
							$("#div_descripcion").addClass("has-error");
						 }
						 else
						 {
							 if ($("#div_descripcion").hasClass('has-error')){
								 $("#div_descripcion").removeClass("has-error");
							 }
						 }

						  if(avisos==""){
							error+="Capture la <b>Fecha de Fin</b> Por favor! <br>";cont_error++;
							$("#div_avisos").addClass("has-error");
						 }
						 else
						 {
							 if ($("#div_avisos").hasClass('has-error')){
								 $("#div_avisos").removeClass("has-error");
							 }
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
						<span class='glyphicon glyphicon-edit'></span>
							Editar Blitz Mundo Imacop
					</h3>


				<?php	require_once('../../App/Mensajes/mensajes.php');	?>

				<form method='post' enctype="multipart/form-data">

					<div class="panel panel-default wow bounceInRight">

						<div class="panel-heading">
							<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
							<span class='titulo_panel'>&nbsp;&nbsp;Editar Blitz
							<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						</div>


						<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >


								<input type="hidden" class="form-control" name='c_id' value="<?php echo $registro[0]['id_blitz']; ?>">


								<div class="col-md-6">
									<div id='div_titulo' class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b>Titulo: </b></div>
											<input type="text" name='c_titulo' id='c_titulo' value="<?php echo $registro[0]['titulo']; ?>" class="form-control" placeholder="Titulo">
											<!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_ruta' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b>Ruta / Video: </b></div>
										  <input type="text" name='c_ruta' id='c_ruta' class="form-control" value="<?php echo $registro[0]['ruta']; ?>" placeholder="Ingrese la Direccion donde se Aloja el Video">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>

								<div class="col-md-6">
									<div id='div_descripcion' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Descripción: </b></div>
										  <textarea name='c_descripcion' id='c_descripcion' class="form-control" placeholder="Descripcion"><?php echo $registro[0]['descripcion']; ?></textarea>
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>

								<div class="col-md-6">
									<div id='div_avisos' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Avisos: </b></div>
										  <textarea name='c_avisos' id='c_avisos' class="form-control" placeholder="Captura los Avisos delimitados por comas"><?php echo $registro[0]['avisos']; ?></textarea>
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_fecha' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Fecha: </b></div>
										  <input type="date" name='c_fecha' id='c_fecha' class="form-control" value="<?php echo $registro[0]['fecha']; ?>" placeholder="Fecha">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_hora' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Hora: </b></div>
										  <input type="time" name='c_hora' id='c_hora' value="<?php echo $registro[0]['hora']; ?>" class="form-control" placeholder="Fecha">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_hora' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Enlace de Conferencia: </b></div>
										  <input type="text" name='c_room' id='c_room'  value="<?php echo $registro[0]['room']; ?>" class="form-control" placeholder="Room">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_empleado' class="form-group">
										<div class="input-group">
											<div class="input-group-addon texto_rojo"><b>Empleado de Imacop?: </b></div>
											<datalist id="list_empleados">
													<option value='No Es Empleado'></option>
												<?php
													$bli=new Blitz;
													$lista_empleados=$bli->listar_empleados($_SESSION['ses_oficina']);
													for($i=0;$i<sizeof($lista_empleados);$i++)
													{
														?>
														<option value="<?php echo $lista_empleados[$i]['nombre']; ?>"></option>
														<?php
													}
												?>
											</datalist>
											 <?php
												$empleado=$bli->set_empleado($registro[0]['id_empleado']??0);
												?>
											 <input type="text" list='list_empleados' name='c_empleado' id='c_empleado' value="<?php echo $empleado; ?>" class="form-control" placeholder="Seleccione el Empleado">
											<!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Estatus: </b></div>
											<select name='c_estatus' class="form-control">
												<option <?php if($registro[0]['estatus']=='1'){echo "selected"; } ?> value="1">Activo</option>
												<option <?php if($registro[0]['estatus']=='0'){echo "selected"; } ?> value="0">Inactivo</option>
											</select>
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class='col-md-12'>
									<label id='div_oficina'>Oficinas Que Puede Ver La Transmisión:</label><br/>
									<div class="table-responsive">
										<?php
										$tras=new Blitz;
										$oficinas=$tras->listar_oficinas();

										$ArrayOficinas_Asignadas=explode(",",$registro[0]['oficinas']);//asignarle los valores al array
										for($i=0;$i<sizeof($oficinas);$i++)
										{
											for($k=0;$k<sizeof($ArrayOficinas_Asignadas);$k++)
											{
												$selector="";
												if($oficinas[$i]['id_oficina'] == $ArrayOficinas_Asignadas[$k] )#si coincide el modulo se activa la casilla
												{
													$selector="checked";
													break;
												}
											}

											?>
											<label for="c_check_estado_<?php echo $i;?>" class="btn btn-check-red"><?php echo $oficinas[$i]['siglas']; ?>
												<input <?php echo $selector; ?> type="checkbox" name='c_estados[]' value="<?php echo $oficinas[$i]['id_oficina']; ?>" id="c_check_estado_<?php echo $i;?>" class="badgebox"><span class="badge">&check;</span>
											</label>
											<?php
										}
										?>
									</div>
								</div>



						</div><!--fin de body del Panel -->
						<div class="panel-footer text-right">
							<!-- Divicion de Botones de Accion -->
								<!-- Guardar -->
								<button type="submit" onclick='return validar_formulario()' name='b_guardar' class="btn btn-default">Aplicar Cambios</button>
								<!-- Cancelar -->
								<button onClick="window.location='../Ventas/Blitz?pagina=<?php echo $pagina; ?>&bus=<?php echo $bus; ?>&param=<?php echo $param; ?>'" type="button" class="btn btn-danger">Cancelar</button>
						</div>

					</div><!-- Panel -->
				</form>







				</div><!-- col-md-9 -->

				<!--******************************************************************************************** -->
				<?php require_once('../../gadgets_modulos.php');	?>

			</div>
			<!--Fin del Container -->



  </div>
	<!-- /.container -->



	<?php require_once "../../App/scripts.php"; ?>
	<?php	require_once('../../gadget_scripts_modulos.php');	?>

</body>

</html>
