<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Exception;

class HealthController extends Controller
{
    /**
     * システムのヘルスチェック
     *
     * @return JsonResponse
     */
    public function check(): JsonResponse
    {
        $status = 'ok';
        $services = [];

        // データベース接続チェック
        $databaseStatus = $this->checkDatabase();
        $services[] = [
            'name' => 'mysql',
            'status' => $databaseStatus ? 'healthy' : 'unhealthy'
        ];

        // キャッシュサービスチェック
        $cacheStatus = $this->checkCache();
        $services[] = [
            'name' => 'cache',
            'status' => $cacheStatus ? 'healthy' : 'unhealthy'
        ];

        // 全体のステータス判定
        if (!$databaseStatus || !$cacheStatus) {
            $status = 'error';
        }

        $response = [
            'status' => $status,
            'timestamp' => now()->toISOString(),
            'version' => config('app.version', '1.0.0'),
            'database' => $databaseStatus ? 'connected' : 'disconnected',
            'services' => $services
        ];

        $httpStatus = $status === 'ok' ? 200 : 503;

        return response()->json($response, $httpStatus);
    }

    /**
     * データベース接続チェック
     *
     * @return bool
     */
    private function checkDatabase(): bool
    {
        try {
            DB::connection()->getPdo();
            DB::select('SELECT 1');
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * キャッシュサービスチェック
     *
     * @return bool
     */
    private function checkCache(): bool
    {
        try {
            $testKey = 'health_check_' . time();
            $testValue = 'ok';

            Cache::put($testKey, $testValue, 10);
            $retrieved = Cache::get($testKey);
            Cache::forget($testKey);

            return $retrieved === $testValue;
        } catch (Exception $e) {
            return false;
        }
    }
}
