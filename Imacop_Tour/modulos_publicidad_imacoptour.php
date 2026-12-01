<?php

	ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/ImacopTour/class_modulos_publicidad.inc.php';


	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],218)===false ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}

	$pagina=$_GET['pagina']??0;
	$buscar = $_GET['busqueda']??"Todos";
	$nombre = $_GET['nombre']??"";
	$estatus = $_GET['estatus']??"";

	if(isset($_POST['c_buscar_opcion']))
	{
		header('Location: ./ModulosPublicidadImacopTour?busqueda='.$_POST['c_buscar_opcion'].'&nombre='.$_POST['c_buscar_nombre'].'&estatus='.$_POST['c_buscar_estatus']);
		exit;
	}

	if(isset($_POST['b_guardar']) && !isset($_GET['edit']))
	{
		$inst=new ModulosPublicidad;
		$inst -> guardar();
	}

	if(isset($_POST['b_guardar']) && isset($_GET['edit']))
	{
		$inst=new ModulosPublicidad;
		$inst -> modificar();
	}

	$registro_modificar = [];
	if(isset($_GET['edit']) && $_GET['edit']!="")
	{
		$inst=new ModulosPublicidad;
		$registro_modificar = $inst->obtener_registro($_GET['edit']);
		$regitro_submodulos = $inst ->obtener_submodulos($_GET['edit']);

	}

?>
<!DOCTYPE html>
<html lang="es">

<head>
	<?php require_once "../../App/metas.php"; ?>
</head>

