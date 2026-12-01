<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_blitz.inc.php';

	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],34)===false ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}

	if(!ISSET($_GET['id'])){
		echo "<script>javascript:history.back(1)</script>";exit;
	}

	if(isset($_POST['b_guardar'])){
		$bli=new Blitz;
		$bli->guardar_expositor();
	}

	$eliminar=$_GET['eliminar']??null;
	if($eliminar)
	{
		$id_blitz=$_GET['id'];
		$bli=new Blitz;
		$bli-> eliminar_expositor($eliminar,$id_blitz);
		exit;
	}

?>
<!DOCTYPE html>
<html lang="es">

	<head>
		<?php require_once "../../App/metas.php"; ?>
		<script>
				function validar_eliminar(id,id_blitz)
				{
					var r=confirm("Seguro Que Deseas Eliminar el Registro?");
					if (r == true)
					{
						window.location='../Ventas/ExpositoresBlitz?eliminar='+id+'&id='+id_blitz;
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

					var hotel = $("#c_hotel").val();
					var expositor = $("#c_expositor").val()||"";
					var cargo = $("#c_cargo").val()||"";

				 if(hotel==0){
					error+="Capture el <b>Hotel</b> Por favor! <br>";cont_error++;
					$("#div_hotel").addClass("has-error");
				 }
				 else
				 {
					 if ($("#div_hotel").hasClass('has-error')){
						 $("#div_hotel").removeClass("has-error");
					 }
				 }

				 if(expositor==""){
						error+="Capture la <b>Expositor</b> Por favor! <br>";cont_error++;
						$("#div_expositor").addClass("has-error");
				 }
				 else{
						 if ($("#div_expositor").hasClass('has-error')){
							 $("#div_expositor").removeClass("has-error");
						 }
				 }


			   if(cargo==""){
						error+="Capture el <b>Cargo</b> Por favor! <br>";cont_error++;
						$("#div_cargo").addClass("has-error");
				 }
				 else
				 {
					 if ($("#div_cargo").hasClass('has-error')){
						 $("#div_cargo").removeClass("has-error");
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
							<span class='glyphicon glyphicon-align-left'></span>
								Expositores Blitz
						</h3>

					<?php	require_once('../../App/Mensajes/mensajes.php');	?>

					<form method='post' autocomplete="off" enctype="multipart/form-data">

						<div class="panel panel-default wow bounceInRight">

							<ol class="breadcrumb">
								<li><a href="./Blitz">Blitz</a></li>
								<li class="active"><a href="./ExpositoresBlitz?id=<?php echo $_GET['id']; ?>">Expositores de Blitz</a></li>
							</ol>
							<br />

							<div class="panel-heading">
								<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
								<span class='titulo_panel'>&nbsp;&nbsp;Agregar Expositor de Blitz
								<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
							</div>

							<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >

									<input type='hidden' name='c_id_blitz' value="<?php echo $_GET['id']; ?>" />

									<div class="col-md-6">
										<div id='div_hotel' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b>Hotel: </b></div>
												<select  class="form-control input-sm" name='c_hotel' id='c_hotel' >
													<option value='0'>--Seleccione--</option>
		 										<?php
		 											$bli=new Blitz;
		 											$lista_hoteles=$bli->listar_hoteles();
		 											for($i=0;$i<sizeof($lista_hoteles);$i++)
		 											{
		 												?>
		 												 <option value="<?php echo $lista_hoteles[$i]['id_hotel']; ?>"><?php echo $lista_hoteles[$i]['nombre']; ?></option>
		 												<?php
		 											}
		 										?>
		 									</select>
											</div>
										</div>
									</div>

									<div class="col-md-6">
										<div id='div_expositor' class="form-group input-sm">
											<div class="input-group">
											  <div class="input-group-addon"><b>Expositor: </b></div>
											  <input type="text" name='c_expositor' id='c_expositor' value='' class="form-control" placeholder="Expositor">
											  <!--<div class="input-group-addon"> </div>-->
											</div>
										</div>
									</div>

									<div class="col-md-6">
										<div id='div_cargo' class="form-group input-sm">
											<div class="input-group">
											  <div class="input-group-addon"><b>Cargo: </b></div>
											  <input type="text" name='c_cargo' id='c_cargo' value='' class="form-control" placeholder="Cargo">
											  <!--<div class="input-group-addon"> </div>-->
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
						$lista_resultados=$bli->listar_todos_expositores($_GET['id']);
						$total_registros=sizeof($lista_resultados);#cargar total de registros del bloque
						if($total_registros>0)
						{
							?>
								<div class="table-responsive ">
								<h4>Lista de Expositores</h4>
									<form method='post'>
										<table  id="mytable" class="table table-striped table-bordered table-list">
											<thead>
												<tr>
													<th>
														<input type="checkbox" id="checkall" />
														<label for="checkall"> </label>
													</th>
													<th>Id Blitz</th>
													<th>Hotel</th>
													<th>Expositor</th>
													<th>Cargo</th>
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
																<input name='check_seleccion[]' value='<?php echo $lista_resultados[$i]['id_expositor']; ?>' id="chek_<?php echo $i; ?>" type="checkbox" class="checkthis" />
																<label for="chek_<?php echo $i; ?>"> </label>
															</td>
															<td><?php echo $lista_resultados[$i]['id_blitz']; ?></td>
															<td><?php echo $lista_resultados[$i]['hotel']; ?></td>
															<td><?php echo $lista_resultados[$i]['expositor']; ?></td>
															<td><?php echo $lista_resultados[$i]['cargo']; ?></td>
															<td align="center">
																<a onClick="return validar_eliminar(<?php echo  $lista_resultados[$i]['id_expositor']; ?>,<?php echo $_GET['id'] ?>)" class="btn btn-danger btn-sm"><span class='glyphicon glyphicon-trash'></span></a>
															</td>
														</tr>
													 <?php
												 }
												 ?>
												 <!--Footer -->
													<tr style='background:#e0e0e0'>
													  <td><span class='glyphicon glyphicon-check'></span></td>
														<td colspan='5'>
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
