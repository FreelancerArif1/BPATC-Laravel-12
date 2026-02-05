<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequisitionReturn extends Model
{
    use HasFactory;

    protected $table = 'requisition_returns';

    protected $fillable = [
        'requisition_id',
        'equipment_approved_id',
        'return_quantity',
        'condition',
        'remarks',
        'photo_path',
        'returned_by',
        'returned_at',
    ];

    protected $casts = [
        'returned_at' => 'datetime',
    ];

    // Relationships
    public function requisition()
    {
        return $this->belongsTo(RequisitionModel::class, 'requisition_id');
    }

    public function equipmentApproved()
    {
        return $this->belongsTo(EquipmentApproved::class, 'equipment_approved_id');
    }

    public function returnedBy()
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    // Optional: Access item details easily
    public function item()
    {
        return $this->equipmentApproved->multiplestockItems?->itemStock?->item;
    }

    public function serialNo()
    {
        return $this->equipmentApproved->multiplestockItems?->serial_no;
    }

}
