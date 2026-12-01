<?php
require_once "../../App/Configuracion/config.php";
require_once '../../Core/ImacopTour/class_banner_portada.inc.php';

Conectar::Seguridad_Modular();

if (Helper::buscar_valor_en_array($_SESSION['mis_privilegios'], 193) === false) {
    echo "<script>javascript:history.back(1)</script>";
    exit;
}

$grup      = new BannerPortada();
$pagina    = $_GET['pagina']  ?? '0';
$buscar    = $_GET['bus']     ?? 'Todos';
$parametro = $_GET['param']   ?? 'Todos';
$num_reg_x_pag = $GLOBALS['num_reg_x_pag'] ?? 10;

/* ── BUSCAR ── */
if (isset($_POST['b_buscar'])) {
    $bus = $_POST['c_buscar_opcion'];
    if ($bus == 'Todos') {
        $param = 'Todos';
    } elseif ($bus == 'Fecha') {
        $param = $_POST['c_fecha_buscar'];
    } elseif ($bus == 'Estatus') {
        $param = $_POST['c_buscar_estatus'];
    } else {
        $param = 'Todos';
    }
    echo "<script>window.location='https://tu-dominio.example/Imacoptour.com/BannerPortada?pagina=0&bus={$bus}&param={$param}'</script>";
    exit;
}

/* ── ELIMINAR ── */
if (isset($_GET['eliminar']) && $_GET['eliminar'] != '') {
    $grup->eliminar($_GET['eliminar']);
    header('Location: https://tu-dominio.example/Imacoptour.com/BannerPortada?correcto=2');
    exit;
}

/* ── GUARDAR ── */
if (isset($_POST['b_guardar'])) {
    try {
        $resultado = $grup->guardar();
        if ($resultado) {
            echo "<script>alert('El Registro se Agrego Correctamente.');window.location='https://tu-dominio.example/Imacoptour.com/BannerPortada?correcto=1';</script>";
        } else {
            echo "<script>alert('Error al guardar el banner.');history.back();</script>";
        }
        exit;
    } catch (Throwable $e) {
        $msg = addslashes($e->getMessage());
        echo "<script>alert('Error: {$msg}');history.back();</script>";
        exit;
    }
}

/* ── INACTIVAR ── */
if (isset($_POST['b_seleccion_inactivar'])) {
    $grup->inactivar();
    header('Location: https://tu-dominio.example/Imacoptour.com/BannerPortada?correcto=3');
    exit;
}

/* ── ACTIVAR ── */
if (isset($_POST['b_seleccion_activar'])) {
    $grup->activar();
    header('Location: https://tu-dominio.example/Imacoptour.com/BannerPortada?correcto=4');
    exit;
}

