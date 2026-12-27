<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $fillable = ['path', 'original_name', 'mime_type', 'size', 'width', 'height', 'alt', 'user_id'];

    protected $table = 'media';

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}
