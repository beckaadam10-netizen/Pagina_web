<?php

namespace App\Models\Concerns;

use App\Models\RequestNote;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/** Comportamiento común de consultas, demostraciones y cotizaciones. */
trait IsRequest
{
    public function notes(): MorphMany
    {
        return $this->morphMany(RequestNote::class, 'requestable')->latest();
    }
}