/* ── ELIMINAR SELECCION ── */
if (isset($_POST['b_seleccion_eliminar'])) {
    $grup->eliminar_selecciones();
    header('Location: https://tu-dominio.example/Imacoptour.com/BannerPortada?correcto=5');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php require_once "../../App/metas.php"; ?>
</head>
<body>
<style>
.upload-wrap  { width:80%; min-width:400px; font-family:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial; }
.drop-zone    { border:2px dashed #6b7280; border-radius:12px; padding:20px; display:flex; gap:16px; align-items:center; justify-content:center; flex-direction:column; background:linear-gradient(180deg,rgba(99,102,241,0.02),rgba(0,0,0,0)); transition:border-color .15s,background-color .15s,box-shadow .15s; cursor:pointer; min-height:160px; position:relative; }
.drop-zone.dragover { border-color:#4f46e5; box-shadow:0 6px 24px rgba(79,70,229,.12); background-color:rgba(79,70,229,.03); }
.drop-zone .hint { text-align:center; color:#374151; font-size:15px; line-height:1.3; }
.drop-zone .hint small { display:block; color:#6b7280; margin-top:6px; font-size:13px; }
.drop-zone input[type="file"] { display:none; }
.previews { margin-top:16px; display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,260px)); justify-content:center; gap:12px; }
.preview-card { border:1px solid #e5e7eb; border-radius:8px; padding:8px; display:flex; flex-direction:column; gap:8px; align-items:center; width:260px; max-width:100%; position:relative; background:#e0e0e0; box-shadow:20px 20px 60px #bebebe,-20px -20px 60px #fff; }
.preview-thumb { width:100%; height:110px; display:flex; align-items:center; justify-content:center; overflow:hidden; border-radius:6px; background:#f8fafc; }
.preview-thumb img { max-width:100%; max-height:100%; object-fit:cover; display:block; }
.preview-meta { width:100%; text-align:center; font-size:13px; color:#374151; word-break:break-word; }
.preview-meta .name { font-weight:600; font-size:13px; color:#111827; }
.preview-meta .sub  { font-size:12px; color:#6b7280; margin-top:4px; }
.remove-btn { position:absolute; top:8px; right:8px; border:none; background:rgba(148,0,0,.6); border-radius:6px; padding:4px 6px; cursor:pointer; font-weight:700; height:28px; width:28px; }
.remove-btn:hover { background:rgba(199,54,54,.6); }
</style>

<?php require "../../App/Elementos/nav-modulos.php"; ?>

<div class="row">
    <div class="col-md-12">

        <!-- ── Panel de búsqueda ───────────────────── -->
        <div class="col-md-3">
            <form method="post" autocomplete="off">
                <br/><br/><br/>
                <div class="panel panel-default wow bounceInLeft">
                    <div class="panel-heading">
                        <span class="glyphicon glyphicon-search"></span>&nbsp;&nbsp;Búsquedas
                    </div>
                    <div class="panel-body">

                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-addon"><b><small>Buscar por:</small></b></div>
                                    <select onchange="filtro_busqueda()" name="c_buscar_opcion" id="c_buscar_opcion" class="form-control" style="font-size:12px;">
                                        <option value="Todos">Todos</option>
                                        <option value="Fecha">Fecha</option>
                                        <option value="Estatus">Estatus</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div id="div_fecha" class="col-md-12">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-addon"><b><small>Fecha:</small></b></div>
                                    <input type="date" class="form-control" name="c_fecha_buscar" id="c_fecha_buscar">
                                </div>
                            </div>
                        </div>

                        <div id="div_estatus_buscar" class="col-md-12">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-addon"><b><small>Estatus:</small></b></div>
                                    <select name="c_buscar_estatus" id="c_buscar_estatus" class="form-control" style="font-size:12px;">
                                        <option value="1">Activos</option>
                                        <option value="0">Inactivos</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div><!-- /panel-body -->
                    <div class="panel-footer text-right">
                        <button type="submit" name="b_buscar" class="btn btn-info">Buscar</button>
                    </div>
                </div>
            </form>
        </div><!-- /col-md-3 -->

        <!-- ── Contenido principal ─────────────────── -->
        <div class="col-md-9">

            <h3 class="animated pulse infinite">
                <span class="glyphicon glyphicon-align-left"></span> Banner de Portada
            </h3>

            <?php require_once '../../App/Mensajes/mensajes.php'; ?>

            <!-- Formulario de alta -->
            <form method="post" enctype="multipart/form-data" autocomplete="off">
                <div class="panel panel-default wow bounceInRight">
                    <div class="panel-heading">
                        <a class="contraer_expandir" role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario">
                            <span class="caret"></span>
                        </a>
                        <span class="titulo_panel">&nbsp;&nbsp;Agregar información de banner</span>
                        <button onclick="window.location='../Home'" title="Cerrar Ventana" type="button" class="close" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="panel-body panel-collapse collapse in" id="contraer_formulario">

                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-addon"><b>Título de portada:</b></div>
                                    <input type="text" name="c_titulo" id="c_titulo" class="form-control" placeholder="Título portada">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-addon"><b>Vigencia Inicio:</b></div>
                                    <input type="date" name="c_desde" id="c_desde" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-addon"><b>Vigencia Fin:</b></div>
                                    <input type="date" name="c_hasta" id="c_hasta" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="input-group">
                                    <div class="input-group-addon"><b>Estatus:</b></div>
                                    <select name="c_estatus" class="form-control">
                                        <option value="1">Activo</option>
                                        <option value="0">Inactivo</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 text-center" style="margin-top:15px;">
                            <div class="col-md-12 text-center">
                                <h4 class="texto_sans texto_negritas">Imagen</h4>
                            </div>
                            <div class="col-md-12">
                                <div style="display:flex;justify-content:center;">
                                    <div class="upload-wrap">
                                        <label class="drop-zone" id="dropZone">
                                            <input type="file" accept="image/*" id="c_imagen" name="c_imagen">
                                            <div class="hint" aria-hidden="true">
                                                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" style="display:block;margin:0 auto 8px auto;">
                                                    <path d="M12 3v10" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M19 10l-7-7-7 7" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <rect x="3" y="13" width="18" height="8" rx="2" stroke="#c7c7d1" stroke-width="1.2"/>
                                                </svg>
                                                <strong>Arrastra y suelta archivos aquí</strong>
                                                <small>O haz clic para seleccionar. Solo imágenes.</small>
                                            </div>
                                        </label>
                                        <div id="previews" class="previews" aria-live="polite"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div><!-- /panel-body -->

                    <div class="panel-footer text-right">
                        <button type="submit" onclick="return validar_formulario()" name="b_guardar" class="btn btn-default">Guardar</button>
                        <button onclick="window.location='https://tu-dominio.example/Imacoptour.com/BannerPortada'" type="button" class="btn btn-danger">Cancelar</button>
                    </div>
                </div>
            </form>

            <!-- ── Paginación ─── -->
            <?php if ($buscar != 'Nada') { ?>
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    <?php
                    $total_registros = 0;
                    if ($buscar == 'Todos') {
                        $total_registros = $grup->contar_todos();
                    } elseif ($buscar == 'Fecha') {
                        $total_registros = $grup->contar_todos_por_fecha($parametro);
                    } elseif ($buscar == 'Estatus') {
                        $total_registros = $grup->contar_todos_por_estatus($parametro);
                    }
                    $paginas = (int)ceil($total_registros / max(1, (int)$num_reg_x_pag));
                    if ($paginas == 0) { $paginas = 1; }

                    $anterior = max(0, $pagina - 1);
                    $siguiente = ($pagina + 1 >= $paginas) ? $pagina : $pagina + 1;
                    ?>
                    <li><a href="https://tu-dominio.example/Imacoptour.com/BannerPortada?pagina=<?php echo $anterior; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable" aria-label="Previous"><span>&laquo;</span></a></li>
                    <li class="active"><a href="https://tu-dominio.example/Imacoptour.com/BannerPortada?pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable"><?php echo ($pagina + 1); ?> De <?php echo $paginas; ?></a></li>
                    <li><a href="https://tu-dominio.example/Imacoptour.com/BannerPortada?pagina=<?php echo $siguiente; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable" aria-label="Next"><span>&raquo;</span></a></li>
                </ul>
            </nav>
            <?php } ?>

            <!-- ── Tabla de resultados ─── -->
            <?php
            if ($buscar != 'Nada') {
                $lista_resultados = [];
                if ($buscar == 'Todos') {
                    $lista_resultados = $grup->listar_todos($pagina * $num_reg_x_pag, $num_reg_x_pag);
                } elseif ($buscar == 'Fecha') {
                    $lista_resultados = $grup->listar_por_fecha($pagina * $num_reg_x_pag, $num_reg_x_pag, $parametro);
                } elseif ($buscar == 'Estatus') {
                    $lista_resultados = $grup->listar_por_estatus($pagina * $num_reg_x_pag, $num_reg_x_pag, $parametro);
                }

                $total_registros = count($lista_resultados);
                if ($total_registros > 0) { ?>
                <div class="table-responsive">
                    <h4>Lista de Banner</h4>
                    <form method="post">
                        <table id="mytable" class="table table-striped table-bordered table-list">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="checkall"><label for="checkall"> </label></th>
                                    <th class="text-center">Título</th>
                                    <th class="text-center">Vigencia Inicio</th>
                                    <th class="text-center">Vigencia Fin</th>
                                    <th class="text-center">Estatus</th>
                                    <th class="text-center">Imagen</th>
                                    <th class="text-center"><span class="glyphicon glyphicon-cog"></span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 0; $i < $total_registros; $i++) {
                                    $row = $lista_resultados[$i]; ?>
                                <tr>
                                    <td>
                                        <input name="check_seleccion[]" value="<?php echo $row['id_banner']; ?>" id="chek_<?php echo $i; ?>" type="checkbox" class="checkthis">
                                        <label for="chek_<?php echo $i; ?>"> </label>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['titulo_banner']); ?></td>
                                    <td class="text-center"><?php echo $row['desde']; ?></td>
                                    <td class="text-center"><?php echo $row['hasta']; ?></td>
                                    <td class="text-center">
                                        <?php if ($row['estatus'] == '1') { ?>
                                            <span class="label label-success">Activo</span>
                                        <?php } else { ?>
                                            <span class="label label-danger">Inactivo</span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($row['ruta_imagen'])) { ?>
                                        <img src="../../<?php echo htmlspecialchars($row['ruta_imagen']); ?>" width="120" class="img-thumbnail">
                                        <?php } ?>
                                    </td>
                                    <td class="text-center">
                                        <a onclick="if(confirm('\u00bfSeguro que deseas eliminar el registro?')){window.location='https://tu-dominio.example/Imacoptour.com/BannerPortada?eliminar=<?php echo $row['id_banner']; ?>&pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>';}" class="btn btn-danger btn-sm" title="Eliminar">
                                            <span class="glyphicon glyphicon-trash"></span>
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>

                                <!-- Fila de acciones masivas -->
                                <tr style="background:#e0e0e0">
                                    <td><span class="glyphicon glyphicon-check"></span></td>
                                    <td colspan="6">
                                        <button type="submit" name="b_seleccion_inactivar" title="Inactivar Seleccionados" class="btn btn-inactivar btn-xs"><span class="glyphicon glyphicon-off"></span></button>&nbsp;
                                        <button type="submit" name="b_seleccion_activar" title="Activar Seleccionados" class="btn btn-activar btn-xs"><span class="glyphicon glyphicon-off"></span></button>&nbsp;
                                        <button type="submit" name="b_seleccion_eliminar" onclick="return confirm('¿Seguro que deseas eliminar los seleccionados?')" title="Eliminar Seleccionados" class="btn btn-danger btn-xs"><span class="glyphicon glyphicon-trash"></span></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </form>
                </div>
                <?php }
            } ?>

        </div><!-- /col-md-9 -->

        <?php require_once('../../gadgets_modulos.php'); ?>

    </div><!-- /col-md-12 -->
</div><!-- /row -->

<?php require_once "../../App/scripts.php"; ?>

<script>
/* ── Validación del formulario ── */
function validar_formulario() {
    var titulo  = document.getElementById('c_titulo').value.trim();
    var desde   = document.getElementById('c_desde').value;
    var hasta   = document.getElementById('c_hasta').value;
    var imagen  = document.getElementById('c_imagen').value;

    if (titulo === '') {
        alert('Por favor, ingrese el título de portada.');
        document.getElementById('c_titulo').focus();
        return false;
    }
    if (desde === '') {
        alert('Por favor, seleccione la fecha de vigencia inicio.');
        document.getElementById('c_desde').focus();
        return false;
    }
    if (hasta === '') {
        alert('Por favor, seleccione la fecha de vigencia fin.');
        document.getElementById('c_hasta').focus();
        return false;
    }
    if (imagen === '') {
        alert('Por favor, seleccione una imagen para el banner.');
        return false;
    }
    return true;
}

/* ── Filtro de búsqueda ── */
function filtro_busqueda() {
    var opcion = document.getElementById('c_buscar_opcion').value;
    document.getElementById('div_fecha').style.display         = (opcion === 'Fecha')   ? 'block' : 'none';
    document.getElementById('div_estatus_buscar').style.display = (opcion === 'Estatus') ? 'block' : 'none';
}

/* ── Checkall ── */
document.addEventListener('DOMContentLoaded', function() {
    var ca = document.getElementById('checkall');
    if (ca) {
        ca.addEventListener('change', function() {
            var boxes = document.querySelectorAll('#mytable input[type=checkbox]');
            boxes.forEach(function(b) { b.checked = ca.checked; });
        });
    }

    // inicializar filtros ocultos
    filtro_busqueda();

    /* ── Preview de imagen ── */
    var inputImg = document.getElementById('c_imagen');
    if (inputImg) {
        inputImg.addEventListener('change', function(e) {
            var previews = document.getElementById('previews');
            previews.innerHTML = '';
            var archivo = e.target.files[0];
            if (!archivo) return;
            var reader = new FileReader();
            reader.onload = function(ev) {
                var card = document.createElement('div');
                card.className = 'preview-card';
                card.innerHTML =
                    '<div class="preview-thumb"><img src="' + ev.target.result + '"></div>' +
                    '<div class="preview-meta">' +
                        '<div class="name">' + archivo.name + '</div>' +
                        '<div class="sub">' + (archivo.size / 1024).toFixed(2) + ' KB</div>' +
                    '</div>';
                previews.appendChild(card);
            };
            reader.readAsDataURL(archivo);
        });
    }
});
</script>

<?php require_once('../../gadget_scripts_modulos.php'); ?>
</body>
</html>
