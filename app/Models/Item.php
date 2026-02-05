<?php

namespace App\Models;

use App\Models\ItemCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use HasFactory;
    public $table = 'items';

    public $fillable = [
        'name',
        'item_category_id',
        'unit',
        'description',
        'subcategory_id',
        'model',
        'image',
    ];
    public function itemcategory()
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id');
    }
    public function subcategory()
    {
        // A subcategory is a category with a non-null parent_id
        return $this->belongsTo(ItemCategory::class, 'subcategory_id');
    }
}
