<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../../App/Configuracion/config.php";

/* ============================================================
   FUNCIÓN NORMALIZADORA
============================================================ */
function procesar_resultado($crud, $resultado) {
    if ($resultado === false) return [];
    $listado = $crud->listar($resultado);
    return is_array($listado) ? $listado : [];
}

/* ============================================================
   1) BANNERS ORDENADOS POR FECHA
============================================================ */
$crud = new Crud();
$resultado_banners = $crud
    ->select("*")
    ->from("banner")
    ->order("fecha_inicio DESC")
    ->execute();

$lista_banners = procesar_resultado($crud, $resultado_banners);

/* Ajustar rutas */
foreach ($lista_banners as &$b) {
    if (!empty($b['ruta']) && !preg_match('/^(\/|http)/', $b['ruta'])) {
        $b['ruta'] = "../" . $b['ruta'];
    }
}
unset($b);

/* Banner más reciente para abajo */
$imagen_inferior = $lista_banners[0]['ruta'] ?? null;

/* Quitarlo de lista para que no aparezca en la cinta lateral */
if (count($lista_banners) > 0) {
    array_shift($lista_banners);
}

/* ============================================================
   2) VIDEOS MÁS RECIENTES (MISMA FECHA)
============================================================ */

$crud = new Crud();
$resultado_fecha = $crud
    ->select("fecha_inicio")
    ->from("video_1_minuto")
    ->order("fecha_inicio DESC")
    ->limit(1)
    ->execute();

$fecha_video = procesar_resultado($crud, $resultado_fecha);
$fecha_actual = $fecha_video[0]['fecha_inicio'] ?? null;

$videos = [];

if ($fecha_actual) {

    $crud = new Crud();
    $resultado_videos = $crud
        ->select("ruta")
        ->from("video_1_minuto")
        ->where("fecha_inicio = '$fecha_actual'")
        ->execute();

    $videos = procesar_resultado($crud, $resultado_videos);
}

/* ============================================================
   3) IMÁGENES PARA LA CINTA LATERAL
============================================================ */
$crud = new Crud();
$resultado_img = $crud
    ->select("ruta, fecha_inicio, fecha_final")
    ->from("carga_de_imagenes")
    ->order("fecha_inicio DESC")
    ->limit(20)
    ->execute();

$imagenes_brutas = procesar_resultado($crud, $resultado_img);

$imagenes_cinta = [];
$hoy = date("Y-m-d");

foreach ($imagenes_brutas as $img) {
    if (empty($img['ruta'])) continue;
    if ($img['fecha_inicio'] <= $hoy && $img['fecha_final'] >= $hoy) {

        $ruta = $img['ruta'];
        if (!preg_match('/^(\/|http)/', $ruta)) {
            $ruta = "../" . $ruta;
        }

        $imagenes_cinta[] = $ruta;
    }
}

/* ============================================================
   4) BANNER INFERIOR
============================================================ */
$crud = new Crud();
$resultado_banner = $crud
    ->select("ruta")
    ->from("banner")
    ->order("fecha_inicio DESC")
    ->limit(1)
    ->execute();

$banner = procesar_resultado($crud, $resultado_banner);

$banner_url = $banner[0]['ruta'] ?? null;

if ($banner_url && !preg_match('/^(\/|http)/', $banner_url)) {
    $banner_url = "../" . $banner_url;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>


<style>

body{
    margin:0;
    background:white;
    font-family:Georgia, serif;
    overflow-x:hidden;
}

/* Contenedor principal */
#teatro{
    width:90%;
    max-width:1100px;
    height:500px;
    margin:40px auto 20px auto;
    background:#333;
    border-radius:20px;
    overflow:hidden;
    display:flex;
}

/* === CINTA LATERAL === */
.cinta{
    width:27%;
    background:#111;
    padding:10px 0;
    overflow:hidden;
    position:relative;
}

.cinta .scroll-area{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    animation:scrollInfinite 25s linear infinite;
}

@keyframes scrollInfinite{
    0%{ top:0; }
    100%{ top:-50%; }
}

