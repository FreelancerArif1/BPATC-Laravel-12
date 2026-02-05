<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomOption extends Model
{
    use HasFactory;

    protected $table = 'custom_options';

    protected $fillable = [
        'code',
        'name',
        'value',
        'year',
        'alternate_name',
    ];

    public function parent()
    {
        return $this->belongsTo(CustomOption::class, 'ancestor_id', 'id');
    }

    public function children()
    {
        return $this->hasMany(CustomOption::class, 'ancestor_id', 'id');
    }

    public function resource(){
        return $this->hasMany(JobCustomOptionsSetup::class, 'custom_option_code', 'id');
    }
}
