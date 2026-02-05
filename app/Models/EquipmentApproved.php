<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EquipmentApproved extends Model
{
    use HasFactory;

    public $table = 'equipments_approveds';

    public $fillable = [
        'requisitions_id',
        'user_id',
        'inventory_id',
        'inventory_items_id',
        'item_category_id',
        'type',
        'quantity',
        'serial_no',
        'issued_at',
        'expected_return_at',
        'returned_at',
        'returned_quantity',
        'replaced_at'
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'expected_return_at' => 'date',     // or 'datetime' if it has time
        'returned_at' => 'datetime',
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

    public function returns()
    {
        return $this->hasMany(RequisitionReturn::class, 'equipment_approved_id');
    }

    // Helper: Total returned quantity
    public function getTotalReturnedAttribute()
    {
        return $this->returns()->sum('return_quantity');
    }

    // Helper: Remaining quantity
    public function getRemainingQuantityAttribute()
    {
        return $this->quantity - $this->total_returned;
    }
}
