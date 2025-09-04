<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class LiveCmes extends Model
{
    use HasFactory, LogsActivity, TapAdminActivityTrait;
    protected $table = 'live_cmes';
    protected $guard = 'admin';
    protected static $logName = 'Admin log';
    protected static $logOnlyDirty = true;
    protected $primaryKey = 'id';
    protected $fillable = [
        'token',
        'cme_category',
        'cme_image',
        'cme_description',
        'visibility',
    ];
}
