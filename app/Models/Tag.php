<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'color', 'user_id'])]
class Tag extends Model
{
    protected $table = 'tags';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function notes()
    {
        return $this->belongsToMany(Note::class, 'note_tags');
    }
}
