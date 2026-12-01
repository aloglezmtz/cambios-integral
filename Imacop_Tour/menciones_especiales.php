<?php
/*error_reporting(E_ALL);
ini_set('display_errors', 1);*/
 
require_once "../../App/Configuracion/config.php";


Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],216)===false ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}

// === ELIMINAR REGISTROS ===
$eliminar = $_GET['eliminar'] ?? null;
if ($eliminar!="") 
{
    $crud = new Crud();
    $resultado=$crud->select("ruta")->from("menciones_especiales_imacoptour")->where(" id='{$eliminar}' ")->execute();
    if($resultado){
        $lista=$crud->listar($resultado);
            if("../../".$lista[0]['ruta'])
            {
               unlink("../../".$lista[0]['ruta']);//!aliminar imagen
            }
    }

  $crud->delete()
    ->from("menciones_especiales_imacoptour")
     ->where("id = '$eliminar'")
     ->execute();
      header('https://tu-dominio.example/Imacoptour.com/MencionesEspeciales');
}

if (!empty($_POST['seleccionados'])) {
    $ids = implode(",", array_map('intval', $_POST['seleccionados']));
    $crud = new Crud();
    $crud->delete("menciones_especiales_imacoptour")
         ->where("id IN ($ids)")
         ->execute();
}

// === GUARDADO ===
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES['menciones_especiales_imacoptour'])) {

    $titulo = $_POST['c_titulo']??"";
    $fecha_inicio = $_POST['fecha_inicio'] ?? null;
    $fecha_fin = $_POST['fecha_fin'] ?? null;
    $descripcion =trim(mysqli_real_escape_string(Conectar::con(),$_POST['descripcion']) ?? '');
    $id_usuario_creo = $_SESSION['identidad'] ?? ($_POST['id_usuario_creo'] ?? null);

    $menciones_especiales_imacoptour = $_FILES['menciones_especiales_imacoptour'];
    $ruta_base = $_SERVER['DOCUMENT_ROOT'] . "/Upload/menciones_especiales_imacoptour/";
    $ruta_bd_base = "Upload/menciones_especiales_imacoptour/";

 

    if (!is_dir($ruta_base)) mkdir($ruta_base, 0777, true);

    $tipos_permitidos = ["image/jpeg", "image/png", "image/gif", "image/webp"];
    $tamano_max_permitido = 10 * 1024 * 1024; // 10 MB

    $nombre_archivo = $menciones_especiales_imacoptour['name'];
    $tipo_archivo = $menciones_especiales_imacoptour['type'];
    $tam_archivo = $menciones_especiales_imacoptour['size'];
    $error_archivo = $menciones_especiales_imacoptour['error'];
    $archivo_temporal = $menciones_especiales_imacoptour['tmp_name'];

    if (in_array($tipo_archivo, $tipos_permitidos) && $tam_archivo <= $tamano_max_permitido && $error_archivo === 0) {

        $nombre_unico = uniqid("menciones_especiales_imacoptour", true) . "_" . basename($nombre_archivo);
        $ruta_final = $ruta_base . $nombre_unico;
        $ruta_bd = $ruta_bd_base . $nombre_unico;



        if (move_uploaded_file($archivo_temporal, $ruta_final)) 
        {         
                    $crud = new Crud();                   
                        try {

                            $crud = new Crud();
                            $resultado = $crud->insert("menciones_especiales_imacoptour")
                                ->columns(
                                    "fecha_inicio",
                                    "fecha_fin",
                                    "ruta",
                                    "descripcion",
                                    "id_usuario_creo",
                                    "fecha_creacion",
                                    "titulo"
                                )
                                ->values(
                                    "'".$fecha_inicio."'",
                                    "'".$fecha_fin."'",
                                    "'".$ruta_bd."'",
                                    "'".$descripcion."'",
                                    "'".$id_usuario_creo."'",
                                    "'".date("Y-m-d H:i:s")."'",
                                    "'{$titulo}'"
                                )
                                ->execute();
                                 echo "<script>window.location='MencionesEspeciales?correcto=1';</script>";

                        } catch (Exception $e) {
                           echo "<script>window.location='MencionesEspeciales?error=1';</script>";
                        }    
        }
    }
}

