<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\member_plan;
use App\Models\trainer;
use Illuminate\Http\Request;

class MemberController extends Controller
{


    public function index()
    {

        return view('member');
    }

    public function memberform(Request $request)
    {
        $plan = member_plan::all();
        $trainer = trainer::all();
        return view('admin.Member.addmember', compact('plan', 'trainer'));
    }

    public function addupdatememeber(Request $request, $id)
    {

        // if($id!==0 && $id!=='' && $id!==null){
        if ($id != 0) {
            $validator = validator($request->all(), [
                'name' => 'nullable',
                'email' => 'nullable|email',
                'phone' => 'nullable|digits:10',
                'plan' => 'nullable',
                'join_date' => 'nullable',
                'expiry_date' => 'nullable',
                'status' => 'nullable',
                'trainer' => 'nullable',

            ]);


            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }


            $member = Member::find($id);

            $member->update([
                'name' => $request->name ?? $member->name,
                'email' => $request->email ?? $member->email,
                'phone' => $request->phone ?? $member->phone,
                'plan' => $request->plan ?? $member->plan,
                'trainer_id' => $request->trainer ?? $member->trainer,
                'join_date' => $request->join_date ?? $member->join_date,
                'expiry_date' => $request->expiry_date ?? $member->expiry_date,
                'status' => $request->status ?? $member->status,
            ]);
            return redirect('admin/listmember')->with('success', 'Member updated successfully');

        } else {
            $validator = validator($request->all(), [
                'name' => 'required',
                'email' => 'required|email|unique:member',
                'phone' => 'required|digits:10',
                'plan' => 'required',
                'join_date' => 'required',
                'expiry_date' => 'required',
                'status' => 'required',
                'trainer' => 'required',


            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }
            Member::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'plan' => $request->plan,
                'trainer_id' => $request->trainer,
                'join_date' => $request->join_date,
                'expiry_date' => $request->expiry_date,
                'status' => $request->status,
                'role' => 'admin_added',

            ]);

            //  return view('admin.dashboard');
            return redirect('admin/dashboard')->with('success', 'Memebr added successfully');

        }

    }

    public function listmember(Request $request)
    {
        $member = Member::paginate(5);
        return view('admin.Member.viewmember', compact('member'));
    }

    public function delmember($id)
    {
        $member = Member::find($id);
        $member->delete();
        return redirect('admin/listmember')->with('success', 'Member deleted successfully');
    }

    public function memberdetail($id)
    {
        $plan = member_plan::all();
        $trainer = trainer::all();
        $member = Member::where('id', $id)->first();
        return view('admin.Member.addmember', compact('member', 'plan', 'trainer'));
    }
}
