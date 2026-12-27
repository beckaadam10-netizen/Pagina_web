<?php

namespace App\Models;

use App\Enums\RequestStatus;
use App\Models\Concerns\IsRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DemoRequest extends Model
{
    use IsRequest, SoftDeletes;

    protected $fillable = ['name', 'company', 'email', 'phone', 'product_id', 'message', 'availability', 'status'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    protected function casts(): array
    {
        return [
            'status' => RequestStatus::class,
        ];
    }
}
