<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderNote;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index(Order $order){
        return response()->json($order->notes()->get(), 200);
    }

    public function store(Request $request, Order $order){
        $order->notes()->create([
            'user_id' => $request->user()->id,
            'note' => $request->note
        ]);

        return response()->json("Added", 200);
    }

    public function destroy(OrderNote $order_note){
        $order_note->delete();

        return response()->json("Deleted", 200);
    }
}