<?php

namespace App\Traits;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderCoupon;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingMethod;
use DateTime;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;

trait OrderTrait
{
    public function convertFileToArray(Request  $request){
        if($request->hasFile("orders")){
            $orders = collect(array());

            $file = $request->file("orders");
            $fileContents = file($file->getPathname());

            foreach ($fileContents as $line){

                if(!empty($line)){
                    $data = str_getcsv($line);

                    if(!$orders->has($data[0])){
                        $orders->put($data[0], array(
                            "number" => $data[1],
                            "woocommerce_order_id" => $data[0],
                            "date_start" => $data[23],
                            "date_end" => $data[24],
                            "status_id" => $data[30],
                            "created_at" => $data[31],
                            "ip_address" => $data[36],
                            "order_note" => json_decode($data[22]),
                            "billing_data" => array(
                                'first_name' => $data[2],
                                'last_name' => $data[3], 
                                'email' => $data[4], 
                                'address_1' => $data[5], 
                                'address_2' => $data[6],
                                'city' => $data[7],
                                'state' => $data[8],
                                'zipcode' => $data[9],
                                'phone' => $data[10],
                                'company' => $data[11]
                            ),
                            "shipping_data" => array(
                                'first_name' => $data[12],
                                'last_name' => $data[13], 
                                'email' => $data[14], 
                                'address_1' => $data[15], 
                                'address_2' => $data[16],
                                'city' => $data[17],
                                'state' => $data[18],
                                'zipcode' => $data[19],
                                'phone' => $data[20],
                                'company' => $data[21]
                            ),
                            "payment" => array(
                                "payment_method_id" => $data[25],
                                "transaction_id" => $data[26],
                                "paid" => $data[27]
                            ),
                            "shipping" => array(
                                "shipping_method_id" => $data[28],
                                "data" => $data[29]
                            ),
                            "items" => collect(array(
                                
                            ))
                        ));
                    }

                    if(!empty($data[32]) && !$orders[$data[0]]["items"]->has($data[32])){
                        $item_data = array(
                            "product_id" => $data[34],
                            "quantity" => $data[35],
                            "components" => collect(array())
                        );

                        $orders[$data[0]]["items"]->put($data[32], $item_data);
                    }else if(!empty($data[33]) && $orders[$data[0]]["items"]->has($data[33])){
                        $item_data = array(
                            "product_id" => $data[34],
                            "quantity" => $data[35],
                        );

                        $orders[$data[0]]["items"][$data[33]]['components']->push($item_data);
                    }
                }
                
            }

            return $orders;
        }
    }

    public function addItemToOrder(Order $order, $product_id, $quantity, $parent = null){
        $order_item_data = array(
            "product_id" => intval($product_id),
            "quantity" => intval($quantity),
            "parent_id" => $parent
        );

        $order_item = null;
        if($order->items()->where("product_id", $product_id)->exists()){
            $order_item = $order->items()->where("product_id", $product_id)->first(); 

            $order_item_data["quantity"] = $order_item->quantity + $quantity;
        }

        $product = Product::find($product_id);

        if(count($product->childrenProducts) == 0){
            $product_price = $product->price;
            if(count($product->prices)){
                $new_price = 0;
                foreach($product->prices as $price){
                    if($order_item_data["quantity"] >= $price->min_count){
                        $new_price = $price->price;
                        continue;
                    }
                }
    
                if($new_price > 0) $product_price = $new_price;
            }

            $order_item_data["price"] = $product_price;
    
            $order_item_final_price = $order_item_data["quantity"] * $order_item_data["price"];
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
    
            $order_item_data['subtotal'] = $order_item_total;
            $order_item_data['total'] = $order_item_total;
            $order_item_data['tax_total'] = ( $order_item_data['total'] / 1.21) * 0.21;
    
            if(!empty($order_item_data['parent_id'])){
                $parent_order_item = OrderItem::find($order_item_data['parent_id']);
    
                if(!empty($order_item)){
                    $parent_order_item->total += $order_item_total - $order_item->total;
                    $parent_order_item->subtotal += $order_item_total - $order_item->total;
                    $parent_order_item->price += $order_item_data["price"] - $order_item->price;
                    $parent_order_item->tax_total += $order_item_data['tax_total'] - $order_item->tax_total;
                }else{
                    $parent_order_item->total += $order_item_data['total'];
                    $parent_order_item->subtotal += $order_item_data['total'];
                    $parent_order_item->price += $order_item_data['price'];
                    $parent_order_item->tax_total += $order_item_data['tax_total'];
                }
    
                $parent_order_item->saveQuietly();
            }
    
            if(!empty($order_item)){
                $order->total += $order_item_total - $order_item->total;
                $order->subtotal += $order_item_total - $order_item->total;
                $order->saveQuietly();
    
                $order_item->fill($order_item_data)->save();
            }else{
                $order_item = new OrderItem($order_item_data);
                $order->items()->save($order_item);
    
                $order->total += $order_item->total;
                $order->subtotal += $order_item->subtotal;
                $order->saveQuietly();
            }
        }else{
            $order_item_data['total'] = 0;
            $order_item_data['subtotal'] = 0;
            $order_item_data['tax_total'] = 0;
            $order_item_data['price'] = 0;

            $order_item = new OrderItem($order_item_data);
            $order->items()->save($order_item);
        }
        
        return $order_item;
    }

