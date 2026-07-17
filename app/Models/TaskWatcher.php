<?php

namespace App\Models;

use Database\Factories\TaskWatcherFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskWatcher extends Model
{
    /** @use HasFactory<TaskWatcherFactory> */
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
    ];
}
