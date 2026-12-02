<?php
	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Ventas/class_agentes_cumpleanos.inc.php';

Conectar::Seguridad_Modular();
if (Helper::buscar_valor_en_array($_SESSION['mis_privilegios'], 27) === false) {
	echo "<script>javascript:history.back(1)</script>";
	exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<?php require_once "../../App/metas.php"; ?>
	<link rel="stylesheet" href="<?php echo dominio; ?>/css/cumpleanos.css?v=<?php echo date('Ymd'); ?>">
</head>
<body>
	<?php
		require("../../App/Elementos/nav-modulos.php"); #navegador
	?>

	<main class="cal-page">

		<!-- Encabezado -->
		<div class="cal-box cal-header">
			<div class="cal-header-l">
				<div class="cal-header-ico">🎉</div>
				<div>
					<h1 class="cal-h1">Calendario de Cumpleaños</h1>
					<p class="cal-h1-sub">Consulta las fechas especiales del equipo y de las agencias, mes por mes.</p>
				</div>
			</div>
			<div class="cal-tabs" role="group" aria-label="Tipo de vista">
				<button type="button" class="cal-tab is-active" data-modo="cal">Vista Calendario</button>
				<button type="button" class="cal-tab" data-modo="lista">Lista Cronológica</button>
				<button type="button" class="cal-tab" data-modo="prox">Próximos 30 días</button>
			</div>
		</div>

		<!-- Métricas -->
		<section class="cal-metrics" id="cal_metrics" aria-label="Resumen"></section>

		<!-- Barra de mes y filtros -->
		<div class="cal-box cal-bar">
			<div class="cal-nav">
				<button type="button" class="cal-nav-btn" id="b_prev" aria-label="Mes anterior">&#8249;</button>
				<span class="cal-nav-mes" id="t_mes" aria-live="polite"></span>
				<button type="button" class="cal-nav-btn" id="b_sig" aria-label="Mes siguiente">&#8250;</button>
				<button type="button" class="cal-hoy-btn" id="b_hoy">Hoy</button>
			</div>
			<div class="cal-filters">
				<select id="f_agencia" class="cal-input" aria-label="Filtrar por agencia">
					<option value="">Todas las agencias</option>
				</select>
				<input type="text" id="f_buscar" class="cal-input" placeholder="Buscar por nombre..." aria-label="Buscar por nombre">
			</div>
		</div>

		<div id="cal_aviso"></div>

		<!-- Calendario + lateral -->
		<div class="cal-layout">
			<div id="cal_main"></div>

			<aside class="cal-side" aria-label="Celebraciones">
				<div class="cal-side-card" id="cal_detalle" style="display:none;"></div>

				<div class="cal-side-card">
					<div class="cal-side-head">
						<h2 class="cal-side-title" id="t_side">Celebraciones</h2>
						<span class="cal-side-tag">Cronológico</span>
					</div>
					<div class="cal-list" id="l_mes"></div>
				</div>

				<div class="cal-legend">
					<h3>Leyenda</h3>
					<div><span class="cal-dot" style="background:#ec4899;"></span> Cumpleaños</div>
					<div><span class="cal-dot" style="background:#e11d48;"></span> Día actual</div>
					<div><span class="cal-dot" style="background:#fdba74;"></span> Día seleccionado</div>
				</div>
			</aside>
		</div>

	</main>

	<?php	require_once('../../App/Mensajes/mensajes.php');	?>
	<?php	require_once('../../gadgets_modulos.php');	?>
	<?php require_once "../../App/scripts.php"; ?>

	<script>
		(function () {
			'use strict';

			// Ruta del ajax (misma que ya usabas; absoluta para que no dependa de la URL amigable)
			var URL_DATOS = '<?php echo dominio; ?>/Core/Ajax/ajax_cumpleanos_calendario.php';

			var MESES = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
			var MES3 = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
			var DOW = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
			var TONOS = ['pink', 'purple', 'emerald', 'amber', 'indigo'];

			var datos = [];
			var hoy = new Date(); hoy.setHours(0, 0, 0, 0);
			var vista = { anio: hoy.getFullYear(), mes: hoy.getMonth() };
			var seleccion = null;
			var modo = 'cal';

			function el(id) { return document.getElementById(id); }
			function esc(s) {
				return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
					return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
				});
			}
			function norm(s) { return String(s || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase(); }
			function bisiesto(y) { return (y % 4 === 0 && y % 100 !== 0) || y % 400 === 0; }
			function nombreCompleto(p) { return ((p.nombre || '') + ' ' + (p.apellido || '')).trim(); }
			function iniciales(p) {
				var n = nombreCompleto(p).split(/\s+/);
				return ((n[0] || '').charAt(0) + (n[1] || '').charAt(0)).toUpperCase();
			}
			function diaEfectivo(p, anio) { return (p.mes === 2 && p.dia === 29 && !bisiesto(anio)) ? 28 : p.dia; }
			function fechaTxt(f) { return f.getDate() + ' ' + MES3[f.getMonth()]; }
			function dif(f) { return Math.round((f - hoy) / 86400000); }

			function normalizar(p) {
				p.mes = parseInt(p.mes, 10);
				p.dia = parseInt(p.dia, 10);
				p.anio = parseInt(p.anio, 10);
				p.agencia = p.agencia || 'Sin agencia';
				return p;
			}

			function filtrados() {
				var ag = el('f_agencia').value;
				var q = norm(el('f_buscar').value.trim());
				return datos.filter(function (p) {
					if (ag && p.agencia !== ag) return false;
					if (q && norm(nombreCompleto(p) + ' ' + p.agencia).indexOf(q) === -1) return false;
					return true;
				});
			}

			function cumplesDe(lista, f) {
				var a = f.getFullYear(), m = f.getMonth() + 1, d = f.getDate();
				return lista.filter(function (p) { return p.mes === m && diaEfectivo(p, a) === d; });
			}

			function proxima(p) {
				var y = hoy.getFullYear();
				var f = new Date(y, p.mes - 1, diaEfectivo(p, y));
				if (f < hoy) { y++; f = new Date(y, p.mes - 1, diaEfectivo(p, y)); }
				return { fecha: f, dias: dif(f) };
			}

			/* ---------- Piezas ---------- */

			function itemHTML(p, fecha, idx, detalle) {
				var dias = dif(fecha);
				var esHoy = dias === 0;
				var cuando = '';
				if (esHoy) cuando = '<span class="cal-item-cuando" style="color:#e11d48;">¡Cumpleaños el día de hoy!</span>';
				else if (dias === 1) cuando = '<span class="cal-item-cuando">Cumple mañana</span>';
				else if (dias > 1 && dias <= 30) cuando = '<span class="cal-item-cuando">Cumple en ' + dias + ' días</span>';

				var extra = '';
				if (detalle) {
					extra += '<p class="cal-item-sub">Agente: ' + esc(p.agente || '-') + '</p>';
					if (p.correo) extra += '<a class="cal-item-link" href="mailto:' + esc(p.correo) + '?Subject=' + encodeURIComponent('Feliz Cumpleaños') + '">' + esc(p.correo) + '</a><br>';
					if (p.telefono) extra += '<span class="cal-item-sub">' + esc(p.telefono) + '</span><br>';
				}
				return '<div class="cal-item' + (esHoy ? ' es-hoy' : '') + '">' +
					'<div class="cal-av bd-tone-' + (esHoy ? 'pink' : TONOS[idx % 5]) + '">' + esc(iniciales(p)) + '<i>🎂</i></div>' +
					'<div class="cal-item-txt"><div class="cal-item-row"><span class="cal-item-nom" title="' + esc(nombreCompleto(p)) + '">' + esc(nombreCompleto(p)) + '</span>' +
					(esHoy ? '<span class="cal-item-hoy">HOY</span>' : '<span class="cal-item-fecha">' + fechaTxt(fecha) + '</span>') + '</div>' +
					'<p class="cal-item-sub">' + esc(p.agencia) + '</p>' + extra + cuando + '</div></div>';
			}

			function itemsMes(lista, y, m) {
				var items = lista.filter(function (p) { return p.mes === m + 1; }).map(function (p) {
					return { p: p, fecha: new Date(y, m, diaEfectivo(p, y)) };
				});
				items.sort(function (a, b) { return a.fecha - b.fecha || nombreCompleto(a.p).localeCompare(nombreCompleto(b.p)); });
				return items;
			}

			/* ---------- Render ---------- */

			function renderMetricas(lista) {
				var delMes = lista.filter(function (p) { return p.mes === vista.mes + 1; }).length;
				var prox = lista.filter(function (p) { return proxima(p).dias <= 30; }).length;
				var hoyL = cumplesDe(lista, hoy);

				var hoyHTML;
				if (hoyL.length) {
					hoyHTML = '<span class="cal-metric-val">' + esc(nombreCompleto(hoyL[0])) + '</span>' +
						'<span class="cal-metric-sub">' + esc(hoyL[0].agencia) + (hoyL.length > 1 ? ' · y ' + (hoyL.length - 1) + ' más' : '') + '</span>';
				} else {
					hoyHTML = '<span class="cal-metric-val">Nadie hoy</span><span class="cal-metric-sub">Sin cumpleaños en la fecha actual</span>';
				}

				el('cal_metrics').innerHTML =
					'<div class="cal-metric"><div><span class="cal-metric-lbl">Cumpleaños en ' + MESES[vista.mes] + '</span>' +
					'<span class="cal-metric-val">' + delMes + (delMes === 1 ? ' persona' : ' personas') + '</span></div><div class="cal-metric-ico">🎂</div></div>' +
					'<div class="cal-metric"><div><span class="cal-metric-lbl">Próximos 30 días</span>' +
					'<span class="cal-metric-val">' + prox + (prox === 1 ? ' celebración' : ' celebraciones') + '</span></div><div class="cal-metric-ico">🎈</div></div>' +
					'<div class="cal-metric cal-metric--hoy"><div><span class="cal-metric-lbl">¡Cumpleañero de hoy!</span>' + hoyHTML + '</div><div class="cal-metric-ico">🥳</div></div>';
			}

			function renderGrid(lista) {
				var y = vista.anio, m = vista.mes;
				var offset = (new Date(y, m, 1).getDay() + 6) % 7;
				var diasMes = new Date(y, m + 1, 0).getDate();
				var celdas = Math.ceil((offset + diasMes) / 7) * 7;

				var h = '<div class="cal-box"><div class="cal-dows">';
				DOW.forEach(function (d, i) { h += '<div' + (i > 4 ? ' class="fin"' : '') + '>' + d + '</div>'; });
				h += '</div><div class="cal-grid">';

				for (var c = 0; c < celdas; c++) {
					var f = new Date(y, m, 1 - offset + c);
					var fuera = f.getMonth() !== m;
					var dow = f.getDay();
					var l = cumplesDe(lista, f);
					var cls = 'cal-cell';
					if (fuera) cls += ' fuera';
					if (dow === 0 || dow === 6) cls += ' fin';
					if (f.getTime() === hoy.getTime()) cls += ' hoy';
					if (seleccion === f.getTime()) cls += ' sel';

					var num = f.getDate();
					if (f.getTime() === hoy.getTime()) num = 'Hoy ' + num;
					else if (fuera && f.getDate() === 1) num = '1 ' + MES3[f.getMonth()];

					h += '<div class="' + cls + '" data-t="' + f.getTime() + '" role="button" tabindex="0" aria-label="' + f.getDate() + ' de ' + MESES[f.getMonth()] + (l.length ? ', ' + l.length + ' cumpleaños' : '') + '">';
					h += '<span class="cal-num">' + num + '</span>';
					if (l.length) h += '<span class="cal-cuenta">🎂 ' + l.length + '</span>';
					for (var k = 0; k < l.length && k < 2; k++) {
						h += '<div class="cal-ev cal-ev--' + (k % 5) + '"><b>🎂 ' + esc(nombreCompleto(l[k])) + '</b><small>' + esc(l[k].agencia) + '</small></div>';
					}
					if (l.length > 2) h += '<div class="cal-mas">+' + (l.length - 2) + ' más</div>';
					h += '</div>';
				}
				h += '</div></div>';
				return h;
			}

			function renderMain(lista) {
				var h = '';
				if (modo === 'cal') {
					h = renderGrid(lista);
				} else if (modo === 'lista') {
					var items = itemsMes(lista, vista.anio, vista.mes);
					h = '<div class="cal-box cal-lista-main"><div class="cal-side-head"><h2 class="cal-side-title">Cumpleaños de ' + MESES[vista.mes] + ' ' + vista.anio + '</h2><span class="cal-side-tag">' + items.length + '</span></div><div class="cal-list">' +
						(items.length ? items.map(function (x, i) { return itemHTML(x.p, x.fecha, i, true); }).join('') : '<div class="cal-vacio">No hay cumpleaños este mes.</div>') + '</div></div>';
				} else {
					var prox = lista.map(function (p) { var n = proxima(p); return { p: p, fecha: n.fecha, dias: n.dias }; })
						.filter(function (x) { return x.dias <= 30; })
						.sort(function (a, b) { return a.dias - b.dias || nombreCompleto(a.p).localeCompare(nombreCompleto(b.p)); });
					h = '<div class="cal-box cal-lista-main"><div class="cal-side-head"><h2 class="cal-side-title">Próximos 30 días</h2><span class="cal-side-tag">' + prox.length + '</span></div><div class="cal-list">' +
						(prox.length ? prox.map(function (x, i) { return itemHTML(x.p, x.fecha, i, true); }).join('') : '<div class="cal-vacio">No hay cumpleaños en los próximos 30 días.</div>') + '</div></div>';
				}
				el('cal_main').innerHTML = h;
			}

			function renderLateral(lista) {
				el('t_side').textContent = 'Celebraciones de ' + MESES[vista.mes];
				var items = itemsMes(lista, vista.anio, vista.mes);
				el('l_mes').innerHTML = items.length
					? items.map(function (x, i) { return itemHTML(x.p, x.fecha, i, false); }).join('')
					: '<div class="cal-vacio">Sin cumpleaños en este mes.</div>';

				var box = el('cal_detalle');
				if (seleccion === null) { box.style.display = 'none'; return; }
				var f = new Date(seleccion);
				var l = cumplesDe(lista, f);
				box.innerHTML = '<div class="cal-side-head"><h2 class="cal-side-title">' + f.getDate() + ' de ' + MESES[f.getMonth()] + '</h2><span class="cal-side-tag">Detalle del día</span></div><div class="cal-list">' +
					(l.length ? l.map(function (p, i) { return itemHTML(p, f, i, true); }).join('') : '<div class="cal-vacio">Sin cumpleaños este día.</div>') + '</div>';
				box.style.display = 'block';
			}

			function renderTodo() {
				el('t_mes').textContent = MESES[vista.mes] + ' ' + vista.anio;
				var tabs = document.querySelectorAll('.cal-tab');
				for (var i = 0; i < tabs.length; i++) {
					tabs[i].classList.toggle('is-active', tabs[i].getAttribute('data-modo') === modo);
				}
				var lista = filtrados();
				renderMetricas(lista);
				renderMain(lista);
				renderLateral(lista);
			}

			function cargarAgencias() {
				var nombres = [];
				datos.forEach(function (p) { if (nombres.indexOf(p.agencia) === -1) nombres.push(p.agencia); });
				nombres.sort(function (a, b) { return a.localeCompare(b); });
				var sel = el('f_agencia');
				nombres.forEach(function (n) {
					var o = document.createElement('option');
					o.value = n; o.textContent = n;
					sel.appendChild(o);
				});
			}

			function elegirDia(celda) {
				if (!celda) return;
				seleccion = parseInt(celda.getAttribute('data-t'), 10);
				var f = new Date(seleccion);
				if (f.getMonth() !== vista.mes) { vista = { anio: f.getFullYear(), mes: f.getMonth() }; }
				renderTodo();
			}

			/* ---------- Eventos ---------- */

			el('b_prev').addEventListener('click', function () { vista.mes--; if (vista.mes < 0) { vista.mes = 11; vista.anio--; } renderTodo(); });
			el('b_sig').addEventListener('click', function () { vista.mes++; if (vista.mes > 11) { vista.mes = 0; vista.anio++; } renderTodo(); });
			el('b_hoy').addEventListener('click', function () { vista = { anio: hoy.getFullYear(), mes: hoy.getMonth() }; seleccion = hoy.getTime(); renderTodo(); });
			el('f_agencia').addEventListener('change', renderTodo);
			el('f_buscar').addEventListener('input', renderTodo);

			document.querySelector('.cal-tabs').addEventListener('click', function (e) {
				var b = e.target.closest('.cal-tab');
				if (!b) return;
				modo = b.getAttribute('data-modo');
				renderTodo();
			});

			el('cal_main').addEventListener('click', function (e) { elegirDia(e.target.closest('.cal-cell')); });
			el('cal_main').addEventListener('keydown', function (e) {
				if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); elegirDia(e.target.closest('.cal-cell')); }
			});

			/* ---------- Arranque: se dibuja el mes YA y los datos llegan después ---------- */

			renderTodo();

			fetch(URL_DATOS, { credentials: 'same-origin' })
				.then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
				.then(function (r) {
					datos = Array.isArray(r) ? r.map(normalizar) : [];
					cargarAgencias();
					renderTodo();
				})
				.catch(function (err) {
					el('cal_aviso').innerHTML = '<div class="cal-aviso">No se pudieron cargar los cumpleaños (' + esc(err.message) + '). El calendario sigue disponible.</div>';
				});
		})();
	</script>
	<?php	require_once('../../gadget_scripts_modulos.php');	?>
</body>
</html>
