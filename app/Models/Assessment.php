<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;

    public function criterias() {
        return $this->hasMany(AssessmentCriteria::class, 'assessment_id');
    }
}
