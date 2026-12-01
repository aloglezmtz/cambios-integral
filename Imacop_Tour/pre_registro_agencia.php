<?php
require_once "../../App/Configuracion/config.php";
require_once '../../Core/ImacopTour/class_pre_registro_agencia.inc.php';
Conectar::Seguridad_Modular();

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

$agenciaObj = new PreRegistroAgencia();
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 0;
$buscar = $_GET['bus'] ?? 'Todos';
$parametro = $_GET['param'] ?? 'Todos';
$num_reg_x_pag = isset($GLOBALS['num_reg_x_pag']) ? (int)$GLOBALS['num_reg_x_pag'] : 10;

$currentUrl = strtok($_SERVER['REQUEST_URI'] ?? 'pre_registro_agencia.php', '?');

/* ── CAMBIAR ESTATUS (Marcar Registrada / Pendiente) ── */
if (isset($_GET['cambiar_estatus']) && isset($_GET['id']) && $_GET['id'] !== '') {
    $id = (int)$_GET['id'];
    $nuevoEstatus = (int)$_GET['cambiar_estatus'];
    $agenciaObj->cambiar_estatus($id, $nuevoEstatus);
    $msgCorrecto = ($nuevoEstatus == 1) ? 1 : 2;
    header("Location: " . $currentUrl . "?pagina=" . urlencode((string)$pagina) . "&bus=" . urlencode($buscar) . "&param=" . urlencode($parametro) . "&correcto=" . $msgCorrecto);
    exit;
}

