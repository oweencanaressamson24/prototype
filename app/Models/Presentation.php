<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presentation extends Model
{
    protected $fillable = [
        'user_id',
        'college_id',
        'project_id',
        'paper_title',
        'event_name',
        'venue',
        'date_presented',
        'status',
    ];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
