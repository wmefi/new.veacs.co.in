<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Contracts\Activity;
use Spatie\Activitylog\LogOptions;
 
class ActivityLog extends Model
{    
    protected $guard = 'admin';
    protected $table = "activity_log";
    protected $primaryKey = "id";
    
    public function getCauser() {
        return $this->hasOne('App\Models\Admin', 'id', 'causer_id');
    }
}
