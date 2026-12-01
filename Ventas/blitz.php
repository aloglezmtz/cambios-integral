<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_blitz.inc.php';

	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],34)===false ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}


	$pagina=$_GET['pagina']??'0';
	$buscar=$_GET['bus']??'Nada';
	$parametro=$_GET['param']??"Todos";


	if(isset($_POST['b_guardar'])){
		$bli=new Blitz;
		$bli->guardar($pagina,$buscar,$parametro);//enviar los parametros de Busqueda
	}


	$eliminar=$_GET['eliminar']??null;
	if($eliminar){
		$bli=new Blitz;
		$bli-> eliminar($eliminar);
	}


	if(isset($_POST['b_buscar'])){
		$bus=$_POST['c_buscar_opcion'];
		if($bus=="Todos"){
			$param='Todos';
		}
		else if($bus=="Estatus"){
			$param=$_POST['c_buscar_estatus'];
		}
		echo "
		<script>
			window.location='../Ventas/Blitz?pagina=0&bus={$bus}&param={$param}'
		</script>
		";
	}


	if(isset($_POST['b_seleccion_inactivar'])){
		$bli=new Blitz;
		$bli->inactivar();
	}


	if(isset($_POST['b_seleccion_activar'])){
		$bli=new Blitz;
		$bli->activar();
	}

	if(isset($_POST['b_seleccion_eliminar'])){
		$bli=new Blitz;
		$bli->eliminar_selecciones();
	}
?>
<!DOCTYPE html>
<html lang="es">

