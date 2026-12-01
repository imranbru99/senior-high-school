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
            'q' => 'senior high school boise admissions visit',
            'a' => 'Summitridge Senior High offers grades 10-12 admissions visits across Boise and Ada County.',
        ],
        [
            'q' => 'capstone dual credit academics',
            'a' => 'Capstone academics include dual-credit and AP capstone tied to grad requirements.',
        ],
        [
            'q' => 'varsity athletics postseason eligibility',
            'a' => 'Varsity registration tracks eligibility and travel releases on the ERP.',
        ],
        [
            'q' => 'college counseling fafsa applications',
            'a' => 'College counseling covers FAFSA, essays, and recommendation workflows.',
        ],
        [
            'q' => 'graduation transcript request',
            'a' => 'Graduation transcripts process with hold checks and NCAA options.',
        ],
        [
            'q' => 'senior prom commencement events',
            'a' => 'Senior events handle prom, senior night, and commencement ticketing.',
        ],
        [
            'q' => 'meridian eagle nampa area',
            'a' => 'We serve Boise, Meridian, Eagle, Nampa, and nearby Ada County.',
        ],
        [
            'q' => 'whatsapp book senior visit',
            'a' => 'Message Summitridge on WhatsApp or call (208) 555-4303 to book a senior visit.',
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

        return 'Thanks for reaching Summitridge Senior High. We help Boise families with senior admissions, capstone academics, athletics, college counseling, and transcripts. Ask about a visit — or call (208) 555-4303.';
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
                        'content' => 'You are the Summitridge Senior High assistant for a Boise, ID grades 10-12 campus. Be concise about admissions, academics, athletics, counseling, transcripts, and senior events. Never invent guaranteed college admission outcomes.',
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
                            ['text' => "You are the Summitridge Senior High assistant for a Boise, ID grades 10-12 campus. Be concise about admissions, academics, athletics, counseling, transcripts, and senior events. Never invent guaranteed college admission outcomes.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
