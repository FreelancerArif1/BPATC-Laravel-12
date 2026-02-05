<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequisitionReplacement extends Model
{
    use HasFactory;

    protected $table = 'requisition_replacements';

    protected $fillable = [
        'requisition_id',
        'equipment_approved_id',
        'item_category_id',
        'quantity',
        'condition',
        'status',
        'notes',
        'new_equipment_issued_id',
        'issued_at',
        'issued_by',
        'inventory_items_id',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'issued_at' => 'datetime',
    ];

    // Relationships
    public function requisition(): BelongsTo
    {
        return $this->belongsTo(RequisitionModel::class, 'requisition_id');
    }

    public function originalItem(): BelongsTo
    {
        return $this->belongsTo(EquipmentApproved::class, 'equipment_approved_id');
    }

    public function newItemIssued(): BelongsTo
    {
        return $this->belongsTo(EquipmentApproved::class, 'new_equipment_issued_id');
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeIssued($query)
    {
        return $query->where('status', 'issued');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
    // Add this to your RequisitionReplacement model
    public function category(): BelongsTo
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id');
    }
}