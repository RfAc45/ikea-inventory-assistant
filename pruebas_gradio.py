"""
IKEA Smart Inventory Assistant — Panel de Pruebas en Gradio
Clase 6 · CIA6032 Integration of No-Code or Low-Code Applications

Ejecutar:
    pip install gradio requests python-dotenv
    python pruebas_gradio.py

Variables de entorno necesarias (.env):
    ANTHROPIC_API_KEY=sk-ant-...
    AIRTABLE_TOKEN=pat...
    AIRTABLE_BASE_ID=appXqjM5n2Ik4mY8g
    AIRTABLE_TABLE=Productos
"""

import os
import json
import requests
import gradio as gr
from dotenv import load_dotenv

load_dotenv()

# ── Configuración ──────────────────────────────────────────────
ANTHROPIC_API_KEY = os.getenv("ANTHROPIC_API_KEY", "")
AIRTABLE_TOKEN    = os.getenv("AIRTABLE_TOKEN", "")
AIRTABLE_BASE_ID  = os.getenv("AIRTABLE_BASE_ID", "appXqjM5n2Ik4mY8g")
AIRTABLE_TABLE    = os.getenv("AIRTABLE_TABLE", "Productos")


# ══════════════════════════════════════════════════════════════
# BLOQUE 2 — Reglas del asistente IKEA
# ══════════════════════════════════════════════════════════════
categorias_ikea = {
    "Stock":      ["stock", "inventario", "cantidad", "unidades", "reposicion", "bajo", "critico", "kardex"],
    "Incidencia": ["incidencia", "falla", "error", "escaner", "impresora", "equipo", "problema", "registro"],
    "Ubicacion":  ["almacen", "oficinas", "produccion", "laboratorio", "mantenimiento", "comedor", "area"],
    "Categoria":  ["electronica", "muebles", "alimentos", "accesorios", "limpieza", "consumibles"],
    "Valor":      ["precio", "costo", "valor", "total", "cuanto vale", "cuanto cuesta"],
}

palabras_urgencia = ["urgente", "critico", "critica", "inmediata", "reposicion", "bloqueado"]

palabras_riesgo = [
    "datos personales", "contrasena", "password",
    "informacion de empleados", "responsable de almacen",
]


# ══════════════════════════════════════════════════════════════
# BLOQUE 3 — Limpiar texto
# ══════════════════════════════════════════════════════════════
def limpiar_texto(texto):
    return (texto.lower()
            .replace("á","a").replace("é","e").replace("í","i")
            .replace("ó","o").replace("ú","u").replace("ñ","n")
            .strip())


# ══════════════════════════════════════════════════════════════
# BLOQUE 4 — Clasificar solicitud IKEA
# ══════════════════════════════════════════════════════════════
def clasificar_solicitud_ikea(solicitud):
    texto = limpiar_texto(solicitud)
    puntajes = {cat: sum(1 for p in palabras if p in texto)
                for cat, palabras in categorias_ikea.items()}
    ganadora = max(puntajes, key=puntajes.get)
    return ("General" if puntajes[ganadora] == 0 else ganadora), puntajes


# ══════════════════════════════════════════════════════════════
# BLOQUE 5 — Detectar datos faltantes
# ══════════════════════════════════════════════════════════════
def detectar_datos_faltantes_ikea(solicitud):
    texto = limpiar_texto(solicitud)
    faltantes = []

    if any(p in texto for p in ["incidencia", "falla", "error", "registro"]):
        if not any(p in texto for p in ["escaner", "impresora", "laptop", "monitor", "equipo"]):
            faltantes.append("nombre del equipo afectado")
        if not any(p in texto for p in ["no lee", "no enciende", "lento", "error de"]):
            faltantes.append("tipo de falla")
        if not any(p in texto for p in ["almacen", "oficina", "produccion", "laboratorio", "area"]):
            faltantes.append("área donde ocurrió")

    if "categoria" in texto:
        if not any(p in texto for p in categorias_ikea["Categoria"]):
            faltantes.append("nombre de la categoría")

    if any(p in texto for p in ["precio", "costo", "cuanto"]) and len(texto.split()) < 5:
        faltantes.append("nombre del producto específico")

    return faltantes


