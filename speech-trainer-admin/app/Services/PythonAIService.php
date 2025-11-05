<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PythonAIService
{
    protected $baseUrl;

    public function __construct()
    {
        // URL service AI, ví dụ: http://127.0.0.1:8000
        $this->baseUrl = env('AI_SERVICE_URL', 'http://127.0.0.1:5000');
    }

    public function analyzeAudio($audioFile, $referenceText, $key = 1)
    {
        try {
            // Gửi file âm thanh + text chuẩn + key sang Python FastAPI
            $response = Http::attach(
                'file',
                file_get_contents($audioFile),
                $audioFile->getClientOriginalName()
            )->post("{$this->baseUrl}/analyze", [
                'reference_text' => $referenceText,
                'key' => $key
            ]);

            Log::info('AI response:', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            if ($response->failed()) {
                return [
                    'error' => 'Không thể kết nối đến AI service. HTTP code: ' . $response->status()
                ];
            }

            $data = $response->json();

            if (!$data || !is_array($data)) {
                return ['error' => 'Phản hồi từ AI service không hợp lệ.'];
            }

            return [
                'recognized_text' => $data['recognized_text'] ?? 'N/A',
                'score' => $data['score'] ?? null,
                'status' => $data['status'] ?? null,
                'raw' => $data
            ];

        } catch (\Throwable $e) {
            Log::error('AI Service error: ' . $e->getMessage());
            return ['error' => 'Lỗi khi gọi AI service: ' . $e->getMessage()];
        }
    }
}
