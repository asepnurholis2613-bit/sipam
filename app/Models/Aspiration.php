<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspiration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'department_id',
        'title',
        'content',
        'status',
        'response',
        'responded_by',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function responder()
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    public function getStatusBadge(): array
    {
        return match ($this->status) {
            'Terkirim' => ['class' => 'bg-secondary text-white', 'icon' => 'bi-send'],
            'Ditinjau' => ['class' => 'bg-info text-dark', 'icon' => 'bi-eye'],
            'Direspon' => ['class' => 'bg-success text-white', 'icon' => 'bi-check-circle'],
            default => ['class' => 'bg-light text-dark', 'icon' => 'bi-dot'],
        };
    }
}
