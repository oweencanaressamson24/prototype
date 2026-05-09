<?php

namespace App\Models;

use App\Models\College;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'college_id',
        'project_type',
        'project_title',
        'start_date',
        'end_date',
    ];

    public function college()
    {
        return $this->belongsTo(College::class);
    }
}
