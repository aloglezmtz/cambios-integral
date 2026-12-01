<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_contratos_wl.inc.php';

	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],97)===false || !isset($_GET['id']) ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}


	if(isset($_POST['b_guardar'])){
		$age=new Contrato;
		$age->modificar($_POST['c_id']);
		exit;
	}


	$id_modificar=strip_tags($_GET['id']);
	$age=new Contrato;
	$registro=$age->obtener_registro($id_modificar);#obtener los datos del Usuario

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

				<div class='col-md-3'></div>

				<div class='col-md-9'>

					<h3 class='animated pulse infinite'>
						<span class='glyphicon glyphicon-align-left'></span>
							Editar Contratos de White Label
					</h3>


				<?php	require_once('../../App/Mensajes/mensajes.php');	?>

				<form method='post' autocomplete="off" enctype="multipart/form-data">

					<div class="panel panel-default wow bounceInRight">

						<div class="panel-heading">
							<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
							<span class='titulo_panel'>&nbsp;&nbsp;Editar Contratos de White Label
							<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						</div>


						<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >

								<input type="hidden" class="form-control" name='c_id' value="<?php echo $registro[0]['id_contratacion']; ?>">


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

										$nombre_agencia="";
										if(isset($_GET['id']))
										{
											$cont=new Contrato;
											$nombre_agencia= $cont->obtener_nombre((int)$registro[0]['id_agencia']);
										}
									?>
								</datalist>
								<div class="col-md-6">
									<div id='div_agencia' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Agencia: </b></div>
										 	<input list="list_agencias" name='c_agencia' id='c_agencia' value='<?php echo $nombre_agencia; ?>'  class="form-control" placeholder="Seleccione la Agencia" >
											<!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_costo' class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b> Costo: </b></div>
										  <input type="text" name='c_costo' id='c_costo' class="form-control" value='<?php echo $registro[0]['costo']; ?>' placeholder="">
										  <!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>


								<div class="col-md-6">
									<div id='div_fecha_contratacion' class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b> Fecha de Contratacion: </b></div>
											<input type="date" name='c_fecha_contratacion' id='c_fecha_contratacion' value='<?php echo $registro[0]['fecha_inicio_contrato']; ?>' class="form-control"  >
											<!--<div class="input-group-addon"> </div>-->
										</div>
									</div>
								</div>

								<div class="col-md-6">
									<div id='div_fdominio' class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b> Dominio Web: </b></div>
											<input type="text" name='c_dominio' id='c_dominio'value=' <?php echo $registro[0]['dominio']; ?>' placeholder='' class="form-control"  >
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

						</div><!--fin de body del Panel -->
						<div class="panel-footer text-right">
							<!-- Divicion de Botones de Accion -->
								<!-- Guardar -->
								<button type="submit" onclick='return validar_formulario()' name='b_guardar' class="btn btn-default">Aplicar Cambios</button>
								<!-- Cancelar -->
								<button onClick="window.location='../Ventas/WLcontratos'" type="button" class="btn btn-danger">Cancelar</button>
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
