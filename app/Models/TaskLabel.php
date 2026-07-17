<?php

namespace App\Models;

use Database\Factories\TaskLabelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskLabel extends Model
{
    /** @use HasFactory<TaskLabelFactory> */
    use HasFactory;

    protected $fillable = [
        'team_id',
        'name',
        'color',
    ];
}
