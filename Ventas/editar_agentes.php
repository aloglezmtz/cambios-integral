<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_agentes.inc.php';

	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],42)===false || !isset($_GET['id']) ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}


	// ---- Cumpleaños  ----
	if(!function_exists('agcum_normalizar_fecha')){
		
		function agcum_normalizar_fecha($f){
			$f=trim((string)$f);
			if($f===''){ return null; }
			$d=DateTime::createFromFormat('Y-m-d',$f);
			if(!$d || $d->format('Y-m-d')!==$f || $f>date('Y-m-d')){ return false; }
			return $f;
		}
	}
	if(!function_exists('agcum_guardar_por_id')){
		// Fecha vacia = (NULL)
		function agcum_guardar_por_id($id,$fecha_raw){
			try{
				$id=(int)$id; $fecha=agcum_normalizar_fecha($fecha_raw);
				if($id<=0 || $fecha===false){ return; }
				$st=mysqli_prepare(Conectar::con(),"UPDATE agentes SET fecha_nacimiento=? WHERE id_agente=?");
				if($st){ mysqli_stmt_bind_param($st,'si',$fecha,$id); mysqli_stmt_execute($st); mysqli_stmt_close($st); }
			}catch(\Throwable $e){ /* no interrumpir la edicion del agente */ }
		}
	}
	if(!function_exists('agcum_obtener_fecha')){
		function agcum_obtener_fecha($id){
			try{
				$id=(int)$id;
				$res=mysqli_query(Conectar::con(),"SELECT fecha_nacimiento FROM agentes WHERE id_agente={$id} LIMIT 1");
				$row=$res?mysqli_fetch_assoc($res):null;
				$f=$row['fecha_nacimiento']??'';
				return ($f && $f!='0000-00-00')?$f:'';
			}catch(\Throwable $e){ return ''; }
		}
	}


	if(isset($_POST['b_guardar'])){
		//Cumpleaños: guardar fecha
		agcum_guardar_por_id($_POST['c_id']??0,$_POST['c_fecha_nacimiento']??'');
		$age=new Agente;
		$age->modificar($_POST['c_id']);
		exit;
	}


	$id_modificar=strip_tags($_GET['id']);

	$age=new Agente;
	$registro=$age->obtener_registro($id_modificar);#obtener los datos del Usuario

	$param=$_GET['param']??"Todos";
	$bus=$_GET['bus']??"Todos";
	$pagina=$_GET['pagina']??0;

	$fecha_nacimiento_actual=agcum_obtener_fecha($id_modificar);
	$url_volver='../Ventas/Agentes?pagina='.urlencode($pagina).'&bus='.urlencode($bus).'&param='.urlencode($param);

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

					var nombre = $("#c_nombre").val();
					var correo = $("#c_correo").val();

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

				  	//Correo
					 if(correo==""){
						error+="Capture el <b>Correo</b> Por favor! <br>";cont_error++;
						if ($("#div_correo").hasClass('has-success')){$("#div_correo").removeClass("has-success");}
						$("#div_correo").addClass("has-error");
					 }
					 else{
						if ($("#div_correo").hasClass('has-error')){$("#div_correo").removeClass("has-error");}
						$("#div_correo").addClass("has-success");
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
								Editar Agente
						</h3>


					<?php	require_once('../../App/Mensajes/mensajes.php');	?>

					<form method='post' autocomplete="off" enctype="multipart/form-data">

						<div class="panel panel-default wow bounceInRight">

							<div class="panel-heading">
								<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
								<span class='titulo_panel'>&nbsp;&nbsp;Editar Agente
								<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
							</div>


							<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >

									<input type="hidden" class="form-control" name='c_id' value="<?php echo $registro[0]['id_agente']; ?>">


									<datalist id="list_agencias">
										<?php
											$age=new Agente;
											$lista_agencias=$age->listar_agencias();
											for($i=0;$i<sizeof($lista_agencias);$i++)
											{
												?>
												 <option value="<?php echo $lista_agencias[$i]['nombre']; ?>">
												<?php
											}

											$age=new Agente;
											$nombre_agencia=$age->obtener_nombre($registro[0]['id_agencia']);
										?>
									</datalist>
									<div class="col-md-6">
										<div id='div_agencia' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Agencia: </b></div>
											 	<input list="list_agencias" name='c_agencia' id='c_agencia' class="form-control" placeholder="Seleccione la Agencia" value="<?php echo $nombre_agencia; ?>">
												<!--<div class="input-group-addon"> </div>-->
											</div>
										</div>
									</div>


									<div class="col-md-6">
										<div id='div_nombre' class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Nombre: </b></div>
											  <input type="text" name='c_nombre' id='c_nombre'  value='<?php echo $registro[0]['nombre']; ?>' class="form-control" placeholder="Nombre de Agencia">
											  <!--<div class="input-group-addon"> </div>-->
											</div>
										</div>
									</div>


									<div class="col-md-6">
										<div id='div_correo' class="form-group">
											<div class="input-group">
												<div class="input-group-addon"><b> Correo: </b></div>
												<input type="text" name='c_correo' id='c_correo' class="form-control" value='<?php echo $registro[0]['correo']; ?>' placeholder="Correo Electronico">
												<!--<div class="input-group-addon"> </div>-->
											</div>
										</div>
									</div>


									<div class="col-md-6">
										<div id='div_fecha_nacimiento' class="form-group">
											<div class="input-group">
												<div class="input-group-addon"><b> Cumplea&ntilde;os: </b></div>
												<input type="date" name='c_fecha_nacimiento' id='c_fecha_nacimiento' max="<?php echo date('Y-m-d'); ?>" class="form-control" value='<?php echo htmlspecialchars($fecha_nacimiento_actual,ENT_QUOTES); ?>'>
											</div>
										</div>
									</div>

									<div class="col-md-6">
										<div id='div_password' class="form-group">
											<div class="input-group">
												<div class="input-group-addon"><b> Contraseña: </b></div>
												<input type="password" readonly='readonly' name='c_password' id='c_password' class="form-control" value='' placeholder="Password">
												<!--<div class="input-group-addon"> </div>-->
											</div>
										</div>
									</div>



									<div class="col-md-6">
										<div class="form-group">
											<div class="input-group">
											  <div class="input-group-addon"><b> Estatus: </b></div>
												<select name='c_estatus' class="form-control">
													<option <?php if($registro[0]['estatus']==1){echo "selected";} ?> value="1">Activo</option>
													<option <?php if($registro[0]['estatus']==0){echo "selected";} ?> value="0">Inactivo</option>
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
									<button onClick="window.location='<?php echo $url_volver; ?>'" type="button" class="btn btn-danger">Cancelar</button>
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
			  var _fu=document.querySelector("#file-uploader");
			  if(_fu) _fu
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