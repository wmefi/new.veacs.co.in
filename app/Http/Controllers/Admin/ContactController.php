<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ContactRequest;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Inquiry;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Session;

class ContactController extends Controller
{
    public function contactList(Request $request)
    {
        try {
            if ($request->ajax()) {

                $contactsList = Contact::query();
                return Datatables::of($contactsList)
                    ->addIndexColumn()
                    ->addColumn('action', function ($contactsList) {
                        $edit = '<a href="/admin/editContactUs/' . $contactsList->token . '"><button type="button" class="btn btn-sm btn-success">Edit</button></a>';

                        return $edit;
                    })
                    ->editColumn('status', function ($contactsList) {
                        return ucfirst($contactsList->status);
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            info("Error in contactList(): " . $e->getMessage());
            Session::flash("error", "There was some error, please try again later.");
        }
        return view('admin.contact_us.contactList');
    }

    public function addUpdateContactUs(ContactRequest $request, $token=false)
    {
        try {
            if ($request->method() == "PUT") {
                $updateContact = Contact::where(['token' => $token])->first();
                $post = $request->all();
                $post['id'] = $updateContact->id;
                $updateContact->update($post);
                Session::flash("success", "Contact details have been successfully updated.");
            }
        } catch (\Exception $e) {
            info("Error in addUpdateContactUs(): " . $e->getMessage());
            Session::flash("error", "There was some error, please try again later.");
        }
        return redirect()->route('contactList');
    }

    public function editContactUs($token)
    {
        if ($token) {
            $contactData = Contact::where(['token' => $token])->first();
            if ($contactData) {
                return view('admin.contact_us.editContact', ['contactData' => $contactData]);
            } else {
                return redirect()->route('contactList')->with(['error' => 'Photos Details not found, please try again later.']);
            }
        } else {
            Session::flash("error", "There was some error, please try again later.");
        }
    }

    public function inquiryList(Request $request)
    {
        try {
            if ($request->ajax()) {

                $inquiryList = Inquiry::query();
                return Datatables::of($inquiryList)
                    ->addIndexColumn()
                    ->make(true);
            }
        } catch (\Exception $e) {
            info("Error in inquiryList(): " . $e->getMessage());
            Session::flash("error", "There was some error, please try again later.");
        }
        return view('admin.contact_us.inquiryList');
    }
}
