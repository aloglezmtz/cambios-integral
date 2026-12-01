<?php
require_once "../../App/Configuracion/config.php";
require_once '../../Core/Ventas/class_agencias.inc.php';

Conectar::Seguridad_Modular();
if (Helper::buscar_valor_en_array($_SESSION['mis_privilegios'], 27) === false) {
	echo "<script>javascript:history.back(1)</script>";
	exit;
}

if($_SESSION['identidad']==1)
{
	ini_set('display_errors', 1);
	error_reporting(E_ALL);
}

$pagina = $_GET['pagina'] ?? '0';
$buscar = $_GET['bus'] ?? 'Nada';
$parametro = $_GET['param'] ?? "Todos";
$num_reg_x_pag = 20;

if (isset($_POST['b_guardar'])) {
	$age = new Agencia;
	$age->guardar((int)$pagina, $buscar, $parametro);
	exit;
}

$eliminar = $_GET['eliminar'] ?? null;
if ($eliminar) {
	$age = new Agencia;
	$age->eliminar((int)$eliminar);
}

if (isset($_POST['b_buscar'])) {
	$bus = $_POST['c_buscar_opcion'];
	if ($bus == "Todos") {
		$param = $_POST['c_buscar_nombre'];
	} else if ($bus == "Nombre") {
		$param = $_POST['c_buscar_nombre'];
	} else if ($bus == "Oficina") {
		$param = $_POST['c_buscar_oficina'];
	} else if ($bus == "Correo") {
		$param = $_POST['c_buscar_correo'];
	} else if ($bus == "Telefono") {
		$param = $_POST['c_buscar_telefono'];
	} else if ($bus == "Representante") {
		$param = $_POST['c_buscar_representante'];
	} else if ($bus == "Estatus") {
		$param = $_POST['c_buscar_estatus'];
	}
	echo "<script>window.location='../Ventas/Agencias?pagina=0&bus={$bus}&param={$param}'</script>";
	exit;
}

if (isset($_POST['b_seleccion_inactivar'])) {
	$age = new Agencia;
	$age->inactivar();
}

if (isset($_POST['b_seleccion_activar'])) {
	$age = new Agencia;
	$age->activar();
}

if (isset($_POST['b_seleccion_eliminar'])) {
	$age = new Agencia;
	$age->eliminar_selecciones();
}

if (isset($_POST['guardar_negociador'])) {
	$idAgencia        = (int) $_POST['id_agencia'];
	$idNegociador     = (int) $_POST['id_negociador'];
	$fechaNegociacion = $_POST['fecha_negociacion'];

	if ($idAgencia > 0 && $idNegociador > 0 && $fechaNegociacion != '') {
		$ag = new Agencia();
		$ok = $ag->asignar_negociador($idAgencia, $idNegociador, $fechaNegociacion);
		if ($ok) {
			header("Location: " . $_SERVER['REQUEST_URI']);
			exit;
		}
	}
}

if (isset($_POST['quitar_negiciador'])) {
	$ag = new Agencia();
	$ag->quitar_negociador((int)$_POST['id_agencia']);
}

if (isset($_POST['guardar_capturo'])) {
	$idAgencia    = (int) $_POST['id_agencia_capturo'];
	$idUsuario    = (int) $_POST['id_usuario_capturo'];

	if ($idAgencia > 0 && $idUsuario > 0) {
		$ag = new Agencia();
		$ok = $ag->asignar_usuario_capturo($idAgencia, $idUsuario);
		if ($ok) {
			header("Location: " . $_SERVER['REQUEST_URI']);
			exit;
		}
	}
}

$rol_usuario_sesion = (int)($_SESSION['rol'] ?? 0);
$es_rol_autorizado_comision = ($rol_usuario_sesion === 207 || $rol_usuario_sesion === 179) ? 'true' : 'false';

?>
<!DOCTYPE html>
<html lang="es">

