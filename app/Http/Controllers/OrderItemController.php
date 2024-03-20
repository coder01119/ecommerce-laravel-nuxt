<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachAttributeValueRequest;
use App\Http\Requests\StoreOrderItemRequest;
use App\Http\Requests\UpdateOrderItemRequest;
use App\Models\AttributeValue;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use DateTime;

class OrderItemController extends Controller
{
    public function index(Order $order)
    {
        return response()->json($order->items, 201, array(
            "Connection" => "close"
        ));
    }

    public function show(OrderItem $order_item)
    {
        return response()->json($order_item->load(['product', 'parent', 'children']), 201, array(
            "Connection" => "close"
        ));
    }

    public function store(StoreOrderItemRequest $request, Order $order)
    {
        $validated = $request->validated();

        $order_item = null;
        if ($order->items()->where("product_id", $request["product_id"])->exists()) {
            $order_item = $order->items()->where("product_id", $request["product_id"])->first();

            $validated["quantity"] = $order_item->quantity + $validated['quantity'];
            $validated['parent_id'] = $order_item->parent_id;

            if(empty($validated['parent_id'])){
                $order_item->fill($validated)->save();
                
                return response()->json($order->load("items"), 200, array(
                    "Connection" => "close"
                ));
            }
        }

        $product = Product::find($request["product_id"]);

        if (count($product->childrenProducts) == 0) {
            $product_price = $product->price;
            if (count($product->prices)) {
                $new_price = 0;
                foreach ($product->prices as $price) {
                    if ($validated["quantity"] >= $price->min_count) {
                        $new_price = $price->price;
                        continue;
                    }
                }

                if ($new_price > 0) $product_price = $new_price;
            }

            $validated["price"] = $product_price;

            $order_item_final_price = $validated["quantity"] * $validated["price"];
            $order_item_subtotal = $order_item_final_price;

            $date_start = new DateTime($order->date_start);
            $date_end = new DateTime($order->date_end);
            $days_interval = $date_start->diff($date_end);

            if (!empty($product->extra_day_price) && ($product->extra_day_price > 0)) {
                $order_item_subtotal += $days_interval->d * $product->extra_day_price;
            } else {
                $order_item_subtotal += $days_interval->d * ($order_item_final_price / 2);
            }

            $validated['subtotal'] = $order_item_subtotal;
            $order_item_total = $order_item_subtotal;

            foreach ($order->coupons as $coupon) {
                if ($coupon->is_percentage) {
                    $order_item_total -= $order_item_total * ($coupon->amount / 100);
                }
            }

            $validated['total'] = $order_item_total;
            $validated['tax_total'] = $order_item_total - ($order_item_total / 1.21);

            if (!empty($validated['parent_id'])) {
                $parent_order_item = OrderItem::find($validated['parent_id']);

                if (!empty($order_item)) {
                    $parent_order_item->subtotal += $order_item_subtotal - $order_item->subtotal;
                    $parent_order_item->total += $order_item_total - $order_item->total;
                    $parent_order_item->price += $validated["price"] - $order_item->price;
                    $parent_order_item->tax_total += $validated['tax_total'] - $order_item->tax_total;
                } else {
                    $parent_order_item->subtotal += $validated['subtotal'];
                    $parent_order_item->total += $validated['total'];
                    $parent_order_item->price += $validated['price'];
                    $parent_order_item->tax_total += $validated['tax_total'];
                }

                $parent_order_item->saveQuietly();
            }

            if (!empty($order_item)) {
                $order->subtotal += $order_item_subtotal - $order_item->subtotal;
                $order->total += $order_item_total - $order_item->total;

                $order_item->fill($validated)->save();
            } else {
                $order_item = new OrderItem($validated);
                $order->items()->save($order_item);

                $order->subtotal += $order_item->subtotal;
                $order->total += $order_item->total;
            }

            $order->saveQuietly();
        } else if(empty($order_item)){
            $validated['total'] = 0;
            $validated['subtotal'] = 0;
            $validated['tax_total'] = 0;
            $validated['price'] = 0;
    
            $order_item = new OrderItem($validated);
            $order->items()->save($order_item);
        }

        return response()->json($order->load("items"), 200, array(
            "Connection" => "close"
        ));
    }

    public function update(UpdateOrderItemRequest $request, Order $order, OrderItem $order_item)
    {
        if ($request->get("product_id") != $order_item->product->id || $request->get("quantity") != $order_item->quantity) {
            // Determine the new price
            if (!empty($request->get("product_id"))) $product = Product::find($request->get("product_id"));
            else $product = $order_item->product;

            $new_final_price = $request->get("quantity") * $order_item->price;
            $new_subtotal = $new_final_price;

            $date_start = new DateTime($order->date_start);
            $date_end = new DateTime($order->date_end);
            $days_interval = $date_start->diff($date_end);

            if (!empty($product->extra_day_price) && ($product->extra_day_price > 0)) {
                $new_subtotal += $days_interval->d * $product->extra_day_price;
            } else {
                $new_subtotal += $days_interval->d * ($new_final_price / 2);
            }

            $new_total = $new_subtotal;

            foreach ($order->coupons as $coupon) {
                if ($coupon->is_percentage) {
                    $new_total -= $new_total * ($coupon->amount / 100);
                }
            }

            $item_total_diff = $new_total - $order_item->total;
            $item_subtotal_diff = $new_subtotal - $order_item->subtotal;

            $order->subtotal += $item_subtotal_diff;
            $order->total += $item_total_diff;

            if (!empty($order_item->parent)) {
                $parent_order_item = $order_item->parent;

                $parent_order_item->subtotal += $item_subtotal_diff;
                $parent_order_item->total += $item_total_diff;
                $parent_order_item->tax_total += $parent_order_item->total - ($parent_order_item->total / 1.21);

                $parent_order_item->saveQuietly();
            }

            $request->merge([
                "total" => $new_total,
                "subtotal" => $new_subtotal,
                "tax_total" => $new_total - ($new_total / 1.21)
            ]);
        }

        $order->saveQuietly();

        $order_item->fill($request->all())->save();

        return response()->json($order->load(["items"]), 200, array(
            "Connection" => "close"
        ));
    }

    public function destroy(Order $order, OrderItem $order_item)
    {
        $order->subtotal -= $order_item->subtotal;
        $order->total -= $order_item->total;

        $order_item->delete();
        $order->save();

        return response()->json($order->load(["items"]), 201, array(
            "Connection" => "close"
        ));
    }

    public function attachAttributeValue(AttachAttributeValueRequest $request, OrderItem $order_item)
    {
        $validated = $request->validated();

        $attribute_value = AttributeValue::find($validated['attribute_value_id']);

        $order_item->attributesValues()->attach($attribute_value);

        $order_item->saveQuietly();

        return response()->json($order_item->order()->first(), 201);
    }

    public function detachAttributeValue(OrderItem $order_item, AttributeValue $attribute_value)
    {
        $order_item->attributesValues()->detach($attribute_value);

        $order_item->saveQuietly();

        return response()->json($order_item->order()->first(), 201);
    }
}