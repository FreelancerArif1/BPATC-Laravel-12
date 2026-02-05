<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CallForNotice extends Model
{
    use HasFactory;
    protected $table = 'call_for_notice';

    public function authorized_info(){
        return $this->belongsTo(User::class, 'authorized_by', 'id');
    }

    public function evaluators(){
        return $this->hasMany(JobReviewer::class, 'job_id', 'id')->where('type', 'Evaluators');
    }
    public function committee(){
        return $this->hasMany(JobReviewer::class, 'job_id', 'id')->where('type', 'Research Committee');
    }

    public function applications(){
        return $this->hasMany(JobParticipant::class, 'job_id', 'id');
    }
}
