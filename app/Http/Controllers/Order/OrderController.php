<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttachCouponOrderRequest;
use App\Http\Requests\CreateOrderRequest;
use App\Http\Requests\CreateShipmentRequest;
use App\Http\Requests\GetOrderVolumeByDateRequest;
use App\Http\Requests\SetOrderPaymentMethodRequest;
use App\Http\Requests\SetOrderShippingMethodRequest;
use App\Http\Requests\SetPickupPointRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Integrations\SjoeffIntegration;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Label;
use App\Models\Order;
use App\Models\OrderCoupon;
use App\Models\OrderStatus;
use App\Models\OrderStatusHistory;
use App\Models\PackageItem;
use App\Models\PaymentMethod;
use App\Models\ShippingMethod;
use App\Models\ShippingMethodPackingItem;
use App\Models\WoocommerceOrder;
use App\Services\EmailService;
use App\Traits\OrderTrait;
use App\Traits\WeFactTrait;
use App\Traits\ShippingCalculationTrait;
use Carbon\Carbon;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;
use Dompdf\Dompdf;
use Dompdf\Options;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    use ShippingCalculationTrait, OrderTrait, WeFactTrait;

    public function index(Request $request)
    {
        $orders = Order::where($request->except([
            'limit',
            'page',
            'product',
            'bundle',
            'payment_status',
            "bundle_products",
            "query_string",
            "date_start",
            "date_end",
            "start_date_offsets",
            "status_not_in",
            "status_in",
            "start_date_offsets_lte",
            "sort_by",
            "sort_by_value"
        ]));

        if ($request->exists('payment_status')) {
            $payment_status = $request->input('payment_status');
            $orders = $orders->whereHas("paymentMethod", function ($q) use ($payment_status) {
                $q->where('paid', '=', $payment_status);
            });
            if ($payment_status == 0) {
                // If the payment status is 0, exclude any orders with a status of cancelled. 10
                $orders = $orders->where('status_id', '!=', 10);
            }
        }

        if ($request->exists('bundle_products')) {
            $bundle_products = $request->input('bundle_products');

            if ($request->exists('product')) {
                $product = $request->input('product');
                $orders = $orders->whereHas('items', function ($q) use ($product) {
                    $q->where('product_id', $product);
                })->orWhereHas('bundles.bundle.products', function ($query) use ($bundle_products) {
                    $query->where('products.id', $bundle_products);
                });
            } else {
                $orders = $orders->whereHas('bundles.bundle.products', function ($query) use ($bundle_products) {
                    $query->where('products.id', $bundle_products);
                });
            }
        } else {
            // Filter by product id in order items
            if ($request->exists('product')) {
                $product = $request->input('product');
                $orders = $orders->whereHas('items', function ($q) use ($product) {
                    $q->where('product_id', $product);
                });
            }
        }

        // Filter by bundle id in order items
        if ($request->exists('bundle')) {
            $bundle = $request->input('bundle');
            $orders = $orders->whereHas('bundles', function ($q) use ($bundle) {
                $q->where('bundle_id', $bundle);
            });
        }

        // Filter by status not in
        if ($request->exists('status_not_in')) {
            $status_not_in = $request->input('status_not_in');
            $status_not_in = array_map('intval', explode(',', $status_not_in));
            $orders = $orders->whereNotIn('status_id', $status_not_in);
        }

        // Filter by status in
        if ($request->exists('status_in')) {
            $status_in = $request->input('status_in');
            $status_in = array_map('intval', explode(',', $status_in));
            $orders = $orders->whereIn('status_id', $status_in);
        }

        // For filtering start date with date offsets like 4,5
        if ($request->exists('start_date_offsets')) {
            $startOffsets = array_map('intval', explode(',', $request->input('start_date_offsets')));
            $startDateFilters = collect($startOffsets)->map(function ($offset) {
                return Carbon::now()->addDays($offset)->startOfDay();
            })->toArray();

            $orders = $orders->where(function ($query) use ($startDateFilters) {
                foreach ($startDateFilters as $startDate) {
                    $query->orWhere(function ($q) use ($startDate) {
                        $q->whereDate('date_start', '=', $startDate->toDateString());
                    });
                }
            });

            // Don't show order status is Onderweg
            $orders = $orders->where('status_id', '!=', 9);
        }

        if ($request->exists('start_date_offsets_lte')) {
            $startDate = Carbon::now()->addDays($request->input('start_date_offsets_lte'))->startOfDay();
            $orders = $orders->where('date_end', '<=', $startDate);
        }

        if ($request->exists("query_string")) {
            $query_string = $request->input("query_string");
            $orders = $orders->where(function ($q) use ($query_string) {
                $q->where(function ($q) use ($query_string) {
                    $q->where('order_number', 'like', "%$query_string%");
                })
                    ->orWhere('invoice_number', 'like', "%$query_string%")
                    ->orWhere('wefact_invoice_number', 'like', "%$query_string%")
                    ->orWhereHas('items.product', function ($q) use ($query_string) {
                        $q->where('name', 'like', "%$query_string%");
                    })
                    ->orWhereHas('bundles.bundle', function ($q) use ($query_string) {
                        $q->where('full_name', 'like', "%$query_string%");
                    })
                    ->orWhereHas('billingCustomer', function ($q) use ($query_string) {
                        $q->where('first_name', 'like', "%$query_string%")
                            ->orWhere('last_name', 'like', "%$query_string%")
                            ->orWhere('company', 'like', "%$query_string%");
                    })
                    ->orWhereHas('shippingCustomer', function ($q) use ($query_string) {
                        $q->where('first_name', 'like', "%$query_string%")
                            ->orWhere('last_name', 'like', "%$query_string%")
                            ->orWhere('company', 'like', "%$query_string%");
                    });
            });
        }

        if ($request->exists('date_start') && $request->exists('date_end')) {
            $date_start = Carbon::createFromFormat('D M d Y H:i:s e+', $request->input('date_start'))->startOfDay();
            $date_end = Carbon::createFromFormat('D M d Y H:i:s e+', $request->input('date_end'))->endOfDay();

            $orders = $orders->where(function ($q) use ($date_start, $date_end) {
                $q->where(function ($q) use ($date_start, $date_end) {
                    $q->where('date_start', '>=', $date_start)
                        ->where('date_end', '<=', $date_end);
                });
            });
        }

        if ($request->exists('sort_by')) {
            $sort_by = $request->input('sort_by');
            $sort_by_value = $request->input('sort_by_value') ?? 'desc';
            $orders = $orders->orderBy($sort_by, $sort_by_value);
        } else {
            $orders = $orders->orderBy('created_at', 'desc');
        }

        if ($request->exists("limit")) {
            $orders = $orders->paginate($request->get("limit"));
        } else {
            $orders = $orders->get();
        }

        return response()->json($orders, 201);
    }

    public function indexOrderCount(Request $request)
    {
        $orders = Order::where($request->except(['payment_status', "query_string"]));

        if ($request->exists('payment_status')) {
            $payment_status = $request->input('payment_status');
            $orders = $orders->whereHas("paymentMethod", function ($q) use ($payment_status) {
                $q->where('paid', '=', $payment_status);
            });
            if ($payment_status == 0) {
                // If the payment status is 0, exclude any orders with a status of cancelled. 10
                $orders = $orders->where('status_id', '!=', 10);
            }
        }

        if ($request->exists("query_string")) {
            $query_string = $request->input("query_string");
            $orders = $orders->where(function ($q) use ($query_string) {
                $q->where(function ($q) use ($query_string) {
                    $q->where('order_number', 'like', "%$query_string%")
                        ->orWhere('invoice_number', 'like', "%$query_string%");
                })
                    ->orWhereHas('items.product', function ($q) use ($query_string) {
                        $q->where('name', 'like', "%$query_string%");
                    })
                    ->orWhereHas('billingCustomer', function ($q) use ($query_string) {
                        $q->where('first_name', 'like', "%$query_string%")
                            ->orWhere('last_name', 'like', "%$query_string%");
                    })
                    ->orWhereHas('shippingCustomer', function ($q) use ($query_string) {
                        $q->where('first_name', 'like', "%$query_string%")
                            ->orWhere('last_name', 'like', "%$query_string%");
                    });
            });
        }

        $count = $orders->count();

        return response()->json($count, 201);
    }

    public function show(Order $order)
    {
        return response()->json($order->load(
            [
                "packageItems", 
                "labels", 
                "shipments",
                "notes"
            ]), 201);
    }

    public function store(StoreOrderRequest $request)
    {
        $validated = $request->validated();

        $validated['subtotal'] = 0.0;
        $validated['total'] = 0.0;

        if (!$request->exists("invoice_number") || empty($validated['invoice_number'])) {
            $validated['invoice_number'] = Order::withTrashed()->max("invoice_number") + 1;
        }

        if(Order::withTrashed()->count() > 0){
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
        }else{
            $max_order_number = 1;
        }

        $validated['order_number'] = "H" . ($max_order_number + 1);

        if (!$request->exists("origin") || empty($validated['origin'])) {
            $validated['origin'] = $_SERVER['REMOTE_HOST'] ?? gethostbyaddr($_SERVER["REMOTE_ADDR"]);
        }

        $order = Order::create($validated);

        $order->saveQuietly();

        OrderStatusHistory::create([
            "order_id" => $order->id,
            "status_id" => $validated['status_id']
        ]);

        if ($request->exists("woocommerce_order_id")) {
            $order->woocommerceOrder()->save(new WoocommerceOrder([
                "woocommerce_order_id" => $request->get("woocommerce_order_id")
            ]));
        }

        return response()->json($order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]), 201);
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $validated = $request->validated();

        if ($request->has("date_start") || $request->has("date_end")) {
            $order_items = $order->items;

            if (count($order_items)) {
                $current_date_start = new DateTime($order->date_start);
                $current_date_end = new DateTime($order->date_end);
                $current_interval = $current_date_start->diff($current_date_end);

                $new_date_start = new DateTime(($request->has("date_start") ? $request["date_start"] : $order->date_start));
                $new_date_end = new DateTime(($request->has("date_end") ? $request["date_end"] : $order->date_end));
                $new_interval = $new_date_start->diff($new_date_end);

                if ($new_interval->d - $current_interval->d != 0) {
                    foreach ($order_items as $order_item) {
                        if ($order_item->children()->count() == 0) {
                            $product = $order_item->product;
                            $product_price = $order_item->price;

                            $product_extra_day_price = (($product_price * $order_item->quantity) / 2);
                            if (!empty($product->extra_day_price) && ($product->extra_day_price > 0)) {
                                $product_extra_day_price = $product->extra_day_price;
                            }

                            $new_item_subtotal = ($product_price * $order_item->quantity) + $product_extra_day_price * $new_interval->d;
                            $new_item_total = $new_item_subtotal;

                            foreach ($order->coupons as $coupon) {
                                if ($coupon->is_percentage) {
                                    $new_item_total -= $new_item_subtotal * ($coupon->amount / 100);
                                }
                            }

                            if (!empty($order_item->parent)) {
                                $parent_order_item = $order_item->parent;

                                $parent_order_item->subtotal += $new_item_subtotal - $order_item->subtotal;
                                $parent_order_item->total += $new_item_total - $order_item->total;
                                $parent_order_item->tax_total += $parent_order_item->total - ($parent_order_item->total / 1.21);

                                $parent_order_item->saveQuietly();
                            }

                            $order->subtotal += $new_item_subtotal - $order_item->subtotal;
                            $order->total += $new_item_total - $order_item->total;
                            $order->save();

                            $order->items()->updateOrCreate([
                                "id" => $order_item->id
                            ], [
                                "subtotal" => $new_item_subtotal,
                                "total" => $new_item_total,
                                "tax_total" => $new_item_total - ($new_item_total / 1.21),
                            ]);
                        }
                    }
                }
            }
        }

        if ($request->has("status_id") && $order->status_id != $validated['status_id']) {
            OrderStatusHistory::create([
                "order_id" => $order->id,
                "status_id" => $validated['status_id']
            ]);
        }

        $order->fill($validated)->save();

        return response()->json($order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]), 201);
    }

    public function destroy(Order $order)
    {

        if ($order->trashed()) {
            $order->forceDelete();

            return response()->json([
                "message" => "Order is deleted"
            ], 201);
        }

        $order->delete();

        return response()->json([
            "message" => "Order has added to trash"
        ], 201);
    }

    public function restore(Order $order)
    {
        $order->restore();

        return response()->json([
            "message" => "Order is restored"
        ], 201);
    }

    public function publish(Order $order)
    {
        $order->is_published = true;
        $order->save();

        return response()->json($order, 201);
    }

    public function publishToSjoeff(Order $order)
    {
        $sjoeffIntegration = new SjoeffIntegration();
        $sjoeffIntegration->sendPackage($order);

        return response()->json([
            "message" => "Order is published to Sjoeff"
        ], 201);
    }

    public function attachCoupon(AttachCouponOrderRequest $request, Order $order)
    {
        $validated = $request->validated();

        $coupon = Coupon::find($validated['coupon_id']);

        $today = Carbon::today();
        $coupon_expired_at = Carbon::parse($coupon->expired_at);

        if (
            !OrderCoupon::where('order_id', $order->id)->where('coupon_id', $validated['coupon_id'])->exists()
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

                    foreach ($order->bundles as $bundle) {
                        $bundle->total -= $bundle->subtotal * ($coupon->amount / 100);

                        $order->total -= $bundle->subtotal * ($coupon->amount / 100);

                        $bundle->saveQuietly();
                    }
                } else {
                    $order->total -= $coupon->amount;
                }

                $order->saveQuietly();
            } else {
                return response()->json([
                    "message" => "The usage limit is exceeded"
                ], 201);
            }
        }

        return response()->json($order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod", 'coupons']), 201);
    }

    public function detachCoupon(Order $order, Coupon $coupon)
    {
        if (OrderCoupon::where('order_id', $order->id)->where('coupon_id', $coupon->id)->exists()) {
            if ($coupon->is_percentage) {
                foreach ($order->items as $item) {
                    if (count($item->children()->get()) != 0)
                        continue;

                    $item->total += $item->subtotal * ($coupon->amount / 100);

                    $order->total += $item->subtotal * ($coupon->amount / 100);

                    $item->saveQuietly();
                }

                foreach ($order->bundles as $bundle) {
                    $bundle->total += $bundle->subtotal * ($coupon->amount / 100);

                    $order->total += $bundle->subtotal * ($coupon->amount / 100);

                    $bundle->saveQuietly();
                }
            } else {
                $order->total += $coupon->amount;
            }

            $order->saveQuietly();

            $order->coupons()->detach($coupon);
        }

        return response()->json($order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod", 'coupons']), 201);
    }

    public function indexShippingMethod(Order $order)
    {
        return response()->json($order->shippingMethod, 201);
    }

    public function setShippingMethod(SetOrderShippingMethodRequest $request, Order $order)
    {
        $validated = $request->validated();

        PackageItem::whereHasMorph("packageable", [ShippingMethodPackingItem::class], function(Builder $query) use ($order) {
            $query->where("order_id", $order->id);
        })->delete();

        $shipping_method = ShippingMethod::find($validated['shipping_method_id']);
        $shipping_cost_str = $shipping_method->cost;

        if(!empty($shipping_method->service_code) && $shipping_method->service_code == "transmission"){
            $loading_date = new DateTime($order->date_start);
            $loading_date->modify("-" . $shipping_method->amount_days_before . " days");

            $pickup_date = new DateTime($order->date_end);
            $pickup_date->modify("+" . $shipping_method->amount_days_after . " days");

            $validated['data'] = json_encode([
                "loading_date" => $loading_date->format("Y-m-d"),
                "pickup_date" => $pickup_date->format("Y-m-d")
            ]);
        }

        $validated['total'] = $this->costCalculation($shipping_cost_str, $order->items, $order->shippingCustomer->full_address, $order->total);
        $validated["tax_total"] = ($validated['total'] / 1.21) * 0.21;

        $order->subtotal += $validated['total'] - ((!empty($order->shippingMethod)) ? $order->shippingMethod->total : 0);
        $order->total += $validated['total'] - ((!empty($order->shippingMethod)) ? $order->shippingMethod->total : 0);

        $order->shippingMethod()->updateOrCreate(
            [
                "order_id" => $order->id
            ],
            $validated
        );

        foreach($shipping_method->packingItems as $package_item){
            $packing_item = new PackageItem();
            $packing_item->order_id = $order->id;
            $packing_item->quantity = $package_item->count;
            $packing_item->name = $package_item->name;

            $package_item->packageItems()->save($packing_item);
        }

        $order->save();

        return response()->json($order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]), 201);
    }

    public function setPickupPoint(SetPickupPointRequest $request, Order $order)
    {
        $validated = $request->validated();
        $shipping_data = json_decode($order->shippingMethod->data, true);

        $shipping_data['sjoeff_pickup_point'] = json_decode($validated['pickup_point'], true);

        $order->shippingMethod()->update(
            [
                "data" => json_encode($shipping_data)
            ]
        );

        $order->save();

        return response()->json($order->load(
            [
                "packageItems", 
                "labels", 
                "shipments",
                "shippingMethod"
            ]), 201);
    }

    public function setShippingData(Request $request, Order $order)
    {
        $validated = $request->validate([
            'data' => 'array'
        ]);

        $order->shippingMethod()->update(
            [
                "data" => json_encode($validated['data'])
            ]
        );

        $order->save();

        return response()->json($order->load(
            [
                "packageItems", 
                "labels", 
                "shipments",
                "shippingMethod"
            ]), 201);
    }

    public function destroyShippingMethod(Order $order)
    {
        $shipping_method = $order->shippingMethod()->first();

        if (!$shipping_method) {
            return response()->json([
                "message" => "This order does not have a shipping method"
            ], 201);
        }
        $order->total -= $shipping_method->total;

        $shipping_method->delete();

        foreach($shipping_method->method->packing_items as $package_item){
            PackageItem::whereHasMorph("packageable", [ShippingMethodPackingItem::class], function(Builder $query) use ($package_item, $order) {
                $query->where("packageable_id", $package_item->id)->where("order_id", $order->id);
            })->delete();
        }

        $order->save();

        return response()->json($order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]), 201);
    }

    public function indexPaymentMethod(Order $order)
    {
        return response()->json($order->paymentMethod, 201);
    }

    public function setPaymentMethod(SetOrderPaymentMethodRequest $request, Order $order)
    {
        $validated = $request->validated();

        $payment_method = PaymentMethod::find($validated['payment_method_id']);
        $validated['cost'] = !empty($payment_method->cost) && $payment_method->cost > 0 ? $payment_method->cost : 0;

        $order->subtotal += $validated['cost'] - ((!empty($order->paymentMethod)) ? $order->paymentMethod->cost : 0);
        $order->total += $validated['cost'] - ((!empty($order->paymentMethod)) ? $order->paymentMethod->cost : 0);

        $order->paymentMethod()->updateOrCreate(
            [
                "order_id" => $order->id
            ],
            $validated
        );
        
        $order->save();

        return response()->json($order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]), 201);
    }

    public function destroyPaymentMethod(Order $order)
    {
        $payment_method = $order->paymentMethod()->first();

        if (!$payment_method) {
            return response()->json([
                "message" => "This order does not have a payment"
            ], 201);
        }

        $order->subtotal -= (!empty($payment_method)) ? $payment_method->cost : 0;
        $order->total -= (!empty($payment_method)) ? $payment_method->cost : 0;

        $payment_method->delete();

        $order->save();

        return response()->json($order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]), 201);
    }

    public function indexVolumeByDate(GetOrderVolumeByDateRequest $request)
    {
        $validated = $request->validated();

        $start = $validated['start'];
        $end = $validated['end'];

        $start_date = new DateTime($start);
        // $start_date->setTimezone(new DateTimeZone('UTC')); // Set timezone explicitly
        $end_date = new DateTime($end);
        // $end_date->setTimezone(new DateTimeZone('UTC')); // Set timezone explicitly

        $dates = [];
        $counts = [];
        $totals = [];

        $current_date = $start_date;
        while ($current_date <= $end_date) {
            $counts[] = Order::whereDate('created_at', $current_date->format('Y-m-d'))->count();
            $totals[] = Order::whereDate('created_at', $current_date->format('Y-m-d'))->sum('total');

            $dates[] = $current_date->format('Y-m-d');
            $current_date = new DateTime($current_date->format('Y-m-d') . ' +1 day');
            $current_date->setTimezone(new DateTimeZone('UTC')); // Set timezone explicitly

        }

        return response()->json([
            'dates' => $dates,
            'counts' => $counts,
            'totals' => $totals
        ], 200);
    }

    public function indexOrderStatusesWithCount(Request $request)
    {
        $orderStatuses = OrderStatus::all();
        $orders = Order::all();

        $statuses = $orderStatuses->map(function ($status) use ($orders) {
            $count = $orders->where('status_id', $status->id)->count();
            return array_merge($status->toArray(), ['count' => $count]);
        });

        $statuses = $statuses->filter(function ($status) {
            return $status['count'] > 0;
        });

        return response()->json(
            $statuses,
            200
        );
    }

    public function generateInvoicePDF(Order $order)
    {
        $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

        if (isset($order->shippingMethod->data)) {
            $order->shippingMethod->data = json_decode($order->shippingMethod->data);
        }

        // Load the HTML template
        $html = view('templates.invoice.invoice_template', compact('order'))->render();

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        // Create a new Dompdf instance
        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'portrait'); // Replace 'A4' with your desired paper size ('letter', 'legal', etc.)
        // Set the PDF content
        $dompdf->loadHtml($html);

        // (Optional) Set any additional configuration options for Dompdf

        // Render the PDF
        $dompdf->render();

        // Generate and return the PDF as a response
        return $dompdf->stream('invoice.pdf');
    }

    public function showWeFactInvoice(Order $order)
    {
        $invoice = $this->downloadInvoice($order);
        return response()->json($invoice, 201);
    }

    public function updateWeFactInvoice(Order $order)
    {
        $invoice = $this->syncInvoice($order);
        return response()->json($invoice, 201);
    }

    public function createOrder(CreateOrderRequest $request)
    {
        $validated = $request->validated();

        $order_data = $validated['order'];

        // CREATES BILLING AND SHIPPING CUSTOMERS
        $billing_customer = Customer::firstOrCreate($validated['billing_customer']);
        $shipping_customer = Customer::firstOrCreate($validated['shipping_customer']);

        // CREATES ORDER
        $order_data['billing_customer_id'] = $billing_customer->id;
        $order_data['shipping_customer_id'] = $shipping_customer->id;
        $order_data['subtotal'] = 0.0;
        $order_data['total'] = 0.0;

        $order_data['invoice_number'] = $this->getNextInvoiceNumber();
        $order_data['order_number'] = $this->getNextOrderNumber();

        if (empty($order_data['origin'])) {
            $order_data['origin'] = $_SERVER['REMOTE_HOST'] ?? gethostbyaddr($_SERVER["REMOTE_ADDR"]);
        }

        $order = Order::create($order_data);

        OrderStatusHistory::create([
            "order_id" => $order->id,
            "status_id" => $order_data['status_id']
        ]);

        if ($request->exists("woocommerce_order_id")) {
            $order->woocommerceOrder()->save(new WoocommerceOrder([
                "woocommerce_order_id" => $request->get("woocommerce_order_id")
            ]));
        }

        // ADD ORDER ITEMS
        $order_items = $validated['order_items'];

        foreach ($order_items as $order_item) {
            $parent_item = $this->addItemToOrder($order, $order_item['product_id'], $order_item['quantity']);

            if (isset($order_item['children']) && count($order_item['children']) > 0) {
                foreach ($order_item['children'] as $child) {
                    $this->addItemToOrder($order, $child['product_id'], $child['quantity'], $parent_item->id);
                }
            }
        }

        // ADD SHIPPING METHOD
        $shipping_method_data = $validated['shipping_method'];

        $this->addShippingToOrder($order, $shipping_method_data['shipping_method_id'], $shipping_method_data['data']);

        // ADD PAYMENT METHOD
        $payment_data = $validated['payment_method'];

        $this->addPaymentToOrder($order, $payment_data['payment_method_id'], $payment_data['transaction_id'], $payment_data['paid']);

        // ADD COUPONS
        if ($request->exists('coupons')) {
            $coupons = $validated['coupons'];

            foreach ($coupons as $coupon) {
                $this->attachCouponToOrder($order, $coupon);
            }
        }

        $order->is_published = true;
        $order->save();

        return response()->json($order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]), 201);
    }

    public function generatePackingSlipPDF(Order $order)
    {
        $order->load(["billingCustomer", "shippingCustomer", "status", "shippingMethod", "items", "paymentMethod"]);

        $packing_slip = $this->generatePackingSlipDomPDF($order); 

        return $packing_slip->stream('packing_slip.pdf');
    }

    public function sendOrderEmail(Order $order, $template)
    {
        Log::info("Sending order email" . $template . " " . json_encode($order));

        $emailService = new EmailService();
        $emailService->sendForceOrderEmail($order, $template);
    }
    
    public function missPackageItems(Order $order, Request $request){
        $validated = $request->validate([
            'items' => 'array',
            'items.*.quantity' => 'required',
            'items.*.name' => 'required'
        ]);

        $emailService = new EmailService();
        $emailService->sendMissingItemsEmail($order, $validated['items']);
    }

    public function importOrders(Request $request)
    {
        if ($request->hasFile("orders")) {
            $orders = $this->convertFileToArray($request);

            $woocommerce = resolve("woocommerce");

            foreach ($orders as $order_id => $order) {
                if ($order['items']->count() > 0) {
                    if (!Order::where("order_number", $order["number"])->exists()) {

                        try {
                            $billing_customer = Customer::firstOrCreate([
                                "email" => $order['billing_data']['email'],
                                "phone" => $order['billing_data']['phone'],
                                "first_name" => $order['billing_data']['first_name'],
                                "last_name" => $order['billing_data']['last_name'],
                                "address_1" => $order['billing_data']['address_1'],
                                "address_2" => $order['billing_data']['address_2'],
                                "city" => $order['billing_data']['city'],
                                "state" => $order['billing_data']['state'],
                                "zipcode" => $order['billing_data']['zipcode'],
                                "phone" => $order['billing_data']['phone'],
                                "company" => $order['billing_data']['company']
                            ]);

                            $shipping_customer = $billing_customer;
                            if (
                                $order['billing_data']['email'] != $order['shipping_data']['email']
                                && $order['billing_data']['phone'] != $order['shipping_data']['phone']
                            ) {
                                $shipping_customer = Customer::firstOrCreate([
                                    "email" => $order['shipping_data']['email'],
                                    "phone" => $order['shipping_data']['phone'],
                                    "first_name" => $order['shipping_data']['first_name'],
                                    "last_name" => $order['shipping_data']['last_name'],
                                    "address_1" => $order['shipping_data']['address_1'],
                                    "address_2" => $order['shipping_data']['address_2'],
                                    "city" => $order['shipping_data']['city'],
                                    "state" => $order['shipping_data']['state'],
                                    "zipcode" => $order['shipping_data']['zipcode'],
                                    "phone" => $order['shipping_data']['phone'],
                                    "company" => $order['shipping_data']['company']
                                ]);
                            }

                            $order_object = Order::create([
                                "billing_customer_id" => $billing_customer->id,
                                "shipping_customer_id" => $shipping_customer->id,
                                "date_start" => $order['date_start'],
                                "date_end" => $order['date_end'],
                                "status_id" => $order["status_id"],
                                "total" => 0,
                                "subtotal" => 0,
                                "invoice_number" => Order::withTrashed()->max("invoice_number") + 1,
                                "order_number" => $order["number"],
                                "created_at" => $order['created_at'],
                                "is_published" => 0,
                                "order_note" => $order['order_note'],
                                "ip_address" => $order['ip_address']
                            ]);

                            if (!empty($order_object)) {
                                OrderStatusHistory::create([
                                    "order_id" => $order_object->id,
                                    "status_id" => $order["status_id"]
                                ]);

                                $order_object->woocommerceOrder()->save(new WoocommerceOrder([
                                    "woocommerce_order_id" => $order_id
                                ]));

                                foreach ($order['items'] as $item) {
                                    $order_item = $this->addItemToOrder($order_object, $item['product_id'], $item['quantity']);

                                    if (count($item['components'])) {
                                        foreach ($item['components'] as $component_item) {
                                            $this->addItemToOrder($order_object, $component_item['product_id'], $component_item['quantity'], $order_item->id);
                                        }
                                    }
                                }

                                $this->addShippingToOrder($order_object, $order['shipping']['shipping_method_id'], $order['shipping']['data']);
                                $this->addPaymentToOrder($order_object, $order['payment']['payment_method_id'], $order['payment']['transaction_id'], $order['payment']['paid']);

                                $order_object->is_published = 1;
                                $order_object->save();

                                $woocommerce->sendRequest("orders/" . $order_id, array(
                                    "meta_data" => array(
                                        array(
                                            "key" => "huurbijdaniek_admin_order_id",
                                            "value" => $order_object->id
                                        )
                                    )
                                ), 'PUT');
                            }
                        } catch (Exception $e) {
                            continue;
                        }
                    } else {
                        $order_object = Order::where("order_number", $order["number"])->first();

                        $order_object->billingCustomer()->update([
                            "email" => $order['billing_data']['email'],
                            "phone" => $order['billing_data']['phone'],
                            "first_name" => $order['billing_data']['first_name'],
                            "last_name" => $order['billing_data']['last_name'],
                            "address_1" => $order['billing_data']['address_1'],
                            "address_2" => $order['billing_data']['address_2'],
                            "city" => $order['billing_data']['city'],
                            "state" => $order['billing_data']['state'],
                            "zipcode" => $order['billing_data']['zipcode'],
                            "phone" => $order['billing_data']['phone'],
                            "company" => $order['billing_data']['company']
                        ]);

                        if (
                            $order['billing_data']['email'] != $order['shipping_data']['email']
                            && $order['billing_data']['phone'] != $order['shipping_data']['phone']
                        ) {
                            $order_object->billingCustomer()->update([
                                "email" => $order['shipping_data']['email'],
                                "phone" => $order['shipping_data']['phone'],
                                "first_name" => $order['shipping_data']['first_name'],
                                "last_name" => $order['shipping_data']['last_name'],
                                "address_1" => $order['shipping_data']['address_1'],
                                "address_2" => $order['shipping_data']['address_2'],
                                "city" => $order['shipping_data']['city'],
                                "state" => $order['shipping_data']['state'],
                                "zipcode" => $order['shipping_data']['zipcode'],
                                "phone" => $order['shipping_data']['phone'],
                                "company" => $order['shipping_data']['company']
                            ]);
                        }

                        $order_object->fill([
                            "date_start" => $order['date_start'],
                            "date_end" => $order['date_end'],
                            "order_number" => $order["number"],
                            "order_note" => $order['order_note']
                        ]);

                        $order_object->saveQuietly();
                    }
                }
            }
        } else {
            return response()->json([
                "message" => "Don`t have any files"
            ], 503);
        }
    }

    public function syncInvoiceNumbers(Request $request)
    {
        if ($request->hasFile("orders")) {
            $orders = $this->convertFileToArray($request);

            foreach ($orders as $order_id => $order) {
                if (Order::where("order_number", $order["number"])->exists()) {
                    $order_obj = Order::where("order_number", $order["number"])->first();

                    if ($order_obj->invoice_number != $order['invoice_number']) {
                        if (Order::where("invoice_number", $order["invoice_number"])->exists()) {
                            $invoice_duplicate = Order::where("invoice_number", $order["invoice_number"])->first();

                            $invoice_duplicate->invoice_number = $order_obj->invoice_number;

                            $order_obj->invoice_number = 0;
                            $order_obj->saveQuietly();

                            $invoice_duplicate->saveQuietly();
                        }

                        $order_obj->invoice_number = $order['invoice_number'];
                        $order_obj->saveQuietly();
                    }
                }
            }
        } else {
            return response()->json([
                "message" => "Don`t have any files"
            ], 503);
        }
    }

    public function recalculateSubtotalOrders()
    {
        $orders = Order::all();

        foreach ($orders as $order) {
            $subtotal = 0;

            $date_start = new DateTime($order->date_start);
            $date_end = new DateTime($order->date_end);
            $days_interval = $date_start->diff($date_end);

            foreach ($order->items as $item) {
                if ($item->children()->count() == 0) {
                    if ($item->subtotal == 0) {
                        $item_subtotal = 0;
                        $product = $item->product;

                        $item_price = $item->quantity * $item->price;
                        $item_subtotal += $item_price;

                        if (!empty($product->extra_day_price) && ($product->extra_day_price > 0)) {
                            $item_subtotal += $days_interval->d * $product->extra_day_price;
                        } else {
                            $item_subtotal += $days_interval->d * ($item_price / 2);
                        }

                        $item->subtotal = $item_subtotal;
                        $item->saveQuietly();

                        $subtotal += $item_subtotal;

                        if (!empty($item->parent)) {
                            $parent_order_item = $item->parent;
                            $parent_order_item->subtotal += $item_subtotal;
                            $parent_order_item->saveQuietly();
                        }
                    } else {
                        $subtotal += $item->subtotal;
                    }
                }
            }


            if (!empty($order->shippingMethod)) {
                $subtotal += $order->shippingMethod->total;
            }

            $order->subtotal = $subtotal;
            $order->saveQuietly();
        }
    }

    public function recalculateTotalOrders()
    {
        $orders = Order::all();

        foreach ($orders as $order) {
            $total = 0;

            foreach ($order->items as $item) {
                if ($item->children()->count() == 0) {
                    $total += $item->total;
                }

                $item->tax_total = $item->subtotal - ($item->subtotal / 1.21);
                $item->saveQuietly();
            }

            if (!empty($order->shippingMethod)) {
                $total += $order->shippingMethod->total;
            }

            foreach ($order->coupons as $coupon) {
                if (!$coupon->is_percentage) {
                    $total -= $coupon->amount;
                }
            }

            $order->total = $total;
            $order->saveQuietly();
        }
    }

    public function printShipmentLabels(CreateShipmentRequest $request, Order $order)
    {
        $validated = $request->validated();

        try {
            if($order->shippingMethod->method->service_code == "transmission"){
                $shipment_service = resolve("transmission");
            }else{
                $shipment_service = resolve("boekuwzending");
            }

            $shipment = null;

            if($validated['is_return']){
                $shipment = $shipment_service->createReturnShipment($order, $validated['count_labels']);
            }else{
                $shipment = $shipment_service->createShipment($order, $validated['count_labels']);
            }

            if(!empty($shipment) && $order->shippingMethod->method->service_code != "transmission"){
                foreach ($shipment->getLabels() as $label) {
                    $lbl = Label::all()->where("waybill", $label->getWaybill())->first();

                    $lbl->status = Label::TYPE_PRINTED;
                    $lbl->statuses()->create([
                        'status_id' => Label::TYPE_PRINTED
                    ]);
                    $lbl->save();
                }
            }

            $status = OrderStatus::all()->where("slug", "onderweg")->first();

            if( $status && $order->shippingMethod->method->service_code != "transmission" ){
                OrderStatusHistory::create([
                    "order_id" => $order->id,
                    "status_id" =>  $status->id
                ]);
    
                $order->fill([
                    "status_id" => $status->id
                ])->save();
            }
           
        } catch (Exception $e) {
            Log::error("Error creating Boekuwzending Shipment: " . $e->getMessage());
        }

        if($order->shippingMethod->method->service_code == "transmission"){
            return base64_decode($shipment->labels->label_content);
        }

        return base64_decode($shipment->getLabelPdfData());
    }

    public function createPackageItems(Order $order)
    {
        if(count($order->items)){
            foreach($order->items as $item){
                $itemCount = $item->quantity;
                
                if($item->product->packing_name && $itemCount > 0){
                    $packing_item = new PackageItem();
                    $packing_item->order_id = $order->id;
                    $packing_item->quantity = $itemCount;
                    $packing_item->name = $item->product->packing_name;
    
                    $item->product->packageItems()->save($packing_item);
                }
    
                foreach ($item->product->reserveItems as $reserve){
                    if ($itemCount >= $reserve['start_threshold'] && ($reserve['end_threshold'] === null || $itemCount <= $reserve['end_threshold'])) {
                        $rule = str_replace('n', $itemCount, $reserve['rule']);
                        $reserveCount = eval("return $rule;");
    
                        $packing_item = new PackageItem();
                        $packing_item->order_id = $order->id;
                        $packing_item->quantity = $reserveCount;
                        $packing_item->name = $reserve['reserve_name'];
    
                        $reserve->packageItems()->save($packing_item);
                    }
                }

                if(!empty($item->attributesValues)){
                    foreach ($item->attributesValues as $attr){
                        $packing_item = new PackageItem();
                        $packing_item->order_id = $order->id;
                        $packing_item->quantity = 1;
                        $packing_item->name = $attr->attribute->name . ': ' . $attr->value;
    
                        $attr->packageItems()->save($packing_item);
                    }   
                }
            }
        }

        if(!empty($order->shippingMethod)){
            $shipping_method = $order->shippingMethod->method;

            foreach($shipping_method->packingItems as $package_item){
                $packing_item = new PackageItem();
                $packing_item->order_id = $order->id;
                $packing_item->quantity = $package_item->count;
                $packing_item->name = $package_item->name;
    
                $package_item->packageItems()->save($packing_item);
            }
        }

        return response()->json($order->packageItems()->get(), 201);
    }

    public function getPackageItems(Order $order)
    {
        return response()->json($order->packageItems()->get(), 201);
    }
}