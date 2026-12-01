<?php
  require_once "./App/Configuracion/config.php";
  require_once 'Core/Otros/class_agenda.inc.php';
  require_once 'Core/Principal.inc.php';
  Conectar::seguridad();

  function ag_clave($texto)
  {
    $mapa=array('á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n','Á'=>'a','É'=>'e','Í'=>'i','Ó'=>'o','Ú'=>'u','Ü'=>'u','Ñ'=>'n');
    return strtolower(strtr(trim($texto),$mapa));
  }

  function ag_ordenar($a,$b)
  {
    return strcmp(ag_clave($a['nombre']),ag_clave($b['nombre']));
  }

  function ag_ordenar_areas($a,$b)
  {
    return strcmp(ag_clave($a),ag_clave($b));
  }

  function ag_iniciales($nombre)
  {
    $palabras=preg_split('/\s+/',trim($nombre),-1,PREG_SPLIT_NO_EMPTY);
    if(count($palabras)==0){return "-";}
    return mb_strtoupper(mb_substr($palabras[0],0,1)).(isset($palabras[1]) ? mb_strtoupper(mb_substr($palabras[1],0,1)) : "");
  }

  function ag_letra($area)
  {
    return strtoupper(substr(ag_clave($area),0,1));
  }

  function ag_panel($id,$titulo,$filas,$es_todas,$activo,$lista_oficinas)
  {
    $areas=array();
    foreach($filas as $f){ $areas[$f['area']]=true; }
    $areas=array_keys($areas);
    usort($areas,'ag_ordenar_areas');

    $letras=array();
    foreach($areas as $a){
      $l=ag_letra($a);
      if(!isset($letras[$l])){ $letras[$l]=array(); }
      $letras[$l][]=$a;
    }
    ksort($letras);
    ?>
    <div class="tab-pane <?php if($activo){ echo "active"; } ?>" id="Tab<?php echo $id; ?>">
      <div class="ag-panel">
        <div class="ag-panel-tit">
          <div class="ag-panel-ico"><i class="fa fa-phone"></i></div>
          <div>
            <h3><?php echo $titulo; ?></h3>
          </div>
        </div>

        <div class="ag-barra">
          <div class="ag-buscar">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="text" class="ag-input ag-q" placeholder="Buscar por nombre, área, oficina o correo..." autocomplete="off">
          </div>
          <select class="ag-select ag-f-area">
            <option value="">Todas las áreas</option>
            <?php foreach($areas as $a){ ?>
              <option value="<?php echo htmlspecialchars($a,ENT_QUOTES); ?>"><?php echo htmlspecialchars($a,ENT_QUOTES); ?></option>
            <?php } ?>
          </select>
          <?php if($es_todas){ ?>
            <select class="ag-select ag-f-oficina">
              <option value="">Todas las oficinas</option>
              <?php foreach($lista_oficinas as $s){ ?>
                <option value="<?php echo htmlspecialchars($s,ENT_QUOTES); ?>"><?php echo htmlspecialchars($s,ENT_QUOTES); ?></option>
              <?php } ?>
            </select>
          <?php } ?>
          <select class="ag-select ag-f-orden">
            <option value="2-asc">Nombre (A-Z)</option>
            <option value="2-desc">Nombre (Z-A)</option>
            <option value="1-asc">Área (A-Z)</option>
            <?php if($es_todas){ ?><option value="0-asc">Oficina (A-Z)</option><?php } ?>
          </select>
        </div>

        <div class="ag-letras">
          <span class="ag-letras-lbl">Áreas</span>
          <button type="button" class="ag-letra activo" data-letra="">Todas</button>
          <?php foreach($letras as $l=>$lista_areas){ ?>
            <button type="button" class="ag-letra" data-letra="<?php echo $l; ?>" title="<?php echo htmlspecialchars(implode(', ',$lista_areas),ENT_QUOTES); ?>"><?php echo $l; ?></button>
          <?php } ?>
        </div>

        <div class="table-responsive">
          <table class="table ag-tabla" id="tabla<?php echo $id; ?>">
            <thead>
              <tr>
                <th>Oficina</th>
                <th>Área</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Teléfono / Extensión</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($filas as $f){ ?>
                <tr data-oficina="<?php echo htmlspecialchars($f['oficina'],ENT_QUOTES); ?>" data-area="<?php echo htmlspecialchars($f['area'],ENT_QUOTES); ?>" data-letra="<?php echo ag_letra($f['area']); ?>">
                  <td><span class="ag-oficina"><?php echo $f['oficina']; ?></span></td>
                  <td><span class="ag-area"><?php echo $f['area']; ?></span></td>
                  <td>
                    <div class="ag-persona">
                      <div class="ag-avatar"><?php echo ag_iniciales($f['nombre']); ?></div>
                      <span class="ag-nombre"><?php echo $f['nombre']; ?></span>
                    </div>
                  </td>
                  <td>
                    <?php if($f['correo']!=""){ ?>
                      <a class="ag-correo" href="mailto:<?php echo $f['correo']; ?>">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                        <?php echo $f['correo']; ?>
                      </a>
                    <?php } ?>
                  </td>
                  <td>
                    <?php if($f['ext']!=""){ ?>
                      <span class="ag-ext"><i class="fa fa-phone"></i><?php echo $f['ext']; ?></span>
                    <?php } ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <?php
  }

  $age=new Agenda;
  $oficinas=$age->obtener_oficinas();
  $tam_of=sizeof($oficinas)??0;
  $directorio=array();
  $todos=array();
  $lista_siglas=array();

  if($tam_of>0){
    for($i=0;$i<$tam_of;$i++)
    {
      $emp=new Agenda;
      $empleado=$emp->obtener_empleados($oficinas[$i]['id_oficina']);
      $tam_empleado=sizeof($empleado);
      $filas=array();
      for($j=0;$j<$tam_empleado;$j++)
      {
        $ar=new Agenda;
        $area=trim($ar->set_area($empleado[$j]['id_area']));
        if($area==""){ $area="Sin área"; }
        $fila=array(
          'oficina'=>$oficinas[$i]['siglas'],
          'area'=>$area,
          'nombre'=>$empleado[$j]['nombre'],
          'correo'=>$empleado[$j]['correo'],
          'ext'=>$empleado[$j]['extension_oficina']
        );
        $filas[]=$fila;
        $todos[]=$fila;
      }
      usort($filas,'ag_ordenar');
      $directorio[$i]=$filas;
      $lista_siglas[]=$oficinas[$i]['siglas'];
    }
  }
  usort($todos,'ag_ordenar');
  sort($lista_siglas);
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <?php require_once "./App/metas.php"; ?>
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<style>
		.tabs-left, .tabs-right {  border-bottom: none;	 padding-top: 2px;		}		
		.tabs-right {		  border-left: 1px solid #A40101;		}
		.tabs-left>li, .tabs-right>li {  float: none;  margin-bottom: 2px;	}
		.tabs-left>li { margin-right: -1px; background:#fff; color:#000;	}
		.tabs-right>li { margin-left: -1px; }
		.tabs-left>li.active>a,
		.tabs-left>li.active>a:hover,
		.tabs-left>li.active>a:focus { font-weight:bold; color:#fff; border-right-color: transparent;background:#AD0101;}
		.tabs-right>li.active>a,
		.tabs-right>li.active>a:hover,
		.tabs-right>li.active>a:focus {  border-left-color: transparent;	}
		.tabs-left>li>a { border-radius: 4px 0 0 4px;  margin-right: 0;display:block;color:#000;font-family: 'Open Sans', sans-serif;}
		.tabs-right>li>a { border-radius: 0 4px 4px 0;margin-right: 0;	}
		.vertical-text {  margin-top:50px;border: none;position: relative;}
		.vertical-text>li {height: 20px; width: 120px;margin-bottom: 100px;}
		.vertical-text>li>a {  border-right-color: transparent;	  text-align: center;  border-radius: 4px 4px 0px 0px;		}
		.vertical-text>li.active>a,.vertical-text>li.active>a:hover,.vertical-text>li.active>a:focus { border-bottom-color: transparent;	}
		.vertical-text.tabs-left {  left: -50px;	}
		.vertical-text.tabs-right { right: -50px;	}
		.vertical-text.tabs-right>li {-webkit-transform: rotate(90deg); -moz-transform: rotate(90deg); -ms-transform: rotate(90deg); -o-transform: rotate(90deg);  transform: rotate(90deg);	}
    	.vertical-text.tabs-left>li { -webkit-transform: rotate(-90deg); -moz-transform: rotate(-90deg);-ms-transform: rotate(-90deg);-o-transform: rotate(-90deg);transform: rotate(-90deg);	}
	</style>
	<style>
		body { background-color: #f6f8fc; }
		.ag { font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; max-width: 1400px; margin: 0 auto; padding: 16px 24px 40px; }
		.ag *, .ag *::before, .ag *::after { box-sizing: border-box; }
		.ag a { text-decoration: none; }

		.ag-cab { margin-bottom: 20px; }
		.ag-titulo { font-size: 28px; font-weight: 800; color: #1e293b; margin: 0; letter-spacing: -.01em; }
		.ag-sub { font-size: 13px; color: #64748b; margin: 4px 0 0; font-weight: 500; }

		.ag-tabs { list-style: none; margin: 0 0 20px; padding: 6px; display: flex; gap: 6px; overflow-x: auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 2px rgba(15, 23, 42, .05); }
		.ag-tabs > li { margin: 0; flex-shrink: 0; }
		.ag-tabs > li > a { display: block; font-size: 13px; font-weight: 700; color: #475569; padding: 9px 18px; border-radius: 8px; transition: background .15s, color .15s; }
		.ag-tabs > li > a:hover { background: #f1f5f9; color: #1e293b; }
		.ag-tabs > li.active > a, .ag-tabs > li.active > a:hover, .ag-tabs > li.active > a:focus { background: #88131b; color: #fff; }

		.ag-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 2px rgba(15, 23, 42, .05); padding: 22px 24px 16px; }
		.ag-panel-tit { display: flex; align-items: center; gap: 12px; margin: 0 0 18px; }
		.ag-panel-ico { width: 38px; height: 38px; border-radius: 10px; background: #fff1f2; color: #88131b; display: flex; align-items: center; justify-content: center; font-size: 16px; }
		.ag-panel-tit h3 { margin: 0; font-size: 18px; font-weight: 800; color: #1e293b; }

		.ag-barra { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 12px; }
		.ag-buscar { position: relative; flex: 1; min-width: 240px; }
		.ag-buscar svg { position: absolute; left: 12px; top: 50%; margin-top: -7px; color: #94a3b8; }
		.ag-input, .ag-select { height: 38px; font-family: inherit; font-size: 13px; color: #334155; border: 1px solid #cbd5e1; border-radius: 8px; background-color: #f8fafc; outline: none; transition: border-color .15s, box-shadow .15s; }
		.ag-input { width: 100%; padding: 0 14px 0 36px; }
		.ag-select { padding: 0 30px 0 12px; font-weight: 500; min-width: 160px; -webkit-appearance: none; -moz-appearance: none; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; cursor: pointer; }
		.ag-input:focus, .ag-select:focus { border-color: #88131b; box-shadow: 0 0 0 1px #88131b; background-color: #fff; }

		.ag-letras { display: flex; align-items: center; flex-wrap: wrap; gap: 2px; margin-bottom: 14px; }
		.ag-letras-lbl { font-size: 11px; font-weight: 600; color: #94a3b8; margin-right: 8px; }
		.ag-letra { min-width: 28px; height: 28px; padding: 0 8px; font-family: inherit; font-size: 12px; font-weight: 700; color: #64748b; background: transparent; border: 0; border-radius: 6px; cursor: pointer; transition: background .15s, color .15s; }
		.ag-letra:hover { background: #f1f5f9; color: #88131b; }
		.ag-letra.activo { background: #88131b; color: #fff; }

		.ag .dataTables_wrapper { font-size: 13px; }
		.ag .dataTables_wrapper .row { margin: 0; }
		.ag .ag-pie { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; padding-top: 12px; }
		.ag .dataTables_info { color: #64748b; font-size: 12px; font-weight: 500; padding: 0; float: none; }
		.ag .dataTables_length { float: none; margin: 0; }
		.ag .dataTables_length label { font-weight: 500; color: #64748b; margin: 0; font-size: 12px; }
		.ag .dataTables_length select { height: 30px; border: 1px solid #cbd5e1; border-radius: 8px; background: #f8fafc; padding: 0 8px; font-family: inherit; margin: 0 4px; }
		.ag .dataTables_paginate { float: none; margin: 0; padding: 0; }
		.ag .pagination { margin: 0; }
		.ag .pagination > li > a, .ag .pagination > li > span { border: 1px solid #e2e8f0; color: #334155; font-weight: 600; font-size: 12px; margin: 0 2px; border-radius: 8px; padding: 6px 12px; }
		.ag .pagination > li > a:hover { background: #f8fafc; color: #1e293b; }
		.ag .pagination > .active > a, .ag .pagination > .active > a:hover { background: #88131b; border-color: #88131b; color: #fff; }
		.ag .pagination > .disabled > a { color: #94a3b8; background: #fff; }

		.ag .ag-tabla { width: 100% !important; margin: 0; border-collapse: separate; border-spacing: 0; }
		.ag .ag-tabla > thead > tr > th { background: #f8fafc; border: 0; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #64748b; padding: 12px 14px; white-space: nowrap; }
		.ag .ag-tabla > thead > tr > th:first-child { border-left: 1px solid #e2e8f0; border-radius: 8px 0 0 8px; }
		.ag .ag-tabla > thead > tr > th:last-child { border-right: 1px solid #e2e8f0; border-radius: 0 8px 8px 0; }
		.ag .ag-tabla > tbody > tr > td { padding: 14px; border-top: 1px solid #f1f5f9; vertical-align: middle; color: #334155; font-weight: 500; }
		.ag .ag-tabla > tbody > tr:hover > td { background: #fafbfd; }

		.ag-persona { display: flex; align-items: center; gap: 12px; }
		.ag-avatar { width: 36px; height: 36px; border-radius: 50%; background: #fff1f2; color: #88131b; font-size: 12px; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
		.ag-nombre { font-weight: 700; color: #1e293b; }
		.ag-oficina { display: inline-block; font-size: 11px; font-weight: 700; color: #475569; background: #f1f5f9; border-radius: 6px; padding: 3px 9px; }
		.ag-area { display: inline-block; font-size: 12px; font-weight: 600; color: #0369a1; background: #f0f9ff; border: 1px solid #e0f2fe; border-radius: 999px; padding: 3px 10px; }
		.ag-correo { display: inline-flex; align-items: center; gap: 7px; font-size: 13px; font-weight: 700; color: #b91c1c; word-break: break-all; }
		.ag-correo:hover, .ag-correo:focus { color: #7f1d1d; text-decoration: underline; }
		.ag-ext { display: inline-flex; align-items: center; gap: 8px; font-size: 17px; font-weight: 800; color: #1e293b; letter-spacing: .02em; }
		.ag-ext i { color: #b91c1c; font-size: 13px; }

		@media (max-width: 767px) {
			.ag { padding: 12px 10px 32px; }
			.ag-panel { padding: 16px 12px 10px; }
			.ag-titulo { font-size: 22px; }
			.ag-select { width: 100%; }
			.ag-pie { flex-direction: column; align-items: flex-start; }
		}
	</style>
</head>

<body>
		  <?php	require_once("App/Elementos/nav-principal.php");	?>
      <br/>
      <br/>
      <div class="ag">
			<form method='post'>

				<div class="ag-cab">
					<h1 class="ag-titulo">Directorio</h1>
					<p class="ag-sub">Busca por nombre, área, oficina o correo. Cada oficina está en orden alfabético.</p>
				</div>

				<div>
					<div>
						<ul class="ag-tabs">
							<li class="active"><a href="#TabTodas" data-toggle="tab">Todas</a></li>
							<?php
							if($tam_of>0){
								for($i=0;$i<$tam_of;$i++)
								{
									?>
										<li><a href="#Tab<?php echo $i;?>" data-toggle="tab"><?php echo $oficinas[$i]['siglas']; ?></a></li>
									<?php
								}
							}
							?>
						</ul>
					</div>
					<div>
						<div class="tab-content">
							<?php
							ag_panel("Todas","Agenda General",$todos,true,true,$lista_siglas);
							if($tam_of>0){
								for($i=0;$i<$tam_of;$i++)
								{
									ag_panel($i,"Agenda ".$oficinas[$i]['siglas'],$directorio[$i],false,false,$lista_siglas);
								}#recorrido de oficinas
							}
							?>
						</div>
					</div>
					<div class="clearfix"></div>


				</div>




				<!--******************************************************************************************** -->
				<?php	require_once('gadgets.php');?>

			</form>
    </div>
		<!-- /.container -->


		<?php require_once "./App/scripts.php"; ?>
		<script type="text/javascript" language="javascript" src="<?php echo dominio; ?>/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" language="javascript" src="<?php echo dominio; ?>/js/dataTables.bootstrap.min.js"></script>
    <script type="text/javascript">
			var estados = {};

			$.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
				var e = estados[settings.nTable.id];
				if (!e) { return true; }
				var tr = settings.aoData[dataIndex].nTr;
				if (e.letra !== '' && tr.getAttribute('data-letra') !== e.letra) { return false; }
				if (e.area !== '' && tr.getAttribute('data-area') !== e.area) { return false; }
				if (e.oficina !== '' && tr.getAttribute('data-oficina') !== e.oficina) { return false; }
				return true;
			});

			function iniciarDirectorio(id) {
				var $tabla = $('#' + id);
				var panel = $tabla.closest('.tab-pane');
				var tabla = $tabla.DataTable({
					autoWidth: false,
					order: [],
					dom: 't<"ag-pie"ilp>',
					language: {
						lengthMenu: "Mostrar _MENU_ registros",
						info: "Mostrando _START_ a _END_ de _TOTAL_ colaboradores",
						infoEmpty: "Sin colaboradores",
						infoFiltered: "(filtrado de _MAX_)",
						zeroRecords: "No se encontraron resultados",
						emptyTable: "No hay colaboradores en esta oficina",
						paginate: { previous: "Anterior", next: "Siguiente" }
					}
				});
				estados[id] = { letra: '', area: '', oficina: '' };

				function marcarLetra(l) {
					panel.find('.ag-letra').removeClass('activo');
					panel.find('.ag-letra').filter(function () { return $(this).data('letra') === l; }).addClass('activo');
				}

				panel.find('.ag-q').on('input', function () { tabla.search(this.value).draw(); });
				panel.find('.ag-q').on('keydown', function (e) { if (e.keyCode === 13) { e.preventDefault(); } });
				panel.find('.ag-f-area').on('change', function () {
					estados[id].area = this.value;
					estados[id].letra = '';
					marcarLetra('');
					tabla.draw();
				});
				panel.find('.ag-f-oficina').on('change', function () {
					estados[id].oficina = this.value;
					tabla.draw();
				});
				panel.find('.ag-f-orden').on('change', function () {
					var v = this.value.split('-');
					tabla.order([parseInt(v[0], 10), v[1]]).draw();
				});
				panel.find('.ag-letra').on('click', function () {
					var l = String($(this).data('letra'));
					estados[id].letra = l;
					estados[id].area = '';
					panel.find('.ag-f-area').val('');
					marcarLetra(l);
					tabla.draw();
				});
			}

			<?php
				echo "$(document).ready(function() {\n";
				echo "\t\t\t\tiniciarDirectorio('tablaTodas');\n";
				if($tam_of>0){
					for($i=0;$i<$tam_of;$i++)
					{
						echo "\t\t\t\tiniciarDirectorio('tabla".$i."');\n";
					}
				}
				echo "\t\t\t} );\n";
			?>
		</script>
		<?php	require_once('gadget_scripts.php');	?>





</body>

</html>