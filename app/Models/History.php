<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $guarded = [];

    public function testingRequest()
    {
        return $this->belongsTo(TestingRequest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
