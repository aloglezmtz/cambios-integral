<?php
  require_once "./App/Configuracion/config.php";
  require_once 'Core/Otros/class_sala_juntas.php';
  require_once 'Core/Principal.inc.php';

	//$_SESSION['ses_oficina']

    Conectar::seguridad();
	/*$sala=new Sala;
	$oficinas=$sala->obtener_oficinas_permitidas((int)$_SESSION['rol'])??"";
	$lista_oficinas=explode(",",$oficinas);	//crear array	
	$oficinas_str = "'" . implode("','", $lista_oficinas) . "'";
	$ids_oficinas=$sala->obtener_ids_oficinas($oficinas_str)??array();*/

	$sala=new Sala;
	$oficina_siglas=$sala->getNombreOficina($_SESSION['ses_oficina']);

	//print_r($ids_oficinas);

	if(isset($_GET['month']))
	{
		//validar cambio de año
		if($_GET['month']>12){
			$_GET['month']=1;
			$_GET['year']=$_GET['year']+1;
		}
		if($_GET['month']<1){
			$_GET['month']=12;
			$_GET['year']=$_GET['year']-1;
		}
	}


	$planta=$_GET['planta']??"B";
	$month=$_GET['month']??date("n");
	$year=$_GET['year']??date("Y");
	$diaActual=date("j");

	$diaSemana=Helper::dia_semana($month,$year);
	$ultimoDiaMes=Helper::obtener_ultimo_dia_mes($month,$year);
	$meses=array(1=>"Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio",
	"Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre");



	


   if(isset($_POST['c_modal']))
   {
		$campo=$_POST['c_modal'];
		$planta=$_POST['c_planta'];
		$fecha=$_POST['c_fecha_'.$campo];
		//$oficina=$_POST['c_oficina_'.$campo];
	    $ocupacion=$_POST['c_9_'.$campo].",";
	    $ocupacion.=$_POST['c_10_'.$campo].",";
	    $ocupacion.=$_POST['c_11_'.$campo].",";
	    $ocupacion.=$_POST['c_12_'.$campo].",";
	    $ocupacion.=$_POST['c_1_'.$campo].",";
	    $ocupacion.=$_POST['c_2_'.$campo].",";
	    $ocupacion.=$_POST['c_3_'.$campo].",";
	    $ocupacion.=$_POST['c_4_'.$campo].",";
	    $ocupacion.=$_POST['c_5_'.$campo].",";
	    $ocupacion.=$_POST['c_6_'.$campo].",";
	    $ocupacion.=$_POST['c_7_'.$campo].",";
	   $sal=new Sala;
	   $sal->guardar_sala($planta,$fecha,$_SESSION['ses_oficina'],$ocupacion);
   }
?>
<?php
  $anio_n=(int)$year;
  $mes_ini=(int)$month;
  if($mes_ini<1 || $mes_ini>12){ $mes_ini=(int)date("n"); }
  $hoy_ymd=date("Y-m-d");
  $meses_cortos=array(1=>"Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic");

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

  $tema=$temas[$mes_ini];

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
  $banda_mes=cal_banda($tema[3]);
