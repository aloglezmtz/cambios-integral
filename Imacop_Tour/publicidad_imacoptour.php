<?php
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/
	require_once "../../App/Configuracion/config.php";
    require_once '../../Core/ImacopTour/class_imacoptour.inc.php';
    require_once '../../Core/ImacopTour/class_publicidad_imacoptour.inc.php';

    if(isset($_GET['ajax']) || isset($_GET['fetch']))
    {
        $submodulos = [];

        if($_GET['id_modulo']!="")
        {
            $inst = new PublicidadImacopTour;
            $submodulos = $inst -> obtener_submodulos_activos_fetch($_GET['id_modulo']);
        }

        header('Content-Type: application/json');
        echo json_encode($submodulos);
        exit;

    }

Conectar::Seguridad_Modular();

if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],215)===false){
    echo "<script>javascript:history.back(1)</script>";
    exit;
}





$objPublicidad = new PublicidadImacopTour;

if(isset($_GET['eliminar']) && $_GET['eliminar']!="")
{
    $objPublicidad = new PublicidadImacopTour;
    $objPublicidad->eliminar($_GET['eliminar']);
}

if(isset($_GET['eliminar_adjunto']) && $_GET['eliminar_adjunto']!="" && isset($_GET['campo']) && $_GET['campo']!="")
{
    $objPublicidad = new PublicidadImacopTour;
    $resultado = $objPublicidad->eliminar_documento($_GET['eliminar_adjunto'], $_GET['campo']);
    if($resultado) {
        header("Location: https://tu-dominio.example/Imacoptour.com/publicidadImacopTour?Correcto=1");
    } else {
        header("Location: https://tu-dominio.example/Imacoptour.com/publicidadImacopTour?Error=1");
    }
    exit;
}

if(isset($_POST['b_guardar']))
{
    if(isset($_POST['id_publicidad_edit']) && $_POST['id_publicidad_edit'] !== '')
    {
        $objPublicidad->actualizar();
    }
    else
    {
        $objPublicidad->guardar();
    }
}

if(isset($_POST['action']) && $_POST['action'] === 'subir_individual')
{
    $id_publicidad = $_POST['modal_id_publicidad'] ?? '';
    $campo = $_POST['modal_campo_documento'] ?? '';
    
    $valid_campos = [
        'ruta_imagen' => true,
        'ruta_imagen_agencia' => true,
        'ruta_itinerario' => true,
        'ruta_documento_informativo' => true
    ];
    
    if($id_publicidad != "" && isset($valid_campos[$campo]))
    {
        $objPublicidadIndividual = new PublicidadImacopTour();
        $resultado = $objPublicidadIndividual->actualizar_documento($id_publicidad, $campo, 'modal_file');
        if($resultado)
        {
            echo "<script>
                    alert('Archivo subido correctamente');
                    window.location='https://tu-dominio.example/Imacoptour.com/publicidadImacopTour?Correcto=1';
                </script>";
            exit;
        }
        else
        {
            echo "<script>
                    alert('Error al subir el archivo o formato no permitido');
                    window.location='https://tu-dominio.example/Imacoptour.com/publicidadImacopTour?Error=1';
                </script>";
            exit;
        }
    }
}

$buscar_opcion = $_GET['c_buscar_opcion'] ?? 'Todos';
$buscar_titulo = $_GET['c_buscar_titulo'] ?? '';
$buscar_tipo = $_GET['c_buscar_tipo'] ?? '';

// Configuración de Paginación
$pagina = isset($_GET['pagina']) ? max(0, (int)$_GET['pagina']) : 0;
$num_reg_x_pag = $GLOBALS['num_reg_x_pag'] ?? 10;

$objPublicidad = new PublicidadImacopTour;
$total_registros = $objPublicidad->contar_todos($buscar_opcion, $buscar_titulo, $buscar_tipo);
$paginas = ceil($total_registros / max(1, (int)$num_reg_x_pag));
if ($paginas == 0) { $paginas = 1; }

if ($pagina >= $paginas) {
    $pagina = $paginas - 1;
}
if ($pagina < 0) {
    $pagina = 0;
}

$offset = $pagina * $num_reg_x_pag;
$lista_publicidad = $objPublicidad->listar_todos($buscar_opcion, $buscar_titulo, $buscar_tipo, $offset, $num_reg_x_pag);



