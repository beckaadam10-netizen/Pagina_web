<?php

namespace App\Models\Concerns;

use App\Models\Media;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasMedia
{
    public function media(): MorphToMany
    {
        return $this->morphToMany(Media::class, 'mediable')->withPivot(['role', 'position'])->orderByPivot('position');
    }

    public function mainImage(): ?Media
    {
        return $this->mediaByRole('main')->first();
    }

    /** @return Collection<int, Media> */
    public function mediaByRole(string $role): Collection
    {
        return $this->media->where('pivot.role', $role)->values();
    }
}
