<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_seminarios.inc.php';

	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],117)===false){
		echo "<script>javascript:history.back(1)</script>";exit;
	}

	$pagina=$_GET['pagina']??'0';
	$buscar=$_GET['bus']??'Nada';
	$parametro=$_GET['param']??"Todos";

	if(isset($_POST['b_guardar'])){
		$age=new Seminario;
		$age->guardar($pagina,$buscar,$parametro);//enviar los parametros de Busqueda
	}


	$eliminar=$_GET['eliminar']??null;
	if($eliminar){
		$age=new Seminario;
		$age-> eliminar($eliminar);
	}


	if(isset($_POST['b_buscar'])){
		$bus=$_POST['c_buscar_opcion'];
		if($bus=="Todos"){
			$param=$_POST['c_buscar_nombre'];
		}
		else if($bus=="Nombre"){
			$param=$_POST['c_buscar_nombre'];
		}
		else if($bus=="Estatus"){
			$param=$_POST['c_buscar_estatus'];
		}
		echo "
		<script>
			window.location='../Ventas/Seminarios?pagina=0&bus={$bus}&param={$param}'
		</script>
		";
	}


	if(isset($_POST['b_seleccion_inactivar'])){
		$age=new Seminario;
		$age->inactivar();
	}


	if(isset($_POST['b_seleccion_activar'])){
		$age=new Seminario;
		$age->activar();
	}

	/*
	if(isset($_POST['b_seleccion_eliminar'])){
		$age=new Seminario;
		$age->eliminar_selecciones();
	}*/

	if(isset($_GET['eliminar'])){
		$sem=new Seminario;
		$sem->eliminar((int)$_GET['eliminar']);
	}
