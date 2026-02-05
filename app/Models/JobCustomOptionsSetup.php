<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobCustomOptionsSetup extends Model
{
    use HasFactory;

    protected $table = 'job_custom_options_setup';
    protected static function boot()
    {
        parent::boot();
    }

    protected $fillable = [
        'year',
        'ancestor_custom_option_code',
        'custom_option_code',
        'custom_option_values',
    ];

    public function ancestorCustomOption()
    {
        return $this->belongsTo(CustomOption::class, 'ancestor_custom_option_code', 'id');
    }

    public function customOption()
    {
        return $this->belongsTo(CustomOption::class, 'custom_option_code', 'id');
    }

    
}
