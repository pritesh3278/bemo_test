<?php

namespace App\Services;

use OpenAI;

class TicketClassifier
{
    protected $client;
    
    public function __construct()
    {
        $this->client = OpenAI::client(config('services.openai.key'));
    }
    
    public function classify(string $subject, string $body): array
    {
        $prompt = "Classify this support ticket into one of these categories: billing, technical, sales, general.\n\n";
        $prompt .= "Subject: {$subject}\n";
        $prompt .= "Body: {$body}\n\n";
        $prompt .= "Respond with a JSON object containing: category (string), explanation (string), confidence (float between 0 and 1).";
        
        $response = $this->client->chat()->create([
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a support ticket classification assistant. Always respond with valid JSON.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'max_tokens' => 150,
        ]);
        
        $content = $response->choices[0]->message->content;
        $result = json_decode($content, true);
        
        return [
            'category' => $result['category'] ?? 'general',
            'explanation' => $result['explanation'] ?? 'No explanation provided',
            'confidence' => $result['confidence'] ?? 0.5,
        ];
    }
}