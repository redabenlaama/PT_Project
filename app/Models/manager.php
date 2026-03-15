<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class manager extends Model
{
        protected $fillable = ['name', 'email', 'password', 'status'];
        public function developers() {
            return $this->hasMany(Developer::class); // 1 manager → many developers
        }
    }

