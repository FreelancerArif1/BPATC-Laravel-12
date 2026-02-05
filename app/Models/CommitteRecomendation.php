<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommitteRecomendation extends Model
{
    use HasFactory;
    protected $table = 'committee_recomendations';
    

    public function recommenders() {
        return $this->belongsTo(JobReviewer::class, 'committee_id', 'id');
    }
}