/* ── BUSCAR ── */
if (isset($_POST['b_buscar'])) {
    $bus = $_POST['c_buscar_opcion'] ?? 'Todos';
    $param = "Todos";
    if ($bus == "Todos") {
        $param = "Todos";
    } else if ($bus == "Ultimas50") {
        $param = "Todos";
    } else if ($bus == "Estatus") {
        $param = $_POST['c_estatus_buscar'] ?? '0';
    } else if ($bus == "Nombre") {
        $param = $_POST['c_nombre_buscar'] ?? '';
    } else if ($bus == "Correo") {
        $param = $_POST['c_correo_buscar'] ?? '';
    } else if ($bus == "Fecha") {
        $param = $_POST['c_fecha_buscar'] ?? '';
    }
    
    header("Location: " . $currentUrl . "?pagina=0&bus=" . urlencode($bus) . "&param=" . urlencode($param));
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<?php require_once "../../App/metas.php"; ?>
		<title>Pre Registro de Agencias</title>
	</head>
	
	<body>
		<?php
		require("../../App/Elementos/nav-modulos.php"); #navegador
		?>
		<!-- Page Content -->
		<div class="row">
			<!-- Container -->
			<div class="col-md-12">
				<div class="col-md-3">
					<form method="post" autocomplete="off">
						<br/>
						<br/>
						<br/>

						<!-- Panel de Búsquedas -->
						<div class="panel panel-default wow bounceInLeft">
							<div class="panel-heading">
								<span class="glyphicon glyphicon-search"></span>&nbsp;&nbsp;Búsquedas
							</div>
							<div class="panel-body">
								<div class="col-md-12">
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b><small>Buscar por:</small></b></div>
											<select onchange="filtro_busqueda()" style="font-size:12px;" name="c_buscar_opcion" id="c_buscar_opcion" class="form-control">
												<option value="Todos" <?php if($buscar == "Todos") echo "selected"; ?>>Todos</option>
												<option value="Ultimas50" <?php if($buscar == "Ultimas50") echo "selected"; ?>>Primeras 50 Altas</option>
												<option value="Estatus" <?php if($buscar == "Estatus") echo "selected"; ?>>Estatus</option>
												<option value="Nombre" <?php if($buscar == "Nombre") echo "selected"; ?>>Nombre Agencia</option>
												<option value="Correo" <?php if($buscar == "Correo") echo "selected"; ?>>Correo</option>
												<option value="Fecha" <?php if($buscar == "Fecha") echo "selected"; ?>>Fecha Registro</option>
											</select>
										</div>
									</div>
								</div>

								<!-- Buscar por Estatus -->
								<div id="div_estatus_buscar" class="col-md-12" style="display:none;">
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b><small>Estatus:</small></b></div>
											<select name="c_estatus_buscar" id="c_estatus_buscar" class="form-control" style="font-size:12px;">
												<option value="0" <?php if($buscar == 'Estatus' && $parametro == '0') echo "selected"; ?>>Pendientes</option>
												<option value="1" <?php if($buscar == 'Estatus' && $parametro == '1') echo "selected"; ?>>Registradas</option>
											</select>
										</div>
									</div>
								</div>

								<!-- Buscar por Nombre Agencia -->
								<div id="div_nombre_buscar" class="col-md-12" style="display:none;">
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b><small>Agencia:</small></b></div>
											<input type="text" class="form-control" name="c_nombre_buscar" id="c_nombre_buscar" placeholder="Nombre de la agencia..." value="<?php echo ($buscar == 'Nombre') ? htmlspecialchars($parametro) : ''; ?>">
										</div>
									</div>
								</div>

								<!-- Buscar por Correo -->
								<div id="div_correo_buscar" class="col-md-12" style="display:none;">
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b><small>Correo:</small></b></div>
											<input type="text" class="form-control" name="c_correo_buscar" id="c_correo_buscar" placeholder="Correo electrónico..." value="<?php echo ($buscar == 'Correo') ? htmlspecialchars($parametro) : ''; ?>">
										</div>
									</div>
								</div>

								<!-- Buscar por Fecha -->
								<div id="div_fecha_buscar" class="col-md-12" style="display:none;">
									<div class="form-group">
										<div class="input-group">
											<div class="input-group-addon"><b><small>Fecha:</small></b></div>
											<input type="date" class="form-control" name="c_fecha_buscar" id="c_fecha_buscar" value="<?php echo ($buscar == 'Fecha') ? htmlspecialchars($parametro) : ''; ?>">
										</div>
									</div>
								</div>

							</div><!-- Fin Body -->
							<div class="panel-footer text-right">
								<button type="submit" name="b_buscar" class="btn btn-info">Buscar</button>
							</div><!-- Footer -->
						</div>
						<!-- Fin del panel -->
					</form>
				</div>

				<div class="col-md-9">
					<h3 class="animated pulse infinite">
						<span class="glyphicon glyphicon-list-alt"></span>
						Pre-Registro de Agencias
					</h3>

					<?php require_once '../../App/Mensajes/mensajes.php'; ?>

					<?php
					$total_registros = $agenciaObj->contar_registros($buscar, $parametro);
					$paginas = ceil($total_registros / max(1, $num_reg_x_pag));
					if ($paginas == 0) { $paginas = 1; }
					?>

					<nav aria-label="Page navigation">
						<ul class="pagination">
							<?php
							$anterior = $pagina - 1;
							if ($anterior < 0) {
								$anterior = $pagina;
							}
							?>
							<li>
								<a href="<?php echo htmlspecialchars($currentUrl); ?>?pagina=<?php echo $anterior; ?>&bus=<?php echo urlencode($buscar); ?>&param=<?php echo urlencode($parametro); ?>#mytable" aria-label="Previous">
									<span aria-hidden="true">&laquo;</span>
								</a>
							</li>

							<li class="active">
								<a href="<?php echo htmlspecialchars($currentUrl); ?>?pagina=<?php echo $pagina; ?>&bus=<?php echo urlencode($buscar); ?>&param=<?php echo urlencode($parametro); ?>#mytable">
									<?php echo ($pagina + 1); ?> De <?php echo $paginas; ?>
								</a>
							</li>

							<?php
							$siguiente = $pagina + 1;
							if ($siguiente >= $paginas) {
								$siguiente = $pagina;
							}
							?>
							<li>
								<a href="<?php echo htmlspecialchars($currentUrl); ?>?pagina=<?php echo $siguiente; ?>&bus=<?php echo urlencode($buscar); ?>&param=<?php echo urlencode($parametro); ?>#mytable" aria-label="Next">
									<span aria-hidden="true">&raquo;</span>
								</a>
							</li>
						</ul>
					</nav>

					<?php
					$lista_resultados = $agenciaObj->listar_registros($pagina * $num_reg_x_pag, $num_reg_x_pag, $buscar, $parametro);
					$total_bloque = count($lista_resultados);
					?>

					<div class="table-responsive">
						<h4>Listado de Agencias Pre-Registradas <small>(Total: <?php echo $total_registros; ?> registros)</small></h4>
						<table id="mytable" class="table table-striped table-bordered table-list">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="text-center">Estatus</th>
									<th class="text-center">Nombre Agencia</th>
									<th class="text-center">Persona Registro</th>
									<th class="text-center">Correo</th>
									<th class="text-center">Teléfono</th>
									<th class="text-center">Ciudad</th>
									<th class="text-center">Oficina</th>
									<th class="text-center">Comentarios</th>
									<th class="text-center">Fecha Registro</th>
								</tr>
							</thead>
							<tbody>
								<?php
								if ($total_bloque > 0) {
									for ($i = 0; $i < $total_bloque; $i++) {
										$row = $lista_resultados[$i];
										$nombreOficina = !empty($row['nombre_oficina']) ? $row['nombre_oficina'] : ($row['id_oficina'] ?? '');
										$idAgencia = (int)($row['id'] ?? 0);
										$estatus = isset($row['estatus']) ? (int)$row['estatus'] : 0;
										?>
										<tr>
											<td class="text-center"><?php echo $idAgencia; ?></td>
											<td class="text-center" style="vertical-align: middle; white-space: nowrap;">
												<?php if ($estatus === 1) { ?>
													<span class="label label-success" style="font-size: 11px; padding: 5px 8px; display: inline-block;">
														<span class="glyphicon glyphicon-ok"></span> Agencia Registrada
													</span>
													<a href="<?php echo htmlspecialchars($currentUrl); ?>?cambiar_estatus=0&id=<?php echo $idAgencia; ?>&pagina=<?php echo $pagina; ?>&bus=<?php echo urlencode($buscar); ?>&param=<?php echo urlencode($parametro); ?>"
													   class="btn btn-default btn-xs"
													   title="Desmarcar (volver a Pendiente)"
													   onclick="return confirm('¿Deseas volver a marcar esta agencia como pendiente?');"
													   style="margin-left: 4px;">
														<span class="glyphicon glyphicon-repeat text-muted"></span>
													</a>
												<?php } else { ?>
													<a href="<?php echo htmlspecialchars($currentUrl); ?>?cambiar_estatus=1&id=<?php echo $idAgencia; ?>&pagina=<?php echo $pagina; ?>&bus=<?php echo urlencode($buscar); ?>&param=<?php echo urlencode($parametro); ?>"
													   class="btn btn-primary btn-xs"
													   title="Marcar agencia como registrada"
													   onclick="return confirm('¿Confirmas que esta agencia ya fue registrada en el sistema?');">
														<span class="glyphicon glyphicon-check"></span> Marcar Registrada
													</a>
												<?php } ?>
											</td>
											<td><b><?php echo htmlspecialchars((string)($row['nombre_agencia'] ?? '')); ?></b></td>
											<td><?php echo htmlspecialchars((string)($row['persona_registro'] ?? '')); ?></td>
											<td>
												<a href="mailto:<?php echo htmlspecialchars((string)($row['correo'] ?? '')); ?>">
													<?php echo htmlspecialchars((string)($row['correo'] ?? '')); ?>
												</a>
											</td>
											<td class="text-center"><?php echo htmlspecialchars((string)($row['telefono'] ?? '')); ?></td>
											<td><?php echo htmlspecialchars((string)($row['ciudad'] ?? '')); ?></td>
											<td><?php echo htmlspecialchars((string)$nombreOficina); ?></td>
											<td><?php echo htmlspecialchars((string)($row['comentarios'] ?? '')); ?></td>
											<td class="text-center"><?php echo htmlspecialchars((string)($row['fecha_creacion'] ?? '')); ?></td>
										</tr>
										<?php
									}
								} else {
									?>
									<tr>
										<td colspan="10" class="text-center">
											<div class="alert alert-info" style="margin:10px 0;">
												No se encontraron registros de pre-registro de agencias.
											</div>
										</td>
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>
					</div><!-- table-responsive -->

				</div><!-- col-md-9 -->

				<?php require_once('../../gadgets_modulos.php'); ?>
			</div><!-- col-md-12 -->
		</div><!-- row -->

		<!-- Librerías Ajax / JS -->
		<?php require_once "../../App/scripts.php"; ?>
		
		<script>
			function filtro_busqueda() {
				var opcion = $('#c_buscar_opcion').val();
				$('#div_estatus_buscar, #div_nombre_buscar, #div_correo_buscar, #div_fecha_buscar').hide();

				if (opcion === "Estatus") {
					$('#div_estatus_buscar').show("slow");
				} else if (opcion === "Nombre") {
					$('#div_nombre_buscar').show("slow");
				} else if (opcion === "Correo") {
					$('#div_correo_buscar').show("slow");
				} else if (opcion === "Fecha") {
					$('#div_fecha_buscar').show("slow");
				}
				// "Ultimas50" no requiere campo adicional
			}

			$(document).ready(function() {
				filtro_busqueda();
			});
		</script>

		<?php require_once('../../gadget_scripts_modulos.php'); ?>
	</body>
</html>
