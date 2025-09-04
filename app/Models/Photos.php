<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Photos extends Model
{
    use HasFactory, LogsActivity, TapAdminActivityTrait;
    protected $table = 'photos';
    protected $guard = 'admin';
    protected static $logName = 'Admin log';
    protected static $logOnlyDirty = true;
    protected $primaryKey = 'id';
    protected $fillable = [
        'token',
        'photo_name',
        'image',
        'visibility',
    ];
}
