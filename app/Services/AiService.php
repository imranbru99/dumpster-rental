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
            'q' => 'dumpster size yards 10 20 30 40 residential',
            'a' => 'Most Denver home cleanouts fit a 10–15 yard dumpster. Full kitchen/bath remodels often need 20 yards. Large construction or multi-room gut jobs lean 30–40 yards. IronPeak quotes by debris type so you are not oversizing empty air.',
        ],
        [
            'q' => 'cost price rental estimate dumpster week',
            'a' => 'Front Range roll-off rentals typically run about $275–$650 for a short residential window depending on size, tonnage included, and haul distance. Concrete/dirt bins are priced differently because of weight. Request a same-day quote at (303) 555-0187.',
        ],
        [
            'q' => 'prohibited items paint tires batteries hazardous',
            'a' => 'Do not load hazardous waste, wet paint cans, tires, batteries, asbestos, or sealed drums. Electronics and appliances may need special handling. When unsure, ask before you toss — overages and rejected loads create delays at the landfill.',
        ],
        [
            'q' => 'delivery driveway boards permit street placement',
            'a' => 'We place boards under the rails on driveways whenever possible. Street placement may need a city permit — we flag that during quoting for Denver, Aurora, and Boulder sites. Keep the drop zone clear of cars and low branches.',
        ],
        [
            'q' => 'rental period days swap haul schedule',
            'a' => 'Standard residential windows are often 7–14 days with extensions available. Need it gone sooner? Call for a haul or swap. Same-day swaps depend on truck routes — earlier requests get better windows.',
        ],
        [
            'q' => 'concrete dirt heavy weight fill line',
            'a' => 'Concrete, brick, asphalt, and dirt are heavy — fill only to the marked line (often halfway). Overweight loads can refuse haul or trigger extra fees. Ask for a dedicated heavy-material bin when that is most of your debris.',
        ],
        [
            'q' => 'schedule appointment quote contact delivery',
            'a' => 'Call or text (303) 555-0187, use the contact form, or WhatsApp us. Drops for Denver, Aurora, Boulder, Colorado Springs, and nearby Front Range sites are usually available within 1–2 business days — often sooner.',
        ],
        [
            'q' => 'overfilled lid tarp wind weather winter',
            'a' => 'Keep debris level with or below the rim so the truck can tarp safely. Overfilled loads may not haul. In windy Front Range weather we recommend tarping loose light debris; winter ice can delay some mountain-adjacent routes.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a dumpster rental company about: {$prompt}",
            'description' => "Write a compelling product/service description for dumpster rental: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a dumpster rental SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this dumpster rental operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching IronPeak Dumpster Co. We deliver residential and commercial roll-off dumpsters across Denver and the Colorado Front Range. Ask about sizes, pricing, prohibited items, concrete bins, or scheduling—or call (303) 555-0187 for a quote.';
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
                        'content' => 'You are the IronPeak Dumpster Co. assistant for a Denver, CO dumpster rental company. Be concise, practical, and focused on roll-off sizes, rental periods, prohibited items, driveway placement, concrete/dirt weight limits, and scheduling. Never invent illegal claims.',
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
                            ['text' => "You are IronPeak Dumpster Co. assistant (Denver dumpster rental). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
