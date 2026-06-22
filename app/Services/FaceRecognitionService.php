<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FaceRecognitionService
{
    public function health(): array
    {
        return $this->request('get', '/health');
    }

    public function enroll(UploadedFile|string $image): array
    {
        return $this->sendImage('/enroll', $image);
    }

    public function verify(UploadedFile|string $image, array $referenceEmbedding): array
    {
        $response = $this->client()
            ->attach('image', $this->imageContents($image), $this->imageName($image))
            ->post($this->url('/verify'), [
                'reference_embedding' => json_encode($referenceEmbedding),
                'threshold' => $this->aiThreshold(),
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('AI verify gagal: '.$response->body());
        }

        return $response->json() ?? [];
    }

    private function sendImage(string $path, UploadedFile|string $image): array
    {
        $response = $this->client()
            ->attach('image', $this->imageContents($image), $this->imageName($image))
            ->post($this->url($path));

        if (! $response->successful()) {
            throw new RuntimeException('AI request gagal: '.$response->body());
        }

        return $response->json() ?? [];
    }

    private function request(string $method, string $path): array
    {
        $response = $this->client()->{$method}($this->url($path));

        if (! $response->successful()) {
            throw new RuntimeException('AI health gagal: '.$response->body());
        }

        return $response->json() ?? [];
    }

    private function client()
    {
        $client = Http::timeout((int) config('services.face.timeout', 15));
        $apiKey = config('services.face.key');

        return $apiKey ? $client->withHeaders(['x-api-key' => $apiKey]) : $client;
    }

    private function aiThreshold(): float
    {
        $threshold = (float) config('services.face.threshold', 70);

        return $threshold > 1 ? $threshold / 100 : $threshold;
    }

    private function url(string $path): string
    {
        return rtrim((string) config('services.face.url'), '/').'/'.ltrim($path, '/');
    }

    private function imageContents(UploadedFile|string $image): string
    {
        return $image instanceof UploadedFile ? file_get_contents($image->getRealPath()) : file_get_contents($image);
    }

    private function imageName(UploadedFile|string $image): string
    {
        return $image instanceof UploadedFile ? $image->getClientOriginalName() : basename($image);
    }
}
