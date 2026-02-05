<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;
    public $table = 'inventory';

    public $fillable = [
        'serial_no',
        'user_id',
        'item_id',
        'item_category_id',
        'quantity',
        'price',
        'description',
        'supplier_id'
    ];
    public function itemStockDetails()
    {
        return $this->hasMany(ItemStockDetail::class);
    }


    public function items()
    {
        return $this->belongsTo(Item::class);
    }
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id'); // Assuming 'item_id' is the foreign key
    }

    // Define the relationship with the ItemCategory model
    public function itemCategory()
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id'); // Assuming 'item_category_id' is the foreign key
    }
    public function itemStockMultiple()
    {
        return $this->hasMany(InventoryItems::class, 'inventory_id');
    }

    // Define the relationship with the User model
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // Assuming 'user_id' is the foreign key
    }

    public function equipmentApproved()
    {
        return $this->belongsTo(EquipmentApproved::class, 'inventory_items_id'); // Adjust this to match the correct foreign key
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

}
