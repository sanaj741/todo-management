<?php

namespace App\Models;

use App\TaskStatus;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'due_date',
        'status',
        'created_by'
    ];

    protected $casts = [
        'status' => TaskStatus::class,
    ];
}
