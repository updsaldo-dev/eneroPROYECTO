<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'category',
        'price',
        'version',
        'file_path',
        'download_count',
    ];

    // Relaciones
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function payments()
    {
        return $this->hasManyThrough(Payment::class, Purchase::class);
    }

    public function accessLogs()
    {
        return $this->hasMany(AccessLog::class);
    }
}
