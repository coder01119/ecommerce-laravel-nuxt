<?php 

namespace App\Traits;

use Illuminate\Http\Request;

trait ImageTrait{
    public function verifyAndUpload(Request $request, $filename, $newFilename){

        if($request->file($filename)){

            $path = $request->file($filename)->storeAs("images/categories", $newFilename . "." . $request->file($filename)->extension());

            return $path;
            
        }

        return null;
    }
}