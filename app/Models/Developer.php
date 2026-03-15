<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Developer extends Model
{
    protected $fillable = ['name', 'email', 'password', 'status', 'manager_id'];
    public function manager() {
      return $this->belongsTo(Manager::class); // developer → 1 manager
    }

    public function tasks() {
    return $this->hasMany(Task::class,'assigned_to'); // developer → bzf tasks
    }
    public function hours() {
        return $this->hasMany(HoursWorked::class);
    }

}
