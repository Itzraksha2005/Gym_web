<?php

namespace App\Http\Controllers;

use App\Models\trainer;
use Illuminate\Http\Request;

class TrainerController extends Controller
{
    
   public function addform(){
    // $trainer=trainer::all();
    return view('admin.Trainer.addtrainer');
   }


    
   public function addupdatetrainer(Request $request, $id)
   {
       if ($id != 0) {
           // ✅ UPDATE
           $validator = validator($request->all(), [
               'name' => 'nullable',
               'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
               'specialization' => 'nullable',
               'experience' => 'nullable',
               'bio' => 'nullable',
               'phone' => 'nullable',
           ]);
   
           if ($validator->fails()) {
               return back()->withErrors($validator)->withInput();
           }
   
           $trainer = trainer::find($id);
   
           if (!$trainer) {
               return back()->with('error', 'Trainer not found');
           }
   
           // ✅ Image Upload
           if ($request->hasFile('photo')) {
   
               // delete old image (optional but best practice)
               if ($trainer->photo && file_exists(public_path('uploads/trainer/' . $trainer->photo))) {
                   unlink(public_path('adminassets/uploads/trainer/' . $trainer->photo));
               }
   
               $file = $request->file('photo');
               $photo = time() . '_' . $file->getClientOriginalName();
               $file->move(public_path('adminassets/uploads/trainer'), $photo);
   
           } else {
               $photo = $trainer->photo;
           }
   
           // ✅ Update Data
           $trainer->update([
               'name' => $request->name,
               'phone' => $request->phone,
               'specialization' => $request->specialization,
               'experience' => $request->experience,
               'bio' => $request->bio,
               'photo' => $photo, // IMPORTANT
           ]);
   
           return redirect('admin/listtrainer')->with('success', 'Trainer updated successfully');
   
       } else {
   
           // ✅ INSERT
           $validator = validator($request->all(), [
               'name' => 'required',
               'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
               'specialization' => 'required',
               'experience' => 'required',
               'bio' => 'required',
               'phone' => 'required',
           ]);
   
           if ($validator->fails()) {
               return back()->withErrors($validator)->withInput();
           }
   
           $photo = null;
   
           if ($request->hasFile('photo')) {
               $file = $request->file('photo');
               $photo = time() . '_' . $file->getClientOriginalName();
               $file->move(public_path('adminassets/uploads/trainer'), $photo);
           }
   
           trainer::create([
               'name' => $request->name,
               'photo' => $photo,
               'specialization' => $request->specialization,
               'experience' => $request->experience,
               'bio' => $request->bio,
               'phone' => $request->phone,
           ]);
   
           return redirect('admin/dashboard')->with('success', 'Trainer added successfully');
       }
   }

    public function listtrainer(Request $request){

        $trainer=trainer::paginate(5);
       
        return view('admin.Trainer.listtrainer',compact('trainer'));
    }

    public function deltrainer($id){
       $trainer=trainer::find($id); 
       $trainer->delete();  
       return redirect('admin/listtrainer')->with('success','Trainer deleted successfully');
    }

    public function trainerdetail($id){
      $trainer=trainer::where('id',$id)->first();
      return view('admin.Trainer.addtrainer',compact('trainer'));
    }
}