?>
<!DOCTYPE html>
<html lang="es">

	<head>
		<?php require_once "../../App/metas.php"; ?>
		<script>
			

		</script>
	</head>

	<body>
    <style>
        	    /* Contenedor general */
        .upload-wrap {
            width: 80%;
			min-width: 400px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }

        /* Cuadro arrastrable */
        .drop-zone {
            border: 2px dashed #6b7280; /* gris */
			
            border-radius: 12px;
            padding: 20px;
            display: flex;
            gap: 16px;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            background: linear-gradient(180deg, rgba(99,102,241,0.02), rgba(0,0,0,0.00));
            transition: border-color .15s ease, background-color .15s ease, box-shadow .15s ease;
            cursor: pointer;
            min-height: 160px;
            position: relative;
        }

        .drop-zone.dragover {
            border-color: #4f46e5;
            box-shadow: 0 6px 24px rgba(79,70,229,0.12);
            background-color: rgba(79,70,229,0.03);
        }

        .drop-zone .hint {
            text-align: center;
            color: #374151;
            font-size: 15px;
            line-height: 1.3;
        }

        .drop-zone .hint small {
            display: block;
            color: #6b7280;
            margin-top: 6px;
            font-size: 13px;
        }

        /* input file escondido */
        .drop-zone input[type="file"] {
            display: none;
        }

        /* Previews */
        .previews {
            margin-top: 16px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 260px));
            justify-content: center;
            gap: 12px;
            
        }

        .preview-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 8px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: center;
            justify-content: flex-start;
            width:260px;      /* tamaño fijo más bonito */
            max-width:100%;
            position:relative;
            background: #e0e0e0;
            box-shadow:  20px 20px 60px #bebebe,
                        -20px -20px 60px #ffffff;
        }

        .preview-thumb {
            width: 100%;
            height: 110px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 6px;
            background: #f8fafc;
        }

        .preview-thumb img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
            display:block;
        }

        .preview-meta {
            width: 100%;
            text-align: center;
            font-size: 13px;
            color: #374151;
            word-break: break-word;
        }

        .preview-meta .name {
            font-weight: 600;
            font-size: 13px;
            color: #111827;
        }

        .preview-meta .sub {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
        }

        .remove-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            border: none;
            background: rgba(0,0,0,0.06);
            border-radius: 6px;
            padding: 4px 6px;
            cursor: pointer;
            font-weight: 700;
            background-color: rgba(148, 0, 0,0.6);
            height:28px;
            width:28px;
        }

        .remove-btn:hover {
            background-color: rgba(199, 54, 54, 0.6);
        }

        /* Icono PDF simple */
        .pdf-icon {
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 72px;
            border-radius: 4px;
            background: linear-gradient(180deg,#fff 0%, #f5f5f5 100%);
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
            font-weight: 700;
            color: #ef4444;
            font-size: 14px;
        }

        .excel-icon {
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 72px;
            border-radius: 4px;
            background: linear-gradient(180deg,#fff 0%, #f5f5f5 100%);
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
            font-weight: 700;
            color: #128112;
            font-size: 14px;
        }

        .word-icon {
             margin-top: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 72px;
            border-radius: 4px;
            background: linear-gradient(180deg,#fff 0%, #f5f5f5 100%);
            box-shadow: 0 2px 6px rgba(0,0,0,0.04);
            font-weight: 700;
            color: #16358a;
            font-size: 14px;
        }

        /* Botones y utilidades */
        .controls {
            margin-top: 12px;
            display:flex;
            gap:8px;
            justify-content: flex-end;
        }

        .sr-only { /* accesibilidad */
            position: absolute;
            width:1px;
            height:1px;
            padding:0;
            margin:-1px;
            overflow:hidden;
            clip:rect(0,0,0,0);
            white-space:nowrap;
            border:0;
        }

		.card-check{
			width:350px;
			background:#fff;
			border-radius:18px;
			padding:12px 16px;
			display:flex;
			align-items:center;
			gap:15px;
			box-shadow:0 4px 12px rgba(0,0,0,0.08);
			transition:.2s;
			cursor:pointer;
		}

		.card-check:hover{
			transform:translateY(-2px);
			box-shadow:0 6px 18px rgba(0,0,0,0.12);
		}

		.card-check input[type="checkbox"]{
			width:15px;
			height:15px;
			accent-color:#000;
			cursor:pointer;
			margin: 0;
		}

		.card-check span{
			font-size:16px;
			color:#222;
			font-weight:500;
		}

    </style>
			<?php	require_once("../../App/Elementos/nav-modulos.php"); 	?>

			<!-- Page Content -->
	    <div class="row">
            <!-- Container -->
            <div class='col-md-12'>

                <div class='col-md-3'>

                    <form method='get' autocomplete="off">

                        <br/>
                        <br/>
                        <br/>

                        <div class="panel panel-default wow bounceInLeft">

                            <div class="panel-heading">
                                <span class='glyphicon glyphicon-search'></span>&nbsp;&nbsp;Búsquedas
                            </div>

                            <div class="panel-body">

                                <!-- Tipo de búsqueda -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <b><small>Buscar por:</small></b>
                                            </div>

                                            <select
                                                onchange="filtro_busqueda()"
                                                name="c_buscar_opcion"
                                                id="c_buscar_opcion"
                                                class="form-control">

                                                <option value="Todos" <?php echo ($buscar_opcion === 'Todos') ? 'selected' : ''; ?>>Todos</option>
                                                <option value="Titulo" <?php echo ($buscar_opcion === 'Titulo') ? 'selected' : ''; ?>>Título de publicacion</option>
                                                <option value="Tipo" <?php echo ($buscar_opcion === 'Tipo') ? 'selected' : ''; ?>>Tipo de publicacion</option>

                                            </select>

                                        </div>
                                    </div>
                                </div>

                                <!-- Buscar por título -->
                                <div id="div_titulo_buscar" class="col-md-12">
                                    <div class="form-group">
                                        <div class="input-group">

                                            <div class="input-group-addon">
                                                <b><small>Título:</small></b>
                                            </div>

                                            <input
                                                type="text"
                                                name="c_buscar_titulo"
                                                id="c_buscar_titulo"
                                                class="form-control"
                                                placeholder="Escriba el título"
                                                value="<?php echo htmlspecialchars($buscar_titulo, ENT_QUOTES, 'UTF-8'); ?>">

                                        </div>
                                    </div>
                                </div>

                                <!-- Buscar por tipo -->
                                <div id="div_tipo_buscar" class="col-md-12">
                                    <div class="form-group">
                                        <div class="input-group">

                                            <div class="input-group-addon">
                                                <b><small>Tipo:</small></b>
                                            </div>

                                            <select
                                                name="c_buscar_tipo"
                                                id="c_buscar_tipo"
                                                class="form-control">

                                                <option value="">--Seleccione--</option>
                                                <?php
                                                    $inst = new PublicidadImacopTour;
                                                    $modulos = $inst->obtener_modulos_publicidad();
                                                    $num_modulos = count($modulos);
                                                    for($i=0;$i<$num_modulos;$i++)
                                                    {
                                                        $sel = ($modulos[$i]['id'] == $buscar_tipo) ? 'selected' : '';
                                                        ?>
                                                            <option value="<?= $modulos[$i]['id']; ?>" <?= $sel; ?>><?= $modulos[$i]['modulo']; ?></option>
                                                        <?php
                                                    }
                                                ?>

                                            </select>

                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="panel-footer text-right">
                                <button type="submit" class="btn btn-info">
                                    Buscar
                                </button>
                            </div>

                        </div>

                    </form>

                </div>

                <div class="col-md-9">

                    <h3>
                        <span class="glyphicon glyphicon-align-left"></span>
                        Publicidad imacop tour
                                       <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id_publicidad_edit" id="id_publicidad_edit" value="">

                        <div class="panel panel-default">

                            <div class="panel-heading">
                                <span class="titulo_panel">
                                    Publicidad imacop tour
                                </span>

                                <button type="button" class="close">
                                    <span>&times;</span>
                                </button>
                            </div>

                            <div class="panel-body">

                                <div class="col-md-12">
                                    <div  id="div_titulo" class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <b>Titulo:</b>
                                            </div>
                                            <input type="text" class="form-control" name="c_titulo" id="c_titulo" placeholder="Titulo">
                                        </div>
                                    </div>
                                </div>

                            
                               



                                <div class="col-md-6">
                                    <div id="div_tipo" class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <b>Tipo:</b>
                                            </div>

                                            <select onchange='obtener_submodulos()' class="form-control"  name="c_tipo" id="c_tipo">

                                                <option value="">
                                                    Seleccione un tipo
                                                </option>

                                                <?
                                                    $inst = new PublicidadImacopTour;
                                                    $modulos = $inst -> obtener_modulos_publicidad();
                                                    $num_modulos = count($modulos);

                                                    for($i=0;$i<$num_modulos;$i++)
                                                    {
                                                        ?>
                                                            <option value="<?= $modulos[$i]['id']; ?>" ><?= $modulos[$i]['modulo']; ?></option>
                                                        <?php
                                                    }
                                                ?>

                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <script>
                                    async function obtener_submodulos()
                                    {
                                        var modulo = document.getElementById("c_tipo").value;
                                        var div_submodulo = document.getElementById("div_subcategoria");
                                        var select_submodulo = document.getElementById("c_subcategoria");

                                        const response = await fetch(
                                            `?fetch=1&id_modulo=${modulo}`
                                        );

                                        const data = await response.json();
                                        if (data.length > 0) {
                                            var html = `<option value="">Seleccione una subcategoría</option>`;
                                            data.forEach(item => {
                                                html += `<option value="${item.id}">${item.nombre}</option>`;
                                            });

                                            select_submodulo.innerHTML = html;
                                            div_submodulo.style.display = "block";
                                        }else
                                        {
                                            select_submodulo.value = "";
                                            div_submodulo.style.display = "none";
                                        }
                                        
                                    }
                                </script>

                                <div class="col-md-6" id="div_subcategoria" style="display: none;">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <b>Subcategoría:</b>
                                            </div>

                                            <select  class="form-control" name="c_subcategoria" id="c_subcategoria">
                                            <!--   <option value="">Seleccione una subcategoría</option>
                                                <option value="Cruceros">Cruceros</option>
                                                <option value="África">África</option>
                                                <option value="Oceanía">Oceanía</option>
                                                <option value="Universal Assistance">Universal Assistance</option>
                                                <option value="Disney">Disney</option>
                                                <option value="Tours y atracciones">Tours y atracciones</option>
                                                <option value="América del norte">América del norte</option>
                                                <option value="América Central">América Central</option>
                                                <option value="América del sur">América del sur</option>
                                                <option value="El Caribe">El Caribe</option>
                                                <option value="Renta de autos">Renta de autos</option>
                                                <option value="Destinos exóticos">Destinos exóticos</option>
                                                <option value="Europa">Europa</option>
                                                <option value="Oriente Medio">Oriente Medio</option>
                                                <option value="Asia">Asia</option>
                                                <option value="Mundial de Fútbol 2026">Mundial de Fútbol 2026</option>
                                                <option value="Aéreos">Aéreos</option> -->
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div  id="div_prioridad" class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <b>Prioridad:</b>
                                            </div>
                                            <select class="form-control" name="c_prioridad" id="c_prioridad">
                                                <option value="0">Sin prioridad</option>
                                                <option value="1">Baja</option>
                                                <option value="2">Media</option>
                                                <option value="3">Alta</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                              


                                <div class="col-md-6">
                                    <div id="div_fecha_inicio" class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <b>Fecha inicio</b>
                                            </div>

                                            <input type="date" class="form-control" min="<?php echo  date("Y-m-d"); ?>" name="c_fecha_inicio" id="c_fecha_inicio">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div id="div_fecha_fin" class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <b>Fecha fin</b>
                                            </div>

                                            <input type="date" class="form-control" min="<?php echo  date("Y-m-d"); ?>" name="c_fecha_fin" id="c_fecha_fin">
                                        </div>
                                    </div>
                                </div>
 

                                <div id="alerta_edicion_adjuntos" class="col-md-12 alert alert-info text-center" style="display: none; margin-top: 15px; font-weight: bold; font-size:12px;">
                                    <span class="glyphicon glyphicon-info-sign"></span> Modo Edición Activado: Los archivos adjuntos no se modifican desde este formulario. Para cambiar o eliminar los archivos adjuntos, utilice las opciones correspondientes en la tabla de registros inferiores.
                                </div>

                                <div id="seccion_adjuntos">
                                    <div class="col-md-12">
                                        <div class="col-md-6  text-center" id="div_imagen" style=" margin-top:15px; ">
                                        <div class="col-md-12 text-center" >
                                            <h4 class="texto_sans texto_negritas">Imagen</h4>
                                        </div>
                                        <div class="col-md-12">
                                            <div style="display:flex; justify-content:center;">
                                                <div class="upload-wrap">
                                            
                                                    <label class="drop-zone" id="dropZone">
                                                    
                                                        <input type="file" accept="image/*" class="c_imagen" id="c_imagen" name="c_imagen" />
                                                        <div class="hint" aria-hidden="true">
                                                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" style="display:block;margin:0 auto 8px auto;">
                                                                <path d="M12 3v10" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <path d="M19 10l-7-7-7 7" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <rect x="3" y="13" width="18" height="8" rx="2" stroke="#c7c7d1" stroke-width="1.2"/>
                                                            </svg>
                                                            <strong>Arrastra y suelta archivos aquí</strong>
                                                            <small>O haz clic para seleccionar. Imágenes se previsualizan; PDFs muestran su nombre.</small>
                                                        </div>
                                                    </label>

                                                    <div id="previews" class="previews" aria-live="polite"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                   
                                    <div class="col-md-6  text-center" id="div_imagen4" style=" margin-top:15px; ">
                                        <div class="col-md-12 text-center" >
                                            <h4 class="texto_sans texto_negritas">Imagen para Agencias</h4>
                                        </div>
                                        <div class="col-md-12">
                                            <div style="display:flex; justify-content:center;">
                                                <div class="upload-wrap">
                                            
                                                    <label class="drop-zone" id="dropZone4">
                                                    
                                                        <input type="file"  accept="image/*"class="c_imagen" id="c_imagen4" name="c_imagen4" />
                                                        <div class="hint" aria-hidden="true">
                                                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" style="display:block;margin:0 auto 8px auto;">
                                                                <path d="M12 3v10" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <path d="M19 10l-7-7-7 7" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <rect x="3" y="13" width="18" height="8" rx="2" stroke="#c7c7d1" stroke-width="1.2"/>
                                                            </svg>
                                                            <strong>Arrastra y suelta archivos aquí</strong>
                                                            <small>O haz clic para seleccionar. Imágenes se previsualizan; PDFs muestran su nombre.</small>
                                                        </div>
                                                    </label>

                                                    <div id="previews4" class="previews" aria-live="polite"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        
                                </div>

                              
                                <div class="col-md-12">
                                    <div class="col-md-6 text-center" id="div_imagen2" style=" margin-top:15px; ">
                                        <div class="col-md-12 text-center">
                                            <h4 class="texto_sans texto_negritas">Itinerario</h4>
                                        </div>
                                        <div class="col-md-12">
                                            <div style="display:flex; justify-content:center;">
                                                <div class="upload-wrap">

                                                    <label class="drop-zone" id="dropZone2">
                                                        <input type="file" accept="*" class="c_imagen" id="c_imagen2" name="c_imagen2" multiple />
                                                        <div class="hint" aria-hidden="true">
                                                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" style="display:block;margin:0 auto 8px auto;">
                                                                <path d="M12 3v10" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <path d="M19 10l-7-7-7 7" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <rect x="3" y="13" width="18" height="8" rx="2" stroke="#c7c7d1" stroke-width="1.2"/>
                                                            </svg>
                                                            <strong>Arrastra y suelta archivos aquí</strong>
                                                            <small>O haz clic para seleccionar. Imágenes se previsualizan; PDFs muestran su nombre.</small>
                                                        </div>
                                                    </label>

                                                    <div id="previews2" class="previews" aria-live="polite"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6  text-center" id="div_imagen3" style=" margin-top:15px; ">
                                        <div class="col-md-12 text-center">
                                            <h4 class="texto_sans texto_negritas">Documento Informativo</h4>
                                        </div>
                                        <div class="col-md-12">
                                                <div style="display:flex; justify-content:center;">
                                                    <div class="upload-wrap">

                                                        <label class="drop-zone" id="dropZone3">
                                                            <input type="file" accept="*" class="c_imagen" id="c_imagen3" name="c_imagen3" multiple />
                                                            <div class="hint" aria-hidden="true">
                                                                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" style="display:block;margin:0 auto 8px auto;">
                                                                    <path d="M12 3v10" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <path d="M19 10l-7-7-7 7" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                    <rect x="3" y="13" width="18" height="8" rx="2" stroke="#c7c7d1" stroke-width="1.2"/>
                                                                </svg>
                                                                <strong>Arrastra y suelta archivos aquí</strong>
                                                                <small>O haz clic para seleccionar. Imágenes se previsualizan; PDFs muestran su nombre.</small>
                                                            </div>
                                                        </label>

                                                        <div id="previews3" class="previews" aria-live="polite"></div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                </div> <!-- seccion_adjuntos -->

                            </div>

                            <!-- Primer  -->
                            <script>
                                // Referencias
                                const dropZone = document.getElementById('dropZone');
                                const fileInput = document.getElementById('c_imagen');
                                const previews = document.getElementById('previews');
                                const clearAllBtn = document.getElementById('clearAll');
                                const fakeUploadBtn = document.getElementById('fakeUpload');

                                // Mantener lista de archivos seleccionados en memoria (File objects)
                                let fileList = [];

                                // Evitar comportamiento por defecto del navegador para drag events
                                ['dragenter','dragover','dragleave','drop'].forEach(evtName => {
                                dropZone.addEventListener(evtName, preventDefaults, false);
                                document.body.addEventListener(evtName, preventDefaults, false);
                                });

                                function preventDefaults(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                }

                                // Efecto visual al arrastrar
                                ['dragenter','dragover'].forEach(name => {
                                dropZone.addEventListener(name, () => dropZone.classList.add('dragover'), false);
                                });
                                ['dragleave','drop'].forEach(name => {
                                dropZone.addEventListener(name, () => dropZone.classList.remove('dragover'), false);
                                });

                                // Manejar drop
                                dropZone.addEventListener('drop', (e) => {
                                const dt = e.dataTransfer;
                                const files = dt.files;
                                handleFiles(files);
                                });

                                // Cuando se elige por el input
                                fileInput.addEventListener('change', (e) => {
                                handleFiles(e.target.files);
                                // Reset input para permitir seleccionar mismo archivo después si se desea
                                //fileInput.value = '';
                                });

                                // Permitir abrir el file dialog al hacer click en la zona
                                //dropZone.addEventListener('click', () => fileInput.click());

                                // Manejar listado de archivos (FileList o array)
                                async function handleFiles(files) {
                                    
                                    const arr = Array.from(files);

                                    for (const f of arr) {

                                        // PDF normal
                                        if (
                                            f.type === 'application/pdf' ||
                                            (f.name && f.name.toLowerCase().endsWith('.pdf'))
                                        ) {

                                            const dup = fileList.some(existing =>
                                                existing.name === f.name &&
                                                existing.size === f.size &&
                                                existing.lastModified === f.lastModified
                                            );

                                            if (!dup) fileList.push(f);

                                            continue;
                                        }

                                        // Solo imágenes
                                        if (f.type.startsWith('image/'))
                                        {
                                            // Comprimir imagen
                                            const compressedFile = await compressImage(f);

                                            const dup = fileList.some(existing =>
                                                existing.name === compressedFile.name &&
                                                existing.size === compressedFile.size
                                            );

                                            if (!dup) {
                                                fileList.push(compressedFile);
                                            }
                                            continue;
                                        } 

                                        const dup = fileList.some(existing =>
                                            existing.name === f.name &&
                                            existing.size === f.size &&
                                            existing.lastModified === f.lastModified
                                        );

                                        if (!dup) fileList.push(f);

                                       
                                    }

                                    const dt = new DataTransfer();

                                 

                                    if (fileList.length === 2)
                                    {   
                                        fileList.splice(0, 1);
                                    }

                                    fileList.forEach(file => dt.items.add(file));

                                    fileInput.files = dt.files;

                                    renderPreviews();
                                }

                                function compressImage(file) {
                                    return new Promise((resolve) => {

                                        const img = new Image();

                                        img.src = URL.createObjectURL(file);

                                        img.onload = () => {

                                            const canvas = document.createElement('canvas');
                                            const ctx = canvas.getContext('2d');

                                            let width = img.width;
                                            let height = img.height;

                                            const maxWidth = 1200;

                                            if (width > maxWidth) {

                                                height *= maxWidth / width;
                                                width = maxWidth;
                                            }

                                            canvas.width = width;
                                            canvas.height = height;

                                            ctx.drawImage(img, 0, 0, width, height);

                                            canvas.toBlob((blob) => {

                                                const newFile = new File(
                                                    [blob],
                                                    file.name,
                                                    {
                                                        type: file.type,
                                                        lastModified: Date.now()
                                                    }
                                                );

                                                console.log(
                                                    'Original:',
                                                    (file.size / 1024).toFixed(0) + ' KB'
                                                );

                                                console.log(
                                                    'Comprimida:',
                                                    (blob.size / 1024).toFixed(0) + ' KB'
                                                );

                                                resolve(newFile);

                                            }, file.type, 0.7);

                                        };

                                    });
                                }

                                // Renderizar previsualizaciones
                               function renderPreviews() {

                                    previews.innerHTML = '';

                                
                                    


                                    if (fileList.length === 0) {
                                        previews.innerHTML = '';
                                        return;
                                    }

                                    fileList.forEach((file, index) => {

                                        const card = document.createElement('div');
                                        card.className = 'preview-card';
                                        card.setAttribute('data-index', index);

                                        // Botón quitar
                                        const removeBtn = document.createElement('button');
                                        removeBtn.className = 'remove-btn';
                                        removeBtn.title = 'Quitar';
                                        removeBtn.type = 'button';
                                        removeBtn.innerText = '✕';

                                        removeBtn.addEventListener('click', () => {
                                            removeFile(index);
                                        });

                                        card.appendChild(removeBtn);

                                        // Thumb container
                                        const thumb = document.createElement('div');
                                        thumb.className = 'preview-thumb';

                                        // Meta
                                        const meta = document.createElement('div');
                                        meta.className = 'preview-meta';

                                        const nameEl = document.createElement('div');
                                        nameEl.className = 'name';
                                        nameEl.textContent = file.name;

                                        const sub = document.createElement('div');
                                        sub.className = 'sub';
                                        sub.textContent = humanFileSize(file.size);

                                        const isImage =
                                            file.type.startsWith('image/') ||
                                            /\.(jpe?g|png|gif|bmp|webp|svg)$/i.test(file.name);

                                        const isPdf =
                                            file.type === 'application/pdf' ||
                                            /\.pdf$/i.test(file.name);

                                        const isExcel =
                                            file.type.includes('spreadsheet') ||
                                            file.type.includes('excel') ||
                                            /\.(xlsx?|xlsm)$/i.test(file.name);

                                        const isWord =
                                            file.type.includes('word') ||
                                            file.type.includes('document') ||
                                            /\.(docx?|docm)$/i.test(file.name);

                                        // IMAGEN
                                        if (isImage) {

                                            const img = document.createElement('img');

                                            img.src = URL.createObjectURL(file);

                                            img.onload = () => {
                                                URL.revokeObjectURL(img.src);
                                            };

                                            thumb.appendChild(img);

                                        } else {

                                            const fileWrap = document.createElement('div');
                                            fileWrap.style.display = 'flex';
                                            fileWrap.style.flexDirection = 'column';
                                            fileWrap.style.alignItems = 'center';
                                            fileWrap.style.justifyContent = 'center';
                                            fileWrap.style.gap = '6px';

                                            const icon = document.createElement('div');

                                            if (isPdf) {
                                                icon.className = 'pdf-icon';
                                                icon.textContent = 'PDF';
                                            } else if (isExcel) {
                                                icon.className = 'excel-icon';
                                                icon.textContent = 'XLS';
                                            } else if (isWord) {
                                                icon.className = 'word-icon';
                                                icon.textContent = 'DOC';
                                            } else {
                                                icon.className = 'file-icon';
                                                icon.textContent = 'FILE';
                                            }

                                            fileWrap.appendChild(icon);

                                            const ext = document.createElement('div');
                                            ext.style.fontSize = '12px';
                                            ext.style.color = '#6b7280';

                                            if (isPdf) {
                                                ext.textContent = 'Documento PDF';
                                            } else if (isExcel) {
                                                ext.textContent = 'Hoja de cálculo';
                                            } else if (isWord) {
                                                ext.textContent = 'Documento Word';
                                            } else {
                                                ext.textContent = 'Archivo';
                                            }

                                            fileWrap.appendChild(ext);
                                            thumb.appendChild(fileWrap);
                                        }

                                        meta.appendChild(nameEl);
                                        meta.appendChild(sub);

                                        card.appendChild(thumb);
                                        card.appendChild(meta);

                                        previews.appendChild(card);
                                    });
                                }

                                // Eliminar por índice
                                function removeFile(index) {
                                fileList = fileList.filter((_, i) => i !== index);

                                const dt = new DataTransfer();
                                fileList.forEach(file => dt.items.add(file));
                                fileInput.files = dt.files;

                                renderPreviews();
                                }

                                // Botón limpiar
                                clearAllBtn.addEventListener('click', () => {
                                    console.log("se apreto boton borrar");
                                fileList = [];
                                renderPreviews();
                                });

                                // Simular subida (ejemplo)
                                fakeUploadBtn.addEventListener('click', () => {
                                if (fileList.length === 0) {
                                    alert('No hay archivos para subir.');
                                    return;
                                }
                                // Aquí podrías armar un FormData y subir vía fetch.
                                // Ejemplo de cómo mostrar lo que se subirá:
                                const names = fileList.map(f => f.name).join('\\n');
                                alert('Simulando subida de:\\n' + names);
                                });

                                // Helper tamaño legible
                                function humanFileSize(size) {
                                if (size === 0) return '0 B';
                                const i = Math.floor(Math.log(size) / Math.log(1024));
                                const sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
                                return (size / Math.pow(1024, i)).toFixed(i ? 1 : 0) + ' ' + sizes[i];
                                }
                            </script>

                            <!-- Segundo  -->
                            <script>
                                // Referencias
                                const dropZone2 = document.getElementById('dropZone2');
                                const fileInput2 = document.getElementById('c_imagen2');
                                const previews2 = document.getElementById('previews2');
                                const clearAllBtn2 = document.getElementById('clearAll2');
                                const fakeUploadBtn2 = document.getElementById('fakeUpload2');

                                // Mantener lista de archivos seleccionados en memoria (File objects)
                                let fileList2 = [];

                                // Evitar comportamiento por defecto del navegador para drag events
                                ['dragenter','dragover','dragleave','drop'].forEach(evtName => {
                                dropZone2.addEventListener(evtName, preventDefaults, false);
                                document.body.addEventListener(evtName, preventDefaults, false);
                                });

                                function preventDefaults(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                }

                                // Efecto visual al arrastrar
                                ['dragenter','dragover'].forEach(name => {
                                dropZone2.addEventListener(name, () => dropZone2.classList.add('dragover'), false);
                                });
                                ['dragleave','drop'].forEach(name => {
                                dropZone2.addEventListener(name, () => dropZone2.classList.remove('dragover'), false);
                                });

                                // Manejar drop
                                dropZone2.addEventListener('drop', (e) => {
                                const dt = e.dataTransfer;
                                const files = dt.files;
                                handleFiles2(files);
                                });

                                // Cuando se elige por el input
                                fileInput2.addEventListener('change', (e) => {
                                handleFiles2(e.target.files);
                                // Reset input para permitir seleccionar mismo archivo después si se desea
                                //fileInput2.value = '';
                                });

                                // Permitir abrir el file dialog al hacer click en la zona
                                //dropZone2.addEventListener('click', () => fileInput2.click());

                                // Manejar listado de archivos (fileList2 o array)
                                async function handleFiles2(files) {
                                    
                                    const arr = Array.from(files);

                                    for (const f of arr) {

                                        // PDF normal
                                        if (
                                            f.type === 'application/pdf' ||
                                            (f.name && f.name.toLowerCase().endsWith('.pdf'))
                                        ) {

                                            const dup = fileList2.some(existing =>
                                                existing.name === f.name &&
                                                existing.size === f.size &&
                                                existing.lastModified === f.lastModified
                                            );

                                            if (!dup) fileList2.push(f);

                                            continue;
                                        }

                                        // Solo imágenes
                                        if (f.type.startsWith('image/'))
                                        {
                                            // Comprimir imagen
                                            const compressedFile = await compressImage2(f);

                                            const dup = fileList2.some(existing =>
                                                existing.name === compressedFile.name &&
                                                existing.size === compressedFile.size
                                            );

                                            if (!dup) {
                                                fileList2.push(compressedFile);
                                            }
                                            continue;
                                        } 

                                        const dup = fileList2.some(existing =>
                                            existing.name === f.name &&
                                            existing.size === f.size &&
                                            existing.lastModified === f.lastModified
                                        );

                                        if (!dup) fileList2.push(f);

                                       
                                    }

                                    const dt = new DataTransfer();

                                 

                                    if (fileList2.length === 2)
                                    {   
                                        fileList2.splice(0, 1);
                                    }

                                    fileList2.forEach(file => dt.items.add(file));

                                    fileInput2.files = dt.files;

                                    renderpreviews2();
                                }

                                function compressImage2(file) {
                                    return new Promise((resolve) => {

                                        const img = new Image();

                                        img.src = URL.createObjectURL(file);

                                        img.onload = () => {

                                            const canvas = document.createElement('canvas');
                                            const ctx = canvas.getContext('2d');

                                            let width = img.width;
                                            let height = img.height;

                                            const maxWidth = 1200;

                                            if (width > maxWidth) {

                                                height *= maxWidth / width;
                                                width = maxWidth;
                                            }

                                            canvas.width = width;
                                            canvas.height = height;

                                            ctx.drawImage(img, 0, 0, width, height);

                                            canvas.toBlob((blob) => {

                                                const newFile = new File(
                                                    [blob],
                                                    file.name,
                                                    {
                                                        type: file.type,
                                                        lastModified: Date.now()
                                                    }
                                                );

                                                console.log(
                                                    'Original:',
                                                    (file.size / 1024).toFixed(0) + ' KB'
                                                );

                                                console.log(
                                                    'Comprimida:',
                                                    (blob.size / 1024).toFixed(0) + ' KB'
                                                );

                                                resolve(newFile);

                                            }, file.type, 0.7);

                                        };

                                    });
                                }

                                // Renderizar previsualizaciones
                               function renderpreviews2() {

                                    previews2.innerHTML = '';

                                    if (fileList2.length === 0) {
                                        previews2.innerHTML = '';
                                        return;
                                    }

                                    fileList2.forEach((file, index) => {

                                        const card = document.createElement('div');
                                        card.className = 'preview-card';
                                        card.setAttribute('data-index', index);

                                        // Botón quitar
                                        const removeBtn = document.createElement('button');
                                        removeBtn.className = 'remove-btn';
                                        removeBtn.title = 'Quitar';
                                        removeBtn.type = 'button';
                                        removeBtn.innerText = '✕';

                                        removeBtn.addEventListener('click', () => {
                                            removeFile2(index);
                                        });

                                        card.appendChild(removeBtn);

                                        // Thumb container
                                        const thumb = document.createElement('div');
                                        thumb.className = 'preview-thumb';

                                        // Meta
                                        const meta = document.createElement('div');
                                        meta.className = 'preview-meta';

                                        const nameEl = document.createElement('div');
                                        nameEl.className = 'name';
                                        nameEl.textContent = file.name;

                                        const sub = document.createElement('div');
                                        sub.className = 'sub';
                                        sub.textContent = humanFileSize(file.size);

                                        const isImage =
                                            file.type.startsWith('image/') ||
                                            /\.(jpe?g|png|gif|bmp|webp|svg)$/i.test(file.name);

                                        const isPdf =
                                            file.type === 'application/pdf' ||
                                            /\.pdf$/i.test(file.name);

                                        const isExcel =
                                            file.type.includes('spreadsheet') ||
                                            file.type.includes('excel') ||
                                            /\.(xlsx?|xlsm)$/i.test(file.name);

                                        const isWord =
                                            file.type.includes('word') ||
                                            file.type.includes('document') ||
                                            /\.(docx?|docm)$/i.test(file.name);

                                        // IMAGEN
                                        if (isImage) {

                                            const img = document.createElement('img');

                                            img.src = URL.createObjectURL(file);

                                            img.onload = () => {
                                                URL.revokeObjectURL(img.src);
                                            };

                                            thumb.appendChild(img);

                                        } else {

                                            const fileWrap = document.createElement('div');
                                            fileWrap.style.display = 'flex';
                                            fileWrap.style.flexDirection = 'column';
                                            fileWrap.style.alignItems = 'center';
                                            fileWrap.style.justifyContent = 'center';
                                            fileWrap.style.gap = '6px';

                                            const icon = document.createElement('div');

                                            if (isPdf) {
                                                icon.className = 'pdf-icon';
                                                icon.textContent = 'PDF';
                                            } else if (isExcel) {
                                                icon.className = 'excel-icon';
                                                icon.textContent = 'XLS';
                                            } else if (isWord) {
                                                icon.className = 'word-icon';
                                                icon.textContent = 'DOC';
                                            } else {
                                                icon.className = 'file-icon';
                                                icon.textContent = 'FILE';
                                            }

                                            fileWrap.appendChild(icon);

                                            const ext = document.createElement('div');
                                            ext.style.fontSize = '12px';
                                            ext.style.color = '#6b7280';

                                            if (isPdf) {
                                                ext.textContent = 'Documento PDF';
                                            } else if (isExcel) {
                                                ext.textContent = 'Hoja de cálculo';
                                            } else if (isWord) {
                                                ext.textContent = 'Documento Word';
                                            } else {
                                                ext.textContent = 'Archivo';
                                            }

                                            fileWrap.appendChild(ext);
                                            thumb.appendChild(fileWrap);
                                        }

                                        meta.appendChild(nameEl);
                                        meta.appendChild(sub);

                                        card.appendChild(thumb);
                                        card.appendChild(meta);

                                        previews2.appendChild(card);
                                    });
                                }

                                // Eliminar por índice
                                function removeFile2(index) {
                                fileList2 = fileList2.filter((_, i) => i !== index);

                                const dt = new DataTransfer();
                                fileList2.forEach(file => dt.items.add(file));
                                fileInput2.files = dt.files;

                                renderpreviews2();
                                }

                                // Botón limpiar
                                clearAllBtn2.addEventListener('click', () => {
                                    console.log("se apreto boton borrar");
                                fileList2 = [];
                                renderpreviews2();
                                });

                                // Simular subida (ejemplo)
                                fakeUploadBtn2.addEventListener('click', () => {
                                if (fileList2.length === 0) {
                                    alert('No hay archivos para subir.');
                                    return;
                                }
                                // Aquí podrías armar un FormData y subir vía fetch.
                                // Ejemplo de cómo mostrar lo que se subirá:
                                const names = fileList2.map(f => f.name).join('\\n');
                                alert('Simulando subida de:\\n' + names);
                                });

                                
                            </script>

                            <!-- Tercero  -->
                            <script>
                                // Referencias
                                const dropZone3 = document.getElementById('dropZone3');
                                const fileInput3 = document.getElementById('c_imagen3');
                                const previews3 = document.getElementById('previews3');
                                const clearAllBtn3 = document.getElementById('clearAll3');
                                const fakeUploadBtn3 = document.getElementById('fakeUpload3');

                                // Mantener lista de archivos seleccionados en memoria (File objects)
                                let fileList3 = [];

                                // Evitar comportamiento por defecto del navegador para drag events
                                ['dragenter','dragover','dragleave','drop'].forEach(evtName => {
                                dropZone3.addEventListener(evtName, preventDefaults, false);
                                document.body.addEventListener(evtName, preventDefaults, false);
                                });

                                function preventDefaults(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                }

                                // Efecto visual al arrastrar
                                ['dragenter','dragover'].forEach(name => {
                                dropZone3.addEventListener(name, () => dropZone3.classList.add('dragover'), false);
                                });
                                ['dragleave','drop'].forEach(name => {
                                dropZone3.addEventListener(name, () => dropZone3.classList.remove('dragover'), false);
                                });

                                // Manejar drop
                                dropZone3.addEventListener('drop', (e) => {
                                const dt = e.dataTransfer;
                                const files = dt.files;
                                handleFiles3(files);
                                });

                                // Cuando se elige por el input
                                fileInput3.addEventListener('change', (e) => {
                                handleFiles3(e.target.files);
                                // Reset input para permitir seleccionar mismo archivo después si se desea
                                //fileInput3.value = '';
                                });

                                // Permitir abrir el file dialog al hacer click en la zona
                                //dropZone3.addEventListener('click', () => fileInput3.click());

                                // Manejar listado de archivos (fileList3 o array)
                                async function handleFiles3(files) {
                                    
                                    const arr = Array.from(files);

                                    for (const f of arr) {

                                        // PDF normal
                                        if (
                                            f.type === 'application/pdf' ||
                                            (f.name && f.name.toLowerCase().endsWith('.pdf'))
                                        ) {

                                            const dup = fileList3.some(existing =>
                                                existing.name === f.name &&
                                                existing.size === f.size &&
                                                existing.lastModified === f.lastModified
                                            );

                                            if (!dup) fileList3.push(f);

                                            continue;
                                        }

                                        // Solo imágenes
                                        if (f.type.startsWith('image/'))
                                        {
                                            // Comprimir imagen
                                            const compressedFile = await compressImage3(f);

                                            const dup = fileList3.some(existing =>
                                                existing.name === compressedFile.name &&
                                                existing.size === compressedFile.size
                                            );

                                            if (!dup) {
                                                fileList3.push(compressedFile);
                                            }
                                            continue;
                                        } 

                                        const dup = fileList3.some(existing =>
                                            existing.name === f.name &&
                                            existing.size === f.size &&
                                            existing.lastModified === f.lastModified
                                        );

                                        if (!dup) fileList3.push(f);

                                       
                                    }

                                    const dt = new DataTransfer();

                                 

                                    if (fileList3.length === 2)
                                    {   
                                        fileList3.splice(0, 1);
                                    }

                                    fileList3.forEach(file => dt.items.add(file));

                                    fileInput3.files = dt.files;

                                    renderpreviews3();
                                }

                                function compressImage3(file) {
                                    return new Promise((resolve) => {

                                        const img = new Image();

                                        img.src = URL.createObjectURL(file);

                                        img.onload = () => {

                                            const canvas = document.createElement('canvas');
                                            const ctx = canvas.getContext('2d');

                                            let width = img.width;
                                            let height = img.height;

                                            const maxWidth = 1200;

                                            if (width > maxWidth) {

                                                height *= maxWidth / width;
                                                width = maxWidth;
                                            }

                                            canvas.width = width;
                                            canvas.height = height;

                                            ctx.drawImage(img, 0, 0, width, height);

                                            canvas.toBlob((blob) => {

                                                const newFile = new File(
                                                    [blob],
                                                    file.name,
                                                    {
                                                        type: file.type,
                                                        lastModified: Date.now()
                                                    }
                                                );

                                                console.log(
                                                    'Original:',
                                                    (file.size / 1024).toFixed(0) + ' KB'
                                                );

                                                console.log(
                                                    'Comprimida:',
                                                    (blob.size / 1024).toFixed(0) + ' KB'
                                                );

                                                resolve(newFile);

                                            }, file.type, 0.7);

                                        };

                                    });
                                }

                                // Renderizar previsualizaciones
                               function renderpreviews3() {

                                    previews3.innerHTML = '';

                                
                                    


                                    if (fileList3.length === 0) {
                                        previews3.innerHTML = '';
                                        return;
                                    }

                                    fileList3.forEach((file, index) => {

                                        const card = document.createElement('div');
                                        card.className = 'preview-card';
                                        card.setAttribute('data-index', index);

                                        // Botón quitar
                                        const removeBtn = document.createElement('button');
                                        removeBtn.className = 'remove-btn';
                                        removeBtn.title = 'Quitar';
                                        removeBtn.type = 'button';
                                        removeBtn.innerText = '✕';

                                        removeBtn.addEventListener('click', () => {
                                            removeFile3(index);
                                        });

                                        card.appendChild(removeBtn);

                                        // Thumb container
                                        const thumb = document.createElement('div');
                                        thumb.className = 'preview-thumb';

                                        // Meta
                                        const meta = document.createElement('div');
                                        meta.className = 'preview-meta';

                                        const nameEl = document.createElement('div');
                                        nameEl.className = 'name';
                                        nameEl.textContent = file.name;

                                        const sub = document.createElement('div');
                                        sub.className = 'sub';
                                        sub.textContent = humanFileSize(file.size);

                                        const isImage =
                                            file.type.startsWith('image/') ||
                                            /\.(jpe?g|png|gif|bmp|webp|svg)$/i.test(file.name);

                                        const isPdf =
                                            file.type === 'application/pdf' ||
                                            /\.pdf$/i.test(file.name);

                                        const isExcel =
                                            file.type.includes('spreadsheet') ||
                                            file.type.includes('excel') ||
                                            /\.(xlsx?|xlsm)$/i.test(file.name);

                                        const isWord =
                                            file.type.includes('word') ||
                                            file.type.includes('document') ||
                                            /\.(docx?|docm)$/i.test(file.name);

                                        // IMAGEN
                                        if (isImage) {

                                            const img = document.createElement('img');

                                            img.src = URL.createObjectURL(file);

                                            img.onload = () => {
                                                URL.revokeObjectURL(img.src);
                                            };

                                            thumb.appendChild(img);

                                        } else {

                                            const fileWrap = document.createElement('div');
                                            fileWrap.style.display = 'flex';
                                            fileWrap.style.flexDirection = 'column';
                                            fileWrap.style.alignItems = 'center';
                                            fileWrap.style.justifyContent = 'center';
                                            fileWrap.style.gap = '6px';

                                            const icon = document.createElement('div');

                                            if (isPdf) {
                                                icon.className = 'pdf-icon';
                                                icon.textContent = 'PDF';
                                            } else if (isExcel) {
                                                icon.className = 'excel-icon';
                                                icon.textContent = 'XLS';
                                            } else if (isWord) {
                                                icon.className = 'word-icon';
                                                icon.textContent = 'DOC';
                                            } else {
                                                icon.className = 'file-icon';
                                                icon.textContent = 'FILE';
                                            }

                                            fileWrap.appendChild(icon);

                                            const ext = document.createElement('div');
                                            ext.style.fontSize = '12px';
                                            ext.style.color = '#6b7280';

                                            if (isPdf) {
                                                ext.textContent = 'Documento PDF';
                                            } else if (isExcel) {
                                                ext.textContent = 'Hoja de cálculo';
                                            } else if (isWord) {
                                                ext.textContent = 'Documento Word';
                                            } else {
                                                ext.textContent = 'Archivo';
                                            }

                                            fileWrap.appendChild(ext);
                                            thumb.appendChild(fileWrap);
                                        }

                                        meta.appendChild(nameEl);
                                        meta.appendChild(sub);

                                        card.appendChild(thumb);
                                        card.appendChild(meta);

                                        previews3.appendChild(card);
                                    });
                                }

                                // Eliminar por índice
                                function removeFile3(index) {
                                fileList3 = fileList3.filter((_, i) => i !== index);

                                const dt = new DataTransfer();
                                fileList3.forEach(file => dt.items.add(file));
                                fileInput3.files = dt.files;

                                renderpreviews3();
                                }

                                // Botón limpiar
                                clearAllBtn3.addEventListener('click', () => {
                                    console.log("se apreto boton borrar");
                                fileList3 = [];
                                renderpreviews3();
                                });

                                // Simular subida (ejemplo)
                                fakeUploadBtn3.addEventListener('click', () => {
                                if (fileList3.length === 0) {
                                    alert('No hay archivos para subir.');
                                    return;
                                }
                                // Aquí podrías armar un FormData y subir vía fetch.
                                // Ejemplo de cómo mostrar lo que se subirá:
                                const names = fileList3.map(f => f.name).join('\\n');
                                alert('Simulando subida de:\\n' + names);
                                });

                                
                            </script>

                             <!-- Cuarto  -->
                            <script>
                                // Referencias
                                const dropZone4 = document.getElementById('dropZone4');
                                const fileInput4 = document.getElementById('c_imagen4');
                                const previews4 = document.getElementById('previews4');
                                const clearAllBtn4 = document.getElementById('clearAll4');
                                const fakeUploadBtn4 = document.getElementById('fakeUpload');

                                // Mantener lista de archivos seleccionados en memoria (File objects)
                                let fileList4 = [];

                                // Evitar comportamiento por defecto del navegador para drag events
                                ['dragenter','dragover','dragleave','drop'].forEach(evtName => {
                                dropZone4.addEventListener(evtName, preventDefaults4, false);
                                document.body.addEventListener(evtName, preventDefaults4, false);
                                });

                                function preventDefaults4(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                }

                                // Efecto visual al arrastrar
                                ['dragenter','dragover'].forEach(name => {
                                dropZone4.addEventListener(name, () => dropZone4.classList.add('dragover'), false);
                                });
                                ['dragleave','drop'].forEach(name => {
                                dropZone4.addEventListener(name, () => dropZone4.classList.remove('dragover'), false);
                                });

                                // Manejar drop
                                dropZone4.addEventListener('drop', (e) => {
                                const dt = e.dataTransfer;
                                const files = dt.files;
                                handleFiles4(files);
                                });

                                // Cuando se elige por el input
                                fileInput4.addEventListener('change', (e) => {
                                handleFiles4(e.target.files);
                                // Reset input para permitir seleccionar mismo archivo después si se desea
                                //fileInput4.value = '';
                                });

                                // Permitir abrir el file dialog al hacer click en la zona
                                //dropZone4.addEventListener('click', () => fileInput4.click());

                                // Manejar listado de archivos (fileList4 o array)
                                async function handleFiles4(files) {
                                    
                                    const arr = Array.from(files);

                                    for (const f of arr) {

                                        // PDF normal
                                        if (
                                            f.type === 'application/pdf' ||
                                            (f.name && f.name.toLowerCase().endsWith('.pdf'))
                                        ) {

                                            const dup = fileList4.some(existing =>
                                                existing.name === f.name &&
                                                existing.size === f.size &&
                                                existing.lastModified === f.lastModified
                                            );

                                            if (!dup) fileList4.push(f);

                                            continue;
                                        }

                                        // Solo imágenes
                                        if (f.type.startsWith('image/'))
                                        {
                                            // Comprimir imagen
                                            const compressedFile = await compressImage4(f);

                                            const dup = fileList4.some(existing =>
                                                existing.name === compressedFile.name &&
                                                existing.size === compressedFile.size
                                            );

                                            if (!dup) {
                                                fileList4.push(compressedFile);
                                            }
                                            continue;
                                        } 

                                        const dup = fileList4.some(existing =>
                                            existing.name === f.name &&
                                            existing.size === f.size &&
                                            existing.lastModified === f.lastModified
                                        );

                                        if (!dup) fileList4.push(f);

                                       
                                    }

                                    const dt = new DataTransfer();

                                 

                                    if (fileList4.length === 2)
                                    {   
                                        fileList4.splice(0, 1);
                                    }

                                    fileList4.forEach(file => dt.items.add(file));

                                    fileInput4.files = dt.files;

                                    renderpreviews4();
                                }

                                function compressImage4(file) {
                                    return new Promise((resolve) => {

                                        const img = new Image();

                                        img.src = URL.createObjectURL(file);

                                        img.onload = () => {

                                            const canvas = document.createElement('canvas');
                                            const ctx = canvas.getContext('2d');

                                            let width = img.width;
                                            let height = img.height;

                                            const maxWidth = 1200;

                                            if (width > maxWidth) {

                                                height *= maxWidth / width;
                                                width = maxWidth;
                                            }

                                            canvas.width = width;
                                            canvas.height = height;

                                            ctx.drawImage(img, 0, 0, width, height);

                                            canvas.toBlob((blob) => {

                                                const newFile = new File(
                                                    [blob],
                                                    file.name,
                                                    {
                                                        type: file.type,
                                                        lastModified: Date.now()
                                                    }
                                                );

                                                console.log(
                                                    'Original:',
                                                    (file.size / 1024).toFixed(0) + ' KB'
                                                );

                                                console.log(
                                                    'Comprimida:',
                                                    (blob.size / 1024).toFixed(0) + ' KB'
                                                );

                                                resolve(newFile);

                                            }, file.type, 0.7);

                                        };

                                    });
                                }

                                // Renderizar previsualizaciones
                               function renderpreviews4() {

                                    previews4.innerHTML = '';

                                
                                    


                                    if (fileList4.length === 0) {
                                        previews4.innerHTML = '';
                                        return;
                                    }

                                    fileList4.forEach((file, index) => {

                                        const card = document.createElement('div');
                                        card.className = 'preview-card';
                                        card.setAttribute('data-index', index);

                                        // Botón quitar
                                        const removeBtn = document.createElement('button');
                                        removeBtn.className = 'remove-btn';
                                        removeBtn.title = 'Quitar';
                                        removeBtn.type = 'button';
                                        removeBtn.innerText = '✕';

                                        removeBtn.addEventListener('click', () => {
                                            removeFile4(index);
                                        });

                                        card.appendChild(removeBtn);

                                        // Thumb container
                                        const thumb = document.createElement('div');
                                        thumb.className = 'preview-thumb';

                                        // Meta
                                        const meta = document.createElement('div');
                                        meta.className = 'preview-meta';

                                        const nameEl = document.createElement('div');
                                        nameEl.className = 'name';
                                        nameEl.textContent = file.name;

                                        const sub = document.createElement('div');
                                        sub.className = 'sub';
                                        sub.textContent = humanFileSize(file.size);

                                        const isImage =
                                            file.type.startsWith('image/') ||
                                            /\.(jpe?g|png|gif|bmp|webp|svg)$/i.test(file.name);

                                        const isPdf =
                                            file.type === 'application/pdf' ||
                                            /\.pdf$/i.test(file.name);

                                        const isExcel =
                                            file.type.includes('spreadsheet') ||
                                            file.type.includes('excel') ||
                                            /\.(xlsx?|xlsm)$/i.test(file.name);

                                        const isWord =
                                            file.type.includes('word') ||
                                            file.type.includes('document') ||
                                            /\.(docx?|docm)$/i.test(file.name);

                                        // IMAGEN
                                        if (isImage) {

                                            const img = document.createElement('img');

                                            img.src = URL.createObjectURL(file);

                                            img.onload = () => {
                                                URL.revokeObjectURL(img.src);
                                            };

                                            thumb.appendChild(img);

                                        } else {

                                            const fileWrap = document.createElement('div');
                                            fileWrap.style.display = 'flex';
                                            fileWrap.style.flexDirection = 'column';
                                            fileWrap.style.alignItems = 'center';
                                            fileWrap.style.justifyContent = 'center';
                                            fileWrap.style.gap = '6px';

                                            const icon = document.createElement('div');

                                            if (isPdf) {
                                                icon.className = 'pdf-icon';
                                                icon.textContent = 'PDF';
                                            } else if (isExcel) {
                                                icon.className = 'excel-icon';
                                                icon.textContent = 'XLS';
                                            } else if (isWord) {
                                                icon.className = 'word-icon';
                                                icon.textContent = 'DOC';
                                            } else {
                                                icon.className = 'file-icon';
                                                icon.textContent = 'FILE';
                                            }

                                            fileWrap.appendChild(icon);

                                            const ext = document.createElement('div');
                                            ext.style.fontSize = '12px';
                                            ext.style.color = '#6b7280';

                                            if (isPdf) {
                                                ext.textContent = 'Documento PDF';
                                            } else if (isExcel) {
                                                ext.textContent = 'Hoja de cálculo';
                                            } else if (isWord) {
                                                ext.textContent = 'Documento Word';
                                            } else {
                                                ext.textContent = 'Archivo';
                                            }

                                            fileWrap.appendChild(ext);
                                            thumb.appendChild(fileWrap);
                                        }

                                        meta.appendChild(nameEl);
                                        meta.appendChild(sub);

                                        card.appendChild(thumb);
                                        card.appendChild(meta);

                                        previews4.appendChild(card);
                                    });
                                }

                                // Eliminar por índice
                                function removeFile4(index) {
                                fileList4 = fileList4.filter((_, i) => i !== index);

                                const dt = new DataTransfer();
                                fileList4.forEach(file => dt.items.add(file));
                                fileInput4.files = dt.files;

                                renderpreviews4();
                                }

                                // Botón limpiar
                                clearAllBtn4.addEventListener('click', () => {
                                    console.log("se apreto boton borrar");
                                fileList4 = [];
                                renderpreviews4();
                                });

                                // Simular subida (ejemplo)
                                fakeUploadBtn4.addEventListener('click', () => {
                                if (fileList4.length === 0) {
                                    alert('No hay archivos para subir.');
                                    return;
                                }
                                // Aquí podrías armar un FormData y subir vía fetch.
                                // Ejemplo de cómo mostrar lo que se subirá:
                                const names = fileList4.map(f => f.name).join('\\n');
                                alert('Simulando subida de:\\n' + names);
                                });

                              
                            </script>

                            

                            <div class="panel-footer text-right">
                                <button type="submit" name="b_guardar" id="btn_guardar_submit" onclick="return validar_formulario()" class="btn btn-default">
                                    Guardar
                                </button>

                                <button type="button" id="btn_cancelar" onclick="cancelar_edicion()" class="btn btn-danger">
                                    Cancelar
                                </button>
                            </div>

                        </div>

                    </form>

                </div>

                <div class="col-md-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                            <span class="glyphicon glyphicon-list"></span>
                            Publicidades Registradas
                        </div>

                        <div class="panel-body">
                            
                            <!-- Controles de Paginación Superior -->
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <nav aria-label="Page navigation">
                                        <ul class="pagination" style="margin: 0 0 15px 0;">
                                            <li>
                                                <?php
                                                $anterior = $pagina - 1;
                                                if($anterior < 0){
                                                    $anterior = 0;
                                                }
                                                ?>
                                                <a href="?pagina=<?php echo $anterior; ?>&c_buscar_opcion=<?php echo urlencode($buscar_opcion); ?>&c_buscar_titulo=<?php echo urlencode($buscar_titulo); ?>&c_buscar_tipo=<?php echo urlencode($buscar_tipo); ?>" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>

                                            <li class='active'>
                                                <a href="?pagina=<?php echo $pagina; ?>&c_buscar_opcion=<?php echo urlencode($buscar_opcion); ?>&c_buscar_titulo=<?php echo urlencode($buscar_titulo); ?>&c_buscar_tipo=<?php echo urlencode($buscar_tipo); ?>">
                                                    <?php echo ($pagina + 1); ?> de <?php echo $paginas; ?>
                                                </a>
                                            </li>

                                            <li>
                                                <?php
                                                $siguiente = $pagina + 1;
                                                if($siguiente >= $paginas){
                                                    $siguiente = $pagina;
                                                }
                                                ?>
                                                <a href="?pagina=<?php echo $siguiente; ?>&c_buscar_opcion=<?php echo urlencode($buscar_opcion); ?>&c_buscar_titulo=<?php echo urlencode($buscar_titulo); ?>&c_buscar_tipo=<?php echo urlencode($buscar_tipo); ?>" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center">ID</th>
                                            <th class="text-center">Título</th>
                                            <th class="text-center">Imagen</th>
                                            <th class="text-center">Imagen Agencia</th>
                                            <th class="text-center">Itinerario</th>
                                            <th class="text-center">Documento informativo</th>
                                            <th class="text-center">Tipo</th>
                                            <th class="text-center">Sub Categoria</th>
                                            <th class="text-center">Fecha Inicio</th>
                                            <th class="text-center">Fecha Fin</th>
                                            <th class="text-center">Prioridad</th>
                                            <th class="text-center">Editar</th>
                                            <th class="text-center">Eliminar</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php
                                        if(isset($lista_publicidad) && count($lista_publicidad) > 0)
                                        {
                                            foreach($lista_publicidad as $fila)
                                            {
                                                ?>
                                                <tr>

                                                    <td class="text-center">
                                                        <?php echo $fila['id_publicidad']; ?>
                                                    </td>

                                                    <td class="text-center">
                                                        <?php echo $fila['titulo']; ?>
                                                    </td>

                                                    <td class="text-center">

                                                        <?php 
                                                            if($fila['ruta_imagen']!="")
                                                            {
                                                                ?>
                                                                    <img
                                                                    src="/<?php echo $fila['ruta_imagen']; ?>"
                                                                    width="120"
                                                                    class="img-thumbnail"><br>
                                                                    <button type="button" style="margin-top:5px;" class="btn btn-xs btn-danger" onclick="eliminarAdjunto(<?php echo $fila['id_publicidad']; ?>, 'ruta_imagen')">
                                                                        <span class="glyphicon glyphicon-trash"></span> Eliminar
                                                                    </button>
                                                                <?php
                                                            }else
                                                            {
                                                                ?>
                                                                <button type="button" class="btn btn-xs btn-info btn-abrir-upload-modal" data-id="<?php echo $fila['id_publicidad']; ?>" data-campo="ruta_imagen" data-titulo="Subir Imagen Principal" data-accept="image/*">
                                                                    <span class="glyphicon glyphicon-upload"></span> Cargar Imagen
                                                                </button>
                                                                <?php
                                                            }
                                                        ?>
                                                        
                                                    </td>

                                                    <td class="text-center">

                                                        <?php 
                                                            if($fila['ruta_imagen_agencia']!="")
                                                            {
                                                                ?>
                                                                    <img
                                                                    src="/<?php echo $fila['ruta_imagen_agencia']; ?>"
                                                                    width="120"
                                                                    class="img-thumbnail"><br>
                                                                    <button type="button" style="margin-top:5px;" class="btn btn-xs btn-danger" onclick="eliminarAdjunto(<?php echo $fila['id_publicidad']; ?>, 'ruta_imagen_agencia')">
                                                                        <span class="glyphicon glyphicon-trash"></span> Eliminar
                                                                    </button>
                                                                <?php
                                                            }else
                                                            {
                                                                ?>
                                                                <button type="button" class="btn btn-xs btn-info btn-abrir-upload-modal" data-id="<?php echo $fila['id_publicidad']; ?>" data-campo="ruta_imagen_agencia" data-titulo="Subir Imagen para Agencia" data-accept="image/*">
                                                                    <span class="glyphicon glyphicon-upload"></span> Cargar Imagen
                                                                </button>
                                                                <?php
                                                            }
                                                        ?>
                                                        
                                                    </td>

                                                    <td class="text-center">

                                                        <?php 
                                                            if($fila['ruta_itinerario']!="")
                                                            {
                                                                ?>
                                                                  <a target="_blank" href="https://tu-dominio.example/<?= $fila['ruta_itinerario']; ?>">Ver Archivo</a><br>
                                                                  <button type="button" style="margin-top:5px;" class="btn btn-xs btn-danger" onclick="eliminarAdjunto(<?php echo $fila['id_publicidad']; ?>, 'ruta_itinerario')">
                                                                      <span class="glyphicon glyphicon-trash"></span> Eliminar
                                                                  </button>
                                                                <?php
                                                            }else
                                                            {
                                                                ?>
                                                                <button type="button" class="btn btn-xs btn-info btn-abrir-upload-modal" data-id="<?php echo $fila['id_publicidad']; ?>" data-campo="ruta_itinerario" data-titulo="Subir Itinerario" data-accept="*">
                                                                    <span class="glyphicon glyphicon-upload"></span> Cargar Itinerario
                                                                </button>
                                                                <?php
                                                            }
                                                        ?>
                                                        
                                                    </td>

                                                    <td class="text-center">

                                                        <?php 
                                                            if($fila['ruta_documento_informativo']!="")
                                                            {
                                                                ?>
                                                                  <a target="_blank" href="https://tu-dominio.example/<?= $fila['ruta_documento_informativo']; ?>">Ver Archivo</a><br>
                                                                  <button type="button" style="margin-top:5px;" class="btn btn-xs btn-danger" onclick="eliminarAdjunto(<?php echo $fila['id_publicidad']; ?>, 'ruta_documento_informativo')">
                                                                      <span class="glyphicon glyphicon-trash"></span> Eliminar
                                                                  </button>
                                                                <?php
                                                            }else
                                                            {
                                                                ?>
                                                                <button type="button" class="btn btn-xs btn-info btn-abrir-upload-modal" data-id="<?php echo $fila['id_publicidad']; ?>" data-campo="ruta_documento_informativo" data-titulo="Subir Documento Informativo" data-accept="*">
                                                                    <span class="glyphicon glyphicon-upload"></span> Cargar Documento
                                                                </button>
                                                                <?php
                                                            }
                                                        ?>
                                                        
                                                    </td>

                                                    <td class="text-center">
                                                        <?php 
                                                            $inst = new PublicidadImacopTour;
                                                            if($fila['id_modulo'] !="")
                                                            {
                                                                $modulo = $inst -> obtener_modulo($fila['id_modulo']);
                                                                $nombre_modulo =  $modulo[0]['modulo']??"";
                                                            }else
                                                            {
                                                                $nombre_modulo = "";
                                                            }

                                                              echo $nombre_modulo; 
                                                            if(!empty($fila['subcategoria']))
                                                            {
                                                                echo '<br><span class="label label-info" style="font-size: 11px;">' . htmlspecialchars($fila['subcategoria']) . '</span>';
                                                            }
                                                        ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php 
                                                            //echo $fila['subcategoria']; 
                                                            echo $fila['submodulo'];                                                           
                                                        ?>
                                                    </td>

                                                    <td class="text-center">
                                                        <?php echo $fila['fecha_inicio']; ?>
                                                    </td>

                                                    <td class="text-center">
                                                        <?php echo $fila['fecha_fin']; ?>
                                                    </td>

                                                    <td class="text-center">
                                                        <?php 
                                                            switch($fila['prioridad'])
                                                            {
                                                                case "0":
                                                                    echo "Sin prioridad";
                                                                break;
                                                                case "1":
                                                                    echo "Baja";
                                                                break;
                                                                case "2":
                                                                    echo "Media";
                                                                break;
                                                                case "3":
                                                                    echo "Alta";
                                                                break;
                                                            }
                                                        ?>
                                                    </td>
                                                    
                                                    <td class="text-center">
                                                        <button class="btn btn-warning" type="button" onclick="editarPublicidad(<?php echo htmlspecialchars(json_encode($fila), ENT_QUOTES, 'UTF-8'); ?>)">
                                                            <span class="glyphicon glyphicon-pencil"></span>
                                                        </button>
                                                    </td>

                                                    <td class="text-center">
                                                       <a href="?eliminar=<?= $fila['id_publicidad']; ?>" onclick="return confirm('¿Está seguro de que desea eliminar este registro?');">
                                                            <button class="btn btn-danger" type="button">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                                                                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                                                                </svg>
                                                            </button>
                                                        </a>
                                                    </td>


                                                </tr>
                                                <?php
                                            }
                                        }
                                        else
                                        {
                                            ?>
                                            <tr>
                                                <td colspan="12" class="text-center">
                                                    No hay registros
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                        ?>

                                    </tbody>

                                </table>

                            </div>

                            <!-- Controles de Paginación Inferior -->
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <nav aria-label="Page navigation">
                                        <ul class="pagination" style="margin: 15px 0 0 0;">
                                            <li>
                                                <?php
                                                $anterior = $pagina - 1;
                                                if($anterior < 0){
                                                    $anterior = 0;
                                                }
                                                ?>
                                                <a href="?pagina=<?php echo $anterior; ?>&c_buscar_opcion=<?php echo urlencode($buscar_opcion); ?>&c_buscar_titulo=<?php echo urlencode($buscar_titulo); ?>&c_buscar_tipo=<?php echo urlencode($buscar_tipo); ?>" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>

                                            <li class='active'>
                                                <a href="?pagina=<?php echo $pagina; ?>&c_buscar_opcion=<?php echo urlencode($buscar_opcion); ?>&c_buscar_titulo=<?php echo urlencode($buscar_titulo); ?>&c_buscar_tipo=<?php echo urlencode($buscar_tipo); ?>">
                                                    <?php echo ($pagina + 1); ?> de <?php echo $paginas; ?>
                                                </a>
                                            </li>

                                            <li>
                                                <?php
                                                $siguiente = $pagina + 1;
                                                if($siguiente >= $paginas){
                                                    $siguiente = $pagina;
                                                }
                                                ?>
                                                <a href="?pagina=<?php echo $siguiente; ?>&c_buscar_opcion=<?php echo urlencode($buscar_opcion); ?>&c_buscar_titulo=<?php echo urlencode($buscar_titulo); ?>&c_buscar_tipo=<?php echo urlencode($buscar_tipo); ?>" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>



					<!--******************************************************************************************** -->
					<?php	require_once('../../gadgets_modulos.php');		?>

				</div>
				<!--Fin del Container -->



	    </div>
			<!-- /.container -->


        <!-- Modal para subir archivo individual -->
        <div class="modal fade" id="modalSubirDocumento" tabindex="-1" role="dialog" aria-labelledby="modalSubirDocumentoLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form method="POST" enctype="multipart/form-data" id="formSubirIndividual">
                        <input type="hidden" name="action" value="subir_individual">
                        <input type="hidden" name="modal_id_publicidad" id="modal_id_publicidad">
                        <input type="hidden" name="modal_campo_documento" id="modal_campo_documento">
                        
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <h4 class="modal-title" id="modalSubirDocumentoLabel">Cargar Documento</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label id="label_modal_file" for="modal_file">Selecciona el archivo:</label>
                                <input type="file" class="form-control" name="modal_file" id="modal_file" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Subir Archivo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php	require_once('../../App/Mensajes/mensajes.php');?>
		<?php require_once "../../App/scripts.php"; ?>
        <?php	require_once '../../gadget_scripts_modulos.php';	?>
		<script>
            function filtro_busqueda()
            {
                var opcion = $("#c_buscar_opcion").val();

                $("#div_titulo_buscar").hide();
                $("#div_tipo_buscar").hide();

                if(opcion=="Titulo")
                {
                    $("#div_titulo_buscar").show();
                    $("#c_buscar_tipo").val("");
                }
                else if(opcion=="Tipo")
                {
                    $("#div_tipo_buscar").show();
                    $("#c_buscar_titulo").val("");
                }
                else
                {
                    $("#c_buscar_titulo").val("");
                    $("#c_buscar_tipo").val("");
                }
            }

            function toggle_subcategoria()
            {
                var tipo = $("#c_tipo").val();
                if(tipo == "7")
                {
                    $("#div_subcategoria").show();
                }
                else
                {
                    $("#div_subcategoria").hide();
                    $("#c_subcategoria").val("");
                }
            }

            $(document).ready(function(){
                filtro_busqueda();
                //toggle_subcategoria();

                           /* $("#c_tipo").change(function(){
                                toggle_subcategoria();
                            });*/
                     

                // Handler to open the upload modal with specific config
                $(".btn-abrir-upload-modal").click(function(){
                    var id = $(this).data("id");
                    var campo = $(this).data("campo");
                    var titulo = $(this).data("titulo");
                    var accept = $(this).data("accept") || "*";

                    $("#modal_id_publicidad").val(id);
                    $("#modal_campo_documento").val(campo);
                    $("#modalSubirDocumentoLabel").text(titulo);
                    $("#modal_file").attr("accept", accept);
                    $("#modal_file").val(""); // clear previous selections

                    $("#modalSubirDocumento").modal("show");
                });
            });

            function validar_formulario()
			{
                var error="";
                var cont_error=0;

                var titulo=$("#c_titulo").val()||"";
                if(titulo == "")
                {
                    error+="Capture el <b> titulo</b>, Por favor! <br>";
                    cont_error++;
                    $("#div_titulo").addClass("has-error");
                }
                else
                {
                    if ($("#div_titulo").hasClass('has-error')){
                        $("#div_titulo").removeClass("has-error");
                    }
                }

                var tipo=$("#c_tipo").val()||"";
                if(tipo == "")
                {
                    error+="Selecciona el <b> tipo</b>, Por favor! <br>";
                    cont_error++;
                    $("#div_tipo").addClass("has-error");
                }
                else
                {
                    if ($("#div_tipo").hasClass('has-error')){
                        $("#div_tipo").removeClass("has-error");
                    }
                }

                if(tipo == "Internacional")
                {
                    var subcategoria=$("#c_subcategoria").val()||"";
                    if(subcategoria == "")
                    {
                        error+="Selecciona la <b> subcategoría</b>, Por favor! <br>";
                        cont_error++;
                        $("#div_subcategoria").find(".form-group").addClass("has-error");
                    }
                    else
                    {
                        if ($("#div_subcategoria").find(".form-group").hasClass('has-error')){
                            $("#div_subcategoria").find(".form-group").removeClass("has-error");
                        }
                    }
                }

                var fecha_inicio=$("#c_fecha_inicio").val()||"";
                if(fecha_inicio == "")
                {
                    error+="Capture la <b> fecha inicio</b>, Por favor! <br>";
                    cont_error++;
                    $("#div_fecha_inicio").addClass("has-error");
                }
                else
                {
                    if ($("#div_fecha_inicio").hasClass('has-error')){
                        $("#div_fecha_inicio").removeClass("has-error");
                    }
                }

                var fecha_inicio=$("#c_fecha_fin").val()||"";
                if(fecha_inicio == "")
                {
                    error+="Capture la <b> fecha inicio</b>, Por favor! <br>";
                    cont_error++;
                    $("#div_fecha_fin").addClass("has-error");
                }
                else
                {
                    if ($("#div_fecha_fin").hasClass('has-error')){
                        $("#div_fecha_fin").removeClass("has-error");
                    }
                }

                var isEdit = $("#id_publicidad_edit").val() !== "";
                if (!isEdit && $("#c_imagen")[0].files.length === 0)
                {
                    error+="Capture la <b> Imagen</b>, Por favor! <br>";
                    cont_error++;
                }
               
                
                //cancelar el envio
                if(cont_error>0){
                    $("#Msg_Error").html(error);
                    $('#errorForm').modal('show');
                    return false;
                }

            
			}

            async function editarPublicidad(pub)
            {
                $("#id_publicidad_edit").val(pub.id_publicidad);
                $("#c_titulo").val(pub.titulo);
                $("#c_tipo").val(pub.id_modulo);
                $("#c_prioridad").val(pub.prioridad);
                await  obtener_submodulos();
                toggle_subcategoria();
                console.log(pub.id_submodulo);
                $("#c_subcategoria").val(pub.id_submodulo);
                $("#c_fecha_inicio").val(pub.fecha_inicio);
                $("#c_fecha_fin").val(pub.fecha_fin);

                // Cambiar textos y visibilidad
                $(".titulo_panel").text("Editar Publicidad imacop tour (ID: " + pub.id_publicidad + ")");
                $("#btn_guardar_submit").text("Actualizar");
                $("#seccion_adjuntos").hide();
                $("#alerta_edicion_adjuntos").show();

                // Hacer scroll suave hacia el formulario
                $('html, body').animate({
                    scrollTop: $("#c_titulo").offset().top - 100
                }, 500);
            }

            function cancelar_edicion()
            {
                $("#id_publicidad_edit").val("");
                $("#c_titulo").val("");
                $("#c_tipo").val("");
                toggle_subcategoria();
                $("#c_subcategoria").val("");
                $("#c_fecha_inicio").val("");
                $("#c_fecha_fin").val("");

                // Restablecer textos y visibilidad
                $(".titulo_panel").text("Publicidad imacop tour");
                $("#btn_guardar_submit").text("Guardar");
                $("#seccion_adjuntos").show();
                $("#alerta_edicion_adjuntos").hide();
            }

            function eliminarAdjunto(id, campo)
            {
                if(confirm('¿Está seguro de que desea eliminar este archivo adjunto?'))
                {
                    window.location.href = '?eliminar_adjunto=' + id + '&campo=' + campo;
                }
            }
        </script>
		<?php	require_once('../../gadget_scripts_modulos.php');	?>
	</body>

</html>
