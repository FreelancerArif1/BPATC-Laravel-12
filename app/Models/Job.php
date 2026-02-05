<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $table = "jobs";

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($job) {
            do {
                $randomNumber = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
                $jobId = 'RT' . $randomNumber;
            } while (static::where('id', $jobId)->exists());

            $job->id = $jobId;
        });

        static::deleting(function ($job) {
            if ($job->banner !== null && file_exists(public_path($job->banner))) {
                unlink(public_path($job->banner));
            }
            if ($job->file !== null && file_exists(public_path($job->file))) {
                unlink(public_path($job->file));
            }
        });
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'job_id', 'id');
    }

    public function joblines(){
        return $this->hasMany(JobLine::class, 'job_id', 'id');
    }
}