?>
<!DOCTYPE html>
<html lang="es">

  <head>
      <?php require_once "./App/metas.php"; ?>
  	  <link rel="stylesheet" href="<?php echo dominio; ?>/css/calendario.css">
    	<script>
    		function detectar_modal(num)
    		{
    			if(num<=9){num="0"+num;}
    			else{num=num;}
    			$('#c_modal').val(num);//detectar modal seleccionado
    		}
    	</script>
	<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { background-color: #f6f8fc; }
    .cal { --fondo: #e8eefc; --papel: #fff; --tinta: #1e293b; --c1: #2563eb; --c2: #93c5fd; --c3: #fff; font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; max-width: 1280px; margin: 0 auto; padding: 18px 24px 36px; border-radius: 18px; background: var(--fondo); transition: background .7s; }
    .cal *, .cal *::before, .cal *::after { box-sizing: border-box; }
    .cal button { font-family: inherit; }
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
    .cal a.cal-btn { height: 38px; min-width: 38px; padding: 0 14px; border: 0; border-radius: 10px; background: #fff; color: var(--tinta); font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer; text-decoration: none; box-shadow: 0 1px 3px rgba(15, 23, 42, .12); transition: transform .15s, background .15s, color .15s; }
    .cal a.cal-btn:hover, .cal a.cal-btn:focus, .cal a.cal-btn.activo { background: var(--c1); color: #fff; text-decoration: none; }
    .cal a.cal-btn:hover { transform: translateY(-1px); }
    .cal-sep { width: 1px; height: 26px; background: rgba(15, 23, 42, .18); margin: 0 4px; }
    .cal-etiqueta { min-width: 170px; text-align: center; font-family: 'Fredoka', sans-serif; font-size: 20px; font-weight: 600; color: var(--tinta); }

    .cal-chips { display: flex; gap: 6px; overflow-x: auto; padding: 2px 2px 10px; margin-bottom: 6px; }
    .cal a.cal-chip { flex-shrink: 0; border: 0; border-radius: 999px; padding: 6px 14px; background: rgba(255, 255, 255, .7); color: var(--tinta); font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; text-decoration: none; transition: background .15s, color .15s; }
    .cal a.cal-chip:hover { background: #fff; text-decoration: none; }
    .cal a.cal-chip.activo { background: var(--c1); color: #fff; }

    .cal-libro { position: relative; height: clamp(560px, calc(100vh - 260px), 800px); }
    .cal-hoja { position: absolute; top: 0; right: 0; bottom: 0; left: 0; }
    .cal-cara { position: absolute; top: 0; right: 0; bottom: 0; left: 0; border-radius: 6px 16px 16px 6px; background: var(--papel); overflow: hidden; display: flex; flex-direction: column; padding: 20px 26px 24px 44px; box-shadow: 0 14px 34px rgba(15, 23, 42, .2); }
    .cal-cara::before { content: ""; position: absolute; top: 8px; right: 8px; bottom: 8px; left: 30px; border: 2px dashed var(--c2); border-radius: 10px; opacity: .5; pointer-events: none; }
    .cal-lomo { position: absolute; top: 0; bottom: 0; left: 0; width: 24px; z-index: 6; background: radial-gradient(circle at 12px 50%, rgba(0, 0, 0, .35) 3.5px, transparent 4.5px) 0 0 / 24px 30px repeat-y, linear-gradient(90deg, rgba(0, 0, 0, .22), rgba(0, 0, 0, 0)); }

    .cal-deco { position: absolute; z-index: 0; pointer-events: none; opacity: .95; }
    .d1 { top: -18px; left: 20px; width: 98px; transform: rotate(-12deg); }
    .d2 { top: -14px; right: -12px; width: 86px; transform: rotate(14deg); }
    .d3 { bottom: -22px; left: 16px; width: 112px; transform: rotate(8deg); }
    .d4 { bottom: -18px; right: -14px; width: 106px; transform: rotate(-10deg); }
    .d5 { top: 22px; right: 120px; width: 38px; transform: rotate(18deg); }
    .d6 { top: 58px; right: 188px; width: 30px; transform: rotate(-20deg); }
    .d7 { top: 70px; right: 64px; width: 28px; transform: rotate(10deg); }
    .d8 { top: 18px; right: 250px; width: 26px; transform: rotate(-8deg); }

    .cal-banda { position: absolute; top: 0; left: 24px; right: 0; width: calc(100% - 24px); height: 76px; z-index: 0; pointer-events: none; }
    .cal-banda .bulbo { animation: cal-brillo 1.6s ease-in-out infinite; }
    @keyframes cal-brillo { 0%, 100% { opacity: 1; } 50% { opacity: .45; } }

    .cal-cab { position: relative; display: flex; align-items: flex-end; gap: 16px; margin-bottom: 12px; }
    .cal-cab.con-banda { padding-top: 54px; }
    .cal-mes { font-family: 'Fredoka', sans-serif; font-size: clamp(34px, 5vw, 62px); font-weight: 700; color: var(--c1); line-height: 1; }
    .cal-anio { font-family: 'Fredoka', sans-serif; font-size: clamp(22px, 3vw, 36px); font-weight: 500; color: var(--c2); line-height: 1; padding-bottom: 4px; }
    .cal-lema { font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--tinta); opacity: .75; padding-bottom: 8px; }

    .cal-semana { position: relative; display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 6px; margin-bottom: 6px; }
    .cal-semana span { text-align: center; font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: #fff; background: var(--c1); border-radius: 8px; padding: 6px 0; }
    .cal-semana span:nth-child(n+6) { background: var(--c2); }
    .cal-dias { position: relative; flex: 1; min-height: 0; display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); grid-template-rows: repeat(6, minmax(0, 1fr)); gap: 6px; }

    .cal-dia { position: relative; min-height: 0; overflow: hidden; border-radius: 10px; background: rgba(255, 255, 255, .78); border: 1px solid rgba(15, 23, 42, .07); text-align: left; transition: box-shadow .15s; }
    .cal-dia.cal-fin { background: rgba(255, 255, 255, .5); }
    .cal-dia.cal-vacio { background: transparent; border-color: transparent; }
    .cal-dia .enlace_calendario { display: block; height: 100%; padding: 6px 7px; text-decoration: none; cursor: pointer; }
    .cal-dia .texto_dia { display: flex; align-items: flex-start; justify-content: space-between; font-size: 12px; color: var(--tinta); }
    .cal-dia .texto_dia i { font-size: 17px; margin-top: 3px; }
    .cal-num { font-family: 'Fredoka', sans-serif; font-size: 15px; font-weight: 600; color: var(--tinta); display: inline-flex; align-items: center; justify-content: center; min-width: 24px; height: 24px; border-radius: 999px; }
    .cal-hoy .cal-num { background: var(--c1); color: #fff; }
    .cal-hoy { border-color: var(--c1); }
    .cal-con { border-color: var(--c1); background: #fff; }
    .cal-lleno { border-color: #dc2626; background: #fff5f5; }
    .cal-dia:not(.cal-vacio):hover { box-shadow: 0 8px 16px rgba(15, 23, 42, .16); }
    .cal-evs { list-style: none; margin: 4px 0 0; padding: 0; }
    .cal-evs li { font-size: 10.5px; font-weight: 600; line-height: 1.3; color: #fff; background: var(--c1); border-radius: 6px; padding: 2px 6px; margin-top: 3px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cal-lleno .cal-evs li { background: #dc2626; }
    .cal-n { display: none; position: absolute; bottom: 4px; right: 4px; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 999px; background: var(--c1); color: #fff; font-size: 11px; font-weight: 800; align-items: center; justify-content: center; }

    .cal-part-capa { position: absolute; top: 0; right: 0; bottom: 0; left: 0; overflow: hidden; pointer-events: none; z-index: 400; border-radius: 16px; }
    .cal-part { position: absolute; top: -30px; opacity: .85; animation: cal-caer linear infinite; }
    .cal-part svg { width: 100%; height: auto; }
    @keyframes cal-caer { 0% { transform: translate3d(0, -30px, 0) rotate(0deg); opacity: 0; } 8% { opacity: .85; } 50% { transform: translate3d(26px, 45vh, 0) rotate(160deg); } 100% { transform: translate3d(-16px, 96vh, 0) rotate(340deg); opacity: .2; } }

    .cal-ayuda { text-align: center; font-size: 12px; font-weight: 600; color: var(--tinta); opacity: .7; margin: 12px 0 0; }

    .cal .modal-content { border: 0; border-top: 8px solid var(--c1); border-radius: 16px; background: var(--papel); text-align: left; box-shadow: 0 24px 60px rgba(0, 0, 0, .35); }
    .cal .modal-header { border-bottom: 0; padding: 22px 26px 6px; }
    .cal .modal-title { font-family: 'Fredoka', sans-serif; font-size: 22px; font-weight: 600; color: var(--c1); text-transform: capitalize; }
    .cal .modal-header .close { color: var(--tinta); opacity: .6; text-shadow: none; }
    .cal .modal-body { padding: 14px 26px 20px; overflow: hidden; }
    .cal .modal-body h4 { font-family: 'Fredoka', sans-serif; font-weight: 600; color: var(--tinta); margin: 8px 0 16px; }
    .cal .input-group-addon { background: #fff; border-color: rgba(15, 23, 42, .15); color: var(--tinta); min-width: 110px; text-align: left; }
    .cal .modal-body .form-control { border-color: rgba(15, 23, 42, .15); box-shadow: none; }
    .cal .modal-body .form-control:focus { border-color: var(--c1); box-shadow: 0 0 0 3px rgba(15, 23, 42, .08); }
    .cal .modal-body .form-control[readonly] { background: rgba(15, 23, 42, .05); }
    .cal .modal-body .btn { border-radius: 10px; padding: 8px 22px; font-weight: 700; }
    .cal .modal-body .btn-primary { background: var(--c1); border-color: var(--c1); }
    .cal .modal-body .btn-danger { background: #fff; border-color: rgba(15, 23, 42, .15); color: var(--tinta); }
    .cal .modal-footer { border-top: 0; padding: 0; }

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
      .cal-dia .enlace_calendario { padding: 4px; }
      .cal-num { font-size: 12px; min-width: 20px; height: 20px; }
      .cal-dia .texto_dia i { font-size: 13px; }
      .cal-evs { display: none; }
      .cal-n { display: inline-flex; }
    }
    @media (prefers-reduced-motion: reduce) {
      .cal-part-capa { display: none; }
      .cal-banda .bulbo { animation: none; }
    }
  </style>
  </head>
<body>

		<?php require_once("App/Elementos/nav-principal.php"); 	?>




		<br/>
		<br/>
		<br/>

		<!-- Page Content -->
    <div class="container-fluid">
			<form method='post'>

			<input type='hidden' name='c_modal' id='c_modal'   />
			<input type='hidden' name='c_planta' class="form-control" value='<?php echo $planta; ?>' >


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


        <div class="cal t-<?php echo substr($tema[0],2); ?>" id="cal">

          <div class="cal-barra">
            <div>
              <h1 class="cal-titulo">Sala de Juntas</h1>
              <p class="cal-sub"><?php if($planta=='A'){echo "Sala A";}else{echo "Sala B";} ?> - apartado de horarios por día.</p>
            </div>
            <div class="cal-ctrl">
              <a class="cal-btn <?php if($planta=='A'){echo 'activo';} ?>" href="SalaJuntas?planta=A&year=<?php echo $year; ?>&month=<?php echo $month; ?>" role="button">Sala A</a>
              <a class="cal-btn <?php if($planta!='A'){echo 'activo';} ?>" href="SalaJuntas?planta=B&year=<?php echo $year; ?>&month=<?php echo $month; ?>" role="button">Sala B</a>
              <span class="cal-sep"></span>
              <a class="cal-btn" href="SalaJuntas?planta=<?php echo $planta; ?>&year=<?php echo $anio_n-1; ?>&month=<?php echo $month; ?>" title="Año anterior">&#171; <?php echo $anio_n-1; ?></a>
              <a class="cal-btn" data-toggle="tooltip" data-placement="bottom" title='Mes Anterior' href="SalaJuntas?planta=<?php echo $planta; ?>&year=<?php echo $year; ?>&month=<?php echo $month-1; ?>">&#10094;</a>
              <span class="cal-etiqueta"><?php echo $meses[$mes_ini]." ".$anio_n; ?></span>
              <a class="cal-btn" data-toggle="tooltip" data-placement="bottom" title='Mes Siguiente' href="SalaJuntas?planta=<?php echo $planta; ?>&year=<?php echo $year; ?>&month=<?php echo $month+1; ?>">&#10095;</a>
              <a class="cal-btn" href="SalaJuntas?planta=<?php echo $planta; ?>&year=<?php echo $anio_n+1; ?>&month=<?php echo $month; ?>" title="Año siguiente"><?php echo $anio_n+1; ?> &#187;</a>
              <a class="cal-btn" href="SalaJuntas?planta=<?php echo $planta; ?>&year=<?php echo date("Y"); ?>&month=<?php echo date("n"); ?>">Hoy</a>
            </div>
          </div>

          <div class="cal-chips">
            <?php for($m=1;$m<=12;$m++){ ?>
              <a class="cal-chip <?php if($m==$mes_ini){ echo "activo"; } ?>" href="SalaJuntas?planta=<?php echo $planta; ?>&year=<?php echo $year; ?>&month=<?php echo $m; ?>"><?php echo $meses_cortos[$m]; ?></a>
            <?php } ?>
          </div>

          <div class="cal-libro" id="cal-libro">
            <div class="cal-hoja <?php echo $tema[0]; ?>">
              <div class="cal-cara">
                <?php echo $banda_mes; ?>
                <?php for($d=1;$d<=8;$d++){ ?>
                  <svg class="cal-deco d<?php echo $d; ?> c<?php echo (($d-1)%3)+1; ?>" viewBox="0 0 100 100" aria-hidden="true"><use href="#s-<?php echo $tema[2][$d-1]; ?>"/></svg>
                <?php } ?>

                <div class="cal-cab <?php if($banda_mes!=""){ echo "con-banda"; } ?>">
                  <div class="cal-mes"><?php echo $meses[$mes_ini]; ?></div>
                  <div class="cal-anio"><?php echo $anio_n; ?></div>
                  <div class="cal-lema"><?php echo $tema[1]; ?></div>
                </div>

                <div class="cal-semana">
                  <span>Lun</span><span>Mar</span><span>Mié</span><span>Jue</span><span>Vie</span><span>Sáb</span><span>Dom</span>
                </div>

                <div class="cal-dias">
                  <?php
                  $last_cell=$diaSemana+$ultimoDiaMes;
                  // hacemos un bucle hasta 42, que es el máximo de valores que puede
                  // haber... 6 columnas de 7 dias
                  for($i=1;$i<=42;$i++)
                  {
                    if($i==$diaSemana)
                    {
                      // determinamos en que dia empieza
                      $day=1;
                    }
                    if($i<$diaSemana || $i>=$last_cell)
                    {
                      ?>
                      <div class="cal-dia cal-vacio"></div>
                      <?php
                    }
                    else
                    {
                      //rearmar la fecha
                      $dia="";
                      if($day<=9){$dia="0".$day;}
                      else{$dia=$day;}
                      $mes="";
                      if($month<=9){$mes="0".$month;}
                      else{$mes=$month;}
                      $fecha_completa=$year."-".$mes."-".$dia;

                      //echo $fecha_completa."<br>".$planta."<br>".$_SESSION['ses_oficina'];

								#contador de disponibilidad
								$count=0;
								#consultar ocupacion
								$sal=new Sala();
								$ocupacion=$sal->consultar_ocupacion($fecha_completa,$planta,$_SESSION['ses_oficina']);

								$nueve="";$diez="";$once="";$doce="";$una="";$dos="";$tres="";$cuatro="";$cinco="";$seis="";$siete="";
								$tam_ocupacion=sizeof($ocupacion);
								if($tam_ocupacion>0)
								{
									$ocupacion_bd=explode(",",$ocupacion[0]['ocupacion']);
									$nueve=$ocupacion_bd[0];
									$diez=$ocupacion_bd[1];
									$once=$ocupacion_bd[2];
									$doce=$ocupacion_bd[3];
									$una=$ocupacion_bd[4];
									$dos=$ocupacion_bd[5];
									$tres=$ocupacion_bd[6];
									$cuatro=$ocupacion_bd[7];
									$cinco=$ocupacion_bd[8];
									$seis=$ocupacion_bd[9];
									$siete=$ocupacion_bd[10];


									for($k=0;$k<sizeof($ocupacion_bd);$k++){
										if($ocupacion_bd[$k]!=""){
											$count++;
										}
									}
								}
								$icon="fa fa-calendar-plus-o text-success";
								$titulo="Apartar y Ver Fechas Disponibles del dia";
								if($count==11){
									$icon="fa fa-exclamation-circle text-danger";
									$titulo="Fecha no disponible - Ver apartado";
								}


                      $clases_dia="cal-dia";
                      if((($i-1)%7)>=5){ $clases_dia.=" cal-fin"; }
                      if($fecha_completa==$hoy_ymd){ $clases_dia.=" cal-hoy"; }
                      if($count>0){ $clases_dia.=" cal-con"; }
                      if($count==11){ $clases_dia.=" cal-lleno"; }
                      ?>
                      <div class="<?php echo $clases_dia; ?>">
                        <a onclick='detectar_modal(<?php echo $dia; ?>)' class='enlace_calendario'  data-toggle="modal" data-target="#Modal<?php echo $dia; ?>" >
                          <span data-toggle="tooltip" data-placement="bottom" title='<?php echo $titulo; ?>' class='texto_dia'><span class="cal-num"><?php echo $dia;?></span> <i class="<?php echo $icon; ?>" aria-hidden="true"></i></span>
                          <?php if($count>0){ ?>
                            <ul class="cal-evs"><li><?php if($count==11){ echo "Completo"; }else{ echo $count." de 11 ocupados"; } ?></li></ul>
                            <span class="cal-n"><?php echo $count; ?></span>
                          <?php } ?>
                        </a>

                        <!-- Modal -->
								<div class="modal fade" id="Modal<?php echo $dia; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

									 <div class="modal-dialog" role="document">
										<div class="modal-content">
										  <div class="modal-header">
											<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
											<h4 class="modal-title" id="myModalLabel">
												<?php
													setlocale(LC_TIME, 'spanish');
													$fecha1= date_create($fecha_completa);
													$fecha1= date_format($fecha1, 'd-m-Y');
													$fecha1=strftime('%d de %B del %Y',strtotime($fecha1));
													echo $fecha1;
												?>
											</h4>
										  </div>
										  <div class="modal-body">

													<div class="col-md-12">
														<div id='div_fecha' class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b>fecha: </b></div>
															  <input readonly='readonly' type="text" name='c_fecha_<?php echo $dia; ?>' class="form-control" value='<?php echo $fecha_completa; ?>' >
															</div>
														</div>
													</div>



													<div class="col-md-12">
														<div id='div_oficina' class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b>Oficina: </b></div>
															  <select name='c_oficina_<?php echo $dia; ?>' class='form-control'>															
																<option value="<?php echo $_SESSION['ses_oficina']; ?>"><?php echo $oficina_siglas;?></option>
															  </select>
															</div>
														</div>
													</div>





													<center><h4>Horario de Ocupación</h4></center>
													<div class="col-md-12">
														<div class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b> 9:00 AM: </b></div>
																<input <?php if($nueve!=""){echo "readonly=readonly";} ?> class="form-control" type="text" name="c_9_<?php echo $dia; ?>" value='<?php echo $nueve; ?>' placeholder="Ocupante">
															</div>
														</div>
														<div class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b> 10:00 AM: </b></div>
																<input <?php if($diez!=""){echo "readonly=readonly";} ?> class="form-control" type="text" name="c_10_<?php echo $dia; ?>" value='<?php echo $diez; ?>' placeholder="Ocupante">
															</div>
														</div>
														<div class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b> 11:00 AM: </b></div>
																<input <?php if($once!=""){echo "readonly=readonly";} ?> class="form-control" type="text" name="c_11_<?php echo $dia; ?>" value='<?php echo $once; ?>' placeholder="Ocupante">
															</div>
														</div>
														<div class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b> 12:00 PM: </b></div>
																<input <?php if($doce!=""){echo "readonly=readonly";} ?> class="form-control" type="text" name="c_12_<?php echo $dia; ?>" value='<?php echo $doce; ?>' placeholder="Ocupante">
															</div>
														</div>
														<div class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b> 1:00 PM: </b></div>
																<input <?php if($una!=""){echo "readonly=readonly";} ?> class="form-control" type="text" name="c_1_<?php echo $dia; ?>" value='<?php echo $una; ?>' placeholder="Ocupante">
															</div>
														</div>
														<div class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b> 2:00 PM: </b></div>
																<input <?php if($dos!=""){echo "readonly=readonly";} ?> class="form-control" type="text" name="c_2_<?php echo $dia; ?>" value='<?php echo $dos; ?>' placeholder="Ocupante">
															</div>
														</div>
														<div class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b> 3:00 PM: </b></div>
																<input <?php if($tres!=""){echo "readonly=readonly";} ?> class="form-control" type="text" name="c_3_<?php echo $dia; ?>" value='<?php echo $tres; ?>' placeholder="Ocupante">
															</div>
														</div>
														<div class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b> 4:00 PM: </b></div>
																<input <?php if($cuatro!=""){echo "readonly=readonly";} ?> class="form-control" type="text" name="c_4_<?php echo $dia; ?>" value='<?php echo $cuatro; ?>' placeholder="Ocupante">
															</div>
														</div>
														<div class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b> 5:00 PM: </b></div>
																<input <?php if($cinco!=""){echo "readonly=readonly";} ?> class="form-control" type="text" name="c_5_<?php echo $dia; ?>" value='<?php echo $cinco; ?>' placeholder="Ocupante">
															</div>
														</div>
														<div class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b> 6:00 PM: </b></div>
																<input <?php if($seis!=""){echo "readonly=readonly";} ?> class="form-control" type="text" name="c_6_<?php echo $dia; ?>"  value='<?php echo $seis; ?>' placeholder="Ocupante">
															</div>
														</div>
														<div class="form-group">
															<div class="input-group">
															  <div class="input-group-addon"><b> 7:00 PM: </b></div>
																<input <?php if($siete!=""){echo "readonly=readonly";} ?> class="form-control" type="text" name="c_7_<?php echo $dia; ?>"  value='<?php echo $siete; ?>' placeholder="Ocupante">
															</div>
														</div>
													</div><!--Container -->











													<div class="col-md-12">
														<button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
														<button type="submit" class="btn btn-primary">Guardar</button>
													</div>

										  </div>
										  <div class="modal-footer">
											</br>
										  </div>
										</div>
									  </div>

								</div>

                      </div>
                      <?php
                      $day++;
                    }
                  }#for
                  ?>
                </div>
              </div>
              <div class="cal-lomo"></div>
            </div>
            <div class="cal-part-capa" id="cal-part"></div>
          </div>

          <p class="cal-ayuda">Pasa de mes con las flechas o los meses de arriba. Toca un día para ver y apartar sus horarios.</p>
        </div>

			<!--******************************************************************************************** -->
			<?php require_once('gadgets.php'); ?>

			</form>
    </div>
		<!-- /.container -->


	<?php
     	require_once "./App/scripts.php";
		require_once 'gadget_scripts.php';
    ?>

    <script>
    (function () {
      var capa = document.getElementById('cal-part');
      var simbolo = <?php echo json_encode($tema[4]); ?>;
      var sinMovimiento = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var html = '', i, w, k;
      if (sinMovimiento) { return; }
      for (i = 0; i < 16; i++) {
        w = 12 + Math.round(Math.random() * 14);
        k = (i % 3) + 1;
        html += '<span class="cal-part c' + k + '" style="left:' + Math.round(Math.random() * 96) + '%;width:' + w + 'px;animation-duration:' + (9 + Math.random() * 9).toFixed(1) + 's;animation-delay:-' + (Math.random() * 14).toFixed(1) + 's"><svg viewBox="0 0 100 100"><use href="#s-' + simbolo + '"/></svg></span>';
      }
      capa.innerHTML = html;
    })();
    </script>

</body>

</html>