<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentMethodRequest;
use App\Http\Requests\UpdatePaymentMethodRequest;
use App\Models\PaymentMethod;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $payment_methods = PaymentMethod::all();

        return response()->json($payment_methods, 201);
    }

    public function show(PaymentMethod $payment_method)
    {
        return response()->json($payment_method, 201);
    }

    public function store(StorePaymentMethodRequest $request)
    {
        $validated = $request->validated();

        $payment_method = PaymentMethod::create($validated);

        return response()->json($payment_method, 201);
    }

    public function update(UpdatePaymentMethodRequest $request, PaymentMethod $payment_method)
    {
        $validated = $request->validated();

        $payment_method->fill($validated)->save();

        return response()->json($payment_method, 201);
    }

    public function destroy(PaymentMethod $payment_method)
    {
        $payment_method->delete();

        return response()->json(PaymentMethod::all(), 201);
    }
}
