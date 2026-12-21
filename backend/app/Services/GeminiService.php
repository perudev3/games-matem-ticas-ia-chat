<?php

namespace App\\Services;

use Illuminate\\Support\\Facades\\Http;
use RuntimeException;

class GeminiService
{
    public function reply(array $history, string $message): string
    {
        $key = config('services.gemini.key');
        if (!$key) throw new RuntimeException('El servicio de tutoría no está configurado.');

        $contents = [];
        foreach ($history as $item) {
            $contents[] = [
                'role' => $item['sender'] === 'ai' ? 'model' : 'user',
                'parts' => [['text' => $item['message']]],
            ];
        }
        $contents[] = ['role' => 'user', 'parts' => [['text' => $message]]];

        $response = Http::timeout((int) config('services.gemini.timeout', 45))
            ->acceptJson()
            ->post('https://generativelanguage.googleapis.com/v1beta/models/'.config('services.gemini.model').':generateContent?key='.$key, [
                'systemInstruction' => ['parts' => [['text' => 'Eres Math IA, un tutor de matemáticas paciente y claro. Responde en español, explica paso a paso y adapta la explicación al nivel escolar. No inventes resultados; verifica los cálculos. Si el estudiante se equivoca, guía sin ridiculizar.']]],
                'contents' => $contents,
                'generationConfig' => ['temperature' => 0.35, 'maxOutputTokens' => 1200],
            ]);

        if (!$response->successful()) {
            report(new RuntimeException('Gemini API respondió HTTP '.$response->status()));
            throw new RuntimeException('No se pudo obtener una respuesta del tutor. Inténtalo nuevamente.');
        }

        $text = $response->json('candidates.0.content.parts.0.text');
        if (!is_string($text) || trim($text) === '') throw new RuntimeException('El tutor no generó una respuesta válida.');
        return trim($text);
    }
}
