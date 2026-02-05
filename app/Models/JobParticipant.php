<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Auth;

class JobParticipant extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    public $incrementing = false;

    public $fillable = ['current_step'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($job) {
            do {
                $randomNumber = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
                $jobId = 'RP' . $randomNumber;
            } while (static::where('id', $jobId)->exists());

            $job->id = $jobId;
        });

        static::addGlobalScope('usewiseData', function (Builder $builder) {
            $user = Auth::user();
            // $roleNames = $user->getRoleNames();
            // if ($roleNames->contains('merchant')) {
            //     $builder->where('vendor_id', $user->id);
            // } else if ($roleNames->contains('Hub')) {
            //     $builder->where('branch_id', $user->id);
            // } else if ($roleNames->contains('driver') || $roleNames->contains('Rider')) {
            //     $builder->where('driver_id', $user->id);
            // }
        });

        static::deleting(function ($job) {
            if ($job->file !== null && file_exists(public_path($job->file))) {
                unlink(public_path($job->file));
            }
        });
    }
    public function notice()
    {
        return $this->belongsTo(CallForNotice::class, 'job_id', 'id');
    }
    public function topic()
    {
        return $this->belongsTo(CustomOption::class, 'topic_id', 'id');
    }
    public function participant()
    {
        return $this->belongsTo(User::class, 'participant_id', 'id');
    }
    public function current_status()
    {
        return $this->belongsTo(WorkflowSetup::class, 'current_step', 'id');
    }
    public function first_evaluator()
    {
        return $this->belongsTo(JobReviewer::class, 'evaluator_one', 'id');
    }
    public function secound_evaluator()
    {
        return $this->belongsTo(JobReviewer::class, 'evaluator_two', 'id');
    }
    public function markings()
    {
        return $this->hasMany(EvaluationMarking::class, 'application_id', 'id');
    }
    public function recomendations()
    {
        return $this->hasMany(CommitteRecomendation::class, 'application_id', 'id');
    }
    public function logs()
    {
        return $this->hasMany(ParticipantLog::class, 'participant_id', 'id');
    }

    public function application_report(){
        return $this->hasOne(JobParticipant::class, 'ancestor_id', 'id');
    }
}
