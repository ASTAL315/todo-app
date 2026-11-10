<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

   
    protected $fillable = [
        'name',
        'status',
    ];

    
    protected $casts = [
        'status' => 'boolean',
    ];

    public static function deleteCompleted()
{
    return static::where('status', true)->delete();
}
}

