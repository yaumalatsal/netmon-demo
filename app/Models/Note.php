<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'content', 'visibility', 'user_id'])]
class Note extends Model
{
    protected $table = 'notes';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'note_tags');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class, 'note_id');
    }
}
