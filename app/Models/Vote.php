<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'programme_id', 'vote_type'];

    public function userSimple()
    {
        return $this->belongsTo(UserSimple::class);
    }

    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
