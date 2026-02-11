<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Story extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected static $logName = 'story';

    protected static $logAttributes = ['admin_accepted', 'type'];

    public function setFileAttribute($value)
    {
        if($value){
            $name = $value->store('users/stories', 'public');
            $this->attributes['file'] = $name;
        }
    }

    public function getFileAttribute($value)
    {
        if($value){
            return asset('storage/' . $value);
        }
    }

    public function setCoverAttribute($value)
    {
        if ($value) {
            $name = $value->store('users/stories', 'public');
            $this->attributes['cover'] = $name;
        }
    }

    public function getCoverAttribute($value)
    {
        if ($value) {
            return asset('storage/' . $value);
        }
    }

    public function setFilterImageAttribute($value)
    {
        if($value){
            $name = $value->store('users/stories', 'public');
            $this->attributes['filter_image'] = $name;
        }
    }

    public function getFilterImageAttribute($value)
    {
        if($value){
            return asset('storage/' . $value);
        }
    }

    public function scopeAdminAccepted($query)
    {
        $query->where('admin_accepted', 1);
    }

    public function scopeAdminStories($query)
    {
        $query->where('type', 'admin');
    }

    public function scopeUserStories($query)
    {
        $query->where('type', 'user');
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withDefault(["name" => ""]);
    }
}
