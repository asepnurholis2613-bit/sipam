<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'phone',
        'email',
        'address',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function aspirations()
    {
        return $this->hasMany(Aspiration::class);
    }
}
