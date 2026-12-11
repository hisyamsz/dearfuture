<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function login(): View
    {
        return view('admin.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'metrics' => [
                'scheduled' => 1482,
                'pending_verification' => 39,
                'delivered' => 6214,
                'failed' => 4,
                'canceled' => 118,
            ],
            'queue' => [
                'pending_jobs' => 7,
                'failed_jobs' => 4,
                'last_dispatch_run' => '42 seconds ago',
                'last_cleanup_run' => '18 minutes ago',
            ],
            'dailySeries' => [
                ['label' => 'Mon', 'created' => 64, 'delivered' => 48],
                ['label' => 'Tue', 'created' => 78, 'delivered' => 55],
                ['label' => 'Wed', 'created' => 71, 'delivered' => 62],
                ['label' => 'Thu', 'created' => 92, 'delivered' => 58],
                ['label' => 'Fri', 'created' => 86, 'delivered' => 73],
                ['label' => 'Sat', 'created' => 114, 'delivered' => 81],
                ['label' => 'Sun', 'created' => 129, 'delivered' => 94],
            ],
        ]);
    }

    public function deliveries(Request $request): View
    {
        $statusFilter = $request->query('status', 'all');

        $rows = [
            ['ref' => 'DF-9Q4L-28A', 'sender' => 'a***@example.com', 'recipient' => 'a***@example.com', 'mode' => 'Secret phrase', 'scheduled' => '2029-10-14 08:00 UTC', 'status' => 'scheduled'],
            ['ref' => 'DF-3M7K-81C', 'sender' => 'n***@studio.org', 'recipient' => 'm***@mail.net', 'mode' => 'Standard', 'scheduled' => '2026-12-11 08:00 UTC', 'status' => 'failed'],
            ['ref' => 'DF-6R2P-19F', 'sender' => 'e***@post.io', 'recipient' => 'j***@post.io', 'mode' => 'Standard', 'scheduled' => '2026-12-10 08:00 UTC', 'status' => 'delivered'],
            ['ref' => 'DF-5W9V-40D', 'sender' => 'r***@domain.com', 'recipient' => 'r***@domain.com', 'mode' => 'Secret phrase', 'scheduled' => 'Surprise window', 'status' => 'scheduled'],
            ['ref' => 'DF-1T8B-03H', 'sender' => 's***@fastmail.com', 'recipient' => 'k***@example.org', 'mode' => 'Standard', 'scheduled' => '2026-12-11 06:00 UTC', 'status' => 'suppressed_opt_out'],
            ['ref' => 'DF-7C5N-62E', 'sender' => 'l***@gmail.com', 'recipient' => 'l***@gmail.com', 'mode' => 'Standard', 'scheduled' => '2027-06-01 08:00 UTC', 'status' => 'pending_verification'],
            ['ref' => 'DF-4Z1X-94B', 'sender' => 'd***@work.co', 'recipient' => 'p***@work.co', 'mode' => 'Standard', 'scheduled' => '2026-12-11 07:00 UTC', 'status' => 'failed'],
        ];

        if ($statusFilter !== 'all') {
            $rows = array_values(array_filter($rows, fn ($r) => $r['status'] === $statusFilter));
        }

        return view('admin.deliveries', [
            'rows' => $rows,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function moderation(): View
    {
        return view('admin.moderation', [
            'reports' => [
                ['id' => 'RPT-204', 'letter_ref' => 'DF-3M7K-81C', 'reporter' => 'm***@mail.net', 'reason' => 'Unwanted contact', 'status' => 'open', 'created' => '2 hours ago'],
                ['id' => 'RPT-201', 'letter_ref' => 'DF-8H1Q-55K', 'reporter' => 't***@example.com', 'reason' => 'Repeated spam', 'status' => 'resolved', 'created' => '3 days ago'],
            ],
            'blocklist' => [
                ['entry' => 'spam-relay.example', 'type' => 'Domain', 'reason' => 'Automated abuse attempts', 'added_by' => 'Admin #1', 'date' => 'Dec 04, 2026'],
                ['entry' => 'b***@throwaway.net', 'type' => 'Hashed email', 'reason' => 'Confirmed harassment report', 'added_by' => 'Admin #1', 'date' => 'Nov 28, 2026'],
            ],
            'optOuts' => [
                ['masked' => 'k***@example.org', 'hash_prefix' => 'hmac:8f31...c92a', 'opted_out_at' => 'Dec 09, 2026 14:22 UTC'],
                ['masked' => 'v***@mailbox.io', 'hash_prefix' => 'hmac:4c09...7e11', 'opted_out_at' => 'Nov 19, 2026 09:05 UTC'],
            ],
        ]);
    }

    public function settings(): View
    {
        return view('admin.settings', [
            'settings' => [
                'max_years' => 10,
                'daily_quota' => 5,
                'maintenance_mode' => false,
            ],
            'auditLogs' => [
                ['admin' => 'ops@dearfuture.internal', 'action' => 'delivery.retry', 'target' => 'DF-3M7K-81C', 'ip' => '127.0.0.1', 'time' => '2026-12-11 09:41:12 UTC'],
                ['admin' => 'ops@dearfuture.internal', 'action' => 'blocklist.add_domain', 'target' => 'spam-relay.example', 'ip' => '127.0.0.1', 'time' => '2026-12-04 16:18:04 UTC'],
                ['admin' => 'ops@dearfuture.internal', 'action' => 'settings.update_quota', 'target' => 'daily_quota=5', 'ip' => '127.0.0.1', 'time' => '2026-11-30 11:02:49 UTC'],
                ['admin' => 'ops@dearfuture.internal', 'action' => 'report.resolve', 'target' => 'RPT-201 (t***@example.com)', 'ip' => '127.0.0.1', 'time' => '2026-12-08 08:15:33 UTC'],
            ],
        ]);
    }
}
