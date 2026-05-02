<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $table = 'menu_items';

    protected $fillable = [
        'item_code',
        'name',
        'description',
        'price',
        'quantity',
        'original_quantity',
        'category',
        'status',
        'is_available',
        'images',
        'low_stock_threshold'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
        'images' => 'array',
        'quantity' => 'integer',
        'original_quantity' => 'integer',
        'low_stock_threshold' => 'integer'
    ];

    /**
     * Custom accessor for images to handle truncated JSON
     */
    protected function getImagesAttribute($value)
    {
        if (empty($value) || $value === 'null') {
            return [];
        }
        
        // If it's already an array (from the cast), return it
        if (is_array($value)) {
            return $value;
        }
        
        // Check if the value is truncated (ends with ...)
        if (str_ends_with($value, '...')) {
            // Try to fix the truncated JSON
            $fixedValue = rtrim($value, '.') . '"]';
            
            // Try to decode the fixed value
            $decoded = json_decode($fixedValue, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $this->cleanImagePaths($decoded);
            }
        }
        
        // Try to decode as normal JSON
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $this->cleanImagePaths($decoded);
        }
        
        // If it's not valid JSON, treat it as a single image path string
        $cleanPath = $this->cleanSingleImagePath($value);
        return [$cleanPath];
    }

    /**
     * Get first image for display with proper cleaning
     */
    public function getFirstImageAttribute()
    {
        $images = $this->images;
        
        if (empty($images) || !is_array($images) || empty($images[0])) {
            return null;
        }
        
        $imagePath = $images[0];
        
        // Ensure it's a string and clean it
        if (!is_string($imagePath)) {
            $imagePath = (string) $imagePath;
        }
        
        // Final cleanup
        return $this->cleanSingleImagePath($imagePath);
    }

    /**
     * Check if item has images
     */
    public function getHasImagesAttribute()
    {
        $images = $this->images;
        return !empty($images) && is_array($images) && !empty($images[0]);
    }

    /**
     * Clean up an array of image paths
     */
    private function cleanImagePaths(array $paths): array
    {
        return array_map(function($path) {
            return $this->cleanSingleImagePath($path);
        }, $paths);
    }

    /**
     * Clean up a single image path
     */
    private function cleanSingleImagePath(string $path): string
    {
        if (empty($path)) {
            return $path;
        }

        // Remove any JSON characters if present
        $path = str_replace(['["', '"]', '"', '\"'], '', $path);
        
        // Remove trailing ellipsis - FIXED: Use substr instead of rtrim with dots
        if (substr($path, -3) === '...') {
            $path = substr($path, 0, -3);
        }
        
        // Remove extra slashes
        $path = str_replace('\/', '/', $path);
        
        // Trim whitespace
        $path = trim($path);
        
        return $path;
    }

    /**
     * Get all order items for this menu item.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'menu_item_id');
    }

    /**
     * Get total quantity sold for this menu item.
     */
    public function getTotalSoldAttribute()
    {
        return $this->orderItems()
            ->whereHas('order', function($query) {
                $query->whereIn('status', ['completed', 'served']);
            })
            ->sum('quantity');
    }

    /**
     * Get total revenue for this menu item.
     */
    public function getTotalRevenueAttribute()
    {
        return $this->orderItems()
            ->whereHas('order', function($query) {
                $query->whereIn('status', ['completed', 'served']);
            })
            ->selectRaw('SUM(quantity * unit_price) as revenue')
            ->value('revenue') ?? 0;
    }

    /**
     * Check if item is in stock.
     */
    public function getIsInStockAttribute()
    {
        return $this->quantity > 0 && $this->is_available;
    }
}