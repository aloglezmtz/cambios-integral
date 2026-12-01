<?php
require_once "../../App/Configuracion/config.php";

// Igual que visualpro_editar.php: valida sesión/módulo ANTES de hacer cualquier cosa.
Conectar::Seguridad_Modular();

// Privilegio requerido por esta pantalla (en visualpro_editar.php es 104).
// Pon aquí el id real de esta pantalla; con null solo se exige estar logueado.
$privilegio_requerido = null;
if ($privilegio_requerido !== null
    && Helper::buscar_valor_en_array($_SESSION['mis_privilegios'], $privilegio_requerido) === false) {
    echo "<script>javascript:history.back(1)</script>";
    exit;
}


// Extrae el ID de YouTube (watch?v=, youtu.be, shorts, embed)
function obtenerYouTubeIdPHP($url) {
    if (preg_match('/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|shorts\/|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
        return $m[1];
    }
    return null;
}

// === ELIMINAR REGISTROS ===
$eliminar = (int)($_GET['eliminar'] ?? 0);   // siempre entero (evita inyección SQL)

if ($eliminar > 0) {
    $crud = new Crud();
    $crud
        ->delete()
        ->from("video_1_minuto")
        ->where("id_visual = $eliminar")
        ->execute();
    header("Location: CargaLinksMinutoImc");
    exit;
}

// El formulario envía los checks como name="seleccionados[]"
$seleccionados = $_POST['seleccionados'] ?? $_POST['seleccion'] ?? [];
if (!empty($seleccionados)) {
    $ids = implode(",", array_map('intval', $seleccionados));

    $crud = new Crud();
    $crud
        ->delete()
        ->from("video_1_minuto")
        ->where("id_visual IN ($ids)")
        ->execute();
    header("Location: CargaLinksMinutoImc");
    exit;
}

// Evitar "A session had already been started"
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// === GUARDADO (SOLO URL DE YOUTUBE) ===
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['url_video'])) {

    $fecha_inicio = $_POST['fecha_inicio'] ?? null;
    $fecha_final = $_POST['fecha_final'] ?? null;
    $id_usuario_accion = $_SESSION['identidad'] ?? ($_POST['id_usuario_accion'] ?? null);

    $url_video = trim($_POST['url_video']);

    $videoId = obtenerYouTubeIdPHP($url_video);

    // No permitir URL vacía ni que no sea un link válido de YouTube
    if (empty($url_video) || $videoId === null) {
        header("Location: CargaLinksMinutoImc?error=1");
        exit;
    }

    // Guardar en BD la URL original
    // Formato: auto / vertical / horizontal. Se guarda como #vertical o #horizontal al final del link
    // (YouTube ignora el fragmento y no hace falta cambiar la tabla).
    $formato = $_POST['formato'] ?? 'auto';
    $ruta_bd = preg_replace('~#.*$~', '', $url_video);
    if (in_array($formato, ['vertical', 'horizontal'], true)) $ruta_bd .= '#' . $formato;

    // Guardado en tabla
    if (class_exists('Crud')) {
        try {
            $crud = new Crud();
            $crud->insert("video_1_minuto")
                ->columns("ruta", "fecha_inicio", "fecha_final", "fecha_creacion", "id_usuario_accion")
                ->values(
                    "'" . addslashes($ruta_bd) . "'",
                    $fecha_inicio ? "'" . addslashes($fecha_inicio) . "'" : "NULL",
                    $fecha_final ? "'" . addslashes($fecha_final) . "'" : "NULL",
                    "'" . date("Y-m-d H:i:s") . "'",
                    $id_usuario_accion ? "'" . addslashes($id_usuario_accion) . "'" : "NULL"
                )
                ->execute();

            header("Location: CargaLinksMinutoImc?correcto=1");
            exit;

        } catch (Throwable $e) {
            header("Location: CargaLinksMinutoImc?error=1");
            exit;
        }
    } else {
        // No existe la clase CRUD
        header("Location: CargaLinksMinutoImc?error=1");
        exit;
    }
}

// === FILTROS DE BÚSQUEDA ===
$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
$campo = isset($_GET['campo']) ? trim($_GET['campo']) : 'ruta';
$fecha_desde = isset($_GET['fecha_desde']) ? trim($_GET['fecha_desde']) : '';
$fecha_hasta = isset($_GET['fecha_hasta']) ? trim($_GET['fecha_hasta']) : '';

// === CONSULTA LISTADO ===
$banners = [];
try {
    $crud = new Crud();
    $campos_validos = ['id_visual', 'fecha_inicio', 'fecha_final', 'ruta'];
    if (!in_array($campo, $campos_validos)) $campo = 'ruta';

    $condiciones = [];

    if ($busqueda !== '') {
        $condiciones[] = "$campo LIKE '%" . addslashes($busqueda) . "%'";
    }

    if ($fecha_desde !== '' && $fecha_hasta !== '') {
        $condiciones[] = "(fecha_inicio >= '" . addslashes($fecha_desde) . "' 
                           AND fecha_final <= '" . addslashes($fecha_hasta) . "')";
    }

    if (count($condiciones) > 0) {
        $where_sql = implode(' AND ', $condiciones);
        $resultado = $crud->select("*")
                          ->from("video_1_minuto")
                          ->where($where_sql)
                          ->order("id_visual DESC")
                          ->execute();
    } else {
        $resultado = $crud->select("*")
                          ->from("video_1_minuto")
                          ->order("id_visual DESC")
                          ->execute();
    }

    $listado = $crud->listar($resultado);

    if (is_array($listado) && isset($listado['data'])) {
        $banners = $listado['data'];
    } else {
        $banners = is_array($listado) ? $listado : [];
    }

} catch (Throwable $e) {
    $banners = [];
}