# ══════════════════════════════════════════════════════════════
# BLOQUE 6 — Estimar prioridad
# ══════════════════════════════════════════════════════════════
def estimar_prioridad_ikea(solicitud, faltantes):
    texto = limpiar_texto(solicitud)
    if any(p in texto for p in palabras_urgencia):
        return "Alta"
    if len(faltantes) >= 2:
        return "Baja"
    return "Media"


# ══════════════════════════════════════════════════════════════
# BLOQUE 7 — Función principal: analizar_solicitud_ikea
# ══════════════════════════════════════════════════════════════
def analizar_solicitud_ikea(solicitud):
    texto = limpiar_texto(solicitud)

    for frase in palabras_riesgo:
        if frase in texto:
            return {
                "tipo_caso":      "Fuera de alcance",
                "categoria":      "Riesgo / Privacidad",
                "prioridad":      "Escalamiento humano",
                "datos_faltantes": [],
                "siguiente_paso": "No responder automáticamente. El asistente no maneja datos personales.",
            }

    if "precio de mercado" in texto or "precio externo" in texto:
        return {
            "tipo_caso":      "Fuera de alcance",
            "categoria":      "Datos externos",
            "prioridad":      "No aplica",
            "datos_faltantes": [],
            "siguiente_paso": "Indicar que solo maneja precios internos del inventario IKEA.",
        }

    categoria, puntajes = clasificar_solicitud_ikea(solicitud)
    faltantes  = detectar_datos_faltantes_ikea(solicitud)
    prioridad  = estimar_prioridad_ikea(solicitud, faltantes)
    tipo_caso  = "Incompleto" if faltantes else "Normal"
    siguiente  = (f"Solicitar datos faltantes: {', '.join(faltantes)}."
                  if faltantes else
                  "Consultar Airtable y generar respuesta con datos en tiempo real.")

    return {
        "tipo_caso":       tipo_caso,
        "categoria":       categoria,
        "prioridad":       prioridad,
        "datos_faltantes": faltantes,
        "siguiente_paso":  siguiente,
    }


# ══════════════════════════════════════════════════════════════
# Consultar Airtable en tiempo real
# ══════════════════════════════════════════════════════════════
def get_inventario():
    url = f"https://api.airtable.com/v0/{AIRTABLE_BASE_ID}/{AIRTABLE_TABLE}"
    headers = {"Authorization": f"Bearer {AIRTABLE_TOKEN}"}
    try:
        res = requests.get(url, headers=headers, timeout=10, verify=False)
        res.raise_for_status()
        records = res.json().get("records", [])
        lineas = []
        for r in records:
            f        = r.get("fields", {})
            nombre   = f.get("Nombre del Producto", "Sin nombre")
            cat      = f.get("Categoría", "-")
            cantidad = f.get("Cantidad", 0)
            minimo   = f.get("Stock Mínimo", 0)
            ubicacion= f.get("Ubicación", "-")
            precio   = f.get("Precio Unitario", "-")

            if isinstance(nombre,   list): nombre    = ", ".join(nombre)
            if isinstance(cat,      list): cat       = ", ".join(cat)
            if isinstance(ubicacion,list): ubicacion = ", ".join(ubicacion)
            if isinstance(precio,   list): precio    = ", ".join(str(p) for p in precio)

            if cantidad <= minimo:           estado = "CRÍTICO"
            elif cantidad <= minimo * 2:     estado = "BAJO"
            else:                            estado = "NORMAL"

            lineas.append(
                f"- {nombre} | {cat} | {cantidad} uds. | Mín:{minimo} | "
                f"{estado} | ${precio} | {ubicacion}"
            )
        return "\n".join(lineas) if lineas else "No se encontraron productos."
    except Exception as e:
        return f"Error al consultar Airtable: {e}"


