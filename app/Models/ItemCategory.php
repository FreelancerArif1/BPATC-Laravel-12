<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemCategory extends Model
{
    use HasFactory;
    public $table = 'item_categories';

    public $fillable = [
        'name',
        'parent_id',
    ];
    public function parent()
    {
        return $this->belongsTo(ItemCategory::class, 'parent_id');
    }

    public function subcategories()
    {
        return $this->hasMany(ItemCategory::class, 'parent_id');
    }
}
