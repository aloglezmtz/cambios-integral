<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once "../../App/Configuracion/config.php";

// === ELIMINAR REGISTROS ===
$eliminar = $_GET['eliminar'] ?? null;

if ($eliminar != "") {

  $crud = new Crud();
  $crud
    ->delete()
    ->from("carga_de_imagenes")
     ->where("id_imagen = '$eliminar'")
     ->execute();
    header("Location: CargaImagenesMinutoImc");
    exit;
}

if (!empty($_POST['seleccionados'])) {

    $ids = implode(",", array_map('intval', $_POST['seleccionados']));

    $crud = new Crud();
    $crud
        ->delete()
        ->from("carga_de_imagenes")
         ->where("id_imagen IN ($ids)")
         ->execute();
    header("Location: CargaImagenesMinutoImc");
    exit;
} 

// Evitar "A session had already been started"
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// === EDITAR IMAGEN (fechas y/o imagen nueva) ===
$id_editar_post = isset($_POST['id_editar']) ? (int)$_POST['id_editar'] : 0;
if ($_SERVER["REQUEST_METHOD"] === "POST" && $id_editar_post > 0) {
    if (session_status() === PHP_SESSION_NONE) session_start();

    $fecha_inicio = (($_POST['fecha_inicio'] ?? '') !== '') ? $_POST['fecha_inicio'] : null;
    $fecha_final  = (($_POST['fecha_final'] ?? '') !== '') ? $_POST['fecha_final'] : null;
    $id_usuario_accion = $_SESSION['identidad'] ?? ($_POST['id_usuario_accion'] ?? null);

    $re_fecha = '/^\d{4}-\d{2}-\d{2}$/';
    if (($fecha_inicio !== null && !preg_match($re_fecha, $fecha_inicio)) ||
        ($fecha_final !== null && !preg_match($re_fecha, $fecha_final))) {
        echo "<script>window.location='CargaImagenesMinutoImc?error=1';</script>";
        exit;
    }

    try {
        $crud = new Crud();
        $res_orig = $crud->select("*")->from("carga_de_imagenes")->where("id_imagen = '$id_editar_post'")->execute();
        $orig = $crud->listar($res_orig);
        if (!is_array($orig) || empty($orig)) {
            echo "<script>window.location='CargaImagenesMinutoImc?error=1';</script>";
            exit;
        }
        $orig = $orig[0];
        $ruta_bd = $orig['ruta'];
        $fecha_creacion = $orig['fecha_creacion'] ?? date("Y-m-d H:i:s");

        // Imagen nueva (opcional): si no se elige, se conserva la actual
        $archivo = $_FILES['banner'] ?? null;
        if ($archivo && $archivo['error'] !== UPLOAD_ERR_NO_FILE) {
            $tipos_permitidos = ["image/jpeg", "image/png", "image/gif", "image/webp"];
            if ($archivo['error'] !== 0) {
                echo "<script>window.location='CargaImagenesMinutoImc?error_subida=1';</script>"; exit;
            }
            if (!in_array($archivo['type'], $tipos_permitidos)) {
                echo "<script>window.location='CargaImagenesMinutoImc?error_tipo=1';</script>"; exit;
            }
            if ($archivo['size'] > 10 * 1024 * 1024) {
                echo "<script>window.location='CargaImagenesMinutoImc?error_tamano=1';</script>"; exit;
            }
            $ruta_base = $_SERVER['DOCUMENT_ROOT'] . "/Upload/CargaImagenes1Minuto/";
            if (!is_dir($ruta_base)) mkdir($ruta_base, 0777, true);
            $nombre_unico = uniqid("carga_de_imagenes_", true) . "_" . basename($archivo['name']);
            if (!move_uploaded_file($archivo['tmp_name'], $ruta_base . $nombre_unico)) {
                echo "<script>window.location='CargaImagenesMinutoImc?error_move=1';</script>"; exit;
            }
            $ruta_bd = "Upload/CargaImagenes1Minuto/" . $nombre_unico;
        }

        // UPDATE sobre el mismo registro (conserva el ID)
        $crud = new Crud();
        $crud->update("carga_de_imagenes")
            ->set(
                "ruta='" . addslashes($ruta_bd) . "'",
                "fecha_inicio=" . ($fecha_inicio !== null ? "'{$fecha_inicio}'" : "NULL"),
                "fecha_final=" . ($fecha_final !== null ? "'{$fecha_final}'" : "NULL")
            )
            ->where("id_imagen='{$id_editar_post}'")
            ->execute();

        echo "<script>window.location='CargaImagenesMinutoImc?ok=2';</script>";
        exit;
    } catch (Throwable $e) {
        echo "<script>window.location='CargaImagenesMinutoImc?error=1';</script>";
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES['banner'])) {
   
    $fecha_inicio = $_POST['fecha_inicio']!=""? $_POST['fecha_inicio']: null;
    $fecha_final = $_POST['fecha_final'] ?? null;
    $id_usuario_accion = $_SESSION['identidad'] ?? ($_POST['id_usuario_accion'] ?? null);

    // Tomamos el archivo desde el input "banner" del formulario
    $archivo = $_FILES['banner'];

    $ruta_base = $_SERVER['DOCUMENT_ROOT'] . "/Upload/CargaImagenes1Minuto/";
    $ruta_bd_base = "Upload/CargaImagenes1Minuto/";

    if (!is_dir($ruta_base)) mkdir($ruta_base, 0777, true);

    $tipos_permitidos = ["image/jpeg", "image/png", "image/gif", "image/webp"];
    $tamano_max_permitido = 10 * 1024 * 1024; // 10 MB

    $nombre_archivo = $archivo['name'];
    $tipo_archivo = $archivo['type'];
    $tam_archivo = $archivo['size'];
    $error_archivo = $archivo['error'];
    $archivo_temporal = $archivo['tmp_name'];

    if ($error_archivo !== 0) {
        // Error en la subida
        echo "<script>window.location='CargaImagenesMinutoImc?error_subida=1';</script>";
        exit;
    }

    if (!in_array($tipo_archivo, $tipos_permitidos)) {
        echo "<script>window.location='CargaImagenesMinutoImc?error_tipo=1';</script>";
        exit;
    }

    if ($tam_archivo > $tamano_max_permitido) {
        echo "<script>window.location='CargaImagenesMinutoImc?error_tamano=1';</script>";
        exit;
    }

    $nombre_unico = uniqid("carga_de_imagenes_", true) . "_" . basename($nombre_archivo);
    $ruta_final = $ruta_base . $nombre_unico;
    $ruta_bd = $ruta_bd_base . $nombre_unico;

    if (move_uploaded_file($archivo_temporal, $ruta_final)) {
        if (class_exists('Crud')) {
            try {
                $crud = new Crud();
                $crud->insert("carga_de_imagenes")
                    ->columns("ruta", "fecha_inicio", "fecha_final", "fecha_creacion", "id_usuario_accion")
                    ->values(
                        "'{$ruta_bd}'",
                        $fecha_inicio!="" ? "'{$fecha_inicio}'" : "NULL",
                        $fecha_final!="" ? "'{$fecha_final}'" : "NULL",
                        "'" . date("Y-m-d H:i:s") . "'",
                        $id_usuario_accion ? "'{$id_usuario_accion}'" : "NULL"
                    )
                    ->execute();

                echo "<script>window.location='CargaImagenesMinutoImc?ok=1';</script>";
                exit;
            } catch (Throwable $e) {
                // Puedes loguear $e->getMessage() si quieres
                echo "<script>window.location='CargaImagenesMinutoImc?error=1';</script>";
                exit;
            }
        } else {
            echo "<script>window.location='CargaImagenesMinutoImc?error_clase=1';</script>";
            exit;
        }
    } else {
        echo "<script>window.location='CargaImagenesMinutoImc?error_move=1';</script>";
        exit;
    }
}

