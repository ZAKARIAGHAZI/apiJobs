<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'company',
        'location',
        'description',
        'salary_min',
        'salary_max',
        'type',
        'type_emploi',
        'secteur',
    ];

    public function employer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
