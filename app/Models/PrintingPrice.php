<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PrintingPrice extends Model
{
    protected $fillable = [
        'uuid',
        'page_size_a5_price',
        'page_size_a4_price',
        'page_size_a3_price',
        'page_size_letter_price',
        'black_and_white_price',
        'colored_price',
        'single_side_price',
        'double_side_price',
        'anchestor_id',
    ];
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = str_replace('-', '', (string) Str::uuid()); // 32 chars
            }
        });
    }
}
