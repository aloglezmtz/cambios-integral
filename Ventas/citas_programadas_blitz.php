<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_blitz.inc.php';

	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],119)===false ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}

	$eliminar=$_GET['eliminar']??null;
	if($eliminar){
		$id_blitz=$_GET['eliminar'];
		$bli=new Blitz;
		$bli-> eliminar_cita((int)$eliminar);
	}

	$confirmar=$_GET['confirmar']??null;
	if($confirmar){
		$bli=new Blitz;
		$bli->confirmar_cita((int)$confirmar);
	}

	if(isset($_POST['b_guardar']) && !isset($_GET['asignar'])){
		$bli=new Blitz;
		$bli->guardar_cita();
	}


	if(isset($_GET['asignar']) && isset($_POST['b_guardar'])){
		$bli=new Blitz;
		$bli->modificar_cita($_GET['asignar']);
	}

?>
<!DOCTYPE html>
<html lang="es">

<head>
	<?php require_once "../../App/metas.php"; ?>
	<script>
			function validar_eliminar(id_cita)
			{
				var r=confirm("Seguro Que Deseas Eliminar el Registro?");
				if (r == true)
				{
					window.location='../Ventas/CitasProgramadasBlitz?eliminar='+id_cita;
				}
				else
				{
					alert('Operación cancelada');
					return false;
				}
			}

			function confirmar(id_cita)
			{
				var r=confirm("Seguro Que Deseas Confirmar la Cita?");
				if (r == true)
				{
					window.location='../Ventas/CitasProgramadasBlitz?confirmar='+id_cita;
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

				var hora = $("#c_hora").val();
				var duracion = $("#c_duracion").val();

				 if(hora==""){
					error+="Capture la <b>Hora</b> Por favor! <br>";cont_error++;
					$("#div_hora").addClass("has-error");
				 }
				 else
				 {
					 if ($("#div_hora").hasClass('has-error')){
						 $("#div_hora").removeClass("has-error");
					 }
				 }

				 if(duracion==""){
					error+="Capture la <b>Hora</b> Por favor! <br>";cont_error++;
					$("#div_duracion").addClass("has-error");
				 }
				 else
				 {
					 if ($("#div_duracion").hasClass('has-error')){
						 $("#div_duracion").removeClass("has-error");
					 }
				 }

				if(cont_error>0){
					$("#Msg_Error").html(error);
					$('#errorForm').modal('show');
					return false;
				}
			}

			function seleccionar_blitz()
			{
				var enlace='';
				<?php
					if(isset($_GET['asignar'])){
						?>
						enlace="&asignar=<?php echo $_GET['asignar']; ?>";
						<?php
					}
				?>

				let id_blitz=document.getElementById("c_blitz").value;
				document.location.href='./CitasProgramadasBlitz?id='+id_blitz+enlace;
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
							Citas Blitz
					</h3>


				<?php	require_once('../../App/Mensajes/mensajes.php');	?>

				<ol class="breadcrumb">
					<li><a href="./Blitz">Blitz</a></li>
					<li class="active"><a href="./CitasProgramadasBlitz?id=<?php echo $_GET['id']; ?>">Citas Blitz</a></li>
				</ol>
				<br />



				<form method='post' autocomplete="off" enctype="multipart/form-data">

					<div class="panel panel-default wow bounceInRight">

						<div class="panel-heading">
							<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
							<span class='titulo_panel'>&nbsp;&nbsp;Agregar citas Blitz
							<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						</div>


						<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >


							 <input type='hidden' name='c_id_blitz' id='c_id_blitz' value="<?php echo $_GET['id']; ?>"  />


							 <div id='div_blitz' class="col-md-6">
								 <div class="form-group">
										 <div class="input-group">
											 <div class="input-group-addon"><b>Blitz: </b></div>
											 <?php
												 $bli=new Blitz;
												 $lista_blitz=$bli->listar_blitz($_SESSION['ses_oficina']);
											 ?>
											 <select name='c_blitz' id='c_blitz'   onchange="seleccionar_blitz()"  class="form-control input-sm">
												 <option value='0'>-- Seleccione -- </option>
												 <?php
													 for($i=0;$i<sizeof($lista_blitz);$i++)
													 {
														 ?>
															<option <?php if(isset($_GET['id'])){ if($_GET['id']==$lista_blitz[$i]['id_blitz']){ echo "selected";  }  } ?>
															value="<?php echo $lista_blitz[$i]['id_blitz']; ?>"><?php echo $lista_blitz[$i]['titulo']; ?></option>
														 <?php
													 }
												 ?>
											 </select>
										 </div>
								 </div>
							 </div>



								<div id='div_agencia' class="col-md-6">
									<div class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b>Agencia: </b></div>
												<select name='c_agencia' id='c_agencia' class="form-control input-sm">
			 										<?php
			 											$bli=new Blitz;
			 											$lista_agencias=$bli->listar_agencias($_SESSION['ses_oficina']);
			 											for($i=0;$i<sizeof($lista_agencias);$i++)
			 											{
															 $select="";
															 if(isset($_GET['asignar']))
															 {
																 $bli=new Blitz;
																 $id_agencia=$bli->get_agencia_cita((int)$_GET['asignar']);
																 if($id_agencia==$lista_agencias[$i]['id_agencia']){
																	 $select="selected";
																 }
																 else{
																	 $select="disabled";
																 }
															 }
			 												?>
			 												 <option <?php echo $select; ?> value="<?php echo $lista_agencias[$i]['id_agencia']; ?>"><?php echo $lista_agencias[$i]['nombre']; ?></option>
			 												<?php
			 											}
			 										?>
			 									</select>
											</div>
									</div>
								</div>




								<input type='hidden' name='c_oficina' id='c_oficina' value='<?php echo $_SESSION['ses_oficina']; ?>' />


								<div class="col-md-6">
									<div id='div_hora' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b>Hora: </b></div>
											<?php
												if(isset($_GET['id']))
												{
													$bli=new Blitz;
													$horario=$bli->listar_fechas_ocupadas((int)$_GET['id']);
													$pox=array_search('10:20', array_column($horario, 'hora')); if($pox){	echo "disabled";	}
												}
												else
												{
													$horario[0]="10:00";
												}
											?>
											<select class='form-control' name='c_hora' id='c_hora'>
												<option <?php $pox=array_search('10:00', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='10:00'>10:00 Hrs</option>
												<option <?php $pox=array_search('10:20', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='10:20'>10:20 Hrs</option>
												<option <?php $pox=array_search('10:40', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='10:40'>10:40 Hrs</option>
												<option <?php $pox=array_search('11:00', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='11:00'>11:00 Hrs</option>
												<option <?php $pox=array_search('11:20', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='11:20'>11:20 Hrs</option>
												<option <?php $pox=array_search('11:40', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='11:40'>11:40 Hrs</option>
												<option <?php $pox=array_search('12:00', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='12:00'>12:00 Hrs</option>
												<option <?php $pox=array_search('12:20', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='12:20'>12:20 Hrs</option>
												<option <?php $pox=array_search('12:40', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='12:40'>12:40 Hrs</option>
												<option <?php $pox=array_search('13:00', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='13:00'>13:00 Hrs</option>
												<option <?php $pox=array_search('13:20', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='13:20'>13:20 Hrs</option>
												<option <?php $pox=array_search('13:40', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='13:40'>13:40 Hrs</option>
												<option <?php $pox=array_search('16:00', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='16:00'>16:00 Hrs</option>
												<option <?php $pox=array_search('16:20', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='16:20'>16:20 Hrs</option>
												<option <?php $pox=array_search('16:40', array_column($horario, 'hora')); if($pox!==false){	echo "disabled";	} ?> value='16:40'>16:40 Hrs</option>
											</select>
										</div>
									</div>
								</div>

								<div class="col-md-6">
									<div id='div_duracion' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Duraciòn: </b></div>
											<input type="number" name='c_duracion' id='c_duracion' readonly='readonly' class="form-control" placeholder="Duraion" value='20'>
											<div class="input-group-addon"> Min </div>
										</div>
									</div>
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
						$bli=new Blitz;
						$lista_resultados=$bli->listar_todas_las_citas($_SESSION['ses_oficina']);
						$total_registros=sizeof($lista_resultados);#cargar total de registros del bloque
						if($total_registros>0)
						{
							?>

								<div class="table-responsive ">
								<h4>Citas de Blitz</h4>
									<form method='post'>
										<table  id="mytable" class="table table-striped table-bordered table-list">
											<thead>
												<tr>
													<th>Id Cita</th>
													<th>Id Oficina</th>
													<th>Blitz</th>
													<th>Agencia</th>
													<th>Hora</th>
													<th>Duraciòn</th>
													<th>Estatus</th>
													<th class='text-center'><span class='glyphicon glyphicon-cog'></span></th>
												</tr>
											</thead>
											<tbody>
												 <?php
												 for($i=0;$i<$total_registros;$i++)
												 {
													 ?>
													  <tr>
															<td><?php echo $lista_resultados[$i]['id_cita']; ?></td>
															<td>
																<?php
															  		$evt=new Blitz;
																		echo $evt->set_oficina($lista_resultados[$i]['id_oficina']);
																?>
															</td>
															<td>
																<?php
																	$bli=new Blitz;
																	$titulo_blitz=$bli->get_titulo_blitz((int)$lista_resultados[$i]['id_blitz']);
																	if($titulo_blitz!="")
																	{
																		echo $titulo_blitz;
																	}
																	else
																	{
																			echo "<span class='texto_rojo'>No Asignado</span>";
																	}
																?>
															</td>
															<td>
																<?php
																  $bli=new Blitz;
																	echo $bli->set_agencia($lista_resultados[$i]['id_agencia']);
															 ?>
														 </td>
															<td><?php echo $lista_resultados[$i]['hora']." Hrs"; ?></td>
															<td><?php echo $lista_resultados[$i]['duracion']." Min"; ?></td>
															<td>
																<?php
																	if($lista_resultados[$i]['estatus']=='1')
																	{
																		?><center><span class="label label-success">Confirmada</span></center><?php
																	}
																	else
																	{
																		?><center><span class="label label-danger">Sin Confirmar</span></center><?php
																	}
																?>
															</td>
															<td>
																<center>
																	<a class='btn btn-primary btn-xs' title='Asignar Evento' onClick="window.location='./CitasProgramadasBlitz?asignar=<?php echo $lista_resultados[$i]['id_cita']; ?>' " ><i class='fa fa-edit'></i></a>
																	<a class='btn btn-success btn-xs' onClick="window.location='./CitasProgramadasBlitz?confirmar=<?php echo $lista_resultados[$i]['id_cita']; ?>' " ><i class='fa fa-check'></i></a>
																	<a class='btn btn-danger btn-xs' onClick="window.location='./CitasProgramadasBlitz?eliminar=<?php echo $lista_resultados[$i]['id_cita']; ?>' " ><i class='fa fa-trash'></i></a>
																</center>
															</td>
													  </tr>
													 <?php
												 }
												 ?>
												 <!--Footer -->
												  <tr style='background:#e0e0e0'>
													 <td><span class='glyphicon glyphicon-check'></span></td>
													<td colspan='7'>
														<br />
													 </td>
												  </tr>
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
	<?php	require_once('../../gadget_scripts_modulos.php');	?>


</body>

</html>
