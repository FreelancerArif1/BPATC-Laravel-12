<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class activityLog extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'requisition_id',
        'requisition_type',
        'item_ids',
        'category_ids',
        'user_id',
        'action_by',
        'created_by',
        'previous_status',
        'current_status',
        'previous_condition',
        'current_condition',
        'previous_product_holder',
        'current_product_holder',
        'workflow_setup_id',
        'total_qty',
        'total_price',
        'action_time',
        'description',
        'total_price',
        'supplier_id',
        'inventory_id',
    ];

    protected $casts = [

        'action_time' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }
    // Relationship to the user who performed the action
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship to workflow step
    public function workflowSetup(): BelongsTo
    {
        return $this->belongsTo(WorkflowSetup::class, 'workflow_setup_id');
    }

    // Optional: parent workflow if needed
    public function parentWorkflowSetup(): BelongsTo
    {
        return $this->belongsTo(WorkflowSetup::class, 'parent_workflow_setup_id');
    }

    // Relationship to requisition
    public function requisition(): BelongsTo
    {
        return $this->belongsTo(RequisitionModel::class, 'requisition_id');
    }

    public function actionBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'action_by');
    }

}
