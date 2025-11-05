<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserExercise extends Model
{
    protected $fillable = ['user_id','exercise_id','score','recording_path','submitted_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }
}
