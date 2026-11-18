<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'user_id',
        'category_id',
        'department_id',
        'assigned_to',
        'title',
        'description',
        'location',
        'incident_date',
        'evidence_photo',
        'status',
        'rejection_reason',
        'resolution_notes',
        'resolution_photo',
        'verified_at',
        'resolved_at',
    ];

    protected $casts = [
        'incident_date' => 'date',
        'verified_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public static function generateTicketNumber(): string
    {
        $year = date('Y');
        $prefix = "SIPAM-{$year}-";

        // Cari nomor pengaduan terakhir pada tahun berjalan
        $latest = self::where('ticket_number', 'LIKE', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        if ($latest) {
            $parts = explode('-', $latest->ticket_number);
            $lastNumber = isset($parts[2]) ? (int) $parts[2] : 0;
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return sprintf('%s%06d', $prefix, $nextNumber);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function assignedOfficer()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function histories()
    {
        return $this->hasMany(ComplaintHistory::class)->orderBy('created_at', 'desc');
    }

    public function responses()
    {
        return $this->hasMany(ComplaintResponse::class)->orderBy('created_at', 'asc');
    }

    public function getStatusBadge(): array
    {
        return match ($this->status) {
            'Menunggu Verifikasi' => ['class' => 'bg-warning text-dark', 'icon' => 'bi-hourglass-split'],
            'Diproses' => ['class' => 'bg-primary text-white', 'icon' => 'bi-gear-wide-connected'],
            'Menunggu Informasi' => ['class' => 'bg-info text-dark', 'icon' => 'bi-info-circle'],
            'Selesai' => ['class' => 'bg-success text-white', 'icon' => 'bi-check-circle-fill'],
            'Ditolak' => ['class' => 'bg-danger text-white', 'icon' => 'bi-x-circle-fill'],
            default => ['class' => 'bg-secondary text-white', 'icon' => 'bi-question-circle'],
        };
    }
}
