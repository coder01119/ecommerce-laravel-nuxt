<?php

namespace App\Http\Controllers;

use App\Http\Requests\BaseRequest;
use App\Http\Requests\StoreOrderItemRequest;
use App\Http\Requests\UpdateOrderItemRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class OrderItemController extends Controller
{
    public function index(Order $order){
        return response()->json($order->items, 201);
    }

    public function show(OrderItem $order_item){
        return response()->json($order_item->load(['product', 'parent', 'children']), 201);
    }

    public function store(StoreOrderItemRequest $request, Order $order){
        $validated = $request->validated();

        if($order->items()->where("product_id", $request->get("product_id"))->exists()){
            $order_item = $order->items()->where("product_id", $request->get("product_id"))->first(); 

            $request->merge([
                "quantity" => ($order_item->quantity + $validated['quantity'])
            ]);

            $request = new UpdateOrderItemRequest(
                    $request->query(), 
                    $request->all(), 
                    $request->attributes(), 
                    [], 
                    [], 
                    $request->server(), 
                    $request->content);

            return $this->update(
                $request,
                $order, 
                $order_item);
        }

        $product = Product::find($request->get("product_id"));

        $product_price = $product->price;
        if(count($product->prices)){
            $new_price = 0;
            foreach($product->prices as $price){
                if($request->get("quantity") >= $price->min_count){
                    $new_price = $price->price;
                    continue;
                }
            }

            if($new_price > 0) $product_price = $new_price;
        }

        if(empty($request->input("total"))){
            $order_item_total = $request->get("quantity") * $product_price;

            $validated['total'] = $order_item_total;
        }

        $validated['tax_total'] = $validated['total'] * 0.21;

        if(!empty($request->input('parent_id'))){
            $parent_order_item = OrderItem::find($request->input('parent_id'));

            $parent_order_item->total += $validated['total'];
            $parent_order_item->tax_total += $validated['tax_total'];

            $parent_order_item->save();
        }

        $order_item = new OrderItem($validated);

        $order->items()->save($order_item);

        $order->total += $order_item->total;
        $order->save();

        return response()->json($order->load("items"), 200);
    }

    public function update(UpdateOrderItemRequest $request, Order $order, OrderItem $order_item){
        if(empty($request->get("total")) && ($request->get("product_id") != $order_item->product->id || $request->get("quantity") != $order_item->quantity)){
            // Determine the new price
            if(!empty($request->get("product_id"))) $product = Product::find($request->get("product_id"));
            else $product = $order_item->product;

            $product_price = $product->price;
            if(count($product->prices)){
                $new_price = 0;
                foreach($product->prices as $price){
                    if($request->get("quantity") >= $price->min_count){
                        $new_price = $price->price;
                        continue;
                    }
                }

                if($new_price > 0) $product_price = $new_price;
            }

            // Calculating of new total
            $new_total = $request->get("quantity") * $product_price;
            $item_total_diff = $new_total - $order_item->total;
            $order->total += $item_total_diff;

            if(!empty($order_item->parent)){
                $parent_order_item = $order_item->parent;

                $parent_order_item->total += $new_total;
                $parent_order_item->tax_total += $new_total * 0.21;

                $parent_order_item->save();
            }

            $request->merge([
                "total" => $new_total,
                "tax_total" => $new_total * 0.21
            ]);
        }
        
        $order->save();

        $order_item->fill($request->all())->save();

        return response()->json($order->load(["items"]), 200); 
    }

    public function destroy(Order $order, OrderItem $order_item){
        $order->total -= $order_item->total;

        $order_item->delete();
        $order->save();

        return response()->json($order->load(["items"]), 201);
    }
}