/* ============================================================
   CAPTURA DE BÚSQUEDA
============================================================ */
$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
$campo = isset($_GET['campo']) ? trim($_GET['campo']) : 'ruta';
$fecha_desde = isset($_GET['fecha_desde']) ? trim($_GET['fecha_desde']) : '';
$fecha_hasta = isset($_GET['fecha_hasta']) ? trim($_GET['fecha_hasta']) : '';

$reg_edit = null;
$id_editar_get = isset($_GET['editar']) ? (int)$_GET['editar'] : 0;
if ($id_editar_get > 0) {
    try {
        $crud_e = new Crud();
        $res_e = $crud_e->select("*")->from("carga_de_imagenes")->where("id_imagen = '$id_editar_get'")->execute();
        $lista_e = $crud_e->listar($res_e);
        if (is_array($lista_e) && !empty($lista_e)) $reg_edit = $lista_e[0];
    } catch (Throwable $e) { $reg_edit = null; }
}

/* ============================================================
   CONSULTA DE CARGA DE IMAGENES
============================================================ */
$carga_de_imagenes = [];
try {
    $crud = new Crud();

    $campos_validos = ['id_imagen', 'Fecha_inicio', 'Fecha_final', 'ruta'];
    if (!in_array($campo, $campos_validos)) $campo = 'ruta';

    $condiciones = [];
    if ($busqueda !== '') {
        // Escapar o sanitizar el valor sería ideal dependiendo de cómo Crud arme la consulta.
        $busqueda_esc = addslashes($busqueda);
        $condiciones[] = "$campo LIKE '%$busqueda_esc%'";
    }
    if ($fecha_desde !== '' && $fecha_hasta !== '') {
        $fecha_desde_esc = addslashes($fecha_desde);
        $fecha_hasta_esc = addslashes($fecha_hasta);
        $condiciones[] = "(fecha_inicio >= '$fecha_desde_esc' AND fecha_final <= '$fecha_hasta_esc')";
    }

    if (count($condiciones) > 0) {
        $where_sql = implode(' AND ', $condiciones);
        $resultado = $crud->select("*")->from("carga_de_imagenes")->where($where_sql)->order("id_imagen DESC")->execute();
    } else {
        $resultado = $crud->select("*")->from("carga_de_imagenes")->order("id_imagen DESC")->execute();
    }

    $carga_de_imagenes = $crud->listar($resultado);
    if (!is_array($carga_de_imagenes)) $carga_de_imagenes = [];
} catch (Throwable $e) {
    $carga_de_imagenes = [];
}

/* ============================================================
   PAGINACIÓN
   (Mantenemos los nombres originales que usas en la vista)
============================================================ */
$por_pagina = 15;
$total_registros = is_array($carga_de_imagenes) ? count($carga_de_imagenes) : 0;
$total_paginas = ($total_registros > 0) ? ceil($total_registros / $por_pagina) : 1;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

if ($pagina_actual < 1) $pagina_actual = 1;
if ($pagina_actual > $total_paginas) $pagina_actual = $total_paginas;