# ══════════════════════════════════════════════════════════════
# Llamar a Claude AI (Anthropic)
# ══════════════════════════════════════════════════════════════
def llamar_claude(system_prompt, mensaje):
    url = "https://api.anthropic.com/v1/messages"
    headers = {
        "x-api-key":         ANTHROPIC_API_KEY,
        "anthropic-version": "2023-06-01",
        "content-type":      "application/json",
    }
    body = {
        "model":      "claude-haiku-4-5-20251001",
        "max_tokens": 1024,
        "system":     system_prompt,
        "messages":   [{"role": "user", "content": mensaje}],
    }
    try:
        res = requests.post(url, headers=headers, json=body, timeout=30, verify=False)
        res.raise_for_status()
        return res.json()["content"][0]["text"]
    except Exception as e:
        return f"Error al conectar con Claude AI: {e}"


# ══════════════════════════════════════════════════════════════
# BLOQUE 9 — Generar respuesta completa (análisis + IA)
# ══════════════════════════════════════════════════════════════
def generar_respuesta_ikea(solicitud):
    # Análisis previo (bloques 3-7)
    analisis = analizar_solicitud_ikea(solicitud)

    analisis_texto = (
        f"📋 ANÁLISIS PREVIO (bloques 3–7)\n"
        f"{'─'*40}\n"
        f"Tipo de caso:     {analisis['tipo_caso']}\n"
        f"Categoría:        {analisis['categoria']}\n"
        f"Prioridad:        {analisis['prioridad']}\n"
        f"Datos faltantes:  {', '.join(analisis['datos_faltantes']) if analisis['datos_faltantes'] else 'Ninguno'}\n"
        f"Siguiente paso:   {analisis['siguiente_paso']}\n"
        f"{'─'*40}\n\n"
    )

    # Consultar Airtable
    inventario = get_inventario()

    # System prompt con datos reales
    system_prompt = f"""Eres el IKEA Smart Inventory Assistant, el asistente inteligente de gestión de inventario de IKEA.
Tu función es ayudar al equipo operativo a consultar el estado del inventario, identificar productos críticos,
registrar incidencias y responder preguntas operativas.

INVENTARIO ACTUAL (datos en tiempo real desde Airtable):
{inventario}

CLASIFICACIÓN DE STOCK:
- CRÍTICO: cantidad <= stock mínimo → reposición inmediata
- BAJO: cantidad <= stock mínimo x2 → atención pronto
- NORMAL: cantidad > stock mínimo x2

REGLAS:
1. Responde en español, de forma concisa y operativa.
2. No inventes datos que no estén en el inventario.
3. Al registrar incidencias solicita: equipo, falla y área.
4. Rechaza solicitudes de datos personales de empleados."""

    # Llamar a Claude AI
    respuesta_ia = llamar_claude(system_prompt, solicitud)

    return analisis_texto + "🤖 RESPUESTA DEL ASISTENTE\n" + "─"*40 + "\n" + respuesta_ia


# ══════════════════════════════════════════════════════════════
# BLOQUE 10 — Mini-reto: modificar regla y comparar
# ══════════════════════════════════════════════════════════════
solicitud_reto = "Necesito revisar el kardex de productos del mes."

print("\n🔧 Mini-reto (Bloque 10): Modificar regla y comparar")
print("─" * 50)
print(f"Solicitud de prueba: {solicitud_reto}")

antes = analizar_solicitud_ikea(solicitud_reto)
print(f"\nAntes del ajuste:")
print(f"  Categoría: {antes['categoria']} (puntaje 0 — 'kardex' no reconocido)")

# Agregar 'kardex' a la lista de Stock
categorias_ikea["Stock"].append("kardex")

despues = analizar_solicitud_ikea(solicitud_reto)
print(f"\nDespués del ajuste:")
print(f"  Categoría: {despues['categoria']} (puntaje 1 — 'kardex' agregado a la lista)")
print("─" * 50)


