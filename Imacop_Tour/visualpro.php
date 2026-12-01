<?php

	require_once "../../App/Configuracion/config.php";
	require_once '../../Core/Contenidos/class_visualpro.inc.php';  


	header_register_callback(function () {
		foreach (headers_list() as $vp_h) {
			if (stripos($vp_h, 'Location:') === 0 && strpos($vp_h, 'Contenidos/visual') !== false) {
				header(str_replace('Contenidos/visual', 'Imacoptour.com/visual', $vp_h), true);
			}
		}
	});
	ob_start(function ($vp_buf) { return str_replace('Contenidos/visual', 'Imacoptour.com/visual', $vp_buf); });


	Conectar::Seguridad_Modular();
	if(Helper::buscar_valor_en_array($_SESSION['mis_privilegios'],193)===false  ){
		echo "<script>javascript:history.back(1)</script>";exit;
	}


	$pagina=$_GET['pagina']??'0';
	$buscar=$_GET['bus']??'Todos';
	$parametro=$_GET['param']??"Todos";

	if(isset($_POST['b_guardar']) && isset($_GET['edit']))
	{
		$grup=new Visualpro;
		$grup->modificar($_GET['edit']);//enviar los parametros de Busqueda
	} 


	if(isset($_POST['b_guardar']) && !isset($_GET['edit']))
	{
		$grup=new Visualpro;
		$grup->guardar($pagina,$buscar,$parametro);
	}


	$eliminar=$_GET['eliminar']??null;
	if($eliminar)
	{
		$grup=new Visualpro;
		$grup-> eliminar($eliminar);
	}

	if(isset($_GET['edit']) && $_GET['edit']!="")
	{
		$inst=new Visualpro;
		$registro = $inst->obtener_registro($_GET['edit']);
	}


	if(isset($_POST['b_buscar'])){
		$bus=$_POST['c_buscar_opcion'];
		if($bus=="Todos"){
			$param="Todos";
		}
		else if($bus=="Fecha"){
			$param=$_POST['c_fecha_buscar'];
		}
		else if($bus=="Estatus"){
			$param=$_POST['c_buscar_estatus'];
		}
		echo "
		<script>
			window.location='../Imacoptour.com/visual?pagina=0&bus={$bus}&param={$param}'
		</script>
		";
	}

	if(isset($_POST['b_seleccion_inactivar'])){
		$grup=new Visualpro;
		$grup->inactivar();
	}

	if(isset($_POST['b_seleccion_activar'])){
		$grup=new Visualpro;
		$grup->activar();
	}

	#Eliminar Selecciones
	if(isset($_POST['b_seleccion_eliminar'])){
		$grup=new Visualpro;
		$grup->eliminar_selecciones();
	}
?>
<?php
if (!function_exists('h')) { function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }
if (!function_exists('vp_fecha')) {
	function vp_fecha($f) {
		$f = trim((string)$f);
		if ($f === '' || strpos($f, '0000') === 0) return null;
		$t = strtotime($f);
		return $t ? date('d/m/Y', $t) : h($f);
	}
}
if (!function_exists('vp_celda_link')) {
	function vp_celda_link($url, $etq) {
		$url = trim((string)$url);
		if ($url === '') return '<span class="vp-muted">— Sin enlace</span>';
		$host = parse_url($url, PHP_URL_HOST);
		$host = $host ? preg_replace('/^www\./', '', $host) : $url;
		return '<span class="vp-host" title="'.h($url).'"><span class="glyphicon glyphicon-link"></span>'.h($host).'</span>'
			 . '<div class="vp-link-actions">'
			 . '<a class="btn btn-default btn-xs" target="_blank" rel="noopener" href="'.h($url).'" title="Abrir enlace"><span class="glyphicon glyphicon-new-window"></span> '.h($etq).'</a>'
			 . '<button type="button" class="btn btn-default btn-xs vp-copy" data-url="'.h($url).'" title="Copiar enlace">Copiar</button>'
			 . '</div>';
	}
}
$reg = (isset($registro) && isset($registro[0])) ? $registro[0] : [];
$en_edicion = !empty($reg);
$est_actual = $en_edicion ? (string)($reg['estatus'] ?? '1') : '1';
$id_editando = $en_edicion ? ($reg['id_visual'] ?? ($_GET['edit'] ?? '')) : '';
$url_base_lista = "../Imacoptour.com/visual?pagina=".urlencode($pagina)."&bus=".urlencode($buscar)."&param=".urlencode($parametro);
?>
<!DOCTYPE html>
<html lang="es">

	<head>
	  <?php require_once "../../App/metas.php"; ?>

	  <style>
