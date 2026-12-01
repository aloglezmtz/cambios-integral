<?php include 'header.php'; ?>
<main>
<!-- Hero Carousel Section -->
<section class="relative w-full bg-brand-navy" style="aspect-ratio: 2.5;">
<div class="relative w-full h-full overflow-hidden" id="hero-carousel">
    <?php
            $slideTexts = [
                1 => ['title' => '', 'desc' => ' '],/*Aprovecha <span class="text-brand-red">Ofertas de Locura</span>*/
                2 => ['title' => '', 'desc' => ''],              
                3 => ['title' => '', 'desc' => ''],               
                4 => ['title' => '', 'desc' => ''],               
                5 => ['title' => '', 'desc' => '']              
            ];

            for ($i = 1; $i <= 5; $i++) {
                $opacity = ($i === 1) ? 'opacity-100' : 'opacity-0';
                $zindex = ($i === 1) ? 'z-10' : 'z-0';
                $title = isset($slideTexts[$i]) ? $slideTexts[$i]['title'] : 'Promoción Especial';
                $desc = isset($slideTexts[$i]) ? $slideTexts[$i]['desc'] : '';
                
                echo '
                <div class="carousel-item absolute inset-0 ' . $opacity . ' transition-opacity duration-1000 ' . $zindex . '">
                <img alt="Promo ' . $i . '" class="w-full h-full object-cover" src="assets/img/sliders/' . $i . '.png?v=' . filemtime('assets/img/sliders/' . $i . '.png') . '"/>
                <div class="absolute inset-0 hero-gradient flex items-end">
                <div class="hidden md:block px-margin-desktop py-xl max-w-[1280px] mx-auto w-full text-white">
                <h1 class="font-display-lg text-display-lg mb-4">' . $title . '</h1>
                <p class="font-body-lg text-body-lg max-w-2xl">' . $desc . '</p>
                </div>
                </div>
                </div>';
            }
    ?>
</div>

<!-- Search Bar Overlap -->
<div class="relative mx-auto md:absolute md:bottom-0 md:left-1/2 md:-translate-x-1/2 md:translate-y-1/2 w-full max-w-[1000px] px-margin-mobile z-20 mt-4 md:mt-0">
<form action="publicidad" method="GET" class="bg-white p-6 rounded-xl shadow-xl flex flex-col md:flex-row gap-4 items-center">
<?php
$tiposPromocion = [];
$apiSuccess = false;

$payload = [
    "Request" => [
        "auth" => [
            "user" => "TU_USUARIO",
            "password" => "TU_PASSWORD"
        ]
    ]
];

