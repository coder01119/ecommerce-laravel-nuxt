<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequestModelRequest;
use App\Models\Request;
use App\Services\EmailService;

class RequestController extends Controller
{
    public function index(){
        $requests = Request::all();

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