<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequestModelRequest;
use App\Models\Request;
use App\Services\EmailService;
use Illuminate\Http\Request as HttpRequest;

class RequestController extends Controller
{
    public function index(HttpRequest $request){
        $requests = Request::where($request->except(['limit', 'page']));

        if ($request->exists("limit")) {
            $requests = $requests->paginate($request->get("limit"));
        } else {
            $requests = $requests->get();
        }

        return response()->json($requests, 201);
    }

    public function store(StoreRequestModelRequest $request){
        $validated = $request->validated();

        $emailService = new EmailService();
        $emailService->sendContactUsEmail($validated);

        $requestModel = Request::create($validated);

        return response()->json(['message' => 'Contact request sent successfully']);
    }
}