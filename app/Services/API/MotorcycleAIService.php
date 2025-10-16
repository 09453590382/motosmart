<?php

namespace App\Services\Api;

use Illuminate\Support\Facades\Http;
use App\Models\Motorcycle;

class MotorcycleAIService
{
    protected $apiKey;
    protected $baseUrl;
    protected $model;

    public function __construct()
    {
        $this->apiKey  = env('GEMINI_API_KEY'); 
        $this->baseUrl = "https://generativelanguage.googleapis.com/v1";
        $this->model   = env('GEMINI_MODEL', 'gemini-2.5-flash');
    }
    
    public function getMaintenanceRecommendations(string $brand, string $model): array
    {
        $motorcycle = Motorcycle::where('brand', $brand)
            ->where('model', $model)
            ->first();

        if ($motorcycle && !empty($motorcycle->maintenance)) {
            return $motorcycle->maintenance;
        }

        $prompt = "
        You are a certified motorcycle maintenance expert specializing in motorcycles used in the Philippines.
        Provide official maintenance schedule information for the {$brand} {$model}.
        
        STRICT REQUIREMENTS:
       - Use only verified information from official manufacturer service manuals or official brand websites.
        - If exact data for the model is unavailable, infer from the closest official model with the same engine type and region.
        - Include all relevant maintenance tasks: essential, optional, or recommended for optimal performance.
        - Assume tropical riding conditions (heat, humidity, dusty roads) for interval adjustments.
        - Do not include information from unverified sources.
        
        OUTPUT REQUIREMENTS:
        Return ONLY valid JSON in the following format:
        
        {
          \"overview\": \"One short paragraph summarizing the motorcycle’s general reliability, maintenance needs, and care notes.\",
          \"schedule\": [
            { \"task\": \"Task 1 here\", \"interval\": \"Interval here\" },
          ]
        }
        
        RULES:
        - \"overview\": Keep concise, factual, and beginner-friendly (1–2 sentences max).
        - \"schedule\": A Include all known official and recommended maintenance tasks (essential + optional) for this model.
        - Return strictly raw JSON — no markdown, commentary, code fences, or explanations.
        - If official data is limited, clearly state that intervals are based on comparable models within the same manufacturer.
        ";        

        $response = Http::withHeaders([
            'Content-Type'   => 'application/json',
            'x-goog-api-key' => $this->apiKey,
        ])->timeout(60)->post("{$this->baseUrl}/models/{$this->model}:generateContent", [
            "contents" => [
                ["parts" => [["text" => $prompt]]]
            ]
        ]);

        $raw = $response->json('candidates.0.content.parts.0.text');
        $payload = $this->parseJsonStrict($raw);

        if ($motorcycle && $payload && (!empty($payload['schedule']) || !empty($payload['overview']))) {
            $motorcycle->update(['maintenance' => $payload]);
            return $payload;
        }

        return [
            'overview' => '',
            'schedule' => [],
        ];
    }

    public function getCommonIssues(string $brand, string $model, string $mode = 'short'): array
    {
        $motorcycle = Motorcycle::where('brand', $brand)
            ->where('model', $model)
            ->first();

        if ($motorcycle && !empty($motorcycle->issues)) {
            return $motorcycle->issues;
        }

        $prompt = "You are a motorcycle expert familiar with owner reports from the Philippines. 
            List the top 5 common issues for the {$brand} {$model}. 

            Return the response strictly as a JSON object in this format:

            {
            \"basic\": [
                { \"title\": \"...\", \"steps\": [\"...\", \"...\", \"...\", \"...\", \"...\"] }
            ],
            \"mechanic_required\": [\"...\", \"...\", \"...\", \"...\", \"...\"] 
            }

            Rules:
            - \"basic\": common issues or problem reported by real motorcycle owner that can typically
             be resolved with simple at-home troubleshooting.
            - Each \"basic\" item must include a concise title and exactly five actionable steps.
            - Steps must be practical and specific (e.g., check, clean, adjust, replace, or test components) 
            or if not resolve in basic troubleshooting and if that part is hardly damaged recommend to but new parts for that motorcycle.
            - \"mechanic_required\": issues that generally require professional intervention.
            - Respond strictly in JSON format only; do not include markdown, commentary, or code fences.
            - Provide no extra text before or after the JSON.
            - Limit the output to a maximum of 5 items for both \"basic\" and \"mechanic_required\".";

            $response = Http::withHeaders([
                'Content-Type'   => 'application/json',
                'x-goog-api-key' => $this->apiKey,
            ])->timeout(60)->post("{$this->baseUrl}/models/{$this->model}:generateContent", [
                "contents" => [
                    ["parts" => [["text" => $prompt]]]
                ]
            ]);


        $raw = $response->json('candidates.0.content.parts.0.text');

        $payload = $this->parseJsonStrict($raw);

        if ($motorcycle && $payload && (!empty($payload['basic']) || !empty($payload['mechanic_required']))) {
            $motorcycle->update(['issues' => $payload]);
            return $payload;
        }

        return [
            'basic' => [],
            'mechanic_required' => [],
        ];
    }

