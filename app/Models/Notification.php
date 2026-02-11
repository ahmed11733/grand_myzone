<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Notification extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected $dates = ['created_at'];

    protected static $logName = 'notification';

    protected static $logAttributes = ['text'];

    public function user()
    {
        return $this->belongsTo(User::class, 'action_by_id');
    }
    public function advertisement()
    {
        return $this->belongsTo(Advertisement::class, 'advertisement_id');
    }
}