<head>
	<?php require_once "../../App/metas.php"; ?>
	<style>
		.img-publish{	height:100px;	width:60px;}
		.botonInputFileModificado{	border-radius: 5px;background-color: #fff;color: gray;border: 2px solid #eee;	width: 200px;	height:80px;	font-size:16px;	padding-top:25px;	}
		.botonInputFileModificado .inputImagenOculto {	opacity: 0;	position: absolute;	margin-left: -125px;	width: 225px;	}
		.botonInputFileModificado .boton {	text-align: center;	}
		.gallery{	background:#eee;		min-height:250px;	}
	</style>
	<script>
			function filtro_busqueda()
			{
				var opcion=$('#c_buscar_opcion').val();
				if(opcion=="Estatus")
				{
					$( "#div_estatus_buscar" ).show( "slow", function() {});
				}
				else if(opcion=="Nombre")
				{
					$( "#div_estatus_buscar" ).hide( "slow", function() {});
				}
				else
				{
					$( "#div_estatus_buscar" ).hide( "slow", function() {});
				}
			}

			function validar_eliminar(id)
			{
				var r=confirm("Seguro Que Deseas Eliminar el Registro?");
				if (r == true)
				{
					window.location='../Ventas/Blitz?eliminar='+id+'&pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>';
				}
				else
				{
					alert('Operación cancelada');
					return false;
				}
			}

			function validar_eliminar_seleccion()
			{
				var r=confirm("Seguro Que Deseas Eliminar el Registro?");
				if (r == true)
				{
					alert('Eliminando');
				}
				else
				{
					alert('Operación cancelada');
					return false;
				}
			}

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

			function mostrarInputFileModificado(numeroInput) {
				$("#archivo_oculto"+numeroInput).change(function(){
					$("#archivo"+numeroInput).val($("#archivo_oculto"+numeroInput).val());
				});
			}
	</script>
</head>

<body>

		<?php	require_once("../../App/Elementos/nav-modulos.php");	?>
		<!-- Page Content -->
    <div class="row">
			<!-- Container -->
			<div class='col-md-12'>

				<div class='col-md-3'>

						<form method='post' autocomplete="off">

						<br/>
						<br/>
						<br/>


						<!--Panel -->
						<div class="panel panel-default wow bounceInLeft">
						  <div class="panel-heading"><span class='glyphicon glyphicon-search'></span>&nbsp;&nbsp;Búsquedas</div>
						  <div class="panel-body"><!-- Body -->

								<div class="col-md-12">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b><small>Buscar por:</small> </b></div>
											<select onchange='filtro_busqueda()' style='font-size:12px;' name='c_buscar_opcion' id='c_buscar_opcion' class="form-control">
												<option value="Todos">Todos</option>
												<option value="Estatus">Estatus</option>
											</select>
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<!-- Buscar por Estatus  -->
								<div id='div_estatus_buscar' class="col-md-12">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b><small>Estatus:</small> </b></div>
											<select style='font-size:12px;' name='c_buscar_estatus' id='c_buscar_estatus' class="form-control">
												<option  value="1">Activos</option>
												<option  value="0">Inactivos</option>
											</select>
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


						  </div><!-- Fin Body -->
						  <div class="panel-footer text-right">
							<button  type="submit" name='b_buscar' class="btn btn-info">Buscar</button>
						  </div><!--Footer  -->
						</div>
						<!--fin del panel- -->
					</form>
				</div>

				<div class='col-md-9'>

					<h3 class='animated pulse infinite'>
						<span class='glyphicon glyphicon-align-left'></span>
							Blitz
					</h3>


				<?php	require_once('../../App/Mensajes/mensajes.php');	?>

				<form method='post' autocomplete="off" enctype="multipart/form-data">

					<div class="panel panel-default wow bounceInRight">

						<div class="panel-heading">
							<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
							<span class='titulo_panel'>&nbsp;&nbsp;Agregar Blitz
							<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						</div>


						<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >


							<div class="col-md-6">
								<div id='div_titulo' class="form-group">
									<div class="input-group">
										<div class="input-group-addon"><b>Titulo: </b></div>
										<input type="text" name='c_titulo' id='c_titulo' class="form-control" placeholder="Titulo">
										<!--<div class="input-group-addon"> </div>-->
									</div>
								</div>
							</div>

								<div class="col-md-6">
									<div id='div_ruta' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b>Ruta / Video: </b></div>
										  <input type="text" name='c_ruta' id='c_ruta' class="form-control" placeholder="Ingrese la Direccion donde se Aloja el Video">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>

								<div class="col-md-6">
									<div id='div_descripcion' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Descripción: </b></div>
										  <textarea name='c_descripcion' id='c_descripcion' class="form-control" placeholder="Descripcion"></textarea>
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_avisos' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Avisos: </b></div>
										  <textarea name='c_avisos' id='c_avisos' class="form-control" placeholder="Captura los Avisos delimitados por comas"></textarea>
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>

								<div class="col-md-6">
									<div id='div_fecha' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Fecha: </b></div>
										  <input type="date" name='c_fecha' id='c_fecha' class="form-control" placeholder="Fecha">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_hora' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Hora: </b></div>
										  <input type="time" name='c_hora' id='c_hora' class="form-control" placeholder="Fecha">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_hora' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Enlace de Conferencia: </b></div>
										  <input type="text" name='c_room' id='c_room' class="form-control" placeholder="Room">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_empleado' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon texto_rojo"><b>Empleado de Imacop?: </b></div>
											<datalist id="list_empleados">
												<option value='--seleccione--'></option>
												<?php
													$usu=new Blitz;
													$lista_empleados=$usu->listar_empleados($_SESSION['ses_oficina']);
													for($i=0;$i<sizeof($lista_empleados);$i++)
													{
														?>
														<option value="<?php echo $lista_empleados[$i]['nombre']; ?>"></option>
														<?php
													}
												?>
											</datalist>
											 <input type="text" list='list_empleados' name='c_empleado' id='c_empleado' class="form-control" placeholder="Seleccione el Empleado">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Estatus: </b></div>
											<select name='c_estatus' class="form-control">
												<option value="1">Activo</option>
												<option value="0">Inactivo</option>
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

										for($i=0;$i<sizeof($oficinas);$i++)
										{
											?>
											<label for="c_check_estado_<?php echo $i;?>" class="btn btn-check-red"><?php echo $oficinas[$i]['siglas']; ?>
												<input type="checkbox" name='c_estados[]' value="<?php echo $oficinas[$i]['id_oficina']; ?>" id="c_check_estado_<?php echo $i;?>" class="badgebox"><span class="badge">&check;</span>
											</label>
											<?php
										}
										?>
									</div>
								</div>


								<div class="col-md-12 col-sm-12 col-xs-12">
										<div class="botonInputFileModificado">
											<input type="file" accept="image/*" class="inputImagenOculto" id="gallery-photo-add" name="c_imagen[]" multiple />
											<div class="boton">Click <b>Aqui</b> Subir Archivos</div>
										</div>
										<div class="gallery" id='gallery'></div>
								</div>


						</div><!--fin de body del Panel -->
						<div class="panel-footer text-right">
							<!-- Divicion de Botones de Accion -->
								<!-- Guardar -->
								<button type="submit" onclick='return validar_formulario()' name='b_guardar' class="btn btn-default">Guardar</button>
								<!-- Cancelar -->
								<button onClick="window.location='../Ventas/Blitz'" type="button" class="btn btn-danger">Cancelar</button>
						</div>

					</div><!-- Panel -->
				</form>


				<?php
				if($buscar!="Nada")
				{
				?>
				<nav aria-label="Page navigation" >
				  <ul class="pagination">
						<?php
							$bli=new Blitz;
							$total_registros=0;

							if($buscar=="Todos"){
								$total_registros=$bli->contar_todos();
							}							
							else if($buscar=="Estatus"){
								$total_registros=$bli->contar_todos_por_estatus($parametro);
							}

							$paginas=ceil($total_registros/$num_reg_x_pag);
							if($paginas==0){$paginas=1;}
							?>
							<li>
								<?php
								$anterior=$pagina-1;
								if($anterior<0){
									$anterior=$pagina;
								}
								?>
							  <a href="Blitz?pagina=<?php echo $anterior; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable" aria-label="Previous">
								<span aria-hidden="true">&laquo;</span>
							  </a>
							</li>

							<li class='active'><a href="Blitz?pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable"><?php echo ($pagina+1); ?> de <?php echo $paginas; ?></a></li>

							<li>
								<?php
								$siguiente=$pagina+1;
								if($siguiente==$paginas){
									$siguiente=$pagina;
								}
								?>
							  <a href="Blitz?pagina=<?php echo $siguiente; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable" aria-label="Next">
								<span aria-hidden="true">&raquo;</span>
							  </a>
							</li>
				  </ul>
				</nav>
				<?php
				}
				?>



				<?php
				if($buscar!="Nada")
				{
						$bli=new Blitz;
						if($buscar=="Todos"){
							$lista_resultados=$bli->listar_todos($pagina*$num_reg_x_pag,$num_reg_x_pag);
						}						
						else if($buscar=="Estatus"){
							$lista_resultados=$bli->listar_por_estatus($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
						}

						$total_registros=sizeof($lista_resultados);#cargar total de registros del bloque
						if($total_registros>0)
						{
							?>
								<div class="table-responsive ">
								<h4>Lista de Blitz Mundo Imacop</h4>
									<form method='post'>
										<table  id="mytable" class="table table-striped table-bordered table-list">
											<thead>
												<tr>
													<th>
														<input type="checkbox" id="checkall" />
														<label for="checkall"> </label>
													</th>
													<th>Fecha</th>
													<th>Agente</th>
													<th>Sala</th>
													<th>Video</th>
													<th>Avisos</th>
													<th>Imagenes / <br>Menciones</th>
													<th><center>Estatus</center></th>
													<th>Adm Img</th>
													<th>Adm Expositores</th>
													<th>Adm Citas</th>
													<th class='text-center'><span class='glyphicon glyphicon-cog'></span></th>
												</tr>
											</thead>
											<tbody>
												 <?php
												 for($i=0;$i<$total_registros;$i++)
												 {
													 ?>
													  <tr>
															<td>
																<input name='check_seleccion[]' value='<?php echo $lista_resultados[$i]['id_blitz']; ?>' id="chek_<?php echo $i; ?>" type="checkbox" class="checkthis" />
																<label for="chek_<?php echo $i; ?>"> </label>
															</td>
															<td>
																<?php
																	if($lista_resultados[$i]['fecha']!="")
																	{
																			echo Helper::formatear_fecha($lista_resultados[$i]['fecha']);
																			if($lista_resultados[$i]['hora']!="")
																			{
																				echo " ".$lista_resultados[$i]['hora']." Hrs";
																			}
																	}
																?>
															</td>
															<td>
																<?php
																	$bli=new Blitz;
																	$id_empleado=$lista_resultados[$i]['id_empleado']??0;
																	echo $bli->set_empleado((int)$id_empleado);
															 ?>
															</td>
															<td>
																<?php
																	if($lista_resultados[$i]['ruta']!="")
																	{
																		?>
																		<a target='_blank' href='<?php 	echo $lista_resultados[$i]['ruta']; ?>'>Video</a>
																		<?php
																	}
																?>
															</td>
															<td>
																<?php
																	if($lista_resultados[$i]['room']!="")
																	{
																		?>
																		<a target='_blank' href='<?php 	echo $lista_resultados[$i]['room']; ?>'>Sala</a>
																		<?php
																	}
																?>
															</td>
															<td><?php echo $lista_resultados[$i]['avisos']; ?></td>
															<td>
																<center>
																	<?php
																		$bli=new Blitz;
																		echo $bli->total_imagenes($lista_resultados[$i]['id_blitz']);
																	?>
																</center>
															</td>
															<td>
															<?php
																if($lista_resultados[$i]['estatus']=='1')
																{
																	?><center><span class="label label-success">Activo</span></center><?php
																}
																else
																{
																	?><center><span class="label label-danger">Inactivo</span></center><?php
																}
															?>
															</td>
															<td>
																<center>
																	<a onClick="window.location='./BlitzImagenes?id=<?php echo $lista_resultados[$i]['id_blitz'];  ?>' " ><i class='fa fa-gear'></i></a>
																</center>
															</td>
															<td>
																<center>
																	<a onClick="window.location='./ExpositoresBlitz?id=<?php echo $lista_resultados[$i]['id_blitz'];  ?>' " ><i class='fa fa-gear'></i></a>
																</center>
															</td>
															<td>
																<center>
																	<a onClick="window.location='./CitasProgramadasBlitz?id=<?php echo $lista_resultados[$i]['id_blitz'];  ?>' " ><i class='fa fa-gear'></i></a>
																</center>
															</td>
															<td align="center">
															  <a onClick="window.location='./EditBlitz?id=<?php echo $lista_resultados[$i]['id_blitz']; ?>&pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>'" class="btn btn-info btn-sm"><span class='glyphicon glyphicon-pencil'></span></a>
															  <a onClick="return validar_eliminar(<?php echo  $lista_resultados[$i]['id_blitz']; ?>)" class="btn btn-danger btn-sm"><span class='glyphicon glyphicon-trash'></span></a>
															</td>
													  </tr>
													 <?php
												 }

												 ?>
												 <!--Footer -->
												  <tr style='background:#e0e0e0'>
													 <td><span class='glyphicon glyphicon-check'></span></td>
													<td colspan='12'>
														<!--Inactivar -->
														<button type='submit' name='b_seleccion_inactivar' title='Inactivar Seleccionados' class="btn btn-inactivar btn-xs"><span class='glyphicon glyphicon-off'></span></button>&nbsp;&nbsp;
														<!--Activar -->
														<button type='submit' name='b_seleccion_activar' title='Activar Seleccionados' class="btn btn-activar btn-xs"><span class='glyphicon glyphicon-off'></span></button>&nbsp;&nbsp;
														<!--Eliminar -->
														<button type='submit' name='b_seleccion_eliminar' onclick='return validar_eliminar_seleccion()' title='Eliminar Seleccionados' class="btn btn-danger btn-xs"><span class='glyphicon glyphicon-trash'></span></button>&nbsp;&nbsp;
													</td>
												  </tr>
											</tbody>
										</table>
									</form>
								</div><!--divicion responsiva -->


							<?php
						}

					}
					?>






				</div><!-- col-md-9 -->



				<!--******************************************************************************************** -->
				<?php	require_once('../../gadgets_modulos.php');	?>

			</div>
			<!--Fin del Container -->



  </div>
	<!-- /.container -->



	<?php require_once "../../App/scripts.php"; ?>
	<script>
		$(document).ready(function(){
		$("#mytable #checkall").click(function () {
				if ($("#mytable #checkall").is(':checked')) {
					$("#mytable input[type=checkbox]").each(function () {
						$(this).prop("checked", true);
					});

				} else {
					$("#mytable input[type=checkbox]").each(function () {
						$(this).prop("checked", false);
					});
				}
			});
		});

		$(function(){
			filtro_busqueda();
		});

	$(function()
	{
		var imagesPreview = function(input, placeToInsertImagePreview) {
			$( "#gallery" ).text("");
			if (input.files)
			{
				var filesAmount = input.files.length;
				for (i = 0; i < filesAmount; i++) {
					var reader = new FileReader();
					reader.onload = function(event) {
						$($.parseHTML('<img style="width:120px;">')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);
					}
					reader.readAsDataURL(input.files[i]);
				}
			}
		};

		$('#gallery-photo-add').on('change', function() {
			imagesPreview(this, 'div.gallery');
		});
	});
	</script>
	<?php	require_once('../../gadget_scripts_modulos.php');	?>



</body>

</html>