// === CAPTURA DE BÚSQUEDA ===
$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
$campo = isset($_GET['campo']) ? trim($_GET['campo']) : 'ruta';
$fecha_desde = isset($_GET['fecha_desde']) ? trim($_GET['fecha_desde']) : '';
$fecha_hasta = isset($_GET['fecha_hasta']) ? trim($_GET['fecha_hasta']) : '';

// === CONSULTA DE MencionesEspeciales ===
$menciones_especiales_imacoptour = [];
try {
    $crud = new Crud();

    $campos_validos = ['id', 'fecha_inicio', 'fecha_fin', 'ruta', 'descripcion'];
    if (!in_array($campo, $campos_validos)) $campo = 'ruta';

    $condiciones = [];
     
    if ($busqueda !== '') {
        $condiciones[] = "$campo LIKE '%$busqueda%'";
    }
    if ($fecha_desde !== '' && $fecha_hasta !== '') {
        $condiciones[] = "(fecha_inicio >= '$fecha_desde' AND fecha_fin <= '$fecha_hasta')";
    }

    if (count($condiciones) > 0) {
        $where_sql = implode(' AND ', $condiciones);
        $resultado = $crud->select("*")->from("menciones_especiales_imacoptour")->where($where_sql)->order("id DESC")->execute();
    } else {
        $resultado = $crud->select("*")->from("menciones_especiales_imacoptour")->order("id DESC")->execute();
    }

    $menciones_especiales_imacoptour = $crud->listar($resultado);
} catch (Throwable $e) {
    $menciones_especiales_imacoptour = [];
}

// === PAGINACIÓN ===
$por_pagina = 15;
$total_registros = count($menciones_especiales_imacoptour);
$total_paginas = ceil($total_registros / $por_pagina);
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

if ($pagina_actual < 1) $pagina_actual = 1;
if ($pagina_actual > $total_paginas) $pagina_actual = $total_paginas;

