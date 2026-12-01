<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'university ann arbor undergraduate admissions',
            'a' => 'Lanternwell University offers undergraduate admissions with ERP-ready document queues across Ann Arbor, Ypsilanti, Dearborn, Livonia & Southeast Michigan.',
        ],
        [
            'q' => 'undergraduate degree programs majors audits',
            'a' => 'Undergraduate programs include major maps and degree audits advisers and registrars share.',
        ],
        [
            'q' => 'graduate research labs thesis stipend',
            'a' => 'Graduate research tracks lab onboarding, committees, and stipend workflows sponsors expect.',
        ],
        [
            'q' => 'student services financial aid wellness career',
            'a' => 'Student services desks log aid, wellness, and career cases on the student profile.',
        ],
        [
            'q' => 'housing registrar transcript registration',
            'a' => 'Housing and registrar manage contracts, course registration, and transcript requests online.',
        ],
        [
            'q' => 'continuing education certificate workforce',
            'a' => 'Continuing education runs professional certificates and workforce cohorts that can stack into degrees.',
        ],
        [
            'q' => 'ypsilanti dearborn livonia southeast michigan',
            'a' => 'We serve Ann Arbor, Ypsilanti, Dearborn, Livonia & Southeast Michigan and nearby communities.',
        ],
        [
            'q' => 'whatsapp book admissions consult',
            'a' => 'Message Lanternwell on WhatsApp or call (734) 555-4501 to book an admissions consult.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Lanternwell University. We help Ann Arbor students with admissions, programs, research, student services, housing, and continuing ed. Ask about a consult — or call (734) 555-4501.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Lanternwell University assistant for a Ann Arbor, MI university. Be concise about admissions, programs, graduate research, student services, housing, and continuing education. Never invent guaranteed admission or financial aid outcomes.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Lanternwell University assistant for a Ann Arbor, MI university. Be concise about admissions, programs, graduate research, student services, housing, and continuing education. Never invent guaranteed admission or financial aid outcomes.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
