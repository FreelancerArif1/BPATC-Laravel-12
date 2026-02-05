<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// app/Models/RequisitionItem.php
class RequisitionItem extends Model
{
    protected $table = 'requisition_items';

    protected $fillable = ['requisition_id', 'item_category_id', 'quantity'];

    public function requisition()
    {
        return $this->belongsTo(RequisitionModel::class);
    }

    public function itemCategory()
    {
        return $this->belongsTo(ItemCategory::class);
    }

}
