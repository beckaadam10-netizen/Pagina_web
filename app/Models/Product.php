<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use App\Models\Concerns\HasMedia;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasMedia, Publishable, SoftDeletes;

    protected $fillable = ['category_id', 'name', 'slug', 'summary', 'description', 'problem_title', 'problem', 'benefits', 'status', 'is_featured', 'position', 'seo_title', 'seo_description'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function features(): HasMany
    {
        return $this->hasMany(ProductFeature::class)->orderBy('position');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(ProductFaq::class)->orderBy('position');
    }

    public function plans(): HasMany
    {
        return $this->hasMany(Plan::class)->orderBy('position');
    }

    protected function casts(): array
    {
        return [
            'benefits' => 'array',
            'status' => PublicationStatus::class,
            'is_featured' => 'boolean',
        ];
    }
}
