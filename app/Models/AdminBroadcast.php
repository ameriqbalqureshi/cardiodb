<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminBroadcast extends Model
{
    protected $fillable = [
        'user_id',
        'subject',
        'message',
        'recipient_type',
        'recipient_criteria',
        'sent_count',
        'failed_count',
        'sent_at',
    ];

    protected $casts = [
        'recipient_criteria' => 'array',
        'sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRecipientDescriptionAttribute()
    {
        if ($this->recipient_type === 'all') {
            return 'All Users';
        }

        if ($this->recipient_type === 'role' && $this->recipient_criteria) {
            $roleIds = $this->recipient_criteria['role_ids'] ?? [];
            $roles = ProfessionalRole::whereIn('id', $roleIds)->pluck('name')->toArray();
            return implode(', ', $roles);
        }

        if ($this->recipient_type === 'user' && $this->recipient_criteria) {
            $userId = $this->recipient_criteria['user_id'] ?? null;
            $user = User::find($userId);
            return $user ? $user->name : 'Unknown User';
        }

        return 'Custom Recipients';
    }
}
