<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class HealthCheckController extends Controller
{
    /**
     * Check the health of the application and its dependencies.
     */
    public function check(): JsonResponse
    {
        $status = [
            'app' => 'OK',
            'database' => $this->checkDatabase(),
            'cache' => $this->checkCache(),
            'storage' => $this->checkStorage(),
            'timestamp' => now()->toIso8601String(),
        ];

        $isHealthy = !in_array('FAIL', array_values($status));

        return response()->json($status, $isHealthy ? 200 : 503);
    }

    private function checkDatabase(): string
    {
        try {
            DB::connection()->getPdo();
            return 'OK';
        } catch (\Exception $e) {
            return 'FAIL';
        }
    }

    private function checkCache(): string
    {
        try {
            Cache::put('health_check', true, 10);
            return Cache::get('health_check') ? 'OK' : 'FAIL';
        } catch (\Exception $e) {
            return 'FAIL';
        }
    }

    private function checkStorage(): string
    {
        try {
            return Storage::disk('local')->exists('.') ? 'OK' : 'FAIL';
        } catch (\Exception $e) {
            return 'FAIL';
        }
    }
}
