<?php

namespace App\Http\Controllers\Admin;

use App\Models\Photos;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PhotosRequest;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotosController extends Controller
{

    public function photoslist(Request $request)
    {
        try {
            if ($request->ajax()) {

                $photosList = Photos::query();

                return Datatables::of($photosList)
                    ->addIndexColumn()
                    ->addColumn('action', function ($photosList) {
                        $edit = '<a href="/admin/editPhotos/' . $photosList->token . '"><button type="button" class="btn btn-sm btn-success">Edit</button></a>';
                        $delete = '<form method="POST" action="/admin/deletePhotos/' . $photosList->token . '" accept-charset="UTF-8" class="delete" style="display:inline">
                    ' . csrf_field() . '
                    <input name="_method" value="DELETE" type="hidden">
                    <button type="button" class="btn btn-danger btn-sm photos_delete_alert">Delete</button></form>';

                        return $edit . ' ' . $delete;
                    })
                    ->addColumn('image', function ($row) {
                        $imagePath = $row->image;
                        $imageUrl = asset('storage/photos/' . $imagePath);
                        $altText = $row->photo_name ?? 'Photo';
                        return '<img src="' . $imageUrl . '" width="80" height="80" style="object-fit: cover; border-radius: 8px;" alt="' . htmlspecialchars($altText) . '">';
                    })
                    ->editColumn('visibility', function ($photosList) {
                        return ucfirst($photosList->visibility);
                    })
                    ->rawColumns(['action', 'image'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            info("Error in photoslist(): " . $e->getMessage());
            Session::flash("error", "There was some error, please try again later.");
        }
        return view('admin.manage_photes.photosList');
    }

    public function addPhotos()
    {
        return view('admin.manage_photes.addPhotos');
    }

    public function addUpdatePhotos(PhotosRequest $request, $token = false)
    {
        try {
            if ($request->isMethod('PUT')) {
                $updatePhoto = Photos::where('token', $token)->first();
                if ($updatePhoto) {
                    $post = $request->all();
                    if ($request->hasFile('image')) {
                        if ($updatePhoto->image) {
                            if (Storage::disk('public')->exists('photos/' . $updatePhoto->image)) {
                                Storage::disk('public')->delete('photos/' . $updatePhoto->image);
                            }
                        }
                        $file = $request->file('image');
                        $originalName = $file->getClientOriginalName();
                        $fileName = uniqid() . '_' . str_replace(' ', '_', $originalName);
                        $file->storeAs('photos/', $fileName, 'public');
                        $post['image'] = $fileName;
                    }
                    $post['photo_name'] = $post['photo_name'];
                    $updatePhoto->update($post);
                    Session::flash("success", "Photo details have been successfully updated.");
                } else {
                    Session::flash("error", "Photo not found for update.");
                }
            } else {
                $post = $request->all();
                for ($i = 1; $i <= 5; $i++) {
                    if ($request->hasFile('image_'.$i)) {
                        $file = $request->file('image_'.$i);
                        $originalName = $file->getClientOriginalName();
                        $fileName = uniqid() . '_' . str_replace(' ', '_', $originalName);
                        $file->storeAs('photos/', $fileName, 'public');
                        $post['token'] = strtoupper((string) Str::uuid());
                        $post['image'] = $fileName;
                        $post['photo_name'] = $post['photo_name_'.$i];
                        Photos::create($post);
                    }
                }
                Session::flash("success", "Photo details have been successfully created.");
            }
        } catch (\Exception $e) {
            info("Error in addUpdatePhotos(): " . $e->getMessage());
            Session::flash("error", "There was some error, please try again later.");
        }
        return redirect()->route('photosList');
    }

    public function editPhotos($token)
    {
        if ($token) {
            $photosData = Photos::where(['token' => $token])->first();
            if ($photosData) {
                return view('admin.manage_photes.editPhotos', ['photosData' => $photosData]);
            } else {
                return redirect()->route('photosList')->with(['error' => 'Photo Details not found, please try again later.']);
            }
        } else {
            Session::flash("error", "There was some error, please try again later.");
        }
    }

    public function deletePhotos($token)
    {
        Photos::where(['token' => $token])->first()->delete();
        Session::flash("success", "Photo have been successfully deleted.");
        return redirect()->route('photosList');
    }
}
