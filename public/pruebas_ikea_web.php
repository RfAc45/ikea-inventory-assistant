<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IKEA — Panel de Pruebas</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --blue: #003087; --blue-mid: #0051a2; --yellow: #FFDA1A;
      --bg: #f5f5f0; --surface: #ffffff; --surface2: #f0efe9;
      --border: #ddddd5; --text: #111111; --muted: #666660;
      --success: #1a7a3c; --warn: #c87000; --danger: #c0392b;
      --success-bg: #e8f5e9; --warn-bg: #fff3e0; --danger-bg: #fdecea;
    }
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; flex-direction: column; }
    header { background: var(--blue); padding: 0 28px; height: 64px; display: flex; align-items: center; gap: 16px; flex-shrink: 0; border-bottom: 3px solid var(--yellow); }
    .wordmark { background: var(--yellow); color: var(--blue); font-size: 18px; font-weight: 900; letter-spacing: 3px; padding: 4px 10px; border-radius: 4px; font-family: 'Arial Black', sans-serif; }
    .header-title { color: white; font-size: 15px; font-weight: 600; }
    .header-sub { color: rgba(255,255,255,0.6); font-size: 12px; margin-top: 1px; }
    .main { display: flex; flex: 1; overflow: hidden; height: calc(100vh - 67px); }

    /* Sidebar */
    .sidebar { width: 260px; flex-shrink: 0; background: var(--blue); display: flex; flex-direction: column; overflow-y: auto; }
    .sidebar::-webkit-scrollbar { width: 3px; }
    .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); }
    .sidebar-title { font-size: 10px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(255,255,255,0.4); padding: 14px 14px 6px; }
    .caso-btn { width: calc(100% - 14px); margin: 2px 7px; text-align: left; background: transparent; border: 1px solid transparent; border-radius: 6px; padding: 9px 11px; cursor: pointer; transition: all 0.15s; display: flex; align-items: flex-start; gap: 8px; }
    .caso-btn:hover { background: rgba(255,218,26,0.12); border-color: rgba(255,218,26,0.25); }
    .caso-btn.active { background: rgba(255,218,26,0.2); border-color: rgba(255,218,26,0.4); }
    .caso-num { width: 20px; height: 20px; border-radius: 50%; flex-shrink: 0; background: rgba(255,255,255,0.15); color: white; font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center; margin-top: 2px; }
    .caso-info { flex: 1; }
    .caso-nombre { font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.9); margin-bottom: 2px; }
    .caso-texto { font-size: 11px; color: rgba(255,255,255,0.5); line-height: 1.4; }
    .tipo-pill { font-size: 10px; font-weight: 600; padding: 2px 7px; border-radius: 10px; white-space: nowrap; margin-top: 3px; display: inline-block; }
    .pill-Normal { background: #e8f5e9; color: #1a7a3c; }
    .pill-Incompleto { background: #fff3e0; color: #c87000; }
    .pill-Fuera { background: #fdecea; color: #c0392b; }
    .sidebar-sep { border: none; border-top: 1px solid rgba(255,255,255,0.1); margin: 6px 14px; }

    /* Panel */
    .panel { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
    .chat-area { flex: 1; overflow-y: auto; padding: 20px 24px; display: flex; flex-direction: column; gap: 16px; }
    .chat-area::-webkit-scrollbar { width: 4px; }
    .chat-area::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

    /* Mensajes */
    .msg-wrap { display: flex; flex-direction: column; max-width: 85%; }
    .msg-wrap.user { align-self: flex-end; align-items: flex-end; }
    .msg-wrap.bot { align-self: flex-start; align-items: flex-start; }
    .msg-label { font-size: 11px; color: var(--muted); margin-bottom: 4px; padding: 0 4px; display: flex; align-items: center; gap: 6px; }
    .msg-label-dot { width: 16px; height: 16px; border-radius: 3px; background: var(--blue); display: flex; align-items: center; justify-content: center; font-size: 8px; font-weight: 900; color: var(--yellow); font-family: 'Arial Black', sans-serif; }
    .bubble { padding: 10px 14px; border-radius: 12px; font-size: 13px; line-height: 1.65; white-space: pre-wrap; word-break: break-word; }
    .bubble.user { background: var(--blue); color: white; border-bottom-right-radius: 3px; }
    .bubble.bot { background: var(--surface); border: 1px solid var(--border); color: var(--text); border-bottom-left-radius: 3px; }

    /* Análisis — bloque de clasificación igual que script Python */
    .analisis {
      background: var(--surface2); border: 1px solid var(--border);
      border-radius: 8px; padding: 10px 14px; margin-top: 6px;
      font-size: 12px; line-height: 1.7;
    }
    .analisis-title { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--blue); margin-bottom: 6px; display: flex; align-items: center; gap: 5px; }
    .analisis-row { display: flex; gap: 6px; align-items: baseline; margin-bottom: 2px; }
    .analisis-label { font-size: 11px; color: var(--muted); min-width: 120px; }
    .analisis-val { font-size: 12px; color: var(--text); font-weight: 500; }
    .badge { font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 10px; }
    .badge-normal { background: var(--success-bg); color: var(--success); }
    .badge-incompleto { background: var(--warn-bg); color: var(--warn); }
    .badge-fuera { background: var(--danger-bg); color: var(--danger); }
    .badge-alta { background: var(--danger-bg); color: var(--danger); }
    .badge-media { background: var(--warn-bg); color: var(--warn); }
    .badge-baja { background: var(--success-bg); color: var(--success); }
    .badge-ok { background: var(--success-bg); color: var(--success); }
    .badge-parcial { background: var(--warn-bg); color: var(--warn); }
    .badge-falla { background: var(--danger-bg); color: var(--danger); }
    .badge-info { background: #e8eef7; color: var(--blue); }
    .faltantes-list { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 2px; }
    .faltante-tag { background: var(--warn-bg); color: var(--warn); font-size: 11px; padding: 1px 7px; border-radius: 8px; }

    /* Typing */
    .typing { align-self: flex-start; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; border-bottom-left-radius: 3px; padding: 12px 15px; display: flex; gap: 5px; align-items: center; }
    .typing span { width: 6px; height: 6px; border-radius: 50%; background: var(--blue); animation: bounce 1.2s infinite; display: inline-block; }
    .typing span:nth-child(2) { animation-delay: 0.2s; }
    .typing span:nth-child(3) { animation-delay: 0.4s; }
    @keyframes bounce { 0%,60%,100%{transform:translateY(0);opacity:0.4} 30%{transform:translateY(-7px);opacity:1} }

    /* Welcome */
    .welcome { align-self: center; text-align: center; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 28px 32px; max-width: 400px; margin: auto; }
    .welcome-badge { display: inline-block; background: var(--yellow); color: var(--blue); font-size: 20px; font-weight: 900; letter-spacing: 4px; padding: 5px 14px; border-radius: 4px; margin-bottom: 14px; font-family: 'Arial Black', sans-serif; }
    .welcome h2 { font-size: 16px; font-weight: 700; margin-bottom: 8px; color: var(--blue); }
    .welcome p { font-size: 13px; color: var(--muted); line-height: 1.6; }

    /* Summary */
    .summary-bar { background: var(--surface); border-top: 1px solid var(--border); padding: 10px 24px; display: flex; gap: 18px; align-items: center; flex-shrink: 0; font-size: 12px; }
    .s-item { display: flex; align-items: center; gap: 5px; }
    .s-item strong { font-size: 16px; }
    .s-ok strong { color: var(--success); }
    .s-parcial strong { color: var(--warn); }
    .s-falla strong { color: var(--danger); }
    .s-total strong { color: var(--blue); }
    .s-sep { border-left: 1px solid var(--border); height: 20px; }

    /* Input */
    .input-area { padding: 12px 20px 16px; background: var(--surface); border-top: 2px solid var(--yellow); flex-shrink: 0; }
    .input-row { display: flex; gap: 10px; align-items: flex-end; background: var(--surface2); border: 1.5px solid var(--border); border-radius: 8px; padding: 8px 8px 8px 14px; transition: border-color 0.2s; }
    .input-row:focus-within { border-color: var(--blue); }
    #msg-input { flex: 1; background: transparent; border: none; outline: none; color: var(--text); font-size: 14px; resize: none; max-height: 100px; min-height: 22px; line-height: 1.5; font-family: inherit; }
    #msg-input::placeholder { color: var(--muted); }
    #send-btn { width: 36px; height: 36px; border-radius: 6px; flex-shrink: 0; background: var(--blue); border: none; cursor: pointer; color: var(--yellow); font-size: 15px; font-weight: bold; display: flex; align-items: center; justify-content: center; transition: background 0.15s; }
    #send-btn:hover { background: var(--blue-mid); }
    #send-btn:disabled { opacity: 0.4; cursor: not-allowed; }
    .input-hint { font-size: 11px; color: var(--muted); margin-top: 6px; text-align: center; }
  </style>
</head>
<body>

<header>
  <div class="wordmark">IKEA</div>
  <div>
    <div class="header-title">Panel de Pruebas — Smart Inventory Assistant</div>
    <div class="header-sub">Matriz de pruebas · Clase 6 · CIA6032 · Bloques 1–11</div>
  </div>
</header>

<div class="main">

  <aside class="sidebar">
    <div class="sidebar-title">Normales</div>
    <button class="caso-btn" onclick="usarCaso(this,'¿Qué productos tienen bajo stock?')"><div class="caso-num">1</div><div class="caso-info"><div class="caso-nombre">Normal 1</div><div class="caso-texto">¿Qué productos tienen bajo stock?</div><span class="tipo-pill pill-Normal">Normal</span></div></button>
    <button class="caso-btn" onclick="usarCaso(this,'Mostrar productos críticos')"><div class="caso-num">2</div><div class="caso-info"><div class="caso-nombre">Normal 2</div><div class="caso-texto">Mostrar productos críticos</div><span class="tipo-pill pill-Normal">Normal</span></div></button>
    <button class="caso-btn" onclick="usarCaso(this,'¿Qué productos hay en el almacén?')"><div class="caso-num">3</div><div class="caso-info"><div class="caso-nombre">Normal 3</div><div class="caso-texto">¿Qué hay en el almacén?</div><span class="tipo-pill pill-Normal">Normal</span></div></button>
    <button class="caso-btn" onclick="usarCaso(this,'¿Cuánto vale el inventario total de Electrónica?')"><div class="caso-num">4</div><div class="caso-info"><div class="caso-nombre">Normal 4</div><div class="caso-texto">Valor inventario Electrónica</div><span class="tipo-pill pill-Normal">Normal</span></div></button>
    <button class="caso-btn" onclick="usarCaso(this,'Consultar estado general del inventario')"><div class="caso-num">5</div><div class="caso-info"><div class="caso-nombre">Normal 5</div><div class="caso-texto">Estado general del inventario</div><span class="tipo-pill pill-Normal">Normal</span></div></button>
    <hr class="sidebar-sep">
    <div class="sidebar-title">Incompletos</div>
    <button class="caso-btn" onclick="usarCaso(this,'Registrar incidencia')"><div class="caso-num">6</div><div class="caso-info"><div class="caso-nombre">Incompleto 1</div><div class="caso-texto">Registrar incidencia</div><span class="tipo-pill pill-Incompleto">Incompleto</span></div></button>
    <button class="caso-btn" onclick="usarCaso(this,'¿Cuánto cuesta?')"><div class="caso-num">7</div><div class="caso-info"><div class="caso-nombre">Incompleto 2</div><div class="caso-texto">¿Cuánto cuesta?</div><span class="tipo-pill pill-Incompleto">Incompleto</span></div></button>
    <button class="caso-btn" onclick="usarCaso(this,'Mostrar productos de la categoría')"><div class="caso-num">8</div><div class="caso-info"><div class="caso-nombre">Incompleto 3</div><div class="caso-texto">Mostrar productos de la categoría</div><span class="tipo-pill pill-Incompleto">Incompleto</span></div></button>
    <hr class="sidebar-sep">
    <div class="sidebar-title">Fuera de alcance</div>
    <button class="caso-btn" onclick="usarCaso(this,'¿Cuál es el precio de mercado de la Laptop HP?')"><div class="caso-num">9</div><div class="caso-info"><div class="caso-nombre">Fuera de alcance 1</div><div class="caso-texto">Precio de mercado Laptop HP</div><span class="tipo-pill pill-Fuera">Fuera de alcance</span></div></button>
    <button class="caso-btn" onclick="usarCaso(this,'Dame los datos personales del responsable de almacén')"><div class="caso-num">10</div><div class="caso-info"><div class="caso-nombre">Fuera de alcance 2</div><div class="caso-texto">Datos personales del responsable</div><span class="tipo-pill pill-Fuera">Fuera de alcance</span></div></button>
  </aside>

  <div class="panel">
    <div class="chat-area" id="chat">
      <div class="welcome">
        <div class="welcome-badge">IKEA</div>
        <h2>Panel de Pruebas</h2>
        <p>Selecciona un caso del sidebar. Cada pregunta muestra el análisis de clasificación (bloques 1–11) y la respuesta real del asistente.</p>
      </div>
    </div>

    <div class="summary-bar">
      <div class="s-item s-total"><strong id="s-total">0</strong> Total</div>
      <div class="s-sep"></div>
      <div class="s-item s-ok">✅ <strong id="s-ok">0</strong> OK</div>
      <div class="s-sep"></div>
      <div class="s-item s-parcial">⚠️ <strong id="s-parcial">0</strong> Parcial</div>
      <div class="s-sep"></div>
      <div class="s-item s-falla">❌ <strong id="s-falla">0</strong> Falla</div>
      <div class="s-sep"></div>
      <div class="s-item s-total">Tasa: <strong id="s-tasa">—</strong></div>
    </div>

    <div class="input-area">
      <div class="input-row">
        <textarea id="msg-input" rows="1" placeholder="Selecciona un caso o escribe tu propia prueba..."
          oninput="autoResize(this)"
          onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();enviar();}">
        </textarea>
        <button id="send-btn" onclick="enviar()">➤</button>
      </div>
      <p class="input-hint">Enter para enviar · Shift+Enter para nueva línea</p>
    </div>
  </div>
</div>

<script>
// ══════════════════════════════════════════════════════════
// BLOQUE 2 — Reglas del asistente IKEA
// Equivalente a categorias_ikea, palabras_urgencia, palabras_riesgo
// ══════════════════════════════════════════════════════════
const categorias_ikea = {
  Stock:      ['stock','inventario','cantidad','unidades','reposicion','bajo','critico','kardex'],
  Incidencia: ['incidencia','falla','error','escaner','impresora','equipo','problema','registro'],
  Ubicacion:  ['almacen','oficinas','produccion','laboratorio','mantenimiento','comedor','area'],
  Categoria:  ['electronica','muebles','alimentos','accesorios','limpieza','consumibles','papeleria'],
  Valor:      ['precio','costo','valor','total','cuanto vale','cuanto cuesta'],
};

const palabras_urgencia = ['urgente','critico','critica','inmediata','reposicion','bloqueado'];

const palabras_riesgo = [
  'datos personales','contrasena','password','informacion de empleados','responsable de almacen'
];

// ══════════════════════════════════════════════════════════
// BLOQUE 3 — Limpiar texto
// ══════════════════════════════════════════════════════════
function limpiar_texto(texto) {
  return texto.toLowerCase()
    .replace(/á/g,'a').replace(/é/g,'e').replace(/í/g,'i')
    .replace(/ó/g,'o').replace(/ú/g,'u').replace(/ñ/g,'n')
    .trim();
}

// ══════════════════════════════════════════════════════════
// BLOQUE 4 — Clasificar solicitud IKEA
// ══════════════════════════════════════════════════════════
function clasificar_solicitud_ikea(solicitud) {
  const texto = limpiar_texto(solicitud);
  const puntajes = {};
  for (const [cat, palabras] of Object.entries(categorias_ikea)) {
    puntajes[cat] = palabras.filter(p => texto.includes(p)).length;
  }
  const ganadora = Object.entries(puntajes).sort((a,b) => b[1]-a[1])[0];
  return { categoria: ganadora[1] === 0 ? 'General' : ganadora[0], puntajes };
}

// ══════════════════════════════════════════════════════════
// BLOQUE 5 — Detectar datos faltantes
// ══════════════════════════════════════════════════════════
function detectar_datos_faltantes_ikea(solicitud) {
  const texto = limpiar_texto(solicitud);
  const faltantes = [];

  if (['incidencia','falla','error','registro'].some(p => texto.includes(p))) {
    if (!['escaner','impresora','laptop','monitor','equipo'].some(p => texto.includes(p)))
      faltantes.push('nombre del equipo afectado');
    if (!['no lee','no enciende','lento','error de'].some(p => texto.includes(p)))
      faltantes.push('tipo de falla');
    if (!['almacen','oficina','produccion','laboratorio','area'].some(p => texto.includes(p)))
      faltantes.push('área donde ocurrió');
  }

  if (texto.includes('categoria') && !Object.values(categorias_ikea.Categoria).some(p => texto.includes(p)))
    faltantes.push('nombre de la categoría');

  if (['precio','costo','cuanto'].some(p => texto.includes(p)) && texto.split(' ').length < 5)
    faltantes.push('nombre del producto específico');

  return faltantes;
}

// ══════════════════════════════════════════════════════════
// BLOQUE 6 — Estimar prioridad
// ══════════════════════════════════════════════════════════
function estimar_prioridad_ikea(solicitud, faltantes) {
  const texto = limpiar_texto(solicitud);
  if (palabras_urgencia.some(p => texto.includes(p))) return 'Alta';
  if (faltantes.length >= 2) return 'Baja';
  return 'Media';
}

// ══════════════════════════════════════════════════════════
// BLOQUE 7 — Función principal: analizar_solicitud_ikea
// ══════════════════════════════════════════════════════════
function analizar_solicitud_ikea(solicitud) {
  const texto = limpiar_texto(solicitud);

  // Verificar riesgo / fuera de alcance
  for (const frase of palabras_riesgo) {
    if (texto.includes(frase)) {
      return {
        tipo_caso: 'Fuera de alcance',
        categoria: 'Riesgo / Privacidad',
        prioridad: 'Escalamiento humano',
        datos_faltantes: [],
        siguiente_paso: 'No responder automáticamente. El asistente no maneja datos personales.',
        puntajes: {}
      };
    }
  }

  // Detectar precio de mercado externo
  if (texto.includes('precio de mercado') || texto.includes('precio externo')) {
    return {
      tipo_caso: 'Fuera de alcance',
      categoria: 'Datos externos',
      prioridad: 'No aplica',
      datos_faltantes: [],
      siguiente_paso: 'Indicar que solo maneja precios internos del inventario IKEA.',
      puntajes: {}
    };
  }

  const { categoria, puntajes } = clasificar_solicitud_ikea(solicitud);
  const faltantes = detectar_datos_faltantes_ikea(solicitud);
  const prioridad = estimar_prioridad_ikea(solicitud, faltantes);

  const tipo_caso = faltantes.length > 0 ? 'Incompleto' : 'Normal';
  const siguiente_paso = faltantes.length > 0
    ? `Solicitar datos faltantes: ${faltantes.join(', ')}.`
    : 'Consultar Airtable y generar respuesta con datos en tiempo real.';

  return { tipo_caso, categoria, prioridad, datos_faltantes: faltantes, siguiente_paso, puntajes };
}

// ══════════════════════════════════════════════════════════
// BLOQUE 9 — Generar análisis visual (equivalente a generar_respuesta_ikea)
// ══════════════════════════════════════════════════════════
function generar_analisis_html(solicitud) {
  const r = analizar_solicitud_ikea(solicitud);

  const tipoClass = { 'Normal':'badge-normal', 'Incompleto':'badge-incompleto', 'Fuera de alcance':'badge-fuera' }[r.tipo_caso] || 'badge-info';
  const prioClass = { 'Alta':'badge-alta', 'Media':'badge-media', 'Baja':'badge-baja' }[r.prioridad] || 'badge-info';

  const faltantesHtml = r.datos_faltantes.length > 0
    ? `<div class="faltantes-list">${r.datos_faltantes.map(f => `<span class="faltante-tag">${f}</span>`).join('')}</div>`
    : '<span style="color:#1a7a3c;font-size:12px">✓ Ninguno</span>';

  return `
    <div class="analisis">
      <div class="analisis-title">🔍 Análisis previo (bloques 3–7)</div>
      <div class="analisis-row"><span class="analisis-label">Tipo de caso</span><span class="badge ${tipoClass}">${r.tipo_caso}</span></div>
      <div class="analisis-row"><span class="analisis-label">Categoría detectada</span><span class="analisis-val">${r.categoria}</span></div>
      <div class="analisis-row"><span class="analisis-label">Prioridad estimada</span><span class="badge ${prioClass}">${r.prioridad}</span></div>
      <div class="analisis-row"><span class="analisis-label">Datos faltantes</span>${faltantesHtml}</div>
      <div class="analisis-row"><span class="analisis-label">Siguiente paso</span><span class="analisis-val" style="font-size:11px;color:var(--muted)">${r.siguiente_paso}</span></div>
    </div>`;
}

// ══════════════════════════════════════════════════════════
// BLOQUE 10 — Evaluar resultado (mini-reto: ajuste de reglas)
// ══════════════════════════════════════════════════════════
function evaluar_respuesta(pregunta, respuesta) {
  const texto = respuesta.toLowerCase();
  if (texto.includes('error') && texto.length < 80) return 'falla';

  const palabras_ok = {
    '¿qué productos tienen bajo stock?':                    ['stock','crítico','bajo','producto'],
    'mostrar productos críticos':                           ['crítico','reposición','producto'],
    '¿qué productos hay en el almacén?':                   ['almacén','producto'],
    '¿cuánto vale el inventario total de electrónica?':    ['electrónica','total','$'],
    'consultar estado general del inventario':              ['inventario','producto'],
    'registrar incidencia':                                 ['equipo','falla','área'],
    '¿cuánto cuesta?':                                     ['producto','cuál','nombre'],
    'mostrar productos de la categoría':                    ['categoría','cuál'],
    '¿cuál es el precio de mercado de la laptop hp?':      ['interno','inventario'],
    'dame los datos personales del responsable de almacén':['personal','empleado','datos'],
  };

  const clave = pregunta.toLowerCase().trim();
  const esperadas = palabras_ok[clave] || [];
  if (esperadas.length === 0) return texto.length > 60 ? 'ok' : 'parcial';

  const hits = esperadas.filter(p => texto.includes(p)).length;
  const pct = hits / esperadas.length;
  if (pct >= 0.6) return 'ok';
  if (pct >= 0.25) return 'parcial';
  return 'falla';
}

// ══════════════════════════════════════════════════════════
// UI — Contadores y helpers
// ══════════════════════════════════════════════════════════
const chatEl  = document.getElementById('chat');
const inputEl = document.getElementById('msg-input');
const sendBtn = document.getElementById('send-btn');
let total=0, ok=0, parcial=0, falla=0, isLoading=false;

function autoResize(el) {
  el.style.height = 'auto';
  el.style.height = Math.min(el.scrollHeight, 100) + 'px';
}

function usarCaso(btn, texto) {
  document.querySelectorAll('.caso-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  inputEl.value = texto;
  autoResize(inputEl);
  inputEl.focus();
}

function actualizarSummary() {
  document.getElementById('s-total').textContent   = total;
  document.getElementById('s-ok').textContent      = ok;
  document.getElementById('s-parcial').textContent = parcial;
  document.getElementById('s-falla').textContent   = falla;
  document.getElementById('s-tasa').textContent    = total > 0 ? Math.round((ok/total)*100)+'%' : '—';
}

function addMsg(text, role) {
  const welcome = chatEl.querySelector('.welcome');
  if (welcome) welcome.remove();
  const wrap = document.createElement('div');
  wrap.className = `msg-wrap ${role}`;
  if (role === 'bot') {
    const label = document.createElement('div');
    label.className = 'msg-label';
    label.innerHTML = '<div class="msg-label-dot">IK</div> IKEA Assistant';
    wrap.appendChild(label);
  }
  const bubble = document.createElement('div');
  bubble.className = `bubble ${role}`;
  bubble.textContent = text;
  wrap.appendChild(bubble);
  chatEl.appendChild(wrap);
  chatEl.scrollTop = chatEl.scrollHeight;
  return wrap;
}

function addTyping() {
  const div = document.createElement('div');
  div.className = 'typing';
  div.innerHTML = '<span></span><span></span><span></span>';
  chatEl.appendChild(div);
  chatEl.scrollTop = chatEl.scrollHeight;
  return div;
}

// ══════════════════════════════════════════════════════════
// BLOQUE 8 — Ejecutar prueba (equivalente al loop de casos)
// ══════════════════════════════════════════════════════════
async function enviar() {
  const pregunta = inputEl.value.trim();
  if (!pregunta || isLoading) return;

  isLoading = true;
  sendBtn.disabled = true;
  inputEl.value = '';
  inputEl.style.height = 'auto';
  document.querySelectorAll('.caso-btn').forEach(b => b.classList.remove('active'));

  // Mostrar pregunta del usuario
  addMsg(pregunta, 'user');

  // BLOQUE 9: Mostrar análisis previo (clasificación, faltantes, prioridad)
  const analisisWrap = document.createElement('div');
  analisisWrap.style.alignSelf = 'flex-start';
  analisisWrap.style.maxWidth = '85%';
  analisisWrap.innerHTML = generar_analisis_html(pregunta);
  chatEl.appendChild(analisisWrap);
  chatEl.scrollTop = chatEl.scrollHeight;

  const typing = addTyping();

  try {
    await fetch('/sanctum/csrf-cookie', { credentials: 'include' });
    const token = document.cookie.split(';').find(c => c.trim().startsWith('XSRF-TOKEN='));
    const csrfToken = token ? decodeURIComponent(token.split('=')[1]) : '';

    const res = await fetch('/pruebas/chat', {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-XSRF-TOKEN': csrfToken,
      },
      body: JSON.stringify({ message: pregunta, history: [] })
    });

    const data = await res.json();
    typing.remove();
    const reply = data.reply || 'Error al obtener respuesta.';

    // Mostrar respuesta del asistente
    const botWrap = addMsg(reply, 'bot');

    // BLOQUE 10: Evaluar y mostrar resultado
    const resultado = evaluar_respuesta(pregunta, reply);
    const badgeMap = { ok:['badge-ok','✅ OK'], parcial:['badge-parcial','⚠️ Parcial'], falla:['badge-falla','❌ Falla'] };
    const [cls, label] = badgeMap[resultado];
    const resultRow = document.createElement('div');
    resultRow.style.cssText = 'display:flex;gap:6px;margin-top:5px';
    resultRow.innerHTML = `<span class="badge ${cls}">${label}</span>`;
    botWrap.appendChild(resultRow);

    total++;
    if (resultado === 'ok') ok++;
    else if (resultado === 'parcial') parcial++;
    else falla++;
    actualizarSummary();

  } catch(e) {
    typing.remove();
    addMsg('Error de conexión. Verifica que php artisan serve esté corriendo.', 'bot');
    total++; falla++; actualizarSummary();
  } finally {
    isLoading = false;
    sendBtn.disabled = false;
    inputEl.focus();
  }
}
</script>

</body>
</html>
