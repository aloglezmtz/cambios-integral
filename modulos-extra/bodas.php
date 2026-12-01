<?php
require_once "./App/Configuracion/config.php";
require_once 'Core/Bodas/class_bodas_cotizaciones.inc.php';
require_once 'Core/Reservas_Nacional/class_solicitudes_grupos.inc.php';
require_once 'Core/Principal.inc.php';


        /*
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        */
    

Conectar::seguridad();

$mensaje = "";
$tipo_mensaje = "";

if (isset($_POST['btn_guardar'])) {
    $cotizacion = new CotizacionBoda();
    
    // Preparar datos para la clase
    $datos = [
        'id_oficina' => $_SESSION['ses_oficina'] ?? 1,
        'id_agencia' => $_POST['id_agencia'] ?? 0,
        'id_usuario' => $_SESSION['identidad'] ?? 0,
        'destino' => $_POST['destino'],
        'fecha_llegada' => $_POST['fecha_llegada'],
        'noches' => $_POST['noches'],
        'categoria' => $_POST['categoria'],
        'plan' => $_POST['plan'],
        'habitaciones' => $_POST['habitaciones'],
        'costo_maximo' => $_POST['costo_maximo'],
        'peticiones' => $_POST['peticiones'],
        'salon' => $_POST['salon'] ?? '0',
        'capacidad' => $_POST['capacidad'],
        'dia_uso' => $_POST['dia_uso'],
        'hora_inicio' => $_POST['hora_inicio'],
        'duracion' => $_POST['duracion'],
        'tipo_montaje' => $_POST['tipo_montaje'],
        'servicios' => $_POST['servicios'],
        'nombre' => $_POST['nombre'],
        'correo' => $_POST['correo'],
        'telefono' => $_POST['telefono'],
        'tipo_evento' => $_POST['tipo_evento'],
        'tipo_ceremonia' => $_POST['tipo_ceremonia'],
        'id_hotel_preferente' => $_POST['id_hotel_preferente'] ?? 0,
        'origen' => 'Web Bodas',
        'evento' => '1',
    ];

    if ($cotizacion->guardar_cotizacion($datos)) {
        echo "<script>location.href='bodas.php?status=success';</script>";
        exit;
    } else {
        $mensaje = "Hubo un error al enviar tu solicitud. Por favor, intenta de nuevo.";
        $tipo_mensaje = "error";
    }
}

// Detectar mensaje de éxito tras redirección
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $mensaje = "¡Solicitud enviada con éxito! Nos pondremos en contacto contigo pronto.";
    $tipo_mensaje = "success";
}

// Lógica de Paginación y Listado
$pagina_actual = isset($_GET['p']) ? (int)$_GET['p'] : 1;
$por_pagina = 10;
$offset = ($pagina_actual - 1) * $por_pagina;

$id_oficina_list = $_SESSION['ses_oficina'] ?? 1;
$id_agencia_list = $_SESSION['ses_id_agencia'] ?? 0;

$cotizacion_list_obj = new CotizacionBoda();
$sol_grupos_obj = new Solicitud();
$solicitudes = $cotizacion_list_obj->obtener_cotizaciones($id_oficina_list, $id_agencia_list, $por_pagina, $offset);
$total_solicitudes = $cotizacion_list_obj->contar_total_cotizaciones($id_oficina_list, $id_agencia_list);
$total_paginas = ceil($total_solicitudes / $por_pagina);

