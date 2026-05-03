<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    // This tells Laravel these columns are safe to save data
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'date_of_birth'
    ];
}