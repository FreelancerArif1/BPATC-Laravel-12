<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobCustomOption extends Model
{
    use HasFactory;

    protected $table = "job_lines";

    protected $fillable = [
        'custtom_option_id',
        'custtom_option_code',
        'custtom_option_values'
    ];
}
