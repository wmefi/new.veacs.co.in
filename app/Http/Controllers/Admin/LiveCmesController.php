<?php

namespace App\Http\Controllers\Admin;

use App\Models\LiveCmes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LiveCmesRequest;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LiveCmesController extends Controller
{
    public function liveCmesList(Request $request)
    {
        try {
            if ($request->ajax()) {

                $liveCmesList = LiveCmes::query();

                return Datatables::of($liveCmesList)
                    ->addIndexColumn()
                    ->addColumn('action', function ($liveCmesList) {
                        $edit = '<a href="/admin/editLiveCmes/' . $liveCmesList->token . '"><button type="button" class="btn btn-sm btn-success">Edit</button></a>';
                        $delete = '<form method="POST" action="/admin/deleteLiveCmes/' . $liveCmesList->token . '" accept-charset="UTF-8" class="delete" style="display:inline">
                    ' . csrf_field() . '
                    <input name="_method" value="DELETE" type="hidden">
                    <button type="button" class="btn btn-danger btn-sm cme_delete_alert">Delete</button></form>';
                        return $edit . ' ' . $delete;
                    })
                    ->addColumn('cme_image', function ($row) {
                        $imagePath = $row->cme_image;
                        $imageUrl = asset('storage/cme_images/' . $imagePath);
                        $altText = $row->cme_category ?? 'CME Category';
                        return '<img src="' . $imageUrl . '" width="80" height="80" style="object-fit: cover; border-radius: 8px;" alt="' . htmlspecialchars($altText) . '">';
                    })
                    ->editColumn('visibility', function ($liveCmesList) {
                        return ucfirst($liveCmesList->visibility);
                    })
                    ->rawColumns(['action', 'cme_image'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            info("Error in liveCmesList(): " . $e->getMessage());
            Session::flash("error", "There was some error, please try again later.");
        }
        return view('admin.manage_livecmes.liveCmesList');
    }

    public function addLiveCmes()
    {
        return view('admin.manage_livecmes.addLiveCmes');
    }

    public function addUpdateLiveCmes(LiveCmesRequest $request, $token = false)
    {
        try {
            if ($request->isMethod('PUT')) {
                $updateliveCmes = LiveCmes::where('token', $token)->first();
                if ($updateliveCmes) {
                    $post = $request->all();
                    if ($request->hasFile('cme_image')) {
                        if ($updateliveCmes->cme_image) {
                            if (Storage::disk('public')->exists('cme_images/' . $updateliveCmes->cme_image))
                            {
                                Storage::disk('public')->delete('cme_images/' . $updateliveCmes->cme_image);
                            }
                        }
                        $file = $request->file('cme_image');
                        $originalName = $file->getClientOriginalName();
                        $fileName = uniqid() . '_' . str_replace(' ', '_', $originalName);
                        $file->storeAs('cme_images/', $fileName, 'public');
                        $post['cme_image'] = $fileName;
                    }

                    $updateliveCmes->update($post);
                    Session::flash("success", "Live CMEs details have been successfully updated.");
                } else {
                    Session::flash("error", "Live CMEs not found for update.");
                }
            } else {
                $post = $request->all();
                if ($request->hasFile('cme_image')) {
                    $file = $request->file('cme_image');
                    $originalName = $file->getClientOriginalName();
                    $fileName = uniqid() . '_' . str_replace(' ', '_', $originalName);
                    $file->storeAs('cme_images/', $fileName, 'public');
                    $post['cme_image'] = $fileName;
                }
                $post['token'] = strtoupper((string) Str::uuid());
                LiveCmes::create($post);
                Session::flash("success", "Live CMEs details have been successfully created.");
            }
        } catch (\Exception $e) {
            info("Error in addUpdateLiveCmes(): " . $e->getMessage());
            Session::flash("error", "There was some error, please try again later.");
        }
        return redirect()->route('liveCmesList');
    }

    public function editLiveCmes($token)
    {
        if ($token) {
            $liveCmesData = LiveCmes::where(['token' => $token])->first();
            if ($liveCmesData) {
                return view('admin.manage_livecmes.editLiveCmes', ['liveCmesData' => $liveCmesData]);
            } else {
                return redirect()->route('liveCmesList')->with(['error' => 'live Cmes Details not found, please try again later.']);
            }
        } else {
            Session::flash("error", "There was some error, please try again later.");
        }
    }

    public function deleteLiveCmes($token)
    {
        LiveCmes::where(['token' => $token])->first()->delete();
        Session::flash("success", "Live CMEs have been successfully deleted.");
        return redirect()->route('liveCmesList');
    }
}
