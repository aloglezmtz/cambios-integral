<?php
/**

/* ============================================================
 * 1) CONFIGURACIÓN — único bloque que hay que ajustar
 * ============================================================ */
$um_cfg = [
    'titulo'    => '1 Minuto con Imacop',
    'subtitulo' => 'Las promociones de la semana, en un video corto.',
+
    'img' => ['tabla' => 'carga_de_imagenes', 'col_id' => 'id_imagen', 'col_ruta' => 'ruta', 'col_ini' => 'fecha_inicio', 'col_fin' => 'fecha_final'],

    'vid' => ['tabla' => 'video_1_minuto', 'col_id' => 'id_visual', 'col_ruta' => 'ruta', 'col_ini' => 'fecha_inicio', 'col_fin' => 'fecha_final'],

    'ratio' => '16/9',

    // Si ningún video está vigente hoy: 'ultimo' = muestra el más reciente cargado, 'vacio' = muestra el aviso
    'video_sin_vigente' => 'ultimo',

    // Qué hacer cuando NO hay imágenes vigentes 

    'sin_vigentes' => 'vacio',
    'ultimas_max'  => 6,

    'base_url' => '/',

    // (cristal) 

    'fondo' => [
        'modo'    => 'color',   
        'paleta'  => 'claro',   
        'color'   => '',        
        'brillos' => true,      
        
    ],

    // ── CARRUSEL DE PROMOCIONES ──────────────────────────────────────────────────
    'promo_auto'    => true,    // true = las promociones giran solas, false = solo con los botones
    'promo_segundos'=> 2,       
    'promo_directo' => true,    

    'standalone' => true,
];

/* ============================================================
 * UTILIDADES COMUNES (no hace falta tocar)
 * ============================================================ */
$um_e     = static fn ($s): string => htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$um_hoy   = date('Y-m-d');
$um_vacia = static fn ($f): bool => $f === null || $f === '' || strpos((string) $f, '0000-00-00') === 0;
$um_dia   = static fn ($f): string => substr(trim((string) $f), 0, 10);   // compara solo AAAA-MM-DD, aunque la BD guarde datetime
$um_yt    = '~(?:v=|youtu\.be/|/embed/|/shorts/|/live/)([A-Za-z0-9_-]{11})~';
/* Formato del video: true = vertical, false = horizontal, null = automático.*/
$um_fmt = static function (string $url): ?bool {
    if (preg_match('~#(vertical|horizontal)\b~i', $url, $x)) return strtolower($x[1]) === 'vertical';
    return strpos($url, '/shorts/') !== false ? true : null;
};
$um_dbg   = [];      // diagnóstico: se ve con ?debug=1
$um_aviso = '';

/* Crud puede devolver la lista directa o dentro de ['data'] — aceptamos las dos */
$um_filas = static function ($r): array {
    if (!is_array($r)) return [];
    if (isset($r['data']) && is_array($r['data'])) $r = $r['data'];
    return array_values(array_filter($r, 'is_array'));
};
$um_ruta = static fn (string $r): string => preg_match('~^(https?:)?//~i', $r) ? $r
    : rtrim((string) $um_cfg['base_url'], '/') . '/' . ltrim($r, '/');
$um_meses = ['ene','feb','mar','abr','may','jun','jul','ago','sep','oct','nov','dic'];
$um_corta = static function ($f) use ($um_meses): string {
    return ($t = strtotime((string) $f)) ? date('j', $t) . ' ' . $um_meses[(int) date('n', $t) - 1] : '';
};

/* ---------- Conexión: carga la configuración (Crud) si la página se abre sola ---------- */
if (!class_exists('Crud')) {
    $um_rutas = [
        rtrim((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''), '/') . '/App/Configuracion/config.php',
        __DIR__ . '/../../App/Configuracion/config.php',
        __DIR__ . '/../../../App/Configuracion/config.php',
    ];
    foreach ($um_rutas as $um_r) {
        if (!is_file($um_r)) continue;
        ob_start();
        try { require_once $um_r; } catch (Throwable $ex) { $um_dbg[] = 'config.php: ' . $ex->getMessage(); }
        ob_end_clean();
        break;
    }
}
$um_crud_ok = class_exists('Crud');
if (!$um_crud_ok) { $um_aviso = 'Crud no está cargado: no se encontró App/Configuracion/config.php.'; $um_dbg[] = $um_aviso; }

/* ---------- Fondo: color fijo o foto, siempre con cristal ---------- */
$um_paletas = [                    // [color base, brillo secundario]
    'claro'   => ['#eef1f8', '#fda4af'],
    'perla'   => ['#e8eef8', '#93c5fd'],
    'rosa'    => ['#fdecef', '#fda4af'],
    'noche'   => ['#0f172a', '#2563eb'],
    'grafito' => ['#121212', '#64748b'],
    'vino'    => ['#1b0a14', '#be185d'],
    'mar'     => ['#071f2b', '#0891b2'],
    'bosque'  => ['#0b1f17', '#059669'],
];
$um_f = (array) $um_cfg['fondo'];
$um_modo = in_array($_GET['fondo'] ?? '', ['color', 'imagen'], true) ? $_GET['fondo'] : (string) ($um_f['modo'] ?? 'color');
$um_pal  = isset($um_paletas[$_GET['paleta'] ?? '']) ? $_GET['paleta'] : (string) ($um_f['paleta'] ?? 'claro');
$um_pal  = $um_paletas[$um_pal] ?? $um_paletas['claro'];
$um_bg   = preg_match('/^#[0-9a-f]{6}$/i', (string) ($um_f['color'] ?? '')) ? $um_f['color'] : $um_pal[0];
$um_claro = ((hexdec(substr($um_bg, 1, 2)) * 299 + hexdec(substr($um_bg, 3, 2)) * 587 + hexdec(substr($um_bg, 5, 2)) * 114) / 1000) > 150;   // fondo claro → cristal blanco y texto oscuro
$um_img  = trim((string) ($um_f['imagen'] ?? ''));
if ($um_modo === 'imagen' && $um_img === '') $um_modo = 'color';        // sin foto configurada → color fijo
$um_blur = max(6, min(28, (int) ($um_f['cristal'] ?? 14)));
$um_glow = !empty($um_f['brillos']);
$um_bgstyle = '--um-bg:' . $um_bg . ';--um-glow2:' . $um_pal[1] . ';--um-blur:' . $um_blur . 'px;';
/* ============================================================
 * 2) DATOS — mismo Crud del admin; si algo falla, no rompe la página
 * ============================================================ */
