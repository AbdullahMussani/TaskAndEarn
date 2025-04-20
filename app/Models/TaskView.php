<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskView extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'task_id',
        'cycle',
        'amount',
        'status',
        'vdt',
       
    ];
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

    public function Task()
    {
        return $this->belongsTo('App\Models\Task', 'task_id');
    }
}
