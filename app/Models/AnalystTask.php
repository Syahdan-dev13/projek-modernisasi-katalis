<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalystTask extends Model
{
    protected $guarded = [];

    protected $casts = [
        'ready_test_at' => 'datetime',
        'finish_test_at' => 'datetime',
    ];

    public function testingRequest()
    {
        return $this->belongsTo(TestingRequest::class);
    }

    public function analyst()
    {
        return $this->belongsTo(User::class, 'analyst_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
