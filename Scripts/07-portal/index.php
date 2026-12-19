<?php
// Portal Tempest · Proyecto CID (Ciberseguridad, Univalle Buenaventura)
// Un solo archivo: PHP + CSS + JavaScript, sin librerías ni archivos externos.
// Páginas: ?p=facturas (inicio), ?p=proyecto, ?p=arquitectura, ?p=seguridad, ?p=equipo

$inicio  = microtime(true);
$paginas = [
    'facturas'     => 'Facturas',
    'proyecto'     => 'Proyecto',
    'arquitectura' => 'Arquitectura',
    'seguridad'    => 'Seguridad',
    'equipo'       => 'Equipo',
];
$p = isset($_GET['p']) && isset($paginas[$_GET['p']]) ? $_GET['p'] : 'facturas';

$nodo = gethostname();
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };

$integrantes = [
    ['Edgar Stiven García Aragón', '2366309'],
    ['Johnny Stanley Ortiz Mondragón', '2366403'],
    ['Farid Sebastián España Rodríguez', '2366299'],
];

// La base de datos solo se consulta en la página de facturas
$ok = false; $facturas = []; $servidorBD = ''; $soloLectura = null; $cifrado = '';
if ($p === 'facturas') {
    $c  = require '/etc/portal/db.php';
    mysqli_report(MYSQLI_REPORT_OFF);                     // errores como valor de retorno, no excepciones (PHP 8)
    $db = mysqli_init();
    mysqli_options($db, MYSQLI_OPT_CONNECT_TIMEOUT, 3);   // si la BD no responde, rendirse a los 3 s
    mysqli_ssl_set($db, null, null, '/etc/ssl/certs/tempest-ca.pem', null, null);
    $ok = @mysqli_real_connect($db, $c['host'], $c['user'], $c['pass'], $c['db'], 3306, null, MYSQLI_CLIENT_SSL);
    if ($ok) {
        $r = $db->query('SELECT @@hostname AS h, @@read_only AS ro');
        if ($r) { $x = $r->fetch_assoc(); $servidorBD = $x['h']; $soloLectura = (int) $x['ro']; }
        $r = $db->query("SHOW SESSION STATUS LIKE 'Ssl_cipher'");
        if ($r) { $x = $r->fetch_assoc(); $cifrado = $x ? $x['Value'] : ''; }
        $r = $db->query('SELECT id, cliente, valor, creada FROM facturas ORDER BY id DESC LIMIT 500');
        if ($r) {
            while ($f = $r->fetch_assoc()) {
                $facturas[] = ['id' => (int) $f['id'], 'cliente' => $f['cliente'], 'valor' => (float) $f['valor'], 'creada' => $f['creada']];
            }
        }
        $db->close();
    }
}
$ms = (int) round((microtime(true) - $inicio) * 1000);