?>
<!DOCTYPE html>
<html lang="es">

	<head>
		<?php require_once "../../App/metas.php"; ?>
		<link rel="stylesheet" href="<?php echo dominio; ?>/css/imagen_previa.css">
		<script>
				function filtro_busqueda()
				{
					var opcion=$('#c_buscar_opcion').val();
					if(opcion=="Estatus")
					{
						$( "#div_estatus_buscar" ).show( "slow", function() {});
						$( "#div_nombre_buscar" ).hide( "slow", function() {});
					}
					else if(opcion=="Nombre")
					{
						$( "#div_nombre_buscar" ).show( "slow", function() {});
						$( "#div_estatus_buscar" ).hide( "slow", function() {});
					}
					else
					{
						$( "#div_nombre_buscar" ).hide( "slow", function() {});
						$( "#div_estatus_buscar" ).hide( "slow", function() {});
					}
				}

				function validar_formulario()
				{
					var error="";
					var cont_error=0;

					var nombre = $("#c_nombre").val();
					var fecha = $("#c_fecha").val();
					var hora = $("#c_hora").val();

					 if(nombre==""){
						error+="Capture el <b>Nombre</b> Por favor! <br>";cont_error++;
						if ($("#div_nombre").hasClass('has-success')){$("#div_nombre").removeClass("has-success");}
						$("#div_nombre").addClass("has-error");
					 }
					else{
						if ($("#div_nombre").hasClass('has-error')){$("#div_nombre").removeClass("has-error");}
						$("#div_nombre").addClass("has-success");
					}

					 if(fecha==""){
						error+="Capture la <b>Fecha</b> Por favor! <br>";cont_error++;
						if ($("#div_fecha").hasClass('has-success')){$("#div_fecha").removeClass("has-success");}
						$("#div_fecha").addClass("has-error");
					 }
					 else{
						if ($("#div_fecha").hasClass('has-error')){$("#div_fecha").removeClass("has-error");}
						$("#div_fecha").addClass("has-success");
					 }

					 if(hora==""){
						error+="Capture la <b>Hora</b> Por favor! <br>";cont_error++;
						if ($("#div_hora").hasClass('has-success')){$("#div_hora").removeClass("has-success");}
						$("#div_hora").addClass("has-error");
					 }
					 else{
						if ($("#div_hora").hasClass('has-error')){$("#div_hora").removeClass("has-error");}
						$("#div_hora").addClass("has-success");
					 }

					if(cont_error>0){
						$("#Msg_Error").html(error);
						$('#errorForm').modal('show');
						return false;
					}
				}

				function validar_eliminar(id)
				{
					var r=confirm("Seguro Que Deseas Eliminar el Registro?");
					if (r == true)
					{
						window.location='../Ventas/Seminarios?eliminar='+id+'&pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>';
					}
					else
					{
						alert('Operación Cancelada');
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

					<div class='col-md-3'>

							<form method='post' autocomplete="off">

							<br/>
							<br/>
							<br/>


							<!--Panel -->
							<div class="panel panel-default wow bounceInLeft">
							  <div class="panel-heading"><span class='glyphicon glyphicon-search'></span>&nbsp;&nbsp;Busquedas</div>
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
									<div id='div_nombre_buscar' class="col-md-12">
										<div class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b><small>Nombre:</small> </b></div>
													<input type="text" class="form-control" name='c_buscar_nombre' id='c_buscar_nombre' placeholder="Nombre a Buscar">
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
								Seminarios
						</h3>


					<?php	require_once('../../App/Mensajes/mensajes.php');	?>

					<form method='post' autocomplete="off" enctype="multipart/form-data">

						<div class="panel panel-default wow bounceInRight">

							<div class="panel-heading">
								<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
								<span class='titulo_panel'>&nbsp;&nbsp;Agregar un Seminario
								<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
							</div>


							<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >


									<div class="col-md-6">
										<div id='div_nombre' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Nombre: </b></div>
											  <input type="text" name='c_nombre' id='c_nombre' class="form-control" placeholder="Nombre">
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
										<div class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Estatus: </b></div>
												<select name='c_estatus' class="form-control">
													<option value="1">Activo</option>
													<option value="0">Inactivo</option>
												</select>
											</div>
										</div>
									</div>


									<div class='col-md-12'>
										<label id='div_oficina'>Oficinas Que Puede Ver La Transmisión:</label><br/>
										<div class="table-responsive">
											<?php
											$tras=new Seminario;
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


							</div><!--fin de body del Panel -->
							<div class="panel-footer text-right">
								<!-- Divicion de Botones de Accion -->
									<!-- Guardar -->
									<button type="submit" onclick='return validar_formulario()' name='b_guardar' class="btn btn-default">Guardar</button>
									<!-- Cancelar -->
									<button onClick="window.location='../Ventas/Seminarios'" type="button" class="btn btn-danger">Cancelar</button>
							</div>

						</div><!-- Panel -->
					</form>



					<?php
						if($buscar!="Nada")
						{
					?>

					<nav aria-label="Page navigation">
					  <ul class="pagination">
							<?php
								$age=new Seminario;
								$total_registros=0;

								if($buscar=="Todos"){
									$total_registros=$age->contar_todos();
								}
								else if($buscar=="Nombre"){
									$total_registros=$age->contar_todos_por_nombre($parametro);
								}
								else if($buscar=="Estatus"){
									$total_registros=$age->contar_todos_por_estatus($parametro);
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
								  <a href="Seminarios?pagina=<?php echo $anterior; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable" aria-label="Previous">
									<span aria-hidden="true">&laquo;</span>
								  </a>
								</li>

								<li class='active'><a href="Seminarios?pagina=<?php echo $i; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>>#mytable"><?php echo ($pagina+1)." De ".$paginas." Pag."; ?></a></li>


								<li>
									<?php
									$siguiente=$pagina+1;
									if($siguiente==$paginas){
										$siguiente=$pagina;
									}
									?>
								  <a href="Seminarios?pagina=<?php echo $siguiente; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable" aria-label="Next">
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
							$age=new Seminario;
							if($buscar=="Todos"){
								$lista_resultados=$age->listar_todos($pagina*$num_reg_x_pag,$num_reg_x_pag);
							}
							else if($buscar=="Nombre"){
								$lista_resultados=$age->listar_por_nombre($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
							}
							else if($buscar=="Estatus"){
								$lista_resultados=$age->listar_por_estatus($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
							}

							$total_registros=sizeof($lista_resultados);#cargar total de registros del bloque
							if($total_registros>0)
							{
								?>
									<div class="table-responsive ">
									<h4>Lista de Seminarios</h4>
										<form method='post'>
											<table id="mytable" class="table table-striped table-bordered table-list">
												<thead>
													<tr>
														<th>
															<input type="checkbox" id="checkall" />
															<label for="checkall"> </label>
														</th>
														<th>Nombre</th>
														<th>Fecha</th>
														<th>Hora</th>
														<th><center>Estatus</center></th>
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
																	<input name='check_seleccion[]' value='<?php echo $lista_resultados[$i]['id_seminario']; ?>' id="chek_<?php echo $i; ?>" type="checkbox" class="checkthis" />
																	<label for="chek_<?php echo $i; ?>"> </label>
																</td>
																<td><?php echo $lista_resultados[$i]['nombre']; ?></td>
																<td><?php echo $lista_resultados[$i]['fecha']; ?></td>
																<td><?php echo $lista_resultados[$i]['hora']; ?></td>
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
																		<!--
																		<a onClick="window.location='../Ventas/EditSeminarios?id=<?php echo $lista_resultados[$i]['id_seminario']; ?>&pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>'" class="btn btn-info btn-sm"><span class='glyphicon glyphicon-pencil'></span></a>
																		-->
																		<a onClick="return validar_eliminar(<?php echo  $lista_resultados[$i]['id_seminario']; ?>)" class="btn btn-danger btn-sm"><span class='glyphicon glyphicon-trash'></span></a>
																	</td>
														  </tr>
														 <?php
													 }

													 ?>
													 <!--Footer -->
													  <tr style='background:#e0e0e0'>
														  <td><span class='glyphicon glyphicon-check'></span></td>
															<td colspan='8'>
																<button type='submit' name='b_seleccion_inactivar' title='Inactivar Seleccionados' class="btn btn-inactivar btn-xs"><span class='glyphicon glyphicon-off'></span></button>&nbsp;&nbsp;
																<button type='submit' name='b_seleccion_activar' title='Activar Seleccionados' class="btn btn-activar btn-xs"><span class='glyphicon glyphicon-off'></span></button>&nbsp;&nbsp;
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

			$(function(){filtro_busqueda();})


		 $(function(){
			  document.querySelector("#file-uploader")
				.addEventListener("change",function(ev){
				  let files = ev.target.files;
				  let image = files[0];
				  let imageURL = URL.createObjectURL(image);
				  document.querySelector(".profile .img").style.backgroundImage = "url('"+ imageURL +"')";
				});
			});
		</script>
		<?php	require_once('../../gadget_scripts_modulos.php');	?>
	</body>

</html>
