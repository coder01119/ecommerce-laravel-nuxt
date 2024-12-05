<?php

namespace App\Http\Controllers;

use App\Traits\ImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GuideController extends Controller
{
    use ImageTrait;

    public function index(){
        $guides = $this->getAllFiles("guides");

        $results = [];

        foreach($guides as $guide){
            $results[] = [
                'name' => str_replace("guides/", "", $guide),
                'path' => $guide,
                'url' => asset(Storage::url("public/" . $guide)),
                'file' => base64_encode(Storage::get("public/" . $guide))
            ];
        }

        return response()->json($results, 200);
    }

    public function store(Request $request){
        Log::info("GuideController: " . $request->hasFile('file'));
        Log::info("GuideController: " . print_r($request->file('file')));
        $this->verifyAndUploadAs($request, 'file', "guides", $request->get("filename"));

        $guides = $this->getAllFiles("guides");

        $results = [];

        foreach($guides as $guide){
            $results[] = [
                'name' => str_replace("guides/", "", $guide),
                'url' => asset(Storage::url("public/" . $guide)),
                'path' => $guide,
                'file' => base64_encode(Storage::get("public/" . $guide))
            ];
        }

        return response()->json($results, 200);
    }

    public function destroy(Request $request){
        $filepath = $request->filepath;

        $this->deleteFile($filepath);

        $guides = $this->getAllFiles("guides");

        $results = [];

        foreach($guides as $guide){
            $results[] = [
                'name' => str_replace("guides/", "", $guide),
                'url' => asset(Storage::url("public/" . $guide)),
                'path' => $guide,
                'file' => base64_encode(Storage::get("public/" . $guide))
            ];
        }

        return response()->json($results, 200);
    }
}