$inicio = ($pagina_actual - 1) * $por_pagina;
$menciones_especiales_imacoptour_paginados = array_slice($menciones_especiales_imacoptour, $inicio, $por_pagina);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php require_once "../../App/metas.php"; ?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css">

    <style>
    :root{
        --rojo-imacop: #333;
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
        color:var( #f51111ff) ;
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
        background:  #f51111ff;
        color: #fff;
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
        vertical-align: middle;
    }
    th {
        background: var(--rojo-imacop);
        color: white;
    }
    tr:nth-child(even) {
        background: #f9f9f9;
    }
    .menciones_especiales_imacoptour-thumb {
        width: 90px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        transition: transform 0.2s;
    }
    .menciones_especiales_imacoptour-thumb:hover { transform: scale(1.08); }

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
</style>
</head>
<body>

<?php require_once $_SERVER['DOCUMENT_ROOT'] ."/App/Elementos/nav-modulos.php"; ?>

<main class="page">

    <!-- === PANEL LATERAL DE FILTROS === -->
   <div class="card-body">
    <aside class="sidebar-filtro">
        <h3><span class='glyphicon glyphicon-search'></span> Búsquedas</h3>
        <form method="get">

            <!-- Campo de búsqueda -->
            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <div class="input-group-addon"><b><small>Buscar por:</small></b></div>
                        <select name="campo" id="c_buscar_opcion" class="form-control" style="font-size:12px;">
                            <option value="ruta" <?= ($campo ?? '') == 'ruta' ? 'selected' : '' ?>>Ruta</option>
                            <option value="tipo" <?= ($campo ?? '') == 'tipo' ? 'selected' : '' ?>>Tipo</option>
                            <option value="id" <?= ($campo ?? '') == 'id' ? 'selected' : '' ?>>ID</option>
                            <option value="fecha_inicio" <?= ($campo ?? '') == 'fecha_inicio' ? 'selected' : '' ?>>Fecha Inicio</option>
                            <option value="fecha_fin" <?= ($campo ?? '') == 'fecha_fin' ? 'selected' : '' ?>>Fecha Final</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Buscar por Ruta -->
            <div class="col-md-12" id="div_ruta_buscar">
                <div class="form-group">
                    <div class="input-group">
                        <div class="input-group-addon"><b><small>Ruta:</small></b></div>
                        <input type="text" name="ruta" class="form-control" 
                               value="<?= htmlspecialchars($ruta ?? '') ?>" placeholder="Ruta a Buscar">
                    </div>
                </div>
            </div>

            <!-- Buscar por ID -->
            <div class="col-md-12" id="div_id_buscar">
                <div class="form-group">
                    <div class="input-group">
                        <div class="input-group-addon"><b><small>ID:</small></b></div>
                        <input type="text" name="id" class="form-control" 
                               value="<?= htmlspecialchars($id ?? '') ?>" placeholder="ID a Buscar">
                    </div>
                </div>
            </div>

            <!-- Buscar por Fecha Inicio -->
            <div class="col-md-12" id="div_fecha_inicio_buscar">
                <div class="form-group">
                    <div class="input-group">
                        <div class="input-group-addon"><b><small>Fecha Inicio:</small></b></div>
                        <input type="date" name="fecha_inicio" class="form-control" 
                               value="<?= htmlspecialchars($fecha_inicio ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- Buscar por Fecha Final -->
            <div class="col-md-12" id="div_fecha_fin_buscar">
                <div class="form-group">
                    <div class="input-group">
                        <div class="input-group-addon"><b><small>Fecha Final:</small></b></div>
                        <input type="date" name="fecha_fin" class="form-control" 
                               value="<?= htmlspecialchars($fecha_fin ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- Botón Buscar -->
            <div class="panel-footer text-right">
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
                    Agregar Mencion Especial
                </h3>
            </div>

            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" class="row">

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="c_titulo">Titulo</label>
                            <input id="c_titulo" name="c_titulo" type="text" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="fecha_inicio">Fecha de inicio</label>
                            <input id="fecha_inicio" name="fecha_inicio" type="date" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="fecha_fin">Fecha final</label>
                            <input id="fecha_fin" name="fecha_fin" type="date" class="form-control">
                        </div>
                    </div>    

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="ruta">Seleccionar Imagen</label>
                            <input id="ruta" name="menciones_especiales_imacoptour" type="file" accept="image/*" onchange="mostrarPreview(event)" required class="form-control">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="descripcion">Descripción de la imagen</label>
                                    <textarea
                                        id="descripcion"
                                        name="descripcion"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Ingrese la descripción"
                                        required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="preview" id="preview"></div>
                    </div>

                    <div class="actions col-md-12">
                        <button type="button" class="btn cancel" onclick="window.location.href='../panel_principal.php'">Cancelar</button>
                        <button type="submit" class="btn save">Guardar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- === Tabla de Banners === -->
        <div class="card">
            <div class="card-header">
                <h3 class='animated pulse infinite'>
                    <span class='glyphicon glyphicon-align-left'></span>
                    Listado de Menciones Especiales
                </h3>
            </div>

            <div class="card-body">
                <form method="post">
                    <div class="table-responsive">
                        <h4>Lista de Menciones especiales</h4>
                        <table id="mytable" class="table table-striped table-bordered table-list">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select_todos" onclick="seleccionar_todos(this)"><label for="select_todos"></label></th>
                                    <th>ID</th>
                                    <th>Fecha Inicio</th>
                                    <th>Fecha Final</th>
                                    <th>Descripcion</th>
                                    <th>Vista</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($menciones_especiales_imacoptour_paginados)): ?>
                                    <?php foreach ($menciones_especiales_imacoptour_paginados as $b): ?>
                                        <tr>
                                            <td>
                                                <input
                                                    name="seleccionados[]"
                                                    value="<?= $b['id'] ?>"
                                                    id="check_<?= $b['id'] ?>"
                                                    type="checkbox"
                                                    class="checkthis">

                                                <label for="check_<?= $b['id'] ?>"></label>
                                            </td>
                                            <td><?= htmlspecialchars($b['id']) ?></td>
                                            <td><?= htmlspecialchars($b['fecha_inicio'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($b['fecha_fin'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($b['descripcion']) ?></td>
                                            <td>
                                                <a href="/<?= htmlspecialchars($b['ruta']) ?>" target="_blank">
                                                    <img src="/<?= htmlspecialchars($b['ruta']) ?>" class="menciones_especiales_imacoptour-thumb" alt="menciones_especiales_imacoptour">
                                                </a>
                                            </td>
                                            <td>
                                                <button type="button" onclick="validar_eliminar(<?= $b['id'] ?>)" class="btn btn-danger btn-xs">
                                                    <span class='glyphicon glyphicon-trash'></span>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" style="text-align:center;">No hay menciones especiales registrados.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                        <div style="margin-top: 10px;">
                            <button type="submit" name="b_seleccion_eliminar" onclick="return validar_eliminar_seleccion()" class="btn btn-danger btn-xs">
                                <span class='glyphicon glyphicon-trash'></span> Eliminar Seleccionados
                            </button>
                        </div>
                    </div>

                    <!-- Paginación -->
                    <?php if ($busqueda != "Nada") { ?>
                    <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <?php
                            $paginas = $total_paginas;
                            if ($paginas == 0) { $paginas = 1; }
                            $pagina = $pagina_actual - 1;
                            if ($pagina < 0) $pagina = 0;
                            $anterior = $pagina - 1; if ($anterior < 0) $anterior = 0;
                            $siguiente = $pagina + 1; if ($siguiente >= $paginas) $siguiente = $pagina;
                        ?>
                        <li>
                            <a href="Banners?pagina=<?php echo $anterior + 1; ?>
                                &busqueda=<?php echo urlencode($busqueda); ?>
                                &campo=<?php echo urlencode($campo); ?>
                                &fecha_desde=<?php echo urlencode($fecha_desde); ?>
                                &fecha_hasta=<?php echo urlencode($fecha_hasta); ?>#mytable"
                            aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <li class="active">
                            <a href="#"><?php echo ($pagina + 1); ?> de <?php echo $paginas; ?></a>
                        </li>
                        <li>
                            <a href="Banners?pagina=<?php echo $siguiente + 1; ?>
                                &busqueda=<?php echo urlencode($busqueda); ?>
                                &campo=<?php echo urlencode($campo); ?>
                                &fecha_desde=<?php echo urlencode($fecha_desde); ?>
                                &fecha_hasta=<?php echo urlencode($fecha_hasta); ?>#mytable"
                            aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                    </nav>
                    <?php } ?>
                </form>
            </div>
        </div>

    </div>    
</main>

<script>
function mostrarPreview(event) {
    const preview = document.getElementById('preview');
    preview.innerHTML = '';
    const file = event.target.files[0];
    if (!file) return;
    const url = URL.createObjectURL(file);

    const img = document.createElement('img');
    img.src = url;
    img.style.display = 'block';
    preview.appendChild(img);
}

function validar_eliminar(id) {
    var r = confirm("Seguro Que Deseas Eliminar el Registro?");
    if (r == true) {
        window.location='MencionesEspeciales?eliminar=' + id + '&pagina=<?= $pagina_actual ?>&busqueda=<?= urlencode($busqueda) ?>&campo=<?= urlencode($campo) ?>';
    } else {
        alert('Operación cancelada');
        return false;
    }
}

function validar_eliminar_seleccion() {
    var r = confirm("Seguro Que Deseas Eliminar los Registros Seleccionados?");
    if (r == true) {
        return true;
    } else {
        alert('Operación cancelada');
        return false;
    }
}

function seleccionar_todos(source) {
    checkboxes = document.getElementsByName('seleccionados[]');
    for(var i=0, n=checkboxes.length;i<n;i++) {
        checkboxes[i].checked = source.checked;
    }
}
</script>
</body>
</html>
