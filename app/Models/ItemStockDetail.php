<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemStockDetail extends Model
{
    use HasFactory;

    public $table = 'item_stock_details';

    public $fillable = [
        'itemstock_id',
        'item_category_id',
        'item_id',
        'quantity',
        'price',
    ];
    public function itemCategory()
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id'); // Assuming 'item_category_id' is the foreign key
    }
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id'); // Assuming 'item_id' is the foreign key
    }
}
