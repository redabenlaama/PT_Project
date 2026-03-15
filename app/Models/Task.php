<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
     protected $fillable = ['title', 'description', 'status', 'percentage'];
    public function project() {
    return $this->belongsTo(Project::class);
    }

    public function developer() {
    return $this->belongsTo(Developer::class,'assigned_to');
    }
      
    public function hours() {
        return $this->hasMany(HoursWorked::class);
    }
}