    public function addShippingToOrder(Order $order, $shipping_method_id, $data = null){
        $shipping_method = ShippingMethod::find($shipping_method_id);
        $shipping_cost_str = $shipping_method->cost;

        $total = $this->costCalculation($shipping_cost_str, $order->items, $order->shippingCustomer->full_address, $order->total);
        $tax_total = ($total / 1.21) * 0.21;

        $order->subtotal += $total - ((!empty($order->shippingMethod)) ? $order->shippingMethod->total : 0);
        $order->total += $total - ((!empty($order->shippingMethod)) ? $order->shippingMethod->total : 0);

        $order->shippingMethod()->updateOrCreate(
            [
                "order_id" => $order->id
            ],
            [
                "shipping_method_id" => $shipping_method_id,
                "data" => $data,
                "total" => $total,
                "tax_total" => $tax_total
            ]
        );

        $order->saveQuietly();
    }

    public function addPaymentToOrder(Order $order, $payment_method_id, $transaction_id, $paid){
        $order->paymentMethod()->updateOrCreate(
            [
                "order_id" => $order->id
            ],
            [
                "payment_method_id" => $payment_method_id,
                "transaction_id" => $transaction_id,
                "paid" => $paid
            ]
        );
    }

    public function attachCouponToOrder(Order $order, $coupon_id){
        $coupon = Coupon::find($coupon_id);

        $today = Carbon::today();
        $coupon_expired_at = Carbon::parse($coupon->expired_at);

        if (
            !OrderCoupon::where('order_id', $order->id)->where('coupon_id', $coupon_id)->exists()
            && (empty($coupon->expired_at) || $coupon_expired_at->gte($today))
        ) {
            if (empty($coupon->usage_limit) || $coupon->usage_limit > $coupon->orders()->count()) {
                $order->coupons()->attach($coupon);

                if ($coupon->is_percentage) {
                    foreach ($order->items as $item) {
                        if (count($item->children()->get()) == 0) {
                            $item->total -= $item->subtotal * ($coupon->amount / 100);

                            $order->total -= $item->subtotal * ($coupon->amount / 100);

                            $item->saveQuietly();

                            if (!empty($item->parent_id)) {
                                $parent = $item->parent()->first();

                                $parent->total -= $item->subtotal * ($coupon->amount / 100);

                                $parent->saveQuietly();
                            }
                        }
                    }
                } else {
                    $order->total -= $coupon->amount;
                }

                $order->saveQuietly();
            }
        }
    }

    public function recalculateOrderDiscounts(Order $order){
        $order->total = $order->subtotal;

        foreach($order->items as $item){
            $item->total = $item->subtotal;
            $item->saveQuietly();
        }

        foreach($order->coupons as $coupon){
            if ($coupon->is_percentage) {
                foreach ($order->items as $item) {
                    $item->total -= $item->subtotal * ($coupon->amount / 100);
                    $item->tax_total = $item->total - ($item->total / 1.21);

                    $order->total -= $item->subtotal * ($coupon->amount / 100);

                    $item->saveQuietly();
                }
            } else {
                $order->total -= $coupon->amount;
            }
        }

        $order->saveQuietly();
    }

    public function getNextOrderNumber(){
        $max_order_number = Order::withTrashed()->get()->sort(function ($a, $b) {
            preg_match("/([0-9]+)/", $a->order_number, $a_order_number);
            preg_match("/([0-9]+)/", $b->order_number, $b_order_number);

            $a_order_number = intval($a_order_number[0]);
            $b_order_number = intval($b_order_number[0]);

            if ($a_order_number == $b_order_number) {
                return 0;
            }
            return ($a_order_number < $b_order_number) ? -1 : 1;
        })->last()->order_number;

        preg_match("/([0-9]+)/", $max_order_number, $max_order_number);
        $max_order_number = intval($max_order_number[0]);

        return "H" . ($max_order_number + 1);
    }

    public function getNextInvoiceNumber(){
        return Order::withTrashed()->max("invoice_number") + 1;
    }

    public function generatePackingSlipDomPDF(Order $order){
        $html = view('templates.packing_slip.packing_slip_template', compact('order'))->render();

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'portrait'); 
        $dompdf->loadHtml($html);

        $dompdf->render();

        return $dompdf;
    }
}