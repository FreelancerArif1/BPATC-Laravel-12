<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParticipantLog extends Model
{
    use HasFactory;

    protected $table = 'notice_log';

    public function workFlowSetup() {
        return $this->belongsTo(workFlowSetup::class, 'status', 'id');
    }
}
