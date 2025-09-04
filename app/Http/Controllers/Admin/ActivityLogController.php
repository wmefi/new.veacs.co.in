<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function activityLog(Request $request) {
        if ($request->ajax())
        {
            $from = date('Y-m-d 00:00:00', strtotime($request->get('start_date')));
            $to =   date('Y-m-d 23:59:59', strtotime($request->get('end_date')));
            $logList = ActivityLog::orderBy("id", "desc")->whereBetween('created_at', [$from, $to])->get();

            return Datatables::of($logList)
                ->addIndexColumn()
                ->editColumn('subject_type', function($log) {
                    return last(explode("\\", $log->subject_type));
                })
                ->editColumn('causer_id', function($log) {
                    return $log->getCauser->name ?? "";
                })
                ->editColumn('created_at', function($log) {
                    return date("Y-m-d H:i:s A", strtotime($log->created_at));
                })
                ->make(true);
        }
        return view('admin.activity_log.logList');
    }
}
