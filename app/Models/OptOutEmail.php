<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OptOutEmail extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'email_hash',
        'masked_email',
        'opted_out_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'opted_out_at' => 'datetime',
        ];
    }
}
