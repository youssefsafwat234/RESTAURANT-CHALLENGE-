<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use ElipZis\Cacheable\Models\Traits\Cacheable;

class Branch extends Model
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
        'address',
        'phone',
        'email',
        'manager_name',
        'retention_rate',
        'is_active',
        'opening_time',
        'closing_time',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'opening_time' => 'datetime:H:i',
        'closing_time' => 'datetime:H:i',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    /**
     * Get the orders for the branch.
     *
     * @return HasMany
     */
    public
    function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