$hoteles = $cotizacion_list_obj->obtener_hoteles();
// $agencias = $cotizacion_list_obj->obtener_agencias((int)($_SESSION['rol'] ?? 0)); // Comentado para usar AJAX
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <?php require_once "./App/metas.php"; ?>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

    <style>
        body { background-color: #fbf9f6; }
        .bd { font-family: 'Plus Jakarta Sans', sans-serif; color: #1b1c1a; max-width: 1720px; margin: 0 auto; padding: 16px 32px 40px; }
        .bd *, .bd *::before, .bd *::after { box-sizing: border-box; }
        .bd [hidden] { display: none !important; }
        .bd svg { display: block; flex-shrink: 0; }
        .bd a { text-decoration: none; }

        .bd-hero { position: relative; overflow: hidden; background: #fff; border-radius: 12px; padding: 28px 32px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 24px; box-shadow: 0 1px 2px rgba(27, 28, 26, .06); }
        .bd-hero::before { content: ""; position: absolute; right: -80px; top: -100px; width: 380px; height: 380px; border-radius: 50%; background: rgba(255, 214, 171, .25); filter: blur(60px); pointer-events: none; }
        .bd-hero::after { content: ""; position: absolute; right: 30%; bottom: -90px; width: 320px; height: 320px; border-radius: 50%; background: rgba(255, 218, 216, .3); filter: blur(60px); pointer-events: none; }
        .bd-hero > * { position: relative; z-index: 1; }
        .bd-titulo { font-family: 'Playfair Display', serif; font-size: 40px; font-weight: 600; color: #5d000e; letter-spacing: -.02em; line-height: 1.15; margin: 0; }
        .bd-sub { font-size: 14px; color: #584140; margin: 6px 0 0; max-width: 640px; line-height: 1.6; }
        .bd-hero-acc { display: flex; flex-direction: column; gap: 10px; min-width: 240px; }
        .bd-btn { font-family: inherit; font-size: 12px; font-weight: 600; letter-spacing: .02em; border: 0; border-radius: 4px; padding: 11px 18px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer; transition: background .15s, color .15s; }
        .bd-btn-gris { background: #eae8e5; color: #1b1c1a; }
        .bd-btn-gris:hover { background: #e4e2df; }
        .bd-btn-primario { background: #5d000e; color: #fff; box-shadow: 0 2px 6px rgba(93, 0, 14, .25); }
        .bd-btn-primario:hover { background: #80131e; }

        .bd-msg { display: flex; align-items: center; gap: 12px; padding: 14px 18px; border-radius: 10px; margin-bottom: 24px; font-size: 14px; font-weight: 600; }
        .bd-msg i { font-size: 20px; }
        .bd-msg-ok { background: #e6f4ea; color: #1e5c36; border: 1px solid #c7e5d0; }
        .bd-msg-error { background: #ffdad6; color: #93000a; border: 1px solid #f5b8b2; }

        .bd-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
        .bd-stat { background: #fff; border-radius: 8px; border-left: 4px solid #5d000e; padding: 16px 18px; box-shadow: 0 1px 2px rgba(27, 28, 26, .06); }
        .bd-stat.bd-s2 { border-left-color: #80131e; }
        .bd-stat.bd-s3 { border-left-color: #775836; }
        .bd-stat.bd-s4 { border-left-color: #3e4047; }
        .bd-stat-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .bd-stat-tit { font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #3e4047; }
        .bd-stat-ico { width: 30px; height: 30px; border-radius: 6px; display: flex; align-items: center; justify-content: center; background: #ffdad8; color: #5d000e; }
        .bd-s3 .bd-stat-ico { background: #ffd6ab; color: #775836; }
        .bd-s4 .bd-stat-ico { background: #e2e2ea; color: #3e4047; }
        .bd-stat-val { font-family: 'Playfair Display', serif; font-size: 32px; font-weight: 600; color: #1b1c1a; margin-top: 10px; line-height: 1.1; }
        .bd-stat-val.bd-texto { font-size: 22px; line-height: 1.3; padding: 4px 0; }
        .bd-stat-sub { font-size: 12px; color: #584140; margin-top: 6px; }

        .bd-panel { background: #fff; border-radius: 12px; box-shadow: 0 1px 2px rgba(27, 28, 26, .06); margin-bottom: 24px; }
        .bd-filtros { padding: 16px; }
        .bd-filtros-fila { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .bd-buscar { position: relative; flex: 1; min-width: 240px; }
        .bd-buscar svg { position: absolute; left: 12px; top: 50%; margin-top: -8px; color: #8b7170; }
        .bd-input, .bd-select { font-family: inherit; font-size: 13px; color: #1b1c1a; height: 40px; border: 1px solid #dfbfbe; border-radius: 4px; background-color: #fbf9f6; outline: none; transition: border-color .15s, box-shadow .15s; }
        .bd-input { width: 100%; padding: 0 14px 0 38px; }
        .bd-input:focus, .bd-select:focus { border-color: #80131e; box-shadow: 0 0 0 1px #80131e; }
        .bd-select { padding: 0 32px 0 12px; min-width: 200px; -webkit-appearance: none; -moz-appearance: none; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%238b7170' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; cursor: pointer; }
        .bd-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
        .bd-chip { font-family: inherit; font-size: 12px; font-weight: 600; border: 0; border-radius: 999px; padding: 5px 14px; background: #efeeeb; color: #584140; cursor: pointer; transition: background .15s, color .15s; }
        .bd-chip:hover { background: #e4e2df; }
        .bd-chip.bd-activo { background: #5d000e; color: #fff; }

        .bd-tabla-wrap { overflow-x: auto; }
        .bd-tabla { width: 100%; border-collapse: collapse; }
        .bd-tabla th { background: #f5f3f0; padding: 14px 16px; text-align: left; font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #584140; white-space: nowrap; }
        .bd-tabla th.bd-der { text-align: right; }
        .bd-tabla td { padding: 18px 16px; vertical-align: top; border-top: 1px solid #efeeeb; font-size: 13px; color: #1b1c1a; }
        .bd-tabla tbody tr:hover { background: #fbf9f6; }
        .bd-folio { font-weight: 700; color: #5d000e; font-size: 14px; }
        .bd-peq { font-size: 12px; color: #584140; margin-top: 3px; }
        .bd-agencia { display: inline-block; font-size: 11px; color: #775836; margin-top: 6px; }
        .bd-pareja { display: flex; gap: 12px; align-items: flex-start; }
        .bd-avatar { width: 34px; height: 34px; border-radius: 6px; background: #ffd6ab; color: #5d000e; font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .bd-pareja-nombre { font-family: 'Playfair Display', serif; font-size: 16px; font-weight: 600; line-height: 1.25; color: #1b1c1a; }
        .bd-destino { font-weight: 700; color: #1b1c1a; }
        .bd-hotel { font-size: 11px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: #775836; margin-top: 4px; }
        .bd-fecha { font-weight: 700; color: #1b1c1a; }
        .bd-dato { font-size: 12px; color: #584140; margin-top: 3px; }
        .bd-estatus { display: flex; flex-direction: column; gap: 6px; }
        .bd-estatus-fila { display: flex; align-items: center; gap: 8px; }
        .bd-estatus-lbl { width: 52px; font-size: 9px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: #8b7170; }
        .bd-badge { font-size: 10px; font-weight: 700; letter-spacing: .03em; text-transform: uppercase; padding: 3px 9px; border-radius: 999px; white-space: nowrap; }
        .bd-b-pend { background: #ffd6ab; color: #7a5b38; }
        .bd-b-ok { background: #e1f3e8; color: #1e5c36; }
        .bd-b-no { background: #ffdad6; color: #93000a; }
        .bd-chat { display: inline-flex; align-items: center; gap: 8px; background: #efeeeb; color: #5d000e; font-size: 11px; font-weight: 700; padding: 8px 14px; border-radius: 4px; white-space: nowrap; transition: background .15s, color .15s; }
        .bd-chat:hover, .bd-chat:focus { background: #5d000e; color: #fff; text-decoration: none; }
        .bd-sinprop { font-size: 11px; font-weight: 600; color: #8b7170; text-transform: uppercase; letter-spacing: .03em; }
        .bd-acciones { display: flex; justify-content: flex-end; gap: 8px; }
        .bd-icono { width: 34px; height: 34px; border-radius: 6px; border: 0; background: #f5f3f0; color: #5d000e; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background .15s, color .15s; }
        .bd-icono:hover, .bd-icono:focus { background: #5d000e; color: #fff; text-decoration: none; }
        .bd-vacio td { text-align: center; padding: 56px 16px; color: #8b7170; font-style: italic; font-size: 14px; }

        .bd-pie { padding: 16px; background: #f5f3f0; border-radius: 0 0 12px 12px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .bd-pie-txt { font-size: 12px; color: #584140; }
        .bd-pie-txt strong { color: #1b1c1a; font-weight: 700; }
        .bd-paginas { display: flex; align-items: center; gap: 4px; }
        .bd-pag { font-size: 12px; font-weight: 600; min-width: 32px; height: 32px; padding: 0 8px; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center; color: #584140; background: transparent; }
        a.bd-pag:hover { background: #e4e2df; color: #1b1c1a; }
        .bd-pag.bd-actual { background: #5d000e; color: #fff; }
        .bd-pag.bd-off { opacity: .4; }
        .bd-puntos { color: #8b7170; padding: 0 4px; font-size: 12px; }

        .bd-modal.hidden { display: none !important; }
        .bd-modal { position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 2000; overflow-y: auto; font-family: 'Plus Jakarta Sans', sans-serif; }
        .bd-modal *, .bd-modal *::before, .bd-modal *::after { box-sizing: border-box; }
        .bd-modal-fondo { position: fixed; top: 0; right: 0; bottom: 0; left: 0; background: rgba(27, 28, 26, .6); }
        .bd-modal-centro { position: relative; min-height: 100%; display: flex; align-items: center; justify-content: center; padding: 16px; }
        .bd-dialogo { position: relative; width: 100%; max-width: 1100px; background: #fbf9f6; border-radius: 14px; box-shadow: 0 20px 50px rgba(0, 0, 0, .3); }
        .bd-dialogo.bd-angosto { max-width: 860px; }
        .bd-dialogo-cab { background: #5d000e; color: #fff; padding: 22px 28px; border-radius: 14px 14px 0 0; display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; }
        .bd-dialogo-cab h3 { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 600; margin: 0; color: #fff; }
        .bd-dialogo-cab p { margin: 4px 0 0; font-size: 13px; color: #ffb3b1; }
        .bd-cerrar { background: transparent; border: 0; color: rgba(255, 255, 255, .8); font-size: 24px; line-height: 1; cursor: pointer; }
        .bd-cerrar:hover { color: #fff; }
        .bd-dialogo-cuerpo { padding: 28px; }
        .bd-cols { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
        .bd-sec-tit { display: flex; align-items: center; gap: 10px; font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #5d000e; margin: 0 0 14px; }
        .bd-sec-ico { width: 28px; height: 28px; border-radius: 6px; background: #ffdad8; color: #5d000e; display: flex; align-items: center; justify-content: center; font-size: 12px; }
        .bd-caja { background: #fff; border: 1px solid #efeeeb; border-radius: 10px; padding: 20px; display: flex; flex-direction: column; gap: 14px; margin-bottom: 18px; }
        .bd-caja-rosa { background: #fff5f4; border-color: #ffdad8; }
        .bd-par { display: flex; flex-direction: column; padding-bottom: 12px; border-bottom: 1px solid #f5f3f0; }
        .bd-par:last-child { border-bottom: 0; padding-bottom: 0; }
        .bd-par-lbl { font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #8b7170; }
        .bd-par-val { font-size: 16px; font-weight: 700; color: #1b1c1a; margin-top: 3px; }
        .bd-par-val.bd-vino { color: #80131e; }
        .bd-par-val.bd-verde { color: #1e5c36; }
        .bd-par-val.bd-grande { font-size: 24px; color: #5d000e; }
        .bd-dos { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .bd-contacto { display: flex; align-items: center; gap: 14px; padding-bottom: 12px; border-bottom: 1px solid #ffdad8; }
        .bd-contacto:last-child { border-bottom: 0; padding-bottom: 0; }
        .bd-contacto-ico { width: 38px; height: 38px; border-radius: 8px; background: #fff; color: #80131e; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .bd-nota-tit { text-align: center; font-size: 11px; font-weight: 700; letter-spacing: .2em; text-transform: uppercase; color: #8b7170; margin: 26px 0 12px; padding-top: 24px; border-top: 1px solid #efeeeb; }
        .bd-nota { background: #fff; border: 1px solid #efeeeb; border-radius: 10px; padding: 22px; font-size: 14px; font-style: italic; color: #584140; line-height: 1.7; }
        .bd-dialogo-pie { background: #f5f3f0; padding: 16px; text-align: center; border-radius: 0 0 14px 14px; display: flex; justify-content: center; gap: 10px; }

        .bd-form { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .bd-campo { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
        .bd-campo.bd-ancho { grid-column: span 3; }
        .bd-campo.bd-dobles { grid-column: span 2; }
        .bd-campo label { font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #584140; margin: 0; }
        .bd-campo .bd-input, .bd-campo .bd-select { padding: 0 12px; width: 100%; background-color: #fff; }
        .bd-campo textarea.bd-input { height: 84px; padding: 10px 12px; resize: vertical; }
        .bd-modal .ts-control { border-radius: 4px; border: 1px solid #dfbfbe; min-height: 40px; padding: 6px 12px; box-shadow: none; font-size: 13px; background: #fff; }
        .bd-modal .ts-wrapper.focus .ts-control { border-color: #80131e; box-shadow: 0 0 0 1px #80131e; }
        .bd-modal .ts-dropdown { border-radius: 6px; border: 1px solid #dfbfbe; font-size: 13px; }
        .bd-modal .ts-dropdown .active { background: #ffdad8; color: #5d000e; }

        @media (max-width: 1199px) {
            .bd-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .bd-cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .bd-form { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .bd-campo.bd-ancho { grid-column: span 2; }
            .bd-campo.bd-dobles { grid-column: span 2; }
        }
        @media (max-width: 767px) {
            .bd { padding: 12px 12px 32px; }
            .bd-hero { flex-direction: column; align-items: flex-start; padding: 20px; }
            .bd-hero-acc { width: 100%; }
            .bd-titulo { font-size: 32px; }
            .bd-stats, .bd-cols, .bd-form { grid-template-columns: minmax(0, 1fr); }
            .bd-campo.bd-ancho, .bd-campo.bd-dobles { grid-column: span 1; }
            .bd-select { width: 100%; }
            .bd-pie { flex-direction: column; align-items: flex-start; }
            .bd-dialogo-cuerpo { padding: 18px; }
        }
    </style>
</head>

<body>

    <?php require_once("App/Elementos/nav-principal.php"); ?>
    <?php require_once 'App/Mensajes/mensajes.php'; ?>

    <br/>
    <br/>
    <br/>

    <?php
        $meses_abrev = array(1 => "Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic");
        $cnt_pend = 0;
        $cnt_aten = 0;
        $cnt_canc = 0;
        $destinos = array();
        $hoteles_lista = array();
        $export_filas = array();

        foreach ($solicitudes as $s) {
            if ($s['estatus_imacop'] == 0) { $cnt_pend++; }
            elseif ($s['estatus_imacop'] == 1) { $cnt_aten++; }
            else { $cnt_canc++; }

            if (!empty($s['destino'])) {
                $destinos[$s['destino']] = (isset($destinos[$s['destino']]) ? $destinos[$s['destino']] : 0) + 1;
            }
            if (!empty($s['hotel_nombre'])) { $hoteles_lista[$s['hotel_nombre']] = true; }
        }

        $destinos_orden = $destinos;
        ksort($destinos_orden);
        ksort($hoteles_lista);
        arsort($destinos);
        $destino_top = count($destinos) > 0 ? key($destinos) : "Sin datos";

        $desde = count($solicitudes) > 0 ? $offset + 1 : 0;
        $hasta = $offset + count($solicitudes);
    ?>

    <div class="bd">

        <section class="bd-hero">
            <div>
                <h1 class="bd-titulo">Bodas Imacop</h1>
                <p class="bd-sub">Gestiona tus solicitudes de cotización para los eventos más memorables.</p>
            </div>
            <div class="bd-hero-acc">
                <button type="button" id="bd-descargar" class="bd-btn bd-btn-gris">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg>
                    Descargar Reporte
                </button>
                <button type="button" id="bd-nueva" class="bd-btn bd-btn-primario">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                    Nueva Solicitud de Boda
                </button>
            </div>
        </section>

        <?php if ($mensaje): ?>
            <div class="bd-msg <?php echo $tipo_mensaje == 'success' ? 'bd-msg-ok' : 'bd-msg-error'; ?>">
                <i class="fa <?php echo $tipo_mensaje == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                <span><?php echo $mensaje; ?></span>
            </div>
        <?php endif; ?>

        <section class="bd-stats">
            <div class="bd-stat">
                <div class="bd-stat-top">
                    <span class="bd-stat-tit">Solicitudes registradas</span>
                    <span class="bd-stat-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/><path d="M9 13h6M9 17h6"/></svg></span>
                </div>
                <div class="bd-stat-val"><?php echo $total_solicitudes; ?></div>
                <div class="bd-stat-sub">Total de cotizaciones de boda</div>
            </div>
            <div class="bd-stat bd-s2">
                <div class="bd-stat-top">
                    <span class="bd-stat-tit">Pendientes</span>
                    <span class="bd-stat-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                </div>
                <div class="bd-stat-val"><?php echo $cnt_pend; ?></div>
                <div class="bd-stat-sub">Por atender en esta página</div>
            </div>
            <div class="bd-stat bd-s3">
                <div class="bd-stat-top">
                    <span class="bd-stat-tit">Atendidas</span>
                    <span class="bd-stat-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg></span>
                </div>
                <div class="bd-stat-val"><?php echo $cnt_aten; ?></div>
                <div class="bd-stat-sub">Atendidas en esta página</div>
            </div>
            <div class="bd-stat bd-s4">
                <div class="bd-stat-top">
                    <span class="bd-stat-tit">Destino más solicitado</span>
                    <span class="bd-stat-ico"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></span>
                </div>
                <div class="bd-stat-val bd-texto"><?php echo htmlspecialchars($destino_top, ENT_QUOTES); ?></div>
                <div class="bd-stat-sub">Según esta página</div>
            </div>
        </section>

        <section class="bd-panel bd-filtros">
            <div class="bd-filtros-fila">
                <div class="bd-buscar">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="text" id="bd-buscar" class="bd-input" placeholder="Buscar por folio, novios, agencia u hotel..." autocomplete="off">
                </div>
                <select id="bd-destino" class="bd-select">
                    <option value="">Todos los destinos</option>
                    <?php foreach ($destinos_orden as $dest_nombre => $dest_n): ?>
                        <option value="<?php echo htmlspecialchars($dest_nombre, ENT_QUOTES); ?>"><?php echo htmlspecialchars($dest_nombre, ENT_QUOTES); ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="bd-hotel" class="bd-select">
                    <option value="">Todos los hoteles</option>
                    <?php foreach ($hoteles_lista as $hot_nombre => $hot_v): ?>
                        <option value="<?php echo htmlspecialchars($hot_nombre, ENT_QUOTES); ?>"><?php echo htmlspecialchars($hot_nombre, ENT_QUOTES); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="bd-chips" id="bd-chips">
                <button type="button" class="bd-chip bd-activo" data-f="all">Todas (<?php echo count($solicitudes); ?>)</button>
                <button type="button" class="bd-chip" data-f="0">Pendientes (<?php echo $cnt_pend; ?>)</button>
                <button type="button" class="bd-chip" data-f="1">Atendidas (<?php echo $cnt_aten; ?>)</button>
                <button type="button" class="bd-chip" data-f="2">Canceladas (<?php echo $cnt_canc; ?>)</button>
            </div>
        </section>

        <section class="bd-panel">
            <div class="bd-tabla-wrap">
                <table class="bd-tabla">
                    <thead>
                        <tr>
                            <th>Folio / Registro</th>
                            <th>Pareja / Contacto</th>
                            <th>Destino / Hotel</th>
                            <th>Fecha / Quórum</th>
                            <th>Estatus operativo</th>
                            <th>Propuestas</th>
                            <th class="bd-der">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="bd-cuerpo">
                        <?php if (empty($solicitudes)): ?>
                            <tr class="bd-vacio">
                                <td colspan="7">No hay solicitudes registradas actualmente.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($solicitudes as $sol): ?>
                                <?php
                                    $ts_ll = strtotime($sol['fecha_llegada']);
                                    $llegada_txt = $ts_ll ? date('d', $ts_ll) . " " . $meses_abrev[(int)date('n', $ts_ll)] . " " . date('Y', $ts_ll) : $sol['fecha_llegada'];
                                    $palabras = preg_split('/[\s&]+/', trim($sol['nombre']), -1, PREG_SPLIT_NO_EMPTY);
                                    $iniciales = count($palabras) > 0 ? mb_strtoupper(mb_substr($palabras[0], 0, 1)) . (isset($palabras[1]) ? mb_strtoupper(mb_substr($palabras[1], 0, 1)) : "") : "-";
                                    $hotel_txt = $sol['hotel_nombre'] ?? 'Sin hotel';
                                    $texto_busqueda = mb_strtolower($sol['id_grupo'] . " " . $sol['nombre'] . " " . ($sol['agencia_nombre'] ?? '') . " " . $sol['destino'] . " " . $hotel_txt . " " . ($sol['correo'] ?? '') . " " . $sol['telefono']);
                                    $est_imacop_txt = ($sol['estatus_imacop'] == 0) ? "Pendiente" : (($sol['estatus_imacop'] == 1) ? "Atendida" : "Cancelada");
                                    $export_filas[$sol['id_grupo']] = array(
                                        'folio' => $sol['id_grupo'],
                                        'llegada' => $sol['fecha_llegada'],
                                        'nombre' => $sol['nombre'],
                                        'correo' => $sol['correo'] ?? '',
                                        'telefono' => $sol['telefono'],
                                        'agencia' => $sol['agencia_nombre'] ?? '',
                                        'destino' => $sol['destino'],
                                        'hotel' => $hotel_txt,
                                        'noches' => $sol['noches'],
                                        'invitados' => $sol['capacidad'],
                                        'habitaciones' => $sol['habitaciones'],
                                        'estatus' => $est_imacop_txt
                                    );
                                ?>
                                <tr class="bd-fila" data-id="<?php echo (int)$sol['id_grupo']; ?>" data-estatus="<?php echo (int)$sol['estatus_imacop']; ?>" data-destino="<?php echo htmlspecialchars($sol['destino'], ENT_QUOTES); ?>" data-hotel="<?php echo htmlspecialchars($sol['hotel_nombre'] ?? '', ENT_QUOTES); ?>" data-texto="<?php echo htmlspecialchars($texto_busqueda, ENT_QUOTES); ?>">
                                    <td>
                                        <div class="bd-folio">#<?php echo $sol['id_grupo']; ?></div>
                                        <div class="bd-peq"><?php echo $llegada_txt; ?></div>
                                        <?php if (!empty($sol['agencia_nombre'])): ?>
                                            <span class="bd-agencia"><?php echo htmlspecialchars($sol['agencia_nombre'], ENT_QUOTES); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="bd-pareja">
                                            <div class="bd-avatar"><?php echo $iniciales; ?></div>
                                            <div>
                                                <div class="bd-pareja-nombre"><?php echo $sol['nombre']; ?></div>
                                                <?php if (!empty($sol['correo'])): ?>
                                                    <div class="bd-peq"><?php echo htmlspecialchars($sol['correo'], ENT_QUOTES); ?></div>
                                                <?php endif; ?>
                                                <div class="bd-peq"><i class="fa fa-phone" style="font-size:10px;"></i> <?php echo $sol['telefono']; ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="bd-destino"><?php echo $sol['destino']; ?></div>
                                        <div class="bd-hotel"><?php echo $hotel_txt; ?></div>
                                    </td>
                                    <td>
                                        <div class="bd-fecha"><?php echo $llegada_txt; ?></div>
                                        <div class="bd-dato"><?php echo (int)$sol['noches']; ?> Noches</div>
                                        <div class="bd-dato"><?php echo (int)$sol['capacidad']; ?> Invitados</div>
                                        <div class="bd-dato"><?php echo (int)$sol['habitaciones']; ?> Hab.</div>
                                    </td>
                                    <td>
                                        <div class="bd-estatus">
                                            <div class="bd-estatus-fila">
                                                <span class="bd-estatus-lbl">Imacop</span>
                                                <?php if ($sol['estatus_imacop'] == 0): ?><span class="bd-badge bd-b-pend">Pendiente</span>
                                                <?php elseif ($sol['estatus_imacop'] == 1): ?><span class="bd-badge bd-b-ok">Atendida</span>
                                                <?php else: ?><span class="bd-badge bd-b-no">Cancelada</span><?php endif; ?>
                                            </div>
                                            <div class="bd-estatus-fila">
                                                <span class="bd-estatus-lbl">Agencia</span>
                                                <?php if ($sol['estatus_agencia'] == 0): ?><span class="bd-badge bd-b-pend">Pendiente</span>
                                                <?php elseif ($sol['estatus_agencia'] == 1): ?><span class="bd-badge bd-b-ok">Aceptada</span>
                                                <?php else: ?><span class="bd-badge bd-b-no">Rechazada</span><?php endif; ?>
                                            </div>
                                            <div class="bd-estatus-fila">
                                                <span class="bd-estatus-lbl">Hotel</span>
                                                <?php if ($sol['estatus_hotel'] == 0): ?><span class="bd-badge bd-b-pend">Pendiente</span>
                                                <?php elseif ($sol['estatus_hotel'] == 1): ?><span class="bd-badge bd-b-ok">Propuesta OK</span>
                                                <?php else: ?><span class="bd-badge bd-b-no">Rechazada</span><?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                            $n_propuestas = $sol_grupos_obj->numero_propuestas((int)$sol['id_grupo']);
                                            if($n_propuestas > 0):
                                                $id_p_chat = $sol_grupos_obj->obtener_el_ultimo_id_de_propuesta_imacop((int)$sol['id_grupo']);
                                        ?>
                                            <a href="./Reservas_Nacional/ChatNegociacion?id_grupo=<?php echo $sol['id_grupo']; ?>&htl=<?php echo $sol['id_hotel_preferente']; ?>&id_propuesta=<?php echo $id_p_chat; ?>" class="bd-chat">
                                                <i class="fa fa-comments"></i> CHAT (<?php echo $n_propuestas; ?>)
                                            </a>
                                        <?php else: ?>
                                            <span class="bd-sinprop">Sin Propuestas</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="bd-acciones">
                                            <?php if (!empty($sol['correo'])): ?>
                                                <a href="mailto:<?php echo htmlspecialchars($sol['correo'], ENT_QUOTES); ?>" title="Enviar correo" class="bd-icono">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                                                </a>
                                            <?php endif; ?>
                                            <button type="button" onclick="verDetalles(<?php echo htmlspecialchars(json_encode($sol), ENT_QUOTES); ?>)" title="Ver Detalles" class="bd-icono">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="bd-vacio" id="bd-sin-resultados" hidden>
                                <td colspan="7">No se encontraron solicitudes con los filtros seleccionados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="bd-pie">
                <div class="bd-pie-txt">Mostrando <strong><?php echo $desde; ?></strong> a <strong><?php echo $hasta; ?></strong> de <strong><?php echo $total_solicitudes; ?></strong> solicitudes de boda</div>
                <?php if ($total_paginas > 1): ?>
                    <?php
                        $paginas_mostrar = array();
                        for ($pg = 1; $pg <= $total_paginas; $pg++) {
                            if ($pg == 1 || $pg == $total_paginas || abs($pg - $pagina_actual) <= 1) { $paginas_mostrar[] = $pg; }
                            elseif (end($paginas_mostrar) !== "...") { $paginas_mostrar[] = "..."; }
                        }
                    ?>
                    <div class="bd-paginas">
                        <?php if ($pagina_actual > 1): ?>
                            <a href="?p=<?php echo $pagina_actual - 1; ?>" class="bd-pag"><i class="fa fa-chevron-left" style="font-size:10px;"></i></a>
                        <?php else: ?>
                            <span class="bd-pag bd-off"><i class="fa fa-chevron-left" style="font-size:10px;"></i></span>
                        <?php endif; ?>

                        <?php foreach ($paginas_mostrar as $pg_item): ?>
                            <?php if ($pg_item === "..."): ?>
                                <span class="bd-puntos">...</span>
                            <?php elseif ($pg_item == $pagina_actual): ?>
                                <span class="bd-pag bd-actual"><?php echo $pg_item; ?></span>
                            <?php else: ?>
                                <a href="?p=<?php echo $pg_item; ?>" class="bd-pag"><?php echo $pg_item; ?></a>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if ($pagina_actual < $total_paginas): ?>
                            <a href="?p=<?php echo $pagina_actual + 1; ?>" class="bd-pag"><i class="fa fa-chevron-right" style="font-size:10px;"></i></a>
                        <?php else: ?>
                            <span class="bd-pag bd-off"><i class="fa fa-chevron-right" style="font-size:10px;"></i></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

    </div>

    <!-- MODAL DE DETALLES -->
    <div id="modalDetalles" class="bd-modal hidden">
        <div class="bd-modal-fondo" onclick="cerrarModal()"></div>
        <div class="bd-modal-centro">
            <div class="bd-dialogo">
                <div class="bd-dialogo-cab">
                    <div>
                        <h3 id="modalTitulo">Detalles de la Solicitud</h3>
                        <p id="modalID"></p>
                    </div>
                    <button type="button" onclick="cerrarModal()" class="bd-cerrar"><i class="fa fa-times-circle"></i></button>
                </div>

                <div class="bd-dialogo-cuerpo">
                    <div class="bd-cols">
                        <div>
                            <h4 class="bd-sec-tit"><span class="bd-sec-ico"><i class="fa fa-info-circle"></i></span> Información del Evento</h4>
                            <div class="bd-caja">
                                <div class="bd-par">
                                    <span class="bd-par-lbl">Destino</span>
                                    <span class="bd-par-val" id="detDestino"></span>
                                </div>
                                <div class="bd-par">
                                    <span class="bd-par-lbl">Hotel</span>
                                    <span class="bd-par-val bd-vino" id="detHotel"></span>
                                </div>
                                <div class="bd-dos">
                                    <div class="bd-par">
                                        <span class="bd-par-lbl">Llegada</span>
                                        <span class="bd-par-val" id="detFecha"></span>
                                    </div>
                                    <div class="bd-par">
                                        <span class="bd-par-lbl">Noches</span>
                                        <span class="bd-par-val" id="detNoches"></span>
                                    </div>
                                </div>
                                <div class="bd-par">
                                    <span class="bd-par-lbl">Habitaciones</span>
                                    <span class="bd-par-val" id="detHabitaciones"></span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="bd-sec-tit"><span class="bd-sec-ico"><i class="fa fa-heart"></i></span> Detalles de la Boda</h4>
                            <div class="bd-caja">
                                <div class="bd-par">
                                    <span class="bd-par-lbl">Tipo de Evento</span>
                                    <span class="bd-par-val" id="detTipoEvento"></span>
                                </div>
                                <div class="bd-par">
                                    <span class="bd-par-lbl">Ceremonia</span>
                                    <span class="bd-par-val" id="detCeremonia"></span>
                                </div>
                                <div class="bd-par">
                                    <span class="bd-par-lbl">Total Invitados</span>
                                    <span class="bd-par-val bd-grande" id="detInvitados"></span>
                                </div>
                                <div class="bd-par">
                                    <span class="bd-par-lbl">Presupuesto Estimado</span>
                                    <span class="bd-par-val bd-verde" id="detPresupuesto"></span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="bd-sec-tit"><span class="bd-sec-ico"><i class="fa fa-glass"></i></span> Recepción y Contacto</h4>
                            <div class="bd-caja bd-caja-rosa">
                                <div class="bd-contacto">
                                    <div class="bd-contacto-ico"><i class="fa fa-briefcase"></i></div>
                                    <div>
                                        <div class="bd-par-lbl">Agencia Solicitante</div>
                                        <div class="bd-par-val" style="font-size:15px;" id="detAgencia"></div>
                                    </div>
                                </div>
                                <div class="bd-contacto">
                                    <div class="bd-contacto-ico"><i class="fa fa-user"></i></div>
                                    <div>
                                        <div class="bd-par-lbl">Nombre Contacto / Novios</div>
                                        <div class="bd-par-val" style="font-size:15px;" id="detNombre"></div>
                                    </div>
                                </div>
                                <div class="bd-contacto">
                                    <div class="bd-contacto-ico"><i class="fa fa-phone"></i></div>
                                    <div>
                                        <div class="bd-par-lbl">WhatsApp / Teléfono</div>
                                        <div class="bd-par-val" id="detTelefono"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="bd-caja">
                                <div class="bd-dos">
                                    <div class="bd-par">
                                        <span class="bd-par-lbl">Montaje</span>
                                        <span class="bd-par-val" style="font-size:14px;" id="detMontaje"></span>
                                    </div>
                                    <div class="bd-par">
                                        <span class="bd-par-lbl">Hora</span>
                                        <span class="bd-par-val" style="font-size:14px;" id="detHora"></span>
                                    </div>
                                </div>
                                <div class="bd-par">
                                    <span class="bd-par-lbl">Otros Servicios</span>
                                    <span class="bd-par-val" style="font-size:13px; font-weight:500; font-style:italic;" id="detServicios"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bd-nota-tit">Notas y Peticiones Especiales</div>
                    <div class="bd-nota" id="detNotas"></div>
                </div>

                <div class="bd-dialogo-pie">
                    <button type="button" onclick="cerrarModal()" class="bd-btn bd-btn-gris">Cerrar Ventana</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL NUEVA SOLICITUD -->
    <div id="modalNueva" class="bd-modal hidden">
        <div class="bd-modal-fondo" id="bd-nueva-fondo"></div>
        <div class="bd-modal-centro">
            <div class="bd-dialogo bd-angosto">
                <form method="post" autocomplete="off">
                    <div class="bd-dialogo-cab">
                        <div>
                            <h3>Nueva Solicitud de Boda</h3>
                            <p>Cotización para parejas y coordinación hotelera</p>
                        </div>
                        <button type="button" class="bd-cerrar" id="bd-nueva-cerrar"><i class="fa fa-times-circle"></i></button>
                    </div>

                    <div class="bd-dialogo-cuerpo">
                        <?php
                            $campos_form = array(
                                array('nombre', 'Nombre contacto / novios', 'text', 'bd-dobles'),
                                array('telefono', 'WhatsApp / Teléfono', 'text', ''),
                                array('correo', 'Correo', 'email', 'bd-dobles'),
                                array('tipo_evento', 'Tipo de evento', 'text', ''),
                                array('tipo_ceremonia', 'Ceremonia', 'text', ''),
                                array('destino', 'Destino', 'text', ''),
                                array('fecha_llegada', 'Fecha de llegada', 'date', ''),
                                array('noches', 'Noches', 'number', ''),
                                array('habitaciones', 'Habitaciones', 'number', ''),
                                array('categoria', 'Categoría', 'text', ''),
                                array('plan', 'Plan', 'text', ''),
                                array('costo_maximo', 'Presupuesto máximo', 'text', ''),
                                array('capacidad', 'Total de invitados', 'number', ''),
                                array('dia_uso', 'Día de uso del salón', 'date', ''),
                                array('hora_inicio', 'Hora de inicio', 'time', ''),
                                array('duracion', 'Duración', 'text', ''),
                                array('tipo_montaje', 'Tipo de montaje', 'text', ''),
                            );
                        ?>
                        <div class="bd-form">
                            <div class="bd-campo bd-dobles">
                                <label for="id_agencia">Agencia</label>
                                <select id="id_agencia" name="id_agencia">
                                    <?php if ((int)$id_agencia_list > 0): ?>
                                        <option value="<?php echo (int)$id_agencia_list; ?>" selected><?php echo htmlspecialchars((isset($solicitudes[0]['agencia_nombre']) && $solicitudes[0]['agencia_nombre'] != '') ? $solicitudes[0]['agencia_nombre'] : 'Mi agencia', ENT_QUOTES); ?></option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="bd-campo">
                                <label for="id_hotel_preferente">Hotel preferente</label>
                                <select id="id_hotel_preferente" name="id_hotel_preferente">
                                    <option value="">Seleccione un hotel</option>
                                    <?php foreach ($hoteles as $hotel): ?>
                                        <option value="<?php echo (int)$hotel['id_hotel']; ?>"><?php echo htmlspecialchars($hotel['nombre'], ENT_QUOTES); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <?php foreach ($campos_form as $campo): ?>
                                <div class="bd-campo <?php echo $campo[3]; ?>">
                                    <label for="f_<?php echo $campo[0]; ?>"><?php echo $campo[1]; ?></label>
                                    <input type="<?php echo $campo[2]; ?>" id="f_<?php echo $campo[0]; ?>" name="<?php echo $campo[0]; ?>" class="bd-input">
                                </div>
                            <?php endforeach; ?>

                            <div class="bd-campo">
                                <label for="f_salon">Requiere salón</label>
                                <select id="f_salon" name="salon" class="bd-select">
                                    <option value="0">No</option>
                                    <option value="1">Sí</option>
                                </select>
                            </div>
                            <div class="bd-campo bd-ancho">
                                <label for="f_servicios">Otros servicios</label>
                                <textarea id="f_servicios" name="servicios" class="bd-input"></textarea>
                            </div>
                            <div class="bd-campo bd-ancho">
                                <label for="f_peticiones">Notas y peticiones especiales</label>
                                <textarea id="f_peticiones" name="peticiones" class="bd-input"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bd-dialogo-pie">
                        <button type="button" class="bd-btn bd-btn-gris" id="bd-nueva-cancelar">Cancelar</button>
                        <button type="submit" name="btn_guardar" value="1" class="bd-btn bd-btn-primario">Enviar Solicitud</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Inicializar Tom Select
        new TomSelect("#id_hotel_preferente", {
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            },
            placeholder: "Buscar hotel...",
            maxOptions: 1000,
        });

        new TomSelect("#id_agencia", {
            valueField: 'id',
            labelField: 'nombre',
            searchField: 'nombre',
            placeholder: "Escribe el nombre de la agencia...",
            load: function(query, callback) {
                if (!query.length) return callback();
                var url = 'ajax_buscar_agencias.php?q=' + encodeURIComponent(query);
                fetch(url)
                    .then(response => response.json())
                    .then(json => {
                        callback(json);
                    }).catch(() => {
                        callback();
                    });
            },
            render: {
                option: function(item, escape) {
                    return `<div>
                                <span class="font-bold">${escape(item.nombre)}</span>
                                ${item.estatus == '0' ? '<span class="text-rose-400 text-[10px] ml-2">(Inactiva)</span>' : ''}
                            </div>`;
                },
                item: function(item, escape) {
                    return `<div>${escape(item.nombre)}</div>`;
                }
            }
        });

        function verDetalles(data) {
            console.log(data);
            document.getElementById('modalID').innerText = 'ID Grupo: #' + data.id_grupo;
            document.getElementById('detNombre').innerText = data.nombre;
            document.getElementById('detAgencia').innerText = data.agencia_nombre || 'No especificada';
            document.getElementById('detDestino').innerText = data.destino;
            document.getElementById('detHotel').innerText = data.hotel_nombre || 'No especificado';
            document.getElementById('detFecha').innerText = data.fecha_llegada;
            document.getElementById('detNoches').innerText = data.noches;
            document.getElementById('detHabitaciones').innerText = data.habitaciones;
            document.getElementById('detTipoEvento').innerText = data.tipo_evento;
            document.getElementById('detCeremonia').innerText = data.tipo_ceremonia;
            document.getElementById('detInvitados').innerText = data.capacidad;
            document.getElementById('detPresupuesto').innerText = data.costo_maximo || 'No especificado';
            document.getElementById('detMontaje').innerText = data.tipo_montaje;
            document.getElementById('detHora').innerText = data.hora_inicio;
            document.getElementById('detServicios').innerText = data.servicios || 'Ninguno';
            document.getElementById('detTelefono').innerText = data.telefono;
            document.getElementById('detNotas').innerText = data.peticiones || 'Sin notas adicionales.';

            document.getElementById('modalDetalles').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function cerrarModal() {
            document.getElementById('modalDetalles').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Cerrar con escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') cerrarModal();
        });
    </script>

    <script>
        (function () {
            var filas = [].slice.call(document.querySelectorAll('.bd-fila'));
            var campoBuscar = document.getElementById('bd-buscar');
            var selDestino = document.getElementById('bd-destino');
            var selHotel = document.getElementById('bd-hotel');
            var chips = [].slice.call(document.querySelectorAll('#bd-chips .bd-chip'));
            var sinResultados = document.getElementById('bd-sin-resultados');
            var estado = 'all';
            var datosExport = <?php echo ($json_export = json_encode($export_filas)) ? $json_export : '{}'; ?>;

            function normalizar(t) {
                return String(t || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            }

            function filtrar() {
                var q = normalizar(campoBuscar.value.trim());
                var dest = selDestino.value;
                var hot = selHotel.value;
                var visibles = 0;
                filas.forEach(function (f) {
                    var ok = true;
                    if (estado !== 'all' && f.getAttribute('data-estatus') !== estado) { ok = false; }
                    if (ok && dest !== '' && f.getAttribute('data-destino') !== dest) { ok = false; }
                    if (ok && hot !== '' && f.getAttribute('data-hotel') !== hot) { ok = false; }
                    if (ok && q !== '' && normalizar(f.getAttribute('data-texto')).indexOf(q) === -1) { ok = false; }
                    f.hidden = !ok;
                    if (ok) { visibles++; }
                });
                if (sinResultados) { sinResultados.hidden = visibles !== 0; }
            }

            function descargar() {
                var cab = ['Folio', 'Fecha de llegada', 'Novios / Contacto', 'Correo', 'Teléfono', 'Agencia', 'Destino', 'Hotel', 'Noches', 'Invitados', 'Habitaciones', 'Estatus Imacop'];
                var lineas = [cab];
                filas.forEach(function (f) {
                    if (f.hidden) { return; }
                    var d = datosExport[f.getAttribute('data-id')];
                    if (!d) { return; }
                    lineas.push([d.folio, d.llegada, d.nombre, d.correo, d.telefono, d.agencia, d.destino, d.hotel, d.noches, d.invitados, d.habitaciones, d.estatus]);
                });
                var csv = lineas.map(function (l) {
                    return l.map(function (c) { return '"' + String(c === null || c === undefined ? '' : c).replace(/"/g, '""') + '"'; }).join(',');
                }).join('\r\n');
                var blob = new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8;' });
                var enlace = document.createElement('a');
                enlace.href = URL.createObjectURL(blob);
                enlace.download = 'bodas_' + new Date().toISOString().slice(0, 10) + '.csv';
                document.body.appendChild(enlace);
                enlace.click();
                document.body.removeChild(enlace);
                setTimeout(function () { URL.revokeObjectURL(enlace.href); }, 1000);
            }

            var modalNueva = document.getElementById('modalNueva');
            function abrirNueva() {
                modalNueva.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
            function cerrarNueva() {
                modalNueva.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            campoBuscar.addEventListener('input', filtrar);
            selDestino.addEventListener('change', filtrar);
            selHotel.addEventListener('change', filtrar);
            chips.forEach(function (c) {
                c.addEventListener('click', function () {
                    chips.forEach(function (o) { o.classList.remove('bd-activo'); });
                    c.classList.add('bd-activo');
                    estado = c.getAttribute('data-f');
                    filtrar();
                });
            });
            document.getElementById('bd-descargar').addEventListener('click', descargar);
            document.getElementById('bd-nueva').addEventListener('click', abrirNueva);
            document.getElementById('bd-nueva-cerrar').addEventListener('click', cerrarNueva);
            document.getElementById('bd-nueva-cancelar').addEventListener('click', cerrarNueva);
            document.getElementById('bd-nueva-fondo').addEventListener('click', cerrarNueva);
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { cerrarNueva(); } });
        })();
    </script>

    <!-- Gadgets y scripts existentes -->
    <?php require_once('gadgets.php'); ?>
    <?php
    require_once "./App/scripts.php";
    require_once 'gadget_scripts.php';
    ?>

</body>

</html>