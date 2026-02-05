<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workflow extends Model
{
    use HasFactory;
    protected $fillable = ['prev_step', 'current_step', 'next_step'];

    protected $table = 'workflows';
    protected $primaryKey = 'id';
    public $incrementing = false;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($table) {
            do {
                $randomNumber = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
                $tableId = 'WF' . $randomNumber;
            } while (static::where('id', $tableId)->exists());

            $table->id = $tableId;
        });
    }

    public function assessments() {
        return $this->hasMany(Assessment::class, 'workflow_id');
    }
}
