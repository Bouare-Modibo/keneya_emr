<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LabRequest;
use App\Models\LabResult;

class LabResultController extends Controller{
    
    public function store(Request $request){

        $request->validate([
            'myfile' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
            'lab_request_id' => 'required|exists:lab_requests,id',
        ]);
    
        $user_id = $request->user()->id;
        $labRequest = LabRequest::findOrFail($request->lab_request_id);
        //$path = $request->file('myfile')->store('uploads');
        $path = $request->file('myfile')->store('uploads', 'public');
    
        $labRequest->labResult()->updateOrCreate(
            ['lab_request_id' => $request->lab_request_id],
            [
                'patient_id' => $labRequest->patient_id,
                'user_id' => $user_id,
                'service_id' => $labRequest->service_id,
                'file_path' => $path
            ]
        );
    
        $labRequest->update(['upload_status' => 1]);
    
        return back()->with('success', 'Le fichier a été chargé avec succès.')->with('path', $path);
    }
    
    
    
}
