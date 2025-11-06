<?php

namespace App\Models;

use App\Enums\StockStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use ElipZis\Cacheable\Models\Traits\Cacheable;
class Product extends Model
{
    use HasFactory;
    use Cacheable;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'cost_price',
        'available',
        'category_id',
        'image_url',
        'is_active',
        'preparation_time',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'is_active' => 'boolean',
        'preparation_time' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope to get only active products.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get available products.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAvailable($query)
    {
        return $query->where('available', '>', 0);
    }

    /**
     * Get the category that owns the product.
     *
     * @return BelongsTo
     */
    public function categoryModel(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Get the order items for the product.
     *
     * @return HasMany
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }




    /**
     * Get category label.
     *
     * @return string
     */
    public function getCategoryLabel(): string
    {
        return $this->getCategoryEnum()?->getLabel() ?? ___('Unknown');
    }

    /**
     * Get stock status.
     *
     * @return StockStatusEnum
     */
    public function getStockStatus(): StockStatusEnum
    {
        return StockStatusEnum::fromQuantity($this->available);
    }

    /**
     * Get stock status label.
     *
     * @return string
     */
    public function getStockStatusLabel(): string
    {
        return $this->getStockStatus()->getLabel();
    }
}
