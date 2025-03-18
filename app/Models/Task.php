<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'social_media',
        'task_type',
        'code',
        'code_number',
        'amount',
        'duration',
        'link',
        'status',
    ];
    public function views()
    {
        return $this->hasMany(TaskView::class);
    }

  

}
