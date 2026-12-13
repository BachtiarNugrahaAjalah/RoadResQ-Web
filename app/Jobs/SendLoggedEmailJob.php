<?php

namespace App\Jobs;

use App\Mail\RoadResQNotificationMail;
use App\Models\EmailNotificationLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendLoggedEmailJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $logId,
        public readonly ?string $actionUrl = null,
        public readonly ?string $actionLabel = null,
    ) {}

    public function handle(): void
    {
        $log = EmailNotificationLog::query()->find($this->logId);
        if (! $log) {
            return;
        }

        try {
            Mail::to($log->recipient_email)->send(new RoadResQNotificationMail(
                mailSubject: $log->subject,
                mailBody: (string) $log->body_preview,
                actionUrl: $this->actionUrl,
                actionLabel: $this->actionLabel,
            ));

            $log->update([
                'delivery_status' => 'sent',
                'error_message' => null,
                'sent_at' => now(),
            ]);
        } catch (Throwable $e) {
            $log->update([
                'delivery_status' => 'failed',
                'retry_count' => $log->retry_count + 1,
                'error_message' => mb_substr($e->getMessage(), 0, 1000),
            ]);
        }
    }
}
