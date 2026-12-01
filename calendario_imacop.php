<?php

  require_once "./App/Configuracion/config.php";
  require_once 'Core/Otros/class_calendario_imacop.php';
  require_once 'Core/Principal.inc.php';

  Conectar::seguridad();
	$sala=new Calendario;
	$oficinas=$sala->obtener_oficinas_permitidas($_SESSION['rol']);
  $lista_oficinas=explode(",",$oficinas);	//crear array
	$tam_oficinas=sizeof($lista_oficinas);


	if(isset($_GET['month']))
	{
		if($_GET['month']>12){
			$_GET['month']=1;
			$_GET['year']=$_GET['year']+1;
		}
		if($_GET['month']<1){
			$_GET['month']=12;
			$_GET['year']=$_GET['year']-1;
		}
	}


	$month=$_GET['month']??date("n");
	$year=$_GET['year']??date("Y");
	$diaActual=date("j");


	$diaSemana=Helper::dia_semana($month,$year);
	$ultimoDiaMes=Helper::obtener_ultimo_dia_mes($month,$year);
	$meses=array(1=>"Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio",
	"Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");
  $cal=new Calendario;
  $fechas_plan_comercial=$cal->consultar_fechas_eventos_plan_comercial($year,$month);
  $num_fechas_pc=count($fechas_plan_comercial);

  $anio_n=(int)$year;
  $mes_ini=(int)$month;
  if($mes_ini<1 || $mes_ini>12){ $mes_ini=(int)date("n"); }
  $hoy_ymd=date("Y-m-d");
  $meses_cortos=array(1=>"Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic");

  $eventos_anio=array();
  for($m=1;$m<=12;$m++)
  {
    if($m==(int)$month){ $eventos_m=$fechas_plan_comercial; }
    else{ $eventos_m=$cal->consultar_fechas_eventos_plan_comercial($year,$m); }
    $eventos_anio[$m]=is_array($eventos_m) ? $eventos_m : array();
  }

  $temas=array(
    1=>array('t-ene','Año nuevo, nuevas metas',array('copo','pino','copo','pino','copo','estrella','copo','estrella'),'','copo'),
    2=>array('t-feb','Mes del amor y la amistad',array('corazon','flor','corazon','flor','corazon','corazon','corazon','corazon'),'','corazon'),
    3=>array('t-mar','Llega la primavera',array('flor','hoja','flor','hoja','flor','hoja','flor','flor'),'','flor'),
    4=>array('t-abr','Lluvias y flores',array('sombrilla','gota','flor','gota','sombrilla','gota','flor','gota'),'','gota'),
    5=>array('t-may','Flores para mamá',array('flor','flor','corazon','flor','flor','hoja','flor','corazon'),'','flor'),
    6=>array('t-jun','Comienza el verano',array('sol','ola','sol','ola','estrella','ola','sol','estrella'),'','estrella'),
    7=>array('t-jul','Sol, playa y vacaciones',array('ola','sol','ola','sombrilla','ola','sol','ola','estrella'),'','gota'),
    8=>array('t-ago','Girasoles de fin de verano',array('flor8','hoja','flor8','sol','hoja','flor8','hoja','flor8'),'','hoja'),
    9=>array('t-sep','Mes patrio',array('campana','estrella','estrella','campana','estrella','estrella','estrella','estrella'),'banderin','confeti'),
    10=>array('t-oct','Otoño',array('calabaza','hoja','calabaza','hoja','hoja','calabaza','hoja','estrella'),'','hoja'),
    11=>array('t-nov','Flores de cempasúchil y recuerdos',array('flor8','vela','flor8','vela','flor8','hoja','flor8','vela'),'picado','flor8'),
    12=>array('t-dic','Navidad',array('pino','esfera','pino','estrella','esfera','copo','esfera','copo'),'luces','copo')
  );

  function cal_banda($tipo)
  {
    if($tipo==""){ return ""; }
    $s='<svg class="cal-banda" viewBox="0 0 1200 80" preserveAspectRatio="xMidYMin slice" aria-hidden="true">';
    $s.='<path d="M0 6 Q600 54 1200 6" fill="none" stroke="#9ca3af" stroke-width="2"/>';
    $n=0;
    for($x=10;$x<1180;$x+=48)
    {
      $t=($x+19)/1200;
      $y=round(6+96*$t*(1-$t),1);
      if($tipo=="banderin")
      {
        $col=array('#15803d','#ffffff','#dc2626');
        $c=$col[$n%3];
        $s.='<path d="M'.$x.' '.$y.'h38l-19 38z" fill="'.$c.'" stroke="rgba(0,0,0,.12)" stroke-width="1"/>';
      }
      elseif($tipo=="picado")
      {
        $col=array('#f97316','#7c3aed','#fbbf24','#ec4899');
        $c=$col[$n%4];
        $s.='<path d="M'.$x.' '.$y.'h36v26l-6 8-6-8-6 8-6-8-6 8-6-8z" fill="'.$c.'" opacity=".92"/><circle cx="'.($x+18).'" cy="'.($y+11).'" r="4" fill="rgba(255,255,255,.65)"/>';
      }
      elseif($tipo=="luces")
      {
        $col=array('#ef4444','#fbbf24','#22c55e','#60a5fa');
        $c=$col[$n%4];
        $s.='<rect x="'.($x+16).'" y="'.($y-2).'" width="6" height="7" fill="#374151"/><circle class="bulbo" style="animation-delay:'.(($n%5)*0.3).'s" cx="'.($x+19).'" cy="'.($y+14).'" r="8" fill="'.$c.'"/>';
      }
      $n++;
    }
    $s.='</svg>';
    return $s;
  }
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <?php require_once "./App/metas.php"; ?>
	<link rel="stylesheet" href="<?php echo dominio; ?>/css/calendario.css">
	<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<script>
		function detectar_modal(num)
		{
			if(num<=9){num="0"+num;}
			else{num=num;}
			$('#c_modal').val(num);//detectar modal seleccionado
		}
	</script>
  <style>
    .days li{ list-style-type: none; display: inline-block;  width: 13.6%;   text-align: center;   margin-bottom: 5px;   font-size: 12px;  border:1px solid #EEE;   min-height: 60px;   background: #fff;    }
     .texto_dia { font-size: 12px;  color: #000;  }
      .month { padding: 20px 25px; width: 100%;background: #51C5D1; text-align: center;    }
  </style>
  <style>
    body { background-color: #f6f8fc; }
    .cal { --fondo: #e8eefc; --papel: #fff; --tinta: #1e293b; --c1: #2563eb; --c2: #93c5fd; --c3: #fff; font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; max-width: 1280px; margin: 0 auto; padding: 18px 24px 36px; border-radius: 18px; background: var(--fondo); transition: background .7s; }
    .cal *, .cal *::before, .cal *::after { box-sizing: border-box; }
    .cal button { font-family: inherit; }
    .cal [hidden] { display: none !important; }
    .cal svg { display: block; }
    .cal .c1 { color: var(--c1); }
    .cal .c2 { color: var(--c2); }
    .cal .c3 { color: var(--c3); }

    .t-ene { --fondo: #dbeafe; --papel: #f8fbff; --tinta: #1e3a8a; --c1: #2563eb; --c2: #93c5fd; --c3: #ffffff; }
    .t-feb { --fondo: #ffe4e9; --papel: #fff8f9; --tinta: #9f1239; --c1: #e11d48; --c2: #fb7185; --c3: #fecdd3; }
    .t-mar { --fondo: #dcfce7; --papel: #f7fff9; --tinta: #14532d; --c1: #16a34a; --c2: #f472b6; --c3: #fde047; }
    .t-abr { --fondo: #e0f2fe; --papel: #f5fbff; --tinta: #0c4a6e; --c1: #0284c7; --c2: #a78bfa; --c3: #fde68a; }
    .t-may { --fondo: #fde8f1; --papel: #fffaf6; --tinta: #831843; --c1: #db2777; --c2: #f59e0b; --c3: #f9a8d4; }
    .t-jun { --fondo: #fef3c7; --papel: #fffdf2; --tinta: #78350f; --c1: #d97706; --c2: #06b6d4; --c3: #fde68a; }
    .t-jul { --fondo: #cffafe; --papel: #f4fdff; --tinta: #164e63; --c1: #0891b2; --c2: #f97316; --c3: #a5f3fc; }
    .t-ago { --fondo: #fef9c3; --papel: #fffcee; --tinta: #713f12; --c1: #b45309; --c2: #65a30d; --c3: #7c2d12; }
    .t-sep { --fondo: #dcfce7; --papel: #fffdf7; --tinta: #14532d; --c1: #15803d; --c2: #dc2626; --c3: #d4a017; }
    .t-oct { --fondo: #ffedd5; --papel: #fff9f2; --tinta: #7c2d12; --c1: #c2410c; --c2: #b45309; --c3: #fbbf24; }
    .t-nov { --fondo: #ede9fe; --papel: #faf7ff; --tinta: #4c1d95; --c1: #6d28d9; --c2: #f97316; --c3: #fbbf24; }
    .t-dic { --fondo: #fee2e2; --papel: #fffafa; --tinta: #7f1d1d; --c1: #b91c1c; --c2: #15803d; --c3: #fbbf24; }

    .cal-barra { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; margin-bottom: 14px; }
    .cal-titulo { font-family: 'Fredoka', sans-serif; font-size: 30px; font-weight: 600; color: var(--tinta); margin: 0; line-height: 1.1; }
    .cal-sub { font-size: 13px; font-weight: 500; color: #475569; margin: 3px 0 0; }
    .cal-ctrl { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .cal-btn { height: 38px; min-width: 38px; padding: 0 14px; border: 0; border-radius: 10px; background: #fff; color: var(--tinta); font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 3px rgba(15, 23, 42, .12); transition: transform .15s, background .15s, color .15s; }
    .cal-btn:hover { background: var(--c1); color: #fff; transform: translateY(-1px); }
    .cal-etiqueta { min-width: 170px; text-align: center; font-family: 'Fredoka', sans-serif; font-size: 20px; font-weight: 600; color: var(--tinta); }

    .cal-chips { display: flex; gap: 6px; overflow-x: auto; padding: 2px 2px 10px; margin-bottom: 6px; }
    .cal-chip { flex-shrink: 0; border: 0; border-radius: 999px; padding: 6px 14px; background: rgba(255, 255, 255, .7); color: var(--tinta); font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: background .15s, color .15s; }
    .cal-chip:hover { background: #fff; }
    .cal-chip.activo { background: var(--c1); color: #fff; }
    .cal-chip b { font-size: 10px; background: var(--c1); color: #fff; border-radius: 999px; padding: 1px 6px; }
    .cal-chip.activo b { background: #fff; color: var(--c1); }

    .cal-libro { position: relative; perspective: 2600px; height: clamp(560px, calc(100vh - 260px), 800px); }
    .cal-hoja { position: absolute; top: 0; right: 0; bottom: 0; left: 0; transform-origin: left center; transform-style: preserve-3d; transition: transform .9s cubic-bezier(.65, .05, .3, 1), visibility 0s 0s; visibility: visible; will-change: transform; }
    .cal-hoja.volteada { transform: rotateY(-180deg); visibility: hidden; transition: transform .9s cubic-bezier(.65, .05, .3, 1), visibility 0s .9s; }
    .cal-cara, .cal-reverso { position: absolute; top: 0; right: 0; bottom: 0; left: 0; border-radius: 6px 16px 16px 6px; backface-visibility: hidden; -webkit-backface-visibility: hidden; }
    .cal-reverso { background: var(--papel); transform: rotateY(180deg); box-shadow: inset -12px 0 24px rgba(0, 0, 0, .08); }
    .cal-cara { background: var(--papel); overflow: hidden; display: flex; flex-direction: column; padding: 20px 26px 24px 44px; box-shadow: 0 14px 34px rgba(15, 23, 42, .2); }
    .cal-cara::before { content: ""; position: absolute; top: 8px; right: 8px; bottom: 8px; left: 30px; border: 2px dashed var(--c2); border-radius: 10px; opacity: .5; pointer-events: none; }
    .cal-lomo { position: absolute; top: 0; bottom: 0; left: 0; width: 24px; z-index: 6; background: radial-gradient(circle at 12px 50%, rgba(0, 0, 0, .35) 3.5px, transparent 4.5px) 0 0 / 24px 30px repeat-y, linear-gradient(90deg, rgba(0, 0, 0, .22), rgba(0, 0, 0, 0)); }

    .cal-deco { position: absolute; z-index: 1; pointer-events: none; opacity: .95; }
    .d1 { top: -18px; left: 20px; width: 98px; transform: rotate(-12deg); }
    .d2 { top: -14px; right: -12px; width: 86px; transform: rotate(14deg); }
    .d3 { bottom: -22px; left: 16px; width: 112px; transform: rotate(8deg); }
    .d4 { bottom: -18px; right: -14px; width: 106px; transform: rotate(-10deg); }
    .d5 { top: 22px; right: 120px; width: 38px; transform: rotate(18deg); }
    .d6 { top: 58px; right: 188px; width: 30px; transform: rotate(-20deg); }
    .d7 { top: 70px; right: 64px; width: 28px; transform: rotate(10deg); }
    .d8 { top: 18px; right: 250px; width: 26px; transform: rotate(-8deg); }

    .cal-banda { position: absolute; top: 0; left: 24px; right: 0; width: calc(100% - 24px); height: 76px; z-index: 4; pointer-events: none; }
    .cal-banda .bulbo { animation: cal-brillo 1.6s ease-in-out infinite; }
    @keyframes cal-brillo { 0%, 100% { opacity: 1; } 50% { opacity: .45; } }

    .cal-cab { position: relative; z-index: 3; display: flex; align-items: flex-end; gap: 16px; margin-bottom: 12px; }
    .cal-cab.con-banda { padding-top: 54px; }
    .cal-mes { font-family: 'Fredoka', sans-serif; font-size: clamp(34px, 5vw, 62px); font-weight: 700; color: var(--c1); line-height: 1; }
    .cal-anio { font-family: 'Fredoka', sans-serif; font-size: clamp(22px, 3vw, 36px); font-weight: 500; color: var(--c2); line-height: 1; padding-bottom: 4px; }
    .cal-lema { font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--tinta); opacity: .75; padding-bottom: 8px; }

    .cal-semana { position: relative; z-index: 3; display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 6px; margin-bottom: 6px; }
    .cal-semana span { text-align: center; font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: #fff; background: var(--c1); border-radius: 8px; padding: 6px 0; }
    .cal-semana span:nth-child(n+6) { background: var(--c2); }
    .cal-dias { position: relative; z-index: 3; flex: 1; min-height: 0; display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 6px; }

    .cal-dia { position: relative; min-height: 0; overflow: hidden; padding: 6px 7px; border-radius: 10px; background: rgba(255, 255, 255, .78); border: 1px solid rgba(15, 23, 42, .07); text-align: left; }
    .cal-dia.cal-fin { background: rgba(255, 255, 255, .5); }
    .cal-dia.cal-vacio { background: transparent; border-color: transparent; }
    .cal-num { font-family: 'Fredoka', sans-serif; font-size: 15px; font-weight: 600; color: var(--tinta); display: inline-flex; align-items: center; justify-content: center; min-width: 24px; height: 24px; border-radius: 999px; }
    .cal-hoy .cal-num { background: var(--c1); color: #fff; }
    .cal-hoy { border-color: var(--c1); }
    .cal-con { cursor: pointer; border-color: var(--c1); background: #fff; transition: transform .15s, box-shadow .15s; }
    .cal-con:hover, .cal-con:focus { transform: translateY(-2px); box-shadow: 0 8px 16px rgba(15, 23, 42, .16); outline: none; }
    .cal-evs { list-style: none; margin: 4px 0 0; padding: 0; }
    .cal-evs li { font-size: 10.5px; font-weight: 600; line-height: 1.3; color: #fff; background: var(--c1); border-radius: 6px; padding: 2px 6px; margin-top: 3px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cal-evs li:nth-child(n+3) { display: none; }
    .cal-mas { display: block; margin-top: 3px; font-size: 10px; font-weight: 800; color: var(--c1); }
    .cal-n { display: none; position: absolute; top: 6px; right: 6px; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 999px; background: var(--c1); color: #fff; font-size: 11px; font-weight: 800; align-items: center; justify-content: center; }

    .cal-part-capa { position: absolute; top: 0; right: 0; bottom: 0; left: 0; overflow: hidden; pointer-events: none; z-index: 400; border-radius: 16px; }
    .cal-part { position: absolute; top: -30px; opacity: .85; animation: cal-caer linear infinite; }
    .cal-part svg { width: 100%; height: auto; }
    @keyframes cal-caer { 0% { transform: translate3d(0, -30px, 0) rotate(0deg); opacity: 0; } 8% { opacity: .85; } 50% { transform: translate3d(26px, 45vh, 0) rotate(160deg); } 100% { transform: translate3d(-16px, 96vh, 0) rotate(340deg); opacity: .2; } }

    .cal-detalle { position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 5000; display: flex; align-items: center; justify-content: center; padding: 16px; }
    .cal-detalle[hidden] { display: none !important; }
    .cal-detalle-fondo { position: absolute; top: 0; right: 0; bottom: 0; left: 0; background: rgba(15, 23, 42, .55); }
    .cal-detalle-caja { position: relative; width: 100%; max-width: 480px; max-height: 80vh; overflow-y: auto; background: var(--papel); border-radius: 16px; padding: 26px; box-shadow: 0 24px 60px rgba(0, 0, 0, .35); border-top: 8px solid var(--c1); animation: cal-entra .25s ease; }
    @keyframes cal-entra { from { transform: translateY(14px) scale(.97); opacity: 0; } to { transform: none; opacity: 1; } }
    .cal-detalle-cerrar { position: absolute; top: 10px; right: 12px; width: 34px; height: 34px; border: 0; border-radius: 50%; background: rgba(15, 23, 42, .07); font-size: 20px; line-height: 1; color: var(--tinta); cursor: pointer; }
    .cal-detalle-cerrar:hover { background: var(--c1); color: #fff; }
    .cal-d-fecha { font-family: 'Fredoka', sans-serif; font-size: 22px; font-weight: 600; color: var(--c1); margin: 0 30px 14px 0; }
    .cal-d-lista { list-style: none; margin: 0; padding: 0; }
    .cal-d-lista li { background: #fff; border: 1px solid rgba(15, 23, 42, .08); border-left: 5px solid var(--c1); border-radius: 10px; padding: 12px 14px; margin-bottom: 8px; font-size: 14px; font-weight: 600; color: var(--tinta); line-height: 1.5; }

    .cal-ayuda { text-align: center; font-size: 12px; font-weight: 600; color: var(--tinta); opacity: .7; margin: 12px 0 0; }

    @media (max-width: 767px) {
      .cal { padding: 12px 10px 24px; border-radius: 12px; }
      .cal-titulo { font-size: 24px; }
      .cal-etiqueta { min-width: 130px; font-size: 17px; }
      .cal-libro { height: 560px; }
      .cal-cara { padding: 14px 10px 14px 30px; }
      .cal-cara::before { left: 22px; }
      .cal-lomo { width: 18px; }
      .cal-lema, .d5, .d6, .d7, .d8 { display: none; }
      .cal-semana span { font-size: 9px; letter-spacing: 0; }
      .cal-dia { padding: 4px; }
      .cal-num { font-size: 12px; min-width: 20px; height: 20px; }
      .cal-evs, .cal-mas { display: none; }
      .cal-n { display: inline-flex; top: auto; bottom: 4px; right: 4px; }
    }
    @media (prefers-reduced-motion: reduce) {
      .cal-hoja, .cal-hoja.volteada { transition-duration: .01s; }
      .cal-part-capa { display: none; }
      .cal-banda .bulbo { animation: none; }
    }
  </style>
</head>
<body>
		<?php	require_once("App/Elementos/nav-principal.php"); 	?>
		<br/>
		<br/>
		<br/>

		<!-- Page Content -->
    <div class="container-fluid">
			<form method='post'>

        <svg width="0" height="0" style="position:absolute" aria-hidden="true">
          <defs>
            <symbol id="s-copo" viewBox="0 0 100 100"><g fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round"><path d="M50 8v84M14 29l72 42M14 71l72-42"/><path d="M40 16l10 8 10-8M40 84l10-8 10 8M17 40l13 3-3 13M83 60l-13-3 3-13M17 60l13-3-3-13M83 40l-13 3 3 13"/></g></symbol>
            <symbol id="s-pino" viewBox="0 0 100 100"><path d="M50 6 72 38H60l18 26H62l20 24H18l20-24H22l18-26H28z" fill="currentColor"/><rect x="44" y="88" width="12" height="10" fill="#8a5a2b"/></symbol>
            <symbol id="s-corazon" viewBox="0 0 100 100"><path d="M50 90C10 60 6 32 28 22c12-4 20 4 22 10 2-6 10-14 22-10 22 10 18 38-22 68Z" fill="currentColor"/></symbol>
            <symbol id="s-flor" viewBox="0 0 100 100"><g fill="currentColor"><circle cx="50" cy="24" r="17"/><circle cx="76" cy="43" r="17"/><circle cx="66" cy="74" r="17"/><circle cx="34" cy="74" r="17"/><circle cx="24" cy="43" r="17"/></g><circle cx="50" cy="52" r="12" style="fill:var(--c3)"/></symbol>
            <symbol id="s-flor8" viewBox="0 0 100 100"><g fill="currentColor"><ellipse cx="50" cy="20" rx="9" ry="18"/><ellipse cx="50" cy="20" rx="9" ry="18" transform="rotate(45 50 50)"/><ellipse cx="50" cy="20" rx="9" ry="18" transform="rotate(90 50 50)"/><ellipse cx="50" cy="20" rx="9" ry="18" transform="rotate(135 50 50)"/><ellipse cx="50" cy="20" rx="9" ry="18" transform="rotate(180 50 50)"/><ellipse cx="50" cy="20" rx="9" ry="18" transform="rotate(225 50 50)"/><ellipse cx="50" cy="20" rx="9" ry="18" transform="rotate(270 50 50)"/><ellipse cx="50" cy="20" rx="9" ry="18" transform="rotate(315 50 50)"/></g><circle cx="50" cy="50" r="14" style="fill:var(--c3)"/></symbol>
            <symbol id="s-hoja" viewBox="0 0 100 100"><path d="M50 6C86 30 90 68 50 94 10 68 14 30 50 6Z" fill="currentColor"/><path d="M50 22v66" stroke="rgba(255,255,255,.55)" stroke-width="4" stroke-linecap="round"/></symbol>
            <symbol id="s-calabaza" viewBox="0 0 100 100"><g fill="currentColor"><ellipse cx="30" cy="58" rx="24" ry="30"/><ellipse cx="70" cy="58" rx="24" ry="30"/><ellipse cx="50" cy="58" rx="22" ry="33"/></g><path d="M50 26c0-8 2-14 8-18" stroke="#4d7c0f" stroke-width="7" fill="none" stroke-linecap="round"/><g stroke="rgba(0,0,0,.18)" stroke-width="3" fill="none"><path d="M50 28v60M36 32c-6 14-6 40 0 54M64 32c6 14 6 40 0 54"/></g></symbol>
            <symbol id="s-estrella" viewBox="0 0 100 100"><polygon points="50,6 61,36 94,38 69,59 77,90 50,73 23,90 31,59 6,38 39,36" fill="currentColor"/></symbol>
            <symbol id="s-esfera" viewBox="0 0 100 100"><rect x="42" y="4" width="16" height="12" rx="3" style="fill:var(--c3)"/><circle cx="50" cy="58" r="36" fill="currentColor"/><path d="M26 50c4-14 16-22 30-22" stroke="rgba(255,255,255,.5)" stroke-width="6" fill="none" stroke-linecap="round"/></symbol>
            <symbol id="s-sol" viewBox="0 0 100 100"><circle cx="50" cy="50" r="20" fill="currentColor"/><g stroke="currentColor" stroke-width="7" stroke-linecap="round"><path d="M50 8v12M50 80v12M8 50h12M80 50h12M20 20l9 9M71 71l9 9M80 20l-9 9M29 71l-9 9"/></g></symbol>
            <symbol id="s-gota" viewBox="0 0 100 100"><path d="M50 6C70 34 82 50 82 66a32 32 0 0 1-64 0C18 50 30 34 50 6Z" fill="currentColor"/></symbol>
            <symbol id="s-campana" viewBox="0 0 100 100"><path d="M50 10c24 0 32 22 32 42 0 14 8 22 12 28H6c4-6 12-14 12-28 0-20 8-42 32-42Z" fill="currentColor"/><circle cx="50" cy="90" r="9" fill="currentColor"/><circle cx="50" cy="8" r="6" fill="currentColor"/><path d="M30 52c0-14 6-28 18-32" stroke="rgba(255,255,255,.5)" stroke-width="5" fill="none" stroke-linecap="round"/></symbol>
            <symbol id="s-vela" viewBox="0 0 100 100"><rect x="34" y="42" width="32" height="52" rx="4" fill="currentColor"/><path d="M50 8c10 12 14 18 14 26a14 14 0 0 1-28 0c0-8 4-14 14-26Z" style="fill:var(--c3)"/></symbol>
            <symbol id="s-sombrilla" viewBox="0 0 100 100"><path d="M8 50a42 42 0 0 1 84 0c-6-6-14-6-21 0-7-6-14-6-21 0-7-6-14-6-21 0-7-6-15-6-21 0Z" fill="currentColor"/><path d="M50 50v38a8 8 0 0 1-16 0" stroke="currentColor" stroke-width="6" fill="none" stroke-linecap="round"/></symbol>
            <symbol id="s-ola" viewBox="0 0 100 100"><path d="M0 60c12-16 24-16 36 0s24 16 36 0 20-12 28-4v34H0Z" fill="currentColor"/></symbol>
            <symbol id="s-confeti" viewBox="0 0 100 100"><rect x="30" y="10" width="40" height="80" rx="6" fill="currentColor"/></symbol>
          </defs>
        </svg>

        <div class="cal t-<?php echo substr($temas[$mes_ini][0],2); ?>" id="cal" data-anio="<?php echo $anio_n; ?>" data-mes="<?php echo $mes_ini; ?>">

          <div class="cal-barra">
            <div>
              <h1 class="cal-titulo">Calendario Imacop</h1>
              <p class="cal-sub">Eventos del plan comercial, mes por mes.</p>
            </div>
            <div class="cal-ctrl">
              <button type="button" class="cal-btn" id="cal-anio-ant" title="Año anterior">&#171; <?php echo $anio_n-1; ?></button>
              <button type="button" class="cal-btn" id="cal-ant" title="Mes anterior">&#10094;</button>
              <span class="cal-etiqueta" id="cal-etiqueta"><?php echo $meses[$mes_ini]." ".$anio_n; ?></span>
              <button type="button" class="cal-btn" id="cal-sig" title="Mes siguiente">&#10095;</button>
              <button type="button" class="cal-btn" id="cal-anio-sig" title="Año siguiente"><?php echo $anio_n+1; ?> &#187;</button>
              <button type="button" class="cal-btn" id="cal-hoy">Hoy</button>
            </div>
          </div>

          <div class="cal-chips" id="cal-chips">
            <?php for($m=1;$m<=12;$m++){ ?>
              <button type="button" class="cal-chip <?php if($m==$mes_ini){ echo "activo"; } ?>" data-i="<?php echo $m-1; ?>"><?php echo $meses_cortos[$m]; ?><?php if(count($eventos_anio[$m])>0){ ?> <b><?php echo count($eventos_anio[$m]); ?></b><?php } ?></button>
            <?php } ?>
          </div>

          <div class="cal-libro" id="cal-libro">
            <?php
            for($m=1;$m<=12;$m++)
            {
              $tema=$temas[$m];
              $eventos_mes=$eventos_anio[$m];
              $ds=(int)Helper::dia_semana($m,$year);
              $ud=(int)Helper::obtener_ultimo_dia_mes($m,$year);
              $last_cell=$ds+$ud;
              $filas=(int)ceil(($last_cell-1)/7);
              $banda=cal_banda($tema[3]);
              ?>
              <div class="cal-hoja <?php echo $tema[0]; ?> <?php if($m<$mes_ini){ echo "volteada"; } ?>" data-mes="<?php echo $m; ?>" style="z-index:<?php echo ($m<$mes_ini) ? $m : 50-$m; ?>">
                <div class="cal-reverso"></div>
                <div class="cal-cara">
                  <?php echo $banda; ?>
                  <?php for($d=1;$d<=8;$d++){ ?>
                    <svg class="cal-deco d<?php echo $d; ?> c<?php echo (($d-1)%3)+1; ?>" viewBox="0 0 100 100" aria-hidden="true"><use href="#s-<?php echo $tema[2][$d-1]; ?>"/></svg>
                  <?php } ?>

                  <div class="cal-cab <?php if($banda!=""){ echo "con-banda"; } ?>">
                    <div class="cal-mes"><?php echo $meses[$m]; ?></div>
                    <div class="cal-anio"><?php echo $anio_n; ?></div>
                    <div class="cal-lema"><?php echo $tema[1]; ?></div>
                  </div>

                  <div class="cal-semana">
                    <span>Lun</span><span>Mar</span><span>Mié</span><span>Jue</span><span>Vie</span><span>Sáb</span><span>Dom</span>
                  </div>

                  <div class="cal-dias" style="grid-template-rows:repeat(<?php echo $filas; ?>,minmax(0,1fr))">
                    <?php
                    for($i=1;$i<=$filas*7;$i++)
                    {
                      if($i==$ds)
                      {
                        $day=1;
                      }
                      if($i<$ds || $i>=$last_cell)
                      {
                        ?>
                        <div class="cal-dia cal-vacio"></div>
                        <?php
                      }
                      else
                      {
                        $dia="";
                        if($day<=9){$dia="0".$day;}
                        else{$dia=$day;}
                        $mes="";
                        if($m<=9){$mes="0".$m;}
                        else{$mes=$m;}
                        $fecha_completa=$anio_n."-".$mes."-".$dia;

                        $key_encontrado=array_keys(array_column($eventos_mes, 'fecha'), $fecha_completa);
                        $num_coincidencias=count($key_encontrado);

                        $clases_dia="cal-dia";
                        if((($i-1)%7)>=5){ $clases_dia.=" cal-fin"; }
                        if($fecha_completa==$hoy_ymd){ $clases_dia.=" cal-hoy"; }

                        if($num_coincidencias>0)
                        {
                          ?>
                          <div class="<?php echo $clases_dia; ?> cal-con" role="button" tabindex="0" data-fecha="<?php echo $fecha_completa; ?>">
                            <span class="cal-num"><?php echo $day; ?></span>
                            <span class="cal-n"><?php echo $num_coincidencias; ?></span>
                            <ul class="cal-evs">
                              <?php for($k=0;$k<$num_coincidencias;$k++){ ?>
                                <li><?php echo htmlspecialchars($eventos_mes[$key_encontrado[$k]]['descripcion'], ENT_QUOTES); ?></li>
                              <?php } ?>
                            </ul>
                            <?php if($num_coincidencias>2){ ?><span class="cal-mas">+<?php echo $num_coincidencias-2; ?> más</span><?php } ?>
                          </div>
                          <?php
                        }
                        else
                        {
                          ?>
                          <div class="<?php echo $clases_dia; ?>"><span class="cal-num"><?php echo $day; ?></span></div>
                          <?php
                        }
                        $day++;
                      }
                    }#for
                    ?>
                  </div>
                </div>
                <div class="cal-lomo"></div>
              </div>
              <?php
            }
            ?>
            <div class="cal-part-capa" id="cal-part"></div>
          </div>

          <p class="cal-ayuda">Pasa de mes con las flechas, el teclado o deslizando. Toca un día marcado para ver sus eventos.</p>
        </div>

        <div class="cal-detalle" id="cal-detalle" hidden>
          <div class="cal-detalle-fondo" id="cal-detalle-fondo"></div>
          <div class="cal-detalle-caja cal t-<?php echo substr($temas[$mes_ini][0],2); ?>" id="cal-detalle-caja">
            <button type="button" class="cal-detalle-cerrar" id="cal-detalle-cerrar">&times;</button>
            <h3 class="cal-d-fecha" id="cal-d-fecha"></h3>
            <ul class="cal-d-lista" id="cal-d-lista"></ul>
          </div>
        </div>


				<!--******************************************************************************************** -->
				<?php	require_once('gadgets.php');	?>

			</form>
    </div>
		<!-- /.container -->

		<?php
      require_once "./App/scripts.php";
  		require_once('gadget_scripts.php');
    ?>

    <script>
    (function () {
      var cal = document.getElementById('cal');
      var libro = document.getElementById('cal-libro');
      var hojas = [].slice.call(libro.querySelectorAll('.cal-hoja'));
      var chips = [].slice.call(document.querySelectorAll('#cal-chips .cal-chip'));
      var etiqueta = document.getElementById('cal-etiqueta');
      var capa = document.getElementById('cal-part');
      var detalle = document.getElementById('cal-detalle');
      var cajaDetalle = document.getElementById('cal-detalle-caja');
      var meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
      var clases = <?php $lista_clases = array(); for($m=1;$m<=12;$m++){ $lista_clases[] = $temas[$m][0]; } echo json_encode($lista_clases); ?>;
      var simbolos = <?php $lista_sim = array(); for($m=1;$m<=12;$m++){ $lista_sim[] = $temas[$m][4]; } echo json_encode($lista_sim); ?>;
      var anio = parseInt(cal.getAttribute('data-anio'), 10);
      var actual = parseInt(cal.getAttribute('data-mes'), 10) - 1;
      var girando = false;
      var hoy = new Date();
      var sinMovimiento = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      function asentar() {
        hojas.forEach(function (h, i) {
          h.style.zIndex = i < actual ? i : 50 - i;
        });
      }

      function lluvia() {
        if (sinMovimiento) { return; }
        var s = simbolos[actual], html = '', i, w, k;
        for (i = 0; i < 16; i++) {
          w = 12 + Math.round(Math.random() * 14);
          k = (i % 3) + 1;
          html += '<span class="cal-part c' + k + '" style="left:' + Math.round(Math.random() * 96) + '%;width:' + w + 'px;animation-duration:' + (9 + Math.random() * 9).toFixed(1) + 's;animation-delay:-' + (Math.random() * 14).toFixed(1) + 's"><svg viewBox="0 0 100 100"><use href="#s-' + s + '"/></svg></span>';
        }
        capa.innerHTML = html;
      }

      function actualizar() {
        etiqueta.textContent = meses[actual] + ' ' + anio;
        chips.forEach(function (c, i) { c.classList.toggle('activo', i === actual); });
        cal.className = 'cal ' + clases[actual];
        cajaDetalle.className = 'cal-detalle-caja cal ' + clases[actual];
        if (window.history && history.replaceState) {
          history.replaceState(null, '', '?year=' + anio + '&month=' + (actual + 1));
        }
        lluvia();
      }

      function irA(anioNuevo, mes) {
        window.location.href = 'CalendarioImacop?year=' + anioNuevo + '&month=' + mes;
      }

      function ir(n) {
        if (n < 0) { irA(anio - 1, 12); return; }
        if (n > 11) { irA(anio + 1, 1); return; }
        if (n === actual || girando) { return; }
        var paso = n > actual ? 1 : -1, i = actual, hoja;
        actual = n;
        girando = true;
        cerrar();
        actualizar();
        (function siguiente() {
          if (paso > 0) {
            hoja = hojas[i];
            hoja.style.zIndex = 300 + i;
            hoja.classList.add('volteada');
            i++;
          } else {
            i--;
            hoja = hojas[i];
            hoja.style.zIndex = 400 - i;
            hoja.classList.remove('volteada');
          }
          if (i !== n) { setTimeout(siguiente, 170); }
          else { setTimeout(function () { girando = false; asentar(); }, sinMovimiento ? 50 : 950); }
        })();
      }

      function abrir(celda) {
        var f = celda.getAttribute('data-fecha').split('-');
        var lis = celda.querySelectorAll('.cal-evs li');
        var html = '', i;
        document.getElementById('cal-d-fecha').textContent = parseInt(f[2], 10) + ' de ' + meses[parseInt(f[1], 10) - 1] + ' de ' + f[0];
        for (i = 0; i < lis.length; i++) { html += '<li>' + lis[i].innerHTML + '</li>'; }
        document.getElementById('cal-d-lista').innerHTML = html;
        detalle.hidden = false;
      }

      function cerrar() { detalle.hidden = true; }

      document.getElementById('cal-ant').addEventListener('click', function () { ir(actual - 1); });
      document.getElementById('cal-sig').addEventListener('click', function () { ir(actual + 1); });
      document.getElementById('cal-anio-ant').addEventListener('click', function () { irA(anio - 1, actual + 1); });
      document.getElementById('cal-anio-sig').addEventListener('click', function () { irA(anio + 1, actual + 1); });
      document.getElementById('cal-hoy').addEventListener('click', function () {
        if (hoy.getFullYear() === anio) { ir(hoy.getMonth()); }
        else { irA(hoy.getFullYear(), hoy.getMonth() + 1); }
      });
      chips.forEach(function (c) {
        c.addEventListener('click', function () { ir(parseInt(c.getAttribute('data-i'), 10)); });
      });

      libro.addEventListener('click', function (e) {
        var celda = e.target.closest('.cal-con');
        if (celda) { abrir(celda); }
      });
      libro.addEventListener('keydown', function (e) {
        var celda = e.target.closest ? e.target.closest('.cal-con') : null;
        if (celda && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); abrir(celda); }
      });
      document.getElementById('cal-detalle-fondo').addEventListener('click', cerrar);
      document.getElementById('cal-detalle-cerrar').addEventListener('click', cerrar);
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { cerrar(); return; }
        if (!detalle.hidden) { return; }
        if (e.key === 'ArrowLeft') { ir(actual - 1); }
        if (e.key === 'ArrowRight') { ir(actual + 1); }
      });

      var x0 = null;
      libro.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
      libro.addEventListener('touchend', function (e) {
        if (x0 === null) { return; }
        var dx = e.changedTouches[0].clientX - x0;
        x0 = null;
        if (Math.abs(dx) > 60) { ir(dx < 0 ? actual + 1 : actual - 1); }
      }, { passive: true });

      asentar();
      lluvia();
    })();
    </script>

</body>

</html>