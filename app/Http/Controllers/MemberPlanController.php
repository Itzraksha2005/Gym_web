<?php

namespace App\Http\Controllers;

use App\Models\member_plan;
use Illuminate\Http\Request;

class MemberPlanController extends Controller
{
    public function addform(){
        
        return view('admin.Plan.addplan');
       }
    
    
        
       public function addupdateplan(Request $request, $id)
       {
           if ($id != 0) {
               // ✅ UPDATE
               $validator = validator($request->all(), [
                   'plan_name' => 'nullable',
                   'plan_price' => 'nullable',
                   'plan_duration' => 'nullable',
                   'plan_description' => 'nullable',
            
               ]);
       
               if ($validator->fails()) {
                   return back()->withErrors($validator)->withInput();
               }
       
               $member_plan = member_plan::find($id);
       
               if (!$member_plan) {
                   return back()->with('error', 'Plan not found');
               }
       
           
       
               // ✅ Update Data
               $member_plan->update([
                   'plan_name' => $request->plan_name,
                   'plan_price' => $request->plan_price,
                   'plan_duration' => $request->plan_duration,
                   'plan_description' => $request->plan_description,
             
               ]);
       
               return redirect('admin/listplan')->with('success', 'Plan updated successfully');
       
           } else {
       
               // ✅ INSERT
               $validator = validator($request->all(), [
                   'plan_name' => 'required',      
                   'plan_price' => 'required',
                   'plan_duration' => 'required',
                   'plan_description' => 'required',
                 
               ]);
       
               if ($validator->fails()) {
                   return back()->withErrors($validator)->withInput();
               }
       
              
               member_plan::create([
                   'plan_name' => $request->plan_name,
                   'plan_price' => $request->plan_price,
                   'plan_duration' => $request->plan_duration,
                   'plan_description' => $request->plan_description,
               ]);
       
               return redirect('admin/dashboard')->with('success', 'Plan added successfully');
           }
       }
    
        public function listplan(Request $request){
    
            $member_plan=member_plan::paginate(5);
           
            return view('admin.Plan.listplan',compact('member_plan'));
        }
    
        public function delplan($id){
           $member_plan=member_plan::find($id); 
           $member_plan->delete();  
           return redirect('admin/listplan')->with('success','Plan deleted successfully');
        }
    
        public function plandetail($id){
          $member_plan_detail=member_plan::where('id',$id)->first();
          return view('admin.Plan.addplan',compact('member_plan_detail'));
        }
    
}
