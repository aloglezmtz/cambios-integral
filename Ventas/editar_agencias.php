<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_agencias.inc.php';

	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],27)===false || !isset($_GET['id']) ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}

	if($_SESSION['identidad']==1)
	{
		ini_set('display_errors', 1);
		error_reporting(E_ALL);
	}

	if(isset($_POST['b_guardar'])){
		$age=new Agencia;
		$age->modificar((int)$_POST['c_id']);
		exit;
	}

	$id_modificar=strip_tags($_GET['id']);
	$age=new Agencia;
	$registro=$age->obtener_registro((int)$id_modificar);

	if(empty($registro)){
		echo "<script>alert('Agencia no encontrada'); window.location='../Ventas/Agencias';</script>";
		exit;
	}

	$param=$_GET['param']??"Todos";
	$bus=$_GET['bus']??"Todos";
	$pagina=$_GET['pagina']??0;

	$rol_usuario_sesion = (int)($_SESSION['rol'] ?? 0);
	$es_rol_autorizado_comision = ($rol_usuario_sesion === 207 || $rol_usuario_sesion === 179) ? 'true' : 'false';

?>
<!DOCTYPE html>
<html lang="es">

	<head>
		<?php require_once "../../App/metas.php"; ?>
		<link rel="stylesheet" href="<?php echo dominio; ?>/css/imagen_previa.css">

		<style>
			:root {
				--primary-color: #1e3a8a;
				--primary-hover: #1e40af;
				--accent-color: #3b82f6;
				--bg-light: #f8fafc;
				--card-border: #e2e8f0;
				--text-dark: #1e293b;
			}

			body {
				background-color: var(--bg-light);
				color: var(--text-dark);
				font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
			}

			.agencias-card {
				background: #ffffff;
				border-radius: 12px;
				border: 1px solid var(--card-border);
				box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
				margin-bottom: 24px;
			}

			.agencias-card-header {
				background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
				color: #ffffff;
				padding: 16px 20px;
				border-top-left-radius: 12px;
				border-top-right-radius: 12px;
				display: flex;
				align-items: center;
				justify-content: space-between;
			}

			.agencias-card-header h3 {
				margin: 0;
				font-size: 1.25rem;
				font-weight: 600;
				display: flex;
				align-items: center;
				gap: 10px;
			}

			.agencias-card-body {
				padding: 24px;
			}

			.section-subtitle {
				font-size: 0.95rem;
				font-weight: 700;
				color: #1e3a8a;
				border-bottom: 2px solid #e2e8f0;
				padding-bottom: 6px;
				margin-top: 15px;
				margin-bottom: 15px;
				display: flex;
				align-items: center;
				justify-content: space-between;
			}

			.role-notice {
				font-size: 0.75rem;
				font-weight: 600;
				padding: 3px 8px;
				border-radius: 4px;
				background-color: #fef3c7;
				color: #92400e;
				border: 1px solid #fde68a;
			}

			.form-group label {
				font-weight: 600;
				color: var(--text-dark);
				font-size: 0.85rem;
				margin-bottom: 6px;
			}

			.form-control {
				border-radius: 8px;
				border: 1px solid #cbd5e1;
				padding: 8px 12px;
				box-shadow: none;
			}

			.form-control:focus {
				border-color: var(--accent-color);
				box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
			}
		</style>

		<script>
			var ES_ROL_AUTORIZADO_COMISION = <?php echo $es_rol_autorizado_comision; ?>;

			function validar_formulario()
			{
				var error="";
				var cont_error=0;

				var nombre = $("#c_nombre").val();
				var telefono = $("#c_telefono").val();
				var rfc = $("#c_rfc").val();
				var com_nac = $("#c_com_nac").val();
				var oficina = $("#c_oficina").val();
				var correo = $("#c_correo").val();

				 if(nombre==""){
					error+="Capture el <b>Nombre</b> Por favor! <br>";cont_error++;
					$("#div_nombre").addClass("has-error");
				 } else { $("#div_nombre").removeClass("has-error"); }

				 if(telefono==""){
					error+="Capture el <b>Teléfono</b> Por favor! <br>";cont_error++;
					$("#div_telefono").addClass("has-error");
				 } else { $("#div_telefono").removeClass("has-error"); }

				 if(rfc==""){
					error+="Capture el <b>RFC</b> Por favor! <br>";cont_error++;
					$("#div_rfc").addClass("has-error");
				 } else { $("#div_rfc").removeClass("has-error"); }

				 if(correo==""){
					error+="Capture el <b>Correo</b> Por favor! <br>";cont_error++;
					$("#div_correo").addClass("has-error");
				 } else { $("#div_correo").removeClass("has-error"); }

				 if(com_nac==""){
					error+="Capture la <b>Comisión Nacional</b> Por favor! <br>";cont_error++;
					$("#div_com_nac").addClass("has-error");
				 } else { $("#div_com_nac").removeClass("has-error"); }

				var oficinas=$("#list_oficinas").find("option[value='"+oficina+"']");
				 if(oficinas !=null && oficinas.length>0){
					  $("#div_oficinas").removeClass("has-error");
				 } else {
					error+="El valor no existe dentro de la lista de <b>Oficinas</b><br>";
					cont_error++;
					$("#div_oficinas").addClass("has-error");
				 }

				// ==========================================
				// VALIDACIÓN DE RESTRICCIÓN DE COMISIONES > 18%
				// Solo los roles 207 y 179 pueden ingresar comisiones > 18%
				// ==========================================
				if (!ES_ROL_AUTORIZADO_COMISION) {
					var camposComisionRevisar = [
						{ id: "#c_com_td", nombre: "Comisión Tarjeta de Débito (Nacional)" },
						{ id: "#c_com_inter", nombre: "Comisión Internacional" },
						{ id: "#c_com_td_internacional", nombre: "Comisión Tarjeta de Débito (Inter)" },
						{ id: "#c_com_tc", nombre: "Comisión Tarjeta de Crédito (Nacional)" },
						{ id: "#c_com_tc_internacional", nombre: "Comisión Tarjeta de Crédito (Inter)" }
					];

					for (var i = 0; i < camposComisionRevisar.length; i++) {
						var item = camposComisionRevisar[i];
						var valStr = $(item.id).val();
						if (valStr !== undefined && valStr !== "") {
							var valFloat = parseFloat(valStr);
							if (!isNaN(valFloat) && valFloat > 18.0) {
								error += "La <b>" + item.nombre + "</b> no puede ser mayor al 18% para su usuario (ingresó " + valFloat + "%). Solo roles 207 y 179 tienen permiso.<br>";
								cont_error++;
								$(item.id).parent().addClass("has-error");
							} else {
								$(item.id).parent().removeClass("has-error");
							}
						}
					}
				}

				if(cont_error>0){
					$("#Msg_Error").html(error);
					$('#errorForm').modal('show');
					return false;
				}
				return true;
			}
		</script>

	</head>

	<body>

		<?php require_once("../../App/Elementos/nav-modulos.php"); ?>

		<div class="container-fluid" style="padding: 20px 30px;">
			<div class="row">
				<div class="col-md-10 col-md-offset-1">

					<div class="agencias-card">
						<div class="agencias-card-header">
							<h3>
								<span class="glyphicon glyphicon-pencil"></span>
								Editar Información de Agencia #<?php echo htmlspecialchars($registro[0]['id_agencia']); ?> - <?php echo htmlspecialchars($registro[0]['nombre']); ?>
							</h3>
							<a href="../Ventas/Agencias?pagina=<?php echo $pagina;?>&bus=<?php echo $bus;?>&param=<?php echo $param;?>" class="btn btn-default btn-sm" style="border-radius:6px;">
								<span class="glyphicon glyphicon-arrow-left"></span> Volver
							</a>
						</div>

						<div class="agencias-card-body">
							<?php require_once('../../App/Mensajes/mensajes.php'); ?>

							<form method="post" autocomplete="off" enctype="multipart/form-data">
								<input type="hidden" name="c_id" value="<?php echo htmlspecialchars($registro[0]['id_agencia']); ?>">

								<?php
								$foto=$age->obtener_imagen((int)$registro[0]['id_agencia']);
								if($foto!=""){ $foto="../".$foto; }
								else{ $foto='../img/picture.png'; }
								?>

								<!-- SECCIÓN 1: DATOS PRINCIPALES -->
								<div class="section-subtitle">
									<span>1. Datos Principales de la Agencia</span>
								</div>

								<div class="row">
									<div class="col-md-3 text-center">
										<div class="form-group">
											<label for="c_imagen">Logo de Agencia</label>
											<div class="card profile" style="margin: 0 auto;">
												<div class="avatar">
													<input type="file" name="c_imagen" id="file-uploader"/>
													<div class="img" style="background-image:url('<?php echo $foto; ?>')"></div>
													<label for="file-uploader" class="avatar-selector">
													  <i class="fa fa-camera"></i>
													</label>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-9">
										<div class="row">
											<div class="col-md-6">
												<div id="div_nombre" class="form-group">
													<label for="c_nombre">Nombre de la Agencia *</label>
													<input type="text" name="c_nombre" id="c_nombre" value="<?php echo htmlspecialchars($registro[0]['nombre']); ?>" class="form-control" placeholder="Nombre de Agencia">
												</div>
											</div>

											<div class="col-md-6">
												<div id="div_representante" class="form-group">
													<label for="c_representante">Representante Legal</label>
													<input type="text" name="c_representante" id="c_representante" value="<?php echo htmlspecialchars($registro[0]['representante_legal']); ?>" class="form-control" placeholder="Representante Legal">
												</div>
											</div>

											<?php
												$age_inst=new Agencia;
												$ofice=$age_inst->obtener_oficina((int)$registro[0]['id_oficina']);
												$monto_ventas = $age_inst->obtener_monto_agencia_2025((int)$registro[0]['id_agencia']);
												$monto_ventas_26 = $age_inst->obtener_monto_agencia_2026((int)$registro[0]['id_agencia']);
											?>

											<datalist id="list_oficinas">
												<?php
													$lista_oficinas=$age_inst->listar_oficinas();
													for($i=0;$i<sizeof($lista_oficinas);$i++):
												?>
													<option value="<?php echo htmlspecialchars($lista_oficinas[$i]['siglas']); ?>"><?php echo htmlspecialchars($lista_oficinas[$i]['nombre_oficina']); ?></option>
												<?php endfor; ?>
											</datalist>

											<div class="col-md-6">
												<div id="div_oficinas" class="form-group">
													<label for="c_oficina">Oficina Asignada *</label>
													<input type="text" list="list_oficinas" name="c_oficina" id="c_oficina" value="<?php echo htmlspecialchars($ofice); ?>" class="form-control" placeholder="Oficina">
												</div>
											</div>

											<div class="col-md-6">
												<div id="div_telefono" class="form-group">
													<label for="c_telefono">Teléfono *</label>
													<input type="text" name="c_telefono" id="c_telefono" value="<?php echo htmlspecialchars($registro[0]['telefono']); ?>" class="form-control" placeholder="Teléfono">
												</div>
											</div>

											<div class="col-md-6">
												<div id="div_rfc" class="form-group">
													<label for="c_rfc">RFC *</label>
													<input type="text" name="c_rfc" id="c_rfc" value="<?php echo htmlspecialchars($registro[0]['rfc']); ?>" class="form-control" placeholder="RFC">
												</div>
											</div>

											<div class="col-md-6">
												<div id="div_valoracion" class="form-group">
													<label for="c_valoracion">Valoración</label>
													<select class="form-control" name="c_valoracion" id="c_valoracion">
														<option <?php if($registro[0]['valoracion']=='Vip'){echo "selected";} ?> value="Vip">Vip</option>
														<option <?php if($registro[0]['valoracion']=='Revisada'){echo "selected";} ?> value="Revisada">Revisada</option>
														<option <?php if($registro[0]['valoracion']=='Dudosa'){echo "selected";} ?> value="Dudosa">Dudosa</option>
														<option <?php if($registro[0]['valoracion']=='Fraudulenta'){echo "selected";} ?> value="Fraudulenta">Fraudulenta</option>
													</select>
												</div>
											</div>
										</div>
									</div>
								</div>

								<!-- RESUMEN DE VENTAS DE LA AGENCIA -->
								<div class="row" style="margin-top:10px;">
									<div class="col-md-6">
										<div class="form-group">
											<label>Venta Total 2025</label>
											<input type="text" value="$<?php echo number_format((float)$monto_ventas,2); ?>" class="form-control" style="background:#f1f5f9; font-weight:700; color:#0f766e;" readonly>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Venta Total 2026</label>
											<input type="text" value="$<?php echo number_format((float)$monto_ventas_26,2); ?>" class="form-control" style="background:#f1f5f9; font-weight:700; color:#1e3a8a;" readonly>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-md-3">
										<div id="div_latitud" class="form-group">
											<label for="c_latitud">Latitud (GPS)</label>
											<input type="text" name="c_latitud" id="c_latitud" value="<?php echo htmlspecialchars($registro[0]['latitud']); ?>" class="form-control">
										</div>
									</div>

									<div class="col-md-3">
										<div id="div_longitud" class="form-group">
											<label for="c_longitud">Longitud (GPS)</label>
											<input type="text" name="c_longitud" id="c_longitud" value="<?php echo htmlspecialchars($registro[0]['longitud']); ?>" class="form-control">
										</div>
									</div>

									<div class="col-md-3">
										<div id="div_correo" class="form-group">
											<label for="c_correo">Correo Electrónico *</label>
											<input type="email" name="c_correo" id="c_correo" value="<?php echo htmlspecialchars($registro[0]['correo']); ?>" class="form-control">
										</div>
									</div>

									<div class="col-md-3">
										<div class="form-group">
											<label for="c_estatus">Estatus</label>
											<select name="c_estatus" class="form-control">
												<option <?php if($registro[0]['estatus']=="1"){echo "selected";} ?> value="1">Activo</option>
												<option <?php if($registro[0]['estatus']=="0"){echo "selected";} ?> value="0">Inactivo</option>
											</select>
										</div>
									</div>
								</div>

								<!-- SECCIÓN 2: ESQUEMA DE COMISIONES -->
								<div class="section-subtitle">
									<span>2. Esquema de Comisiones (%)</span>
									<?php if (!$es_rol_autorizado_comision): ?>
										<span class="role-notice" title="MÁXIMO 18% para roles regulares. Roles 207 y 179 sin límite.">
											<span class="glyphicon glyphicon-lock"></span> Límite Máximo: 18.0%
										</span>
									<?php else: ?>
										<span class="role-notice" style="background:#dcfce7; color:#15803d; border-color:#bbf7d0;">
											<span class="glyphicon glyphicon-star"></span> Permiso de Comisión Especial Activo
										</span>
									<?php endif; ?>
								</div>

								<div class="row">
									<div class="col-md-6">
										<div id="div_com_nac" class="form-group">
											<label for="c_com_nac" style="color:#b91c1c;">Comisión Nacional Base (%) *</label>
											<input type="number" step="0.01" min="0" name="c_com_nac" id="c_com_nac" value="<?php echo htmlspecialchars($registro[0]['com_nacional']); ?>" class="form-control">
										</div>
									</div>

									<div class="col-md-6">
										<div id="div_com_inter" class="form-group">
											<label for="c_com_inter" style="color:#1d4ed8;">Comisión Internacional Base (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_inter" id="c_com_inter" value="<?php echo htmlspecialchars($registro[0]['com_internacional']); ?>" class="form-control">
										</div>
									</div>

									<div class="col-md-6" style="display:none;">
										<div id="div_com_td" class="form-group">
											<label for="c_com_td" style="color:#b91c1c;">Comisión Tarjeta de Débito (Nacional) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_td" id="c_com_td" value="<?php echo htmlspecialchars($registro[0]['com_td']); ?>" class="form-control">
										</div>
									</div>

									<div class="col-md-6" style="display:none;">
										<div id="div_com_td_internacional" class="form-group">
											<label for="c_com_td_internacional" style="color:#1d4ed8;">Comisión Tarjeta de Débito (Inter) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_td_internacional" id="c_com_td_internacional" value="<?php echo htmlspecialchars($registro[0]['com_td_internacional']); ?>" class="form-control">
										</div>
									</div>

									<div class="col-md-6" style="display:none;">
										<div id="div_com_tc" class="form-group">
											<label for="c_com_tc" style="color:#b91c1c;">Comisión Tarjeta de Crédito (Nacional) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_tc" id="c_com_tc" value="<?php echo htmlspecialchars($registro[0]['com_tc']); ?>" class="form-control">
										</div>
									</div>

									<div class="col-md-6" style="display:none;">
										<div id="div_com_tc_internacional" class="form-group">
											<label for="c_com_tc_internacional" style="color:#1d4ed8;">Comisión Tarjeta de Crédito (Inter) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_tc_internacional" id="c_com_tc_internacional" value="<?php echo htmlspecialchars($registro[0]['com_tc_internacional']); ?>" class="form-control">
										</div>
									</div>
								</div>

								<!-- Comisiones a Meses sin Intereses -->
								<div style="margin-top:10px; margin-bottom:10px; font-weight:700; color:#475569; font-size:0.85rem; display:none;">
									Comisiones Diferidas (Meses sin Intereses)
								</div>
								<div class="row" style="display:none;">
									<div class="col-md-3">
										<div class="form-group">
											<label for="c_com_3">3 Meses (Nac.) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_3" id="c_com_3" value="<?php echo htmlspecialchars($registro[0]['com_3']); ?>" class="form-control">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<label for="c_com_3_internacional">3 Meses (Inter.) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_3_internacional" id="c_com_3_internacional" value="<?php echo htmlspecialchars($registro[0]['com_3_internacional']); ?>" class="form-control">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<label for="c_com_6">6 Meses (Nac.) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_6" id="c_com_6" value="<?php echo htmlspecialchars($registro[0]['com_6']); ?>" class="form-control">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<label for="c_com_6_internacional">6 Meses (Inter.) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_6_internacional" id="c_com_6_internacional" value="<?php echo htmlspecialchars($registro[0]['com_6_internacional']); ?>" class="form-control">
										</div>
									</div>
								</div>

								<div class="row" style="display:none;">
									<div class="col-md-3">
										<div class="form-group">
											<label for="c_com_9">9 Meses (Nac.) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_9" id="c_com_9" value="<?php echo htmlspecialchars($registro[0]['com_9']); ?>" class="form-control">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<label for="c_com_9_internacional">9 Meses (Inter.) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_9_internacional" id="c_com_9_internacional" value="<?php echo htmlspecialchars($registro[0]['com_9_internacional']); ?>" class="form-control">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<label for="c_com_12">12 Meses (Nac.) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_12" id="c_com_12" value="<?php echo htmlspecialchars($registro[0]['com_12']); ?>" class="form-control">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<label for="c_com_12_internacional">12 Meses (Inter.) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_12_internacional" id="c_com_12_internacional" value="<?php echo htmlspecialchars($registro[0]['com_12_internacional']); ?>" class="form-control">
										</div>
									</div>
								</div>

								<div class="row" style="margin-top:5px;">
									<div class="col-md-6">
										<div class="form-group">
											<label for="c_com_grupal">Comisión Grupal (Nacional) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_grupal" id="c_com_grupal" value="<?php echo htmlspecialchars($registro[0]['com_grupos']); ?>" class="form-control">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="c_com_grupal_internacional">Comisión Grupal (Internacional) (%)</label>
											<input type="number" step="0.01" min="0" name="c_com_grupal_internacional" id="c_com_grupal_internacional" value="<?php echo htmlspecialchars($registro[0]['com_grupos_internacional']); ?>" class="form-control">
										</div>
									</div>
								</div>

								<!-- SECCIÓN 3: DATOS DE CRÉDITO Y DIRECCIÓN -->
								<div class="section-subtitle">
									<span>3. Datos de Pago, Crédito y Dirección</span>
								</div>

								<div class="row">
									<div class="col-md-4">
										<div id="div_convenio" class="form-group">
											<label for="c_convenio">Convenio de Agencia</label>
											<input type="text" name="c_convenio" id="c_convenio" value="<?php echo htmlspecialchars($registro[0]['convenio']); ?>" class="form-control">
										</div>
									</div>

									<div class="col-md-4">
										<div id="div_referencia" class="form-group">
											<label for="c_referencia">Referencia Bancaria</label>
											<input type="text" name="c_referencia" id="c_referencia" value="<?php echo htmlspecialchars($registro[0]['referencia']); ?>" class="form-control">
										</div>
									</div>

									<div class="col-md-4">
										<div class="form-group" style="margin-top:22px;">
											<label style="cursor:pointer; user-select:none;">
												<input class="checkthis" name="c_tiene_credito" id="c_tiene_credito" type="checkbox" <?php if(($registro[0]['tiene_credito']??0)==1) echo "checked"; ?>>
												¿Tiene Crédito Habilitado?
											</label>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-md-6">
										<div id="div_credito" class="form-group">
											<label for="c_limite_credito">Límite de Crédito ($)</label>
											<input type="number" step="0.01" min="0" name="c_limite_credito" id="c_limite_credito" value="<?php echo htmlspecialchars($registro[0]['limite_credito']); ?>" class="form-control">
										</div>
									</div>

									<div class="col-md-6">
										<div id="div_dia_pago" class="form-group">
											<label for="c_dia_pago">Día de Corte de Crédito</label>
											<?php $dia_actual = $registro[0]['dia_corte_credito'] ?? $registro[0]['dia_corte'] ?? ''; ?>
											<select name="c_dia_pago" id="c_dia_pago" class="form-control">
												<option <?php if($dia_actual=='Lunes'){echo "selected";} ?> value="Lunes">Lunes</option>
												<option <?php if($dia_actual=='Martes'){echo "selected";} ?> value="Martes">Martes</option>
												<option <?php if($dia_actual=='Miercoles'){echo "selected";} ?> value="Miercoles">Miércoles</option>
												<option <?php if($dia_actual=='Jueves'){echo "selected";} ?> value="Jueves">Jueves</option>
												<option <?php if($dia_actual=='Viernes'){echo "selected";} ?> value="Viernes">Viernes</option>
												<option <?php if($dia_actual=='Sabado'){echo "selected";} ?> value="Sabado">Sábado</option>
												<option <?php if($dia_actual=='Domingo'){echo "selected";} ?> value="Domingo">Domingo</option>
											</select>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-md-4">
										<div id="div_direccion" class="form-group">
											<label for="c_direccion">Dirección Física</label>
											<textarea name="c_direccion" id="c_direccion" class="form-control" rows="2"><?php echo htmlspecialchars($registro[0]['direccion']); ?></textarea>
										</div>
									</div>

									<div class="col-md-4">
										<div id="div_observaciones" class="form-group">
											<label for="c_observaciones">Observaciones Internas</label>
											<textarea name="c_observaciones" id="c_observaciones" class="form-control" rows="2"><?php echo htmlspecialchars($registro[0]['observaciones']); ?></textarea>
										</div>
									</div>

									<div class="col-md-4">
										<div id="div_rutas" class="form-group">
											<label for="c_rutas">Rutas / Zonas de Trabajo</label>
											<textarea name="c_rutas" id="c_rutas" class="form-control" rows="2"><?php echo htmlspecialchars($registro[0]['rutas']??''); ?></textarea>
										</div>
									</div>
								</div>

								<div class="text-right" style="margin-top:20px; border-top:1px solid #e2e8f0; padding-top:15px;">
									<button type="submit" name="b_guardar" onclick="return validar_formulario()" class="btn btn-primary" style="font-weight:600; border-radius:6px; padding:7px 20px;">
										<span class="glyphicon glyphicon-floppy-disk"></span> Aplicar Cambios
									</button>
									<a href="../Ventas/Agencias?pagina=<?php echo $pagina;?>&bus=<?php echo $bus;?>&param=<?php echo $param;?>" class="btn btn-default" style="border-radius:6px; margin-left:8px;">Cancelar</a>
								</div>

							</form>
						</div>
					</div>

				</div>
			</div>
		</div>

		<?php require_once "../../App/scripts.php"; ?>
		<script>
			document.querySelector("#file-uploader")?.addEventListener("change", function(ev) {
				let files = ev.target.files;
				if(files && files[0]){
					let imageURL = URL.createObjectURL(files[0]);
					document.querySelector(".profile .img").style.backgroundImage = "url('" + imageURL + "')";
				}
			});
		</script>
		<?php require_once '../../gadget_scripts_modulos.php'; ?>
	</body>
</html>
