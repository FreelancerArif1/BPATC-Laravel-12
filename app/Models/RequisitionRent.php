<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequisitionRent extends Model
{
    protected $table = 'requisition_rents';

    protected $fillable = [
        'requisition_id',
        'item_category_id',
        'quantity',
        'from_date',
        'to_date',
        'status',
        'inventory_items_id',
        'issued_at',
        'returned_at'
    ];

    protected $casts = [
        'from_date' => 'date',
        'to_date' => 'date',
        'issued_at' => 'datetime',
        'returned_at' => 'datetime',
        'quantity' => 'integer',
        'status' => 'integer',
    ];

    // Relationships
    public function requisition(): BelongsTo
    {
        return $this->belongsTo(RequisitionModel::class, 'requisition_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id');
    }

    public function issuedItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItems::class, 'inventory_items_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 0);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 1)
            ->where('to_date', '<', today());
    }
}