:root{--vp-rojo:#c81f24}
.vp-field{margin-bottom:14px}
.vp-form .input-group-addon{min-width:190px;text-align:right;background:#f7f7f7}
.vp-form .input-group-addon .glyphicon{color:var(--vp-rojo);margin-right:4px}
.vp-hint{font-size:11.5px;color:#8a8a8a;margin:4px 0 0 2px;min-height:16px}
.vp-hint.ok{color:#2e7d32}
.vp-hint.err{color:var(--vp-rojo)}
.vp-field.has-error .vp-hint{color:var(--vp-rojo)}
.vp-ytprev{display:flex;align-items:center;gap:12px;margin-top:8px;padding:8px;border:1px solid #eee;border-radius:6px;background:#fafafa}
.vp-ytprev[hidden]{display:none}
.vp-ytprev img{width:128px;height:72px;object-fit:cover;border-radius:4px;background:#ddd}
.vp-ytprev span{font-size:12px;color:#666}
/* Estatus segmentado */
.vp-seg{display:inline-flex;border:1px solid #d5d5d5;border-radius:6px;overflow:hidden}
.vp-seg input{position:absolute;opacity:0;width:1px;height:1px}
.vp-seg label{margin:0;padding:7px 20px;font-weight:500;font-size:13px;cursor:pointer;color:#777;background:#fff;transition:all .15s;display:flex;align-items:center;gap:6px}
.vp-seg label+input+label,.vp-seg input+label+input+label{border-left:1px solid #d5d5d5}
.vp-seg input:checked+label.on{background:#e6f4ea;color:#2e7d32;font-weight:600}
.vp-seg input:checked+label.off{background:#fdeaea;color:#c62828;font-weight:600}
.vp-seg input:focus+label{box-shadow:inset 0 0 0 2px rgba(200,31,36,.25)}
/* Modo edición */
.vp-editing-bar{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;background:#fff6e5;border:1px solid #f3d38a;border-left:4px solid #f0a30a;border-radius:6px;padding:10px 14px;margin-bottom:14px;font-size:13px;color:#6b4a00}
.vp-editing-bar a{color:#6b4a00;text-decoration:underline}
.vp-panel-edit{border-color:#f0a30a}
.vp-panel-edit>.panel-heading{background:#fff6e5}
/* Tabla */
.vp-list-head{display:flex;align-items:center;gap:10px;margin:18px 0 8px}
.vp-list-head h4{margin:0}
.vp-count{background:#f0f0f0;color:#666;border-radius:999px;padding:2px 10px;font-size:12px}
table.vp-table{table-layout:fixed;width:100%}
table.vp-table th{font-size:13px;vertical-align:middle!important}
table.vp-table td{vertical-align:middle!important;font-size:13px}
table.vp-table tbody tr{transition:background .15s}
table.vp-table tbody tr:hover{background:rgba(200,31,36,.04)}
table.vp-table tbody tr.vp-row-edit{background:#fff6e5!important;box-shadow:inset 3px 0 0 #f0a30a}
.vp-id{font-weight:600;color:#555}
.vp-host{display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#444;margin-bottom:5px}
.vp-host .glyphicon{color:#bbb;font-size:11px;margin-right:4px}
.vp-link-actions{display:flex;gap:6px}
.vp-link-actions .btn{padding:2px 9px;font-size:11.5px}
.vp-copy.copied{background:#e6f4ea;border-color:#b7dfc0;color:#2e7d32}
.vp-muted{color:#b0b0b0}
.vp-fecha{white-space:nowrap}
.vp-fecha .glyphicon{color:#bbb;font-size:11px;margin-right:4px}
.vp-fecha.vencida{color:#c62828;font-weight:600}
.vp-fecha small{display:block;font-size:10.5px;font-weight:500}
.vp-badge{display:inline-block;border-radius:999px;padding:3px 12px;font-size:11px;font-weight:600}
.vp-badge.ok{background:#e6f4ea;color:#2e7d32}
.vp-badge.off{background:#fdeaea;color:#c62828}
.vp-acciones{white-space:nowrap}
.vp-empty{padding:30px 10px;text-align:center;color:#999;border:1px dashed #ddd;border-radius:8px;margin-top:10px}
.vp-empty .glyphicon{font-size:32px;display:block;margin-bottom:8px;color:#ccc}
@media(max-width:991px){.vp-form .input-group-addon{min-width:0;text-align:left}}
</style>

	  <script>
function filtro_busqueda()
{
	var opcion=$('#c_buscar_opcion').val();
	if(opcion=="Estatus")
	{
		$( "#div_estatus_buscar" ).show( "slow", function() {});
		$( "#div_fecha" ).hide( "slow", function() {});
	}
	else if(opcion=="Fecha")
	{
		$( "#div_estatus_buscar" ).hide( "slow", function() {});
		$( "#div_fecha" ).show( "slow", function() {});
	}
	else
	{
		$( "#div_estatus_buscar" ).hide( "slow", function() {});
		$( "#div_fecha" ).hide( "slow", function() {});
	}
}

function validar_eliminar(id)
{
	if (confirm("¿Seguro que deseas eliminar el visual #"+id+"?"))
	{
		window.location='../Imacoptour.com/visual?eliminar='+id+'&pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>';
	}
	return false;
}

function validar_eliminar_seleccion()
{
	return confirm("¿Seguro que deseas eliminar los registros seleccionados?");
}

/* ---------- Análisis de enlaces ---------- */
function vpYtId(url){
	var m = url.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([\w-]{11})/);
	return m ? m[1] : null;
}
function vpAnalizar(url){
	url = (url||'').trim();
	if(!url) return {estado:'vacio'};
	if(!/^https?:\/\//i.test(url)) return {estado:'error', msg:'El enlace debe empezar con http:// o https://'};
	var yt = vpYtId(url);
	if(yt) return {estado:'ok', msg:'✓ Enlace de YouTube detectado', yt:yt};
	if(/(drive|docs)\.google\.com/i.test(url)) return {estado:'ok', msg:'✓ Enlace de Google Drive · verifica que esté compartido como "Cualquier persona con el enlace"'};
	var host = ''; try { host = new URL(url).hostname.replace(/^www\./,''); } catch(e){}
	return {estado:'ok', msg:'✓ Enlace válido' + (host ? ' ('+host+')' : '')};
}
function vpRevisarCampo(id, hintId, opts){
	var inp = document.getElementById(id), hint = document.getElementById(hintId);
	var test = document.getElementById('test_'+id);
	var r = vpAnalizar(inp.value);
	hint.className = 'vp-hint' + (r.estado==='ok' ? ' ok' : (r.estado==='error' ? ' err' : ''));
	hint.textContent = r.estado==='vacio' ? hint.getAttribute('data-default') : r.msg;
	if(test){ if(r.estado==='ok'){ test.href = inp.value.trim(); test.style.display=''; } else { test.removeAttribute('href'); test.style.display='none'; } }
	if(opts && opts.preview){
		var box = document.getElementById('yt_prev');
		if(r.yt){ document.getElementById('yt_img').src = 'https://img.youtube.com/vi/'+r.yt+'/mqdefault.jpg'; box.hidden = false; }
		else { box.hidden = true; }
	}
	return r;
}

function validar_formulario()
{
	var ok = true, primero = null;
	var campos = [['c_video','div_video','hint_video',true],['c_ruta_sony','div_r_sony','hint_sony',false],['c_ruta_lg','div_r_lg','hint_lg',false]];
	campos.forEach(function(c){
		var inp = document.getElementById(c[0]), cont = document.getElementById(c[1]), hint = document.getElementById(c[2]);
		var v = inp.value.trim(), r = vpAnalizar(v), malo = false, txt = '';
		if(c[3] && v===''){ malo = true; txt = 'Captura la ruta del video, por favor.'; }
		else if(r.estado==='error'){ malo = true; txt = r.msg; }
		cont.classList.toggle('has-error', malo);
		if(malo){ hint.className='vp-hint err'; hint.textContent = txt; ok = false; if(!primero) primero = inp; }
	});
	var d = document.getElementById('c_desde'), h = document.getElementById('c_hasta');
	if(d && h && d.value && h.value && h.value < d.value){
		document.getElementById('hint_fechas').className='vp-hint err';
		document.getElementById('hint_fechas').textContent='La vigencia fin no puede ser anterior al inicio.';
		ok = false; if(!primero) primero = h;
	}
	if(!ok){ primero.focus(); return false; }
	return true;
}
</script>

	</head>

	<body>

		<?php
		require("../../App/Elementos/nav-modulos.php"); 
		?>

		
	    <div class="row">

			
			<div class='col-md-12'>

				<div class='col-md-3'>

					<form method='post' autocomplete="off">

						<br/><br/><br/>

						
						<div class="panel panel-default wow bounceInLeft">
						  <div class="panel-heading"><span class='glyphicon glyphicon-search'></span>&nbsp;&nbsp;Búsquedas</div>
						  <div class="panel-body">

								<div class="col-md-12">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b><small>Buscar por:</small> </b></div>
											<select onchange='filtro_busqueda()' style='font-size:12px;' name='c_buscar_opcion' id='c_buscar_opcion' class="form-control">
												<option value="Todos">Todos</option>
												<option value="Fecha">Fecha</option>
												<option value="Estatus">Estatus</option>
											</select>
										</div>
									</div>
								</div>

								<div id='div_fecha' class="col-md-12">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b><small>Fecha:</small> </b></div>
											<input type="date" class="form-control" name='c_fecha_buscar' id='c_fecha_buscar' >
										</div>
									</div>
								</div>

								
								<div id='div_estatus_buscar' class="col-md-12">
									<div class="form-group">
										<div class="input-group">
										  <div class="input-group-addon"><b><small>Estatus:</small> </b></div>
											<select style='font-size:12px;' name='c_buscar_estatus' id='c_buscar_estatus' class="form-control">
												<option  value="1">Activos</option>
												<option  value="0">Inactivos</option>
											</select>
										</div>
									</div>
								</div>

						  </div>
						  <div class="panel-footer text-right">
							<button  type="submit" name='b_buscar' class="btn btn-info">Buscar</button>
						  </div>
						</div>
						
					</form>
				</div>

				<div class='col-md-9'>

					<h3 class='animated pulse infinite'>
						<span class='glyphicon glyphicon-align-left'></span>
							Visual promotions
					</h3>

				<?php require_once '../../App/Mensajes/mensajes.php';	?>

				<?php if($en_edicion){ ?>
				<div class="vp-editing-bar">
					<span><span class="glyphicon glyphicon-pencil"></span> Estás editando el visual <b>#<?php echo h($id_editando); ?></b>. Los cambios se aplican hasta que presiones <b>Guardar cambios</b>.</span>
					<a href="<?php echo h($url_base_lista); ?>">Cancelar edición</a>
				</div>
				<?php } ?>

				<form method='post' autocomplete="off" id="formVisual" class="vp-form">

					<div class="panel panel-default wow bounceInRight <?php echo $en_edicion ? 'vp-panel-edit' : ''; ?>" id="panelFormulario">

						<div class="panel-heading">
							<a class='contraer_expandir' title='Contraer/Expandir' role="button" data-toggle="collapse" href="#contraer_formulario" aria-expanded="false" aria-controls="contraer_formulario"><span class="caret" ></span> </a>
							<span class='titulo_panel'>&nbsp;&nbsp;<?php echo $en_edicion ? 'Editar información de visual #'.h($id_editando) : 'Agregar información de visual'; ?></span>
							<button onclick="window.location='../Home'" title='Cerrar Ventana' type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						</div>

						<div  class="panel-body panel-collapse collapse in" id="contraer_formulario" >

							<!-- Video -->
							<div class="col-md-12">
								<div id='div_video' class="form-group vp-field">
									<div class="input-group">
										<div class="input-group-addon"><span class="glyphicon glyphicon-facetime-video"></span><b>Ruta de Video:</b></div>
										<input type="text" name='c_video' id='c_video' class="form-control" placeholder="https://www.youtube.com/watch?v=..." value="<?php echo h($reg['ruta_visualpromotions'] ?? ''); ?>">
										<span class="input-group-btn">
											<a class="btn btn-default" id="test_c_video" target="_blank" rel="noopener" title="Probar enlace" style="display:none"><span class="glyphicon glyphicon-new-window"></span></a>
										</span>
									</div>
									<div class="vp-hint" id="hint_video" data-default="Pega aquí el enlace del video de YouTube.">Pega aquí el enlace del video de YouTube.</div>
									<div class="vp-ytprev" id="yt_prev" hidden>
										<img id="yt_img" alt="Miniatura del video">
										<span>Así se verá la miniatura del video.</span>
									</div>
								</div>
							</div>

							<!-- Sony / LG -->
							<div class="col-md-6">
								<div id='div_r_sony' class="form-group vp-field">
									<div class="input-group">
										<div class="input-group-addon"><span class="glyphicon glyphicon-download-alt"></span><b>Descarga Sony:</b></div>
										<input type="text" name='c_ruta_sony' id='c_ruta_sony' class="form-control" placeholder="https://drive.google.com/file/d/..." value="<?php echo h($reg['ruta_sony'] ?? ''); ?>">
										<span class="input-group-btn">
											<a class="btn btn-default" id="test_c_ruta_sony" target="_blank" rel="noopener" title="Probar enlace" style="display:none"><span class="glyphicon glyphicon-new-window"></span></a>
										</span>
									</div>
									<div class="vp-hint" id="hint_sony" data-default="Enlace de descarga para televisores Sony.">Enlace de descarga para televisores Sony.</div>
								</div>
							</div>
							<div class="col-md-6">
								<div id='div_r_lg' class="form-group vp-field">
									<div class="input-group">
										<div class="input-group-addon"><span class="glyphicon glyphicon-download-alt"></span><b>Descarga LG:</b></div>
										<input type="text" name='c_ruta_lg' id='c_ruta_lg' class="form-control" placeholder="https://drive.google.com/file/d/..." value="<?php echo h($reg['ruta_lg'] ?? ''); ?>">
										<span class="input-group-btn">
											<a class="btn btn-default" id="test_c_ruta_lg" target="_blank" rel="noopener" title="Probar enlace" style="display:none"><span class="glyphicon glyphicon-new-window"></span></a>
										</span>
									</div>
									<div class="vp-hint" id="hint_lg" data-default="Enlace de descarga para televisores LG.">Enlace de descarga para televisores LG.</div>
								</div>
							</div>

							<!-- Vigencia -->
							<div class="col-md-6">
								<div class="form-group vp-field">
									<div class="input-group">
										<div class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span><b>Vigencia inicio:</b></div>
										<input type="date" name='c_desde' id='c_desde' class="form-control" value="<?php echo h(substr((string)($reg['desde'] ?? ''),0,10)); ?>">
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group vp-field">
									<div class="input-group">
										<div class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span><b>Vigencia fin:</b></div>
										<input type="date" name='c_hasta' id='c_hasta' class="form-control" value="<?php echo h(substr((string)($reg['hasta'] ?? ''),0,10)); ?>">
									</div>
								</div>
							</div>
							<div class="col-md-12"><div class="vp-hint" id="hint_fechas" style="margin:-8px 0 12px 2px">Las fechas son opcionales; déjalas vacías si el visual no tiene vigencia.</div></div>

							
							<div class="col-md-12">
								<div class="form-group vp-field">
									<div class="vp-seg" role="radiogroup" aria-label="Estatus">
										<input type="radio" name="c_estatus" id="est_1" value="1" <?php echo $est_actual==='0' ? '' : 'checked'; ?>>
										<label class="on" for="est_1"><span class="glyphicon glyphicon-ok-circle"></span> Activo</label>
										<input type="radio" name="c_estatus" id="est_0" value="0" <?php echo $est_actual==='0' ? 'checked' : ''; ?>>
										<label class="off" for="est_0"><span class="glyphicon glyphicon-ban-circle"></span> Inactivo</label>
									</div>
								</div>
							</div>

						</div>
						<div class="panel-footer text-right">
								<!-- Guardar -->
								<button type="submit" onclick='return validar_formulario()' name='b_guardar' class="btn btn-default"><span class="glyphicon glyphicon-ok"></span> <?php echo $en_edicion ? 'Guardar cambios' : 'Guardar'; ?></button>
								<!-- Cancelar -->
								<button onClick="window.location='../Imacoptour.com/visual'" type="button" class="btn btn-danger">Cancelar</button>
						</div>

					</div>
				</form>

				<?php
					if($buscar!="Nada")
					{
				?>
				<nav aria-label="Page navigation" >
				  <ul class="pagination">
						<?php
							$grup=new Visualpro;
							$total_registros=0;

							if($buscar=="Todos"){
								$total_registros=$grup->contar_todos();
							}
							else if($buscar=="Fecha"){
								$total_registros=$grup->contar_todos_por_fecha($parametro);
							}
							else if($buscar=="Estatus"){
								$total_registros=$grup->contar_todos_por_estatus($parametro);
							}
							else{
								$total_registros=0;
							}

							$paginas=ceil($total_registros/$num_reg_x_pag);
							if($paginas==0){$paginas=1;}
							$total_global = $total_registros;
							?>
							<li>
								<?php
								$anterior=$pagina-1;
								if($anterior<0){
									$anterior=$pagina;
								}
								?>
							  <a href="visual?pagina=<?php echo $anterior; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable" aria-label="Previous">
								<span aria-hidden="true">&laquo;</span>
							  </a>
							</li>

							<li class='active'><a href="visual?pagina=<?php echo $pagina; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable"><?php echo ($pagina+1); ?> De <?php echo $paginas; ?></a></li>

							<li>
								<?php
								$siguiente=$pagina+1;
								if($siguiente==$paginas){
									$siguiente=$pagina;
								}
								?>
							  <a href="visual?pagina=<?php echo $siguiente; ?>&bus=<?php echo $buscar; ?>&param=<?php echo $parametro; ?>#mytable" aria-label="Next">
								<span aria-hidden="true">&raquo;</span>
							  </a>
							</li>
				  </ul>
				</nav>
				<?php
				}
				?>

				<?php
					if($buscar!="Nada")
					{
						$grup=new Visualpro;

						if($buscar=="Todos"){
							$lista_resultados=$grup->listar_todos($pagina*$num_reg_x_pag,$num_reg_x_pag);
						}
						else if($buscar=="Fecha"){
							$lista_resultados=$grup->listar_por_fecha($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
						}
						else if($buscar=="Estatus"){
							$lista_resultados=$grup->listar_por_estatus($pagina*$num_reg_x_pag, $num_reg_x_pag, $parametro);
						}

						$total_registros=sizeof($lista_resultados);
						$hoy = date('Y-m-d');
						if($total_registros>0)
						{
							?>
							<div class="table-responsive ">
								<div class="vp-list-head">
									<h4>Lista de Videos</h4>
									<span class="vp-count"><?php echo (int)$total_global; ?> registro<?php echo $total_global==1 ? '' : 's'; ?></span>
								</div>
								<form method='post'>
									
									<table  id="mytable" class="table table-striped table-bordered table-list vp-table">
										<thead>
											<tr>
												<th style="display:none;">
													<input type="checkbox" id="checkall" />
													<label for="checkall"> </label>
												</th>
												<th style="width:70px">Id Visual</th>
												<th class='text-center'>Ruta de Visual</th>
												<th class='text-center'>Ruta sony</th>
												<th class='text-center'>Ruta lg</th>
												<th class='text-center' style="width:110px">Vigencia inicio</th>
												<th class='text-center' style="width:110px">Vigencia fin</th>
												<th class='text-center' style="width:90px">Estatus</th>
												<th class='text-center' style="width:100px"><span class='glyphicon glyphicon-cog'></span></th>
											</tr>
										</thead>
										<tbody>
										 <?php
										 for($i=0;$i<$total_registros;$i++)
										 {
											 $fila = $lista_resultados[$i];
											 $f_desde = vp_fecha($fila['desde'] ?? '');
											 $f_hasta = vp_fecha($fila['hasta'] ?? '');
											 $hasta_raw = substr(trim((string)($fila['hasta'] ?? '')),0,10);
											 $vencida = ($f_hasta !== null && $hasta_raw !== '' && $hasta_raw < $hoy);
											 $editando_fila = ($en_edicion && (string)$fila['id_visual'] === (string)$id_editando);
											 ?>
											  <tr class="<?php echo $editando_fila ? 'vp-row-edit' : ''; ?>">
												<td  style="display:none;">
													<input name='check_seleccion[]' value='<?php echo h($fila['id_visual'] ?? ''); ?>' id="chek_<?php echo $i; ?>" type="checkbox" class="checkthis" />
													<label for="chek_<?php echo $i; ?>"> </label>
												</td>
												<td class="text-center"><span class="vp-id">#<?php echo h($fila['id_visual']); ?></span></td>
												<td><?php echo vp_celda_link($fila['ruta_visualpromotions'] ?? '', 'Ir a video'); ?></td>
												<td><?php echo vp_celda_link($fila['ruta_sony'] ?? '', 'Ir a link'); ?></td>
												<td><?php echo vp_celda_link($fila['ruta_lg'] ?? '', 'Ir a link'); ?></td>
												<td class="text-center">
													<?php if($f_desde!==null){ ?><span class="vp-fecha"><span class="glyphicon glyphicon-calendar"></span><?php echo $f_desde; ?></span><?php } else { ?><span class="vp-muted">—</span><?php } ?>
												</td>
												<td class="text-center">
													<?php if($f_hasta!==null){ ?><span class="vp-fecha <?php echo $vencida ? 'vencida' : ''; ?>"><span class="glyphicon glyphicon-calendar"></span><?php echo $f_hasta; ?><?php if($vencida){ ?><small>Vencida</small><?php } ?></span><?php } else { ?><span class="vp-muted">—</span><?php } ?>
												</td>
												<td class="text-center">
													<?php if(($fila['estatus'] ?? '')=='1'){ ?><span class="vp-badge ok">Activo</span><?php } else { ?><span class="vp-badge off">Inactivo</span><?php } ?>
												</td>
												<td align="center" class="vp-acciones">
													<a href="../Imacoptour.com/visual?edit=<?php echo urlencode($fila['id_visual']); ?>&pagina=<?php echo urlencode($pagina); ?>&bus=<?php echo urlencode($buscar); ?>&param=<?php echo urlencode($parametro); ?>#panelFormulario" class="btn btn-info btn-sm" title="Editar este visual" aria-label="Editar visual <?php echo h($fila['id_visual']); ?>"><span class='glyphicon glyphicon-pencil'></span></a>
													<a onclick="return validar_eliminar(<?php echo (int)$fila['id_visual']; ?>)" class="btn btn-danger btn-sm" title="Eliminar este visual" aria-label="Eliminar visual <?php echo h($fila['id_visual']); ?>"><span class='glyphicon glyphicon-trash'></span></a>
												</td>
											  </tr>
											 <?php
										 }
										 ?>
										
										  <tr style='display:none'>
											<td colspan='9'>
												<button type='submit' name='b_seleccion_inactivar' title='Inactivar Seleccionados' class="btn btn-inactivar btn-xs"><span class='glyphicon glyphicon-off'></span></button>
												<button type='submit' name='b_seleccion_activar' title='Activar Seleccionados' class="btn btn-activar btn-xs"><span class='glyphicon glyphicon-off'></span></button>
												<button type='submit' name='b_seleccion_eliminar' onclick='return validar_eliminar_seleccion()' title='Eliminar Seleccionados' class="btn btn-danger btn-xs"><span class='glyphicon glyphicon-trash'></span></button>
											</td>
										  </tr>
										</tbody>
									</table>
								</form>
							</div>
							<?php
						}
						else
						{
							?>
							<div class="vp-empty"><span class="glyphicon glyphicon-facetime-video"></span>No hay visuales registrados con este criterio.<br><small>Agrega uno con el formulario de arriba.</small></div>
							<?php
						}
				}
			?>

				</div>

				<?php	require_once('../../gadgets_modulos.php');	?>

			</div>
			

	  </div>

	<?php require_once "../../App/scripts.php"; ?>

	<script>
		$(document).ready(function(){
			$("#mytable #checkall").click(function () {
				$("#mytable input[type=checkbox]").prop("checked", $("#mytable #checkall").is(':checked'));
			});
		});

		$(function()
		{
			filtro_busqueda();
		});

		(function(){
			function revisar(){
				vpRevisarCampo('c_video','hint_video',{preview:true});
				vpRevisarCampo('c_ruta_sony','hint_sony');
				vpRevisarCampo('c_ruta_lg','hint_lg');
			}
			['c_video','c_ruta_sony','c_ruta_lg'].forEach(function(id){
				var el = document.getElementById(id);
				el.addEventListener('input', function(){ el.parentNode.parentNode.classList.remove('has-error'); revisar(); });
			});
			['c_desde','c_hasta'].forEach(function(id){
				document.getElementById(id).addEventListener('change', function(){
					var h = document.getElementById('hint_fechas');
					h.className = 'vp-hint'; h.textContent = 'Las fechas son opcionales; déjalas vacías si el visual no tiene vigencia.';
					document.getElementById('c_hasta').min = document.getElementById('c_desde').value || '';
				});
			});
			revisar();


			<?php if($en_edicion){ ?>
			var panel = document.getElementById('panelFormulario');
			if(panel){ panel.scrollIntoView({behavior:'smooth', block:'start'}); }
			setTimeout(function(){ document.getElementById('c_video').focus(); }, 400);
			<?php } ?>

			document.querySelectorAll('.vp-copy').forEach(function(b){
				b.addEventListener('click', function(){
					var url = b.getAttribute('data-url');
					function listo(){ var t=b.textContent; b.textContent='¡Copiado!'; b.classList.add('copied'); setTimeout(function(){ b.textContent=t; b.classList.remove('copied'); },1400); }
					if(navigator.clipboard && window.isSecureContext){ navigator.clipboard.writeText(url).then(listo); }
					else { var ta=document.createElement('textarea'); ta.value=url; document.body.appendChild(ta); ta.select(); try{document.execCommand('copy');}catch(e){} document.body.removeChild(ta); listo(); }
				});
			});
		})();
	</script>

	<?php	require_once('../../gadget_scripts_modulos.php'); ?>

	</body>

</html>