<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class ReportCmes extends Model
{
    use HasFactory, LogsActivity, TapAdminActivityTrait;
    protected $table = 'live_cmes_reports';
    protected $guard = 'admin';
    protected static $logName = 'Admin log';
    protected static $logOnlyDirty = true;
    protected $primaryKey = 'id';
    protected $fillable = [
        'token',
        'lcid',
        'cme_name',
        'cme_venue',
        'cme_date',
        'agenda_file',
        'report_file',
        'status'
    ];

    public function getLiveCMEs()
    {
        return $this->hasOne('App\Models\LiveCmes', 'id', 'lcid');
    }
}