$inicio = ($pagina_actual - 1) * $por_pagina;
$carga_imagenes_1_minuto_paginados = array_slice($carga_de_imagenes, $inicio, $por_pagina);
?>
<?php
if (!function_exists('h')) { function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }
if (!function_exists('fecha_corta')) {
    function fecha_corta($f) {
        $f = trim((string)$f);
        if ($f === '' || strpos($f, '0000') === 0) return '—';
        $t = strtotime($f);
        return $t ? date('d/m/Y', $t) : h($f);
    }
}
if (!function_exists('estado_vigencia')) {
    function estado_vigencia($ini, $fin) {
        $hoy = date('Y-m-d');
        $ini = substr(trim((string)$ini), 0, 10);
        $fin = substr(trim((string)$fin), 0, 10);
        if (strpos($ini, '0000') === 0) $ini = '';
        if (strpos($fin, '0000') === 0) $fin = '';
        if ($ini === '' && $fin === '') return ['sin', 'Sin vigencia'];
        if ($ini !== '' && $ini > $hoy) return ['prog', 'Programada'];
        if ($fin !== '' && $fin < $hoy) return ['venc', 'Vencida'];
        return ['vig', 'Vigente'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php require_once "../../App/metas.php"; ?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css">

<style>
:root{
    --rojo-imacop: #c81f24;
    --gris-claro: #f3f3f3;
    --texto: #333;
}
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #efefef;
    color: var(--texto);
}
.page {
    max-width: 100%;
    margin: 28px auto;
    padding: 0 18px;
    display: flex;
    gap: 20px;
}

/* === PANEL LATERAL === */
.sidebar-filtro {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    padding: 14px 16px;
    width: 250px;
    min-width: 250px;   
    height: 350px;
    position: sticky;
    top: 20px;
}
.sidebar-filtro h3 {
    margin-top: 0;
    color: #333;
    font-size: 15px;
    text-align: center;
}
.sidebar-filtro form {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.sidebar-filtro label {
    font-size: 12px;
    color: #555;
    font-weight: 500;
}
.sidebar-filtro input,
.sidebar-filtro select {
    padding: 6px 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 12px;
}
.sidebar-filtro button {
    background: var(--rojo-imacop);
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 6px;
    cursor: pointer;
    font-weight: 600;
    font-size: 13px;
}

/* === Tarjetas y tablas === */
.card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    overflow: hidden;
    margin-bottom: 28px;
    flex: 1;
}
.card-header {
    background: linear-gradient(90deg, rgba(200,31,36,0.06), rgba(200,31,36,0.02));
    padding: 18px 22px;
    border-bottom: 1px solid #eee;
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap: wrap;
    gap: 10px;
}
.card-header h2 {
    margin:0;
    color:var(--rojo-imacop);
    font-size:18px;
}
.card-body { padding: 22px; }
label {
    font-size:13px;
    margin-bottom:6px;
    color:#666;
    font-weight:500;
}
.preview { text-align:center; margin-top:6px; }
.preview img {
    max-width:66%;
    border-radius:8px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
    margin: none;
}
.actions {
    display:flex;
    justify-content:flex-end;
    gap:12px;
    margin-top:12px;
}
.btn {
    padding:10px 18px;
    border-radius:6px;
    border:none;
    font-weight:600;
    cursor:pointer;
}
.btn.cancel {
    background:#f0f0f0;
    color:#333;
    border:1px solid #ddd;
}
.btn.save {
    background: var(--rojo-imacop);
    color:#fff;
}
.table-container { overflow-x: auto; }
.table-responsive { margin-bottom: 12px; }
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}
th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
    text-align: left;
}
th {
    background: var(--rojo-imacop);
    color: white;
}
tr:nth-child(even) {
    background: #f9f9f9;
}


.carga_de_imagenes-thumb,
.carga_imagenes_1_minuto-thumb {
    width: 90px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
    cursor: pointer;
    transition: transform 0.2s;
}
.carga_de_imagenes-thumb:hover,
.carga_imagenes_1_minuto-thumb:hover { transform: scale(1.08); }

@media (max-width: 900px) {
    .page { flex-direction: column; }
    .sidebar-filtro { width: 100%; position: static; }
}

.banner-thumb:hover { transform: scale(1.08); }

/* === Checkboxes con labels visuales === */
input[type="checkbox"] {
    display: none; /* oculta el checkbox real */
}

input[type="checkbox"] + label {
    display: inline-block;
    width: 18px;
    height: 18px;
    border: 1px solid #ccc;
    border-radius: 4px;
    cursor: pointer;
    position: relative;
}

