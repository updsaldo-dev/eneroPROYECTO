<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'user_id',
        'document_id',
        'amount',
        'status',
        'purchased_at',
        'expires_at',
    ];

    protected $casts = [
        'purchased_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    // Relaciones
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Métodos helper
    public function isActive(): bool
    {
        return $this->status === 'completed' && (!$this->expires_at || $this->expires_at->isFuture());
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
