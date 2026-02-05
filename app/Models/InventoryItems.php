<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryItems extends Model
{
    use HasFactory;

    public $table = 'inventory_items';

    public $fillable = [
        'inventory_id',
        'item_number',
        'item_category_id',
        'item_id',
        'quantity',
    ];
    public function itemCategory()
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function itemStock()
    {
        return $this->belongsTo(Inventory::class, 'inventory_id'); // Assuming 'item_stock_id' is the foreign key in MultipleItemStock
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function equipmentApproved()
    {
        return $this->belongsTo(EquipmentApproved::class, 'inventory_items_id'); // Connecting MultipleItemStock to EquipmentApproved
    }
}
