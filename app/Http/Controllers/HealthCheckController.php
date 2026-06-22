<?php

namespace App\Http\Controllers;

use App\Services\FaceRecognitionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class HealthCheckController extends Controller
{
    public function __invoke(FaceRecognitionService $face)
    {
        $checks = [
            'app' => true,
            'database' => $this->checkDatabase(),
            'r2_configured' => filled(config('filesystems.disks.s3.bucket')),
            'ai' => $this->checkAi($face),
        ];

        return response()->json([
            'status' => collect($checks)->every(fn ($value) => $value === true) ? 'ok' : 'degraded',
            'checks' => $checks,
        ]);
    }

    private function checkDatabase(): bool
    {
        try {
            DB::select('select 1');

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    private function checkAi(FaceRecognitionService $face): bool
    {
        try {
            return ($face->health()['status'] ?? null) === 'ok';
        } catch (Throwable) {
            return false;
        }
    }
}
