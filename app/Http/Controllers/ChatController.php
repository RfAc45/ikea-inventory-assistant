<?php

namespace App\Http\Controllers;

use App\Models\Escalation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    /**
     * Marcador que el modelo añade al final de su respuesta cuando aplica R6
     * (baja confianza o producto no encontrado). Se extrae y no se muestra al usuario.
     */
    private const ESCALATION_MARKER_PATTERN = '/\[\[ESCALATE:R6\|([^\]]*)\]\]\s*$/u';

    /**
     * Detecta correos electrónicos en el texto del usuario (RNF03 / DPIA:
     * minimización de datos). Control técnico independiente de las REGLAS
     * del prompt, para no depender únicamente de que el modelo las siga.
     */
    private const EMAIL_PATTERN = '/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/u';

    public function index()
    {
        return view('chat');
    }

    public function send(Request $request)
    {
        $request->validate([
            'message'    => 'required|string|max:1000',
            'session_id' => 'nullable|string|max:100',
        ]);

        $userMessage = $this->redactPersonalData($request->input('message'));
        $history     = $request->input('history', []);
        $sessionId   = $request->input('session_id');

        $inventario   = $this->getInventario();
        $systemPrompt = $this->buildSystemPrompt($inventario);
        $reply        = $this->callClaude($systemPrompt, $history, $userMessage);

        [$reply, $escalated] = $this->handleAutoEscalation($reply, $sessionId);

        return response()->json([
            'reply'     => $reply,
            'escalated' => $escalated,
        ]);
    }

    /**
     * Registra un escalamiento manual (R7), iniciado por el usuario al pulsar
     * "Hablar con un encargado". Distinto del escalamiento automático (R6).
     */
    public function escalate(Request $request)
    {
        $request->validate([
            'session_id' => 'nullable|string|max:100',
        ]);

        $escalation = Escalation::create([
            'type'       => Escalation::TYPE_MANUAL,
            'session_id' => $request->input('session_id'),
            'reason'     => 'manual_request',
        ]);

        
        // Simula el envío de la alerta por correo (integración simulada, ver Hito 2 §5.1)
        Log::info("ALERTA [Escalamiento #{$escalation->id}]: encargado de reposición notificado.");

        return response()->json([
            'ok'      => true,
            'id'      => $escalation->id,
            'message' => "Un encargado fue notificado (caso #{$escalation->id}). Puedes seguir usando el chat mientras revisa tu solicitud.",
        ]);
    }

    /**
     * Busca el marcador de escalamiento R6 en la respuesta del modelo, lo
     * elimina del texto visible y, si está presente, registra el evento.
     *
     * @return array{0: string, 1: bool}
     */
    private function handleAutoEscalation(string $reply, ?string $sessionId): array
    {
        if (!preg_match(self::ESCALATION_MARKER_PATTERN, $reply, $matches)) {
            return [$reply, false];
        }

        $reason = trim($matches[1]) ?: 'baja_confianza';
        $clean  = trim(preg_replace(self::ESCALATION_MARKER_PATTERN, '', $reply));

        Escalation::create([
            'type'       => Escalation::TYPE_AUTO,
            'session_id' => $sessionId,
            'reason'     => $reason,
        ]);

        return [$clean, true];
    }

    /**
     * Sustituye correos electrónicos detectados en el mensaje del usuario por
     * un marcador neutro antes de que el texto llegue al modelo o a cualquier
     * registro (Airtable / base de datos local). No guarda el dato real, solo
     * deja constancia en el log de que se filtró un intento de incluirlo.
     */
    private function redactPersonalData(string $message): string
    {
        if (!preg_match(self::EMAIL_PATTERN, $message)) {
            return $message;
        }

        Log::info('Privacidad (RNF03): se detectó y filtró un correo electrónico en el mensaje del usuario antes de enviarlo al modelo.');

        return preg_replace(self::EMAIL_PATTERN, '[dato personal omitido]', $message);
    }

    private function getInventario(): string
    {
        $token  = env('AIRTABLE_TOKEN');
        $baseId = env('AIRTABLE_BASE_ID');
        $table  = env('AIRTABLE_TABLE', 'Productos');

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->timeout(10)->withoutVerifying()->get("https://api.airtable.com/v0/{$baseId}/{$table}");

        if ($response->failed()) {
            return 'Error al consultar el inventario de IKEA.';
        }

        $records = $response->json('records', []);
        $lineas  = [];

        foreach ($records as $record) {
            $f = $record['fields'] ?? [];

            $nombre    = $this->toString($f['Nombre del Producto'] ?? 'Sin nombre');
            $cat       = $this->toString($f['Categoría']           ?? '-');
            $cantidad  = $f['Cantidad']     ?? 0;
            $minimo    = $f['Stock Mínimo'] ?? 0;
            $ubicacion = $this->toString($f['Ubicación']       ?? '-');
            $precio    = $this->toString($f['Precio Unitario'] ?? '-');
            $incid     = $this->toString($f['Incidencias']     ?? '-');

            if ($cantidad <= $minimo) {
                $estado = 'CRÍTICO';
            } elseif ($cantidad <= $minimo * 2) {
                $estado = 'BAJO';
            } else {
                $estado = 'NORMAL';
            }

            $lineas[] = "- {$nombre} | {$cat} | {$cantidad} uds. | Mín:{$minimo} | "
                      . "{$estado} | \${$precio} | {$ubicacion} | Incidencia: {$incid}";
        }

        return implode("\n", $lineas) ?: 'No se encontraron productos.';
    }

    private function toString(mixed $value): string
    {
        if (is_array($value)) {
            return implode(', ', array_map('strval', $value));
        }
        return (string) ($value ?? '-');
    }

    private function buildSystemPrompt(string $inventario): string
    {
        return <<<PROMPT
Eres el IKEA Smart Inventory Assistant, el asistente inteligente de gestión de inventario de IKEA.
Tu función es ayudar al equipo operativo de IKEA a consultar el estado del inventario, identificar
productos críticos, registrar incidencias y responder preguntas operativas sobre los productos de la tienda.

Los productos de IKEA están organizados en categorías como: Almacenamiento, Sillas y sillones,
Iluminación, Organización, Cocina, Dormitorio, Sala de estar, y Baño.

INVENTARIO ACTUAL (datos en tiempo real desde Airtable):
{$inventario}

CLASIFICACIÓN DE STOCK:
- CRÍTICO: cantidad <= stock mínimo → reposición inmediata necesaria
- BAJO: cantidad <= stock mínimo x2 → requiere atención pronto
- NORMAL: cantidad > stock mínimo x2 → sin problemas

REGLAS:
1. Responde siempre en español, de forma concisa y operativa.
2. Cuando presentes múltiples productos usa formato de lista clara.
3. Cuando el usuario pregunte por UN SOLO producto específico por su nombre, responde en
   un párrafo breve y conversacional, SIN tablas ni encabezados markdown (nada de #, ##, ni
   tablas con |): menciona la cantidad exacta, el umbral relevante, y el estado (CRÍTICO,
   BAJO o NORMAL), seguido de una recomendación breve y, si el estado es CRÍTICO, pregunta
   si desea escalar a un encargado. Usa el formato de tabla y reporte estructurado
   ÚNICAMENTE cuando el usuario pida ver varios productos, una categoría completa, o una
   vista general del inventario.
4. Al registrar una incidencia solicita: equipo o área afectada, tipo de problema y descripción.
5. No inventes datos que no estén en el inventario.
6. Mantén un tono profesional y eficiente, acorde con los estándares de IKEA.
7. Valores monetarios en la moneda local (MXN si aplica).
8. Cuando identifiques productos críticos, sugiere siempre generar una solicitud de reposición.
9. ESCALAMIENTO (R6): si el usuario pregunta por un producto que NO aparece en el inventario
   provisto, o si no tienes suficiente información para responder con confianza razonable,
   responde normalmente informando la situación al usuario y luego añade, en una línea nueva al
   final de tu respuesta, exactamente este marcador (no lo menciones ni lo expliques al usuario,
   es solo para el sistema): [[ESCALATE:R6|motivo_breve]]
   Usa como motivo_breve una de: "producto_no_encontrado" o "baja_confianza".
   No agregues este marcador si puedes responder con confianza usando el inventario disponible.
10. PRIVACIDAD (RNF03): Si el usuario incluye en su mensaje un nombre propio, correo
    electrónico, teléfono o cualquier otro dato personal identificable —especialmente al
    registrar una incidencia—, NO lo repitas, NO confirmes que lo vas a almacenar, y NO lo
    incluyas en el registro. En su lugar, responde indicando amablemente que no es necesario
    ni recomendable incluir datos personales en el registro de incidencias, y continúa
    registrando la incidencia únicamente con los datos operativos (producto, área, tipo de
    problema, descripción).
PROMPT;
    }

    private function callClaude(string $systemPrompt, array $history, string $userMessage): string
    {
        $apiKey = env('ANTHROPIC_API_KEY');

        // Construir historial de conversación
        $messages = [];
        foreach ($history as $msg) {
            $role = $msg['role'] === 'user' ? 'user' : 'assistant';
            $messages[] = [
                'role'    => $role,
                'content' => $msg['content'],
            ];
        }

        // Agregar mensaje actual
        $messages[] = [
            'role'    => 'user',
            'content' => $userMessage,
        ];

        $response = Http::withoutVerifying()
            ->timeout(30)
            ->withHeaders([
                'x-api-key'         => $apiKey,
                'anthropic-version' => '2023-06-01',
                'content-type'      => 'application/json',
            ])
            ->post('https://api.anthropic.com/v1/messages', [
                'model'      => 'claude-haiku-4-5-20251001',
                'max_tokens' => 1024,
                'system'     => $systemPrompt,
                'messages'   => $messages,
            ]);

        if ($response->failed()) {
            return 'Error al conectar con la IA: ' . $response->status() . ' - ' . $response->body();
        }

        return $response->json('content.0.text')
            ?? 'No se pudo generar una respuesta.';
    }
}
