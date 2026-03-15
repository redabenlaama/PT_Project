<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoursWorked extends Model {
    protected $fillable = ['task_id','developer_id','date','hours'];

    public function task() {
        return $this->belongsTo(Task::class);
    }

    public function developer() {
        return $this->belongsTo(Developer::class);
    }
}