<head>
	<?php require_once "../../App/metas.php"; ?>
	<link rel="stylesheet" href="<?php echo dominio; ?>/css/imagen_previa.css">

	<!-- Estilos Modernizados Módulo de Agencias -->
	<style>
		:root {
			--primary-color: #1e3a8a;
			--primary-hover: #1e40af;
			--accent-color: #3b82f6;
			--bg-light: #f8fafc;
			--card-border: #e2e8f0;
			--text-dark: #1e293b;
			--text-muted: #64748b;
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
			background: linear-gradient(135deg, #f8f8f8ff 0%, #cbcccfff 100%); 
			color:#000;
			padding: 16px 20px;
			border-top-left-radius: 12px;
			border-top-right-radius: 12px;
			display: flex;
			align-items: center;
			justify-content: space-between;
		}

		.agencias-card-header h3, .agencias-card-header h4 {
			margin: 0;
			font-size: 1.15rem;
			font-weight: 600;
			display: flex;
			align-items: center;
			gap: 10px;
		}

		.agencias-card-body {
			padding: 20px;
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
			height: auto;
			box-shadow: none;
		}

		.form-control:focus {
			border-color: var(--accent-color);
			box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
		}

		.input-group-addon {
			border-top-left-radius: 8px;
			border-bottom-left-radius: 8px;
			background: #f1f5f9;
			border-color: #cbd5e1;
			color: #334155;
		}

		/* Explicit styling for table selection checkboxes */
		input[type="checkbox"]#checkall,
		input[type="checkbox"].checkthis {
			appearance: checkbox !important;
			-webkit-appearance: checkbox !important;
			width: 17px !important;
			height: 17px !important;
			margin: 0 auto !important;
			cursor: pointer !important;
			accent-color: #2563eb !important;
			display: inline-block !important;
			opacity: 1 !important;
			position: static !important;
			visibility: visible !important;
			vertical-align: middle !important;
		}

		/* Modern Table */
		.table-modern {
			width: 100%;
			border-collapse: separate;
			border-spacing: 0;
			border-radius: 10px;
			overflow: hidden;
			border: 1px solid var(--card-border);
		}

		.table-modern thead th {
			background: #0f172a;
			color: #f8fafc;
			font-weight: 600;
			text-transform: uppercase;
			font-size: 0.75rem;
			letter-spacing: 0.5px;
			padding: 12px 14px;
			border-bottom: 2px solid #334155;
			vertical-align: middle;
		}

		.table-modern tbody tr {
			transition: background-color 0.15s ease;
		}

		.table-modern tbody tr:nth-child(even) {
			background-color: #f8fafc;
		}

		.table-modern tbody tr:hover {
			background-color: #f1f5f9;
		}

		.table-modern tbody td {
			padding: 12px 14px;
			vertical-align: middle;
			border-bottom: 1px solid #e2e8f0;
			font-size: 0.85rem;
			color: #334155;
		}

		.status-badge {
			display: inline-flex;
			align-items: center;
			padding: 4px 10px;
			border-radius: 9999px;
			font-size: 0.75rem;
			font-weight: 600;
		}

		.status-active { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
		.status-inactive { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

		.val-vip { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; font-weight:700; padding:2px 6px; border-radius:4px; font-size:0.75rem; }
		.val-revisada { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-weight:700; padding:2px 6px; border-radius:4px; font-size:0.75rem; }
		.val-dudosa { background: #ffedd5; color: #c2410c; border: 1px solid #fed7aa; font-weight:700; padding:2px 6px; border-radius:4px; font-size:0.75rem; }
		.val-fraudulenta { background: #ffe4e6; color: #be123c; border: 1px solid #fecdd3; font-weight:700; padding:2px 6px; border-radius:4px; font-size:0.75rem; }

		.pagination > li > a, .pagination > li > span {
			border-radius: 6px !important;
			margin: 0 2px;
			color: var(--primary-color);
			border: 1px solid #cbd5e1;
		}

		.pagination > .active > a {
			background-color: var(--primary-color) !important;
			border-color: var(--primary-color) !important;
		}
	</style>

	<script>
		var ES_ROL_AUTORIZADO_COMISION = <?php echo $es_rol_autorizado_comision; ?>;

		function filtro_busqueda() {
			var opcion = $('#c_buscar_opcion').val();
			$("#div_nombre_buscar, #div_estatus_buscar, #div_oficina_buscar, #div_correo_buscar, #div_representante_buscar, #div_telefono_buscar").hide();
			
			if (opcion == "Estatus") $("#div_estatus_buscar").show("fast");
			else if (opcion == "Nombre") $("#div_nombre_buscar").show("fast");
			else if (opcion == "Oficina") $("#div_oficina_buscar").show("fast");
			else if (opcion == "Correo") $("#div_correo_buscar").show("fast");
			else if (opcion == "Telefono") $("#div_telefono_buscar").show("fast");
			else if (opcion == "Representante") $("#div_representante_buscar").show("fast");
		}

		function validar_eliminar(id) {
			var r = confirm("¿Seguro que deseas eliminar el registro de Agencia #" + id + "?");
			if (r == true) {
				window.location = '../Ventas/Agencias?eliminar=' + id + '&pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>';
			} else {
				return false;
			}
		}

		function validar_eliminar_seleccion() {
			return confirm("¿Seguro que deseas eliminar los registros seleccionados?");
		}

		function validar_formulario() {
			var error = "";
			var cont_error = 0;

			var nombre = $("#c_nombre").val();
			var telefono = $("#c_telefono").val();
			var rfc = $("#c_rfc").val();
			var com_nac = $("#c_com_nac").val();
			var oficina = $("#c_oficina").val();
			var correo = $("#c_correo").val();

			if (nombre == "") {
				error += "Capture el <b>Nombre</b> Por favor! <br>"; cont_error++;
				$("#div_nombre").addClass("has-error");
			} else { $("#div_nombre").removeClass("has-error"); }

			if (telefono == "") {
				error += "Capture el <b>Teléfono</b> Por favor! <br>"; cont_error++;
				$("#div_telefono").addClass("has-error");
			} else { $("#div_telefono").removeClass("has-error"); }

			if (rfc == "") {
				error += "Capture el <b>RFC</b> Por favor! <br>"; cont_error++;
				$("#div_rfc").addClass("has-error");
			} else { $("#div_rfc").removeClass("has-error"); }

			if (correo == "") {
				error += "Capture el <b>Correo</b> Por favor! <br>"; cont_error++;
				$("#div_correo").addClass("has-error");
			} else { $("#div_correo").removeClass("has-error"); }

			if (com_nac == "") {
				error += "Capture la <b>Comisión Nacional</b> Por favor! <br>"; cont_error++;
				$("#div_com_nac").addClass("has-error");
			} else { $("#div_com_nac").removeClass("has-error"); }

			// Validar lista de Oficinas
			var oficinas = $("#list_oficinas").find("option[value='" + oficina + "']");
			if (oficinas != null && oficinas.length > 0) {
				$("#div_oficinas").removeClass("has-error");
			} else {
				error += "El valor no existe dentro de la lista de <b>Oficinas</b><br>";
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

			if (cont_error > 0) {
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
			<div class="col-md-12">
				
				<!-- Header Módulo -->
				<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
					<div>
						<h2 style="font-weight:700; color:#0f172a; margin:0; font-size:1.6rem;">
							<span class="glyphicon glyphicon-briefcase" style="color:var(--primary-color); margin-right:8px;"></span>
							Catálogo de Agencias de Viajes
						</h2>
						<p class="text-muted" style="margin:4px 0 0 0; font-size:0.9rem;">Gestión de información de agencias, esquemas de comisiones, negociadores y datos de crédito.</p>
					</div>
				</div>

				<?php require_once('../../App/Mensajes/mensajes.php'); ?>

				<!-- BÚSQUEDA Y REGISTRO -->
				<div class="row">
					<!-- Filtros de búsqueda (Izquierda) -->
					<div class="col-md-3">
						<form method="post" autocomplete="off">
							<div class="agencias-card">
								<div class="agencias-card-header" style="background: linear-gradient(135deg, #f8f8f8ff 0%, #cbcccfff 100%); color:#000;">
									<h4>
										<span class="glyphicon glyphicon-search"></span>
										Filtros de Búsqueda
									</h4>
								</div>
								<div class="agencias-card-body">
									<div class="form-group">
										<label for="c_buscar_opcion">Buscar por:</label>
										<select onchange="filtro_busqueda()" name="c_buscar_opcion" id="c_buscar_opcion" class="form-control">
											<option value="Todos">Todos</option>
											<option value="Nombre">Nombre de Agencia</option>
											<option value="Oficina">Oficina</option>
											<option value="Correo">Correo Electrónico</option>
											<option value="Telefono">Teléfono</option>
											<option value="Representante">Representante Legal</option>
											<option value="Estatus">Estatus</option>
										</select>
									</div>

									<div id="div_nombre_buscar" class="form-group" style="display:none;">
										<label>Nombre:</label>
										<input type="text" class="form-control" name="c_buscar_nombre" id="c_buscar_nombre" placeholder="Nombre a buscar">
									</div>

									<div id="div_correo_buscar" class="form-group" style="display:none;">
										<label>Correo:</label>
										<input type="text" class="form-control" name="c_buscar_correo" id="c_buscar_correo" placeholder="Correo a buscar">
									</div>

									<div id="div_telefono_buscar" class="form-group" style="display:none;">
										<label>Teléfono:</label>
										<input type="text" class="form-control" name="c_buscar_telefono" id="c_buscar_telefono" placeholder="Teléfono a buscar">
									</div>

									<div id="div_representante_buscar" class="form-group" style="display:none;">
										<label>Representante Legal:</label>
										<input type="text" class="form-control" name="c_buscar_representante" id="c_buscar_representante" placeholder="Representante a buscar">
									</div>

									<div id="div_oficina_buscar" class="form-group" style="display:none;">
										<label>Oficina:</label>
										<?php
										$ad = new Agencia;
										$oficinas = $ad->listar_oficinas();
										$num_oficinas = count($oficinas);
										?>
										<select class="form-control" name="c_buscar_oficina" id="c_buscar_oficina">
											<?php for ($o = 0; $o < $num_oficinas; $o++): ?>
												<option value="<?php echo $oficinas[$o]['id_oficina']; ?>"><?php echo htmlspecialchars($oficinas[$o]['siglas']); ?></option>
											<?php endfor; ?>
										</select>
									</div>

									<div id="div_estatus_buscar" class="form-group" style="display:none;">
										<label>Estatus:</label>
										<select name="c_buscar_estatus" id="c_buscar_estatus" class="form-control">
											<option value="1">Activos</option>
											<option value="0">Inactivos</option>
										</select>
									</div>
								</div>
								<div class="panel-footer text-right" style="background:#f8fafc; border-bottom-left-radius:12px; border-bottom-right-radius:12px; padding:12px 20px;">
									<button type="submit" name="b_buscar" class="btn btn-primary btn-block" style="border-radius:6px; font-weight:600;">
										<span class="glyphicon glyphicon-search"></span> Ejecutar Búsqueda
									</button>
								</div>
							</div>
						</form>
					</div>

					<!-- Formulario Agregar Agencia (Derecha) -->
					<div class="col-md-9">
						<form method="post" autocomplete="off" enctype="multipart/form-data">
							<div class="agencias-card">
								<div class="agencias-card-header">
									<h4>
										<span class="glyphicon glyphicon-plus-sign"></span>
										Agregar Nueva Agencia
									</h4>
									<a class="contraer_expandir" title="Contraer/Expandir" role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="true" style="color:#ffffff;">
										<span class="caret"></span>
									</a>
								</div>

								<div class="agencias-card-body collapse in" id="contraer_formulario">
									
									<?php
										$agencia = new Agencia();
										$negociadores = $agencia->listar_negociadores();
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
														<input type="file" name="c_imagen" id="file-uploader" />
														<div class="img" style="background-image:url('../img/picture.png')"></div>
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
														<input type="text" name="c_nombre" id="c_nombre" class="form-control" placeholder="Nombre Comercial de la Agencia">
													</div>
												</div>

												<div class="col-md-6">
													<div id="div_representante" class="form-group">
														<label for="c_representante">Representante Legal</label>
														<input type="text" name="c_representante" id="c_representante" class="form-control" placeholder="Nombre del Representante">
													</div>
												</div>

												<datalist id="list_oficinas">
													<?php
													$age = new Agencia;
													$lista_oficinas = $age->listar_oficinas();
													for ($i = 0; $i < sizeof($lista_oficinas); $i++):
													?>
														<option value="<?php echo htmlspecialchars($lista_oficinas[$i]['siglas']); ?>"><?php echo htmlspecialchars($lista_oficinas[$i]['nombre_oficina']); ?></option>
													<?php endfor; ?>
												</datalist>

												<div class="col-md-6">
													<div id="div_oficinas" class="form-group">
														<label for="c_oficina">Oficina Asignada *</label>
														<input type="text" list="list_oficinas" name="c_oficina" id="c_oficina" class="form-control" placeholder="Escriba siglas de Oficina">
													</div>
												</div>

												<div class="col-md-6">
													<div id="div_telefono" class="form-group">
														<label for="c_telefono">Teléfono *</label>
														<input type="text" name="c_telefono" id="c_telefono" class="form-control" placeholder="Teléfono de contacto">
													</div>
												</div>

												<div class="col-md-6">
													<div id="div_rfc" class="form-group">
														<label for="c_rfc">RFC *</label>
														<input type="text" name="c_rfc" id="c_rfc" class="form-control" placeholder="RFC de la Agencia">
													</div>
												</div>

												<div class="col-md-6">
													<div id="div_valoracion" class="form-group">
														<label for="c_valoracion">Valoración de Agencia</label>
														<select class="form-control" name="c_valoracion" id="c_valoracion">
															<option value="Vip">Vip</option>
															<option value="Revisada" selected>Revisada</option>
															<option value="Dudosa">Dudosa</option>
															<option value="Fraudulenta">Fraudulenta</option>
														</select>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="row" style="margin-top:10px;">
										<div class="col-md-3">
											<div id="div_latitud" class="form-group">
												<label for="c_latitud">Latitud (GPS)</label>
												<input type="text" name="c_latitud" id="c_latitud" class="form-control" placeholder="Ej. 20.659698">
											</div>
										</div>

										<div class="col-md-3">
											<div id="div_longitud" class="form-group">
												<label for="c_longitud">Longitud (GPS)</label>
												<input type="text" name="c_longitud" id="c_longitud" class="form-control" placeholder="Ej. -103.349609">
											</div>
										</div>

										<div class="col-md-3">
											<div id="div_correo" class="form-group">
												<label for="c_correo">Correo Electrónico *</label>
												<input type="email" name="c_correo" id="c_correo" class="form-control" placeholder="agencia@ejemplo.com">
											</div>
										</div>

										<div class="col-md-3">
											<div class="form-group">
												<label for="c_estatus">Estatus Inicial</label>
												<select name="c_estatus" class="form-control">
													<option value="1" selected>Activo</option>
													<option value="0">Inactivo</option>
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
										<!-- Comisiones Básicas -->
										<div class="col-md-6">
											<div id="div_com_nac" class="form-group">
												<label for="c_com_nac" style="color:#b91c1c;">Comisión Nacional Base (%) *</label>
												<input type="number" step="0.01" min="0" name="c_com_nac" id="c_com_nac" class="form-control" placeholder="0.00">
											</div>
										</div>

										<div class="col-md-6">
											<div id="div_com_inter" class="form-group">
												<label for="c_com_inter" style="color:#1d4ed8;">Comisión Internacional Base (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_inter" id="c_com_inter" class="form-control" placeholder="0.00 (Máx. 18.0% si no es rol 207/179)">
											</div>
										</div>

										<div class="col-md-6" style='display:none;'>
											<div id="div_com_td" class="form-group">
												<label for="c_com_td" style="color:#b91c1c;">Comisión Tarjeta de Débito (Nacional) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_td" id="c_com_td" class="form-control" placeholder="0.00 (Máx. 18.0% si no es rol 207/179)">
											</div>
										</div>

										<div class="col-md-6" style='display:none;' >
											<div id="div_com_td_internacional" class="form-group">
												<label for="c_com_td_internacional" style="color:#1d4ed8;">Comisión Tarjeta de Débito (Inter) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_td_internacional" id="c_com_td_internacional" class="form-control" placeholder="0.00 (Máx. 18.0% si no es rol 207/179)">
											</div>
										</div>

										<div class="col-md-6" style='display:none;'>
											<div id="div_com_tc" class="form-group">
												<label for="c_com_tc" style="color:#b91c1c;">Comisión Tarjeta de Crédito (Nacional) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_tc" id="c_com_tc" class="form-control" placeholder="0.00 (Máx. 18.0% si no es rol 207/179)">
											</div>
										</div>

										<div class="col-md-6" style='display:none;'> 
											<div id="div_com_tc_internacional" class="form-group">
												<label for="c_com_tc_internacional" style="color:#1d4ed8;">Comisión Tarjeta de Crédito (Inter) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_tc_internacional" id="c_com_tc_internacional" class="form-control" placeholder="0.00 (Máx. 18.0% si no es rol 207/179)">
											</div>
										</div>
									</div>

							
									<div class="row" style='display:none;'	>
										<div class="col-md-3">
											<div class="form-group">
												<label for="c_com_3">3 Meses (Nac.) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_3" id="c_com_3" class="form-control" placeholder="0.00">
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="c_com_3_internacional">3 Meses (Inter.) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_3_internacional" id="c_com_3_internacional" class="form-control" placeholder="0.00">
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="c_com_6">6 Meses (Nac.) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_6" id="c_com_6" class="form-control" placeholder="0.00">
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="c_com_6_internacional">6 Meses (Inter.) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_6_internacional" id="c_com_6_internacional" class="form-control" placeholder="0.00">
											</div>
										</div>
									</div>

									<div class="row" style='display:none;'>
										<div class="col-md-3">
											<div class="form-group">
												<label for="c_com_9">9 Meses (Nac.) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_9" id="c_com_9" class="form-control" placeholder="0.00">
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="c_com_9_internacional">9 Meses (Inter.) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_9_internacional" id="c_com_9_internacional" class="form-control" placeholder="0.00">
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="c_com_12">12 Meses (Nac.) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_12" id="c_com_12" class="form-control" placeholder="0.00">
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label for="c_com_12_internacional">12 Meses (Inter.) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_12_internacional" id="c_com_12_internacional" class="form-control" placeholder="0.00">
											</div>
										</div>
									</div>

									<!-- Comisiones Grupales -->
									<div class="row" style="margin-top:5px;">
										<div class="col-md-6">
											<div class="form-group">
												<label for="c_com_grupal">Comisión Grupal (Nacional) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_grupal" id="c_com_grupal" class="form-control" placeholder="0.00">
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label for="c_com_grupal_internacional">Comisión Grupal (Internacional) (%)</label>
												<input type="number" step="0.01" min="0" name="c_com_grupal_internacional" id="c_com_grupal_internacional" class="form-control" placeholder="0.00">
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
												<input type="text" name="c_convenio" id="c_convenio" class="form-control" placeholder="N° Convenio">
											</div>
										</div>

										<div class="col-md-4">
											<div id="div_referencia" class="form-group">
												<label for="c_referencia">Referencia Bancaria</label>
												<input type="text" name="c_referencia" id="c_referencia" class="form-control" placeholder="Referencia de pago">
											</div>
										</div>

										<div class="col-md-4">
											<div class="form-group" style="margin-top:22px;">
												<label style="cursor:pointer; user-select:none;">
													<input class="checkthis" name="c_tiene_credito" id="c_tiene_credito" type="checkbox">
													¿Tiene Crédito Habilitado?
												</label>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-6">
											<div id="div_credito" class="form-group">
												<label for="c_limite_credito">Límite de Crédito ($)</label>
												<input type="number" step="0.01" min="0" name="c_limite_credito" id="c_limite_credito" class="form-control" placeholder="0.00">
											</div>
										</div>

										<div class="col-md-6">
											<div id="div_dia_pago" class="form-group">
												<label for="c_dia_pago">Día de Corte de Crédito</label>
												<select name="c_dia_pago" id="c_dia_pago" class="form-control">
													<option value="Lunes">Lunes</option>
													<option value="Martes">Martes</option>
													<option value="Miercoles">Miércoles</option>
													<option value="Jueves">Jueves</option>
													<option value="Viernes" selected>Viernes</option>
													<option value="Sabado">Sábado</option>
													<option value="Domingo">Domingo</option>
												</select>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-md-4">
											<div id="div_direccion" class="form-group">
												<label for="c_direccion">Dirección Física</label>
												<textarea name="c_direccion" id="c_direccion" class="form-control" rows="2" placeholder="Calle, N°, Colonia, Ciudad..."></textarea>
											</div>
										</div>

										<div class="col-md-4">
											<div id="div_observaciones" class="form-group">
												<label for="c_observaciones">Observaciones Internas</label>
												<textarea name="c_observaciones" id="c_observaciones" class="form-control" rows="2" placeholder="Notas sobre la agencia..."></textarea>
											</div>
										</div>

										<div class="col-md-4">
											<div id="div_rutas" class="form-group">
												<label for="c_rutas">Rutas / Zonas de Trabajo</label>
												<textarea name="c_rutas" id="c_rutas" class="form-control" rows="2" placeholder="Rutas asignadas..."></textarea>
											</div>
										</div>
									</div>

								</div><!-- /agencias-card-body -->

								<div class="panel-footer text-right" style="background:#f8fafc; border-bottom-left-radius:12px; border-bottom-right-radius:12px; padding:12px 20px;">
									<button type="submit" onclick="return validar_formulario()" name="b_guardar" class="btn btn-primary" style="font-weight:600; border-radius:6px; padding:7px 20px;">
										<span class="glyphicon glyphicon-floppy-disk"></span> Guardar Agencia
									</button>
									<button onClick="window.location='../Ventas/Agencias'" type="button" class="btn btn-default" style="border-radius:6px; margin-left:8px;">Cancelar</button>
								</div>
							</div>
						</form>
					</div>
				</div>

				<!-- RESULTADOS Y LISTADO -->
				<?php
				if ($buscar != "Nada") {
					$lista_resultados = array();
					$age = new Agencia();
					if ($buscar == "Todos") {
						$lista_resultados = $age->listar_todos((int)$pagina * $num_reg_x_pag, $num_reg_x_pag);
					} else if ($buscar == "Nombre") {
						$lista_resultados = $age->listar_por_nombre((int)$pagina * $num_reg_x_pag, $num_reg_x_pag, $parametro);
					} else if ($buscar == "Telefono") {
						$lista_resultados = $age->listar_por_telefono((int)$pagina * $num_reg_x_pag, $num_reg_x_pag, $parametro);
					} else if ($buscar == "Correo") {
						$lista_resultados = $age->listar_por_correo((int)$pagina * $num_reg_x_pag, $num_reg_x_pag, $parametro);
					} else if ($buscar == "Oficina") {
						$lista_resultados = $age->listar_por_oficina((int)$pagina * $num_reg_x_pag, $num_reg_x_pag, $parametro);
					} else if ($buscar == "Estatus") {
						$lista_resultados = $age->listar_por_estatus((int)$pagina * $num_reg_x_pag, $num_reg_x_pag, $parametro);
					} else if ($buscar == "Representante") {
						$lista_resultados = $age->listar_por_representante((int)$pagina * $num_reg_x_pag, $num_reg_x_pag, $parametro);
					}

					$total_registros_bloque = sizeof($lista_resultados);
				?>
					<div class="agencias-card" id="mytable">
						<div class="agencias-card-header" style="background: linear-gradient(135deg, #f8f8f8ff 0%, #cbcccfff 100%); color:#000;">
							<h4>
								<span class="glyphicon glyphicon-list-alt"></span>
								Resultados de Agencias (Filtro: <?php echo htmlspecialchars($buscar); ?>)
							</h4>
							<span class="badge" style="background:#ffffff; color:#1e3a8a; font-weight:700;">
								<?php echo $total_registros_bloque; ?> Registros en página
							</span>
						</div>

						<div class="agencias-card-body" style="padding:0;">
							<?php if ($total_registros_bloque > 0): ?>
								<form method="post">
									<div class="table-responsive">
										<table class="table-modern">
											<thead>
												<tr>
													<th style="width:35px; text-align:center;">
														<input type="checkbox" id="checkall" />
													</th>
													<th>Oficina</th>
													<th>Fecha Captura</th>
													<th>¿Quién Capturó?</th>
													<?php if (in_array($_SESSION['identidad'], [831, 1, 11, 479, 759, 805, 28])): ?>
														<th>Negociador</th>
													<?php endif; ?>
													<th>Nombre de Agencia</th>
													<th>Valoración</th>
													<th>Com. Nac.</th>
													<th>Com. Int.</th>
													<th>Com. TC</th>
													<th>Com. TD</th>
													<th class="text-center">Estatus</th>
													<th class="text-center"><span class="glyphicon glyphicon-cog"></span></th>
												</tr>
											</thead>
											<tbody>
												<?php for ($i = 0; $i < $total_registros_bloque; $i++): ?>
													<tr>
														<td class="text-center">
															<input name="check_seleccion[]" value="<?php echo $lista_resultados[$i]['id_agencia']; ?>" id="chek_<?php echo $i; ?>" type="checkbox" class="checkthis" />
														</td>
														<td>
															<strong style="color:#0f172a;"><?php echo htmlspecialchars($lista_resultados[$i]['siglas'] ?? 'N/A'); ?></strong>
														</td>
														<td>
															<div style="font-size:0.8rem; white-space:nowrap;"><?php echo htmlspecialchars($lista_resultados[$i]['fecha_creacion']); ?></div>
														</td>
														<td>
															<?php
																$ag = new Agencia();
																$idCapturo = $lista_resultados[$i]['id_usuario_capturo'] ?? '';
																if ($idCapturo != "") {
																	echo htmlspecialchars($ag->getNombreUsuario((int)$idCapturo) ?? "-");
																} else {
																	echo '-';
																}
															?>
															<?php if (in_array($_SESSION['identidad'], [1, 831, 11, 479, 759, 805, 28])): ?>
																<button type="button" class="btn btn-primary btn-xs" data-id="<?php echo $lista_resultados[$i]['id_agencia']; ?>" data-usuario="<?php echo $idCapturo; ?>" onclick="abrirModalCapturo(this)" style="margin-left:6px;" title="Editar quién capturó">
																	<span class="glyphicon glyphicon-pencil"></span>
																</button>
															<?php endif; ?>
														</td>
														<?php if (in_array($_SESSION['identidad'], [831, 1, 11, 479, 759, 805, 28])): ?>
															<td>
																<button type="button" class="btn btn-info btn-xs" style="margin-right:4px;" data-id="<?= $lista_resultados[$i]['id_agencia']; ?>" data-fecha="<?= $lista_resultados[$i]['fecha_negociacion']; ?>" data-negociador="<?= $lista_resultados[$i]['id_negociador']; ?>" onclick="abrirModalNegociador(this)" title="Asignar negociador">
																	✏️
																</button>
																<?php if (empty($lista_resultados[$i]['id_negociador'])): ?>
																	<button type="button" class="btn btn-warning btn-xs" data-id="<?php echo $lista_resultados[$i]['id_agencia']; ?>" data-fecha="" data-negociador="" onclick="abrirModalNegociador(this)">
																		Asignar
																	</button>
																<?php else: ?>
																	<?php $ag = new Agencia(); echo htmlspecialchars($ag->getNombreUsuario((int)$lista_resultados[$i]['id_negociador']) ?? '-'); ?>
																<?php endif; ?>
															</td>
														<?php endif; ?>

														<td>
															<div style="font-weight:700; color:#0f172a;"><?php echo htmlspecialchars($lista_resultados[$i]['nombre']); ?></div>
															<?php if(!empty($lista_resultados[$i]['correo'])): ?>
																<div class="text-muted small"><span class="glyphicon glyphicon-envelope"></span> <?php echo htmlspecialchars($lista_resultados[$i]['correo']); ?></div>
															<?php endif; ?>
														</td>

														<td>
															<?php 
																$val = $lista_resultados[$i]['valoracion'] ?? '';
																$val_class = 'val-revisada';
																if ($val == 'Vip') $val_class = 'val-vip';
																else if ($val == 'Dudosa') $val_class = 'val-dudosa';
																else if ($val == 'Fraudulenta') $val_class = 'val-fraudulenta';
															?>
															<span class="<?php echo $val_class; ?>"><?php echo htmlspecialchars($val ?: 'Revisada'); ?></span>
														</td>

														<td><b><?php echo $lista_resultados[$i]['com_nacional']; ?>%</b></td>
														<td>
															<?php 
																$com_i = floatval($lista_resultados[$i]['com_internacional'] ?? 0);
																$style_i = ($com_i > 18.0) ? 'color:#b91c1c; font-weight:700;' : '';
															?>
															<span style="<?php echo $style_i; ?>"><?php echo $lista_resultados[$i]['com_internacional']; ?>%</span>
														</td>
														<td>
															<?php 
																$com_tc_val = floatval($lista_resultados[$i]['com_tc'] ?? 0);
																$style_tc = ($com_tc_val > 18.0) ? 'color:#b91c1c; font-weight:700;' : '';
															?>
															<span style="<?php echo $style_tc; ?>"><?php echo $lista_resultados[$i]['com_tc'] ?? "0"; ?>%</span>
														</td>
														<td>
															<?php 
																$com_td_val = floatval($lista_resultados[$i]['com_td'] ?? 0);
																$style_td = ($com_td_val > 18.0) ? 'color:#b91c1c; font-weight:700;' : '';
															?>
															<span style="<?php echo $style_td; ?>"><?php echo $lista_resultados[$i]['com_td']; ?>%</span>
														</td>

														<td class="text-center">
															<?php if ($lista_resultados[$i]['estatus'] == '1'): ?>
																<span class="status-badge status-active">Activo</span>
															<?php else: ?>
																<span class="status-badge status-inactive">Inactivo</span>
															<?php endif; ?>
														</td>

														<td class="text-center" style="white-space:nowrap;">
															<?php
															$idUsuarioSesion = $_SESSION['identidad'];
															$idCapturo = $lista_resultados[$i]['id_usuario_capturo'];
															$idAgencia = $lista_resultados[$i]['id_agencia'];

															if (strpos(mb_strtolower($lista_resultados[$i]['nombre']), 'imacop') === false) 
															{

															 	if ($idUsuarioSesion != 293 || ($idUsuarioSesion == 293 && $idCapturo == 293)):
																	?>
																	<a onClick="window.location='../Ventas/EditAgencias?id=<?php echo $idAgencia; ?>&pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>'" class="btn btn-info btn-xs" title="Editar Agencia" style="border-radius:4px;">
																		<span class="glyphicon glyphicon-pencil"></span>
																	</a>
																	<button type="button" class="btn btn-warning btn-xs" title="Ver Historial" onclick="verHistorial(<?php echo $idAgencia; ?>)" style="border-radius:4px;">
																		<span class="glyphicon glyphicon-time"></span>
																	</button>
																<?php endif; ?>

																<?php if ($_SESSION['identidad'] == 1): ?>
																	<a onClick="return validar_eliminar(<?php echo $idAgencia; ?>)" class="btn btn-danger btn-xs" title="Eliminar Agencia" style="border-radius:4px;">
																		<span class="glyphicon glyphicon-trash"></span>
																	</a>
																<?php endif; 
																}?>
														</td>
													</tr>
												<?php endfor; ?>
											</tbody>
											<tfoot>
												<tr style="background:#f8fafc;">
													<td class="text-center"><span class="glyphicon glyphicon-check text-muted"></span></td>
													<td colspan="12" style="padding:10px 14px;">
														<div style="display:flex; gap:8px; align-items:center;">
															<span style="font-size:0.8rem; font-weight:600; color:#64748b;">Acciones masivas:</span>
															<button type="submit" name="b_seleccion_activar" title="Activar Seleccionados" class="btn btn-success btn-xs" style="border-radius:6px; font-weight:600;">
																<span class="glyphicon glyphicon-ok-sign"></span> Activar
															</button>
															<button type="submit" name="b_seleccion_inactivar" title="Inactivar Seleccionados" class="btn btn-warning btn-xs" style="border-radius:6px; font-weight:600;">
																<span class="glyphicon glyphicon-remove-sign"></span> Inactivar
															</button>
															<?php if ($_SESSION['identidad'] == 1): ?>
																<button type="submit" name="b_seleccion_eliminar" onclick="return validar_eliminar_seleccion()" title="Eliminar Seleccionados" class="btn btn-danger btn-xs" style="border-radius:6px; font-weight:600;">
																	<span class="glyphicon glyphicon-trash"></span> Eliminar
																</button>
															<?php endif; ?>
														</div>
													</td>
												</tr>
											</tfoot>
										</table>
									</div>
								</form>
							<?php else: ?>
								<div class="text-center" style="padding:30px;">
									<p class="text-muted">No se encontraron resultados para los criterios ingresados.</p>
								</div>
							<?php endif; ?>
						</div>
					</div>

					<!-- PAGINACIÓN -->
					<nav aria-label="Page navigation" class="text-center">
						<ul class="pagination">
							<?php
							$age = new Agencia;
							$total_registros = 0;

							if ($buscar == "Todos") {
								$total_registros = $age->contar_todos();
							} else if ($buscar == "Nombre") {
								$total_registros = $age->contar_todos_por_nombre($parametro);
							} else if ($buscar == "Telefono") {
								$total_registros = $age->contar_todos_por_telefono($parametro);
							} else if ($buscar == "Correo") {
								$total_registros = $age->contar_todos_por_correo($parametro);
							} else if ($buscar == "Oficina") {
								$total_registros = $age->contar_todos_por_oficina($parametro);
							} else if ($buscar == "Estatus") {
								$total_registros = $age->contar_todos_por_estatus($parametro);
							} else if ($buscar == "Representante") {
								$total_registros = $age->contar_todos_por_representante($parametro);
							}

							$paginas = ceil($total_registros / $num_reg_x_pag);
							if ($paginas == 0) $paginas = 1;
							
							$anterior = max(0, (int)$pagina - 1);
							$siguiente = min($paginas - 1, (int)$pagina + 1);
							?>
							
							<li>
								<a href="Agencias?pagina=<?php echo $anterior; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable" aria-label="Previous">
									<span aria-hidden="true">&laquo;</span>
								</a>
							</li>

							<li class="active">
								<a href="javascript:void(0)"><?php echo ((int)$pagina + 1) . " De " . $paginas . " Pag. (Total: " . $total_registros . ")"; ?></a>
							</li>

							<li>
								<a href="Agencias?pagina=<?php echo $siguiente; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable" aria-label="Next">
									<span aria-hidden="true">&raquo;</span>
								</a>
							</li>
						</ul>
					</nav>

				<?php } ?>

			</div><!-- /col-md-9 -->
		</div>
	</div>

	<?php require_once('../../gadgets_modulos.php'); ?>

	<!-- MODAL HISTORIAL -->
	<div class="modal fade" id="modalHistorialAgencia" tabindex="-1">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header" style="background:#0f172a; color:#fff;">
					<button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
					<h4 class="modal-title"><span class="glyphicon glyphicon-time"></span> Historial de Cambios de Agencia</h4>
				</div>
				<div class="modal-body" id="bodyHistorialAgencia">
					<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i> Cargando...</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cerrar</button>
				</div>
			</div>
		</div>
	</div>

	<!-- MODAL NEGOCIADOR -->
	<div class="modal fade" id="modalNegociador" tabindex="-1">
		<div class="modal-dialog modal-sm">
			<div class="modal-content">
				<form method="POST">
					<div class="modal-header" style="background:#0f172a; color:#fff;">
						<button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
						<h4 class="modal-title">Asignar Negociador</h4>
					</div>
					<div class="modal-body">
						<input type="hidden" name="id_agencia" id="id_agencia_modal">
						<div class="form-group">
							<label>Fecha de Negociación</label>
							<input type="date" id="fecha_negociacion" name="fecha_negociacion" class="form-control" required>
						</div>
						<div class="form-group">
							<label>Negociador</label>
							<select name="id_negociador" id="id_negociador" class="form-control" required>
								<option value="">Seleccione</option>
								<?php foreach ($negociadores as $n): ?>
									<option value="<?= $n['id_usuario']; ?>"><?= htmlspecialchars($n['nombre']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="modal-footer">
						<button type="submit" name="guardar_negociador" class="btn btn-primary btn-sm">Guardar</button>
						<button type="submit" name="quitar_negiciador" class="btn btn-warning btn-sm" onclick="return confirm('¿Eliminar negociador?')">Quitar</button>
						<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancelar</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- MODAL CAPTURÓ -->
	<div class="modal fade" id="modalCapturo" tabindex="-1">
		<div class="modal-dialog modal-sm">
			<div class="modal-content">
				<form method="POST">
					<div class="modal-header" style="background:#0f172a; color:#fff;">
						<button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
						<h4 class="modal-title">Editar Quién Capturó</h4>
					</div>
					<div class="modal-body">
						<input type="hidden" name="id_agencia_capturo" id="id_agencia_capturo_modal">
						<div class="form-group">
							<label>Usuario</label>
							<select name="id_usuario_capturo" id="id_usuario_capturo_modal" class="form-control" required>
								<option value="">Seleccione</option>
								<?php foreach ($negociadores as $n): ?>
									<option value="<?= $n['id_usuario']; ?>"><?= htmlspecialchars($n['nombre']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="modal-footer">
						<button type="submit" name="guardar_capturo" class="btn btn-primary btn-sm">Guardar</button>
						<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cancelar</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<?php require_once "../../App/scripts.php"; ?>
	<script>
		$(document).ready(function() {
			$("#checkall").click(function() {
				$(".checkthis").prop('checked', $(this).prop('checked'));
			});
			filtro_busqueda();

			document.querySelector("#file-uploader")?.addEventListener("change", function(ev) {
				let files = ev.target.files;
				if(files && files[0]){
					let imageURL = URL.createObjectURL(files[0]);
					document.querySelector(".profile .img").style.backgroundImage = "url('" + imageURL + "')";
				}
			});
		});

		function abrirModalCapturo(btn) {
			var idAgencia = btn.getAttribute('data-id');
			var idUsuario = btn.getAttribute('data-usuario');
			document.getElementById('id_agencia_capturo_modal').value = idAgencia;
			document.getElementById('id_usuario_capturo_modal').value = idUsuario || '';
			$('#modalCapturo').modal('show');
		}

		function abrirModalNegociador(btn) {
			var idAgencia = btn.getAttribute('data-id');
			var fechaNegociacion = btn.getAttribute('data-fecha');
			var idNegociador = btn.getAttribute('data-negociador');
			document.getElementById('id_agencia_modal').value = idAgencia;
			document.getElementById('fecha_negociacion').value = fechaNegociacion;
			document.getElementById('id_negociador').value = idNegociador;
			$('#modalNegociador').modal('show');
		}

		function verHistorial(id) {
			$('#modalHistorialAgencia').modal('show');
			$('#bodyHistorialAgencia').html('<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i> Cargando...</div>');

			$.ajax({
				url: '../Vistas/Ventas/ajax_historial_agencia.php',
				type: 'POST',
				data: { id_agencia: id },
				success: function(response) {
					$('#bodyHistorialAgencia').html(response);
				},
				error: function() {
					$('#bodyHistorialAgencia').html('<div class="alert alert-danger">Error al cargar el historial.</div>');
				}
			});
		}
	</script>
	<?php require_once('../../gadget_scripts_modulos.php'); ?>
</body>

</html>