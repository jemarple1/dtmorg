<?php

namespace App\Models;

use Database\Factories\EmailPreferenceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'email',
    'email_hash',
    'receive_prayer_requests',
    'mantra_ids',
    'unsubscribed_all',
    'unsubscribe_token_hash',
    'last_prayer_email_at',
])]
#[Hidden(['email', 'email_hash', 'unsubscribe_token_hash'])]
class EmailPreference extends Model
{
    /** @use HasFactory<EmailPreferenceFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email' => 'encrypted',
            'receive_prayer_requests' => 'boolean',
            'mantra_ids' => 'array',
            'unsubscribed_all' => 'boolean',
            'last_prayer_email_at' => 'datetime',
        ];
    }

    public function wantsPrayerRequests(): bool
    {
        return ! $this->unsubscribed_all && $this->receive_prayer_requests;
    }
}
