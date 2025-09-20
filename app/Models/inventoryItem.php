<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class inventoryItem extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'description', 'price', 'sku'];

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'inventory_item_id');
    }

    public function warehouses(): BelongsToMany
    {
        return $this->belongsToMany(Warehouse::class, 'stocks')
            ->withPivot('quantity')
            ->withTimestamps();
    }
}
