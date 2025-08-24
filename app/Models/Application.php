<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Job;

class Application extends Model
{
    use HasFactory;

    protected $fillable=['user_id','job_id','status','resume_path','resume_original_name'
    , 'cover-letter','candidate-name','candidate-phone','candidate-email'];

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function job() {
        return $this->belongsTo(Job::class);
    }
}
