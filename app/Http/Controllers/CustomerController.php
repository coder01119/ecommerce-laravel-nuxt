<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(){
        $customers = Customer::all();
        return response()->json($customers);
    }

    public function show(Customer $customer){

        return response()->json($customer);
    }

    public function store(StoreCustomerRequest $request){
        $validated = $request->validated();

        $customer = Customer::create($validated);

        return response()->json($customer, 201);
    }

    public function update(Request $request, Customer $customer){

        $validated = $request->validate([
            'email' => 'email|unique:customers,email',
            'phone' => 'unique:customers,phone',
        ]);

        $customer->update($validated);

        return response()->json($customer, 201);
    }

    public function destroy(Customer $customer){
        $customer->delete();

        return response()->json([
            "message" => "Customer Deleted"
        ], 201);
    }
}