<?php
/**
 * Widget "Próximos Cumpleaños" para el inicio.
 * Uso (una sola línea donde se quiera mostrar):
 *   include("./App/Elementos/widget-cumpleanos.php");
 * Autosuficiente: carga su clase y su CSS, y se oculta solo si el usuario no es empleado interno.
 */
require_once __DIR__ . '/../../Core/Principal/class_cumpleanos_widget.inc.php';

if (CumpleanosWidget::visible_para_usuario())
{
	$url_calendario = './Festejados'; // cambiar aquí cuando exista el calendario completo de empleados
	$tonos = array('pink', 'purple', 'emerald', 'amber', 'indigo');

	$cum = new CumpleanosWidget();
	$proximos = $cum->proximos(30);
	$del_mes = $cum->cumpleaneros_del_mes();

	$mostrar = array_slice($proximos, 0, 3);
	$restantes = count($proximos) - count($mostrar);
	$total_mes = count($del_mes);
	$stack = array_slice($del_mes, 0, 4);
	$mas_stack = $total_mes - count($stack);
	?>
	<link rel="stylesheet" href="<?php echo dominio; ?>/css/cumpleanos.css?v=<?php echo date('Ymd'); ?>">

	<section class="bd-section" aria-label="Próximos cumpleaños">
		<div class="bd-panel">

			<div class="bd-head">
				<div class="bd-head-l">
					<span class="bd-icon"><i class="fa fa-birthday-cake"></i></span>
					<div>
						<h2 class="bd-title">Próximos Cumpleaños <span class="bd-pill">¡Celebremos juntos! 🎉</span></h2>
						<p class="bd-sub">Los cumpleaños del equipo Imacop en los próximos 30 días</p>
					</div>
				</div>
				<a class="bd-link" href="<?php echo $url_calendario; ?>">
					<?php echo ($restantes > 0) ? 'Ver todos (+' . $restantes . ' más)' : 'Ver calendario completo'; ?> <i class="fa fa-arrow-right"></i>
				</a>
			</div>

			<div class="bd-grid">

				<!-- Resumen del mes -->
				<div class="bd-card bd-card--resumen">
					<div class="bd-resumen-top">
						<a class="bd-resumen-titulo" href="<?php echo $url_calendario; ?>">Cumpleaños <i class="fa fa-angle-right"></i></a>
						<span class="bd-resumen-mes"><?php echo CumpleanosWidget::mes_nombre((int)date('n')); ?></span>
					</div>
					<div class="bd-resumen-num"><?php echo $total_mes; ?></div>
					<div class="bd-resumen-txt"><?php echo ($total_mes == 1) ? 'Cumpleañero este mes' : 'Cumpleañeros este mes'; ?> 🎈</div>
					<?php if ($total_mes > 0) { ?>
						<div class="bd-stack">
							<?php foreach ($stack as $i => $emp) { ?>
								<span class="bd-stack-av bd-tone-<?php echo $tonos[$i % 5]; ?>" title="<?php echo CumpleanosWidget::e(CumpleanosWidget::nombre_bonito($emp['nombre'])); ?>"><?php echo CumpleanosWidget::e(CumpleanosWidget::iniciales($emp['nombre'])); ?></span>
							<?php } ?>
							<?php if ($mas_stack > 0) { ?>
								<span class="bd-stack-av bd-stack-mas">+<?php echo $mas_stack; ?></span>
							<?php } ?>
							<span class="bd-stack-txt">Equipo Imacop</span>
						</div>
					<?php } ?>
				</div>

				<?php if (count($mostrar) == 0) { ?>
					<div class="bd-card bd-card--vacio">
						<span>🎈</span>
						<p>No hay cumpleaños en los próximos 30 días.</p>
					</div>
				<?php } ?>

				<?php
				foreach ($mostrar as $i => $emp)
				{
					$es_hoy = ($emp['dias'] == 0);
					$nombre = CumpleanosWidget::nombre_bonito($emp['nombre']);
					$foto = $cum->foto_valida($emp['foto']);
					$tono = $tonos[((int)$emp['id_empleado']) % 5];

					if ($es_hoy) { $chip = '¡Hoy de fiesta! 🥳'; }
					elseif ($emp['dias'] == 1) { $chip = 'Mañana'; }
					else { $chip = 'En ' . $emp['dias'] . ' días'; }
					?>
					<div class="bd-card bd-card--persona<?php echo $es_hoy ? ' bd-card--hoy' : ''; ?>">
						<div class="bd-persona-top">
							<div class="bd-persona-who">
								<div class="bd-av-wrap">
									<?php if ($foto != "") { ?>
										<img class="bd-av bd-av--foto" src="<?php echo CumpleanosWidget::e($foto); ?>" alt="<?php echo CumpleanosWidget::e($nombre); ?>">
									<?php } else { ?>
										<span class="bd-av bd-tone-<?php echo $es_hoy ? 'pink' : $tono; ?>"><?php echo CumpleanosWidget::e(CumpleanosWidget::iniciales($emp['nombre'])); ?></span>
									<?php } ?>
									<span class="bd-av-badge"><?php echo $es_hoy ? '🎂' : '✨'; ?></span>
								</div>
								<div class="bd-persona-txt">
									<h3 class="bd-name" title="<?php echo CumpleanosWidget::e($nombre); ?>"><?php echo CumpleanosWidget::e($nombre); ?></h3>
									<span class="bd-chip"><?php echo $chip; ?></span>
								</div>
							</div>
							<div class="bd-date">
								<span class="bd-date-mes"><?php echo $es_hoy ? 'Hoy' : CumpleanosWidget::mes_corto($emp['mes']); ?></span>
								<span class="bd-date-dia"><?php echo $emp['dia']; ?></span>
							</div>
						</div>
						<?php if (!empty($emp['correo'])) { ?>
							<a class="bd-btn" href="mailto:<?php echo CumpleanosWidget::e($emp['correo']); ?>?Subject=<?php echo rawurlencode('Feliz Cumpleaños'); ?>">
								<i class="fa fa-envelope-o"></i> Felicitar
							</a>
						<?php } ?>
					</div>
				<?php } ?>

			</div>
		</div>
	</section>
	<?php
}
