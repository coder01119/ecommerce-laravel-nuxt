<?php

namespace App\Traits;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

trait ImageTrait
{
    public function verifyAndUpload(Request $request, $filename, $path)
    {
        if ($request->hasFile($filename)) {
            $path = $request->file($filename)->store($path, 'public');
            return $path;
        }

        return null;
    }

    public function verifyAndUploadAs(Request $request, $filename, $path, $name = "")
    {
        try{
        if ($request->hasFile($filename)) {
            $file = $request->file($filename);

            if(!empty($name)){
                Log::info("GUIDE Stroing: " . !empty($name) . " " . $name . "." . $file->getClientOriginalExtension());
                $path = $file->storeAs($path, $name . "." . $file->getClientOriginalExtension(), 'public');
            }else{
                Log::info("GUIDE Stroing: " . !empty($name) . " " . $file->getClientOriginalName());
                $path = $file->storeAs($path, $file->getClientOriginalName(), 'public');
            }
            
            return $path;
        }
        }catch (Exception $e){
            Log::error("GUIDE ERROR: " . $e->getMessage());
        }

        return null;
    }

    public function getAllFiles($directory, $disk = "public")
    {
        return Storage::disk($disk)->files($directory);
    }

    public function deleteFile($filepath, $disk = "public")
    {
        if (!empty($filepath) && Storage::disk($disk)->exists($filepath)) {
            Storage::disk($disk)->delete($filepath);
        }
    }
}