<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequisitionHirings extends Model
{
    protected $table = 'requisition_hirings';

    protected $guarded = [];

    protected $casts = [
        'laptop_required' => 'boolean',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
    ];

    public function requisition()
    {
        return $this->belongsTo(RequisitionModel::class);
    }
}
