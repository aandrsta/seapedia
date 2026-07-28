<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = ['user_id', 'name', 'logo', 'description', 'city_id', 'address'];

    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return null;
    }

    public function getLocationAttribute()
    {
        if (!empty($this->address)) {
            // If full address contains comma-separated regional hierarchy (e.g. Street, Kel. X, Kec. Y, Kota Z, Provinsi W)
            $parts = array_map('trim', explode(',', $this->address));
            
            // Look for Regency/City part (usually contains "Kota" or "Kab.")
            foreach ($parts as $part) {
                if (preg_match('/(Kota|Kab\.|Kabupaten)\s+[\w\s]+/i', $part, $matches)) {
                    return $matches[0];
                }
            }

            // Fallback to second to last or last part if available, or truncated full address
            if (count($parts) >= 2) {
                return $parts[count($parts) - 2];
            }

            return \Illuminate\Support\Str::limit($this->address, 25);
        }

        $locations = ['Kota Jakarta Utara', 'Kota Surabaya', 'Kota Makassar', 'Kota Ambon', 'Kota Medan'];
        return $locations[$this->id % 5] ?? 'Indonesia';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
