<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    protected $fillable = [
        'user_id',
        'college_id',
        'project_id',
        'article_title',
        'journal_name',
        'date_published',
        'status',
    ];

    public function publication_documents()
    {
        return $this->hasMany(PublicationDocument::class);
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
