<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportCmesRequest;
use App\Models\LiveCmes;
use App\Models\ReportCmes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ReportsCmesController extends Controller
{
    public function reportCmesList(Request $request)
    {
        try {
            if ($request->ajax()) {
                $reportCmesList = ReportCmes::query();

                return Datatables::of($reportCmesList)
                    ->addIndexColumn()
                    ->addColumn('action', function ($reportCmesList) {
                        $edit = '<a href="/admin/editReportCmes/' . $reportCmesList->token . '"><button type="button" class="btn btn-sm btn-success">Edit</button></a>';
                        $delete = '<form method="POST" action="/admin/deleteReportCmes/' . $reportCmesList->token . '" accept-charset="UTF-8" class="delete" style="display:inline">
                    ' . csrf_field() . '
                    <input name="_method" value="DELETE" type="hidden">
                    <button type="button" class="btn btn-danger btn-sm cmesReport_delete_alert">Delete</button></form>';
                        return $edit . ' ' . $delete;
                    })
                    ->editColumn('cme_category', function ($reportCmesList) {
                        return $reportCmesList->getLiveCMEs->cme_category ?? '';
                    })
                    ->editColumn('status', function ($reportCmesList) {
                        return ucfirst($reportCmesList->status);
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            info('Error in reportCmesList(): ' . $e->getMessage());
            Session::flash('error', 'There was some error, please try again later.');
        }
        return view('admin.manage_cmesReports.reportsCmesList');
    }

    public function addReportCmes()
    {
        $liveCMEsData = LiveCmes::select('id', 'cme_category')->get();
        return view('admin.manage_cmesReports.addReportsCmes', ['liveCMEsData' => $liveCMEsData]);
    }

    public function addUpdateReportCmes(ReportCmesRequest $request, $token = false)
    {
        try {
            if ($request->isMethod('PUT')) {
                $updateliveCmes = ReportCmes::where('token', $token)->first();
                if ($updateliveCmes) {
                    $post = $request->all();
                    if ($request->hasFile('agenda_file')) {
                        if ($updateliveCmes->agenda_file) {
                            if (Storage::disk('public')->exists('agenda_files/' . $updateliveCmes->agenda_file)) {
                                Storage::disk('public')->delete('agenda_files/' . $updateliveCmes->agenda_file);
                            }
                        }
                        $file = $request->file('agenda_file');
                        $originalName = $file->getClientOriginalName();
                        $fileName = uniqid() . '_' . str_replace(' ', '_', $originalName);
                        $file->storeAs('agenda_files/', $fileName, 'public');
                        $post['agenda_file'] = $fileName;
                    }
                    if ($request->hasFile('report_file')) {
                        if ($updateliveCmes->report_file) {
                            if (Storage::disk('public')->exists('report_files/' . $updateliveCmes->report_file)) {
                                Storage::disk('public')->delete('report_files/' . $updateliveCmes->report_file);
                            }
                        }
                        $file = $request->file('report_file');
                        $originalName = $file->getClientOriginalName();
                        $fileName = uniqid() . '_' . str_replace(' ', '_', $originalName);
                        $file->storeAs('report_files/', $fileName, 'public');
                        $post['report_file'] = $fileName;
                    }

                    $updateliveCmes->update($post);
                    Session::flash('success', "Report CMEs details have been successfully updated.");
                } else {
                    Session::flash('error', "Report CMEs Report not found for update.");
                }
            } else {
                $post = $request->all();
                if ($request->hasFile('agenda_file')) {
                    $file = $request->file('agenda_file');
                    $originalName = $file->getClientOriginalName();
                    $fileName = uniqid() . '_' . str_replace(' ', '_', $originalName);
                    $file->storeAs('agenda_files/', $fileName, 'public');
                    $post['agenda_file'] = $fileName;
                }
                if ($request->hasFile('report_file')) {
                    $file = $request->file('report_file');
                    $originalName = $file->getClientOriginalName();
                    $fileName = uniqid() . '_' . str_replace(' ', '_', $originalName);
                    $file->storeAs('report_files/', $fileName, 'public');
                    $post['report_file'] = $fileName;
                }
                $post['token'] = strtoupper((string) Str::uuid());
                ReportCmes::create($post);
                Session::flash('success', "Report CMEs details have been successfully created.");
            }
        } catch (\Exception $e) {
            info('Error in addUpdateReportCmes(): ' . $e->getMessage());
            Session::flash('error', 'There was some error, please try again later.');
        }
        return redirect()->route('reportCmesList');
    }

    public function editReportCmes($token)
    {
        if ($token) {
            $liveCMEsData = LiveCmes::select('id', 'cme_category')->get();
            $reportCmesData = ReportCmes::where(['token' => $token])->first();
            $reportCmesData['agenda_exist'] = $reportCmesData['report_exist'] = false;
            if (Storage::disk('public')->exists('agenda_files/' . $reportCmesData->agenda_file)) {
                $reportCmesData['agenda_exist'] = true;
            }

            if (Storage::disk('public')->exists('report_files/' . $reportCmesData->report_file)) {
                $reportCmesData['report_exist'] = true;
            }

            if ($reportCmesData) {
                return view('admin.manage_cmesReports.editReportsCmes', compact('reportCmesData', 'liveCMEsData'));
            } else {
                return redirect()->route('reportCmesList')->with(['error' => 'Reports CMEs Details not found, please try again later.']);
            }
        } else {
            Session::flash('error', 'There was some error, please try again later.');
        }
    }

    public function deleteReportCmes($token)
    {
        ReportCmes::where(['token' => $token])->first()->delete();
        Session::flash('success', "Report CMEs have been successfully deleted.");
        return redirect()->route('reportCmesList');
    }

    public function openReportCmeFile($folder, $token)
    {
        try {
            if (auth('admin')->check()) {
                $reportCmesData = ReportCmes::where(['token' => $token])->first();
                if ($folder == 'agenda_files') {
                    $destinationPath = "$folder/" . $reportCmesData->agenda_file;
                }

                if ($folder == 'report_files') {
                    $destinationPath = "$folder/" . $reportCmesData->report_file;
                }

                if (file_exists(Storage::disk('public')->path($destinationPath))) {
                    return response()->file(Storage::disk('public')->path($destinationPath), [
                        'Pragma' => 'no-cache',
                        'Expires' => 'Fri, 01 Jan 1990 00:00:00 GMT',
                        'Cache-Control' => 'no-cache, must-revalidate, no-store, max-age=0, private'
                    ]);
                }
            } else {
                return redirect()->route('login');
            }
        } catch (\Exception $e) {
            info('Error in openReportCmeFile(): ' . $e->getMessage());
            Session::flash('error', 'There was some error, please try again later.');
        }
    }
}