$um_promos = []; $um_video_id = ''; $um_video_fin = ''; $um_vertical = false; $um_vencidas = false;
$um_nuevo_dias = 2; $um_pronto_dias = 3;

if ($um_crud_ok) {
    try {                                                   // imágenes
        $c = $um_cfg['img'];
        $crud = new Crud();
        $res  = $crud->select('*')->from($c['tabla'])->order("{$c['col_id']} DESC")->execute();
        $todas = $um_filas($res ? $crud->listar($res) : []);
        $vig = []; $ven = [];
        foreach ($todas as $r) {
            $ruta = trim((string) ($r[$c['col_ruta']] ?? ''));
            if ($ruta === '') continue;
            $ini = $r[$c['col_ini']] ?? null; $fin = $r[$c['col_fin']] ?? null;
            $ini = $um_vacia($ini) ? '' : $um_dia($ini); $fin = $um_vacia($fin) ? '' : $um_dia($fin);
            $rl = array_change_key_case($r, CASE_LOWER);
            $item = ['id' => $r[$c['col_id']] ?? '', 'creada' => (string) ($rl['fecha_creacion'] ?? ''), 'src' => $um_ruta($ruta), 'ini' => $um_vacia($ini) ? '' : (string) $ini, 'fin' => $um_vacia($fin) ? '' : (string) $fin];
            $caducada = ($item['fin'] !== '' && $item['fin'] < $um_hoy) || ($item['ini'] !== '' && $item['ini'] > $um_hoy);
            if ($caducada) $ven[] = $item; else $vig[] = $item;
        }
        /* Prioridad: lo subido en los últimos 7 días va primero y lleva la etiqueta "Esta semana" */
        $um_lim = strtotime('-7 days');
        foreach ($vig as $k => $it) $vig[$k]['semana'] = !$um_vacia($it['creada']) && ($t = strtotime($it['creada'])) && $t >= $um_lim;
        usort($vig, static fn ($a, $b) => (int) $b['semana'] <=> (int) $a['semana']);
        $um_promos = $vig;
        if (!$vig && $ven && $um_cfg['sin_vigentes'] === 'ultimas') { $um_promos = array_slice($ven, 0, max(1, (int) $um_cfg['ultimas_max'])); $um_vencidas = true; }
        $um_dbg[] = sprintf('%s: %d fila(s) con ruta, %d vigente(s) hoy (%s), %d vencida(s)', $c['tabla'], count($vig) + count($ven), count($vig), $um_hoy, count($ven));
    } catch (Throwable $ex) { $um_dbg[] = 'imágenes: ' . $ex->getMessage(); $um_aviso = 'No se pudieron leer las imágenes.'; }

    try {                                                   // video
        $v = $um_cfg['vid'];
        $crud = new Crud();
        $res  = $crud->select('*')->from($v['tabla'])->order("{$v['col_id']} DESC")->execute();
        $filas = $um_filas($res ? $crud->listar($res) : []);
        $um_dbg[] = sprintf('%s: %d fila(s)', $v['tabla'], count($filas));
        $um_cand = null;   // plan B: el link más reciente aunque su vigencia haya pasado
        foreach ($filas as $r) {
            $url = (string) ($r[$v['col_ruta']] ?? '');
            if (!preg_match($um_yt, $url, $m)) { $um_dbg[] = 'video: fila ' . ($r[$v['col_id']] ?? '?') . ' sin link de YouTube válido: "' . $url . '"'; continue; }
            $ini = $r[$v['col_ini']] ?? null; $fin = $r[$v['col_fin']] ?? null;
            $ini = $um_vacia($ini) ? '' : $um_dia($ini); $fin = $um_vacia($fin) ? '' : $um_dia($fin);
            $fila_ok = ['id' => $m[1], 'vertical' => $um_fmt($url) === true, 'fin' => $fin];
            if (($ini !== '' && $ini > $um_hoy) || ($fin !== '' && $fin < $um_hoy)) {
                $um_dbg[] = 'video: fila ' . ($r[$v['col_id']] ?? '?') . " fuera de vigencia ($ini → $fin), hoy $um_hoy";
                if ($um_cand === null) $um_cand = $fila_ok;
                continue;
            }
            $um_video_id = $fila_ok['id']; $um_vertical = $fila_ok['vertical']; $um_video_fin = $fila_ok['fin'];
            break;
        }
        if ($um_video_id === '' && $um_cand !== null && ($um_cfg['video_sin_vigente'] ?? 'ultimo') === 'ultimo') {
            $um_video_id = $um_cand['id']; $um_vertical = $um_cand['vertical']; $um_video_fin = '';
            $um_dbg[] = 'video: no hay vigente hoy; se muestra el más reciente (video_sin_vigente = ultimo)';
        }
        if ($um_video_id === '' && $filas) $um_dbg[] = 'video: hay filas pero ninguna vigente hoy con un link de YouTube válido (revisa fechas y la columna "' . $v['col_ruta'] . '")';
    } catch (Throwable $ex) { $um_dbg[] = 'video: ' . $ex->getMessage(); }
}
if (preg_match('~^(\d{1,2})/(\d{1,2})$~', (string) $um_cfg['ratio'], $m) && (int) $m[1] < (int) $m[2]) $um_vertical = true;
$um_ratio = $um_vertical ? '9/16' : (preg_match('~^\d{1,2}/\d{1,2}$~', (string) $um_cfg['ratio']) ? $um_cfg['ratio'] : '16/9');

/* Etiquetas por promoción: "Hasta el 20 oct", "¡Último día!", "Vence en 2 días" */
$um_etq = static function (array $p) use ($um_hoy, $um_corta, $um_pronto_dias): array {
    if ($p['fin'] === '') return ['', ''];
    $d = (int) round((strtotime($p['fin']) - strtotime($um_hoy)) / 86400);
    if ($d < 0)  return ['Vencida', ''];
    if ($d === 0) return ['¡Último día!', 'hot'];
    if ($d <= $um_pronto_dias) return ['Vence en ' . $d . ($d === 1 ? ' día' : ' días'), 'hot'];
    return ['Hasta el ' . $um_corta($p['fin']), ''];
};

/* ============================================================
 * 3) PÁGINA
 * ============================================================ */
