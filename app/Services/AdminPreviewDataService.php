<?php

namespace App\Services;

use App\Enums\AbuseReportStatus;
use App\Enums\BlocklistType;
use App\Enums\EncryptionMode;
use App\Enums\LetterStatus;

/**
 * Content-blind preview operational data for Admin Operations Console screens.
 * Never selects, stores, or returns letter titles, bodies, moods, reflections, or hints.
 */
class AdminPreviewDataService
{
    /**
     * @return array{scheduled: int, pending_verification: int, delivered: int, failed: int, canceled: int}
     */
    public function overviewMetrics(): array
    {
        return [
            'scheduled' => 1482,
            'pending_verification' => 39,
            'delivered' => 6214,
            'failed' => 4,
            'canceled' => 118,
        ];
    }

    /**
     * @return array{pending_jobs: int, failed_jobs: int, last_dispatch_run: string, last_cleanup_run: string}
     */
    public function queueHealth(): array
    {
        return [
            'pending_jobs' => 7,
            'failed_jobs' => 4,
            'last_dispatch_run' => '42 seconds ago',
            'last_cleanup_run' => '18 minutes ago',
        ];
    }

    /**
     * @return list<array{label: string, created: int, delivered: int}>
     */
    public function weeklyVolumeSeries(): array
    {
        return [
            ['label' => 'Mon', 'created' => 64, 'delivered' => 48],
            ['label' => 'Tue', 'created' => 78, 'delivered' => 55],
            ['label' => 'Wed', 'created' => 71, 'delivered' => 62],
            ['label' => 'Thu', 'created' => 92, 'delivered' => 58],
            ['label' => 'Fri', 'created' => 86, 'delivered' => 73],
            ['label' => 'Sat', 'created' => 114, 'delivered' => 81],
            ['label' => 'Sun', 'created' => 129, 'delivered' => 94],
        ];
    }

    /**
     * @return list<array{ref: string, sender: string, recipient: string, mode: string, scheduled: string, status: LetterStatus}>
     */
    public function deliveriesByStatus(string $statusFilter = 'all'): array
    {
        $rows = [
            ['ref' => 'DF-9Q4L-28A', 'sender' => 'a***@example.com', 'recipient' => 'a***@example.com', 'mode' => EncryptionMode::SecretPhrase->adminLabel(), 'scheduled' => '2029-10-14 08:00 UTC', 'status' => LetterStatus::Scheduled],
            ['ref' => 'DF-3M7K-81C', 'sender' => 'n***@studio.org', 'recipient' => 'm***@mail.net', 'mode' => EncryptionMode::Standard->adminLabel(), 'scheduled' => '2026-12-11 08:00 UTC', 'status' => LetterStatus::Failed],
            ['ref' => 'DF-6R2P-19F', 'sender' => 'e***@post.io', 'recipient' => 'j***@post.io', 'mode' => EncryptionMode::Standard->adminLabel(), 'scheduled' => '2026-12-10 08:00 UTC', 'status' => LetterStatus::Delivered],
            ['ref' => 'DF-5W9V-40D', 'sender' => 'r***@domain.com', 'recipient' => 'r***@domain.com', 'mode' => EncryptionMode::SecretPhrase->adminLabel(), 'scheduled' => 'Surprise window', 'status' => LetterStatus::Scheduled],
            ['ref' => 'DF-1T8B-03H', 'sender' => 's***@fastmail.com', 'recipient' => 'k***@example.org', 'mode' => EncryptionMode::Standard->adminLabel(), 'scheduled' => '2026-12-11 06:00 UTC', 'status' => LetterStatus::SuppressedOptOut],
            ['ref' => 'DF-7C5N-62E', 'sender' => 'l***@gmail.com', 'recipient' => 'l***@gmail.com', 'mode' => EncryptionMode::Standard->adminLabel(), 'scheduled' => '2027-06-01 08:00 UTC', 'status' => LetterStatus::PendingVerification],
            ['ref' => 'DF-4Z1X-94B', 'sender' => 'd***@work.co', 'recipient' => 'p***@work.co', 'mode' => EncryptionMode::Standard->adminLabel(), 'scheduled' => '2026-12-11 07:00 UTC', 'status' => LetterStatus::Failed],
        ];

        if ($statusFilter === 'all') {
            return $rows;
        }

        return array_values(array_filter(
            $rows,
            static fn (array $row): bool => $row['status']->value === $statusFilter
        ));
    }

