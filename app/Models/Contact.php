<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Contact extends Model
{
    use HasFactory, LogsActivity, TapAdminActivityTrait;
    protected $table = 'contact_us';
    protected $guard = 'admin';
    protected static $logName = 'Admin log';
    protected static $logOnlyDirty = true;
    protected $primaryKey = 'id';
    protected $fillable = [
        'token',
        'email_id',
        'mobile_no',
        'google_map_link',
        'address',
    ];
}
