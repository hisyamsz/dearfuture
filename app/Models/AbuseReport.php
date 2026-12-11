<?php

namespace App\Models;

use App\Enums\AbuseReportStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbuseReport extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'letter_id',
        'letter_reference_code',
        'reporter_email_hash',
        'sender_email_hash',
        'reason',
        'note',
        'status',
        'reviewed_by_admin_id',
        'reviewed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => AbuseReportStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }

    public function reviewedByAdmin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'reviewed_by_admin_id');
    }
}
