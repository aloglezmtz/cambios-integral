<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Contenidos/class_visualpro.inc.php';

	// PARCHE TEMPORAL: class_visualpro.inc.php todavia redirige a la ruta vieja (Contenidos/visual) y da 404.
	// Corrige la ruta en la cabecera Location y en redirecciones por <script>. Se puede quitar cuando se arregle la clase.
	header_register_callback(function () {
		foreach (headers_list() as $vp_h) {
			if (stripos($vp_h, 'Location:') === 0 && strpos($vp_h, 'Contenidos/visual') !== false) {
				header(str_replace('Contenidos/visual', 'Imacoptour.com/visual', $vp_h), true);
			}
		}
	});
	ob_start(function ($vp_buf) { return str_replace('Contenidos/visual', 'Imacoptour.com/visual', $vp_buf); });

	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],104)===false || !isset($_GET['id']) ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}

	if(isset($_POST['b_guardar']))
	{
		$grup=new Visualpro;
		$grup->modificar($_POST['c_id']);
		exit;
	}

	$id_modificar=strip_tags($_GET['id']);
	$grup=new Visualpro;
	$registro=$grup->obtener_registro($id_modificar);#obtener los datos del Usuario

	$param=$_GET['param']??"Todos";
	$bus=$_GET['bus']??"Todos";
	$pagina=$_GET['pagina']??0;
?>
<!DOCTYPE html>
<html lang="es">

	<head>
			<?php require_once "../../App/metas.php"; ?>
			<script>
					function validar_formulario()
					{
						var error="";
						var cont_error=0;
						var video = $("#c_video").val();
						if(video==""){
						 error+="Capture la <b>Ruta</b> Por favor! <br>";cont_error++;
						 $("#div_video").addClass("has-error");
						}
						else
						{
							if ($("#div_video").hasClass('has-error')){
								$("#div_video").removeClass("has-error");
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


					<div class='col-md-12'>

						<h3 class='animated pulse infinite'>
							<span class='glyphicon glyphicon-edit'></span>
								Editar datos de visualpromotions
						</h3>


					<?php	require_once('../../App/Mensajes/mensajes.php');	?>

					<form method='post'>

						<div class="panel panel-default wow bounceInRight">

							<div class="panel-heading">
								<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
								<span class='titulo_panel'>&nbsp;&nbsp;Editar informacion de visual
								<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
							</div>


							<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >


									<input type="hidden" class="form-control" name='c_id' value="<?php echo $registro[0]['id_visual']; ?>">

									<div class="col-md-12">
										<div id='div_video' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Ruta de Video: </b></div>
											  <input type="text" name='c_video' id='c_video' class="form-control" placeholder="Ruta" value="<?php echo $registro[0]['ruta_visualpromotions']; ?>">
											  <!--<div class="input-group-addon"> </div>-->
											</div>
										</div>
									</div>

									<div class="col-md-6">
										<div id='div_r_sony' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Ruta de Descarga Sony: </b></div>
											  <input type="text" name='c_ruta_sony' id='c_ruta_sony' class="form-control" placeholder="Ruta descarga sony" value="<?php echo $registro[0]['ruta_sony']; ?>">
											  <!--<div class="input-group-addon"> </div>-->
											</div>
										</div>
									</div>
									<div class="col-md-6">
										<div id='div_r_lg' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Ruta de Descarga LG: </b></div>
											  <input type="text" name='c_ruta_lg' id='c_ruta_lg' class="form-control" placeholder="Ruta descarga lg" value="<?php echo $registro[0]['ruta_lg']; ?>">
											  <!--<div class="input-group-addon"> </div>-->
											</div>
										</div>
									</div>
									<div class="col-md-6">
										<div id='div_desde' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b>Vigencia Inicio:</b></div>
											  <input type="date" name='c_desde' id='c_desde' class="form-control" value="<?php echo $registro[0]['desde']; ?>" >
											  <!--<div class="input-group-addon"> </div>-->
											</div>
										</div>
									</div>
									<div class="col-md-6">
										<div id='div_hasta' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b>Vigencia Fin:</b></div>
											  <input type="date" name='c_hasta' id='c_hasta' class="form-control" value="<?php echo $registro[0]['hasta']; ?>" >
											  <!--<div class="input-group-addon"> </div>-->
											</div>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Estatus: </b></div>
												<select name='c_estatus' class="form-control">
													<option <?php if($registro[0]['estatus']==1){ echo 'selected'; }; ?>  value="1">Activo</option>
													<option <?php if($registro[0]['estatus']==0){ echo 'selected'; }; ?> value="0">Inactivo</option>
												</select>
											  <!--<div class="input-group-addon"> </div>-->
											</div>
										</div>
									</div>





							</div><!--fin de body del Panel -->
							<div class="panel-footer text-right">
								<!-- Divicion de Botones de Accion -->
									<!-- Guardar -->
									<button type="submit" onclick='return validar_formulario()' name='b_guardar' class="btn btn-default">Aplicar Cambios</button>
									<!-- Cancelar -->
									<button onClick="window.location='../Imacoptour.com/visual?pagina=<?php echo $pagina; ?>&bus=<?php echo $bus; ?>&param=<?php echo $param; ?>'" type="button" class="btn btn-danger">Cancelar</button>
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


		 	<?php
				require_once "../../App/scripts.php";
				require_once('../../gadget_scripts_modulos.php');
			?>
	</body>

</html>