// Querystring de filtros para conservarlos al paginar
$qs_filtros = http_build_query(array_filter([
    'busqueda' => $busqueda, 'campo' => $campo,
    'fecha_desde' => $fecha_desde, 'fecha_hasta' => $fecha_hasta
], function ($v) { return $v !== ''; }));
$qs_filtros = $qs_filtros ? '&' . $qs_filtros : '';

// === PAGINACIÓN ===
$por_pagina = 15;
$total_registros = count($banners);
$total_paginas = ($total_registros > 0) ? ceil($total_registros / $por_pagina) : 1;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

if ($pagina_actual < 1) $pagina_actual = 1;
if ($pagina_actual > $total_paginas) $pagina_actual = $total_paginas;

$inicio = ($pagina_actual - 1) * $por_pagina;
$banners_paginados = array_slice($banners, $inicio, $por_pagina);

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
    max-width: 1300px;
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
    color: var(--rojo-imacop);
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
    display:none;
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
table input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #c81f24; /* rojo IMACOP */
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
    text-align: left;
}
th {
    background: var(--rojo-imacop);
    color: white;
}
tr:nth-child(even) {
    background: #f9f9f9;
}
.thumb-video {
    width: 120px;
    height: 70px;
    object-fit: cover;
    border-radius: 6px;
    cursor: pointer;
    transition: transform 0.2s;
}
.thumb-video:hover { transform: scale(1.04); }

@media (max-width: 900px) {
    .page { flex-direction: column; }
    .sidebar-filtro { width: 100%; position: static; }
}
input[type="checkbox"] {
    all: revert !important;
    width: 18px !important;
    height: 18px !important;
    opacity: 1 !important;
    visibility: visible !important;
    display: inline-block !important;
    position: relative !important;
    appearance: checkbox !important;
    -webkit-appearance: checkbox !important;
    accent-color: #c81f24;
}
</style>
</head>
<body>

<?php require_once("../../App/Elementos/nav-modulos.php"); ?>

<main class="page">

<!-- FILTROS -->
<div class="card-body">
    <aside class="sidebar-filtro">
        <h3><span class='glyphicon glyphicon-search'></span> Búsquedas</h3>
        <form method="get">
            <label>Campo</label>
            <select name="campo">
                <option value="ruta" <?= $campo == 'ruta' ? 'selected' : '' ?>>URL</option>
                <option value="id_visual" <?= $campo == 'id_visual' ? 'selected' : '' ?>>ID</option>
                <option value="fecha_inicio" <?= $campo == 'fecha_inicio' ? 'selected' : '' ?>>Fecha Inicio</option>
                <option value="fecha_final" <?= $campo == 'fecha_final' ? 'selected' : '' ?>>Fecha Final</option>
            </select>

            <label>Texto</label>
            <input type="text" name="busqueda" value="<?= htmlspecialchars($busqueda) ?>" placeholder="Buscar...">

            <label>Desde</label>
            <input type="date" name="fecha_desde" value="<?= htmlspecialchars($fecha_desde) ?>">

            <label>Hasta</label>
            <input type="date" name="fecha_hasta" value="<?= htmlspecialchars($fecha_hasta) ?>">

            <button type="submit">Buscar</button>
        </form>
    </aside>
</div>

<div style="flex:1;">

<!-- AGREGAR VIDEO -->
<div class="card">
    <div class="card-header">
        <h3 class='animated pulse infinite'>
            <span class='glyphicon glyphicon-align-left'></span>
            Agregar Video (YouTube URL)
        </h3>
    </div>

    <div class="card-body">

        <form method="POST" class="row">

            <div class="col-md-12">
                <label for="url_video">URL de YouTube</label>
                <input id="url_video" name="url_video" type="url" class="form-control"
                       placeholder="https://www.youtube.com/watch?v=..." required
                       oninput="previewYouTube(this.value)">
            </div>

            <div class="col-md-6">
                <label>Fecha inicio (opcional)</label>
                <input name="fecha_inicio" type="date" class="form-control">
            </div>

            <div class="col-md-6">
                <label>Fecha final (opcional)</label>
                <input name="fecha_final" type="date" class="form-control">
            </div>

            <div class="col-md-12">
                <label for="formato">Formato del video</label>
                <select id="formato" name="formato" class="form-control">
                    <option value="auto">Automático (Shorts = vertical)</option>
                    <option value="vertical">Vertical (9:16)</option>
                    <option value="horizontal">Horizontal (16:9)</option>
                </select>
            </div>

            <div id="previewContainer" class="col-md-12 preview" style="display:none;">
                <div id="previewInner"></div>
            </div>

            <div class="actions col-md-12">
                <button type="button" class="btn cancel" onclick="window.location.href='../panel_principal.php'">Cancelar</button>
                <button type="submit" class="btn save">Guardar Video</button>
            </div>

        </form>

    </div>