if ($um_cfg['standalone']): ?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $um_e($um_cfg['titulo']) ?></title></head>
<body style="margin:0;background:transparent">
<?php endif; ?>
<?php if ($um_aviso !== ''): ?><!-- imacop: <?= $um_e($um_aviso) ?> --><?php endif; ?>

<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
<style>
/* CSS propio y aislado en #um: no depende de Tailwind ni toca Bootstrap/portal */
#um{--um-red:#C4161C;--um-red2:#E11D48;--um-line:rgba(255,255,255,.15);--um-t2:rgba(255,255,255,.72);
    font-family:Inter,system-ui,-apple-system,'Segoe UI',sans-serif;color:#fff;padding:clamp(6px,1.2vw,14px);line-height:1.45}
#um,#um *,#um *::before,#um *::after{box-sizing:border-box}
#um h2,#um p,#um ul{margin:0;padding:0}#um ul{list-style:none}#um a{text-decoration:none;color:inherit}
#um button{font:inherit;color:inherit;cursor:pointer;border:0;background:none;padding:0}
#um img{display:block;max-width:100%}
#um :focus-visible{outline:2px solid #fff;outline-offset:2px}

/* ── Escenario ── */
#um .um-stage{position:relative;isolation:isolate;overflow:hidden;border-radius:28px;background:var(--um-bg);
  padding:clamp(14px,3vw,36px);box-shadow:0 24px 60px -24px rgba(5,8,20,.85),inset 0 0 0 1px rgba(255,255,255,.08)}
#um .um-bgimg{position:absolute;inset:-20px;z-index:-3;background-size:cover;background-position:center;filter:saturate(1.1)}
#um .um-veil{position:absolute;inset:0;z-index:-2;background:linear-gradient(180deg,rgba(6,9,20,.50),rgba(6,9,20,.22) 45%,rgba(6,9,20,.62))}
#um .um-glows{position:absolute;inset:0;z-index:-2;overflow:hidden;pointer-events:none}
#um .um-glows i{position:absolute;width:46vmax;height:46vmax;max-width:640px;max-height:640px;border-radius:50%;filter:blur(30px);opacity:.55;animation:um-float 22s ease-in-out infinite alternate}
#um .um-glows i:nth-child(1){left:-10%;top:-20%;background:radial-gradient(circle,rgba(196,22,28,.55),transparent 65%)}
#um .um-glows i:nth-child(2){right:-12%;top:25%;background:radial-gradient(circle,color-mix(in srgb,var(--um-glow2) 55%,transparent),transparent 65%);animation-duration:28s}
#um .um-glows i:nth-child(3){left:25%;bottom:-30%;background:radial-gradient(circle,rgba(255,255,255,.12),transparent 65%);animation-duration:34s}
@keyframes um-float{to{transform:translate3d(6%,8%,0) scale(1.12)}}

/* ── Cristal ── */
#um .um-glass{position:relative;overflow:hidden;border-radius:20px;border:1px solid var(--um-line);
  background:linear-gradient(135deg,rgba(255,255,255,.14),rgba(255,255,255,.045));
  -webkit-backdrop-filter:blur(var(--um-blur)) saturate(150%);backdrop-filter:blur(var(--um-blur)) saturate(150%);
  box-shadow:0 18px 40px -22px rgba(0,0,0,.7),inset 0 1px 0 rgba(255,255,255,.2)}
#um .um-glass::after{content:"";position:absolute;inset:0;pointer-events:none;opacity:0;transition:opacity .35s;
  background:radial-gradient(280px circle at var(--mx,50%) var(--my,0%),rgba(255,255,255,.13),transparent 62%)}
#um .um-glass:hover::after{opacity:1}
#um .um-hd{display:flex;align-items:center;gap:10px;padding:12px 16px;border-bottom:1px solid rgba(255,255,255,.12);background:rgba(255,255,255,.05)}
#um .um-hd b{font-size:14px;font-weight:700}#um .um-hd small{display:block;font-size:12px;color:var(--um-t2);font-weight:400}
#um .um-dot{display:grid;place-items:center;width:28px;height:28px;flex:none;border-radius:50%;background:linear-gradient(135deg,var(--um-red2),var(--um-red))}
#um .um-dot svg{width:13px;height:13px}

/* ── Encabezado y rejilla ── */
#um .um-title{font:800 clamp(26px,4vw,38px)/1.1 'Plus Jakarta Sans',Inter,sans-serif;letter-spacing:-.02em;text-shadow:0 2px 14px rgba(0,0,0,.45)}
#um .um-sub{margin-top:6px!important;max-width:44rem;font-size:clamp(14px,1.6vw,16px);color:var(--um-t2)}
#um .um-top{display:flex;align-items:flex-end;justify-content:space-between;gap:12px;flex-wrap:wrap}
#um .um-chip{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:999px;font-size:12px;font-weight:600;
  background:rgba(255,255,255,.1);border:1px solid var(--um-line);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px)}
#um .um-grid{display:grid;gap:20px;margin-top:24px;grid-template-columns:minmax(0,1fr)}
@media(min-width:1024px){#um .um-grid{grid-template-columns:minmax(0,1fr) var(--um-side,340px)}}
#um .um-rv{animation:um-in .7s cubic-bezier(.2,.7,.2,1) both;animation-delay:calc(var(--i,0)*90ms)}
@keyframes um-in{from{opacity:0;transform:translateY(14px)}}

/* ── Video ── */
#um .um-vwrap{padding:clamp(10px,1.5vw,16px)}
#um .um-video{position:relative;width:100%;margin:0 auto;overflow:hidden;border-radius:14px;background:#000;aspect-ratio:16/9;box-shadow:0 0 0 1px rgba(255,255,255,.1)}
/* Vertical (Short): se conserva el recuadro horizontal 16:9, fondo oscuro, y el video queda centrado */
#um .um-video.is-v{aspect-ratio:16/9;width:100%;background:#000}
#um .um-vbg{position:absolute;inset:-30px;background-size:cover;background-position:center;filter:blur(22px) brightness(.4) saturate(1.2)}
#um .um-video.is-v .um-play img{position:absolute;left:50%;top:0;width:auto;height:100%;aspect-ratio:9/16;max-width:none;transform:translateX(-50%);opacity:1}
#um .um-video.is-v .um-play:hover img{transform:translateX(-50%) scale(1.03)}
#um .um-video.is-v .um-play::before{z-index:1}
#um .um-video.is-v .um-pbtn,#um .um-video.is-v .um-pill{z-index:2}
#um .um-play{position:relative;display:block;width:100%;height:100%}
#um .um-play img{width:100%;height:100%;object-fit:cover;opacity:.85;transition:transform .6s cubic-bezier(.2,.7,.2,1)}
#um .um-play:hover img{transform:scale(1.04)}
#um .um-play::before{content:"";position:absolute;inset:0;background:linear-gradient(0deg,rgba(0,0,0,.7),rgba(0,0,0,.05) 55%)}
#um .um-pbtn{position:absolute;left:50%;top:50%;width:84px;height:84px;margin:-42px 0 0 -42px;display:grid;place-items:center;border-radius:50%;
  background:var(--um-red);box-shadow:0 0 0 4px rgba(255,255,255,.4),0 18px 40px rgba(0,0,0,.5)}
