<?php

namespace App\Services;

use App\Models\GachaLog;

class GachaLogService
{
    public function getLogs(
        int $userId
    ): array
    {
        $mode =
            env(
                'CACHE_MODE',
                'mysql'
            );

        $start =
            microtime(true);

        if ($mode === 'redis') {

            $cacheKey =
                "gacha_logs_user_{$userId}";

            $logs =
                cache()->remember(
                    $cacheKey,
                    300,
                    function ()
                    use ($userId) {
                        return GachaLog::with('card')
                            ->where('user_id',$userId)
                            ->latest()
                            ->limit(50000)
                            ->get()
                            ->toArray();
                    }
                );
        } else {
            $logs =
                GachaLog::with('card')
                    ->where('user_id',$userId)
                    ->latest()
                    ->limit(50000)
                    ->get()
                    ->toArray();
        }
        $processMs =
            round(( microtime(true) - $start) * 1000, 2 );

        return [
            'source'=>$mode,
            'process_ms'=>$processMs,
            'data'=>$logs
        ];
    }

    public function clearCache(
        int $userId
    ): array
    {
        cache()->forget(
            "gacha_logs_user_{$userId}"
        );

        return [
            'result'=>'cache cleared'
        ];
    }
}