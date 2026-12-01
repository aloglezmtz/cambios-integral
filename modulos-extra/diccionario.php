<?php
  require_once "./App/Configuracion/config.php";
  require_once 'Core/Otros/class_agenda.inc.php';
  require_once 'Core/Principal.inc.php';
  Conectar::seguridad();

  function dic_h($texto)
  {
      return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
  }

  function dic_categoria($texto)
  {
      return trim(str_replace('_', ' ', (string)$texto));
  }

  function dic_pedir($url)
  {
      $cuerpo = false;
      $detalle = '';

      if(function_exists('curl_init'))
      {
          $ch = curl_init($url);
          curl_setopt_array($ch, array(
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_CONNECTTIMEOUT => 8,
              CURLOPT_TIMEOUT => 15,
              CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; Imacop)',
              CURLOPT_HTTPHEADER => array('Accept: application/json')
          ));
          $cuerpo = curl_exec($ch);
          if($cuerpo === false) $detalle = curl_error($ch);
          curl_close($ch);
      }
      else
      {
          $contexto = stream_context_create(array(
              'http' => array(
                  'timeout' => 15,
                  'ignore_errors' => true,
                  'header' => "Accept: application/json\r\nUser-Agent: Mozilla/5.0 (compatible; Imacop)\r\n"
              )
          ));
          $cuerpo = @file_get_contents($url, false, $contexto);
          if($cuerpo === false)
          {
              $e = error_get_last();
              $detalle = $e ? $e['message'] : 'sin respuesta';
          }
      }

      return array($cuerpo, $detalle);
  }

  $texto_buscar = '';
  $palabra_resultado = '';
  $significados = array();
  $categorias = array();
  $total_acepciones = 0;
  $error_busqueda = '';

  if(isset($_POST['b_buscar']))
  {
      $texto_buscar = trim($_POST['c_buscar']);

      if($texto_buscar !== '')
      {
          $palabra_url = rawurlencode(mb_strtolower($texto_buscar, 'UTF-8'));
          $detalles = array();

          list($cuerpo, $detalle) = dic_pedir("https://rae-api.com/api/words/".$palabra_url);
          if($cuerpo !== false)
          {
              $response = json_decode($cuerpo, true);
              if(isset($response['data']['meanings']) && is_array($response['data']['meanings']) && count($response['data']['meanings']) > 0)
              {
                  $significados = $response['data']['meanings'];
                  $palabra_resultado = isset($response['data']['word']) ? $response['data']['word'] : $texto_buscar;
              }
          }
          else
          {
              $detalles[] = 'RAE: '.$detalle;
          }

          if(count($significados) == 0)
          {
              list($cuerpo, $detalle) = dic_pedir("https://api.dictionaryapi.dev/api/v2/entries/es/".$palabra_url);
              if($cuerpo !== false)
              {
                  $response = json_decode($cuerpo, true);
                  if(is_array($response) && isset($response[0]['meanings']))
                  {
                      foreach($response as $entrada)
                      {
                          $senses = array();
                          foreach($entrada['meanings'] as $mm)
                          {
                              foreach($mm['definitions'] as $d)
                              {
                                  $senses[] = array(
                                      'category' => isset($mm['partOfSpeech']) ? $mm['partOfSpeech'] : '',
                                      'description' => isset($d['definition']) ? $d['definition'] : '',
                                      'synonyms' => isset($d['synonyms']) && is_array($d['synonyms']) ? $d['synonyms'] : array(),
                                      'antonyms' => isset($d['antonyms']) && is_array($d['antonyms']) ? $d['antonyms'] : array()
                                  );
                              }
                          }
                          $significados[] = array(
                              'origin' => array('raw' => isset($entrada['origin']) ? $entrada['origin'] : ''),
                              'senses' => $senses
                          );
                          $palabra_resultado = isset($entrada['word']) ? $entrada['word'] : $texto_buscar;
                      }
                  }
              }
              else
              {
                  $detalles[] = 'Alterno: '.$detalle;
              }
          }

          if(count($significados) > 0)
          {
              foreach($significados as $m)
              {
                  if(!isset($m['senses']) || !is_array($m['senses'])) continue;
                  foreach($m['senses'] as $s)
                  {
                      $total_acepciones++;
                      $cat = isset($s['category']) ? dic_categoria($s['category']) : '';
                      if($cat !== '' && !in_array($cat, $categorias)) $categorias[] = $cat;
                  }
              }
          }
          elseif(count($detalles) > 0)
          {
              $error_busqueda = 'No se pudo consultar el diccionario en este momento.<br><small>'.dic_h(implode(' | ', $detalles)).'</small>';
          }
          else
          {
              $error_busqueda = 'No encontramos resultados para "'.dic_h($texto_buscar).'". Revisa la ortografía o prueba con otra palabra.';
          }
      }
  }
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <?php require_once "./App/metas.php"; ?>
	<style>
		.dic { max-width: 960px; margin: 0 auto; padding: 24px 15px 60px; font-family: 'Open Sans', sans-serif; color: #1f2933; }
		.dic-titulo { text-align: center; font-size: 34px; font-weight: 800; letter-spacing: 3px; color: #AD0101; margin: 10px 0 4px; }
		.dic-sub { text-align: center; color: #6b7280; margin-bottom: 28px; font-size: 14px; }
		.dic-buscador { display: flex; gap: 10px; background: rgba(255,255,255,.85); border: 1px solid #ececec; border-radius: 16px; padding: 10px; box-shadow: 0 10px 30px rgba(173,1,1,.08); backdrop-filter: blur(8px); }
		.dic-buscador input { flex: 1; border: 0; outline: 0; background: transparent; font-size: 18px; padding: 10px 14px; min-width: 0; }
		.dic-buscador button { border: 0; background: #AD0101; color: #fff; font-weight: 700; padding: 0 28px; border-radius: 12px; cursor: pointer; transition: background .2s; }
		.dic-buscador button:hover { background: #8a0101; }
		.dic-filtros { margin: 26px 0 8px; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
		.dic-filtros input { flex: 1 1 220px; border: 1px solid #e5e7eb; border-radius: 999px; padding: 8px 16px; font-size: 14px; outline: 0; background: #fff; }
		.dic-filtros input:focus { border-color: #AD0101; }
		.dic-chip { border: 1px solid #e5e7eb; background: #fff; color: #374151; border-radius: 999px; padding: 6px 14px; font-size: 13px; cursor: pointer; transition: all .15s; }
		.dic-chip:hover { border-color: #AD0101; color: #AD0101; }
		.dic-chip.activo { background: #AD0101; border-color: #AD0101; color: #fff; }
		.dic-contador { font-size: 13px; color: #6b7280; margin: 6px 2px 18px; }
		.dic-card { background: rgba(255,255,255,.9); border: 1px solid #efefef; border-radius: 18px; padding: 24px 26px; margin-bottom: 22px; box-shadow: 0 8px 24px rgba(0,0,0,.05); }
		.dic-palabra { font-size: 28px; font-weight: 800; color: #111827; margin: 0 0 4px; }
		.dic-origen { font-size: 13px; color: #6b7280; font-style: italic; margin-bottom: 16px; }
		.dic-sentido { display: flex; gap: 14px; padding: 14px 0; border-top: 1px solid #f1f1f1; }
		.dic-num { flex: 0 0 28px; height: 28px; border-radius: 50%; background: #fdecec; color: #AD0101; font-size: 13px; font-weight: 700; display: flex; align-items: center; justify-content: center; }
		.dic-texto { flex: 1; min-width: 0; line-height: 1.55; }
		.dic-tag { display: inline-block; font-size: 11px; text-transform: uppercase; letter-spacing: .5px; font-weight: 700; color: #AD0101; background: #fdecec; border-radius: 6px; padding: 2px 8px; margin-right: 6px; }
		.dic-uso { font-size: 12px; color: #6b7280; margin-right: 6px; }
		.dic-rel { margin-top: 8px; font-size: 13px; color: #4b5563; }
		.dic-rel b { color: #111827; }
		.dic-vacio { text-align: center; background: #fff7f7; border: 1px dashed #e9b4b4; color: #7f1d1d; border-radius: 16px; padding: 28px; margin-top: 26px; }
		.dic-oculto { display: none !important; }
		@media (max-width: 575px) {
			.dic-buscador { flex-direction: column; }
			.dic-buscador button { padding: 12px; }
			.dic-card { padding: 18px; }
		}
	</style>
</head>

<body>
	  <?php	require_once("App/Elementos/nav-principal.php");	?>
      <div class="container">
			<form method='post'>

                <div class="dic">

                    <h1 class="dic-titulo">DICCIONARIO</h1>
                    <p class="dic-sub">Diccionario de la lengua española</p>

                    <div class="dic-buscador">
                        <input type="text" name='c_buscar' id="c_buscar" placeholder="Escribe una palabra" value="<?php echo dic_h($texto_buscar); ?>" autocomplete="off">
                        <button type='submit' name="b_buscar">Buscar</button>
                    </div>

                    <?php
                        if($error_busqueda !== '')
                        {
                            ?>
                            <div class="dic-vacio"><?php echo $error_busqueda; ?></div>
                            <?php
                        }

                        if(count($significados) > 0)
                        {
                            ?>
                            <div class="dic-filtros">
                                <input type="text" id="dic_filtro_texto" placeholder="Filtrar dentro de los significados">
                                <button type="button" class="dic-chip activo" data-cat="">Todos</button>
                                <?php foreach($categorias as $cat) { ?>
                                    <button type="button" class="dic-chip" data-cat="<?php echo dic_h($cat); ?>"><?php echo dic_h($cat); ?></button>
                                <?php } ?>
                            </div>
                            <div class="dic-contador" id="dic_contador"><?php echo $total_acepciones; ?> acepciones</div>

                            <?php
                            foreach($significados as $m)
                            {
                                $palabra = $palabra_resultado;
                                $origen = '';
                                if(isset($m['origin']['raw'])) $origen = $m['origin']['raw'];
                                elseif(isset($m['origin']['text'])) $origen = $m['origin']['text'];
                                ?>
                                <div class="dic-card">
                                    <h2 class="dic-palabra"><?php echo dic_h($palabra); ?></h2>
                                    <?php if($origen !== '') { ?>
                                        <div class="dic-origen"><?php echo dic_h($origen); ?></div>
                                    <?php } ?>

                                    <?php
                                    $n = 0;
                                    if(isset($m['senses']) && is_array($m['senses']))
                                    {
                                        foreach($m['senses'] as $s)
                                        {
                                            $n++;
                                            $cat = isset($s['category']) ? dic_categoria($s['category']) : '';
                                            $uso = isset($s['usage']) ? $s['usage'] : '';
                                            $descripcion = isset($s['description']) && $s['description'] !== '' ? $s['description'] : (isset($s['raw']) ? $s['raw'] : '');
                                            $sinonimos = isset($s['synonyms']) && is_array($s['synonyms']) ? $s['synonyms'] : array();
                                            $antonimos = isset($s['antonyms']) && is_array($s['antonyms']) ? $s['antonyms'] : array();
                                            $busqueda = mb_strtolower($descripcion.' '.implode(' ', $sinonimos).' '.implode(' ', $antonimos), 'UTF-8');
                                            ?>
                                            <div class="dic-sentido" data-cat="<?php echo dic_h($cat); ?>" data-texto="<?php echo dic_h($busqueda); ?>">
                                                <div class="dic-num"><?php echo $n; ?></div>
                                                <div class="dic-texto">
                                                    <?php if($cat !== '') { ?><span class="dic-tag"><?php echo dic_h($cat); ?></span><?php } ?>
                                                    <?php if($uso !== '') { ?><span class="dic-uso"><?php echo dic_h($uso); ?></span><?php } ?>
                                                    <?php echo dic_h($descripcion); ?>
                                                    <?php if(count($sinonimos) > 0) { ?>
                                                        <div class="dic-rel"><b>Sinónimos:</b> <?php echo dic_h(implode(', ', $sinonimos)); ?></div>
                                                    <?php } ?>
                                                    <?php if(count($antonimos) > 0) { ?>
                                                        <div class="dic-rel"><b>Antónimos:</b> <?php echo dic_h(implode(', ', $antonimos)); ?></div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                    }
                                    ?>
                                </div>
                                <?php
                            }
                        }
                    ?>

                </div>

				<!--******************************************************************************************** -->
				<?php require_once('gadgets.php');?>

			</form>
    </div>
	<!-- /.container -->


    <?php require_once "./App/scripts.php"; ?>
    <script type="text/javascript" language="javascript" src="<?php echo dominio; ?>/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" language="javascript" src="<?php echo dominio; ?>/js/dataTables.bootstrap.min.js"></script>
    <script type="text/javascript">
            <?php
                if($tam_of>0){
                    for($i=0;$i<$tam_of;$i++)
                    {
                        ?>
                            $(document).ready(function() {
                                $('#tabla<?php echo $i; ?>').DataTable();
                            } );
                        <?php
                    }
                }
            ?>
        </script>
    <script type="text/javascript">
        (function () {
            var caja = document.getElementById('dic_filtro_texto');
            var contador = document.getElementById('dic_contador');
            var chips = document.querySelectorAll('.dic-chip');
            var sentidos = document.querySelectorAll('.dic-sentido');
            var categoria = '';

            if (!caja) return;

            function aplicar() {
                var texto = caja.value.trim().toLowerCase();
                var visibles = 0;

                sentidos.forEach(function (s) {
                    var okCat = categoria === '' || s.dataset.cat === categoria;
                    var okTexto = texto === '' || s.dataset.texto.indexOf(texto) !== -1;
                    var mostrar = okCat && okTexto;
                    s.classList.toggle('dic-oculto', !mostrar);
                    if (mostrar) visibles++;
                });

                document.querySelectorAll('.dic-card').forEach(function (c) {
                    var hay = c.querySelector('.dic-sentido:not(.dic-oculto)');
                    c.classList.toggle('dic-oculto', !hay);
                });

                contador.textContent = visibles + (visibles === 1 ? ' acepción' : ' acepciones');
            }

            chips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    chips.forEach(function (c) { c.classList.remove('activo'); });
                    chip.classList.add('activo');
                    categoria = chip.dataset.cat;
                    aplicar();
                });
            });

            caja.addEventListener('input', aplicar);
            caja.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') e.preventDefault();
            });
        })();
    </script>
    <?php require_once('gadget_scripts.php'); ?>





</body>

</html>