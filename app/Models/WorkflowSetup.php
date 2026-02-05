<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkflowSetup extends Model
{
    use HasFactory;

    protected $fillable = ['requisition_type', 'step_name', 'order', 'access_by_role'];
    protected $table = 'workflow_setup';

    // public function getAccessByRoleAttribute($value)
    // {
    //     if (empty($value))
    //         return [];
    //     return array_map('intval', explode(',', $value));
    // }
}