#um .um-pbtn::before{content:"";position:absolute;inset:0;border-radius:50%;background:var(--um-red);animation:um-pulse 2.2s ease-out infinite}
#um .um-pbtn svg{position:relative;width:36px;height:36px;margin-left:4px}
@keyframes um-pulse{from{transform:scale(1);opacity:.55}to{transform:scale(1.9);opacity:0}}
#um .um-pill{position:absolute;left:14px;bottom:14px;padding:8px 14px;border-radius:999px;font-size:13px;font-weight:700;background:rgba(0,0,0,.5);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px)}
#um .um-empty{display:grid;place-items:center;height:100%;padding:24px;text-align:center;font-size:14px;color:var(--um-t2)}
#um .um-row{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-top:12px}
#um .um-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:12px;font-size:14px;font-weight:700;
  background:rgba(255,255,255,.12);border:1px solid var(--um-line);transition:transform .2s,background .2s,box-shadow .2s}
#um .um-btn:hover{transform:translateY(-2px);background:rgba(255,255,255,.2)}
#um .um-btn.pri{border-color:transparent;background:linear-gradient(135deg,var(--um-red2),var(--um-red));box-shadow:0 10px 22px -10px rgba(225,29,72,.9)}
#um .um-btn svg{width:16px;height:16px}