$json = json_encode([
    'pagina'      => $p,
    'ok'          => (bool) $ok,
    'nodo'        => $nodo,
    'servidorBD'  => $servidorBD,
    'soloLectura' => $soloLectura,
    'facturas'    => $facturas,
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);

// Logo: la sombrilla del proyecto, en SVG
function logo($clase = '') {
    return '<svg class="' . $clase . '" viewBox="0 0 73 90" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . '<path d="M4 40 A32.5 36 0 0 1 69 40"/>'
        . '<path d="M4 40 C13 38 22 39 29 44"/>'
        . '<path d="M69 40 C58 38 45 41 36.5 51"/>'
        . '<path d="M36.5 4 V51"/>'
        . '<path d="M16 11 L36.5 22 L57 11"/>'
        . '<path d="M5 25 L36.5 38 L68 25"/>'
        . '<path d="M36.5 51 C31.5 57 30.5 65 31.5 73"/>'
        . '<path d="M36.5 51 C41.5 57 42.5 65 41.5 73"/>'
        . '<circle cx="36.5" cy="82.5" r="3.6"/>'
        . '</svg>';
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $e($paginas[$p]) ?> · Portal Tempest</title>
<link rel="icon" href="data:image/svg+xml,<?= rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 73 90" fill="none" stroke="#1e2d4f" stroke-width="5" stroke-linecap="round"><path d="M4 40 A32.5 36 0 0 1 69 40"/><path d="M36.5 4 V51"/><path d="M36.5 51 C31.5 57 30.5 65 31.5 73"/><path d="M36.5 51 C41.5 57 42.5 65 41.5 73"/><circle cx="36.5" cy="82.5" r="3.6"/></svg>') ?>">
<style>
  :root {
    --marca: #1e2d4f;
    --marca-2: #2f4a7a;
    --acento: #2b8a8a;
    --fondo: #f4f6f9;
    --panel: #ffffff;
    --texto: #18202d;
    --suave: #5d6878;
    --borde: #dfe4ec;
    --ok: #1d7a46;  --ok-fondo: #e4f4eb;
    --mal: #b3261e; --mal-fondo: #fbe8e7;
    --aviso: #8a5a00; --aviso-fondo: #fff4d8;
    --radio: 12px;
    --sombra: 0 1px 2px rgba(16,24,40,.05), 0 2px 6px rgba(16,24,40,.07);
  }
  @media (prefers-color-scheme: dark) {
    :root {
      --fondo: #0f1520; --panel: #161e2c; --texto: #e6ebf2; --suave: #9aa6b8; --borde: #263247;
      --ok-fondo: #12301f; --mal-fondo: #3a1614; --aviso-fondo: #3a2c0c;
      --ok: #6fd49a; --mal: #ff8f86; --aviso: #f3c561; --acento: #4cc2c2;
    }
  }
  * { box-sizing: border-box; }
  html { scroll-behavior: smooth; }
  body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Ubuntu, sans-serif; background: var(--fondo); color: var(--texto); line-height: 1.5; }
  a { color: var(--marca-2); }
  @media (prefers-color-scheme: dark) { a { color: #8fb3ff; } }
  .contenedor { max-width: 1140px; margin: 0 auto; padding: 0 20px; }

  /* Cabecera y navegación */
  header { background: linear-gradient(120deg, var(--marca) 0%, var(--marca-2) 100%); color: #fff; }
  .cabecera { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 16px 20px; flex-wrap: wrap; }
  .marca { display: flex; align-items: center; gap: 12px; color: #fff; text-decoration: none; }
  .marca .logo { width: 34px; height: 42px; color: #fff; }
  .marca b { display: block; font-size: 1.15rem; letter-spacing: .3px; }
  .marca small { opacity: .8; font-size: .8rem; }
  .chips { display: flex; gap: 8px; flex-wrap: wrap; }
  .chip { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.13); border: 1px solid rgba(255,255,255,.24); padding: 4px 11px; border-radius: 999px; font-size: .8rem; white-space: nowrap; }
  .punto { width: 8px; height: 8px; border-radius: 50%; background: #7ee2a8; box-shadow: 0 0 0 3px rgba(126,226,168,.25); }
  .punto.mal { background: #ff8a80; box-shadow: 0 0 0 3px rgba(255,138,128,.25); }
  .punto.aviso { background: #ffd166; box-shadow: 0 0 0 3px rgba(255,209,102,.25); }
  nav { background: rgba(0,0,0,.12); }
  nav ul { list-style: none; margin: 0 auto; padding: 0 12px; display: flex; gap: 2px; overflow-x: auto; max-width: 1140px; }
  nav a { display: block; color: rgba(255,255,255,.85); text-decoration: none; padding: 11px 14px; font-size: .92rem; border-bottom: 3px solid transparent; white-space: nowrap; }
  nav a:hover { color: #fff; background: rgba(255,255,255,.06); }
  nav a[aria-current="page"] { color: #fff; border-bottom-color: #7fd6d6; font-weight: 600; }

  main { padding: 26px 0 40px; }
  h1.titulo { font-size: 1.6rem; margin: 0 0 4px; }
  p.bajada { color: var(--suave); margin: 0 0 22px; max-width: 760px; }
  h2 { font-size: 1.15rem; margin: 0; }
  h3 { font-size: 1rem; margin: 0 0 6px; }

  .alerta { display: flex; gap: 12px; padding: 14px 16px; border-radius: var(--radio); margin-bottom: 18px; }
  .alerta.mal { background: var(--mal-fondo); color: var(--mal); }
  .alerta.aviso { background: var(--aviso-fondo); color: var(--aviso); }
  .alerta strong { display: block; }

  .rejilla { display: grid; gap: 14px; }
  .r4 { grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); }
  .r3 { grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); }
  .r2 { grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); }
  .tarjeta, .panel { background: var(--panel); border: 1px solid var(--borde); border-radius: var(--radio); box-shadow: var(--sombra); }
  .tarjeta { padding: 16px 18px; }
  .tarjeta .etiqueta { color: var(--suave); font-size: .76rem; text-transform: uppercase; letter-spacing: .6px; }
  .tarjeta .valor { font-size: 1.55rem; font-weight: 650; margin-top: 2px; font-variant-numeric: tabular-nums; }
  .tarjeta .detalle { color: var(--suave); font-size: .84rem; }
  .icono { width: 38px; height: 38px; border-radius: 10px; display: grid; place-items: center; background: rgba(43,138,138,.12); color: var(--acento); margin-bottom: 10px; }
  .icono svg { width: 22px; height: 22px; }
  .panel { overflow: hidden; margin-top: 18px; }
  .barra { display: flex; gap: 12px; align-items: center; justify-content: space-between; padding: 14px 18px; border-bottom: 1px solid var(--borde); flex-wrap: wrap; }
  .controles { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
  .cuerpo { padding: 16px 18px; }

  input[type="search"] { border: 1px solid var(--borde); background: var(--panel); color: var(--texto); border-radius: 8px; padding: 8px 12px; min-width: 240px; font: inherit; }
  input[type="search"]:focus, button:focus-visible { outline: 2px solid var(--acento); outline-offset: 1px; }
  button { font: inherit; border: 1px solid var(--borde); background: var(--panel); color: var(--texto); border-radius: 8px; padding: 7px 12px; cursor: pointer; }
  button:hover:not(:disabled) { border-color: var(--acento); }
  button:disabled { opacity: .45; cursor: default; }
  label.auto { display: inline-flex; gap: 6px; align-items: center; font-size: .88rem; color: var(--suave); cursor: pointer; }

  table { width: 100%; border-collapse: collapse; font-size: .93rem; }
  th, td { padding: 10px 18px; text-align: left; border-bottom: 1px solid var(--borde); }
  th { font-weight: 600; color: var(--suave); font-size: .76rem; text-transform: uppercase; letter-spacing: .5px; white-space: nowrap; }
  table.ordenable th[data-col] { cursor: pointer; user-select: none; }
  th[aria-sort="ascending"]::after { content: " ▲"; }
  th[aria-sort="descending"]::after { content: " ▼"; }
  .num { text-align: right; font-variant-numeric: tabular-nums; }
  tbody tr.clic { cursor: pointer; }
  tbody tr.clic:hover { background: rgba(43,138,138,.07); }
  tr.nueva td { animation: brillo 3s ease-out; }
  @keyframes brillo { from { background: rgba(255,209,102,.45); } to { background: transparent; } }
  .vacio { padding: 28px; text-align: center; color: var(--suave); }
  .pie-tabla { display: flex; justify-content: space-between; align-items: center; padding: 12px 18px; color: var(--suave); font-size: .86rem; flex-wrap: wrap; gap: 10px; }

  .grafico svg { width: 100%; height: auto; display: block; }
  .grafico .barra-g { fill: var(--acento); }
  .grafico text { fill: var(--suave); font-size: 12px; }
  .grafico text.v { fill: var(--texto); font-weight: 600; }

  .estado { list-style: none; margin: 0; padding: 0; }
  .estado li { display: flex; justify-content: space-between; gap: 10px; padding: 9px 0; border-bottom: 1px dashed var(--borde); font-size: .92rem; }
  .estado li:last-child { border-bottom: 0; }
  .estado span:first-child { color: var(--suave); }
  .etq { display: inline-block; padding: 2px 9px; border-radius: 999px; font-size: .78rem; font-weight: 600; }
  .etq.ok { background: var(--ok-fondo); color: var(--ok); }
  .etq.mal { background: var(--mal-fondo); color: var(--mal); }
  .etq.aviso { background: var(--aviso-fondo); color: var(--aviso); }

  /* Tríada CID y contenido */
  .cid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px; }
  .cid .tarjeta { border-top: 4px solid var(--acento); }
  .cid .letra { font-size: 2rem; font-weight: 800; color: var(--acento); line-height: 1; }
  ul.lista { margin: 8px 0 0; padding-left: 18px; }
  ul.lista li { margin: 4px 0; }
  .linea-tiempo { list-style: none; margin: 0; padding: 0; position: relative; }
  .linea-tiempo::before { content: ""; position: absolute; left: 9px; top: 6px; bottom: 6px; width: 2px; background: var(--borde); }
  .linea-tiempo li { position: relative; padding: 0 0 18px 34px; }
  .linea-tiempo li::before { content: ""; position: absolute; left: 3px; top: 5px; width: 14px; height: 14px; border-radius: 50%; background: var(--panel); border: 3px solid var(--acento); }
  .linea-tiempo b { display: block; }
  .linea-tiempo span { color: var(--suave); font-size: .9rem; }
  .diagrama svg { width: 100%; height: auto; display: block; }
  .diagrama .zona { fill: var(--panel); stroke: var(--borde); stroke-width: 1.5; }
  .diagrama .zona.critica { stroke: var(--acento); stroke-width: 2; }
  .diagrama text { fill: var(--texto); font-size: 13px; font-family: inherit; }
  .diagrama text.sub { fill: var(--suave); font-size: 11px; }
  .diagrama .flecha { stroke: var(--suave); stroke-width: 1.6; fill: none; }
  .diagrama .fw { fill: var(--marca); }
  .diagrama .fw-t { fill: #fff; font-weight: 600; }
  .persona { display: flex; align-items: center; gap: 14px; }
  .avatar { width: 52px; height: 52px; border-radius: 50%; display: grid; place-items: center; font-weight: 700; color: #fff; background: linear-gradient(135deg, var(--marca), var(--acento)); flex: none; }
  .persona small { color: var(--suave); display: block; }

  dialog { border: 1px solid var(--borde); border-radius: var(--radio); padding: 0; width: min(440px, 92vw); background: var(--panel); color: var(--texto); box-shadow: 0 20px 50px rgba(0,0,0,.25); }
  dialog::backdrop { background: rgba(15,21,32,.45); }
  dialog .barra { border-bottom: 1px solid var(--borde); }
  dialog .cuerpo { padding: 18px; }

  footer { border-top: 1px solid var(--borde); background: var(--panel); color: var(--suave); font-size: .86rem; }
  .pie { display: flex; justify-content: space-between; gap: 20px; padding: 22px 20px; flex-wrap: wrap; }
  .pie .logo { width: 26px; height: 32px; color: var(--marca); }
  @media (prefers-color-scheme: dark) { .pie .logo { color: #8fb3ff; } }
  .pie ul { list-style: none; margin: 6px 0 0; padding: 0; }
  .pie li { margin: 2px 0; }
  .pie b { color: var(--texto); }

  @media (max-width: 640px) {
    input[type="search"] { min-width: 0; width: 100%; }
    .controles { width: 100%; }
    th, td { padding: 9px 10px; }
    .col-fecha { display: none; }
  }
  @media print { nav, .controles, footer button { display: none; } header { background: var(--marca) !important; } }
</style>
</head>
<body>

<header>
  <div class="cabecera contenedor" style="padding-left:20px;padding-right:20px">
    <a class="marca" href="?p=facturas">
      <?= logo('logo') ?>
      <span><b>Tempest</b><small>Portal de clientes · tempest.lab</small></span>
    </a>
    <div class="chips">
      <span class="chip" title="Servidor web que atendió esta petición (HAProxy reparte entre dmz1 y dmz2)"><span class="punto"></span>Web: <strong><?= $e($nodo) ?></strong></span>
      <?php if ($p === 'facturas'): ?>
        <span class="chip" title="Servidor de base de datos que respondió"><span class="punto <?= !$ok ? 'mal' : ($soloLectura === 1 ? 'aviso' : '') ?>"></span>BD: <strong><?= $ok ? $e($servidorBD) : 'sin conexión' ?></strong></span>
      <?php endif; ?>
    </div>
  </div>
  <nav aria-label="Secciones del portal">
    <ul>
      <?php foreach ($paginas as $clave => $nombre): ?>
        <li><a href="?p=<?= $clave ?>"<?= $clave === $p ? ' aria-current="page"' : '' ?>><?= $e($nombre) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>
</header>

<main class="contenedor">

<?php if ($p === 'facturas'): ?>
  <h1 class="titulo">Facturación</h1>
  <p class="bajada">Consulta de las facturas de los clientes de Tempest. Los datos viajan cifrados entre el portal y la base de datos, y el portal sigue en línea aunque falle uno de sus servidores.</p>

  <?php if (!$ok): ?>
    <div class="alerta mal" role="alert"><div><strong>Base de datos no disponible.</strong>El portal sigue en línea, pero no puede leer las facturas en este momento. Intente de nuevo en unos minutos.</div></div>
  <?php elseif ($soloLectura === 1): ?>
    <div class="alerta aviso" role="status"><div><strong>Modo solo lectura.</strong>Los datos vienen de la réplica <?= $e($servidorBD) ?>. Se pueden consultar, pero no registrar facturas nuevas.</div></div>
  <?php endif; ?>

  <section class="rejilla r4" aria-label="Resumen">
    <div class="tarjeta"><div class="etiqueta">Facturas</div><div class="valor" id="k-cantidad">—</div><div class="detalle" id="k-cantidad-d">registradas</div></div>
    <div class="tarjeta"><div class="etiqueta">Valor total</div><div class="valor" id="k-total">—</div><div class="detalle">suma de las mostradas</div></div>
    <div class="tarjeta"><div class="etiqueta">Promedio por factura</div><div class="valor" id="k-promedio">—</div><div class="detalle" id="k-clientes">—</div></div>
    <div class="tarjeta"><div class="etiqueta">Última factura</div><div class="valor" id="k-ultima">—</div><div class="detalle" id="k-ultima-d"></div></div>
  </section>

  <div class="rejilla r2" style="margin-top:0">
    <section class="panel">
      <div class="barra"><h2>Valor facturado por cliente</h2><span class="detalle" style="color:var(--suave);font-size:.85rem">los 8 mayores</span></div>
      <div class="cuerpo grafico" id="grafico"><div class="vacio">Sin datos para graficar.</div></div>
    </section>
    <section class="panel">
      <div class="barra"><h2>Estado del servicio</h2><span class="etq <?= !$ok ? 'mal' : ($soloLectura === 1 ? 'aviso' : 'ok') ?>"><?= !$ok ? 'Degradado' : ($soloLectura === 1 ? 'Solo lectura' : 'Operativo') ?></span></div>
      <div class="cuerpo">
        <ul class="estado">
          <li><span>Servidor web que atendió</span><b><?= $e($nodo) ?></b></li>
          <li><span>Servidor de base de datos</span><b><?= $ok ? $e($servidorBD) : '—' ?></b></li>
          <li><span>Rol de la base de datos</span><b><?= !$ok ? '—' : ($soloLectura === 1 ? 'Réplica (solo lectura)' : 'Principal (lectura y escritura)') ?></b></li>
          <li><span>Conexión con la base de datos</span><b><?= !$ok ? '—' : ($cifrado !== '' ? 'Cifrada · ' . $e($cifrado) : 'Sin cifrar') ?></b></li>
          <li><span>Tiempo de respuesta del servidor</span><b><?= $ms ?> ms</b></li>
          <li><span>Generado</span><b><?= $e(date('Y-m-d H:i:s')) ?></b></li>
        </ul>
      </div>
    </section>
  </div>

  <section class="panel">
    <div class="barra">
      <h2>Facturas</h2>
      <div class="controles">
        <input type="search" id="buscar" placeholder="Buscar por cliente o número…" aria-label="Buscar facturas">
        <label class="auto"><input type="checkbox" id="auto"> Actualizar cada 10 s <span id="cuenta"></span></label>
        <button type="button" id="csv" title="Descargar las facturas filtradas en CSV">Exportar CSV</button>
        <button type="button" onclick="location.reload()">Actualizar</button>
      </div>
    </div>
    <table class="ordenable">
      <thead><tr>
        <th data-col="id" class="num">#</th>
        <th data-col="cliente">Cliente</th>
        <th data-col="valor" class="num">Valor</th>
        <th data-col="creada" class="col-fecha">Fecha</th>
      </tr></thead>
      <tbody id="cuerpo"></tbody>
    </table>
    <div class="vacio" id="vacio" hidden></div>
    <div class="pie-tabla">
      <span id="pie-conteo"></span>
      <span class="controles" style="width:auto">
        <button type="button" id="ant" aria-label="Página anterior">‹ Anterior</button>
        <span id="pag"></span>
        <button type="button" id="sig" aria-label="Página siguiente">Siguiente ›</button>
      </span>
    </div>
  </section>

  <dialog id="detalle">
    <div class="barra"><h2 id="d-titulo">Factura</h2><button type="button" id="d-cerrar" aria-label="Cerrar">✕</button></div>
    <div class="cuerpo"><ul class="estado" id="d-lista"></ul></div>
  </dialog>
  <noscript><p class="vacio">Active JavaScript para ver la tabla de facturas.</p></noscript>

<?php elseif ($p === 'proyecto'): ?>
  <h1 class="titulo">Proyecto: red corporativa descentralizada</h1>
  <p class="bajada">Tempest es una empresa ficticia que necesita una red segura y siempre disponible. El proyecto diseña e implementa esa red en un laboratorio virtualizado, aplicando la tríada CID: confidencialidad, integridad y disponibilidad.</p>

  <section class="cid" aria-label="Tríada CID">
    <div class="tarjeta">
      <div class="letra">C</div><h3>Confidencialidad</h3>
      <p style="margin:0;color:var(--suave)">Solo quien debe ver la información puede verla.</p>
      <ul class="lista">
        <li>Redes separadas por función (VLAN) y firewall entre ellas</li>
        <li>Cifrado TLS en el portal, el correo y la base de datos</li>
        <li>VPN con segundo factor (código TOTP) para el acceso remoto</li>
        <li>Datos cifrados en reposo en la base de datos y el almacenamiento</li>
      </ul>
    </div>
    <div class="tarjeta">
      <div class="letra">I</div><h3>Integridad</h3>
      <p style="margin:0;color:var(--suave)">La información no se altera sin que se note.</p>
      <ul class="lista">
        <li>AIDE detecta cambios no autorizados en archivos del sistema y del portal</li>
        <li>Registros centralizados de solo anexar, que no se pueden borrar</li>
        <li>Correo firmado con DKIM y validado con SPF y DMARC</li>
        <li>Snapshots y réplica del almacenamiento</li>
      </ul>
    </div>
    <div class="tarjeta">
      <div class="letra">D</div><h3>Disponibilidad</h3>
      <p style="margin:0;color:var(--suave)">Los servicios siguen funcionando aunque algo falle.</p>
      <ul class="lista">
        <li>Dos firewalls en alta disponibilidad (CARP)</li>
        <li>Dos servidores web con balanceo y dirección virtual compartida</li>
        <li>Base de datos con réplica que se puede promover</li>
        <li>DNS y correo con servidor secundario, y monitoreo con alertas</li>
      </ul>
    </div>
  </section>

  <section class="panel">
    <div class="barra"><h2>Fases del proyecto</h2></div>
    <div class="cuerpo">
      <ol class="linea-tiempo">
        <li><b>Fase 1 · Gestión</b><span>Análisis de riesgos, requisitos, historias de usuario y plan del proyecto.</span></li>
        <li><b>Fase 2 · Infraestructura base</b><span>Firewalls, VLAN, DNS, base de datos, almacenamiento, portal web y correo.</span></li>
        <li><b>Fase 3 · Gestión y seguridad</b><span>Monitoreo, registros centralizados, control de integridad, VPN, filtrado web y detección de intrusos.</span></li>
        <li style="padding-bottom:0"><b>Sustentación</b><span>Pruebas de alta disponibilidad y de seguridad en vivo.</span></li>
      </ol>
    </div>
  </section>

<?php elseif ($p === 'arquitectura'): ?>
  <h1 class="titulo">Arquitectura de la red</h1>
  <p class="bajada">La red se divide en zonas aisladas. Todo el tráfico entre zonas pasa por un par de firewalls en alta disponibilidad, que solo deja pasar lo necesario. Por seguridad, este portal público no muestra direcciones IP ni puertos internos.</p>

  <section class="panel">
    <div class="barra"><h2>Zonas y flujos principales</h2></div>
    <div class="cuerpo diagrama">
      <svg viewBox="0 0 860 360" role="img" aria-label="Diagrama de zonas de la red de Tempest">
        <defs><marker id="m" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse"><path d="M0 0 L10 5 L0 10 z" fill="currentColor" style="color:var(--suave)"/></marker></defs>
        <rect class="zona" x="330" y="14" width="200" height="56" rx="10"/>
        <text x="430" y="40" text-anchor="middle">Internet</text>
        <text class="sub" x="430" y="58" text-anchor="middle">clientes y servidores externos</text>
        <path class="flecha" d="M430 70 V112" marker-end="url(#m)"/>
        <rect class="fw" x="280" y="114" width="300" height="62" rx="10"/>
        <text class="fw-t" x="430" y="140" text-anchor="middle">Firewalls pfSense en HA (CARP)</text>
        <text class="fw-t" x="430" y="160" text-anchor="middle" style="font-weight:400;font-size:11px">Suricata · pfBlockerNG · VPN · NAT</text>
        <path class="flecha" d="M300 176 L120 232" marker-end="url(#m)"/>
        <path class="flecha" d="M380 176 L330 232" marker-end="url(#m)"/>
        <path class="flecha" d="M480 176 L530 232" marker-end="url(#m)"/>
        <path class="flecha" d="M560 176 L740 232" marker-end="url(#m)"/>
        <rect class="zona critica" x="20" y="234" width="200" height="104" rx="10"/>
        <text x="120" y="260" text-anchor="middle" style="font-weight:600">DMZ</text>
        <text class="sub" x="120" y="282" text-anchor="middle">Portal web × 2 (balanceado)</text>
        <text class="sub" x="120" y="300" text-anchor="middle">Correo principal y secundario</text>
        <text class="sub" x="120" y="318" text-anchor="middle">Única zona expuesta</text>
        <rect class="zona critica" x="232" y="234" width="196" height="104" rx="10"/>
        <text x="330" y="260" text-anchor="middle" style="font-weight:600">Servidores</text>
        <text class="sub" x="330" y="282" text-anchor="middle">DNS principal y secundario</text>
        <text class="sub" x="330" y="300" text-anchor="middle">Base de datos + réplica</text>
        <text class="sub" x="330" y="318" text-anchor="middle">Almacenamiento + réplica</text>
        <rect class="zona" x="440" y="234" width="196" height="104" rx="10"/>
        <text x="538" y="260" text-anchor="middle" style="font-weight:600">Usuarios</text>
        <text class="sub" x="538" y="282" text-anchor="middle">Equipos de los empleados</text>
        <text class="sub" x="538" y="300" text-anchor="middle">DNS filtrado</text>
        <text class="sub" x="538" y="318" text-anchor="middle">Invitados en red aparte</text>
        <rect class="zona critica" x="648" y="234" width="196" height="104" rx="10"/>
        <text x="746" y="260" text-anchor="middle" style="font-weight:600">Gestión</text>
        <text class="sub" x="746" y="282" text-anchor="middle">Monitoreo (Nagios)</text>
        <text class="sub" x="746" y="300" text-anchor="middle">Registros centralizados</text>
        <text class="sub" x="746" y="318" text-anchor="middle">Acceso solo por bastión</text>
      </svg>
    </div>
  </section>

  <section class="panel">
    <div class="barra"><h2>Qué hay en cada zona</h2></div>
    <table>
      <thead><tr><th>Zona</th><th>Servicios</th><th>Quién puede entrar</th></tr></thead>
      <tbody>
        <tr><td><b>DMZ</b></td><td>Portal web en dos servidores con balanceo; correo principal y secundario</td><td>Internet, solo al portal (HTTPS) y al correo (SMTP)</td></tr>
        <tr><td><b>Servidores</b></td><td>DNS, base de datos con réplica, almacenamiento de archivos con réplica</td><td>Solo el portal a la base de datos, y los usuarios a los archivos</td></tr>
        <tr><td><b>Usuarios</b></td><td>Equipos de los empleados</td><td>Nadie desde afuera; salen a Internet con filtrado</td></tr>
        <tr><td><b>Invitados</b></td><td>Visitantes</td><td>Solo Internet, sin acceso a la red interna</td></tr>
        <tr><td><b>Gestión</b></td><td>Monitoreo y registros de todos los equipos</td><td>Solo los administradores, a través de un bastión</td></tr>
      </tbody>
    </table>
  </section>

<?php elseif ($p === 'seguridad'): ?>
  <h1 class="titulo">Controles de seguridad</h1>
  <p class="bajada">Cada control responde a un riesgo identificado en el análisis del proyecto. Estos son los que protegen hoy la red de Tempest.</p>

  <section class="rejilla r3">
    <?php
    $controles = [
        ['Firewalls en alta disponibilidad', 'Dos pfSense con CARP: si uno falla, el otro toma su lugar en segundos sin que los usuarios lo noten.', 'D'],
        ['Detección de intrusos', 'Suricata analiza el tráfico de Internet y bloquea automáticamente a quien escanea o ataca.', 'C · I'],
        ['Filtrado de navegación', 'pfBlockerNG bloquea por DNS categorías prohibidas y la lista negra propia de la empresa.', 'C'],
        ['VPN con doble factor', 'El acceso remoto pide contraseña y un código temporal de una aplicación de autenticación.', 'C'],
        ['Cifrado en tránsito', 'TLS en el portal, el correo y la conexión entre el portal y la base de datos.', 'C · I'],
        ['Cifrado en reposo', 'La base de datos y el almacenamiento guardan los datos cifrados en disco.', 'C'],
        ['Control de integridad', 'AIDE compara cada 15 minutos los archivos críticos contra una foto autorizada y alerta si cambian.', 'I'],
        ['Registros centralizados', 'Todos los equipos envían sus registros a un servidor de gestión donde no se pueden borrar.', 'I'],
        ['Monitoreo y alertas', 'Nagios revisa cada minuto servidores y servicios, y avisa por correo cuando algo falla.', 'D'],
        ['Redundancia de servicios', 'Portal, base de datos, DNS, correo y almacenamiento tienen un segundo servidor listo.', 'D'],
        ['Correo autenticado', 'SPF, DKIM y DMARC evitan que alguien envíe correos haciéndose pasar por la empresa.', 'I'],
        ['Acceso administrativo restringido', 'Los servidores solo aceptan administración desde la red de gestión, a través del bastión.', 'C'],
    ];
    foreach ($controles as $k): ?>
      <div class="tarjeta">
        <div class="icono"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></div>
        <h3><?= $e($k[0]) ?></h3>
        <p style="margin:0 0 8px;color:var(--suave);font-size:.93rem"><?= $e($k[1]) ?></p>
        <span class="etq ok" title="Pilar de la tríada CID">CID: <?= $e($k[2]) ?></span>
      </div>
    <?php endforeach; ?>
  </section>

<?php elseif ($p === 'equipo'): ?>
  <h1 class="titulo">Equipo del proyecto</h1>
  <p class="bajada">Proyecto del curso de Ciberseguridad, Tecnología en Desarrollo de Software, Universidad del Valle, Seccional Buenaventura.</p>

  <section class="rejilla r3">
    <?php foreach ($integrantes as $i):
        $partes = explode(' ', $i[0]);
        $iniciales = mb_substr($partes[0], 0, 1) . mb_substr($partes[count($partes) - 2], 0, 1); ?>
      <div class="tarjeta persona">
        <div class="avatar" aria-hidden="true"><?= $e($iniciales) ?></div>
        <div><b><?= $e($i[0]) ?></b><small>Código <?= $e($i[1]) ?></small><small>Integrante</small></div>
      </div>
    <?php endforeach; ?>
  </section>

  <section class="panel">
    <div class="barra"><h2>Datos académicos</h2></div>
    <div class="cuerpo">
      <ul class="estado">
        <li><span>Curso</span><b>Ciberseguridad</b></li>
        <li><span>Docente</span><b>Cesar Yair Castro Murillo</b></li>
        <li><span>Programa</span><b>Tecnología en Desarrollo de Software</b></li>
        <li><span>Universidad</span><b>Universidad del Valle · Seccional Buenaventura</b></li>
        <li><span>Año</span><b>2026</b></li>
      </ul>
    </div>
  </section>
<?php endif; ?>

</main>

<footer>
  <div class="pie contenedor">
    <div>
      <div style="display:flex;align-items:center;gap:10px"><?= logo('logo') ?><b>Tempest · Proyecto CID 2026</b></div>
      <div style="margin-top:6px">Ciberseguridad · Universidad del Valle, Seccional Buenaventura</div>
      <div>Página servida por <?= $e($nodo) ?></div>
    </div>
    <div>
      <b>Integrantes</b>
      <ul>
        <?php foreach ($integrantes as $i): ?>
          <li><?= $e($i[0]) ?> · <?= $e($i[1]) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</footer>

<script type="application/json" id="datos"><?= $json ?></script>
<script>
(function () {
  'use strict';
  var datos = JSON.parse(document.getElementById('datos').textContent);
  if (datos.pagina !== 'facturas') return;

  var facturas = datos.facturas || [];
  var moneda = new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', maximumFractionDigits: 0 });
  var fechaF = new Intl.DateTimeFormat('es-CO', { dateStyle: 'medium', timeStyle: 'short' });
  var POR_PAGINA = 10;
  var estado = { col: 'id', dir: -1, pagina: 1 };
  var $ = function (id) { return document.getElementById(id); };

  function guardar(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  function leer(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
  function guardarS(k, v) { try { sessionStorage.setItem(k, v); } catch (e) {} }
  function leerS(k) { try { return sessionStorage.getItem(k); } catch (e) { return null; } }

  function aFecha(t) { var d = new Date(String(t).replace(' ', 'T')); return isNaN(d) ? String(t) : fechaF.format(d); }

  function filtradas() {
    var q = $('buscar').value.trim().toLowerCase().replace(/^#/, '');
    var lista = !q ? facturas.slice() : facturas.filter(function (f) {
      return f.cliente.toLowerCase().indexOf(q) !== -1 || String(f.id) === q;
    });
    var c = estado.col, d = estado.dir;
    return lista.sort(function (a, b) {
      return (typeof a[c] === 'string' ? a[c].localeCompare(b[c], 'es') : a[c] - b[c]) * d;
    });
  }

  function resumen(lista) {
    var total = lista.reduce(function (s, f) { return s + f.valor; }, 0);
    var clientes = {};
    lista.forEach(function (f) { clientes[f.cliente] = (clientes[f.cliente] || 0) + f.valor; });
    var ultima = facturas.reduce(function (m, f) { return (!m || f.id > m.id) ? f : m; }, null);
    $('k-cantidad').textContent = datos.ok ? lista.length : '—';
    $('k-cantidad-d').textContent = datos.ok ? (lista.length === facturas.length ? 'registradas' : 'de ' + facturas.length + ' (filtradas)') : 'sin conexión';
    $('k-total').textContent = datos.ok ? moneda.format(total) : '—';
    $('k-promedio').textContent = datos.ok && lista.length ? moneda.format(total / lista.length) : '—';
    $('k-clientes').textContent = datos.ok ? Object.keys(clientes).length + ' clientes distintos' : '';
    $('k-ultima').textContent = ultima ? '#' + ultima.id : '—';
    $('k-ultima-d').textContent = ultima ? ultima.cliente : '';
    grafico(clientes);
  }

  function grafico(clientes) {
    var filas = Object.keys(clientes).map(function (k) { return [k, clientes[k]]; })
      .sort(function (a, b) { return b[1] - a[1]; }).slice(0, 8);
    var caja = $('grafico');
    if (!filas.length) { caja.innerHTML = '<div class="vacio">Sin datos para graficar.</div>'; return; }
    var ns = 'http://www.w3.org/2000/svg', alto = 30, etq = 170, ancho = 560, max = filas[0][1] || 1;
    var svg = document.createElementNS(ns, 'svg');
    svg.setAttribute('viewBox', '0 0 ' + ancho + ' ' + (filas.length * alto + 4));
    svg.setAttribute('role', 'img');
    svg.setAttribute('aria-label', 'Valor facturado por cliente');
    filas.forEach(function (f, i) {
      var y = i * alto + 4, w = Math.max(2, (ancho - etq - 110) * f[1] / max);
      var t = document.createElementNS(ns, 'text');
      t.setAttribute('x', etq - 8); t.setAttribute('y', y + 17); t.setAttribute('text-anchor', 'end');
      t.textContent = f[0].length > 24 ? f[0].slice(0, 23) + '…' : f[0];
      var r = document.createElementNS(ns, 'rect');
      r.setAttribute('class', 'barra-g'); r.setAttribute('x', etq); r.setAttribute('y', y + 4);
      r.setAttribute('width', w); r.setAttribute('height', alto - 10); r.setAttribute('rx', 4);
      var tip = document.createElementNS(ns, 'title'); tip.textContent = f[0] + ': ' + moneda.format(f[1]); r.appendChild(tip);
      var v = document.createElementNS(ns, 'text');
      v.setAttribute('class', 'v'); v.setAttribute('x', etq + w + 6); v.setAttribute('y', y + 17);
      v.textContent = moneda.format(f[1]);
      svg.appendChild(t); svg.appendChild(r); svg.appendChild(v);
    });
    caja.textContent = ''; caja.appendChild(svg);
  }

  function tabla() {
    var lista = filtradas();
    var paginas = Math.max(1, Math.ceil(lista.length / POR_PAGINA));
    if (estado.pagina > paginas) estado.pagina = paginas;
    var desde = (estado.pagina - 1) * POR_PAGINA;
    var vistas = lista.slice(desde, desde + POR_PAGINA);
    var ultimaVista = Number(leerS('ultimaId') || 0);
    var cuerpo = $('cuerpo');
    cuerpo.textContent = '';

    vistas.forEach(function (f) {
      var tr = document.createElement('tr');
      tr.className = 'clic' + (ultimaVista && f.id > ultimaVista ? ' nueva' : '');
      tr.tabIndex = 0;
      [['#' + f.id, 'num'], [f.cliente, ''], [moneda.format(f.valor), 'num'], [aFecha(f.creada), 'col-fecha']].forEach(function (c) {
        var td = document.createElement('td'); td.textContent = c[0]; if (c[1]) td.className = c[1]; tr.appendChild(td);
      });
      tr.addEventListener('click', function () { abrir(f); });
      tr.addEventListener('keydown', function (ev) { if (ev.key === 'Enter') abrir(f); });
      cuerpo.appendChild(tr);
    });

    var vacio = $('vacio');
    vacio.hidden = datos.ok && lista.length > 0;
    vacio.textContent = !datos.ok ? 'No hay datos: la base de datos no está disponible.'
      : (facturas.length ? 'Ninguna factura coincide con la búsqueda.' : 'Todavía no hay facturas registradas.');

    $('pie-conteo').textContent = datos.ok && lista.length ? 'Mostrando ' + (desde + 1) + '–' + (desde + vistas.length) + ' de ' + lista.length : '';
    $('pag').textContent = estado.pagina + ' / ' + paginas;
    $('ant').disabled = estado.pagina <= 1;
    $('sig').disabled = estado.pagina >= paginas;
    document.querySelectorAll('th[data-col]').forEach(function (th) {
      th.setAttribute('aria-sort', th.dataset.col === estado.col ? (estado.dir === 1 ? 'ascending' : 'descending') : 'none');
    });
    resumen(lista);
  }

  function abrir(f) {
    $('d-titulo').textContent = 'Factura #' + f.id;
    var ul = $('d-lista'); ul.textContent = '';
    var mismas = facturas.filter(function (x) { return x.cliente === f.cliente; });
    [['Cliente', f.cliente], ['Valor', moneda.format(f.valor)], ['Fecha', aFecha(f.creada)],
     ['Facturas de este cliente', String(mismas.length)],
     ['Total de este cliente', moneda.format(mismas.reduce(function (s, x) { return s + x.valor; }, 0))],
     ['Leída desde', datos.servidorBD + ' vía ' + datos.nodo]].forEach(function (p) {
      var li = document.createElement('li'), a = document.createElement('span'), b = document.createElement('b');
      a.textContent = p[0]; b.textContent = p[1]; li.appendChild(a); li.appendChild(b); ul.appendChild(li);
    });
    var d = $('detalle');
    if (typeof d.showModal === 'function') d.showModal(); else d.setAttribute('open', '');
  }
  $('d-cerrar').addEventListener('click', function () { var d = $('detalle'); if (d.close) d.close(); else d.removeAttribute('open'); });

  function exportar() {
    var filas = [['numero', 'cliente', 'valor', 'fecha']].concat(filtradas().map(function (f) { return [f.id, f.cliente, f.valor, f.creada]; }));
    var csv = filas.map(function (r) {
      return r.map(function (v) {
        v = String(v);
        if (/^[=+\-@]/.test(v)) v = "'" + v;            // evita inyección de fórmulas al abrirlo en Excel
        return /[",;\n]/.test(v) ? '"' + v.replace(/"/g, '""') + '"' : v;
      }).join(',');
    }).join('\r\n');
    var url = URL.createObjectURL(new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8' }));
    var a = document.createElement('a'); a.href = url; a.download = 'facturas-tempest.csv';
    document.body.appendChild(a); a.click(); a.remove();
    setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
  }

  document.querySelectorAll('th[data-col]').forEach(function (th) {
    th.addEventListener('click', function () {
      var col = th.dataset.col;
      estado.dir = estado.col === col ? -estado.dir : (col === 'cliente' ? 1 : -1);
      estado.col = col; estado.pagina = 1; tabla();
    });
  });
  $('buscar').addEventListener('input', function () { estado.pagina = 1; tabla(); });
  $('ant').addEventListener('click', function () { estado.pagina--; tabla(); });
  $('sig').addEventListener('click', function () { estado.pagina++; tabla(); });
  $('csv').addEventListener('click', exportar);
  $('csv').disabled = !datos.ok || !facturas.length;

  // Actualización automática: deja ver en vivo el cambio de servidor web o de base de datos
  var auto = $('auto'), cuenta = $('cuenta'), reloj = null;
  function arrancar() {
    var s = 10; cuenta.textContent = '(' + s + ')';
    reloj = setInterval(function () { s--; cuenta.textContent = '(' + s + ')'; if (s <= 0) location.reload(); }, 1000);
  }
  auto.checked = leer('autoRecarga') === '1';
  auto.addEventListener('change', function () {
    guardar('autoRecarga', auto.checked ? '1' : '0');
    if (auto.checked) arrancar(); else { clearInterval(reloj); cuenta.textContent = ''; }
  });
  if (auto.checked) arrancar();

  tabla();
  var maxId = facturas.reduce(function (m, f) { return Math.max(m, f.id); }, 0);
  if (maxId) guardarS('ultimaId', String(maxId));
})();
</script>
</body>
</html>
