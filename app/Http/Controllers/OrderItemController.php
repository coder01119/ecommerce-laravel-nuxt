<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderItemRequest;
use App\Http\Requests\UpdateOrderItemRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use DateTime;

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

        $order_item = null;
        if($order->items()->where("product_id", $request["product_id"])->exists()){
            $order_item = $order->items()->where("product_id", $request["product_id"])->first(); 

            $validated["quantity"] = $order_item->quantity + $validated['quantity'];
        }

        $product = Product::find($request["product_id"]);

        if(count($product->childrenProducts) == 0){
            $product_price = $product->price;
            if(count($product->prices)){
                $new_price = 0;
                foreach($product->prices as $price){
                    if($validated["quantity"] >= $price->min_count){
                        $new_price = $price->price;
                        continue;
                    }
                }
    
                if($new_price > 0) $product_price = $new_price;
            }

            $validated["price"] = $product_price;
    
            $order_item_final_price = $validated["quantity"] * $validated["price"];
            $order_item_total = $order_item_final_price;
    
            $date_start = new DateTime($order->date_start);
            $date_end = new DateTime($order->date_end);
    
            while($date_start < $date_end){
                if(!empty($product->extra_day_price) && ($product->extra_day_price > 0)){
                    $order_item_total += $product->extra_day_price;	
                }else{
                    $order_item_total += $order_item_final_price / 2;	
                }
    
                $date_start->modify("+1 day");
            }
    
            $validated['total'] = $order_item_total;
            $validated['tax_total'] = $validated['total'] * 0.21;
    
            if(!empty($validated['parent_id'])){
                $parent_order_item = OrderItem::find($validated['parent_id']);
    
                if(!empty($order_item)){
                    $parent_order_item->total += $order_item_total - $order_item->total;
                    $parent_order_item->price += $validated["price"] - $order_item->price;
                    $parent_order_item->tax_total += $validated['tax_total'] - $order_item->tax_total;
                }else{
                    $parent_order_item->total += $validated['total'];
                    $parent_order_item->price += $validated['price'];
                    $parent_order_item->tax_total += $validated['tax_total'];
                }
    
                $parent_order_item->save();
            }
    
            if(!empty($order_item)){
                $order->total += $order_item_total - $order_item->total;
                $order->save();
    
                $order_item->fill($validated)->save();
            }else{
                $order_item = new OrderItem($validated);
                $order->items()->save($order_item);
    
                $order->total += $order_item->total;
                $order->save();
            }
        }else{
            $validated['total'] = 0;
            $validated['tax_total'] = 0;
            $validated['price'] = 0;

            $order_item = new OrderItem($validated);
            $order->items()->save($order_item);
        }

        if($order->woocommerceOrder()->exists()){
            $woocommerce_order = $order->woocommerceOrder()->first();
            $woocommerce = resolve("woocommerce");

            $woocommerce_data = array(
                "items" => array($order_item->load("parent")),
            );    

            $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, $woocommerce_data, 'POST');
        }

        return response()->json($order->load("items"), 200);
    }

    public function update(UpdateOrderItemRequest $request, Order $order, OrderItem $order_item){
        if($request->get("product_id") != $order_item->product->id || $request->get("quantity") != $order_item->quantity){
            // Determine the new price
            if(!empty($request->get("product_id"))) $product = Product::find($request->get("product_id"));
            else $product = $order_item->product;

            $new_final_price = $request->get("quantity") * $order_item->price;
            $new_total = $new_final_price;

            $date_start = new DateTime($order->date_start);
            $date_end = new DateTime($order->date_end);

            while($date_start < $date_end){
                if(!empty($product->extra_day_price) && ($product->extra_day_price > 0)){
                    $new_total += $product->extra_day_price;	
                }else{
                    $new_total += $new_final_price / 2;	
                }

                $date_start->modify("+1 day");
            }

            $item_total_diff = $new_total - $order_item->total;
            $order->total += $item_total_diff;

            if(!empty($order_item->parent)){
                $parent_order_item = $order_item->parent;

                $parent_order_item->total += $item_total_diff;
                $parent_order_item->tax_total += $item_total_diff * 0.21;

                $parent_order_item->save();
            }

            $request->merge([
                "total" => $new_total,
                "tax_total" => $new_total * 0.21
            ]);
        }
        
        $order->save();

        $order_item->fill($request->all())->save();

        if($order->woocommerceOrder()->exists()){
            $woocommerce_order = $order->woocommerceOrder()->first();
            $woocommerce = resolve("woocommerce");

            $woocommerce_data = array(
                "items" => array($order_item)
            );    

            $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, $woocommerce_data, 'POST');
        }

        return response()->json($order->load(["items"]), 200); 
    }

    public function destroy(Order $order, OrderItem $order_item){
        $order->total -= $order_item->total;

        if($order->woocommerceOrder()->exists()){
            $woocommerce_order = $order->woocommerceOrder()->first();
            $woocommerce = resolve("woocommerce");

            $woocommerce_data = array(
                "items" => array($order_item),
                "items_action" => "delete"
            );    

            $woocommerce->sendRequest("huurbijdaniek-orders/" . $woocommerce_order->woocommerce_order_id, $woocommerce_data, 'POST');
        }

        $order_item->delete();
        $order->save();

        return response()->json($order->load(["items"]), 201);
    }
}