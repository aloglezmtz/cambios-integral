<?php
   require_once "./App/Configuracion/config.php";
   require_once 'Core/Gerencia/class_noticias.inc.php';
   require_once 'Core/Principal.inc.php';

   Conectar::seguridad();
   date_default_timezone_set('America/Monterrey');

  if(isset($_GET['c_fecha'])){
    $fecha_actual=$_GET['c_fecha'];
  }
  else{
    $fecha_actual=date("Y-m-d");
  }

	$not=new Noticia;
	$listado_oficinas=$not->obtener_oficinas_permitidas($_SESSION['rol']);
	$lista_oficinas=explode(",",$listado_oficinas);
?>
<!DOCTYPE html>
<html lang='es' class=''>

	<head>
		<?php require_once "./App/metas.php"; ?>
		<link rel="stylesheet" href="<?php echo dominio; ?>/css/calendario.css">
    <link href='https://fonts.googleapis.com/css?family=PT+Sans+Narrow:400,700|PT+Serif+Caption|PT+Serif:400,700,400italic,700italic|Oswald:400,700' rel='stylesheet' type='text/css'>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
		<style>
				@import url('https://fonts.googleapis.com/css?family=Open+Sans:400,700');
				::selection { background: #808080; color: #E6E6E6;}
				::-moz-selection {  background: #808080;	  color: #E6E6E6;}
				body {  background-color: #f9f7f1;  color: #404040;  padding: 20px;	}
				blockquote { font-family: 'Oswald', sans-serif; line-height: 1.2em; font-size: 1.8em; column-span: 2; -webkit-column-span: 2;  margin: 0px; padding: 0px;  margin-left: 5px;	}
				h1 { font-family: 'Oswald', sans-serif;text-transform: uppercase; font-size: 4em; line-height: 1em; text-align: center; font-weight: 700; padding: 0px;  margin: 0px; margin-bottom: 32px;}
				h2,
				h3,
				h4,
				h5,
				h6 { font-family: 'PT Sans Narrow', sans-serif;}
				h2 {  font-size: 3em;  line-height: 1em;  margin-top: 10px;	  margin-bottom: 10px;	}
				h3 { font-size: 2.4em;  margin: 0px;  padding: 0px;  line-height: 0.8em;  padding-top: 20px;		}
				.time {  text-align: center; font-family: 'PT Sans Narrow', sans-serif;  border-top: 3px solid #333; border-bottom: 3px solid #333;  font-size: 1.6em; padding-top: 12px;padding-bottom: 12px;	  margin-bottom: 30px;  font-weight: 700; text-transform: uppercase;}
				@media only all and (min-width: 600px) {
				 article {	-moz-columns: 3;-webkit-columns: 3;		columns: 3;	-webkit-column-gap: 40px;-moz-column-gap: 40px;column-gap: 40px;	line-height: 1.5em;	font-size: 1em;	-webkit-column-rule: 2px outset #444;	-moz-column-rule: 2px outset #444;column-rule: 2px outset #444; }
				 h1 {font-size: 8em;	column-span: all;	-webkit-column-span: all;  }
				 .time {column-span: all;	-webkit-column-span: all;  }
         p {	text-align: justify;text-justify: inter-word;-webkit-hyphens: auto;-moz-hyphens: auto;	-ms-hyphens: auto;hyphens: auto;font-weight:bold;	font-size:16px;  }	}
				.altura-noticias{height:250px!important;	border-right:3px solid #333333;border-bottom:2px solid #333333;			}
        .color_mujer{  color:#F7A9A9;  }
        .color_hombre{  color:#56B4CB;  }
		</style>
		<style>
				body { background-color: #f6f8fc; padding: 0; }
				.aniv { font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; max-width: 1720px; margin: 0 auto; padding: 16px 32px 32px; }
				.aniv *, .aniv *::before, .aniv *::after { box-sizing: border-box; }
				.aniv [hidden] { display: none !important; }
				.aniv svg { display: block; flex-shrink: 0; }

				.aniv-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
				.aniv-stat { background: #fff; border: 1px solid rgba(226, 232, 240, .8); border-radius: 12px; padding: 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; box-shadow: 0 1px 2px rgba(15, 23, 42, .05); }
				.aniv-stat-tit { font-size: 12px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: .05em; }
				.aniv-stat-val { font-size: 24px; font-weight: 800; color: #1e293b; margin-top: 4px; line-height: 1.2; }
				.aniv-stat-val.aniv-rojo { color: #88131b; }
				.aniv-stat-sub { font-size: 11px; font-weight: 500; color: #64748b; margin-top: 2px; }
				.aniv-stat-sub.aniv-verde { color: #059669; font-weight: 600; }
				.aniv-stat-ico { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
				.aniv-ico-verde { background: #ecfdf5; color: #059669; }
				.aniv-ico-rojo { background: #fff1f2; color: #88131b; }

				.aniv-barra { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; box-shadow: 0 1px 2px rgba(15, 23, 42, .05); }
				.aniv-filtros { display: flex; align-items: center; gap: 12px; flex: 1; }
				.aniv-buscar { position: relative; width: 320px; max-width: 100%; }
				.aniv-buscar svg { position: absolute; left: 12px; top: 50%; margin-top: -7px; color: #94a3b8; }
				.aniv-input, .aniv-select { font-family: inherit; font-size: 12px; color: #475569; height: 38px; border: 1px solid #cbd5e1; border-radius: 8px; background-color: #fff; outline: none; transition: border-color .15s, box-shadow .15s; }
				.aniv-input { width: 100%; padding: 0 16px 0 36px; }
				.aniv-input::placeholder { color: #94a3b8; }
				.aniv-select { padding: 0 32px 0 12px; font-weight: 500; background-color: #f8fafc; -webkit-appearance: none; -moz-appearance: none; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; cursor: pointer; }
				.aniv-input:focus, .aniv-select:focus { border-color: #88131b; box-shadow: 0 0 0 1px #88131b; }
				.aniv-acciones { display: flex; align-items: center; gap: 12px; }
				.aniv-vista { display: inline-flex; padding: 4px; background: #f1f5f9; border-radius: 8px; }
				.aniv-vista button { font-family: inherit; font-size: 12px; font-weight: 600; color: #475569; background: transparent; border: 0; border-radius: 6px; padding: 5px 12px; display: flex; align-items: center; gap: 6px; cursor: pointer; transition: color .15s; }
				.aniv-vista button:hover { color: #0f172a; }
				.aniv-vista button.aniv-activo { background: #fff; color: #1e293b; font-weight: 700; box-shadow: 0 1px 2px rgba(15, 23, 42, .08); }
				.aniv-excel { width: 36px; height: 36px; border: 1px solid #e2e8f0; border-radius: 8px; background: #fff; color: #059669; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background .15s; }
				.aniv-excel:hover { background: #f8fafc; }

				.aniv-resumen { display: flex; align-items: center; justify-content: space-between; font-size: 12px; font-weight: 500; color: #64748b; padding: 0 4px; margin-bottom: 16px; }
				.aniv-resumen strong { font-weight: 700; color: #334155; }

				.aniv-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
				.aniv-grid.aniv-lista { grid-template-columns: minmax(0, 1fr); gap: 8px; }
				.aniv-grid.aniv-lista .aniv-card { padding: 10px 16px; }
				.aniv-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; transition: border-color .15s, box-shadow .15s; }
				.aniv-card:hover { box-shadow: 0 4px 12px rgba(15, 23, 42, .08); }
				.aniv-card.aniv-f:hover { border-color: #fecdd3; }
				.aniv-card.aniv-m:hover { border-color: #bae6fd; }
				.aniv-card.aniv-f:hover .aniv-nombre { color: #88131b; }
				.aniv-card.aniv-m:hover .aniv-nombre { color: #0369a1; }
				.aniv-card-info { display: flex; align-items: center; gap: 14px; min-width: 0; }
				.aniv-avatar { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 18px; overflow: hidden; transition: transform .15s; }
				.aniv-card:hover .aniv-avatar { transform: scale(1.05); }
				.aniv-avatar img { width: 100%; height: 100%; object-fit: cover; }
				.aniv-f .aniv-avatar { background: #fdf2f8; border: 1px solid #fbcfe8; }
				.aniv-m .aniv-avatar { background: #f0f9ff; border: 1px solid #bae6fd; }
				.aniv .color_mujer { color: #ec4899; }
				.aniv .color_hombre { color: #0284c7; }
				.aniv-nombre { display: block; font-size: 15px; font-weight: 700; color: #1e293b; line-height: 1.25; transition: color .15s; }
				.aniv-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 4px 8px; font-size: 12px; color: #64748b; margin-top: 4px; }
				.aniv-ingreso { display: inline-flex; align-items: center; gap: 4px; font-weight: 500; color: #475569; }
				.aniv-ingreso svg { color: #94a3b8; }
				.aniv-punto { color: #cbd5e1; }
				.aniv-chip { background: #f0f9ff; color: #0369a1; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px; border: 1px solid #e0f2fe; }
				.aniv-mail { width: 36px; height: 36px; border-radius: 8px; background: #f0f9ff; color: #0284c7; display: flex; align-items: center; justify-content: center; flex-shrink: 0; text-decoration: none; transition: background .15s, color .15s; }
				.aniv-mail:hover, .aniv-mail:focus { background: #0284c7; color: #fff; text-decoration: none; }
				.aniv-vacio { background: #fff; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 32px; text-align: center; font-size: 13px; font-weight: 500; color: #64748b; margin-bottom: 24px; }

				.aniv-pie { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; display: flex; align-items: center; justify-content: space-between; gap: 16px; box-shadow: 0 1px 2px rgba(15, 23, 42, .05); }
				.aniv-pie-txt { font-size: 12px; font-weight: 500; color: #64748b; }
				.aniv-pie-txt strong { font-weight: 700; color: #1e293b; }
				.aniv-paginas { display: flex; align-items: center; gap: 4px; }
				.aniv-paginas button { font-family: inherit; font-size: 12px; font-weight: 600; color: #334155; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; height: 32px; min-width: 32px; padding: 0 8px; display: inline-flex; align-items: center; justify-content: center; gap: 4px; cursor: pointer; }
				.aniv-paginas button:hover { background: #f8fafc; }
				.aniv-paginas button.aniv-actual { background: #88131b; border-color: #88131b; color: #fff; font-weight: 700; }
				.aniv-paginas button:disabled { color: #94a3b8; opacity: .6; cursor: default; background: #fff; }
				.aniv-paginas .aniv-nav { padding: 0 12px; }
				.aniv-paginas .aniv-puntos { color: #94a3b8; padding: 0 4px; }

				@media (max-width: 1023px) {
					.aniv-barra { flex-direction: column; align-items: stretch; }
					.aniv-filtros { flex-direction: column; align-items: stretch; }
					.aniv-buscar { width: 100%; }
					.aniv-acciones { justify-content: space-between; padding-top: 8px; border-top: 1px solid #f1f5f9; }
				}
				@media (max-width: 767px) {
					.aniv { padding: 12px 12px 24px; }
					.aniv-stats, .aniv-grid { grid-template-columns: minmax(0, 1fr); }
					.aniv-pie { flex-direction: column; }
					.aniv-resumen { flex-direction: column; align-items: flex-start; gap: 4px; }
				}
		</style>
	</head>
	<body>


		<?php
			require_once "App/Elementos/nav-principal.php";
			require_once 'App/Mensajes/mensajes.php';
		?>

		<br/>
		<br/>
		<br/>
        <?php
          $fecha_abajo=date("Y-m-d", strtotime("{$fecha_actual} - 1 month"));
          $fecha_arriba=date("Y-m-d", strtotime("{$fecha_actual} + 1 month"));
        ?>
			  <?php
					$pri=new Principio;
					$empleado=$pri->empleados_aniversarios();
					$tam_empleados=count($empleado);

          $meses_nombre=array(1=>"Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
          $mes_ref=(int)date("n", strtotime($fecha_actual));
          $dia_ref=date("m-d", strtotime($fecha_actual));
          $cumple_hoy=0;
          $aniv_mes=0;

          for($c=0;$c<$tam_empleados;$c++)
          {
            if(isset($empleado[$c]['fecha_nacimiento']) && $empleado[$c]['c_fecha_nacimiento']!="")
            {
              $ts_nac=strtotime($empleado[$c]['c_fecha_nacimiento']);
              if($ts_nac && date("m-d",$ts_nac)==$dia_ref){$cumple_hoy++;}
            }
            $ts_ing_c=strtotime($empleado[$c]['c_fecha_ingreso']);
            if($ts_ing_c && (int)date("n",$ts_ing_c)==$mes_ref){$aniv_mes++;}
          }
          ?>
          <div class="aniv">

            <section class="aniv-stats">
              <div class="aniv-stat">
                <div>
                  <div class="aniv-stat-tit">Hoy cumplen años</div>
                  <div class="aniv-stat-val"><?php echo $cumple_hoy." ".($cumple_hoy==1?"Colaborador":"Colaboradores"); ?></div>
                  <div class="aniv-stat-sub aniv-verde">Enviar detalle corporativo</div>
                </div>
                <div class="aniv-stat-ico aniv-ico-verde">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8"/><path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1"/><path d="M2 21h20"/><path d="M7 8v3M12 8v3M17 8v3"/><path d="M7 4h.01M12 4h.01M17 4h.01"/></svg>
                </div>
              </div>
              <div class="aniv-stat">
                <div>
                  <div class="aniv-stat-tit">Aniversario este mes</div>
                  <div class="aniv-stat-val aniv-rojo"><?php echo $aniv_mes." ".($aniv_mes==1?"Ingreso":"Ingresos"); ?></div>
                  <div class="aniv-stat-sub"><?php echo $meses_nombre[$mes_ref]." ".date("Y", strtotime($fecha_actual)); ?></div>
                </div>
                <div class="aniv-stat-ico aniv-ico-rojo">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                </div>
              </div>
            </section>

            <section class="aniv-barra">
              <div class="aniv-filtros">
                <div class="aniv-buscar">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                  <input type="text" id="aniv-buscar" class="aniv-input" placeholder="Buscar por colaborador o correo..." autocomplete="off">
                </div>
                <select id="aniv-mes" class="aniv-select">
                  <option value="">Todos los meses</option>
                  <?php
                    for($m=1;$m<=12;$m++)
                    {
                      echo "<option value='{$m}'>{$meses_nombre[$m]}</option>";
                    }
                  ?>
                </select>
                <select id="aniv-orden" class="aniv-select">
                  <option value="recientes">Ordenar por: Más recientes</option>
                  <option value="antiguedad">Ordenar por: Mayor antigüedad</option>
                  <option value="nombre">Ordenar por: Nombre (A-Z)</option>
                </select>
              </div>
              <div class="aniv-acciones">
                <div class="aniv-vista">
                  <button type="button" id="aniv-ver-tarjetas" class="aniv-activo">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    <span>Tarjetas</span>
                  </button>
                  <button type="button" id="aniv-ver-lista">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                    <span>Lista</span>
                  </button>
                </div>
                <button type="button" id="aniv-excel" class="aniv-excel" title="Descargar reporte">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/><path d="m9.5 12.5 5 5m0-5-5 5"/></svg>
                </button>
              </div>
            </section>

            <div class="aniv-resumen">
              <span>Listado de colaboradores registrados en el ciclo actual</span>
              <strong id="aniv-pagina-txt">Página 1 de 1</strong>
            </div>

            <div class="aniv-grid" id="aniv-grid">
          <?php
					for($i=0;$i<$tam_empleados;$i++)
					{
            $ts_ing=strtotime($empleado[$i]['c_fecha_ingreso']);
            $ingreso_txt="";
            $ingreso_iso="";
            $ingreso_mes="";
            if($ts_ing)
            {
              $ingreso_txt=date("j",$ts_ing)." de ".$meses_nombre[(int)date("n",$ts_ing)].", ".date("Y",$ts_ing);
              $ingreso_iso=date("Y-m-d",$ts_ing);
              $ingreso_mes=(int)date("n",$ts_ing);
            }
            $clase_sexo=($empleado[$i]['c_sexo']=="M")?"aniv-m":"aniv-f";
            ?>
              <div class="aniv-card <?php echo $clase_sexo; ?>" data-nombre="<?php echo htmlspecialchars($empleado[$i]['c_nombre'], ENT_QUOTES); ?>" data-correo="<?php echo htmlspecialchars($empleado[$i]['c_correo'], ENT_QUOTES); ?>" data-ingreso="<?php echo $ingreso_iso; ?>" data-mes="<?php echo $ingreso_mes; ?>">
                <div class="aniv-card-info">
                  <div class="aniv-avatar">
                    <?php
                      $pri=new Principio;
                      $foto=$pri->foto_empleado((int)$empleado[$i]['c_id_empleado']);
                      if($foto==""){
                        if($empleado[$i]['c_sexo']=="M"){
                          echo "<i class='fa fa-male color_hombre'></i>";
                        }else{
                            echo "<i class='fa fa-female color_mujer'></i>";
                        }
                      }
                      else
                      {
                        $image_result=Helper::verificar_existencia_imagen($foto);
                        if($image_result[1]==true)
                        {
                          ?>
                          <img src="<?php echo $foto; ?>" alt=".foto empleado." class="img-rounded">
                          <?php
                        }
                        else{
                          if($empleado[$i]['c_sexo']=="M"){
                            echo "<i class='fa fa-male color_hombre'></i>";
                          }else{
                              echo "<i class='fa fa-female color_mujer'></i>";
                          }
                        }
                      }
                    ?>
                  </div>
                  <div>
                    <span class="aniv-nombre"><?php echo $empleado[$i]['c_nombre']; ?></span>
                    <?php
                      $anos=Helper::diferencia_fechas(date("Y-m-d"),$empleado[$i]['c_fecha_ingreso']);
                      $residuo_ano=$anos%365;
                      $anos_aniversario=$anos/365;

                      $meses_aniversario=$residuo_ano/30;
                      $dias=$residuo_ano%30;

                      if($dias>=1){$dias=$dias." Días";}
                      else{$dias="";}

                      if($anos_aniversario<1)
                      {
                          $anos_aniversario="";

                          if($residuo_ano<1){$meses_aniversario="";}
                          else{$meses_aniversario=floor($meses_aniversario)." Meses";}
                      }
                      else
                      {
                        $anos_aniversario=floor($anos_aniversario)." Años ";

                        if($residuo_ano<1){$meses_aniversario="";}
                        else{$meses_aniversario=floor($meses_aniversario)." Meses";;}
                      }
                      $antiguedad=trim(preg_replace('/\s+/',' ',"{$anos_aniversario} {$meses_aniversario} {$dias}"));
                    ?>
                    <div class="aniv-meta">
                      <span class="aniv-ingreso">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        Ingreso: <?php echo $ingreso_txt; ?>
                      </span>
                      <?php if($antiguedad!=""){ ?>
                      <span class="aniv-punto">&bull;</span>
                      <span class="aniv-chip"><?php echo $antiguedad; ?></span>
                      <?php } ?>
                    </div>
                  </div>
                </div>
                <a class="aniv-mail" href="mailto:<?php echo $empleado[$i]['c_correo']; ?>?Subject=Feliz Cumpleaños" data-toggle="tooltip" data-placement="top" title='Enviar Felicitación'>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                </a>
              </div>
            <?php
          }
			  ?>
            </div>

            <div class="aniv-vacio" id="aniv-vacio" hidden>No se encontraron colaboradores con los filtros seleccionados</div>

            <section class="aniv-pie">
              <div class="aniv-pie-txt" id="aniv-mostrando">Mostrando <strong>0</strong> a <strong>0</strong> de <strong><?php echo $tam_empleados; ?></strong> colaboradores registrados</div>
              <div class="aniv-paginas" id="aniv-paginas"></div>
            </section>

          </div>

				<!--******************************************************************************************** -->
				<?php
					require_once('gadgets.php');
				?>



	  <?php require_once "./App/scripts.php";  ?>	
		<?php	require_once 'gadget_scripts.php'; ?>

		<script>
		(function () {
			var grid = document.getElementById('aniv-grid');
			if (!grid) { return; }

			var tarjetas = [].slice.call(grid.querySelectorAll('.aniv-card'));
			var orden = tarjetas.slice();
			var visibles = tarjetas.slice();
			var campoBuscar = document.getElementById('aniv-buscar');
			var selMes = document.getElementById('aniv-mes');
			var selOrden = document.getElementById('aniv-orden');
			var btnTarjetas = document.getElementById('aniv-ver-tarjetas');
			var btnLista = document.getElementById('aniv-ver-lista');
			var btnExcel = document.getElementById('aniv-excel');
			var contPaginas = document.getElementById('aniv-paginas');
			var txtPagina = document.getElementById('aniv-pagina-txt');
			var txtMostrando = document.getElementById('aniv-mostrando');
			var vacio = document.getElementById('aniv-vacio');
			var porPagina = 12;
			var pagina = 1;

			var icoIzq = '<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>';
			var icoDer = '<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>';

			function normalizar(t) {
				return String(t || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
			}

			function coincide(t) {
				var q = normalizar(campoBuscar.value.trim());
				var mes = selMes.value;
				if (mes !== '' && t.getAttribute('data-mes') !== mes) { return false; }
				if (q === '') { return true; }
				return normalizar(t.getAttribute('data-nombre')).indexOf(q) !== -1 ||
					normalizar(t.getAttribute('data-correo')).indexOf(q) !== -1;
			}

			function numeros(actual, total) {
				var r = [], i;
				for (i = 1; i <= total; i++) {
					if (i === 1 || i === total || Math.abs(i - actual) <= 1) { r.push(i); }
					else if (r[r.length - 1] !== '...') { r.push('...'); }
				}
				return r;
			}

			function dibujarPaginas(total) {
				var html = '', n = numeros(pagina, total), i;
				html += '<button type="button" class="aniv-nav" data-p="' + (pagina - 1) + '"' + (pagina === 1 ? ' disabled' : '') + '>' + icoIzq + ' Anterior</button>';
				for (i = 0; i < n.length; i++) {
					if (n[i] === '...') { html += '<span class="aniv-puntos">...</span>'; }
					else { html += '<button type="button" data-p="' + n[i] + '"' + (n[i] === pagina ? ' class="aniv-actual"' : '') + '>' + n[i] + '</button>'; }
				}
				html += '<button type="button" class="aniv-nav" data-p="' + (pagina + 1) + '"' + (pagina === total ? ' disabled' : '') + '>Siguiente ' + icoDer + '</button>';
				contPaginas.innerHTML = html;
			}

			function aplicar() {
				var total, paginas, ini, fin, i;
				visibles = orden.filter(coincide);
				total = visibles.length;
				paginas = Math.max(1, Math.ceil(total / porPagina));
				if (pagina > paginas) { pagina = paginas; }
				ini = (pagina - 1) * porPagina;
				fin = Math.min(ini + porPagina, total);

				for (i = 0; i < tarjetas.length; i++) { tarjetas[i].hidden = true; }
				for (i = ini; i < fin; i++) { visibles[i].hidden = false; }

				vacio.hidden = total !== 0;
				txtPagina.textContent = 'Página ' + pagina + ' de ' + paginas;
				txtMostrando.innerHTML = 'Mostrando <strong>' + (total ? ini + 1 : 0) + '</strong> a <strong>' + fin + '</strong> de <strong>' + total + '</strong> colaboradores registrados';
				dibujarPaginas(paginas);
			}

			function ordenar() {
				var criterio = selOrden.value;
				orden.sort(function (a, b) {
					var fa = a.getAttribute('data-ingreso') || '';
					var fb = b.getAttribute('data-ingreso') || '';
					if (criterio === 'nombre') {
						return a.getAttribute('data-nombre').localeCompare(b.getAttribute('data-nombre'), 'es');
					}
					if (criterio === 'antiguedad') { return fa < fb ? -1 : (fa > fb ? 1 : 0); }
					return fa < fb ? 1 : (fa > fb ? -1 : 0);
				});
				orden.forEach(function (t) { grid.appendChild(t); });
			}

			function vista(lista) {
				grid.classList.toggle('aniv-lista', lista);
				btnLista.classList.toggle('aniv-activo', lista);
				btnTarjetas.classList.toggle('aniv-activo', !lista);
			}

			function descargar() {
				var filas = [['Colaborador', 'Correo', 'Fecha de ingreso', 'Antigüedad']];
				visibles.forEach(function (t) {
					var chip = t.querySelector('.aniv-chip');
					filas.push([
						t.querySelector('.aniv-nombre').textContent,
						t.getAttribute('data-correo'),
						t.getAttribute('data-ingreso'),
						chip ? chip.textContent : ''
					]);
				});
				var csv = filas.map(function (f) {
					return f.map(function (c) { return '"' + String(c).replace(/"/g, '""') + '"'; }).join(',');
				}).join('\r\n');
				var blob = new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8;' });
				var enlace = document.createElement('a');
				enlace.href = URL.createObjectURL(blob);
				enlace.download = 'aniversarios_' + new Date().toISOString().slice(0, 10) + '.csv';
				document.body.appendChild(enlace);
				enlace.click();
				document.body.removeChild(enlace);
				setTimeout(function () { URL.revokeObjectURL(enlace.href); }, 1000);
			}

			campoBuscar.addEventListener('input', function () { pagina = 1; aplicar(); });
			selMes.addEventListener('change', function () { pagina = 1; aplicar(); });
			selOrden.addEventListener('change', function () { ordenar(); pagina = 1; aplicar(); });
			btnTarjetas.addEventListener('click', function () { vista(false); });
			btnLista.addEventListener('click', function () { vista(true); });
			btnExcel.addEventListener('click', descargar);
			contPaginas.addEventListener('click', function (e) {
				var b = e.target.closest('button');
				if (!b || b.disabled) { return; }
				pagina = parseInt(b.getAttribute('data-p'), 10);
				aplicar();
				window.scrollTo(0, 0);
			});

			aplicar();
		})();
		</script>

	</body>
</html>
