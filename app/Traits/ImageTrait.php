<?php 

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait ImageTrait{
    public function verifyAndUpload(Request $request, $filename, $path){

        if($request->hasFile($filename)){

            $path = $request->file($filename)->store($path, 'public');

            return $path;
            
        }

        return null;
    }

    public function deleteFile($filepath, $disk = "public"){
        if(!empty($filepath) && Storage::disk($disk)->exists($filepath)){
            Storage::disk($disk)->delete($filepath);
        }
    }
}