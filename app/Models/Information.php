<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Information extends Model
{
    protected $table = 'informations';

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(InformationCategory::class, 'information_category_id');
    }
}
