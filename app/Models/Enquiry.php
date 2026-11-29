<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'name', 'phone', 'email', 'service', 'relationship', 'message',
        'source', 'status', 'admin_note', 'ip_address', 'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public const STATUSES = [
        'new'       => 'New',
        'contacted' => 'Contacted',
        'admitted'  => 'Admitted',
        'closed'    => 'Closed',
    ];

    public function getStatusBadgeAttribute(): string
    {
        return [
            'new'       => 'badge-new',
            'contacted' => 'badge-contacted',
            'admitted'  => 'badge-admitted',
            'closed'    => 'badge-closed',
        ][$this->status] ?? 'badge-closed';
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }
}