$ch = curl_init('https://tu-dominio.example/API/Imacoptour/modulos_publicidad_plan_comercial.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Cookie: PHPSESSID=mta8901he1tncn3f055jamkjbq'
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
curl_close($ch);

if ($response) {
    $decoded = json_decode($response, true);
    if (isset($decoded['msg']) && is_array($decoded['msg'])) {
        foreach ($decoded['msg'] as $item) {
            if (isset($item['modulo'])) {
                $tiposPromocion[] = $item['modulo'];
            }
        }
        $apiSuccess = true;
    }
}

if (!$apiSuccess) {
    $tiposPromocion = [
        "Bloqueos con aéreo nacionales",
        "Mundial de futbol 2026",
        "Nacional",
        "WorkShop",
        "Bloqueos",
        "Bodas y celebraciones",
        "Internacional",
        "Cruceros",
        "HOT SALE",
        "Imacop en Accion"
    ];
}


// Obtener Visual Promotions

$payload = 
[
    "Request" => 
    [
        "auth" => 
        [
            "user" => "TU_USUARIO",
            "password" => "TU_PASSWORD"
        ]
    ]
];


$ch = curl_init('https://tu-dominio.example/API/Imacoptour/visualpromotion.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
curl_close($ch);

if ($response) {
    $decoded = json_decode($response, true);
    if (isset($decoded['msg']) && is_array($decoded['msg'])) {
        $visualpromotions = $decoded['msg'];
    }
}






?>
<div class="flex-1 w-full">
    <label class="block text-brand-navy font-label-md mb-2">Tipo de Promoción</label>
    <select name="tipo" class="w-full px-4 py-3 border border-surface-divider rounded-lg focus:ring-2 focus:ring-brand-red focus:border-brand-red outline-none transition-all">
        <option value="">Selecciona una opción</option>
        <?php foreach ($tiposPromocion as $tipo): ?>
            <option value="<?php echo htmlspecialchars($tipo); ?>"><?php echo htmlspecialchars($tipo); ?></option>
        <?php endforeach; ?>
    </select>
</div>


<div class="w-full md:w-48">
<label class="block text-brand-navy font-label-md mb-2">Desde</label>
<input name="fecha_inicio" class="w-full px-4 py-3 border border-surface-divider rounded-lg focus:ring-2 focus:ring-brand-red focus:border-brand-red outline-none transition-all" type="date"/>
</div>
<div class="w-full md:w-48">
<label class="block text-brand-navy font-label-md mb-2">Hasta</label>
<input name="fecha_fin" class="w-full px-4 py-3 border border-surface-divider rounded-lg focus:ring-2 focus:ring-brand-red focus:border-brand-red outline-none transition-all" type="date"/>
</div>
<button type="submit" class="bg-brand-red text-white w-full md:w-auto px-8 py-3 rounded-lg font-headline-sm mt-2 md:mt-7 hover:bg-opacity-90 transition-all shadow-md">BUSCAR</button>
</form>
</div>
</section>
<!-- Spacer for Search Bar -->
<div class="hidden md:block md:h-20"></div>
<!-- Featured Messages / Highlights -->
<section class="md:block py-xl px-margin-desktop max-w-[1280px] mx-auto">
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
<div class="bg-surface-container-low border-l-4 border-brand-red p-8 rounded-xl shadow-sm flex items-center gap-6">
<div class="bg-brand-red/10 p-4 rounded-full">
<span class="material-symbols-outlined text-brand-red text-4xl" style="font-variation-settings: 'FILL' 1;">bolt</span>
</div>
<div>
<h3 class="font-headline-md text-brand-navy">Krazy Deals</h3>
<p class="text-text-secondary">Aprovecha nuestras tarifas relámpago con descuentos de hasta el 45% en hoteles seleccionados.</p>
</div>
</div>
<div class="bg-surface-container-low border-l-4 border-brand-navy p-8 rounded-xl shadow-sm flex items-center gap-6">
<div class="bg-brand-navy/10 p-4 rounded-full">
<span class="material-symbols-outlined text-brand-navy text-4xl" style="font-variation-settings: 'FILL' 1;">calendar_month</span>
</div>
<div>
<h3 class="font-headline-md text-brand-navy">Semana Exclusiva</h3>
<p class="text-text-secondary">Programación especial con beneficios añadidos durante toda esta semana. ¡Reserva ahora!</p>
</div>
</div>
</div>
</section>
<!-- Publicidad Section -->
<section class="py-xl bg-surface-subtle">
<div class="px-margin-desktop max-w-[1280px] mx-auto">
<div class="flex justify-between items-end mb-lg">
<div>
<h2 class="font-headline-lg text-brand-navy mb-2">Plataformas</h2>
<p class="text-text-secondary max-w-xl">Herramientas para Agencias de Viajes.</p>
</div>
</div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
        
            <!-- Card 1 -->
            <div class="bg-white rounded-xl overflow-hidden shadow-md flex flex-col sm:flex-row h-auto sm:h-48 group hover:shadow-lg transition-all duration-300">
                <div class="w-full sm:w-1/3 h-40 sm:h-full overflow-hidden">
                    <img alt="Destinos Nacionales" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="./assets/img/register.png"/>
                </div>
                <div class="w-full sm:w-2/3 p-6 flex flex-col justify-between gap-4">
                    <div>
                    <span class="bg-brand-red text-white px-2 py-0.5 rounded text-[10px] font-bold tracking-widest uppercase">Afiliate</span>
                    <h3 class="font-headline-sm text-brand-navy mt-2">ALTA DE AGENCIAS</h3>
                    <p class="text-body-sm text-text-secondary mt-1">Registra tu agencia en nuestro sistema y disfruta de los beneficios de trabajar con Imacop.</p>
                    </div>
                    <button id="btn-trigger-register" class="text-brand-navy border border-brand-navy rounded-lg px-4 py-2 font-label-md w-fit hover:bg-brand-navy hover:text-white transition-colors">
                        Registrarme
                    </button>
                </div>
            </div>


            <div class="bg-white rounded-xl overflow-hidden shadow-md flex flex-col sm:flex-row h-auto sm:h-48 group hover:shadow-lg transition-all duration-300">
                <div class="w-full sm:w-1/3 h-40 sm:h-full overflow-hidden">
                    <img alt="Salidas Garantizadas" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="./assets/img/gih.png"/>
                </div>
                <div class="w-full sm:w-2/3 p-6 flex flex-col justify-between gap-4">
                    <div>
                        <span class="bg-brand-navy text-white px-2 py-0.5 rounded text-[10px] font-bold tracking-widest uppercase">Plataforma</span>
                        <h3 class="font-headline-sm text-brand-navy mt-2">GUÍA INTERACTIVA DE HOTELES</h3>
                        <p class="text-body-sm text-text-secondary mt-1">Consulta información detallada de tu hotel o destino en nuestro portal hermano.</p>
                    </div>
                    <a target='_blank' href="https://guiainteractivadehoteles.com/" class="text-brand-navy border border-brand-navy rounded-lg px-4 py-2 font-label-md w-fit hover:bg-brand-navy hover:text-white transition-colors">
                        Visitar
                    </a>
                </div>
            </div>


            <div class="bg-white rounded-xl overflow-hidden shadow-md flex flex-col sm:flex-row h-auto sm:h-48 group hover:shadow-lg transition-all duration-300">
                <div class="w-full sm:w-1/3 h-40 sm:h-full overflow-hidden">
                    <img alt="Salidas Garantizadas" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="./assets/img/facturacion.png"/>
                </div>
                <div class="w-full sm:w-2/3 p-6 flex flex-col justify-between gap-4">
                    <div>
                        <span class="bg-brand-navy text-white px-2 py-0.5 rounded text-[10px] font-bold tracking-widest uppercase">Plataforma</span>
                        <h3 class="font-headline-sm text-brand-navy mt-2">Facturación en Linea</h3>
                        <p class="text-body-sm text-text-secondary mt-1">Factura tus pagos, ennuestra plataforma</p>
                    </div>
                    <a target='_blank' href="https://tu-dominio.example/" class="text-brand-navy border border-brand-navy rounded-lg px-4 py-2 font-label-md w-fit hover:bg-brand-navy hover:text-white transition-colors">
                        Visitar
                    </a>
                </div>
            </div>


    </div>
</div>
</section>
<!-- Tools Grid -->
<section class="py-xl px-margin-desktop max-w-[1280px] mx-auto">
<h2 class="font-headline-lg text-brand-navy text-center mb-xl">Herramientas para Agentes</h2>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- Tool 1 -->
<a id="tool-trigger-register" class="group flex flex-col items-center text-center p-8 rounded-xl bg-white border border-surface-divider hover:border-brand-red hover:shadow-xl transition-all duration-300" href="#">
<div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center mb-4 group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
<span class="material-symbols-outlined text-3xl">person_add</span>
</div>
<h4 class="font-headline-sm text-brand-navy mb-2">Alta de agencias</h4>
<p class="text-body-sm text-text-secondary">Únete a nuestra red de socios comerciales hoy mismo.</p>
</a>
<!-- Tool 2 -->
<a class="group flex flex-col items-center text-center p-8 rounded-xl bg-white border border-surface-divider hover:border-brand-red hover:shadow-xl transition-all duration-300" href="mailto:correo@example.com">
    <div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center mb-4 group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
        <span class="material-symbols-outlined text-3xl">mail</span>
    </div>

    <h4 class="font-headline-sm text-brand-navy mb-2">Escríbenos</h4>

    <p class="text-body-sm text-text-secondary">
        Soporte directo y atención personalizada para tus dudas.
    </p>
</a>
<!-- Tool 3 -->
<a target="_blank" href="https://guiainteractivadehoteles.com/" class="group flex flex-col items-center text-center p-8 rounded-xl bg-white border border-surface-divider hover:border-brand-red hover:shadow-xl transition-all duration-300" href="#">
<div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center mb-4 group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
<span class="material-symbols-outlined text-3xl">map</span>
</div>
<h4 class="font-headline-sm text-brand-navy mb-2">Guía Interactiva</h4>
<p class="text-body-sm text-text-secondary">Explora destinos de forma dinámica con nuestra guía digital.</p>
</a>
<!-- Tool 4 -->
<a href="./#visualPromotion" class="group flex flex-col items-center text-center p-8 rounded-xl bg-white border border-surface-divider hover:border-brand-red hover:shadow-xl transition-all duration-300" href="#">
<div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center mb-4 group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
<span class="material-symbols-outlined text-3xl">play_circle</span>
</div>
<h4 class="font-headline-sm text-brand-navy mb-2">Visual Promo</h4>
<p class="text-body-sm text-text-secondary">Videos cortos y cinemáticos promocionales.</p>
</a>
</div>
</section>


<section class="bg-brand-navy py-xl relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/3 h-full opacity-10" style="display:none;">
        <svg class="w-full h-full fill-white" viewbox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path d="M44.7,-76.4C58.1,-69.2,69.2,-58.1,76.4,-44.7C83.7,-31.3,87.1,-15.7,85.2,-0.9C83.4,13.8,76.2,27.7,68.9,41.1C61.7,54.5,54.3,67.3,42.8,74.9C31.3,82.5,15.7,84.9,0.3,84.4C-15,83.9,-30,80.5,-44.2,74C-58.4,67.4,-71.8,57.7,-79.1,44.7C-86.4,31.7,-87.6,15.8,-86.6,0.5C-85.7,-14.8,-82.6,-29.6,-74.6,-42.6C-66.6,-55.6,-53.8,-66.8,-39.8,-73.4C-25.9,-80,-12.9,-82,1.3,-84.3C15.6,-86.6,31.2,-83.6,44.7,-76.4Z" transform="translate(100 100)"></path>
        </svg>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <h2 class="text-white text-2xl font-bold mb-8 text-center">Algunos de Nuestros Aliados</h2>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 pb-20">
           
            
            <div class="bg-white p-4 rounded-lg flex items-center justify-center hover:shadow-xl transition-shadow">
                <img src="./assets/img/logos/diestra.png" alt="Diestra" class="max-h-16 object-contain">
            </div>
            
            <div class="bg-white p-4 rounded-lg flex items-center justify-center hover:shadow-xl transition-shadow">
                <img src="./assets/img/logos/arriva.png" alt="Arriva" class="max-h-16 object-contain">
            </div>
            
           <div class="bg-white p-4 rounded-lg flex items-center justify-center hover:shadow-xl transition-shadow">
                <img src="./assets/img/logos/iberostar.png" alt="Iberostar" class="max-h-16 object-contain">
            </div>
            
            

          
        </div><!-- Menciones Especiales Section -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 pb-20 ">
           
            <div class="bg-white p-4 rounded-lg flex items-center justify-center hover:shadow-xl transition-shadow ">
                <img src="./assets/img/logos/santa_fe.png" alt="Santa Fe" class="max-h-16 object-contain">
            </div>

            <div class="bg-white p-4 rounded-lg flex items-center justify-center hover:shadow-xl transition-shadow ">
                <img src="./assets/img/logos/riu_jalisco.png" alt="Riu" class="max-h-16 object-contain">
            </div>

            <div class="bg-white p-4 rounded-lg flex items-center justify-center hover:shadow-xl transition-shadow">
                <img src="./assets/img/logos/hyatt.png" alt="Hyatt" class="max-h-16 object-contain">
            </div>
        </div>

         <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 pb-20 ">
           
            <div class="bg-white p-4 rounded-lg flex items-center justify-center hover:shadow-xl transition-shadow">
                <img src="./assets/img/logos/xcaret.png" alt="Xcaret" class="max-h-16 object-contain">
            </div>
            
            <div class="bg-white p-4 rounded-lg flex items-center justify-center hover:shadow-xl transition-shadow">
                <img src="./assets/img/logos/marival.jpg" alt="Marival" class="max-h-16 object-contain">
            </div>

             <div class="bg-white p-4 rounded-lg flex items-center justify-center hover:shadow-xl transition-shadow">
                <img src="./assets/img/logos/canto_del_sol.png" alt="Marival" class="max-h-16 object-contain">
            </div>


             
        </div>
    </div>

    <?php
        // Call menciones_especiales.php on load
        $mencionesIndex = [];
        $apiSuccess = false;

        $payloadIndex = [
            "Request" => [
                "auth" => [
                    "user" => "TU_USUARIO",
                    "password" => "TU_PASSWORD"
                ]
            ]
        ];

        $chIndex = curl_init('https://tu-dominio.example/API/Imacoptour/menciones_especiales.php');
        curl_setopt($chIndex, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($chIndex, CURLOPT_POST, true);
        curl_setopt($chIndex, CURLOPT_POSTFIELDS, json_encode($payloadIndex));
        curl_setopt($chIndex, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($chIndex, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($chIndex, CURLOPT_SSL_VERIFYHOST, false);

        $responseIndex = curl_exec($chIndex);
        curl_close($chIndex);

        if ($responseIndex) {
            $decodedIndex = json_decode($responseIndex, true);
            if (isset($decodedIndex['msg']) && is_array($decodedIndex['msg'])) {
                $mencionesIndex = $decodedIndex['msg'];
                $apiSuccess = true;
            }
        }
    ?>

    <section class="py-xl bg-[#f4f6f8]">
        <div class="px-margin-desktop max-w-[1280px] mx-auto">
            <h2 class="text-center font-display-lg text-[40px] text-brand-navy mb-12 font-light">Menciones especiales</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <?php if ($apiSuccess && !empty($mencionesIndex)): ?>
                    <?php foreach ($mencionesIndex as $mencion): 
                        $imgUrl = isset($mencion['ruta']) ? $mencion['ruta'] : (isset($mencion['imagen']) ? $mencion['imagen'] : '');
                        $title = isset($mencion['titulo']) ? $mencion['titulo'] : 'Semana Exclusiva';
                        $desc = isset($mencion['nota']) ? $mencion['nota'] : (isset($mencion['descripcion']) ? $mencion['descripcion'] : 'Descubre los detalles exclusivos de esta promoción.');
                        if (empty($imgUrl)) continue;
                    ?>
                        <!-- Dynamic Mentions Card -->
                        <div class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-shadow">
                            <img src="https://tu-dominio.example/<?php echo htmlspecialchars($imgUrl); ?>" alt="<?php echo htmlspecialchars($title); ?>" class="w-full object-cover" />
                            <div class="p-8 flex-1">
                                <h3 class="font-headline-sm text-[18px] font-bold text-brand-navy mb-4"><?php echo htmlspecialchars($title); ?></h3>
                                <p class="text-text-secondary text-[14px] leading-relaxed">
                                    <?php 
                                        $formattedDesc = htmlspecialchars($desc);
                                        $formattedDesc = str_replace('@', '<br>', $formattedDesc);
                                        $formattedDesc = preg_replace('/#HechosParaViajar/i', '<a href="https://www.facebook.com/imacop.oficial" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline font-bold">#HechosParaViajar</a>', $formattedDesc);
                                        echo $formattedDesc;
                                    ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback premium static cards if API returns no entries or is unreachable -->
                    <!-- Card 1 -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col">
                        <img src="./assets/img/menciones/mencion1.jpeg" alt="Marival Resorts" class="w-full object-cover" />
                        <div class="p-8 flex-1">
                            <h3 class="font-headline-sm text-[18px] font-bold text-brand-navy mb-4">Semana Exclusiva Marival Resorts</h3>
                            <p class="text-text-secondary text-[14px] leading-relaxed">
                                Descubre el lujo, la tranquilidad y el encanto del Pacífico mexicano con esta Semana Exclusiva de Marival Resorts. Vive experiencias únicas en destinos paradisíacos donde el descanso, la naturaleza y el confort se combinan para crear vacaciones inolvidables. Desde la elegancia sofisticada de Armony Marival Resort & Spa Punta de Mita MGallery, hasta el ambiente familiar y divertido de Marival Emotions Resort & Suites, cada propiedad ofrece experiencias diseñadas para diferentes estilos de viaje. Además, disfruta del exclusivo concepto de Marival Distinct Handwritten Collection, ideal para quienes buscan privacidad, lujo y atención personalizada en un entorno espectacular. Relájate frente al mar, disfruta de gastronomía de primer nivel, spas de clase mundial, albercas increíbles y escenarios naturales rodeados de la belleza de Riviera Nayarit y Punta de Mita. Reserva del 25 al 31 de mayo y aprovecha esta oportunidad exclusiva para...
                            </p>
                        </div>
                    </div>
                   
                    <!-- Card 2 -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col">
                        <img src="./assets/img/menciones/mencion2.jpeg" alt="Krystal Grand Puerto Vallarta" class="w-full object-cover" />
                        <div class="p-8 flex-1">
                            <h3 class="font-headline-sm text-[18px] font-bold text-brand-navy mb-4">Krazy Deals - Krystal Grand Puerto Vallarta / The Hacienda</h3>
                            <p class="text-text-secondary text-[14px] leading-relaxed">
                                Haz realidad tus vacaciones soñadas con las promociones exclusivas de Krazy Deals en Krystal Grand Puerto Vallarta y The Hacienda. Disfruta de una escapada inolvidable frente al mar con hasta 25% de descuento y prepárate para viajar en 2026 a uno de los destinos más vibrantes del Pacífico mexicano. Relájate en impresionantes albercas, disfruta de experiencias gastronómicas, acceso a playa y espacios diseñados para el descanso y la diversión. Krystal Grand Puerto Vallarta ofrece un ambiente moderno y familiar con plan todo incluido, mientras que The Hacienda brinda una experiencia más exclusiva y tranquila, ideal para quienes buscan confort y privacidad en un entorno elegante con esencia mexicana. Aprovecha esta oportunidad para descubrir Puerto Vallarta, recorrer su malecón, disfrutar de sus playas y vivir momentos únicos en pareja, familia o con amigos. Reserva del 25 al 31 de mayo y asegura tus próximas...
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
    </section>

    <!-- Tips para el Viajero Section -->
    <section class="py-20 bg-white relative overflow-hidden">
        <!-- Decorative Background Shapes -->
        <div class="absolute right-[8%] top-[12%] w-64 h-64 bg-gray-100/70 rounded-full z-0 pointer-events-none"></div>
        <div class="absolute left-[-5%] top-[35%] w-80 h-80 bg-gray-100/60 rounded-full z-0 pointer-events-none"></div>
        <div class="absolute left-[62%] bottom-[18%] w-24 h-24 bg-gray-100/75 rounded-full z-0 pointer-events-none"></div>
        <div class="absolute right-[5%] bottom-0 w-80 h-[450px] opacity-[0.03] pointer-events-none z-0">
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full fill-current text-gray-800">
                <polygon points="50,0 100,100 0,100"/>
            </svg>
        </div>
        
        <div class="px-margin-desktop max-w-[1280px] mx-auto relative z-10">
            <!-- Header Banner -->
            <div class="bg-[#f4f6f8] py-5 mb-16 text-center rounded-sm">
                <h2 class="text-3xl md:text-4xl font-bold text-brand-navy tracking-wide">Tips para el Viajero</h2>
            </div>
            
            <!-- Content List -->
            <div class="max-w-[1000px] mx-auto flex flex-col gap-16 px-4">
                
                <!-- Tip 1 -->
                <div class="flex gap-6 md:gap-12 items-start">
                    <div class="flex-shrink-0 w-16 md:w-24 flex justify-center pt-1 select-none">
                        <span class="material-symbols-outlined text-brand-red text-5xl md:text-6xl" style="font-variation-settings: 'wght' 300;">map</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-brand-navy font-bold text-[15px] md:text-[17px] tracking-wider mb-2 uppercase">A DONDE IR?</h3>
                        <p class="text-gray-500 text-sm md:text-base leading-relaxed">
                            Una vez que decidas el destino al que irás de vacaciones, toma en cuenta la temporada en la que viajarás, el clima, si habrá demasiados o pocos viajeros, si hay Festividades en la Region, Eventos Etc.
                        </p>
                    </div>
                </div>

                <!-- Tip 2 -->
                <div class="flex gap-6 md:gap-12 items-start">
                    <div class="flex-shrink-0 w-16 md:w-24 flex justify-center pt-1 select-none">
                        <span class="material-symbols-outlined text-brand-red text-5xl md:text-6xl" style="font-variation-settings: 'wght' 300;">flight</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-brand-navy font-bold text-[15px] md:text-[17px] tracking-wider mb-2 uppercase">ESCOGER UN BUEN MOMENTO PARA VIAJAR.</h3>
                        <p class="text-gray-500 text-sm md:text-base leading-relaxed">
                            Cuando el trabajo lo permite, es mejor viajar fuera de temporada vacacional. Los precios son más accesibles y hay mucho menos gente. Ojo! No todos los destinos tienen las mismas temporadas. La primavera y el otoño son excelentes momentos en la mayoría de los destinos.
                        </p>
                    </div>
                </div>

                <!-- Tip 3 -->
                <div class="flex gap-6 md:gap-12 items-start">
                    <div class="flex-shrink-0 w-16 md:w-24 flex justify-center pt-1 select-none">
                        <span class="material-symbols-outlined text-brand-red text-5xl md:text-6xl" style="font-variation-settings: 'wght' 300;">apartment</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-brand-navy font-bold text-[15px] md:text-[17px] tracking-wider mb-2 uppercase">ESCOGER LUGAR DE HOSPEDAJE.</h3>
                        <p class="text-gray-500 text-sm md:text-base leading-relaxed">
                            No siempre hay que buscar lo más barato. Hay que saber gastar el dinero y sacarle provecho. El hotel es quizá la decisión más importante es un viaje. asegúrense de que tenga una buena ubicación y de preferencia tenga alimentos y WiFi incluidos y buena calidad de instalaciones.
                        </p>
                    </div>
                </div>

                <!-- Tip 4 -->
                <div class="flex gap-6 md:gap-12 items-start">
                    <div class="flex-shrink-0 w-16 md:w-24 flex justify-center pt-1 select-none">
                        <span class="material-symbols-outlined text-brand-red text-5xl md:text-6xl" style="font-variation-settings: 'wght' 300;">luggage</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-brand-navy font-bold text-[15px] md:text-[17px] tracking-wider mb-2 uppercase">HACER LA MALETA?</h3>
                        <p class="text-gray-500 text-sm md:text-base leading-relaxed">
                            Toma en cuenta los días en los que estarás De Viaje y organiza tu Ropa y objetos Personales, No olvides empacar siempre un atuendo formal, el traje de baño, sandalias y una chamarra, Medicamentos, aunque creas que no lo vas a ocupar, uno nunca sabe. Revisa antes de meterlos, para no olvidarás nada.
                        </p>
                    </div>
                </div>

                <!-- Tip 5 -->
                <div class="flex gap-6 md:gap-12 items-start">
                    <div class="flex-shrink-0 w-16 md:w-24 flex justify-center pt-1 select-none">
                        <span class="material-symbols-outlined text-brand-red text-5xl md:text-6xl" style="font-variation-settings: 'wght' 300;">redeem</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-brand-navy font-bold text-[15px] md:text-[17px] tracking-wider mb-2 uppercase">SOUVENIRS</h3>
                        <p class="text-gray-500 text-sm md:text-base leading-relaxed">
                            Cuando llevamos un recuerdo hay que tener claro que no es un regalo de cumpleaños, sino un presente de nuestro viaje o del lugar que visitamos. Nuestro consejo es alejarse de los típicos recuerdos baratos y sencillos y buscar algo más original y especial. Algún local que ofrezca ropa que no encontrarás en ningún otro lugar. Artesanía hechas a mano, lo importante es el valor de interes que se le da.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <?php
        $visual_sony = $visualpromotions[0]['ruta_sony']!=""?$visualpromotions[0]['ruta_sony']:"";
        $visual_lg = $visualpromotions[0]['ruta_lg']!=""?$visualpromotions[0]['ruta_lg']:"";
        $id_video = ""
        if($visualpromotions[0]['ruta_visualpromotions']!="")
        {
            parse_str(parse_url($url, PHP_URL_QUERY), $params);
            $id_video = $params['v'];
        }

        if($visualpromotions[0]['fecha']!="")
        {
            $fecha_modificacion = "";
            $array_fecha = explode($visualpromotions[0]['fecha']);

            $mes = "";
            switch($array_fecha[1])
            {
                case "01":
                    $mes = "Enero";
                break;
                case "02":
                    $mes = "Febrero";
                break;
                case "03":
                    $mes = "Marzo";
                break;
                case "04":
                    $mes = "Abril";
                break;
                case "05":
                    $mes = "Mayo";
                break;
                case "06":
                    $mes = "Junio";
                break;
                case "07":
                    $mes = "Julio";
                break;
                case "08":
                    $mes = "Agosto";
                break;
                case "09":
                    $mes = "Septiembre";
                break;
                case "10":
                    $mes = "Octubre";
                break;
                case "11":
                    $mes = "Noviembre";
                break;
                case "12":
                    $mes = "Diciembre";
                break;
            }
            
            $fecha_modificacion = "{$array_fecha[2]} de {$mes} de {$array_fecha[0]}";
        }

    ?>


    <!-- Visual Promotions Banner Section -->
    <section class="py-16 bg-gradient-to-r from-[#95a8b0] to-[#5b6a71]" id="visualPromotion">
        <div class="px-margin-desktop max-w-[1280px] mx-auto flex flex-col md:flex-row items-center justify-between gap-12">
            <div class="md:w-1/2 text-white flex flex-col items-center md:items-end text-center md:text-right">
                <h2 class="font-display-lg text-[48px] mb-4 font-light">Visual Promotions</h2>
                <p class="text-[18px] mb-2 font-medium">
                    Mantén tu pantalla actualizada, descarga el video de<br>
                    promociones destacadas y exhíbelo.
                </p>
                <p class="text-[18px] font-bold mb-8">
                    Actualización: <? $fecha_modificacion ?>
                </p>
                <div class="flex gap-4">
                    <!-- SONY -->
                    <a target="_blank" href="<?= $visual_sony; ?>"  class="px-6 py-2 border-2 border-white rounded-full text-sm font-semibold tracking-wide hover:bg-white hover:text-[#5b6a71] transition-colors">PANTALLA SONY</a>
                    <!-- LG -->
                    <a target="_blank" href="<?= $visual_lg; ?>" class="px-6 py-2 border-2 border-white rounded-full text-sm font-semibold tracking-wide hover:bg-white hover:text-[#5b6a71] transition-colors">LG / SAMSUNG</a>
                </div>
            </div>
            <div class="md:w-1/2 w-full max-w-[500px] md:mr-auto" style="z-index:99;">
                <div class="aspect-video w-full shadow-2xl rounded-sm overflow-hidden border border-black/10">
                    <iframe class="w-full h-full" src="https://www.youtube.com/embed/<?= $id_video; ?>?loop=1&playlist=5hff66rN8A8&rel=0" title="Visual Promotions Video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>

</main>
<?php include 'footer.php'; ?>
