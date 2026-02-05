<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceItem extends Model
{
    use HasFactory;
    public $table = 'maintenance_items';

    public $fillable = [
        'inventory_id',
        'quantity',
        'requisition_id',
    ];

    public function itemStock()
    {
        return $this->belongsTo(Inventory::class, 'inventory_id'); // Assuming 'item_id' is the foreign key
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // Assuming 'user_id' is the foreign key
    }
    public function multiplestockItems()
    {
        // Adjusted to match the correct foreign key, possibly 'multiple_item_stocks_id'
        return $this->belongsTo(InventoryItems::class, 'inventory_items_id');
    }


    public function requisition()
    {
        return $this->belongsTo(RequisitionModel::class, 'requisitions_id'); // Assuming 'user_id' is the foreign key
    }

}
