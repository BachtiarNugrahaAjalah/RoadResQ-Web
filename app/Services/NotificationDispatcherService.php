<?php

namespace App\Services;

use App\Jobs\SendLoggedEmailJob;
use App\Models\AppNotification;
use App\Models\EmailNotificationLog;
use App\Models\Report;
use App\Models\User;
use Throwable;

class NotificationDispatcherService
{
    public function notifyInApp(User $user, ?Report $report, string $type, string $title, string $message): AppNotification
    {
        return AppNotification::create([
            'user_id' => $user->id,
            'report_id' => $report?->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'created_at' => now(),
        ]);
    }

    /**
     * Record EmailNotificationLog and dispatch queued email safely so failure never breaks primary transaction.
     */
    public function queueEmail(
        ?User $user,
        ?Report $report,
        string $eventType,
        string $recipientEmail,
        string $subject,
        string $body,
        ?string $actionUrl = null,
        ?string $actionLabel = null,
    ): EmailNotificationLog {
        $log = EmailNotificationLog::create([
            'user_id' => $user?->id,
            'report_id' => $report?->id,
            'event_type' => $eventType,
            'recipient_email' => $recipientEmail,
            'subject' => $subject,
            'body_preview' => $body,
            'delivery_status' => 'queued',
            'retry_count' => 0,
        ]);

        try {
            SendLoggedEmailJob::dispatch($log->id, $actionUrl, $actionLabel);
        } catch (Throwable $e) {
            $log->update([
                'delivery_status' => 'failed',
                'retry_count' => $log->retry_count + 1,
                'error_message' => mb_substr($e->getMessage(), 0, 1000),
            ]);
        }

        return $log;
    }

    public function retryEmail(EmailNotificationLog $log): void
    {
        $log->update([
            'delivery_status' => 'queued',
            'error_message' => null,
        ]);

        try {
            SendLoggedEmailJob::dispatch($log->id);
        } catch (Throwable $e) {
            $log->update([
                'delivery_status' => 'failed',
                'retry_count' => $log->retry_count + 1,
                'error_message' => mb_substr($e->getMessage(), 0, 1000),
            ]);
        }
    }
}
