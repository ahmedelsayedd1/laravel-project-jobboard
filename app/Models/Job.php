<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User; 
use App\Models\Application;
use App\Models\Category;

class Job extends Model
{
    use HasFactory;

    protected $fillable=['title', 'location','description','work_type','user_id',
    'requirements','keywords','benefits','salary-range','status','category_id'];

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function applications():HasMany {
        return $this->hasMany(Application::class);
    }
    public function category() {
        return $this->belongsTo(Category::class);
    }

}