    protected function parseJsonStrict(?string $raw): ?array
    {
        if (!$raw) return null;

        $clean = preg_replace('/[▶…]+$/u', '', trim($raw));

        $decoded = json_decode($clean, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        if (preg_match('/\{.*\}/s', $clean, $m)) {
            $decoded = json_decode($m[0], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }

    public function generateDescription(string $productName): ?string
    {
        $prompt = "Write a professional product description for '{$productName}'.
        1. First paragraph: a clear, factual description of the product (what it is, materials, main features).
        2. Second paragraph: a persuasive marketing pitch, highlighting benefits, reliability, and why customers should buy it.
        Keep each paragraph concise (2–3 sentences) and professional.
        Do not include markdown, commentary, or extra text.";

        $response = Http::withHeaders([
            'Content-Type'   => 'application/json',
            'x-goog-api-key' => $this->apiKey,
        ])->post("{$this->baseUrl}/models/{$this->model}:generateContent", [
            "contents" => [
                ["parts" => [["text" => $prompt]]]
            ]
        ]);

        if ($response->successful()) {
            return trim($response->json('candidates.0.content.parts.0.text') ?? '');
        }
        return null;
    }
}

// <?php

// namespace App\Services\Api;

// use Illuminate\Support\Facades\Http;
// use App\Models\Motorcycle;

// class MotorcycleAIService
// {
//     protected $apiKey;
//     protected $baseUrl;
//     protected $model;

//     public function __construct()
//     {
//         $this->apiKey  = env('GEMINI_API_KEY'); 
//         $this->baseUrl = "https://generativelanguage.googleapis.com/v1";
//         $this->model   = env('GEMINI_MODEL', 'gemini-2.5-flash');
//     }
    
//     public function getMaintenanceRecommendations(string $brand, string $model): array
//     {
//         $motorcycle = Motorcycle::where('brand', $brand)
//             ->where('model', $model)
//             ->first();

//         if ($motorcycle && !empty($motorcycle->maintenance)) {
//             return $motorcycle->maintenance;
//         }

//         $prompt = "
//         You are a certified motorcycle maintenance expert specializing in motorcycles used in the Philippines.
//         Provide official maintenance schedule information for the {$brand} {$model}.
        
//         STRICT REQUIREMENTS:
//        - Use only verified information from official manufacturer service manuals or official brand websites.
//         - If exact data for the model is unavailable, infer from the closest official model with the same engine type and region.
//         - Include all relevant maintenance tasks: essential, optional, or recommended for optimal performance.
//         - Assume tropical riding conditions (heat, humidity, dusty roads) for interval adjustments.
//         - Do not include information from unverified sources.
        
//         OUTPUT REQUIREMENTS:
//         Return ONLY valid JSON in the following format:
        
//         {
//           \"overview\": \"One short paragraph summarizing the motorcycle’s general reliability, maintenance needs, and care notes.\",
//           \"schedule\": [
//             { \"task\": \"Task 1 here\", \"interval\": \"Interval here\" },
//           ]
//         }
        
//         RULES:
//         - \"overview\": Keep concise, factual, and beginner-friendly (1–2 sentences max).
//         - \"schedule\": A Include all known official and recommended maintenance tasks (essential + optional) for this model.
//         - Return strictly raw JSON — no markdown, commentary, code fences, or explanations.
//         - If official data is limited, clearly state that intervals are based on comparable models within the same manufacturer.
//         ";        

//         $response = Http::withHeaders([
//             'Content-Type'   => 'application/json',
//             'x-goog-api-key' => $this->apiKey,
//         ])->timeout(60)->post("{$this->baseUrl}/models/{$this->model}:generateContent", [
//             "contents" => [
//                 ["parts" => [["text" => $prompt]]]
//             ]
//         ]);

//         $raw = $response->json('candidates.0.content.parts.0.text');
//         $payload = $this->parseJsonStrict($raw);

//         if ($motorcycle && $payload && (!empty($payload['schedule']) || !empty($payload['overview']))) {
//             $motorcycle->update(['maintenance' => $payload]);
//             return $payload;
//         }

//         return [
//             'overview' => '',
//             'schedule' => [],
//         ];
//     }

//     public function getCommonIssues(string $brand, string $model, string $mode = 'short'): array
//     {
//         $motorcycle = Motorcycle::where('brand', $brand)
//             ->where('model', $model)
//             ->first();

//         if ($motorcycle && !empty($motorcycle->issues)) {
//             return $motorcycle->issues;
//         }

//         $prompt = "You are a motorcycle expert familiar with owner reports from the Philippines. 
//             List the top 5 common issues for the {$brand} {$model}. 

//             Return the response strictly as a JSON object in this format:

//             {
//             \"basic\": [
//                 { \"title\": \"...\", \"steps\": [\"...\", \"...\", \"...\", \"...\", \"...\"] }
//             ],
//             \"mechanic_required\": [\"...\", \"...\", \"...\", \"...\", \"...\"] 
//             }

//             Rules:
//             - \"basic\": common issues or problem reported by real motorcycle owner that can typically
//              be resolved with simple at-home troubleshooting.
//             - Each \"basic\" item must include a concise title and exactly five actionable steps.
//             - Steps must be practical and specific (e.g., check, clean, adjust, replace, or test components) 
//             or if not resolve in basic troubleshooting and if that part is hardly damaged recommend to but new parts for that motorcycle.
//             - \"mechanic_required\": issues that generally require professional intervention.
//             - Respond strictly in JSON format only; do not include markdown, commentary, or code fences.
//             - Provide no extra text before or after the JSON.
//             - Limit the output to a maximum of 5 items for both \"basic\" and \"mechanic_required\".";

//             $response = Http::withHeaders([
//                 'Content-Type'   => 'application/json',
//                 'x-goog-api-key' => $this->apiKey,
//             ])->timeout(60)->post("{$this->baseUrl}/models/{$this->model}:generateContent", [
//                 "contents" => [
//                     ["parts" => [["text" => $prompt]]]
//                 ]
//             ]);


//         $raw = $response->json('candidates.0.content.parts.0.text');

//         $payload = $this->parseJsonStrict($raw);

//         if ($motorcycle && $payload && (!empty($payload['basic']) || !empty($payload['mechanic_required']))) {
//             $motorcycle->update(['issues' => $payload]);
//             return $payload;
//         }

//         return [
//             'basic' => [],
//             'mechanic_required' => [],
//         ];
//     }

//     protected function parseJsonStrict(?string $raw): ?array
//     {
//         if (!$raw) return null;

//         $clean = preg_replace('/[▶…]+$/u', '', trim($raw));

//         $decoded = json_decode($clean, true);
//         if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
//             return $decoded;
//         }

//         if (preg_match('/\{.*\}/s', $clean, $m)) {
//             $decoded = json_decode($m[0], true);
//             if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
//                 return $decoded;
//             }
//         }

//         return null;
//     }

//     protected function normalizePayload(array $data): array
//     {
//         $basic = [];
//         if (!empty($data['basic']) && is_array($data['basic'])) {
//             foreach ($data['basic'] as $item) {
//                 $title = isset($item['title']) ? trim((string)$item['title']) : null;
//                 $steps = isset($item['steps']) && is_array($item['steps']) ? $item['steps'] : [];
//                 $steps = array_values(array_filter(array_map(fn($s) => trim((string)$s), $steps)));

//                 if ($title && !empty($steps)) {
//                     $basic[] = [
//                         'title' => mb_strimwidth($title, 0, 120),
//                         'steps' => array_slice($steps, 0, 5),
//                     ];
//                 }
//             }
//             $basic = array_slice($basic, 0, 5);
//         }

//         $mechanic = [];
//         if (!empty($data['mechanic_required']) && is_array($data['mechanic_required'])) {
//             foreach ($data['mechanic_required'] as $t) {
//                 $t = trim((string)$t);
//                 if ($t !== '') {
//                     $mechanic[] = mb_strimwidth($t, 0, 120);
//                 }
//             }
//             $mechanic = array_slice($mechanic, 0, 5);
//         }

//         return [
//             'basic' => $basic,
//             'mechanic_required' => $mechanic,
//         ];
//     }

//     public function generateDescription(string $productName): ?string
//     {
//         $prompt = "Write a professional product description for '{$productName}'.
//         1. First paragraph: a clear, factual description of the product (what it is, materials, main features).
//         2. Second paragraph: a persuasive marketing pitch, highlighting benefits, reliability, and why customers should buy it.
//         Keep each paragraph concise (2–3 sentences) and professional.
//         Do not include markdown, commentary, or extra text.";

//         $response = Http::withHeaders([
//             'Content-Type'   => 'application/json',
//             'x-goog-api-key' => $this->apiKey,
//         ])->post("{$this->baseUrl}/models/{$this->model}:generateContent", [
//             "contents" => [
//                 ["parts" => [["text" => $prompt]]]
//             ]
//         ]);

//         if ($response->successful()) {
//             return trim($response->json('candidates.0.content.parts.0.text') ?? '');
//         }
//         return null;
//     }
// }