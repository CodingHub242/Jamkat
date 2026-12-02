<?php

namespace App\Http\Controllers\api\v1;
//namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Theft;
use App\Models\Fault;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    //
    public function theftCase(Request $request)
    {
        
      //  dd($request);

        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // Store each image in the 'public/images' directory
                $path = $image->store('images', 'public');
                $imagePaths[] = $path;
            }
        }

        // Save the paths as a JSON array in the database
        Theft::create([
            'fulname'=>$request->name,
            'location'=>$request->location,
            'items'=>$request->items,
            'status'=>'Pending',
            'date_stolen'=>$request->tdate,
            'time_stolen'=>$request->ttime,
            'images' => json_encode($imagePaths),
        ]);

         return back()->with('success', 'Theft Successfully Reported!');

//          $images = Image::find(1); // Example: Fetch the first record

// foreach ($images->image_paths as $path) {
//     echo "<img src='" . asset('storage/' . $path) . "' alt='Image'>";
// }
    }

    public function FaultCase(Request $request)
    {
         $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // Store each image in the 'public/images' directory
                $path = $image->store('images', 'public');
                $imagePaths[] = $path;
            }
        }

        // Save the paths as a JSON array in the database
        Fault::create([
            'fulname'=>$request->name,
            'location'=>$request->location,
            'status'=>'Pending',
            'fault'=>$request->items,
            'images' => json_encode($imagePaths),
        ]);

        return "<script type='text/javascript'>
        alert('Fault Reported');
        window.history.back();
      </script>";

        // return back()->with('success', 'Fault Reported!');
    }
}
