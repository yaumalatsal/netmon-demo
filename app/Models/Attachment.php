<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['note_id', 'filename', 'path', 'mime_type', 'size'])]
class Attachment extends Model
{
    protected $table = 'attachments';

    protected $appends = ['url', 'is_image'];

    public function note()
    {
        return $this->belongsTo(Note::class, 'note_id');
    }

    public function getUrlAttribute(): string
    {
        return Storage::url($this->path);
    }

    public function getIsImageAttribute(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }
}
