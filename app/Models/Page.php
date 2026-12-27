<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use App\Models\Concerns\HasMedia;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasMedia, Publishable;

    protected $fillable = ['title', 'slug', 'intro', 'sections', 'status', 'seo_title', 'seo_description'];

    protected function casts(): array
    {
        return [
            'sections' => 'array',
            'status' => PublicationStatus::class,
        ];
    }
}
