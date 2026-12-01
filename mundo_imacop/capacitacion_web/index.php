<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capacitación Plataforma IMACOP</title>

    <style>

        *{
        box-sizing:border-box;
        margin:0;
        padding:0;
        }

        body{
        font-family:Arial, Helvetica, sans-serif;
        background:#0f172a;
        color:white;
        }

        /* HEADER */

        header{
        background:#020617;
        padding:15px 20px;
        display:flex;
        align-items:center;
        justify-content:space-between;
        }

        header h1{
        font-size:18px;
        }

        /* BOTON MENU */

        .menuBtn{
        font-size:22px;
        cursor:pointer;
        display:none;
        }

        /* LAYOUT */

        .container{
        display:flex;
        height:calc(100vh - 60px);
        }

        /* SIDEBAR */

        .sidebar{
        width:320px;
        background:#020617;
        overflow-y:auto;
        border-right:1px solid #1e293b;
        transition:0.3s;
        }

        .videoItem{
        padding:14px 16px;
        border-bottom:1px solid #1e293b;
        cursor:pointer;
        transition:all .25s ease;
        font-size:14px;
        }

        .videoItem:hover{
        background:#1e293b;
        }

        .videoItem.active{
        background:#2563eb;
        }

        /* VIDEO AREA */

        .videoArea{
        flex:1;
        padding:10px;
        display:flex;
        flex-direction:column;
        justify-content:center;
        align-items:center;
        height:100%;
        }

        video{
        width:100%;
        height:calc(100vh - 160px);
        object-fit:contain;
        border-radius:10px;
        }

        .videoTitle{
        margin-top:15px;
        font-size:18px;
        text-align:center;
        }

        .playBtn{
        margin-top:15px;
        padding:10px 20px;
        background:#22c55e;
        border:none;
        color:white;
        font-size:15px;
        border-radius:6px;
        cursor:pointer;
        transition:.3s;
        }

        .playBtn:hover{
        background:#16a34a;
        }

        /* ANIMACION */

        @keyframes fade{
        from{opacity:0; transform:translateY(10px);}
        to{opacity:1; transform:translateY(0);}
        }

        /* MOBILE */

        @media(max-width:900px){

        .menuBtn{
        display:block;
        }

        .sidebar{
        position:fixed;
        left:-320px;
        top:60px;
        height:100%;
        z-index:10;
        }

        .sidebar.show{
        left:0;
        }

        .container{
        flex-direction:column;
        }

        .videoArea{
        padding:15px;
        }

        video{
        max-height:50vh;
        }

        }

    </style>
</head>

<body>

        <header>

            <div class="menuBtn" onclick="toggleMenu()">
            ☰
            </div>

            <h1>Capacitación Plataforma IMACOP</h1>

        </header>

        <div class="container">

            <div class="sidebar" id="sidebar"></div>

            <div class="videoArea">

                <video id="player" controls>
                <source id="sourceVideo" src="https://tu-dominio.example/capacitacion_web/1.mp4" type="video/mp4">
                </video>

                <div class="videoTitle" id="tituloVideo">
                1.- liga de acceso a la plataforma
                </div>

                <button class="playBtn" onclick="reproducirVideo()">
                ▶ Reproducir
                </button>

            </div>

        </div>

        <script>

               const videos = [
                    {titulo:"Liga de acceso a la plataforma", archivo:"1.mp4"},
                    {titulo:"Inicio de sesión", archivo:"2.mp4"},
                    {titulo:"Recuperación de contraseña", archivo:"3.mp4"},
                    {titulo:"Pantalla principal", archivo:"4.mp4"},
                    {titulo:"Mundo imacop", archivo:"5.mp4"},
                    {titulo:"Motor de búsqueda", archivo:"6.mp4"},
                    {titulo:"Proceso de Cotización", archivo:"99.mp4"},
                    {titulo:"Reservación en Tiempo Limite", archivo:"98.mp4"},
                    {titulo:"Reservación en cargos", archivo:"7.mp4"},
                    {titulo:"Reservación descuentos de color", archivo:"8.mp4"},
                    {titulo:"Reservación de bloqueos", archivo:"97.mp4"},
                    {titulo:"Reportes mis compras en tiempo limite", archivo:"9.mp4"},
                    {titulo:"Extensión de tiempo limite", archivo:"10.mp4"},
                    {titulo:"Generación de liga de pago", archivo:"11.mp4"},
                    {titulo:"Reporte de pago", archivo:"12.mp4"},
                    {titulo:"Descargar cupón y recibo de compra", archivo:"13.mp4"},
                    {titulo:"Cancelación de reservación", archivo:"14.mp4"},
                    {titulo:"Alta de agentes", archivo:"15.mp4"}
                ];
                const baseURL="https://tu-dominio.example/capacitacion_web/";
                const lista=document.getElementById("sidebar");

                videos.forEach((video,index)=>{
                    let numero=index+1;
                    let div=document.createElement("div");
                    div.className="videoItem";
                    div.innerHTML=numero+".- "+video.titulo;
                    div.onclick=function(){
                    cargarVideo(video,numero,div);
                    }
                    lista.appendChild(div);
                });

                function cargarVideo(video,numero,elemento){

                    const player=document.getElementById("player");

                    player.style.opacity="0";

                    setTimeout(()=>{

                    document.getElementById("sourceVideo").src=baseURL+video.archivo;

                    player.load();

                    document.getElementById("tituloVideo").innerText=numero+".- "+video.titulo;

                    player.style.opacity="1";

                    },200);

                    document.querySelectorAll(".videoItem").forEach(el=>{
                    el.classList.remove("active");
                    });

                    elemento.classList.add("active");
                    document.getElementById("sidebar").classList.remove("show");

                }

                function reproducirVideo(){

                document.getElementById("player").play();

                }

                function toggleMenu(){

                document.getElementById("sidebar").classList.toggle("show");

                }

        </script>

    </body>
</html>