/* ── Rail de promociones (1 Minuto) ── */
#um .um-promos{position:relative;min-height:0}
@media(min-width:1024px){#um .um-promos{min-height:440px}#um .um-promos>.um-glass{position:absolute;inset:0;display:flex;flex-direction:column}}
#um .um-nav2{display:flex;align-items:center;gap:8px;margin-left:auto}
#um .um-circ{display:grid;place-items:center;width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.16);transition:background .2s,color .2s,opacity .2s}
#um .um-circ:hover{background:#fff;color:var(--um-red)}#um .um-circ:disabled{opacity:.35;pointer-events:none}
#um .um-circ svg{width:18px;height:18px}
@media(min-width:1024px){#um .um-circ svg{transform:rotate(90deg)}}
#um .um-railbox{padding:12px;min-height:0;flex:1;display:flex}
#um .um-rail{scroll-behavior:auto!important;position:relative;display:flex;gap:12px;width:100%;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding:6px}
#um .um-rail::-webkit-scrollbar{display:none}
#um .um-rail>li{flex:0 0 62%;scroll-snap-align:start}
@media(min-width:640px){#um .um-rail>li{flex-basis:34%}}
@media(min-width:1024px){#um .um-rail{flex-direction:column;overflow-y:auto;overflow-x:hidden;scroll-snap-type:y mandatory;cursor:grab}#um .um-rail>li{flex:none}}
/* ── Efecto cinta de película (filmstrip): bordes perforados que se mueven junto con las promociones ── */
#um .um-rail{--um-hole:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='28'%3E%3Crect x='5' y='7' width='10' height='14' rx='3' fill='white' fill-opacity='.88'/%3E%3C/svg%3E");
  --um-holeh:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='28' height='20'%3E%3Crect x='7' y='5' width='14' height='10' rx='3' fill='white' fill-opacity='.88'/%3E%3C/svg%3E");
  border-radius:14px;scroll-padding:8px;
  background:linear-gradient(90deg,rgba(255,255,255,.07),transparent 14%,transparent 86%,rgba(255,255,255,.07)) local,#0b0b0f;
  box-shadow:inset 0 0 0 1px rgba(255,255,255,.12),inset 0 0 30px rgba(0,0,0,.6)}
#um .um-rail .um-card{border-radius:5px;box-shadow:0 0 0 1px rgba(255,255,255,.22)}
#um .um-rail .um-card img{border-radius:3px}
#um .um-rail>li{position:relative}
@media(max-width:1023px){
  #um .um-rail{padding:30px 8px;
    background:var(--um-holeh) left 0 top 3px repeat-x local,var(--um-holeh) left 0 bottom 3px repeat-x local,linear-gradient(180deg,rgba(255,255,255,.07),transparent 18%,transparent 82%,rgba(255,255,255,.07)) local,#0b0b0f}
}
@media(min-width:1024px){
  #um .um-rail{padding:8px 36px;
    background:var(--um-hole) left 4px top 0 repeat-y local,var(--um-hole) right 4px top 0 repeat-y local,linear-gradient(90deg,rgba(255,255,255,.07),transparent 14%,transparent 86%,rgba(255,255,255,.07)) local,#0b0b0f}
}
#um .um-card{position:relative;display:block;width:100%;overflow:hidden;border-radius:16px;background:rgba(255,255,255,.08);
  opacity:.72;transform:scale(.975);transition:opacity .25s,transform .3s cubic-bezier(.2,.7,.2,1),box-shadow .3s}
#um .um-card:hover{opacity:1;transform:translateY(-4px) scale(1);box-shadow:0 18px 30px -14px rgba(0,0,0,.8),0 0 0 1px rgba(255,255,255,.35)}
#um .um-card[data-active="true"]{opacity:1;transform:scale(1);box-shadow:0 0 0 2px #fff,0 14px 30px -12px rgba(225,29,72,.8)}
#um .um-card img{aspect-ratio:1/1;width:100%;object-fit:cover;transition:transform .6s cubic-bezier(.2,.7,.2,1)}
#um .um-card:hover img{transform:scale(1.05)}
#um .um-card::before{content:"";position:absolute;inset:0;z-index:1;pointer-events:none;background:linear-gradient(115deg,transparent 40%,rgba(255,255,255,.22) 50%,transparent 60%);transform:translateX(-120%);transition:transform .8s}
#um .um-card:hover::before{transform:translateX(120%)}
#um .um-bdg{position:absolute;left:10px;bottom:10px;z-index:2;padding:5px 11px;border-radius:999px;font-size:11px;font-weight:700;background:rgba(0,0,0,.55);border:1px solid rgba(255,255,255,.22);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px)}
#um .um-bdg.hot{border-color:transparent;background:linear-gradient(135deg,var(--um-red2),var(--um-red))}
#um .um-wk{position:absolute;left:10px;top:10px;z-index:2;display:inline-flex;align-items:center;gap:5px;padding:5px 10px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:.03em;text-transform:uppercase;background:rgba(0,0,0,.6);border:1px solid rgba(255,255,255,.35);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px)}
#um .um-wk svg{width:12px;height:12px;color:#fbbf24}
#um .um-pbar{height:3px;background:rgba(255,255,255,.16)}
#um .um-pbar>span{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--um-red2),var(--um-red));box-shadow:0 0 10px rgba(225,29,72,.8);border-radius:0 3px 3px 0;transition:width .45s cubic-bezier(.2,.7,.2,1)}
#um .um-circ.pp[aria-pressed="true"] .i-pause,#um .um-circ.pp[aria-pressed="false"] .i-play{display:none}
#um .um-circ.pp svg{width:14px;height:14px;transform:none}
#um .um-zoom{position:absolute;right:10px;top:10px;z-index:2;display:grid;place-items:center;width:32px;height:32px;border-radius:50%;background:rgba(0,0,0,.5);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px)}
#um .um-zoom svg{width:15px;height:15px}
#um .um-none{margin:12px;padding:20px;border-radius:14px;background:rgba(255,255,255,.08);font-size:14px;color:var(--um-t2)}
#um .um-sk{background:linear-gradient(100deg,rgba(255,255,255,.06) 30%,rgba(255,255,255,.16) 50%,rgba(255,255,255,.06) 70%) 0 0/200% 100%;animation:um-sh 1.4s linear infinite}
#um .um-sk.ok{animation:none;background:none}@keyframes um-sh{to{background-position:-200% 0}}

/* ── Marcas (Visual Promotions) ── */
#um .um-brand{display:flex;align-items:center;gap:16px;padding:16px}
#um .um-logo{display:grid;place-items:center;flex:none;width:72px;height:60px;padding:8px;border-radius:14px;background:#fff;color:#0F172A;font-weight:800;letter-spacing:.04em}
#um .um-logo img{max-height:100%;object-fit:contain}
#um .um-brand b{font:700 17px 'Plus Jakarta Sans',Inter,sans-serif}
#um .um-info{padding:16px;font-size:14px;color:rgba(255,255,255,.9);line-height:1.6}

/* ── Visor de imagen (solo la imagen + Descargar) ── */
#um dialog.um-view{border:0;padding:0;margin:0;width:100vw;max-width:100vw;height:100dvh;max-height:100dvh;background:transparent;color:#fff;overflow:hidden}
#um dialog.um-view::backdrop{background:rgba(6,9,20,.78);-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px)}
#um .um-vin{position:relative;display:grid;place-items:center;width:100%;height:100%;padding:56px 16px 84px}
#um .um-vimg{max-width:min(94vw,1100px);max-height:calc(100dvh - 150px);width:auto;height:auto;border-radius:18px;box-shadow:0 30px 80px rgba(0,0,0,.6),0 0 0 1px rgba(255,255,255,.18);animation:um-zin .35s cubic-bezier(.2,.8,.2,1)}
@keyframes um-zin{from{opacity:0;transform:scale(.94)}}
#um .um-vbtn{position:absolute;z-index:2;display:grid;place-items:center;width:46px;height:46px;border-radius:50%;background:rgba(255,255,255,.14);border:1px solid var(--um-line);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);transition:background .2s}
#um .um-vbtn:hover{background:rgba(255,255,255,.3)}#um .um-vbtn svg{width:20px;height:20px}
#um .um-vbtn.x{right:14px;top:14px}#um .um-vbtn.p{left:14px;top:50%;margin-top:-23px}#um .um-vbtn.n{right:14px;top:50%;margin-top:-23px}
#um .um-vdl{position:absolute;left:50%;bottom:22px;transform:translateX(-50%);z-index:2}
#um .um-dots{position:absolute;left:0;right:0;bottom:6px;display:flex;justify-content:center;gap:6px}
#um .um-dots i{width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,.35)}#um .um-dots i.on{background:#fff;width:18px;border-radius:6px}

#um .um-dbg{margin:14px 0 0;padding:12px 16px;border-radius:12px;background:rgba(0,0,0,.55);font:12px/1.6 ui-monospace,Consolas,monospace;color:#fde68a}
@media(max-width:639px){#um .um-stage{border-radius:22px}#um .um-pbtn{width:68px;height:68px;margin:-34px 0 0 -34px}#um .um-brand{padding:12px}}
@media(prefers-reduced-motion:reduce){#um *,#um *::before,#um *::after{animation:none!important;transition:none!important}}

/* ══ Tema CLARO — solo cambia el fondo a claro; colores, cinta de película y acentos se mantienen ══ */
#um.um-claro{--um-line:rgba(15,23,42,.10);--um-t2:#5b6475;color:#0f172a}
#um.um-claro :focus-visible{outline-color:var(--um-red)}
#um.um-claro .um-stage{box-shadow:0 24px 60px -30px rgba(15,23,42,.30),inset 0 0 0 1px rgba(255,255,255,.7)}
#um.um-claro .um-veil{background:linear-gradient(180deg,rgba(255,255,255,.28),rgba(255,255,255,.06) 45%,rgba(255,255,255,.34))}
#um.um-claro .um-glows i:nth-child(3){background:radial-gradient(circle,rgba(96,165,250,.34),transparent 65%)}
#um.um-claro .um-glass{border-color:rgba(255,255,255,.85);background:linear-gradient(135deg,rgba(255,255,255,.58),rgba(255,255,255,.30));
  box-shadow:0 18px 40px -22px rgba(15,23,42,.35),inset 0 1px 0 rgba(255,255,255,.9)}
#um.um-claro .um-hd{border-bottom-color:rgba(15,23,42,.08);background:rgba(255,255,255,.28)}
#um.um-claro .um-title{text-shadow:none}
/* texto blanco donde el fondo sigue siendo de color (insignias, botón principal, play, flechas) */
#um.um-claro .um-dot,#um.um-claro .um-pbtn,#um.um-claro .um-btn.pri,#um.um-claro .um-bdg,#um.um-claro .um-wk,#um.um-claro .um-zoom,#um.um-claro .um-pill,#um.um-claro .um-hero-tag,#um.um-claro .um-navb{color:#fff}
#um.um-claro .um-chip{background:rgba(255,255,255,.5);border-color:rgba(15,23,42,.10)}
#um.um-claro .um-btn:not(.pri):not(:hover){background:rgba(255,255,255,.55);border-color:rgba(15,23,42,.12)}
#um.um-claro .um-circ:not(:hover){background:rgba(15,23,42,.07)}
#um.um-claro .um-pbar{background:rgba(15,23,42,.08)}
#um.um-claro .um-none{background:rgba(255,255,255,.4)}
#um.um-claro .um-info{color:#334155}
#um.um-claro .um-hero-card{background:linear-gradient(135deg,rgba(255,255,255,.62),rgba(255,255,255,.34))}
</style>
<div id="um"<?= $um_claro ? ' class="um-claro"' : '' ?> style="<?= $um_e($um_bgstyle) ?>--um-side:340px">
<section class="um-stage" aria-label="<?= $um_e($um_cfg['titulo']) ?>">
        <!-- Fondo: color fijo o foto el cristal se ve encima -->
        <?php if ($um_modo === 'imagen'): ?><div class="um-bgimg" aria-hidden="true" style="background-image:url('<?= $um_e($um_img) ?>')"></div><?php endif; ?>
        <div class="um-veil" aria-hidden="true"></div>
        <?php if ($um_glow): ?><div class="um-glows" aria-hidden="true"><i></i><i></i><i></i></div><?php endif; ?>

        <!-- ===== Encabezado ===== -->
        <div class="um-top um-rv">
            <div>
                <h2 class="um-title"><?= $um_e($um_cfg['titulo']) ?></h2>
                <p class="um-sub"><?= $um_e($um_cfg['subtitulo']) ?></p>
            </div>
        </div>

        <div class="um-grid">
            <!-- Tarjeta de video -->
            <div class="um-glass um-rv" style="--i:1;align-self:start">
                <div class="um-hd">
                    <span class="um-dot"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l11-6.5a1 1 0 0 0 0-1.72l-11-6.5A1 1 0 0 0 8 5.5Z"/></svg></span>
                    <b>Video de la semana</b>
                </div>
                <div class="um-vwrap">
                    <div class="um-video<?= $um_vertical ? ' is-v' : '' ?>" style="<?= $um_vertical ? '' : 'aspect-ratio:' . $um_e($um_ratio) ?>" data-um-video="<?= $um_e($um_video_id) ?>">
                        <?php if ($um_video_id !== ''): ?>
                            <button type="button" class="um-play" data-um-play aria-label="Reproducir <?= $um_e($um_cfg['titulo']) ?>">
                                <?php if ($um_vertical): ?><span class="um-vbg" aria-hidden="true" style="background-image:url('https://i.ytimg.com/vi/<?= $um_e($um_video_id) ?>/hqdefault.jpg')"></span><?php endif; ?>
                                <img src="https://i.ytimg.com/vi/<?= $um_e($um_video_id) ?>/hqdefault.jpg" alt="" loading="lazy" decoding="async">
                                <span class="um-pbtn"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l11-6.5a1 1 0 0 0 0-1.72l-11-6.5A1 1 0 0 0 8 5.5Z"/></svg></span>
                                <span class="um-pill">Ver el video · 1 min</span>
                            </button>
                        <?php else: ?>
                            <div class="um-empty">El video de esta semana todavía no está disponible.</div>
                        <?php endif; ?>
                    </div>
                    <?php if ($um_video_id !== ''): ?>
                    <div class="um-row">
                        <a class="um-btn pri" data-um-vshare href="https://wa.me/?text=<?= rawurlencode('https://youtu.be/' . $um_video_id) ?>" target="_blank" rel="noopener noreferrer">Compartir video</a>
                        <a class="um-btn" href="https://www.youtube.com/watch?v=<?= $um_e($um_video_id) ?>" target="_blank" rel="noopener noreferrer">Abrir en YouTube</a>
                        <?php if ($um_video_fin !== ''): ?><span class="um-chip" style="margin-left:auto">Hasta el <?= $um_e($um_corta($um_video_fin)) ?></span><?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Promociones vigentes -->
            <aside class="um-promos um-rv" style="--i:2" aria-label="Promociones vigentes" aria-roledescription="carrusel">
                <div class="um-glass">
                    <div class="um-hd">
                        <div><b>Promociones vigentes</b><small><?= $um_vencidas ? 'Últimas cargadas' : 'Toca una para verla completa' ?></small></div>
                        <?php if ($um_promos): ?>
                        <div class="um-nav2">
                            <span style="min-width:3rem;text-align:center;font-size:12px;font-weight:700" data-um-pos aria-live="polite">1 / <?= count($um_promos) ?></span>
                            <button type="button" class="um-circ pp" data-um-auto aria-pressed="false" aria-label="Pausar giro automático"><svg class="i-pause" viewBox="0 0 20 20" fill="currentColor"><path d="M6 4h3v12H6zM11 4h3v12h-3z"/></svg><svg class="i-play" viewBox="0 0 20 20" fill="currentColor"><path d="M6 4.5v11a.8.8 0 0 0 1.2.7l9-5.5a.8.8 0 0 0 0-1.4l-9-5.5A.8.8 0 0 0 6 4.5Z"/></svg></button>
                            <button type="button" class="um-circ" data-um-step="-1" aria-label="Promoción anterior"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.5 4 6.5 10l6 6"/></svg></button>
                            <button type="button" class="um-circ" data-um-step="1" aria-label="Promoción siguiente"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4 6 6-6 6"/></svg></button>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php if ($um_promos): ?>
                    <div class="um-pbar" aria-hidden="true"><span data-um-bar></span></div>
                    <div class="um-railbox">
                        <ul class="um-rail" data-um-rail data-um-auto-ms="<?= max(1, min(15, (int) $um_cfg['promo_segundos'])) * 1000 ?>" data-um-instant="<?= !empty($um_cfg['promo_directo']) ? '1' : '0' ?>" data-um-autoplay="<?= !empty($um_cfg['promo_auto']) ? '1' : '0' ?>" tabindex="-1">
                            <?php foreach ($um_promos as $n => $p): [$etq, $cls] = $um_etq($p); ?>
                            <li>
                                <button type="button" class="um-card um-sk" data-um-sk data-um-card data-src="<?= $um_e($p['src']) ?>" aria-label="Ver promoción <?= $n + 1 ?> de <?= count($um_promos) ?> en grande">
                                    <img src="<?= $um_e($p['src']) ?>" alt="Promoción <?= $n + 1 ?>" draggable="false" loading="lazy" decoding="async">
                                    <?php if (!empty($p['semana'])): ?><span class="um-wk"><svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="m10 1.5 2.5 5.3 5.8.8-4.2 4.1 1 5.8L10 14.7 4.9 17.5l1-5.8L1.7 7.6l5.8-.8z"/></svg>Esta semana</span><?php endif; ?>
                                    <?php if ($etq !== ''): ?><span class="um-bdg <?= $um_e($cls) ?>"><?= $um_e($etq) ?></span><?php endif; ?>
                                    <span class="um-zoom" aria-hidden="true"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3h5v5M8 17H3v-5M17 3l-6 6M3 17l6-6"/></svg></span>
                                </button>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php else: ?>
                        <p class="um-none">Hoy no hay promociones vigentes.</p>
                    <?php endif; ?>
                </div>
            </aside>
        </div>

    </section>

    <!-- ===== Visor:  "Descargar" ===== -->
    <dialog class="um-view" id="um-viewer" aria-label="Promoción ampliada">
        <div class="um-vin">
            <img class="um-vimg" data-um-image src="" alt="">
            <button type="button" class="um-vbtn x" data-um-close aria-label="Cerrar"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m5 5 10 10M15 5 5 15"/></svg></button>
            <button type="button" class="um-vbtn p" data-um-prev aria-label="Anterior"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.5 4 6.5 10l6 6"/></svg></button>
            <button type="button" class="um-vbtn n" data-um-next aria-label="Siguiente"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4 6 6-6 6"/></svg></button>
            <a class="um-btn pri um-vdl" data-um-download href="#" download>
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3v10m0 0 4-4m-4 4-4-4M4 16h12"/></svg>Descargar
            </a>
            <div class="um-dots" data-um-dots aria-hidden="true"></div>
        </div>
    </dialog>
</div>

<script>
(() => {
    'use strict';
    const root = document.getElementById('um');
    if (!root) return;
    const $  = (s, r = root) => r.querySelector(s);
    const $$ = (s, r = root) => [...r.querySelectorAll(s)];
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Brillo del cristal que sigue al puntero ---------- */
    root.addEventListener('pointermove', (e) => {
        const g = e.target.closest && e.target.closest('.um-glass');
        if (!g) return;
        const r = g.getBoundingClientRect();
        g.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        g.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }, { passive: true });

    /* ---------- Miniaturas: efecto de carga ---------- */
    $$('[data-um-sk]').forEach((w) => {
        const i = $('img', w);
        const ok = () => w.classList.add('ok');
        if (!i) return;
        if (i.complete) ok(); else { i.addEventListener('load', ok, { once: true }); i.addEventListener('error', ok, { once: true }); }
    });

    /* ---------- Compartir video: menú nativo si existe, WhatsApp si no ---------- */
    $('[data-um-vshare]')?.addEventListener('click', (e) => {
        if (!navigator.share) return;
        e.preventDefault();
        navigator.share({ title: document.title, url: 'https://youtu.be/' + $('[data-um-video]').dataset.umVideo }).catch(() => {});
    });

    /* ---------- Video: el iframe se carga solo al tocar la portada ---------- */
    const box = $('[data-um-video]');
    const pb = box && $('[data-um-play]', box);
    pb?.addEventListener('click', () => {
        const f = document.createElement('iframe');
        f.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(box.dataset.umVideo) + '?rel=0&autoplay=1&playsinline=1';
        f.title = document.title;
        f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen';
        f.allowFullscreen = true;
        f.referrerPolicy = 'strict-origin-when-cross-origin';   // sin esto YouTube puede mostrar "Error 153" si el sitio manda Referrer-Policy: no-referrer
        f.style.cssText = 'display:block;width:100%;height:100%;border:0';
        pb.replaceWith(f);
    }, { once: true });

    /* ---------- Promociones: carrusel vertical (escritorio) / horizontal (móvil) ---------- */
    const rail  = $('[data-um-rail]');
    const cards = $$('[data-um-card]');
    if (!rail || !cards.length) return;

    const pos = $('[data-um-pos]');
    const [btnPrev, btnNext] = $$('[data-um-step]');
    const bar = $('[data-um-bar]'), btnAuto = $('[data-um-auto]');
    const vertical = () => matchMedia('(min-width: 1024px)').matches;
    const start = (c) => (vertical() ? c.parentElement.offsetTop : c.parentElement.offsetLeft);
    let active = 0, drag = null, moved = false, ticking = false, lastAct = 0;

    const setActive = (i) => {
        active = i;
        cards.forEach((c, n) => { c.dataset.active = String(n === i); n === i ? c.setAttribute('aria-current', 'true') : c.removeAttribute('aria-current'); });
        if (pos) pos.textContent = `${i + 1} / ${cards.length}`;
        if (bar) bar.style.width = ((i + 1) / cards.length * 100) + '%';
    };
    let lock = false, lockT = 0;
    const go = (i, smooth = true) => {
        i = Math.max(0, Math.min(cards.length - 1, i));
        const instant = rail.dataset.umInstant === '1' || reduce || !smooth;
        setActive(i);
        if (instant) {
            /* Salto directo: se apaga el "imán" del scroll mientras salta (así no se corrige solo ni se salta una tarjeta) */
            lock = true; clearTimeout(lockT);
            rail.style.scrollSnapType = 'none';
            rail.scrollTo({ [vertical() ? 'top' : 'left']: start(cards[i]) - 8, behavior: 'auto' });
            lockT = setTimeout(() => { rail.style.scrollSnapType = ''; lock = false; }, 80);
        } else {
            rail.scrollTo({ [vertical() ? 'top' : 'left']: start(cards[i]) - 8, behavior: 'smooth' });
        }
    };
    const nearest = () => {
        const v = vertical();
        const sc = v ? rail.scrollTop : rail.scrollLeft;
        const end = v ? rail.scrollHeight - rail.clientHeight : rail.scrollWidth - rail.clientWidth;
        if (end > 0 && sc >= end - 2) return cards.length - 1;
        let best = 0, d = Infinity;
        cards.forEach((c, n) => { const k = Math.abs(start(c) - 8 - sc); if (k < d) { d = k; best = n; } });
        return best;
    };
    rail.addEventListener('scroll', () => {
        if (ticking) return; ticking = true;
        requestAnimationFrame(() => { ticking = false; if (lock) return; const n = nearest(); if (n !== active) setActive(n); });
    }, { passive: true });
    const n = cards.length;
    const mark = () => { lastAct = Date.now(); };               // el usuario tocó algo: el giro espera
    btnPrev?.addEventListener('click', () => { mark(); go((active - 1 + n) % n); });   // bucle: de la primera salta a la última
    btnNext?.addEventListener('click', () => { mark(); go((active + 1) % n); });
    rail.addEventListener('keydown', (e) => {
        const d = { ArrowUp: -1, ArrowLeft: -1, ArrowDown: 1, ArrowRight: 1 }[e.key];
        if (!d) return;
        e.preventDefault();
        const i = Math.max(0, Math.min(cards.length - 1, active + d));
        go(i); cards[i].focus({ preventScroll: true });
    });
    addEventListener('resize', () => go(active, false));

    rail.addEventListener('pointerdown', (e) => {
        if (e.pointerType !== 'mouse' || e.button !== 0) return;
        drag = { x: e.clientX, y: e.clientY, l: rail.scrollLeft, t: rail.scrollTop }; moved = false;
    });
    addEventListener('pointermove', (e) => {
        if (!drag) return;
        const dx = e.clientX - drag.x, dy = e.clientY - drag.y;
        if (!moved && Math.hypot(dx, dy) > 6) { moved = true; rail.style.scrollSnapType = 'none'; rail.style.cursor = 'grabbing'; }
        if (moved) { rail.scrollLeft = drag.l - dx; rail.scrollTop = drag.t - dy; }
    });
    addEventListener('pointerup', () => {
        if (!drag) return;
        const was = moved; drag = null;
        if (was) { rail.style.scrollSnapType = ''; rail.style.cursor = ''; go(nearest()); }
        setTimeout(() => { moved = false; });
    });
    rail.addEventListener('click', (e) => { if (moved) { e.preventDefault(); e.stopPropagation(); } }, true);
    setActive(0);

    /* ---------- Giro automático: se detiene si el usuario interactúa, pasa el mouse, abre el visor o la pestaña no está a la vista ---------- */
    const ms = parseInt(rail.dataset.umAutoMs, 10) || 1000;
    let auto = rail.dataset.umAutoplay === '1' && !reduce, hold = false, inView = true;
    const syncAuto = () => { if (btnAuto) { btnAuto.setAttribute('aria-pressed', String(!auto)); btnAuto.setAttribute('aria-label', auto ? 'Pausar giro automático' : 'Reanudar giro automático'); } };
    btnAuto?.addEventListener('click', () => { auto = !auto; mark(); syncAuto(); });
    if (cards.length < 2) { btnAuto && (btnAuto.hidden = true); auto = false; }
    const promos = rail.closest('.um-promos') || rail;
    promos.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') hold = true; });
    promos.addEventListener('pointerleave', () => { hold = false; mark(); });
    promos.addEventListener('focusin', () => { hold = true; });
    promos.addEventListener('focusout', () => { hold = false; mark(); });
    ['pointerdown', 'wheel', 'touchstart', 'keydown'].forEach((ev) => rail.addEventListener(ev, mark, { passive: true }));
    new IntersectionObserver(([en]) => { inView = en.isIntersecting; }, { threshold: 0.2 }).observe(promos);
    setInterval(() => {
        const abierto = document.getElementById('um-viewer')?.open;
        if (!auto || hold || drag || abierto || document.hidden || !inView) return;
        if (Date.now() - lastAct < ms) return;
        go((active + 1) % n);
    }, ms);
    syncAuto();

    /* ---------- Visor: imagen  + Descarga ---------- */
    const dlg = $('#um-viewer');
    if (!dlg || typeof dlg.showModal !== 'function') return;
    const img = $('[data-um-image]', dlg), dl = $('[data-um-download]', dlg), dots = $('[data-um-dots]', dlg);
    let idx = 0, opener = null, x0 = 0;
    dots.innerHTML = cards.map(() => '<i></i>').join('');

    const show = (n) => {
        idx = (n + cards.length) % cards.length;
        const src = cards[idx].dataset.src;
        img.style.animation = 'none'; void img.offsetWidth; img.style.animation = '';
        img.src = src; img.alt = 'Promoción ' + (idx + 1);
        dl.href = src; dl.setAttribute('download', src.split('/').pop().split('?')[0] || 'promocion-imacop.jpg');
        [...dots.children].forEach((d, k) => d.classList.toggle('on', k === idx));
    };
    cards.forEach((b, i) => b.addEventListener('click', () => { opener = b; mark(); show(i); go(i); dlg.showModal(); }));
    $('[data-um-prev]', dlg).addEventListener('click', () => show(idx - 1));
    $('[data-um-next]', dlg).addEventListener('click', () => show(idx + 1));
    $('[data-um-close]', dlg).addEventListener('click', () => dlg.close());
    dlg.addEventListener('click', (e) => { if (e.target === dlg || e.target.classList.contains('um-vin')) dlg.close(); });
    dlg.addEventListener('close', () => { img.src = ''; go(idx); opener?.focus({ preventScroll: true }); });
    dlg.addEventListener('keydown', (e) => { if (e.key === 'ArrowLeft') show(idx - 1); if (e.key === 'ArrowRight') show(idx + 1); });
    dlg.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; }, { passive: true });
    dlg.addEventListener('touchend', (e) => { const dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 50) show(idx + (dx < 0 ? 1 : -1)); }, { passive: true });
})();
</script>

<?php if (isset($_GET['debug'])): ?>
<div class="um-dbg" style="margin:12px;padding:12px 16px;border-radius:12px;background:#111;font:12px/1.6 monospace;color:#fde68a">
    <b>Diagnóstico</b> (quita ?debug=1 para ocultarlo)<br>
    <?php foreach ($um_dbg as $l): ?>• <?= $um_e($l) ?><br><?php endforeach; ?>
    • Fondo: <?= $um_e($um_modo) ?> · Hoy: <?= $um_e($um_hoy) ?>
</div>
<?php endif; ?>
<?php if ($um_cfg['standalone']): ?></body></html><?php endif; ?>