<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Inquiry extends Model
{
    use HasFactory, LogsActivity, TapAdminActivityTrait;
    protected $table = 'inquiry';
    protected $guard = 'admin';
    protected static $logName = 'Admin log';
    protected static $logOnlyDirty = true;
    protected $primaryKey = 'id';
    protected $fillable = [
        'token',
        'inquiry_name',
        'inquiry_email',
        'inquiry_subject',
        'inquiry_contact_no',
        'inquiry_message',
    ];
}
