<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use SoftDeletes;

    protected $fillable = ['product_id', 'name', 'description', 'monthly_price', 'yearly_price', 'currency', 'max_users', 'limits', 'is_active', 'position'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(ProductFeature::class, 'plan_features')->withPivot('limit_text')->orderBy('position');
    }

    /** Precio listo para mostrar; sin precio cargado se invita a consultar. */
    public function formattedPrice(string $period): string
    {
        $price = $period === 'yearly' ? $this->yearly_price : $this->monthly_price;

        return $price === null ? 'Consultar' : trim(number_format((float) $price, 2, ',', '.').' '.$this->currency);
    }

    protected function casts(): array
    {
        return [
            'monthly_price' => 'decimal:2',
            'yearly_price' => 'decimal:2',
            'limits' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