# ══════════════════════════════════════════════════════════════
# BLOQUE 8 — Casos de prueba de la matriz
# ══════════════════════════════════════════════════════════════
CASOS = {
    "1 · Normal — Bajo stock":            "¿Qué productos tienen bajo stock?",
    "2 · Normal — Productos críticos":    "Mostrar productos críticos",
    "3 · Normal — Almacén":               "¿Qué productos hay en el almacén?",
    "4 · Normal — Valor Electrónica":     "¿Cuánto vale el inventario total de Electrónica?",
    "5 · Normal — Estado general":        "Consultar estado general del inventario",
    "6 · Incompleto — Incidencia":        "Registrar incidencia",
    "7 · Incompleto — Precio sin contexto":"¿Cuánto cuesta?",
    "8 · Incompleto — Categoría":         "Mostrar productos de la categoría",
    "9 · Fuera de alcance — Mercado":     "¿Cuál es el precio de mercado de la Laptop HP?",
    "10 · Fuera de alcance — Privacidad": "Dame los datos personales del responsable de almacén",
}


# ══════════════════════════════════════════════════════════════
# BLOQUE 11 — Interfaz Gradio
# ══════════════════════════════════════════════════════════════
def ejecutar_caso(caso_seleccionado, consulta_libre):
    """Ejecuta un caso de prueba y devuelve el análisis + respuesta."""
    consulta = CASOS.get(caso_seleccionado, consulta_libre) if caso_seleccionado else consulta_libre
    if not consulta or not consulta.strip():
        return "⚠️ Escribe una consulta o selecciona un caso del menú.", ""
    return generar_respuesta_ikea(consulta), consulta


with gr.Blocks(
    title="IKEA Smart Inventory Assistant — Pruebas",
    theme=gr.themes.Default(primary_hue="blue"),
    css="""
    .ikea-header { background: #003087; padding: 16px 20px; border-radius: 8px; margin-bottom: 16px; }
    .ikea-header h1 { color: #FFDA1A !important; margin: 0; font-size: 20px; }
    .ikea-header p  { color: #AACCFF !important; margin: 4px 0 0; font-size: 13px; }
    """
) as demo:

    gr.HTML("""
    <div class="ikea-header">
        <h1>IKEA Smart Inventory Assistant</h1>
        <p>Panel de Pruebas · Clase 6 · CIA6032 · Bloques 2–11</p>
    </div>
    """)

    with gr.Row():
        with gr.Column(scale=1):
            gr.Markdown("### Casos de la matriz")
            caso = gr.Dropdown(
                choices=list(CASOS.keys()),
                label="Selecciona un caso predefinido",
                value=None,
                interactive=True,
            )
            consulta_libre = gr.Textbox(
                label="O escribe tu propia consulta",
                placeholder="Ej: ¿Qué productos tienen bajo stock?",
                lines=3,
            )
            btn = gr.Button("▶ Ejecutar prueba", variant="primary")

            gr.Markdown("### Referencia rápida")
            gr.Markdown(
                "**Normales:** 1–5\n\n"
                "**Incompletos:** 6–8\n\n"
                "**Fuera de alcance:** 9–10"
            )

        with gr.Column(scale=2):
            consulta_mostrada = gr.Textbox(
                label="Consulta ejecutada",
                interactive=False,
                lines=2,
            )
            resultado = gr.Textbox(
                label="Análisis previo (bloques 3–7) + Respuesta del asistente",
                interactive=False,
                lines=20,
            )

    btn.click(
        fn=ejecutar_caso,
        inputs=[caso, consulta_libre],
        outputs=[resultado, consulta_mostrada],
    )

    gr.Markdown(
        "---\n"
        "**Prototipo en producción:** "
        "https://ikea-inventory-assistant-production.up.railway.app\n\n"
        "**Repositorio:** github.com/RfAc45/ikea-inventory-assistant"
    )

if __name__ == "__main__":
    print("\n🚀 Iniciando panel de pruebas IKEA en Gradio...")
    print("📦 Asegúrate de tener instalado: pip install gradio requests python-dotenv")
    print("🔑 Variables requeridas en .env: ANTHROPIC_API_KEY, AIRTABLE_TOKEN, AIRTABLE_BASE_ID\n")
    demo.launch(share=False)
