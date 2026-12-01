<?php
/**
 * Calendario Imacop - Estilo Calendario de Escritorio 3D con Espiral (Desk Flip Calendar)
 * Ubicación: mundo_imacop/calendario_imacop/index.php
 */

$configPath = __DIR__ . '/../../App/Configuracion/config.php';
if (file_exists($configPath)) {
    @include_once $configPath;
}

if (!defined('dominio')) {
    define('dominio', '');
}

$agencia = isset($_GET['agencia']) ? intval($_GET['agencia']) : 0;
$mesSeleccionado = isset($_GET['mes']) ? intval($_GET['mes']) : 1; // 1 a 12
$anioSeleccionado = isset($_GET['year']) ? intval($_GET['year']) : 2026;

$meses = array(
    1 => "Enero", 2 => "Febrero", 3 => "Marzo", 4 => "Abril", 5 => "Mayo", 6 => "Junio",
    7 => "Julio", 8 => "Agosto", 9 => "Septiembre", 10 => "Octubre", 11 => "Noviembre", 12 => "Diciembre"
);

$infoMeses = array(
    1 => array("hotel" => "Marival Distinct Luxury", "destino" => "Nuevo Vallarta, Méx.", "gerente" => "Ana Martínez", "puesto" => "Gerente de Ventas", "color" => "#22c55e", "img" => "/CALENDARIO/images/1.jpg", "festivo" => "1 Año Nuevo"),
    2 => array("hotel" => "Krystal Grand Vallarta", "destino" => "Puerto Vallarta, Méx.", "gerente" => "Carlos Ruiz", "puesto" => "Ejecutivo Comercial", "color" => "#ec4899", "img" => "/CALENDARIO/images/2.jpg", "festivo" => "5 Aniv. Constitución"),
    3 => array("hotel" => "Las Palmas by the Sea", "destino" => "Puerto Vallarta, Méx.", "gerente" => "María Chávez", "puesto" => "Gerente de Ventas", "color" => "#8b5cf6", "img" => "/CALENDARIO/images/3.jpg", "festivo" => "21 Natalicio de Juárez"),
    4 => array("hotel" => "Grand Matlali Hills", "destino" => "Riviera Nayarit, Méx.", "gerente" => "Roberto Gómez", "puesto" => "Director de Ventas", "color" => "#ef4444", "img" => "/CALENDARIO/images/4.jpg", "festivo" => "30 Día del Niño"),
    5 => array("hotel" => "Occidental Nuevo Vallarta", "destino" => "Nuevo Vallarta, Méx.", "gerente" => "Laura Fernández", "puesto" => "Gerente de Cuentas", "color" => "#10b981", "img" => "/CALENDARIO/images/5.jpg", "festivo" => "1 Día del Trabajo / 10 Día de las Madres"),
    6 => array("hotel" => "Riu Palace Pacifico", "destino" => "Riviera Nayarit, Méx.", "gerente" => "Fernando Torres", "puesto" => "Gerente Comercial", "color" => "#f59e0b", "img" => "/CALENDARIO/images/6.jpg", "festivo" => "21 Día del Padre"),
    7 => array("hotel" => "Hard Rock Hotel Vallarta", "destino" => "Nuevo Vallarta, Méx.", "gerente" => "Sofia López", "puesto" => "Gerente de Grupos", "color" => "#06b6d4", "img" => "/CALENDARIO/images/7.jpg", "festivo" => "Inicio Temporada Verano"),
    8 => array("hotel" => "Dreams Villamagna", "destino" => "Nuevo Vallarta, Méx.", "gerente" => "Alejandro Silva", "puesto" => "Director Comercial", "color" => "#6366f1", "img" => "/CALENDARIO/images/8.jpg", "festivo" => "Temporada Alta de Verano"),
    9 => array("hotel" => "Barceló Puerto Vallarta", "destino" => "Puerto Vallarta, Méx.", "gerente" => "Patricia Mendoza", "puesto" => "Gerente de Ventas", "color" => "#14b8a6", "img" => "/CALENDARIO/images/9.jpg", "festivo" => "16 Indep. de México"),
    10 => array("hotel" => "Samba Vallarta All Inc.", "destino" => "Nuevo Vallarta, Méx.", "gerente" => "Gabriel Ortiz", "puesto" => "Ejecutivo de Ventas", "color" => "#d97706", "img" => "/CALENDARIO/images/10.jpg", "festivo" => "12 Día de la Raza"),
    11 => array("hotel" => "Crown Paradise Club", "destino" => "Puerto Vallarta, Méx.", "gerente" => "Elena Castro", "puesto" => "Gerente de Ventas", "color" => "#a855f7", "img" => "/CALENDARIO/images/11.jpg", "festivo" => "2 Día de Muertos / 20 Aniv. Revolución"),
    12 => array("hotel" => "Velas Vallarta Resort", "destino" => "Puerto Vallarta, Méx.", "gerente" => "Javier Morales", "puesto" => "Director de Ventas", "color" => "#0284c7", "img" => "/CALENDARIO/images/12.jpg", "festivo" => "25 Navidad"),
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendario de Escritorio IMACOP <?php echo $anioSeleccionado; ?></title>
    <link rel="icon" href="<?php echo dominio; ?>/img/favicon.ico" type="image/x-icon"/>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-red: #c8102e;
            --primary-dark: #0f172a;
            --desk-stand-color: #f8fafc;
            --ring-metallic: linear-gradient(135deg, #d1d5db 0%, #4b5563 50%, #9ca3af 100%);
            
            /* Tamaño de contenedor estricto requerido: 678 x 600 px */
            --canvas-w: 678px;
            --canvas-h: 600px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #e2e8f0;
            color: #1e293b;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        /* Main Workspace Layout */
        .workspace {
            display: flex;
            flex: 1;
            padding: 20px;
            gap: 20px;
            max-width: 1350px;
            margin: 0 auto;
            width: 100%;
            align-items: flex-start;
        }

        /* Left Sidebar Months Menu */
        .sidebar-months {
            width: 240px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
            padding: 16px;
            flex-shrink: 0;
            border: 1px solid #cbd5e1;
        }

        .sidebar-heading {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            margin-bottom: 12px;
            padding-left: 6px;
        }

        .month-item-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 9px 12px;
            border: none;
            background: transparent;
            border-radius: 10px;
            color: #334155;
            font-weight: 600;
            font-size: 0.9rem;
            text-align: left;
            transition: all 0.2s ease;
            cursor: pointer;
            margin-bottom: 4px;
        }

        .month-item-btn:hover {
            background: #f1f5f9;
            color: var(--primary-red);
            transform: translateX(3px);
        }

        .month-item-btn.active {
            background: linear-gradient(135deg, var(--primary-red) 0%, #991b1b 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(200, 16, 46, 0.3);
        }

        .month-item-btn.active i {
            color: white;
        }

        /* 3D Desk Calendar Stage Container */
        .stage-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }

        /* Action bar top */
        .action-bar {
            width: 100%;
            max-width: var(--canvas-w);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .btn-action-back {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #475569;
            padding: 7px 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        }

        .btn-action-back:hover {
            background: #f8fafc;
            color: var(--primary-red);
            border-color: var(--primary-red);
        }

        /* Selector de Vista (Portada Completa vs Fechas vs Dividido) */
        .view-mode-selector {
            display: flex;
            background: #ffffff;
            border-radius: 20px;
            padding: 3px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        .mode-tab-btn {
            border: none;
            background: transparent;
            padding: 5px 14px;
            border-radius: 16px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .mode-tab-btn.active {
            background: var(--primary-red);
            color: white;
            box-shadow: 0 2px 8px rgba(200, 16, 46, 0.3);
        }

        /* 3D DESK STAND STRUCTURE */
        .desk-calendar-3d-wrapper {
            perspective: 1500px;
            width: var(--canvas-w);
            height: var(--canvas-h);
            position: relative;
        }

        /* Standing Tent Base Stand (Base de Escritorio) */
        .desk-stand-base {
            width: 100%;
            height: 100%;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 
                0 25px 50px -12px rgba(0, 0, 0, 0.25),
                0 0 0 1px rgba(0,0,0,0.08);
            position: relative;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Spiral Rings Header Container */
        .spiral-rings-header {
            height: 38px;
            background: #e2e8f0;
            border-bottom: 2px solid #cbd5e1;
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 0 40px;
            position: relative;
            z-index: 30;
            box-shadow: inset 0 -2px 4px rgba(0,0,0,0.05);
        }

        /* Individual Metallic Double Rings */
        .ring-wire {
            width: 14px;
            height: 34px;
            background: var(--ring-metallic);
            border-radius: 8px;
            box-shadow: 
                2px 4px 6px rgba(0,0,0,0.35),
                inset 1px 1px 2px rgba(255,255,255,0.8);
            position: relative;
            margin-top: -12px;
            border: 1px solid #374151;
        }

        .ring-wire::after {
            content: '';
            position: absolute;
            top: 4px;
            left: 3px;
            width: 3px;
            height: 24px;
            background: rgba(255,255,255,0.6);
            border-radius: 4px;
        }

        /* Main Page Leaf Area (Hoja del Mes) */
        .desk-page-leaf {
            flex: 1;
            display: flex;
            background: #ffffff;
            position: relative;
            transform-origin: top center;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.4s ease;
            backface-visibility: hidden;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0,0,0,0.05);
        }

        .desk-page-leaf.flipping {
            transform: rotateX(-120deg);
            opacity: 0;
        }

        /* MODO 1: PORTADA COMPLETA 678 x 600 px */
        .leaf-mode-fullcover {
            width: 100%;
            height: 100%;
            position: relative;
            background: #0f172a;
            display: none;
            overflow: hidden;
        }

        .leaf-mode-fullcover.active {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .fullcover-img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Muestra la imagen de portada de 678x600 px perfectamente */
            position: absolute;
            top: 0;
            left: 0;
        }

        .fullcover-overlay {
            position: relative;
            z-index: 10;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px;
            background: linear-gradient(180deg, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.3) 50%, rgba(0,0,0,0.85) 100%);
        }

        /* MODO 2: DIVIDIDO (FOTO + CALENDARIO DE FECHAS) */
        .leaf-mode-split {
            width: 100%;
            height: 100%;
            display: flex;
        }

        /* Left Side: Photo & Featured Resort Info */
        .page-left-photo {
            width: 48%;
            height: 100%;
            position: relative;
            background: #0f172a;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            border-right: 1px solid #e2e8f0;
        }

        .photo-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
            transition: transform 0.5s ease;
        }

        .photo-overlay {
            position: relative;
            z-index: 10;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 16px;
            background: linear-gradient(180deg, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.3) 40%, rgba(0,0,0,0.85) 100%);
        }

        /* Ribbon Month/Year Badge overlay top left */
        .month-ribbon-badge {
            align-self: flex-start;
            background: rgba(139, 92, 246, 0.95);
            color: white;
            padding: 8px 18px;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
            backdrop-filter: blur(4px);
            text-align: center;
        }

        .month-ribbon-badge .lbl-m {
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            line-height: 1;
            display: block;
        }

        .month-ribbon-badge .lbl-y {
            font-size: 0.85rem;
            opacity: 0.9;
            font-weight: 700;
        }

        .resort-caption-box {
            color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.8);
        }

        .resort-caption-box h4 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.05rem;
            margin-bottom: 2px;
            color: #ffffff;
        }

        .resort-caption-box p {
            font-size: 0.75rem;
            color: #e2e8f0;
            margin-bottom: 8px;
        }

        .manager-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(15, 23, 42, 0.85);
            padding: 5px 12px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.2);
            font-size: 0.72rem;
            color: white;
        }

        /* Right Side: Calendar Dates */
        .page-right-grid {
            width: 52%;
            height: 100%;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #ffffff;
        }

        /* Days Header (D L M M J V S) */
        .grid-days-header {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            font-weight: 800;
            font-size: 0.82rem;
            padding-bottom: 8px;
            border-bottom: 2px solid #e2e8f0;
            margin-bottom: 6px;
        }

        .grid-days-header .col-sun { color: #dc2626; }
        .grid-days-header .col-sat { color: #0284c7; }
        .grid-days-header .col-weekday { color: #334155; }

        /* Main Month Days Matrix */
        .days-matrix {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            grid-template-rows: repeat(5, 1fr);
            gap: 4px;
            flex: 1;
            align-items: center;
        }

        .day-box {
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            color: #1e293b;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.15s ease;
            position: relative;
        }

        .day-box:hover {
            background: #f1f5f9;
            color: var(--primary-red);
        }

        .day-box.is-sun { color: #dc2626; }
        .day-box.is-sat { color: #0284c7; }

        .day-box.other-m {
            color: #cbd5e1;
            cursor: default;
        }

        .day-box.other-m:hover { background: transparent; }

        /* Small Dots for alerts */
        .dot-red {
            width: 6px;
            height: 6px;
            background: #ef4444;
            border-radius: 50%;
            position: absolute;
            bottom: 3px;
        }

        .dot-blue {
            width: 6px;
            height: 6px;
            background: #3b82f6;
            border-radius: 50%;
            position: absolute;
            bottom: 3px;
        }

        /* Bottom Row: Holiday Notes */
        .page-bottom-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            margin-top: 6px;
        }

        .holiday-note {
            font-size: 0.75rem;
            color: #64748b;
            line-height: 1.3;
            font-weight: 600;
        }

        .holiday-note i {
            color: #d97706;
            margin-right: 4px;
        }

        /* BASE STAND FOOTER CON REDES SOCIALES (EXACTO A LA TERCERA IMAGEN) */
        .desk-stand-footer {
            height: 48px;
            background: linear-gradient(90deg, #c58611 0%, #d97706 40%, #b45309 100%);
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            box-shadow: inset 0 2px 4px rgba(255,255,255,0.2), 0 -4px 10px rgba(0,0,0,0.1);
            position: relative;
            z-index: 10;
        }

        .social-link {
            color: #0f172a;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease, color 0.2s ease;
            text-decoration: none;
        }

        .social-link:hover {
            color: #ffffff;
            transform: scale(1.15);
        }

        .footer-domain-text {
            font-family: 'Outfit', sans-serif;
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: 1px;
            color: #0f172a;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-domain-text:hover {
            color: #ffffff;
        }

        /* Responsive */
        @media (max-width: 1000px) {
            .workspace { flex-direction: column; align-items: center; }
            .sidebar-months { width: 100%; max-width: var(--canvas-w); display: flex; overflow-x: auto; }
            .month-item-btn { width: auto; white-space: nowrap; }
        }
    </style>
</head>
<body>

    <!-- Workspace Container -->
    <div class="workspace">

        <!-- Sidebar Meses -->
        <aside class="sidebar-months">
            <div class="sidebar-heading"><i class="fa-solid fa-calendar-check me-2"></i> Seleccionar Mes</div>
            <?php for ($m = 1; $m <= 12; $m++): ?>
                <button class="month-item-btn <?php echo $mesSeleccionado === $m ? 'active' : ''; ?>" onclick="cambiarMes(<?php echo $m; ?>)">
                    <span><i class="fa-regular fa-calendar-minus me-2"></i> <?php echo $meses[$m]; ?></span>
                    <i class="fa-solid fa-chevron-right fs-7 opacity-50"></i>
                </button>
            <?php endfor; ?>
        </aside>

        <!-- Main Stage -->
        <main class="stage-container">

            <!-- Action Bar -->
            <div class="action-bar">
                <button class="btn-action-back" onclick="navMesAnterior()">
                    <i class="fa-solid fa-arrow-left"></i> Mes Anterior
                </button>

                <!-- Tabs Selector de Vista -->
                <div class="view-mode-selector">
                    <button class="mode-tab-btn active" id="tabPortada" onclick="setModoVista('portada')">
                        <i class="fa-solid fa-image"></i> Portada del Mes
                    </button>
                    <button class="mode-tab-btn" id="tabDividido" onclick="setModoVista('dividido')">
                        <i class="fa-solid fa-columns"></i> Mes
                    </button>
                </div>

                <button class="btn-action-back" onclick="navMesSiguiente()">
                    Siguiente Mes <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>

            <!-- 3D DESK FLIP CALENDAR TENT STAND -->
            <div class="desk-calendar-3d-wrapper">
                <div class="desk-stand-base">

                    <!-- Metal Ring Header (Espiral de Anillas) -->
                    <div class="spiral-rings-header">
                        <?php for ($r = 0; $r < 10; $r++): ?>
                            <div class="ring-wire"></div>
                        <?php endfor; ?>
                    </div>

                    <!-- Flip Leaf Page (Hoja del Calendario) -->
                    <div class="desk-page-leaf" id="deskPageLeaf">

                        <!-- MODO 1: PORTADA COMPLETA 678 x 600 px -->
                        <div class="leaf-mode-fullcover active" id="leafFullCover">
                            <img id="imgFullCover" src="/CALENDARIO/images/1.jpg" class="fullcover-img" alt="Portada Completa 678x600">
                            <div class="fullcover-overlay">
                                <div class="month-ribbon-badge" id="badgeRibbonFull">
                                    <span class="lbl-m" id="lblRibbonMesFull">ENERO</span>
                                    <span class="lbl-y"><?php echo $anioSeleccionado; ?></span>
                                </div>
                                <div class="resort-caption-box">
                                    <h4 id="lblHotelNombreFull" class="fs-4">Marival Distinct Luxury</h4>
                                    <p id="lblHotelDestinoFull" class="fs-6"><i class="fa-solid fa-location-dot me-1"></i> Nuevo Vallarta, México</p>
                                    <div class="manager-chip fs-6 py-2 px-3">
                                        <i class="fa-solid fa-user-tie text-warning me-1"></i>
                                        <span id="lblGerenteInfoFull">Ana Martínez - Gerente de Ventas</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- MODO 2: VISTA DIVIDIDA  -->
                        <div class="leaf-mode-split" id="leafSplit" style="display: none;">
                            <!-- Left Column: Photo -->
                            <div class="page-left-photo">
                                <img id="imgHotelPhoto" src="/CALENDARIO/images/1.jpg" class="photo-img" alt="Hotel Portada">
                                <div class="photo-overlay">
                                    <div class="month-ribbon-badge" id="badgeRibbon">
                                        <span class="lbl-m" id="lblRibbonMes">ENERO</span>
                                        <span class="lbl-y"><?php echo $anioSeleccionado; ?></span>
                                    </div>
                                    <div class="resort-caption-box">
                                        <h4 id="lblHotelNombre">Marival Distinct Luxury</h4>
                                        <p id="lblHotelDestino"><i class="fa-solid fa-location-dot me-1"></i> Nuevo Vallarta, México</p>
                                        <div class="manager-chip">
                                            <i class="fa-solid fa-user-tie text-warning"></i>
                                            <span id="lblGerenteInfo">Ana Martínez - Gerente de Ventas</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                         
                            <div class="page-right-grid">
                                <div class="grid-days-header">
                                    <div class="col-sun">D</div>
                                    <div class="col-weekday">L</div>
                                    <div class="col-weekday">M</div>
                                    <div class="col-weekday">M</div>
                                    <div class="col-weekday">J</div>
                                    <div class="col-weekday">V</div>
                                    <div class="col-sat">S</div>
                                </div>
                                <div class="days-matrix" id="daysMatrix"></div>
                                <div class="page-bottom-row">
                                    <div class="holiday-note" id="lblHolidayNote">
                                        <i class="fa-solid fa-star"></i> <span id="txtHoliday">1 Año Nuevo</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!--REDES SOCIALES  -->
                    <div class="desk-stand-footer">
                        <!-- Red Social Facebook) -->
                        <a href="https://facebook.com/imacoptour" target="_blank" class="social-link" title="Facebook Imacop">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>

                        <!-- Pagina -->
                        <a href="https://www.imacoptour.com" target="_blank" class="footer-domain-text">
                            www.imacoptour.com
                        </a>

                        <!-- Red Social (TikTok) -->
                        <a href="https://tiktok.com/@imacoptour" target="_blank" class="social-link" title="TikTok Imacop">
                            <i class="fa-brands fa-tiktok"></i>
                        </a>
                    </div>

                </div>
            </div>

        </main>
    </div>

    <!-- Modal Detalle del Día -->
    <div class="modal fade" id="modalDiaDetalle" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-dark text-white rounded-top-4">
                    <h5 class="modal-title font-outfit fw-bold" id="modalTitulo"><i class="fa-solid fa-calendar-day text-warning me-2"></i> Detalles de la Fecha</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4" id="modalBody"></div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const infoMeses = <?php echo json_encode($infoMeses); ?>;
        const nombresMeses = [
            "", "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
            "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
        ];

        let mesActual = <?php echo $mesSeleccionado; ?>;
        let anioActual = <?php echo $anioSeleccionado; ?>;
        let modoVistaActual = 'portada'; // 'portada' o 'dividido'

        const leafPage = document.getElementById('deskPageLeaf');
        const leafFullCover = document.getElementById('leafFullCover');
        const leafSplit = document.getElementById('leafSplit');
        const imgFullCover = document.getElementById('imgFullCover');
        const lblRibbonMesFull = document.getElementById('lblRibbonMesFull');
        const badgeRibbonFull = document.getElementById('badgeRibbonFull');
        const lblHotelNombreFull = document.getElementById('lblHotelNombreFull');
        const lblHotelDestinoFull = document.getElementById('lblHotelDestinoFull');
        const lblGerenteInfoFull = document.getElementById('lblGerenteInfoFull');

        const imgHotelPhoto = document.getElementById('imgHotelPhoto');
        const lblRibbonMes = document.getElementById('lblRibbonMes');
        const badgeRibbon = document.getElementById('badgeRibbon');
        const lblHotelNombre = document.getElementById('lblHotelNombre');
        const lblHotelDestino = document.getElementById('lblHotelDestino');
        const lblGerenteInfo = document.getElementById('lblGerenteInfo');
        const daysMatrix = document.getElementById('daysMatrix');
        const txtHoliday = document.getElementById('txtHoliday');

        document.addEventListener('DOMContentLoaded', () => {
            renderizarMes(mesActual);
        });

        function setModoVista(modo) {
            modoVistaActual = modo;
            document.getElementById('tabPortada').classList.toggle('active', modo === 'portada');
            document.getElementById('tabDividido').classList.toggle('active', modo === 'dividido');
            
            animarVolteoPagina(() => {
                if (modo === 'portada') {
                    leafFullCover.style.display = 'flex';
                    leafFullCover.classList.add('active');
                    leafSplit.style.display = 'none';
                } else {
                    leafFullCover.style.display = 'none';
                    leafFullCover.classList.remove('active');
                    leafSplit.style.display = 'flex';
                }
            });
        }

        function cambiarMes(m) {
            if (m === mesActual) return;
            animarVolteoPagina(() => {
                mesActual = m;
                renderizarMes(mesActual);
                actualizarSidebar();
            });
        }

        function navMesSiguiente() {
            let n = mesActual < 12 ? mesActual + 1 : 1;
            cambiarMes(n);
        }

        function navMesAnterior() {
            let p = mesActual > 1 ? mesActual - 1 : 12;
            cambiarMes(p);
        }

        function animarVolteoPagina(callback) {
            leafPage.classList.add('flipping');
            setTimeout(() => {
                callback();
                leafPage.classList.remove('flipping');
            }, 300);
        }

        function renderizarMes(m) {
            const info = infoMeses[m];
            
            // Portada Completa 678x600 px
            imgFullCover.src = info.img;
            imgFullCover.onerror = function() {
                this.src = `https://picsum.photos/seed/imacopdesk${m}/678/600`;
            };
            lblRibbonMesFull.textContent = nombresMeses[m].toUpperCase();
            badgeRibbonFull.style.background = info.color;
            lblHotelNombreFull.textContent = info.hotel;
            lblHotelDestinoFull.innerHTML = `<i class="fa-solid fa-location-dot me-1"></i> ${info.destino}`;
            lblGerenteInfoFull.textContent = `${info.gerente} - ${info.puesto}`;

            // Vista Dividida
            imgHotelPhoto.src = info.img;
            imgHotelPhoto.onerror = function() {
                this.src = `https://picsum.photos/seed/imacopdesk${m}/400/600`;
            };
            lblRibbonMes.textContent = nombresMeses[m].toUpperCase();
            badgeRibbon.style.background = info.color;
            lblHotelNombre.textContent = info.hotel;
            lblHotelDestino.innerHTML = `<i class="fa-solid fa-location-dot me-1"></i> ${info.destino}`;
            lblGerenteInfo.textContent = `${info.gerente} - ${info.puesto}`;
            txtHoliday.textContent = info.festivo;

            // Renderizar Grid Principal
            renderGridMatriz(m, anioActual);
        }

        function renderGridMatriz(mes, anio) {
            daysMatrix.innerHTML = '';
            
            const primerDia = new Date(anio, mes - 1, 1);
            let diaSemanaInicio = primerDia.getDay(); // 0 = Domingo
            const totalDiasMes = new Date(anio, mes, 0).getDate();
            const totalDiasMesPrev = new Date(anio, mes - 1, 0).getDate();

            // Celdas mes anterior
            for (let i = diaSemanaInicio - 1; i >= 0; i--) {
                const dayBox = document.createElement('div');
                dayBox.className = 'day-box other-m';
                dayBox.textContent = totalDiasMesPrev - i;
                daysMatrix.appendChild(dayBox);
            }

            // Celdas mes actual
            for (let d = 1; d <= totalDiasMes; d++) {
                const dateObj = new Date(anio, mes - 1, d);
                const dayOfWeek = dateObj.getDay(); // 0 = Sun, 6 = Sat

                const dayBox = document.createElement('div');
                dayBox.className = 'day-box';
                if (dayOfWeek === 0) dayBox.classList.add('is-sun');
                if (dayOfWeek === 6) dayBox.classList.add('is-sat');
                dayBox.textContent = d;

                // Alertas / Burbujas simulación
                const tieneAlertaRoja = (d % 7 === 2 || d % 11 === 0);
                const tieneNotaAzul = (d % 5 === 0);

                if (tieneAlertaRoja) {
                    const dot = document.createElement('div');
                    dot.className = 'dot-red';
                    dayBox.appendChild(dot);
                } else if (tieneNotaAzul) {
                    const dot = document.createElement('div');
                    dot.className = 'dot-blue';
                    dayBox.appendChild(dot);
                }

                dayBox.onclick = () => verDetalle(d, tieneAlertaRoja, tieneNotaAzul);
                daysMatrix.appendChild(dayBox);
            }

            // Completar cuadrícula 35 celdas
            const celdasUsadas = diaSemanaInicio + totalDiasMes;
            const celdasRestantes = (celdasUsadas <= 35) ? (35 - celdasUsadas) : (42 - celdasUsadas);

            for (let s = 1; s <= celdasRestantes; s++) {
                const dayBox = document.createElement('div');
                dayBox.className = 'day-box other-m';
                dayBox.textContent = s;
                daysMatrix.appendChild(dayBox);
            }
        }

        function verDetalle(dia, red, blue) {
            const modalTitulo = document.getElementById('modalTitulo');
            const modalBody = document.getElementById('modalBody');

            modalTitulo.innerHTML = `<i class="fa-solid fa-calendar-day text-warning me-2"></i> ${dia} de ${nombresMeses[mesActual]} ${anioActual}`;

            let html = `
                <div class="mb-3 p-3 bg-light rounded-3 border">
                    <h6 class="fw-bold text-dark mb-1"><i class="fa-solid fa-hotel text-primary me-2"></i> Hotel Asignado</h6>
                    <p class="mb-0 text-muted fs-7">${infoMeses[mesActual].hotel} - ${infoMeses[mesActual].destino}</p>
                </div>
            `;

            if (red) {
                html += `
                    <div class="alert alert-danger d-flex align-items-center gap-3 rounded-3" role="alert">
                        <i class="fa-solid fa-circle-exclamation fs-3"></i>
                        <div>
                            <strong>Tiempo Límite Activo</strong>
                            <p class="mb-0 fs-7">Tienes reservas con tiempo límite para esta fecha.</p>
                        </div>
                    </div>
                `;
            }

            if (blue) {
                html += `
                    <div class="alert alert-primary d-flex align-items-center gap-3 rounded-3" role="alert">
                        <i class="fa-solid fa-note-sticky fs-3"></i>
                        <div>
                            <strong>Nota Registrada</strong>
                            <p class="mb-0 fs-7">Tarifario especial y promociones aplicables.</p>
                        </div>
                    </div>
                `;
            }

            if (!red && !blue) {
                html += `
                    <div class="text-center text-muted py-3">
                        <i class="fa-regular fa-circle-check text-success fs-1 mb-2"></i>
                        <p class="mb-0">Día sin vencimientos ni notas especiales.</p>
                    </div>
                `;
            }

            modalBody.innerHTML = html;
            const modal = new bootstrap.Modal(document.getElementById('modalDiaDetalle'));
            modal.show();
        }

        function actualizarSidebar() {
            document.querySelectorAll('.month-item-btn').forEach((btn, idx) => {
                if (idx + 1 === mesActual) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') navMesSiguiente();
            if (e.key === 'ArrowLeft') navMesAnterior();
        });
    </script>
</body>
</html>
