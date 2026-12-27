<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use App\Models\Concerns\HasMedia;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasMedia, Publishable, SoftDeletes;

    protected $fillable = ['category_id', 'title', 'slug', 'description', 'benefits', 'status', 'position', 'seo_title', 'seo_description'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    protected function casts(): array
    {
        return [
            'benefits' => 'array',
            'status' => PublicationStatus::class,
        ];
    }
}
