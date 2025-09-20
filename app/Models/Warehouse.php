<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Warehouse extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'location'];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    // get items via stocks pivot
    public function inventoryItems(): BelongsToMany
    {
        return $this->belongsToMany(InventoryItem::class, 'stocks')
            ->withPivot('quantity')
            ->withTimestamps();
    }
}
