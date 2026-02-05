<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobLine extends Model
{
    use HasFactory;

    protected $table = 'job_linescopy';

    protected $fillable = [
        'job_id',
        'year',
        'custom_option_id',
        'child_option_id',
        'custom_option_values',
        'serial_code'
    ];

    public function parent(){
        return $this->belongsTo(CustomOption::class, 'custom_option_id', 'id');
    }

    public function child(){
        return $this->belongsTo(CustomOption::class, 'child_option_id', 'id');
    }
}
