<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use App\Models\CrfWelcome;
use App\Models\Crf;

class WelcomeController extends Controller
{
    public function welcomeList(Request $request, $guid=false)
    {
        if ($request->ajax()) {

            $welcomeList = CrfWelcome::query();

            return Datatables::of($welcomeList)
                ->addIndexColumn()
                ->editColumn('crf_id', function($welcomeList){
                    return $welcomeList->getCrf->crf_name;
                })
                ->addColumn('action', function($welcomeList){

                    $edit = '<a href="/admin/welcomeList/' . $welcomeList->guid . '"><button type="button" class="btn btn-sm btn-info">Edit</button></a>';
                    $delete = '<form method="POST" action="/admin/deleteWelcome/' . $welcomeList->guid . '" accept-charset="UTF-8" class="delete" style="display:inline">
                    ' . csrf_field() . '
                    <input name="_method" value="DELETE" type="hidden">
                    <button type="button" class="btn btn-danger btn-sm welcome_delete_alert">Delete</button></form>';

                    return $edit.' '.$delete;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        if($guid)
        {
            $welcomeData = CrfWelcome::where(['guid' => $guid])->first();
            $crfData = Crf::select(['id', 'crf_name'])->get();

            return view('admin.manage_welcome.editWelcome')->with(['crfData' => $crfData, 'welcomeData' => $welcomeData]);
        }

        return view('admin.manage_welcome.welcomeList');
    }

    public function addWelcome()
    {
        $crfData = Crf::select(['id', 'crf_name'])->get();
        return view('admin.manage_welcome.addWelcome', compact('crfData'));
    }

    public function validator(array $data, Request $request) {

        if ($request->method() == "PUT") {
            $array['crf_id'] = 'required|unique:crf_welcomes,crf_id,'.$data['id'];
            $array['letter_content'] = 'required|string';
        }
        else{
            $array = [
                'crf_id' => 'required|unique:crf_welcomes',
                'letter_content' => 'required|string',
            ];
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'crf_id' => 'CRF Name',
            'letter_content' => 'Welcome Contents'
        );
        return $validator->setAttributeNames($attributeNames);
    }

    public function addUpdateWelcome(Request $request, $guid=false)
    {
        if ($request->method() == "PUT") {
            $updateWelcome = CrfWelcome::where(['guid' => $guid])->first();

            $post = $request->all();
            $post['id'] = $updateWelcome->id;
            $this->validator($post, $request)->validate();

            $updateWelcome->update($post);
            \Session::flash("success", "welcome details have been successfully updated.");
            return redirect()->route('welcomeList');
        }else{
            $post = $request->all();

            $this->validator($post, $request)->validate();

            $data = CrfWelcome::create($post);

            if ($data->id) {
                $data->guid = strtoupper((string) Str::uuid());
                $data->save();
                \Session::flash("success", "new welcome details have been successfully created.");
            }
        }
        return redirect()->route('welcomeList');
    }

    public function deleteWelcome($guid)
    {
        $a = CrfWelcome::where(['guid' => $guid])->first()->delete();
        \Session::flash("success", "Welcome have been successfully deleted.");
        return redirect()->route('welcomeList');
    }
}
