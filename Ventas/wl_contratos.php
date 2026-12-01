<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_contratos_wl.inc.php';

	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],97)===false){
		echo "<script>javascript:history.back(1)</script>";exit;
	}

	$pagina=$_GET['pagina']??'0';
	$buscar=$_GET['bus']??'Nada';
	$parametro=$_GET['param']??"Todos";


	if(isset($_POST['b_guardar'])){
		$age=new Contrato;
		$age->guardar($pagina,$buscar,$parametro);//enviar los parametros de Busqueda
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
			window.location='../Ventas/WLcontratos?pagina=0&bus={$bus}&param={$param}'
		</script>
		";
	}


	if(isset($_POST['b_seleccion_inactivar'])){
		$age=new Contrato;
		$age->inactivar();
	}


	if(isset($_POST['b_seleccion_activar'])){
		$age=new Contrato;
		$age->activar();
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

				var costo = $("#c_costo").val();
				var fecha_contratacion = $("#c_fecha_contratacion").val();

		  	var agencia = $("#c_agencia").val();
				var agencias=$("#list_agencias").find("option[value='"+agencia+"']");
				if(agencias !=null && agencias.length>0){
				  cont_error= cont_error;
				}
				else
				{
					error+="El Valor No Existe Dentro de la Lista de <b>Agencias</b><br>";cont_error++;
					cont_error++;
				}

				//costo
				 if(costo==""){
					error+="Capture el <b>costo</b> Por favor! <br>";cont_error++;
					if ($("#div_costo").hasClass('has-success')){$("#div_nombre").removeClass("has-success");}
					$("#div_costo").addClass("has-error");
				 }
				else{
					if ($("#div_costo").hasClass('has-error')){$("#div_costo").removeClass("has-error");}
					$("#div_costo").addClass("has-success");
				}

				 if(fecha_contratacion==""){
					error+="Capture el <b>fecha_contratacion</b> Por favor! <br>";cont_error++;
					if ($("#div_fecha_contratacion").hasClass('has-success')){$("#div_correo").removeClass("has-success");}
					$("#div_fecha_contratacion").addClass("has-error");
				 }
				 else{
					if ($("#div_fecha_contratacion").hasClass('has-error')){$("#div_fecha_contratacion").removeClass("has-error");}
					$("#div_fecha_contratacion").addClass("has-success");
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
							Contratos de White Label
					</h3>


				<?php	require_once('../../App/Mensajes/mensajes.php');	?>

				<form method='post' autocomplete="off" enctype="multipart/form-data">

					<div class="panel panel-default wow bounceInRight">

						<div class="panel-heading">
							<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
							<span class='titulo_panel'>&nbsp;&nbsp;Agregar un Contrato Nuevo
							<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						</div>


						<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >

								<datalist id="list_agencias">
									<?php
										$age=new Contrato;
										$lista_agencias=$age->listar_agencias();
										for($i=0;$i<sizeof($lista_agencias);$i++)
										{
											?>
											 <option value="<?php echo $lista_agencias[$i]['nombre']; ?>">
											<?php
										}
									?>
								</datalist>
								<div class="col-md-6">
									<div id='div_agencia' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Agencia: </b></div>
										 	<input list="list_agencias" name='c_agencia' id='c_agencia' class="form-control" placeholder="Seleccione la Agencia" value="">
											<!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_costo' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Costo: </b></div>
										  <input type="text" name='c_costo' id='c_costo' class="form-control" placeholder="Costo de Subscripcion">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_fecha_contratacion' class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b> Fecha de Contratacion: </b></div>
											<input type="date" name='c_fecha_contratacion' id='c_fecha_contratacion' class="form-control"  >
											<!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>

								<div class="col-md-6">
									<div id='div_fdominio' class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b> Dominio Web: </b></div>
											<input type="text" name='c_dominio' id='c_dominio' class="form-control"  >
											<!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>




							<!--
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
							-->



						</div><!--fin de body del Panel -->
						<div class="panel-footer text-right">
							<!-- Divicion de Botones de Accion -->
								<!-- Guardar -->
								<button type="submit" onclick='return validar_formulario()' name='b_guardar' class="btn btn-default">Guardar</button>
								<!-- Cancelar -->
								<button onClick="window.location='../Ventas/WLcontratos'" type="button" class="btn btn-danger">Cancelar</button>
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
							$age=new Contrato;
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
							  <a href="WLcontratos?pagina=<?php echo $anterior; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable" aria-label="Previous">
								<span aria-hidden="true">&laquo;</span>
							  </a>
							</li>

							<li class='active'><a href="WLcontratos?pagina=<?php echo $i; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>>#mytable"><?php echo ($pagina+1)." De ".$paginas." Pag."; ?></a></li>

							<li>
								<?php
								$siguiente=$pagina+1;
								if($siguiente==$paginas){
									$siguiente=$pagina;
								}
								?>
							  <a href="WLcontratos?pagina=<?php echo $siguiente; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable" aria-label="Next">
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
						$age=new Contrato;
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
								<h4>Lista de Contratos</h4>
									<form method='post'>
										<table id="mytable" class="table table-striped table-bordered table-list">
											<thead>
												<tr>
													<th>
														<input type="checkbox" id="checkall" />
														<label for="checkall"> </label>
													</th>
													<th>Agencia</th>
													<th>Dominio</th>
													<th>fecha Inicio de contrato</th>
													<th>fecha Fin de contrato</th>
													<th>Costo</th>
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
																<input name='check_seleccion[]' value='<?php echo $lista_resultados[$i]['id_contratacion']; ?>' id="chek_<?php echo $i; ?>" type="checkbox" class="checkthis" />
																<label for="chek_<?php echo $i; ?>"> </label>
															</td>
															<td><?php echo $lista_resultados[$i]['nombre_agencia']; ?></td>
															<td><?php echo $lista_resultados[$i]['dominio']; ?></td>
															<td><?php echo strftime("%e de %b %Y", strtotime($lista_resultados[$i]['fecha_inicio_contrato'])); ?></td>
															<td><?php echo strftime("%e de %b %Y", strtotime($lista_resultados[$i]['fecha_fin_contrato'])); ?></td>
															<td><?php echo NUMBER_FORMAT($lista_resultados[$i]['costo'],2); ?></td>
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
																<a onClick="window.location='../Ventas/EditWLcontratos?id=<?php echo $lista_resultados[$i]['id_contratacion']; ?>&pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>'" class="btn btn-info btn-sm"><span class='glyphicon glyphicon-pencil'></span></a>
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
