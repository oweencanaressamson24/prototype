<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    // Override the default primary key name
    protected $primaryKey = 'user_id';

    // Disable auto-incrementing since it relies on the users table ID
    public $incrementing = false;

    // Set the key type
    protected $keyType = 'int';

    protected $fillable = ['user_id', 'college_id', 'rank_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function rank()
    {
        return $this->belongsTo(Rank::class);
    }
}