</div>

<!-- LISTADO -->
<div class="card">
    <div class="card-header">
        <h3 class='animated pulse infinite'>
            <span class='glyphicon glyphicon-align-left'></span>
            Listado de Videos
        </h3>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <h4>Videos guardados</h4>

            <form method="POST">
            <table class="table table-striped table-bordered">
             <thead>
                <tr>
                    <th style="width:40px;">
                        <input type="checkbox" id="checkAll">
                    </th>
                    <th>ID</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Final</th>
                    <th>Vista</th>
                    <th style="width: 60px;">Acción</th>
                </tr>
            </thead>


                <tbody>
                    <?php if (!empty($banners_paginados)): ?>
                        <?php foreach ($banners_paginados as $b): ?>
                            <?php
                                $ruta = $b['ruta'] ?? '';
                                $vid  = obtenerYouTubeIdPHP($ruta);
                                $thumb = $vid ? "https://img.youtube.com/vi/{$vid}/hqdefault.jpg" : null;
                            ?>
                            <tr>
                                <td style="text-align:center;">
                                    <input type="checkbox"
                                        name="seleccionados[]"
                                        value="<?= (int)$b['id_visual'] ?>"
                                        style="width:18px;height:18px;cursor:pointer;">
                                </td>

                                <td><?= htmlspecialchars($b['id_visual'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($b['fecha_inicio'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($b['fecha_final'] ?? '-') ?></td>

                                <td>
                                    <?php if ($thumb): ?>
                                        <a href="<?= htmlspecialchars($ruta) ?>" target="_blank">
                                            <img src="<?= $thumb ?>" class="thumb-video">
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= htmlspecialchars($ruta) ?>" target="_blank">Ver</a>
                                    <?php endif; ?>
                                </td>

                                <td style="text-align:center;">
                                    <a href="CargaLinksMinutoImc?eliminar=<?= (int)$b['id_visual'] ?>"
                                    onclick="return confirm('¿Eliminar este video?')"
                                    style="color:red; font-size:18px;">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6">No hay videos registrados.</td></tr>
                    <?php endif; ?>
                </tbody>

            </table>
            
                <button type="submit"
                        class="btn save"
                        onclick="return confirm('¿Eliminar los registros seleccionados?')"
                        style="margin-top:10px;">
                    Eliminar seleccionados
                </button>

             </form>

        </div>

        <!-- Paginación -->
        <div style="text-align:center; margin-top:20px;">

    <div style="
        display:inline-flex;
        align-items:center;
        border:1px solid #ccc;
        border-radius:8px;
        overflow:hidden;
        font-size:14px;
    ">

        <!-- Flecha Anterior -->
        <a href="?pagina=<?= max(1, $pagina_actual - 1) . $qs_filtros ?>"
           style="padding:8px 12px; background:#fff; color:#000; text-decoration:none; display:flex; align-items:center;">
            &laquo;
        </a>

        <!-- Centro rojo X de Y -->
        <span style="
            padding:8px 20px;
            background:#c81f24;
            color:#fff;
            font-weight:bold;
            display:flex;
            align-items:center;
        ">
            <?= $pagina_actual ?> de <?= $total_paginas ?>
        </span>

        <!-- Flecha Siguiente -->
        <a href="?pagina=<?= min($total_paginas, $pagina_actual + 1) . $qs_filtros ?>"
           style="padding:8px 12px; background:#fff; color:#000; text-decoration:none; display:flex; align-items:center;">
            &raquo;
        </a>

    </div>

</div>


    </div>
</div>

</div>
</main>

<!-- PREVIEW DE YOUTUBE -->
<script>
function previewYouTube(url) {
    const cont = document.getElementById('previewContainer');
    const inner = document.getElementById('previewInner');
    cont.style.display = "none";
    inner.innerHTML = "";

    if (!url) return;

    const match = url.match(/(?:youtube\.com\/.*v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
    if (match) {
        const vid = match[1];
        const thumb = "https://img.youtube.com/vi/" + vid + "/hqdefault.jpg";

        inner.innerHTML = `
            <img src="${thumb}" style="max-width:300px; border-radius:10px;">
            <div><a href="https://youtu.be/${vid}" target="_blank">Abrir en YouTube</a></div>`;
        cont.style.display = "block";
    }
}
</script>

<?php
// Igual que visualpro_editar.php: gadgets y scripts del sistema al final de la página.
require_once('../../gadgets_modulos.php');
require_once "../../App/scripts.php";
require_once('../../gadget_scripts_modulos.php');
?>
<script>
document.getElementById('checkAll')?.addEventListener('change', function () {
    document.querySelectorAll('input[name="seleccionados[]"]').forEach(cb => {
        cb.checked = this.checked;
    });
});
</script>
</body>
</html>