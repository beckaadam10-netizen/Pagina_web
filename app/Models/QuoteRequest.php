<?php

namespace App\Models;

use App\Enums\RequestStatus;
use App\Models\Concerns\IsRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuoteRequest extends Model
{
    use IsRequest, SoftDeletes;

    protected $fillable = ['name', 'company', 'email', 'phone', 'system_type', 'description', 'budget', 'additional_info', 'status'];

    protected function casts(): array
    {
        return [
            'status' => RequestStatus::class,
        ];
    }
}
