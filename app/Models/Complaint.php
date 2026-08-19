<?php
// app/Models/Complaint.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'photo',
        'status',
        'admin_response',
        'response_photo',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Helper untuk badge warna status di Blade
    public function statusColor(): string
    {
        return match ($this->status) {
            'pending' => 'yellow',
            'proses'  => 'blue',
            'selesai' => 'green',
            'ditolak' => 'red',
            default   => 'gray',
        };
    }
}