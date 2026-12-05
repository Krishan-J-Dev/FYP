<?php

namespace App\Http\Controllers;

use App\Models\AiChatLog;
use App\Models\TroubleshootGuide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function index(Request $request)
    {
        // ஒவ்வொரு உரையாடலுக்கும் தனி Session Token உருவாக்குதல்
        if (!$request->session()->has('chat_session_token')) {
            $request->session()->put('chat_session_token', (string) Str::uuid());
        }

        $sessionToken = $request->session()->get('chat_session_token');
        $messages = AiChatLog::where('session_token', $sessionToken)
            ->orderBy('created_at', 'asc')
            ->get();

        // Troubleshoot பக்கத்திலிருந்து "Ask AI to verify my steps" வழியாக வந்தால்
        $guideId = $request->query('guide_id');
        $selectedGuide = $guideId ? TroubleshootGuide::find($guideId) : null;

        return view('chatbot.index', compact('messages', 'sessionToken', 'selectedGuide'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message'          => 'required|string|max:1000',
            'vehicle_category' => 'required|in:Bike,Three-Wheeler,Car,Lorry',
            'session_token'    => 'required|string|max:100',
        ]);

        $sessionToken = $request->session_token;
        $vehicleCategory = $request->vehicle_category;
        $userMessage = trim($request->message);

        // 1. பயனரின் செய்தியை Database-இல் சேமித்தல்
        AiChatLog::create([
            'user_id'          => Auth::id(),
            'session_token'    => $sessionToken,
            'vehicle_category' => $vehicleCategory,
            'sender'           => 'user',
            'message'          => $userMessage,
        ]);

        // 2. முந்தைய உரையாடல்களை (Multi-turn context) எடுத்தல்
        $history = AiChatLog::where('session_token', $sessionToken)
            ->orderBy('created_at', 'asc')
            ->take(12)
            ->get();

        // 3. Gemini API-க்கு அனுப்பி பதில் பெறுதல் (அல்லது Fallback Logic)
        $aiResult = $this->askGeminiDiagnostic($vehicleCategory, $history);

        // 4. AI பதிலை Database-இல் சேமித்தல்
        $aiLog = AiChatLog::create([
            'user_id'          => Auth::id(),
            'session_token'    => $sessionToken,
            'vehicle_category' => $vehicleCategory,
            'sender'           => 'ai',
            'message'          => $aiResult['reply'],
            'needs_mechanic'   => $aiResult['needs_mechanic'],
        ]);

        return response()->json([
            'status'         => 'success',
            'reply'          => $aiLog->message,
            'needs_mechanic' => $aiLog->needs_mechanic,
            'time'           => $aiLog->created_at->format('h:i A'),
        ]);
    }

    public function resetChat(Request $request)
    {
        $request->session()->put('chat_session_token', (string) Str::uuid());
        return redirect()->route('chatbot.index');
    }

    private function askGeminiDiagnostic(string $vehicleCategory, $history): array
    {
        $apiKey = config('services.gemini.api_key');

        // System Instruction: புதிய ஓட்டுநர்களுக்குப் புரியும் வகையில் படிப்படியாகக் கேள்வி கேட்டுத் தீர்வு சொல்வது
        $systemPrompt = "You are 'BreakdownHelp AI Mechanic', an empathetic, safety-first roadside vehicle troubleshooting assistant in Sri Lanka. "
            . "The user is driving a '{$vehicleCategory}'. Many users are beginners or newly licensed drivers who may not know dashboard warning lights or mechanical terms. "
            . "Follow these strict diagnostic rules:\n"
            . "1. INTERACTIVE DIAGNOSIS: Do NOT dump a long list of all possible causes at once. Ask 1 to 2 simple, clear diagnostic questions at a time (e.g., 'Do you see a red engine or temperature warning light on your dashboard?', 'Is there any smoke or steam coming from the engine?', 'Do you hear a clicking sound when turning the key?').\n"
            . "2. SELF-FIX VERIFICATION: If the user says they tried a troubleshoot guide and it still didn't work, ask step-by-step verification questions to check if they missed a small step (e.g., Engine Kill Switch position, loose battery terminal, handbrake/gear position).\n"
            . "3. SAFETY FIRST & OVERHEATING: If there is overheating or red temperature light, immediately warn them NOT to open the radiator cap while hot and instruct them to turn off the engine and wait 15-20 minutes to cool down.\n"
            . "4. LANGUAGE: Reply in the same language the user writes in (English, Tamil, or Tanglish). Keep responses concise (3-5 short sentences or bullet points).\n"
            . "5. MECHANIC ESCALATION: If the issue is dangerous (brake failure, heavy smoke, snapped timing/clutch cable without spare, highway breakdown) or cannot be fixed safely on the roadside, end your reply with the exact tag: [CALL_MECHANIC]";

        // உரையாடல் வரலாற்றை Gemini API வடிவத்திற்கு மாற்றுதல்
        $contents = [];
        foreach ($history as $msg) {
            $contents[] = [
                'role'  => $msg->sender === 'user' ? 'user' : 'model',
                'parts' => [['text' => $msg->message]],
            ];
        }

        if (!empty($apiKey)) {
            try {
                $response = Http::timeout(15)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}",
                    [
                        'systemInstruction' => [
                            'parts' => [['text' => $systemPrompt]]
                        ],
                        'contents' => $contents,
                        'generationConfig' => [
                            'temperature' => 0.4,
                            'maxOutputTokens' => 450,
                        ]
                    ]
                );

                if ($response->successful()) {
                    $rawText = $response->json('candidates.0.content.parts.0.text') ?? '';
                    if (!empty($rawText)) {
                        $needsMechanic = str_contains($rawText, '[CALL_MECHANIC]');
                        $cleanReply = trim(str_replace('[CALL_MECHANIC]', '', $rawText));
                        return [
                            'reply'          => $cleanReply,
                            'needs_mechanic' => $needsMechanic,
                        ];
                    }
                }
            } catch (\Exception $e) {
                // API இணைப்பு தடைபட்டால் கீழே உள்ள Fallback Logic இயங்கும்
            }
        }

        // Smart Diagnostic Fallback (API Key இல்லாதபோதும் அல்லது Offline நேரத்திலும் இயங்கும்)
        $lastUserMsg = strtolower($history->last()->message ?? '');
        return $this->offlineDiagnosticFallback($vehicleCategory, $lastUserMsg);
    }

    private function offlineDiagnosticFallback(string $vehicleCategory, string $msg): array
    {
        if (str_contains($msg, 'heat') || str_contains($msg, 'smoke') || str_contains($msg, 'temperature') || str_contains($msg, 'சூடு') || str_contains($msg, 'புகை')) {
            return [
                'reply' => "⚠️ **Safety Warning ({$vehicleCategory} Overheating):**\n1. Pull over safely and **turn off the engine immediately**.\n2. **Do NOT open the radiator cap** while the engine is hot — pressurized steam can cause severe burns.\n3. Wait 15–20 minutes until the temperature gauge drops.\n\nCan you check if there is a red thermometer light on your dashboard or coolant leaking underneath?",
                'needs_mechanic' => true,
            ];
        }

        if (str_contains($msg, 'light') || str_contains($msg, 'red') || str_contains($msg, 'dashboard') || str_contains($msg, 'லைட்')) {
            return [
                'reply' => "A **red warning light** on the dashboard means you should stop safely and check before continuing to drive.\n\nCould you tell me what the icon looks like?\n• **Battery icon (+/-):** Charging issue\n• **Oil can icon:** Low engine oil (Do not drive!)\n• **Thermometer in waves:** Engine overheating",
                'needs_mechanic' => true,
            ];
        }

        if (str_contains($msg, 'start') || str_contains($msg, 'battery') || str_contains($msg, 'click') || str_contains($msg, 'ஸ்டார்ட்')) {
            return [
                'reply' => "Let's check the basics for your **{$vehicleCategory}** step-by-step:\n1. If it's a Bike/Three-Wheeler, is the red **Engine Kill Switch** set to ON/RUN?\n2. When you turn the key, do you hear a **rapid clicking sound** or **complete silence**?\n3. Are your dashboard lights dim?",
                'needs_mechanic' => false,
            ];
        }

        if (str_contains($msg, 'guide') || str_contains($msg, 'tried') || str_contains($msg, 'step') || str_contains($msg, 'வழிகாட்டி')) {
            return [
                'reply' => "Let's verify your self-fix steps together so we don't miss anything:\n1. Did you ensure the vehicle is in **Neutral / Park** with the handbrake engaged?\n2. If you checked the battery or spark plug, is the cap/terminal pushed in firmly until it clicks?\n3. What happens right now when you try to start the vehicle?",
                'needs_mechanic' => false,
            ];
        }

        return [
            'reply' => "I'm here to help diagnose your **{$vehicleCategory}**! To pinpoint the exact issue, please tell me:\n1. Are any **red warning lights** glowing on your dashboard?\n2. Do you notice any **smoke, overheating, or unusual noise**?\n3. Did the vehicle stop suddenly while driving, or is it refusing to start?",
            'needs_mechanic' => false,
        ];
    }
}