.cinta img{
    width:92%;
    height: 240px;
    object-fit:contain;
    margin:15px auto;
    display:block;
    border-radius:18px;
    border:2px solid red;
    background:#000;
}

/* === VIDEO === */
#contenido{
    width:80%;
    display:flex;
    justify-content:center;
    align-items:center;
    background:black;
}

#youtubePlayer{
    width:400%;
    height:400%;
}


/* === AVISO === */
#aviso{
    width:100%;
    background:#b30000;
    color:white;
    font-size:28px;
    padding:12px 0;
    text-align:center;
    overflow:hidden;
}

#aviso span{
    display:inline-block;
    padding-left:100%;
    white-space:nowrap;
    animation:moverTexto 10s linear infinite;
}

@keyframes moverTexto{
    0%{transform:translateX(0);}
    100%{transform:translateX(-100%);}
}

/* === CARRUSEL INFERIOR === */
.carousel-inner > .item > img{
    width:100%;
    max-height:350px;
    object-fit:cover;
}

#youtubePlayer{
    width:95%;
    height:95%;
}

</style>

</head>
<body>

<main class="page">

<div id="teatro">

    <!-- CINTA -->
    <div class="cinta" id="cintaBanners">
        <div class="scroll-area" id="scrollArea">

            <?php foreach ($imagenes_cinta as $img): ?>
                <img src="https://tu-dominio.example/<?= htmlspecialchars($img) ?>" onerror="this.style.display='none'">
            <?php endforeach; ?>

            <?php foreach ($lista_banners as $b): ?>
                <img src="https://tu-dominio.example/<?= htmlspecialchars($b['ruta']) ?>" onerror="this.style.display='none'">
            <?php endforeach; ?>

            <?php foreach ($imagenes_cinta as $img): ?>
                <img src="https://tu-dominio.example/<?= htmlspecialchars($img) ?>" onerror="this.style.display='none'">
            <?php endforeach; ?>
        </div>
    </div>

    <!-- VIDEO -->
<div id="contenido">
    <div id="youtubePlayer"></div>
</div>


</div>

<!--  AVISO ABAJO DEL VIDEO  -->
<div id="aviso">
    <span>1 Minuto  IMACOP — 1 Minuto  IMACOP — 1 Minuto  IMACOP — 1 Minuto  IMACOP — 1 Minuto  IMACOP</span>
</div>

<!--  CARRUSEL INFERIOR USANDO lista_banners  -->
<div class="col-md-12" style="margin-bottom:40px; padding:0px;">
  <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
    <!--Indicator -->
    <ol class="carousel-indicadors" style="list-style-type: none;">
        <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
    </ol>
    <!-- Wrapper for slides -->
     <div class="carousel-inner" role="listbox">
        <div class="item active">
            <img style="width:100vw !important;" src="https://tu-dominio.example/Upload/Banners/banner_69b1f3bbd84db7.63700770_banner.jpg" alt="banners">

        </div>
     </div>
    
  </div>
</div>


</main>

<script src="https://www.youtube.com/iframe_api"></script>

<script>
setTimeout(() => {
    document.getElementById('aviso').style.display = 'none';
    document.getElementById('cintaBanners').style.display = 'block';
}, 6000);
</script>
<script>

let videos = [
<?php
foreach ($videos as $v) {

    $url = $v['ruta'];

    if (preg_match('/(youtu\.be\/|watch\?v=|embed\/|shorts\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
        echo '"' . $m[2] . '",';
    }
}
?>
];

let player;
let index = 0;

/* YouTube API se carga */
function onYouTubeIframeAPIReady() {

    if(videos.length === 0) return;

    player = new YT.Player('youtubePlayer', {

        height: '200%',
        width: '200%',
        videoId: videos[0],

        playerVars: {
            autoplay: 1,
            controls: 1,
            rel: 0,
            modestbranding: 1
        },

        events: {
            'onStateChange': onPlayerStateChange
        }

    });

}

/* Cuando termina un video */
function onPlayerStateChange(event) {

    if (event.data === YT.PlayerState.ENDED) {

        index++;

        if(index >= videos.length){
            index = 0;
        }

        player.loadVideoById(videos[index]);

    }

}

</script>

</body>
</html>