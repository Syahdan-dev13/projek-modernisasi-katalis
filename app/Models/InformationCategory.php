<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformationCategory extends Model
{
    protected $guarded = [];

    public function informations()
    {
        return $this->hasMany(Information::class);
    }
}
