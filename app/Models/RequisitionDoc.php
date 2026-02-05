<?php

// app/Models/RequisitionDoc.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequisitionDoc extends Model
{
    protected $guarded = ['id'];

    public function requisition()
    {
        return $this->belongsTo(RequisitionModel::class, 'requisition_id');
    }
}