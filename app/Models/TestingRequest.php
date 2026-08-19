<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestingRequest extends Model
{
    protected $guarded = [];

    protected $casts = [
        'paid_at' => 'datetime',
        'estimation_dt' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function analystTasks()
    {
        return $this->hasMany(AnalystTask::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function histories()
    {
        return $this->hasMany(History::class);
    }
}
