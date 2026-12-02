<?php

	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_agentes_cumpleanos.inc.php';

	Conectar::Seguridad_Modular();
	if (Helper::buscar_valor_en_array($_SESSION['mis_privilegios'], 27) === false) {
		echo "<script>javascript:history.back(1)</script>";
		exit;
	}

	$pagina=$_GET['pagina']??'0';
	$buscar=$_GET['bus']??'Nada';
	$parametro=$_GET['param']??"Todos";

	$buscar_url=urlencode($buscar);
	$parametro_url=urlencode($parametro);


	if(isset($_POST['b_guardar'])){
		$cum=new Cumpleanos;
		$cum->guardar((int)$pagina,$buscar,$parametro);
	}


	$eliminar=$_GET['eliminar']??null;
	if($eliminar){
		$cum=new Cumpleanos;
		$cum->eliminar((int)$eliminar);
	}


	if(isset($_POST['b_buscar'])){
		$bus=$_POST['c_buscar_opcion'];
		if($bus=="Todos"){
			$param=$_POST['c_buscar_nombre'];
		}
		else if($bus=="Nombre"){
			$param=$_POST['c_buscar_nombre'];
		}
		else if($bus=="Agencia"){
			$param=$_POST['c_buscar_agencia'];
		}
		else if($bus=="Estatus"){
			$param=$_POST['c_buscar_estatus'];
		}
		else if($bus=="Correo"){
			$param=$_POST['c_buscar_correo'];
		}
		echo "
		<script>
			window.location='../Ventas/AgentesCumpleanos?pagina=0&bus={$bus}&param=".urlencode($param)."'
		</script>
		";
	}


	if(isset($_POST['b_seleccion_inactivar'])){
		$cum=new Cumpleanos;
		$cum->inactivar();
	}


	if(isset($_POST['b_seleccion_activar'])){
		$cum=new Cumpleanos;
		$cum->activar();
	}


	if(isset($_POST['b_seleccion_eliminar'])){
		$cum=new Cumpleanos;
		$cum->eliminar_selecciones();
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
					$( "#div_agencia_buscar" ).hide( "slow", function() {});
					$( "#div_correo_buscar" ).hide( "slow", function() {});
				}
				else if(opcion=="Nombre")
				{
					$( "#div_nombre_buscar" ).show( "slow", function() {});
					$( "#div_estatus_buscar" ).hide( "slow", function() {});
					$( "#div_agencia_buscar" ).hide( "slow", function() {});
					$( "#div_correo_buscar" ).hide( "slow", function() {});
				}
				else if(opcion=="Agencia")
				{
					$( "#div_nombre_buscar" ).hide( "slow", function() {});
					$( "#div_estatus_buscar" ).hide( "slow", function() {});
					$( "#div_agencia_buscar" ).show( "slow", function() {});
					$( "#div_correo_buscar" ).hide( "slow", function() {});
				}
				else if(opcion=="Correo")
				{
					$( "#div_nombre_buscar" ).hide( "slow", function() {});
					$( "#div_estatus_buscar" ).hide( "slow", function() {});
					$( "#div_agencia_buscar" ).hide( "slow", function() {});
					$( "#div_correo_buscar" ).show( "slow", function() {});
				}
				else
				{
					$( "#div_nombre_buscar" ).hide( "slow", function() {});
					$( "#div_estatus_buscar" ).hide( "slow", function() {});
					$( "#div_agencia_buscar" ).hide( "slow", function() {});
					$( "#div_correo_buscar" ).hide( "slow", function() {});
				}
			}

			function validar_eliminar(id)
			{
				var r=confirm("Seguro Que Deseas Eliminar el Registro?");
				if (r == true)
				{
					window.location='../Ventas/AgentesCumpleanos?eliminar='+id+'&pagina=<?php echo urlencode($pagina); ?>&bus=<?php echo $buscar_url; ?>&param=<?php echo $parametro_url; ?>';
				}
				else
				{
					alert('operacion cancelada');
					return false;
				}
			}

			function validar_eliminar_seleccion()
			{
				var r=confirm("Seguro Que Deseas Eliminar el Registro?");
				if (r == true)
				{
					alert('eliminando');
				}
				else
				{
					alert('operacion cancelada');
					return false;
				}
			}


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

		<?php
		require("../../App/Elementos/nav-modulos.php"); 
		?>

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
												<option value="Agencia">Agencia</option>
												<option value="Correo">Correo</option>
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


								<!-- Buscar por Correo  -->
								<div id='div_correo_buscar' class="col-md-12">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b><small>Correo:</small> </b></div>
												<input type="text" class="form-control" name='c_buscar_correo' id='c_buscar_correo' placeholder="Correo a Buscar">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<!-- Buscar por Agencias  -->
								<div id='div_agencia_buscar' class="col-md-12">
									<?php
										$cum=new Cumpleanos();
										$lista_agencias=$cum->listar_agencias();
									?>
									<datalist id="list_agencias_buscar">
										<?php
											for($i=0;$i<sizeof($lista_agencias);$i++)
											{
												?>
													<option value="<?php echo $lista_agencias[$i]['nombre']; ?>">
												<?php
											}
										?>
									</datalist>
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b><small>Agencia:</small> </b></div>
											<input list="list_agencias_buscar" name='c_buscar_agencia' id='c_buscar_agencia' class="form-control" placeholder="Seleccione la Agencia" value="">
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
							Cumpleaños de Agentes
					</h3>


				<?php	require_once('../../App/Mensajes/mensajes.php');	?>

				<form method='post' autocomplete="off" enctype="multipart/form-data">

					<div class="panel panel-default wow bounceInRight">

						<div class="panel-heading">
							<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
							<span class='titulo_panel'>&nbsp;&nbsp;Agregar un Cumpleaños
							<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						</div>


						<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >

							<div class="col-md-6">
								<datalist id="list_agencias">
									<?php
										for($i=0;$i<sizeof($lista_agencias);$i++)
										{
											?>
												<option value="<?php echo $lista_agencias[$i]['nombre']; ?>">
											<?php
										}
									?>
								</datalist>
								<div id='div_agencia' class="form-group">
									<div class="input-group">
									  <div class="input-group-addon"><b> Agencia: </b></div>
									 	<input list="list_agencias" name='c_agencia' id='c_agencia' onchange='listar_agentes_x_agencia()' class="form-control" placeholder="Seleccione la Agencia" value="">
									</div>
								</div>
							</div>


							<div class="col-md-6">
								<datalist id="list_agentes"></datalist>
								<div id='div_agente' class="form-group">
									<div class="input-group">
									  <div class="input-group-addon"><b> Agente: </b></div>
									 	<input list="list_agentes" name='c_agente' id='c_agente' class="form-control" placeholder="Seleccione el Agente" value="">
									</div>
								</div>
							</div>


							<div class="col-md-6">
								<div id='div_nombre' class="form-group">
									<div class="input-group">
									  <div class="input-group-addon"><b> Nombre: </b></div>
									  <input type="text" name='c_nombre' id='c_nombre' class="form-control" placeholder="Nombre">
									</div>
								</div>
							</div>


							<div class="col-md-6">
								<div id='div_apellido' class="form-group">
									<div class="input-group">
									  <div class="input-group-addon"><b> Apellido: </b></div>
									  <input type="text" name='c_apellido' id='c_apellido' class="form-control" placeholder="Apellido">
									</div>
								</div>
							</div>


							<div class="col-md-6">
								<div id='div_fecha_nacimiento' class="form-group">
									<div class="input-group">
									  <div class="input-group-addon"><b> Fecha de Nacimiento: </b></div>
									  <input type="date" name='c_fecha_nacimiento' id='c_fecha_nacimiento' class="form-control">
									</div>
								</div>
							</div>


							<div class="col-md-6">
								<div id='div_correo' class="form-group">
									<div class="input-group">
										<div class="input-group-addon"><b> Correo: </b></div>
										<input type="text" name='c_correo' id='c_correo' class="form-control" placeholder="Correo Electronico">
									</div>
								</div>
							</div>


							<div class="col-md-6">
								<div id='div_telefono' class="form-group">
									<div class="input-group">
										<div class="input-group-addon"><b> Telefono: </b></div>
										<input type="text" name='c_telefono' id='c_telefono' class="form-control" placeholder="Telefono">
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


						</div><!--fin de body del Panel -->
						<div class="panel-footer text-right">
							<!-- Divicion de Botones de Accion -->
								<!-- Guardar -->
								<button type="submit" onclick='return validar_formulario()' name='b_guardar' class="btn btn-default">Guardar</button>
								<!-- Cancelar -->
								<button onClick="window.location='../Ventas/AgentesCumpleanos'" type="button" class="btn btn-danger">Cancelar</button>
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
							$cum=new Cumpleanos();
							$total_registros=0;

							if($buscar=="Todos"){
								$total_registros=$cum->contar_todos();
							}
							else if($buscar=="Nombre"){
								$total_registros=$cum->contar_todos_por_nombre($parametro);
							}
							else if($buscar=="Correo"){
								$total_registros=$cum->contar_todos_por_correo($parametro);
							}
							else if($buscar=="Agencia"){
								$total_registros=$cum->contar_todos_por_agencia($parametro);
							}
							else if($buscar=="Estatus"){
								$total_registros=$cum->contar_todos_por_estatus($parametro);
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
							  <a href="AgentesCumpleanos?pagina=<?php echo $anterior; ?>&bus=<?php echo $buscar_url; ?>&param=<?php echo $parametro_url; ?>#mytable" aria-label="Previous">
								<span aria-hidden="true">&laquo;</span>
							  </a>
							</li>

							<li class='active'><a href="AgentesCumpleanos?pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar_url; ?>&param=<?php echo $parametro_url; ?>#mytable"><?php echo ($pagina+1)." De ".$paginas." Pag."; ?></a></li>


							<li>
								<?php
								$siguiente=$pagina+1;
								if($siguiente==$paginas){
									$siguiente=$pagina;
								}
								?>
							  <a href="AgentesCumpleanos?pagina=<?php echo $siguiente; ?>&bus=<?php echo $buscar_url; ?>&param=<?php echo $parametro_url; ?>#mytable" aria-label="Next">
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
						$cum=new Cumpleanos();
						if($buscar=="Todos"){
							$lista_resultados=$cum->listar_todos($pagina*$num_reg_x_pag,$num_reg_x_pag);
						}
						else if($buscar=="Nombre"){
							$lista_resultados=$cum->listar_por_nombre($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
						}
						else if($buscar=="Correo"){
							$lista_resultados=$cum->listar_por_correo($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
						}
						else if($buscar=="Agencia"){
							$lista_resultados=$cum->listar_por_agencia($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
						}
						else if($buscar=="Estatus"){
							$lista_resultados=$cum->listar_por_estatus($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
						}

						$total_registros=sizeof($lista_resultados);
						if($total_registros>0)
						{
							?>
								<div class="table-responsive ">
								<h4>Lista de Cumpleaños</h4>
									<form method='post'>
										<table id="mytable" class="table table-striped table-bordered table-list">
											<thead>
												<tr>
													<th>
														<input type="checkbox" id="checkall" />
														<label for="checkall"> </label>
													</th>
													<th>Agencia</th>
													<th>Agente</th>
													<th>Nombre</th>
													<th>Fecha de Nacimiento</th>
													<th>Correo</th>
													<th>Telefono</th>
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
															<input name='check_seleccion[]' value='<?php echo $lista_resultados[$i]['id_cumpleanos']; ?>' id="chek_<?php echo $i; ?>" type="checkbox" class="checkthis" />
															<label for="chek_<?php echo $i; ?>"> </label>
														</td>
														<td><?php echo $lista_resultados[$i]['nombre_agencia']; ?></td>
														<td><?php echo $lista_resultados[$i]['nombre_agente']; ?></td>
														<td><?php echo $lista_resultados[$i]['nombre']." ".$lista_resultados[$i]['apellido']; ?></td>
														<td><?php echo date('d/m/Y',strtotime($lista_resultados[$i]['fecha_nacimiento'])); ?></td>
														<td><?php echo $lista_resultados[$i]['correo']; ?></td>
														<td><?php echo $lista_resultados[$i]['telefono']; ?></td>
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

														<td align="center">
														  	<a onClick="window.location='../Ventas/EditarCumpleanos?id=<?php echo $lista_resultados[$i]['id_cumpleanos']; ?>&pagina=<?php echo urlencode($pagina); ?>&bus=<?php echo $buscar_url; ?>&param=<?php echo $parametro_url; ?>'" class="btn btn-info btn-sm"><span class='glyphicon glyphicon-pencil'></span></a>
														  	<a onClick="return validar_eliminar(<?php echo  $lista_resultados[$i]['id_cumpleanos']; ?>)" class="btn btn-danger btn-sm"><span class='glyphicon glyphicon-trash'></span></a>
														</td>
													  </tr>
													 <?php
												 }

												 ?>
												 <!--Footer -->
												  <tr style='background:#e0e0e0'>
													 <td><span class='glyphicon glyphicon-check'></span></td>
													<td colspan='8'>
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


		$(document).ready(function()
		{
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

	</script>
	<?php	require_once('../../gadget_scripts_modulos.php');	?>
</body>

</html>