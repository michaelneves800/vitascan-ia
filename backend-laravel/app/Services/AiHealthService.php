<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class AiHealthService
{
    protected $baseUrl;

    public function __construct()
    {
        // Endereço do seu servidor Python Flask
        $this->baseUrl = 'http://127.0.0.1:5000';
    }

    public function analyzeExam($filePath, $type)
    {
        // Abre o arquivo para enviar via Multipart/Form-data
        $response = Http::attach(
            'file', 
            file_get_contents(storage_path('app/public/' . $filePath)), 
            basename($filePath)
        )->post($this->baseUrl . '/analyze-exam', [
            'type' => $type
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return ['error' => 'Falha na comunicação com o serviço de IA'];
    }
}