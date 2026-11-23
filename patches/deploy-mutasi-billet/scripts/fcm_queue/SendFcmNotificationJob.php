<?php

namespace App\Jobs;

use App\Services\FcmService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Background job untuk kirim FCM notification.
 * Dispatch via FcmService::queue*() methods supaya push tidak blocking HTTP request.
 *
 * Mode-mode:
 *   - 'user':    kirim ke semua token device milik user_id tertentu
 *   - 'tokens':  kirim ke array of FCM tokens eksplisit
 */
class SendFcmNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 60;
    public int $backoff = 10;

    public function __construct(
        public string $mode,
        public array $target,
        public string $title,
        public string $body,
        public array $data = []
    ) {
        $this->onQueue('fcm');
    }

    public function handle(FcmService $fcm): void
    {
        if (!$fcm->isConfigured()) {
            Log::warning('[FcmJob] skipped — FCM not configured');
            return;
        }

        if ($this->mode === 'user' && !empty($this->target['user_id'])) {
            $fcm->sendToUser((int) $this->target['user_id'], $this->title, $this->body, $this->data);
        } elseif ($this->mode === 'tokens' && !empty($this->target['tokens'])) {
            $fcm->sendToTokens($this->target['tokens'], $this->title, $this->body, $this->data);
        } else {
            Log::warning('[FcmJob] invalid target', ['mode' => $this->mode, 'target' => $this->target]);
        }
    }

    public function failed(\Throwable $e): void
    {
        Log::error('[FcmJob] failed after retries', [
            'mode' => $this->mode,
            'target' => $this->target,
            'error' => $e->getMessage(),
        ]);
    }
}
