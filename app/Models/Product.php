<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sku',
        'name',
        'slug',
        'description',
        'short_description',
        'category_id',
        'price',
        'cost_price',
        'is_rentable',
        'rent_price',
        'rent_deposit',
        'status',
        'meta',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'rent_price' => 'decimal:2',
        'rent_deposit' => 'decimal:2',
        'is_rentable' => 'boolean',
        'meta' => 'array',
    ];

    /**
     * Get the category that owns the product.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the variants for the product.
     */
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    /**
     * Get the images for the product.
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Get the user that created the product.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the order items for the product.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Scope a query to only include published products.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to only include rentable products.
     */
    public function scopeRentable($query)
    {
        return $query->where('is_rentable', true);
    }

    /**
     * Check if product is available for rent.
     */
    public function isAvailableForRent($startDate, $endDate)
    {
        if (!$this->is_rentable) {
            return false;
        }

        // Check for overlapping rental orders
        $overlappingOrders = $this->orderItems()
            ->whereHas('order', function ($query) use ($startDate, $endDate) {
                $query->where('is_rental', true)
                    ->where('status', '!=', 'cancelled')
                    ->where(function ($q) use ($startDate, $endDate) {
                        $q->where(function ($q2) use ($startDate, $endDate) {
                            $q2->where('rental_start', '<=', $endDate)
                               ->where('rental_end', '>=', $startDate);
                        });
                    });
            })
            ->exists();

        return !$overlappingOrders;
    }
}