input[type="checkbox"]:checked + label::after {
    content: '';
    position: absolute;
    left: 4px;
    top: 0px;
    width: 6px;
    height: 12px;
    border: solid var(--rojo-imacop);
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

table th:first-child,
table td:first-child {
    width: 40px;
}
table th:last-child,
table td:last-child {
    width: 80px;
}
table tbody tr {
    height: 60px;
}

@media (max-width: 900px) {
    .page { flex-direction: column; }
    .sidebar-filtro { width: 100%; position: static; }
}


/* ===== Mejoras visuales (sutiles) ===== */
.sidebar-filtro{height:auto;min-height:0}
.sidebar-filtro h3{color:#333}
.sidebar-filtro .rango{display:flex;align-items:center;gap:6px}
.sidebar-filtro .rango span{font-size:12px;color:#888}
.sidebar-filtro .side-actions{display:flex;align-items:center;justify-content:space-between;margin-top:8px;padding-top:10px;border-top:1px solid #eee}
.sidebar-filtro .btn-limpiar{font-size:12px;color:#888;text-decoration:none}
.sidebar-filtro .btn-limpiar:hover{color:var(--rojo-imacop)}
.card-header h3 .glyphicon{color:var(--rojo-imacop);margin-right:4px}
label .glyphicon{color:var(--rojo-imacop);margin-right:4px;font-size:12px}
.hint{display:block;font-size:11px;color:#999;margin-top:4px}

/* Duración rápida */
.chips{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin:-4px 0 14px}
.chips .chips-label{font-size:12px;color:#777}
.chip{border:1px solid #ddd;background:#fff;color:#555;border-radius:999px;padding:3px 12px;font-size:12px;cursor:pointer;transition:all .15s}
.chip:hover{border-color:var(--rojo-imacop);color:var(--rojo-imacop);background:rgba(200,31,36,.04)}
.chip.chip-clear{border-style:dashed;color:#999}
#resumenVigencia{font-size:12px;color:#2e7d32;font-weight:500}
#resumenVigencia.err{color:var(--rojo-imacop)}

/* Zona de carga */
.dz{display:block;position:relative;border:2px dashed #d5d5d5;border-radius:10px;background:#fafafa;padding:26px 18px;text-align:center;cursor:pointer;transition:all .2s;margin:0}
.dz:hover,.dz.is-over{border-color:var(--rojo-imacop);background:rgba(200,31,36,.04)}
.dz.is-error{border-color:var(--rojo-imacop);background:rgba(200,31,36,.06)}
.dz input[type=file]{position:absolute;width:1px;height:1px;opacity:0;overflow:hidden;clip:rect(0 0 0 0)}
.dz-icon{font-size:38px;color:var(--rojo-imacop);opacity:.85;display:block;margin-bottom:6px}
.dz-empty strong{display:block;font-size:14px;color:#444;font-weight:600}
.dz-empty span.sub{font-size:13px;color:#777}
.dz-empty small{display:block;margin-top:6px;font-size:11px;color:#999}
.dz-file{display:flex;align-items:center;gap:16px;text-align:left}
.dz-file[hidden],.dz-empty[hidden]{display:none}
.dz-file img{width:150px;max-height:84px;object-fit:cover;border-radius:6px;box-shadow:0 4px 14px rgba(0,0,0,.12);background:#eee}
.dz-info{flex:1;min-width:0}
.dz-name{font-size:13px;font-weight:600;color:#333;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.dz-meta{font-size:12px;color:#777;margin-top:2px}
.dz-ok{font-size:12px;color:#2e7d32;margin-top:4px}
.dz-actions{display:flex;gap:8px}
.dz-btn{border:1px solid #ddd;background:#fff;border-radius:6px;padding:5px 12px;font-size:12px;color:#555;cursor:pointer}
.dz-btn:hover{border-color:var(--rojo-imacop);color:var(--rojo-imacop)}
.dz-msg{display:none;margin-top:8px;font-size:12px;color:var(--rojo-imacop)}
.dz-msg.show{display:block}

/* Tabla */
.list-head{display:flex;align-items:center;gap:10px;margin:0 0 12px}
.list-head h4{margin:0}
.count-pill{background:#f0f0f0;color:#666;border-radius:999px;padding:2px 10px;font-size:12px}
table.tabla-img th{font-size:13px;letter-spacing:.2px;white-space:nowrap}
table.tabla-img tbody tr{height:78px;transition:background .15s}
table.tabla-img tbody tr:hover{background:rgba(200,31,36,.04)}
table.tabla-img tbody tr.is-selected{background:rgba(200,31,36,.09)}
table.tabla-img td{vertical-align:middle}
.id-tag{font-weight:600;color:#555}
.fecha{white-space:nowrap}
.fecha .glyphicon{color:#bbb;font-size:11px;margin-right:4px}
.badge-estado{display:inline-block;border-radius:999px;padding:3px 11px;font-size:11px;font-weight:600;white-space:nowrap}
.badge-estado.vig{background:#e6f4ea;color:#2e7d32}
.badge-estado.prog{background:#e3f0fb;color:#1565c0}
.badge-estado.venc{background:#fdeaea;color:#c62828}
.badge-estado.sin{background:#f0f0f0;color:#777}
.carga_imagenes_1_minuto-thumb{width:120px;height:68px;box-shadow:0 2px 8px rgba(0,0,0,.12)}
.btn-eliminar-sel{display:inline-flex;align-items:center;gap:6px;transition:opacity .2s}
.btn-eliminar-sel[disabled]{opacity:.4;cursor:not-allowed}
.empty-state{padding:34px 10px;text-align:center;color:#999}
.empty-state .glyphicon{font-size:34px;display:block;margin-bottom:8px;color:#ccc}
.btn.save[disabled]{opacity:.7;cursor:wait}

/* Casillas (sin depender de estilos globales: evita el cuadro duplicado) */
.chk{position:relative;display:inline-block;width:18px;height:18px;margin:0;padding:0;vertical-align:middle;cursor:pointer;line-height:0}
.chk::before,.chk::after{content:none!important;display:none!important}
.chk input[type=checkbox]{display:block!important;position:absolute;inset:0;width:18px;height:18px;margin:0;opacity:0;cursor:pointer;z-index:2}
.chk-box{display:block;width:18px;height:18px;border:1.5px solid #bdbdbd;border-radius:4px;background:#fff;position:relative;transition:all .15s;box-sizing:border-box}
.chk:hover .chk-box{border-color:var(--rojo-imacop)}
.chk input:checked+.chk-box{background:var(--rojo-imacop);border-color:var(--rojo-imacop)}
.chk input:checked+.chk-box::after{content:"";position:absolute;left:5px;top:1px;width:5px;height:10px;border:solid #fff;border-width:0 2px 2px 0;transform:rotate(45deg)}
.chk input:focus-visible+.chk-box{box-shadow:0 0 0 3px rgba(200,31,36,.25)}

/* Acciones: editar + eliminar */
table.tabla-img th:last-child,table.tabla-img td:last-child{width:104px}
.acciones{display:flex;gap:6px;justify-content:flex-start}
table.tabla-img tbody tr.is-editing{background:#fff6e5!important;box-shadow:inset 3px 0 0 #f0a30a}

/* Avisos y modo edición */
.aviso{padding:10px 14px;border-radius:6px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px}
.aviso.ok{background:#e6f4ea;color:#2e7d32;border:1px solid #bfe1c6}
.aviso.err{background:#fdeaea;color:#c62828;border:1px solid #f3c1c1}
.aviso.edit{background:#fff6e5;color:#6b4a00;border:1px solid #f3d38a}

</style>
</head>
<body>

<?php require_once $_SERVER['DOCUMENT_ROOT'] ."/App/Elementos/nav-modulos.php"; ?>

<?php
$qs = "&busqueda=" . urlencode($busqueda) . "&campo=" . urlencode($campo) . "&fecha_desde=" . urlencode($fecha_desde) . "&fecha_hasta=" . urlencode($fecha_hasta);
$ei = $ef = '';
$edit_nombre = '';
if ($reg_edit) {
    $ei = substr((string)($reg_edit['Fecha_inicio'] ?? $reg_edit['fecha_inicio'] ?? ''), 0, 10);
    $ef = substr((string)($reg_edit['Fecha_final'] ?? $reg_edit['fecha_final'] ?? ''), 0, 10);
    if (strpos($ei, '0000') === 0) $ei = '';
    if (strpos($ef, '0000') === 0) $ef = '';
    $edit_nombre = preg_replace('/^carga_de_imagenes_[0-9a-f]+\.[0-9]+_/', '', basename($reg_edit['ruta']));
}
$aviso_ok = ['1' => 'Imagen agregada correctamente.', '2' => 'Cambios guardados correctamente.'][$_GET['ok'] ?? ''] ?? '';
$aviso_err = '';
if (isset($_GET['error_tipo'])) $aviso_err = 'Formato no permitido. Usa JPG, PNG, GIF o WEBP.';
elseif (isset($_GET['error_tamano'])) $aviso_err = 'La imagen supera el máximo de 10 MB.';
elseif (isset($_GET['error_subida']) || isset($_GET['error_move'])) $aviso_err = 'No se pudo subir la imagen. Inténtalo de nuevo.';
elseif (isset($_GET['error']) || isset($_GET['error_clase'])) $aviso_err = 'No se pudo guardar el registro. Inténtalo de nuevo.';
$url_cancelar_edicion = 'CargaImagenesMinutoImc?pagina=' . $pagina_actual . $qs;
?>
<main class="page">

<!-- === PANEL LATERAL DE FILTROS === -->
   <div class="card-body">
    <aside class="sidebar-filtro">
        <h3><span class="glyphicon glyphicon-search"></span> Búsquedas</h3>
        <form method="get">
            <label for="c_buscar_opcion">Buscar por</label>
            <select name="campo" id="c_buscar_opcion">
                <option value="ruta" <?= $campo == 'ruta' ? 'selected' : '' ?>>Ruta</option>
                <option value="id_imagen" <?= $campo == 'id_imagen' ? 'selected' : '' ?>>ID Imagen</option>
            </select>

            <label for="busqueda" id="lblBusqueda"><?= $campo == 'id_imagen' ? 'ID Imagen' : 'Ruta' ?></label>
            <input type="text" name="busqueda" id="busqueda" value="<?= h($busqueda) ?>" placeholder="Texto a buscar">

            <label>Vigencia (desde – hasta)</label>
            <div class="rango">
                <input type="date" name="fecha_desde" value="<?= h($fecha_desde) ?>" style="flex:1;min-width:0">
                <span>a</span>
                <input type="date" name="fecha_hasta" value="<?= h($fecha_hasta) ?>" style="flex:1;min-width:0">
            </div>

            <div class="side-actions">
                <a href="CargaImagenesMinutoImc" class="btn-limpiar">Limpiar</a>
                <button type="submit" name="b_buscar" class="btn btn-info">Buscar</button>
            </div>
        </form>
    </aside>
</div>

    <!-- === CONTENIDO PRINCIPAL === -->
    <div style="flex:1;">

        <div class="card">
            <div class="card-header">
                <h3 class='animated pulse infinite'>
                    <span class='glyphicon glyphicon-align-left'></span>
                    <?= $reg_edit ? 'Editar Imagen #' . (int)$reg_edit['id_imagen'] : 'Agregar Imagen' ?>
                </h3>
            </div>

            <div class="card-body">
                <?php if ($aviso_ok): ?><div class="aviso ok"><span class="glyphicon glyphicon-ok-circle"></span> <?= h($aviso_ok) ?></div><?php endif; ?>
                <?php if ($aviso_err): ?><div class="aviso err"><span class="glyphicon glyphicon-warning-sign"></span> <?= h($aviso_err) ?></div><?php endif; ?>
                <?php if ($reg_edit): ?><div class="aviso edit"><span class="glyphicon glyphicon-pencil"></span> Estás editando la imagen <b>#<?= (int)$reg_edit['id_imagen'] ?></b>. Si no eliges una imagen nueva se conserva la actual.</div><?php endif; ?>
                <form method="POST" enctype="multipart/form-data" class="row" id="formImagen">
                    <?php if ($reg_edit): ?><input type="hidden" name="id_editar" value="<?= (int)$reg_edit['id_imagen'] ?>"><?php endif; ?>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="fecha_inicio"><span class="glyphicon glyphicon-calendar"></span> Fecha de inicio</label>
                            <input id="fecha_inicio" name="fecha_inicio" type="date" class="form-control" value="<?= h($ei) ?>">
                            <span class="hint">Día en que empieza a mostrarse (opcional)</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="fecha_final"><span class="glyphicon glyphicon-calendar"></span> Fecha final</label>
                            <input id="fecha_final" name="fecha_final" type="date" class="form-control" value="<?= h($ef) ?>">
                            <span class="hint">Último día que se muestra (opcional)</span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="chips">
                            <span class="chips-label">Duración rápida:</span>
                            <button type="button" class="chip" data-dias="7">7 días</button>
                            <button type="button" class="chip" data-dias="15">15 días</button>
                            <button type="button" class="chip" data-dias="30">30 días</button>
                            <button type="button" class="chip chip-clear" data-dias="0">Quitar fecha final</button>
                            <span id="resumenVigencia"></span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label><span class="glyphicon glyphicon-picture"></span> Seleccionar Imagen</label>
                            <!-- input name "banner" coincide con la comprobación en PHP (isset($_FILES['banner'])) -->
                            <label class="dz" id="dz" for="ruta">
                                <input id="ruta" name="banner" type="file" accept="image/jpeg,image/png,image/gif,image/webp" <?= $reg_edit ? '' : 'required' ?>>
                                <div class="dz-empty" id="dzEmpty" <?= $reg_edit ? 'hidden' : '' ?>>
                                    <span class="dz-icon glyphicon glyphicon-picture"></span>
                                    <strong>Haz clic para elegir una imagen</strong>
                                    <span class="sub">o arrástrala y suéltala aquí</span>
                                    <small>JPG, PNG, GIF o WEBP · máximo 10 MB</small>
                                </div>
                                <div class="dz-file" id="dzFile" <?= $reg_edit ? '' : 'hidden' ?>>
                                    <img id="dzThumb" alt="Vista previa" <?= $reg_edit ? 'src="/' . h($reg_edit['ruta']) . '"' : '' ?>>
                                    <div class="dz-info">
                                        <div class="dz-name" id="dzName"><?= h($edit_nombre) ?></div>
                                        <div class="dz-meta" id="dzMeta"><?= $reg_edit ? 'Imagen actual' : '' ?></div>
                                        <div class="dz-ok" id="dzOk"><span class="glyphicon glyphicon-ok"></span> <span id="dzOkTxt"><?= $reg_edit ? 'Se conserva si no eliges otra' : 'Lista para guardar' ?></span></div>
                                    </div>
                                    <div class="dz-actions">
                                        <span class="dz-btn"><?= $reg_edit ? 'Cambiar imagen' : 'Cambiar' ?></span>
                                        <button type="button" class="dz-btn" id="dzQuitar" <?= $reg_edit ? 'hidden' : '' ?>><?= $reg_edit ? 'Mantener la actual' : 'Quitar' ?></button>
                                    </div>
                                </div>
                            </label>
                            <div class="dz-msg" id="dzMsg"></div>
                        </div>
                    </div>

                    <div class="actions col-md-12">
                        <button type="button" class="btn cancel" onclick="window.location.href='<?= $reg_edit ? $url_cancelar_edicion : '../panel_principal.php' ?>'">Cancelar</button>
                        <button type="submit" class="btn save" id="btnGuardar"><span class="glyphicon glyphicon-ok"></span> <?= $reg_edit ? 'Guardar cambios' : 'Guardar' ?></button>
                    </div>
                </form>
            </div>
        </div>

        <!-- === Tabla de Imágenes === -->
        <div class="card">
            <div class="card-header">
                <h3 class='animated pulse infinite'>
                    <span class='glyphicon glyphicon-align-left'></span>
                    Listado de Imágenes
                </h3>
            </div>

            <div class="card-body">
                <form method="post">
                    <div class="table-responsive">
                        <div class="list-head">
                            <h4>Lista de Imágenes</h4>
                            <span class="count-pill"><?= (int)$total_registros ?> registro<?= $total_registros == 1 ? '' : 's' ?></span>
                        </div>
                        <table id="mytable" class="table table-striped table-bordered table-list tabla-img">
                            <thead>
                                <tr>
                                    <th><label class="chk" title="Seleccionar todos"><input type="checkbox" id="select_todos"><span class="chk-box"></span></label></th>
                                    <th>ID Imagen</th>
                                    <th>Fecha Inicio</th>
                                    <th>Fecha Final</th>
                                    <th>Estado</th>
                                    <th>Vista</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($carga_imagenes_1_minuto_paginados)): ?>
                                    <?php foreach ($carga_imagenes_1_minuto_paginados as $img):
                                        $f_ini = $img['Fecha_inicio'] ?? $img['fecha_inicio'] ?? null;
                                        $f_fin = $img['Fecha_final'] ?? $img['fecha_final'] ?? null;
                                        [$est_cls, $est_txt] = estado_vigencia($f_ini, $f_fin);
                                    ?>
                                        <tr class="<?= ($reg_edit && (int)$reg_edit['id_imagen'] === (int)$img['id_imagen']) ? 'is-editing' : '' ?>">
                                            <td>
                                                <label class="chk"><input type="checkbox" name="seleccionados[]" value="<?= (int)$img['id_imagen'] ?>" id="check_<?= (int)$img['id_imagen'] ?>"><span class="chk-box"></span></label>
                                            </td>
                                            <td><span class="id-tag">#<?= h($img['id_imagen']) ?></span></td>
                                            <td class="fecha"><span class="glyphicon glyphicon-calendar"></span><?= fecha_corta($f_ini) ?></td>
                                            <td class="fecha"><span class="glyphicon glyphicon-calendar"></span><?= fecha_corta($f_fin) ?></td>
                                            <td><span class="badge-estado <?= $est_cls ?>"><?= $est_txt ?></span></td>
                                            <td>
                                                <a href="/<?= h($img['ruta']) ?>" target="_blank" title="Abrir imagen completa">
                                                    <img src="/<?= h($img['ruta']) ?>" class="carga_imagenes_1_minuto-thumb" alt="Imagen <?= (int)$img['id_imagen'] ?>">
                                                </a>
                                            </td>
                                            <td>
                                                <div class="acciones">
                                                    <a href="?editar=<?= (int)$img['id_imagen'] ?>&pagina=<?= $pagina_actual ?><?= $qs ?>#formImagen" class="btn btn-info btn-xs" title="Editar esta imagen" aria-label="Editar imagen <?= (int)$img['id_imagen'] ?>">
                                                        <span class='glyphicon glyphicon-pencil'></span>
                                                    </a>
                                                    <button type="button" onclick="validar_eliminar(<?= (int)$img['id_imagen'] ?>)" class="btn btn-danger btn-xs" title="Eliminar esta imagen" aria-label="Eliminar imagen <?= (int)$img['id_imagen'] ?>">
                                                        <span class='glyphicon glyphicon-trash'></span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr style="height:auto"><td colspan="7"><div class="empty-state"><span class="glyphicon glyphicon-picture"></span>No hay imágenes registradas.<br><small>Sube la primera con el formulario de arriba.</small></div></td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                        <div style="margin-top: 10px;">
                            <button type="submit" name="b_seleccion_eliminar" id="btnEliminarSel" disabled onclick="return validar_eliminar_seleccion()" class="btn btn-danger btn-xs btn-eliminar-sel">
                                <span class='glyphicon glyphicon-trash'></span> Eliminar Seleccionados<span id="cntSel"></span>
                            </button>
                        </div>
                    </div>

                <!-- PAGINACIÓN ESTILO "ATRACCIONES" -->
<nav aria-label="Page navigation" style="margin-top:20px;">
    <ul class="pagination justify-content-center" style="display:flex; align-items:center; gap:6px;">
        <?php
            $anterior = $pagina_actual - 1;
            if ($anterior < 1) $anterior = 1;
        ?>
        <li class="page-item">
            <a class="page-link" href="?pagina=<?= $anterior ?><?= $qs ?>#mytable" aria-label="Previous" style="padding:8px 14px;">
                <span aria-hidden="true">&laquo;</span>
            </a>
        </li>
        <li class="page-item active">
            <span class="page-link" style="background:#c81f24; color:white; border:none; padding:8px 20px; font-weight:bold;">
                <?= $pagina_actual ?> de <?= $total_paginas ?>
            </span>
        </li>
        <?php
            $siguiente = $pagina_actual + 1;
            if ($siguiente > $total_paginas) $siguiente = $total_paginas;
        ?>
        <li class="page-item">
            <a class="page-link" href="?pagina=<?= $siguiente ?><?= $qs ?>#mytable" aria-label="Next" style="padding:8px 14px;">
                <span aria-hidden="true">&raquo;</span>
            </a>
        </li>
    </ul>
</nav>
                </form>
            </div>
        </div>

    </div>
</main>

<script>
(function () {
    /* ---------- Zona de carga de imagen ---------- */
    var TIPOS = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    var MAX = 10 * 1024 * 1024;
    var input = document.getElementById('ruta');
    var dz = document.getElementById('dz');
    var vacio = document.getElementById('dzEmpty');
    var ficha = document.getElementById('dzFile');
    var msg = document.getElementById('dzMsg');

    function fmt(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }
    function error(t) { msg.textContent = t; msg.classList.add('show'); dz.classList.add('is-error'); }
    function limpiarError() { msg.classList.remove('show'); dz.classList.remove('is-error'); }

    var modoEdicion = <?= $reg_edit ? 'true' : 'false' ?>;
    var thumb = document.getElementById('dzThumb');
    var nombreEl = document.getElementById('dzName');
    var metaEl = document.getElementById('dzMeta');
    var okTxt = document.getElementById('dzOkTxt');
    var btnQuitar = document.getElementById('dzQuitar');
    var actual = modoEdicion ? { src: thumb.getAttribute('src'), name: nombreEl.textContent, meta: metaEl.textContent, ok: okTxt.textContent } : null;

    function quitar() {
        input.value = '';
        limpiarError();
        if (modoEdicion) {
            thumb.src = actual.src; nombreEl.textContent = actual.name;
            metaEl.textContent = actual.meta; okTxt.textContent = actual.ok;
            btnQuitar.hidden = true;
            return;
        }
        ficha.hidden = true; vacio.hidden = false;
    }

    function mostrar(file) {
        limpiarError();
        if (!file) { quitar(); return; }
        if (TIPOS.indexOf(file.type) === -1) { quitar(); error('Formato no permitido. Usa JPG, PNG, GIF o WEBP.'); return; }
        if (file.size > MAX) { quitar(); error('La imagen pesa ' + fmt(file.size) + ' y el máximo es 10 MB.'); return; }
        var url = URL.createObjectURL(file);
        thumb.src = url;
        nombreEl.textContent = file.name;
        var tipo = file.type.replace('image/', '').toUpperCase().replace('JPEG', 'JPG');
        var meta = metaEl;
        meta.textContent = tipo + ' · ' + fmt(file.size);
        var im = new Image();
        im.onload = function () { meta.textContent = tipo + ' · ' + fmt(file.size) + ' · ' + im.naturalWidth + '×' + im.naturalHeight + ' px'; };
        im.src = url;
        vacio.hidden = true; ficha.hidden = false;
        btnQuitar.hidden = false;
        okTxt.textContent = modoEdicion ? 'Imagen nueva lista para guardar' : 'Lista para guardar';
    }

    input.addEventListener('change', function () { mostrar(input.files[0]); });
    btnQuitar.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); quitar(); });
    ['dragenter', 'dragover'].forEach(function (ev) {
        dz.addEventListener(ev, function (e) { e.preventDefault(); dz.classList.add('is-over'); });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
        dz.addEventListener(ev, function (e) { e.preventDefault(); dz.classList.remove('is-over'); });
    });
    dz.addEventListener('drop', function (e) {
        var f = e.dataTransfer && e.dataTransfer.files;
        if (!f || !f.length) return;
        try { input.files = f; } catch (err) {}
        mostrar(f[0]);
    });

    /* ---------- Fechas: duración rápida y resumen ---------- */
    var ini = document.getElementById('fecha_inicio');
    var fin = document.getElementById('fecha_final');
    var resumen = document.getElementById('resumenVigencia');

    function d(v) { return v ? new Date(v + 'T00:00:00') : null; }
    function iso(dt) { return dt.getFullYear() + '-' + String(dt.getMonth() + 1).padStart(2, '0') + '-' + String(dt.getDate()).padStart(2, '0'); }
    function corta(v) { var p = v.split('-'); return p[2] + '/' + p[1] + '/' + p[0]; }

    function actualizarResumen() {
        resumen.className = '';
        fin.min = ini.value || '';
        if (ini.value && fin.value) {
            if (fin.value < ini.value) { resumen.textContent = 'La fecha final es anterior a la de inicio'; resumen.className = 'err'; return; }
            var dias = Math.round((d(fin.value) - d(ini.value)) / 86400000) + 1;
            resumen.textContent = 'Se mostrará del ' + corta(ini.value) + ' al ' + corta(fin.value) + ' · ' + dias + ' día' + (dias === 1 ? '' : 's');
        } else if (ini.value) {
            resumen.textContent = 'Inicia el ' + corta(ini.value) + ' sin fecha final';
        } else {
            resumen.textContent = '';
        }
    }

    document.querySelectorAll('.chip').forEach(function (c) {
        c.addEventListener('click', function () {
            var n = parseInt(c.getAttribute('data-dias'), 10);
            if (n === 0) { fin.value = ''; actualizarResumen(); return; }
            if (!ini.value) ini.value = iso(new Date());
            var f = d(ini.value);
            f.setDate(f.getDate() + n - 1);
            fin.value = iso(f);
            actualizarResumen();
        });
    });
    ini.addEventListener('change', actualizarResumen);
    fin.addEventListener('change', actualizarResumen);
    actualizarResumen();

    /* ---------- Envío: evitar doble clic y validar fechas ---------- */
    document.getElementById('formImagen').addEventListener('submit', function (e) {
        if (ini.value && fin.value && fin.value < ini.value) {
            e.preventDefault(); fin.focus(); actualizarResumen(); return;
        }
        var b = document.getElementById('btnGuardar');
        b.disabled = true;
        b.innerHTML = '<span class="glyphicon glyphicon-refresh"></span> Subiendo...';
    });

    /* ---------- Tabla: selección múltiple ---------- */
    var maestro = document.getElementById('select_todos');
    var checks = [].slice.call(document.querySelectorAll('input[name="seleccionados[]"]'));
    var btnSel = document.getElementById('btnEliminarSel');
    var cnt = document.getElementById('cntSel');

    function refrescar() {
        var n = checks.filter(function (c) { return c.checked; }).length;
        btnSel.disabled = n === 0;
        cnt.textContent = n ? ' (' + n + ')' : '';
        checks.forEach(function (c) { c.closest('tr').classList.toggle('is-selected', c.checked); });
        maestro.checked = n > 0 && n === checks.length;
    }
    maestro.addEventListener('change', function () {
        checks.forEach(function (c) { c.checked = maestro.checked; });
        refrescar();
    });
    checks.forEach(function (c) { c.addEventListener('change', refrescar); });

    <?php if ($reg_edit): ?>
    document.getElementById('formImagen').scrollIntoView({ behavior: 'smooth', block: 'start' });
    <?php endif; ?>

    /* ---------- Buscador: etiqueta según el campo ---------- */
    var sel = document.getElementById('c_buscar_opcion');
    sel.addEventListener('change', function () {
        document.getElementById('lblBusqueda').textContent = sel.options[sel.selectedIndex].text;
    });
})();

function validar_eliminar(id) {
    if (confirm("¿Seguro que deseas eliminar la imagen #" + id + "?")) {
        window.location = 'CargaImagenesMinutoImc?eliminar=' + id + '&pagina=<?= $pagina_actual ?>&busqueda=<?= urlencode($busqueda) ?>&campo=<?= urlencode($campo) ?>';
    }
    return false;
}

function validar_eliminar_seleccion() {
    return confirm("¿Seguro que deseas eliminar las imágenes seleccionadas?");
}
</script>
</body>
</html>