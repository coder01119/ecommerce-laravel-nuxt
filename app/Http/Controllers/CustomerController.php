<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('created_at', 'desc')->get();
        return response()->json($customers, 200);
    }

    public function show(Customer $customer)
    {
        return response()->json($customer, 200);
    }

    public function store(StoreCustomerRequest $request)
    {
        $validated = $request->validated();

        $validated['ip_address'] = $request->ip();

        $customer = Customer::firstOrCreate($validated);
        return response()->json($customer, 201);
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $customer->fill($request->all())->save();
        return response()->json($customer, 201);
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return response()->json([
            "message" => "Customer is deleted"
        ], 201);
    }
}