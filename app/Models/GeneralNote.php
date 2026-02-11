<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class GeneralNote extends Model
{
    protected $guarded = [];

    protected $dates = ['created_at'];

    protected function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('Y-m-d H:i');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
