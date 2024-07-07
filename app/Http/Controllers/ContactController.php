<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendContactRequest;
use App\Services\EmailService;

class ContactController extends Controller
{
    public function store(SendContactRequest $request)
    {
        $validated = $request->validated();

        $emailService = new EmailService();
        $emailService->sendContactUsEmail($validated);

        return response()->json(['message' => 'Contact request sent successfully']);
    }
}
