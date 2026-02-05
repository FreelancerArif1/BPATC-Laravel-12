<?php

namespace App\Models;

use App\Models\MaintenanceItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RequisitionModel extends Model
{
    use HasFactory;
    public $table = 'requisitions';

    public $fillable = [
        'user_id',
        'requisition_no',
        'item_category_id',
        'inventory_id',
        'item_id',
        'quantity',
        'item_id_2',
        'maintence_quantity',
        'return_date',
        'description',
        'requisition_type',
        'service_type',
        'document_upload',
        'document_query',
        'is_damaged',
        'is_approved',
        'status',
        'current_step',
        'total_steps',
        'current_step_name',
        'current_step_roles',
    ];
    public function maintenanceItems()
    {
        return $this->hasMany(MaintenanceItem::class, 'requisition_id'); // Assuming you have a `maintenance_items` table
    }
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id'); // Assuming 'item_id' is the foreign key
    }
    public function itemStock()
    {
        return $this->belongsTo(Inventory::class, 'inventory_id'); // Assuming 'item_id' is the foreign key
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // Assuming 'user_id' is the foreign key
    }
    public function itemStocks()
    {
        return $this->hasMany(Inventory::class, 'requisition_id', 'id');
    }
    public function itemCategory()
    {
        return $this->belongsTo(ItemCategory::class, 'item_category_id');
    }
    // Add this relationship
    public function items()
    {
        return $this->hasMany(RequisitionItem::class, 'requisition_id');
    }

    public function itemCategories()
    {
        return $this->belongsToMany(
            ItemCategory::class,
            'requisition_items',
            'requisition_id',
            'item_category_id'
        )->withPivot('quantity');
    }

    public function rentRequests()
    {
        return $this->hasMany(RequisitionRent::class, 'requisition_id');
    }

    public function approvedItems()
    {
        return $this->hasMany(EquipmentApproved::class, 'requisitions_id');
    }

    //printing job relation
    public function doc()
    {
        return $this->hasOne(RequisitionDoc::class, 'requisition_id');
    }

    public function returnItems()
    {
        return $this->hasMany(RequisitionReturn::class, 'requisition_id');
    }
    public function replacementItems()
    {
        return $this->hasMany(RequisitionReplacement::class, 'requisition_id');
    }


    public function hiring()
    {
        return $this->hasOne(RequisitionHirings::class, 'requisition_id');
    }
    public function getCurrentStepRolesAttribute($value)
    {
        if (empty($value))
            return [];
        return array_map('intval', explode(',', $value));
    }

    // In app/Models/RequisitionModel.php
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class, 'requisition_id')->orderBy('created_at', 'asc');
    }

}