<body>
	

	<?php	require_once("../../App/Elementos/nav-modulos.php"); 	?>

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
												<option value="Nombre">Nombre</option>
												<option value="Estatus">Estatus</option>
											</select>
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>

								<!-- Buscar por Nombre  -->
								<div id='div_nombre_buscar' class="col-md-12" style="display: none;">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b><small>Nombre:</small> </b></div>
												<input type="text" class="form-control" name='c_buscar_nombre' id='c_buscar_nombre' placeholder="Nombre a Buscar">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>
								
								<!-- Buscar por Estatus  -->
								<div id='div_estatus_buscar' class="col-md-12" style="display: none;">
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

								<script>
									function filtro_busqueda()
									{
										var opcion = document.getElementById("c_buscar_opcion").value;

										if(opcion=="Nombre")
										{
											document.getElementById("div_nombre_buscar").style.display = "block";
											document.getElementById("div_estatus_buscar").style.display = "none";
										}else if(opcion=="Estatus")
										{
											document.getElementById("div_nombre_buscar").style.display = "none";
											document.getElementById("div_estatus_buscar").style.display = "block";
										}else
										{
											document.getElementById("div_nombre_buscar").style.display = "none";
											document.getElementById("div_estatus_buscar").style.display = "none";
										}
									}
								</script>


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
							Modulos Publlicidad
					</h3>


				<?php	require_once('../../App/Mensajes/mensajes.php');?>

				<form method='post' autocomplete="off" enctype="multipart/form-data">

					<div class="panel panel-default wow bounceInRight">

						<div class="panel-heading">
							<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
							<span class='titulo_panel'>&nbsp;&nbsp;Agregar Modulo
							<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						</div>


						<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >

							<div class="col-md-12 text-center" >
								<h3 style="margin-top: 0!important;">Modulo</h3>
							</div>

							<div class="col-md-6">
								<div id='div_nombre' class="form-group">
									<div class="input-group">
										<div class="input-group-addon"><b> Nombre: </b></div>
										<input type="text" name='c_nombre' id='c_nombre' class="form-control" placeholder="Nombre del Modulo" value="<? echo isset($_GET['edit'])? $registro_modificar[0]['modulo']:""; ?>">
										<!--<div class="input-group-addon"> </div>-->
									</div>
								</div>
							</div>

							
							<div class="col-md-6">
								<div id='div_nombre' class="form-group">
									<div class="input-group">
										<div class="input-group-addon"><b> Estatus: </b></div>
										<select name="c_estatus" id="c_estatus" class="form-control">
											<option <? echo isset($_GET['edit']) && $registro_modificar[0]['estatus']==1? "selected":""; ?> value="1">Activo</option>
											<option <? echo isset($_GET['edit']) && $registro_modificar[0]['estatus']==0? "selected":""; ?>  value="0">Inactivo</option>
										</select>
									</div>
								</div>
							</div>


							<div class="col-md-12 text-center">
								<h3>Submodulos</h3>
							</div>

							<div class="col-md-12 text-center" >
								<button style="width: 30px; height:30px;" onclick="generar_submodulo()" data-toggle="tooltip" data-placement="bottom" title="Agregar Submodulo" type="button" class="btn btn-info btn-xs"><i class="fa fa-plus-circle " aria-hidden="true"></i> </button>
							</div>

							
							<div class="col-md-12" id="contenedor_submodulos">
								<?php 
									$pocisiones_submodulos = ""; 
									if(isset($regitro_submodulos))
									{
										$num_submodulos = count($regitro_submodulos);
										
										for($i=0;$i<$num_submodulos;$i++)
										{
											
											$pocisiones_submodulos = $pocisiones_submodulos===""?$i:$pocisiones_submodulos.",".$i;
											?>
												<div class="col-md-6" id="div_submodulo_<?= $i; ?>" style="margin-top:20px;">
													<div class="col-md-12" style="background: #EBEBEB; padding-bottom: 10px;">
														<div class="col-md-12" style="display: flex; justify-content:center;">
															<h4 class="texto_sans">SubModulo en Base de Datos</h4>
															<div style="position:absolute; top:5px; right:0px;">
																<button style="width: 25px; height:25px;" onclick="eliminar_submodulo(<?= $i; ?>)" data-toggle="tooltip" data-placement="bottom" title="Quitar Submodulo" type="button" class="btn btn-danger btn-xs"><i class="fa fa-minus-circle" aria-hidden="true"></i> </button>
															</div>
														</div>

														<div class="col-md-12">
															<div id='div_nombre_submodulo' class="form-group">
																<div class="input-group">
																	<div class="input-group-addon"><b> Nombre Submodulo: </b></div>
																	<input type="text" name='c_nombre_submodulo_<?= $i; ?>' id='c_nombre_submodulo_<?= $i; ?>' class="form-control" value="<?= $regitro_submodulos[$i]['nombre']; ?>" placeholder="Nombre del SubModulo">
																</div>
															</div>
														</div>

														<div class="col-md-12">
															<div id='div_nombre' class="form-group">
																<div class="input-group">
																	<div class="input-group-addon"><b> Estatus: </b></div>
																	<select name="c_estatus_submodulo_<?= $i; ?>" id="c_estatus_submodulo_<?= $i; ?>" class="form-control">
																		<option  <? echo  $regitro_submodulos[$i]['estatus']==1? "selected":""; ?> value="1">Activo</option>
																		<option  <? echo  $regitro_submodulos[$i]['estatus']==0? "selected":""; ?> value="0">Inactivo</option>
																	</select>
																</div>
															</div>
														</div>

														<div class="col-md-12">
															<div id='div_imagen' class="form-group">
																<div class="input-group">
																	<div class="input-group-addon"><b> Imagen: </b></div>
																	<input type="file" name="c_imagen_submodulo_<?= $i; ?>" id="c_imagen_submodulo_<?= $i; ?>" class="form-control" accept="image/*">
																</div>
																<?php if (!empty($regitro_submodulos[$i]['ruta'])): ?>
																	<div style="margin-top: 5px;">
																		<small><b>Imagen actual:</b></small><br>
																		<img src="/<?= $regitro_submodulos[$i]['ruta']; ?>" alt="Submódulo" style="max-height: 50px; max-width: 120px; border-radius: 4px; border: 1px solid #ccc; margin-top: 3px;">
																		<input type="hidden" name="c_ruta_actual_submodulo_<?= $i; ?>" value="<?= htmlspecialchars($regitro_submodulos[$i]['ruta']); ?>">
																	</div>
																<?php endif; ?>
															</div>
														</div>
														<input type="hidden" name="c_id_submodulo_existente_<?= $i; ?>" id="c_id_submodulo_existente_<?= $i; ?>" value="<?= $regitro_submodulos[$i]['id'];  ?>">
													</div>
												</div>
											<?php
										}
									}
									
								?>
							</div>
							<input type="hidden" name="c_ids_modulos" id="c_ids_modulos" value="<?= $pocisiones_submodulos; ?>">

							<script>
								var generar_modulo = <?php echo isset($i) && $i!=""?$i:0; ?>;

								function generar_submodulo()
								{
									const div = document.createElement('div');
									div.classList.add('col-md-6');
									div.id = 'div_submodulo_'+generar_modulo;
									div.style.marginTop = '20px';

									var html = 
									`
										<div class="col-md-12" style="background: #EBEBEB; padding-bottom: 10px;">
											<div class="col-md-12" style="display: flex; justify-content:center;">
												<h4 class="texto_sans">Nuevo SubModulo</h4>
												<div style="position:absolute; top:5px; right:0px;">
													<button style="width: 25px; height:25px;" onclick="eliminar_submodulo(`+generar_modulo+`)" data-toggle="tooltip" data-placement="bottom" title="Quitar Submodulo" type="button" class="btn btn-danger btn-xs"><i class="fa fa-minus-circle" aria-hidden="true"></i> </button>
												</div>
											</div>

											<div class="col-md-12">
												<div id='div_nombre_submodulo' class="form-group">
													<div class="input-group">
														<div class="input-group-addon"><b> Nombre Submodulo: </b></div>
														<input type="text" name='c_nombre_submodulo_`+generar_modulo+`' id='c_nombre_submodulo_`+generar_modulo+`' class="form-control" placeholder="Nombre del SubModulo">
													</div>
												</div>
											</div>

											<div class="col-md-12">
												<div id='div_nombre' class="form-group">
													<div class="input-group">
														<div class="input-group-addon"><b> Estatus: </b></div>
														<select name="c_estatus_submodulo_`+generar_modulo+`" id="c_estatus_submodulo_`+generar_modulo+`" class="form-control">
															<option value="1">Activo</option>
															<option value="0">Inactivo</option>
														</select>
													</div>
												</div>
											</div>

											<div class="col-md-12">
												<div id='div_imagen' class="form-group">
													<div class="input-group">
														<div class="input-group-addon"><b> Imagen: </b></div>
														<input type="file" name="c_imagen_submodulo_`+generar_modulo+`" id="c_imagen_submodulo_`+generar_modulo+`" class="form-control" accept="image/*">
													</div>
												</div>
											</div>
											<input type="hidden" name="c_id_submodulo_existente_`+generar_modulo+`" id="c_id_submodulo_existente_`+generar_modulo+`">
										</div>
									`;
									
									var input_strings_ids = document.getElementById("c_ids_modulos");
									var value_string_ids = input_strings_ids.value;

									value_string_ids = value_string_ids!=""?value_string_ids+","+generar_modulo:generar_modulo;
									input_strings_ids.value = value_string_ids;
									div.innerHTML = html;

									document.getElementById("contenedor_submodulos").appendChild(div);
									generar_modulo++;
								}

								function eliminar_submodulo(id_submodulo)
								{
									var input_strings_ids = document.getElementById("c_ids_modulos");
									var value_string_ids = input_strings_ids.value;

									var array_string_ids = value_string_ids.split(",");
									var string_guardar = "";
									array_string_ids.forEach(function(item) {
										if(item != id_submodulo)
										{
											console.log("entro"+item);
											string_guardar = string_guardar!=""?string_guardar+","+item:item;
										}else
										{
											console.log("no entro"+item);
										}
									});
									input_strings_ids.value = string_guardar;

									document.getElementById("div_submodulo_"+id_submodulo).remove();
								}
							</script>



							<div class="col-md-6" style="margin-top: 20px; background:;">

							
							</div>

						



						</div><!--fin de body del Panel -->
						<div class="panel-footer text-right">
							<!-- Divicion de Botones de Accion -->
								<!-- Guardar -->
								<button type="submit" onclick='return validar_formulario()' name='b_guardar' class="btn btn-default">Guardar</button>
								<!-- Cancelar -->
								<button onClick="window.location='../Imacoptour.com/ModulosPublicidadImacopTour'" type="button" class="btn btn-danger">Cancelar</button>
						</div>

					</div><!-- Panel -->
				</form>



				<nav aria-label="Page navigation">
				  <ul class="pagination">
						<?php
							$inst=new ModulosPublicidad;
							$total_registros=0;
							$total_registros=$inst->contar_modulo($buscar,$nombre,$estatus);
				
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
							  <a href="./ModulosPublicidadImacopTour?busqueda=<?= $buscar ?>&nombre=<?= $nombre ?>&estatus=<?= $estatus ?>&pagina=<?= $anterior ?>#mytable" aria-label="Previous">
								<span aria-hidden="true">&laquo;</span>
							  </a>
							</li>

							<li class='active'><a href="#"><?php echo ($pagina+1); ?> de <?php echo$paginas; ?></a></li>

							<li>
								<?php
								$siguiente=$pagina+1;
								if($siguiente==$paginas){
									$siguiente=$pagina;
								}
								
								?>
							  <a href="./ModulosPublicidadImacopTour?busqueda=<?= $buscar ?>&nombre=<?= $nombre ?>&estatus=<?= $estatus ?>&pagina=<?= $siguiente ?>#mytable" aria-label="Next">
								<span aria-hidden="true">&raquo;</span>
							  </a>
							</li>
				  </ul>
				</nav>


				<?php
				
					$inst=new ModulosPublicidad;
					
					$lista_resultados=$inst->listar_registros($pagina*$num_reg_x_pag,$num_reg_x_pag,$buscar,$nombre,$estatus);
					

						$total_registros=sizeof($lista_resultados);#cargar total de registros del bloque
						if($total_registros>0)
						{
							?>

								<div class="table-responsive ">
								<h4>Lista de Modulos</h4>
									<form method='post'>
										<!--Tablad de Resultados -->
										<table id="mytable" class="table table-striped table-bordered table-list">
											<thead>
												<tr>
													<th class="text-center">ID modulo</th>
													<th class="text-center">Nombre</th>
													<th class="text-center">Submodulos</th>
													<th class="text-center">Estatus</th>
													<th class="text-center">Editar</th>
												</tr>
											</thead>
											<tbody>
												 <?php
												 for($i=0;$i<$total_registros;$i++)
												 {
													 ?>
													  	<tr>
															<td class="text-center"><?php echo $lista_resultados[$i]['id']; ?></td>
															<td class="text-center"><?php echo $lista_resultados[$i]['modulo']; ?></td>
															<td >
																<?php 
																	$submodulos = $inst ->obtener_submodulos($lista_resultados[$i]['id']);
																	$num_submodulos = count($submodulos);

																	echo "<ul>";

																	for ($k = 0; $k < $num_submodulos; $k++) {
																		$link_imagen = !empty($submodulos[$k]['ruta']) ? " <a href='/" . $submodulos[$k]['ruta'] . "' target='_blank' class='label label-info' style='margin-left:5px;'><i class='fa fa-image'></i> Imagen</a>" : "";
																		echo "<li>" . htmlspecialchars($submodulos[$k]['nombre']) . $link_imagen . "</li>";
																	}

																	echo "</ul>";
																?>
															</td>
															<td class="text-center">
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
															<td class="text-center">
																<a href="./ModulosPublicidadImacopTour?edit=<?php echo $lista_resultados[$i]['id']; ?>">
																	<button type="button" class="btn btn-primary">
																		<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pen-fill" viewBox="0 0 16 16">
																			<path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001"/>
																		</svg>
																	</button>
																</a>
															</td>
													  	</tr>
													 <?php
												 }

												 ?>
											</tbody>
										</table>
									</form>
								</div><!--divicion responsiva -->
							<?php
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

		$(function()
		{
			filtro_busqueda();
		})
	</script>
	<?php	require_once('../../gadget_scripts_modulos.php');	?>
</body>

</html>