    /**
     * @return array{
     *   reports: list<array{id: string, letter_ref: string, reporter: string, reason: string, status: AbuseReportStatus, created: string}>,
     *   blocklist: list<array{entry: string, type: string, reason: string, added_by: string, date: string}>,
     *   optOuts: list<array{masked: string, hash_prefix: string, opted_out_at: string}>
     * }
     */
    public function moderationSnapshot(): array
    {
        return [
            'reports' => [
                ['id' => 'RPT-204', 'letter_ref' => 'DF-3M7K-81C', 'reporter' => 'm***@mail.net', 'reason' => 'Unwanted contact', 'status' => AbuseReportStatus::Open, 'created' => '2 hours ago'],
                ['id' => 'RPT-201', 'letter_ref' => 'DF-8H1Q-55K', 'reporter' => 't***@example.com', 'reason' => 'Repeated spam', 'status' => AbuseReportStatus::Resolved, 'created' => '3 days ago'],
            ],
            'blocklist' => [
                ['entry' => 'spam-relay.example', 'type' => BlocklistType::Domain->label(), 'reason' => 'Automated abuse attempts', 'added_by' => 'Admin #1', 'date' => 'Dec 04, 2026'],
                ['entry' => 'b***@throwaway.net', 'type' => BlocklistType::EmailHash->label(), 'reason' => 'Confirmed harassment report', 'added_by' => 'Admin #1', 'date' => 'Nov 28, 2026'],
            ],
            'optOuts' => [
                ['masked' => 'k***@example.org', 'hash_prefix' => 'hmac:8f31...c92a', 'opted_out_at' => 'Dec 09, 2026 14:22 UTC'],
                ['masked' => 'v***@mailbox.io', 'hash_prefix' => 'hmac:4c09...7e11', 'opted_out_at' => 'Nov 19, 2026 09:05 UTC'],
            ],
        ];
    }

    /**
     * @return array{max_years: int, daily_quota: int, maintenance_mode: bool}
     */
    public function systemSettingsSnapshot(): array
    {
        return [
            'max_years' => (int) config('dearfuture.max_schedule_years', 10),
            'daily_quota' => 5,
            'maintenance_mode' => false,
        ];
    }

    /**
     * @return list<array{admin: string, action: string, target: string, ip: string, time: string}>
     */
    public function auditLogEntries(): array
    {
        return [
            ['admin' => 'ops@dearfuture.internal', 'action' => 'delivery.retry', 'target' => 'DF-3M7K-81C', 'ip' => '127.0.0.1', 'time' => '2026-12-11 09:41:12 UTC'],
            ['admin' => 'ops@dearfuture.internal', 'action' => 'blocklist.add_domain', 'target' => 'spam-relay.example', 'ip' => '127.0.0.1', 'time' => '2026-12-04 16:18:04 UTC'],
            ['admin' => 'ops@dearfuture.internal', 'action' => 'settings.update_quota', 'target' => 'daily_quota=5', 'ip' => '127.0.0.1', 'time' => '2026-11-30 11:02:49 UTC'],
            ['admin' => 'ops@dearfuture.internal', 'action' => 'report.resolve', 'target' => 'RPT-201 (t***@example.com)', 'ip' => '127.0.0.1', 'time' => '2026-12-08 08:15:33 UTC'],
        ];
    }
}
