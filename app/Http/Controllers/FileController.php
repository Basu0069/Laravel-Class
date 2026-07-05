<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FileController extends Controller
{
    // PHP ARTISAN STORAGE: link - write in terminal 

    public function upload(Request $request){
        // validation 
        $request->validate([
            'file'=>'required|file|mimes:jpg,png,pdf|max:2043'
        ]);

        // upload file 
        if($request->file('file')){
            $file = $request->file('file');

            // custom filename 
            $filename= time().'.'.$file->getClientOriginalExtension();

            // store file in public/uploads
            $path= $file->storeAs('uploads', $filename , 'public');

            return back()->with('sucess','File uploaded successfully')->with('file',$path);


            return back()->with('error','File upload failed');

    }
}
