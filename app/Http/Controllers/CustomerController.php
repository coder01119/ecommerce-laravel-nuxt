<?php

namespace App\Http\Controllers;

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

    public function store(Request $request){
        $customer = new Customer;

        $customer->first_name = $request->first_name;
        $customer->last_name = $request->last_name;
        $customer->email = $request->email;
        $customer->address_1 = $request->address_1;
        $customer->address_2 = $request->address_2;
        $customer->city = $request->city;
        $customer->state = $request->state;
        $customer->phone = $request->phone;

        $customer->save();
        return response()->json([
            "message" => "Customer Added"
        ], 201);
    }

    public function update(Request $request, Customer $customer){
        $customer->first_name = $request->first_name;
        $customer->last_name = $request->last_name;
        $customer->email = $request->email;
        $customer->address_1 = $request->address_1;
        $customer->address_2 = $request->address_2;
        $customer->city = $request->city;
        $customer->state = $request->state;
        $customer->phone = $request->phone;

        $customer->save();
        return response()->json([
            "message" => "Customer Updated"
        ], 201);
    }

    public function destroy(Customer $customer){
        $customer->delete();

        return response()->json([
            "message" => "Customer Deleted"
        ], 201);
    }
}