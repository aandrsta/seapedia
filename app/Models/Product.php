<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['store_id', 'category_id', 'name', 'description', 'price', 'stock', 'image_url', 'category', 'sold_count', 'rating'];

    protected $casts = [
        'price'      => 'decimal:2',
        'stock'      => 'integer',
        'sold_count' => 'integer',
        'rating'     => 'decimal:1',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageSrcAttribute()
    {
        if (!$this->image_url) {
            return null;
        }

        if (\Illuminate\Support\Str::startsWith($this->image_url, ['http://', 'https://'])) {
            return $this->image_url;
        }

        if (\Illuminate\Support\Str::startsWith($this->image_url, 'images/')) {
            return asset($this->image_url);
        }

        return asset('storage/' . $this->image_url);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
