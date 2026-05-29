<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $guarded = ['id'];

    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }
}
