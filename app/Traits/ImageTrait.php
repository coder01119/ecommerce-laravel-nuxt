<?php 

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait ImageTrait{
    public function verifyAndUpload(Request $request, $filename){

        if($request->file($filename)){

            $path = $request->file($filename)->store("images/categories", 'public');

            return $path;
            
        }

        return null;
    }

    public function deleteFile($filepath, $disk = "public"){
        if(Storage::disk($disk)->exists($filepath)){
            Storage::disk($disk)->delete($filepath);
        }
    }
}