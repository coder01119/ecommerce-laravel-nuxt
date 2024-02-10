<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\APIController;
use App\Http\Controllers\AttributeController;
use App\Http\Controllers\AttributeValueController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\IntegrationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\OrderStatusController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductPackingItemController;
use App\Http\Controllers\ProductPriceController;
use App\Http\Controllers\ProductReserveItemController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\ShippingMethodController;
use App\Http\Controllers\ShippingMethodPackingItemController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\WebhookController;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\WoocommerceCoupon;
use Automattic\WooCommerce\Client;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post("/test", function(){
    $coupon = Coupon::find(51);

    $woocommerce = resolve("woocommerce");

        if($woocommerce->getEnabled()){
            $coupon_data = [
                "code" => $coupon->code,
                "amount" => $coupon->amount,
                "discount_type" => $coupon->is_percentage ? "percent" : "fixed_cart",
                "date_experies" => $coupon->expired_at,
                "usage_limit" => $coupon->usage_limit,
                "meta_data" => [
                    [
                        "key" => "huurbijdaniek_admin_panel_coupon_id",
                        "value" => $coupon->id
                    ]
                ]
            ];

            try{
                $woocommerce_coupon = $woocommerce->sendRequest("coupons/", $coupon_data, "POST");

                if(!empty($woocommerce_coupon->id)){
                    $coupon->woocommerceCoupon()->save(new WoocommerceCoupon([
                        "woocommerce_coupon_id" => $woocommerce_coupon->id
                    ]));
                }
            }catch(Exception $e){
                return response()->json([
                    "message" => $e->getMessage()
                ], 501);
            }
            
        }
});

Route::post('/login', [APIController::class, 'login']);
Route::post('/login/token', [APIController::class, 'create_token']);
Route::post('/register', [APIController::class, 'register']);
Route::post('/forget-password', [APIController::class, 'forget_pass']);
Route::post('/reset-password', [APIController::class, 'reset_pass']);

Route::post('webhook/sjoeff', [WebhookController::class, 'handle_sjoeff_webhook']);

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResources([
        "customers" => CustomerController::class,
        "categories" => CategoryController::class,
        "products" => ProductController::class,
        "attributes" => AttributeController::class,
        "order_statuses" => OrderStatusController::class,
        "orders" => OrderController::class,
        "shipping_methods" => ShippingMethodController::class,
        "payment_methods" => PaymentMethodController::class,
        "coupons" => CouponController::class
    ]);

    Route::prefix("categories")->group(function () {
        Route::controller(CategoryController::class)->group(function () {
            Route::get("{category}/products", "showProducts");
        });
    });

    Route::prefix("products")->group(function () {
        Route::controller(ProductController::class)->group(function () {
            // Product Attributes
            Route::get("{product}/attributes_values", "indexAttributeValues");
            Route::post("{product}/attributes_values", "addAttributeValue");
            Route::delete("{product}/attributes_values/{attribute_value}", "removeAttributeValue");

            // Product Images
            Route::get("{product}/images", "indexImages");
            Route::post("{product}/images", "addImage");
            Route::delete("{product}/images/{product_image}", "removeImage");
            Route::put("{product}/images/{product_image}", "updateImage");
        });

        Route::controller(ProductPriceController::class)->group(function () {
            Route::get("{product}/prices", "index");
            Route::post("{product}/prices", "store");
            Route::put("{product}/prices/{product_price}", "update");
            Route::delete("{product}/prices/{product_price}", "destroy");
        });

        Route::controller(ProductPackingItemController::class)->group(function () {
            Route::get("{product}/packing_items", "index");
            Route::post('{product}/packing_items', "store");
            Route::get("{product}/packing_items/{packing_item}", "show");
            Route::put("{product}/packing_items/{packing_item}", "update");
            Route::delete("{product}/packing_items/{packing_item}", "destroy");
        });

        Route::controller(ProductReserveItemController::class)->group(function () {
            Route::get("{product}/reserve_items", "index");
            Route::post('{product}/reserve_items', "store");
            Route::get("{product}/reserve_items/{reserve_item}", "show");
            Route::put("{product}/reserve_items/{reserve_item}", "update");
            Route::delete("{product}/reserve_items/{reserve_item}", "destroy");
        });
    });

    Route::prefix("attributes")->group(function () {
        Route::controller(AttributeValueController::class)->group(function () {
            Route::get("{attribute}/values", "index");
            Route::post('{attribute}/values', "store");
            Route::get("{attribute}/values/{attribute_value}", "show");
            Route::put("{attribute}/values/{attribute_value}", "update");
            Route::delete("{attribute}/values/{attribute_value}", "destroy");
        });
    });

    Route::prefix("orders")->group(function () {
        Route::controller(OrderController::class)->group(function () {
            Route::get("/", "index")->withTrashed();
            Route::get("{order}", "show")->withTrashed();
            Route::post("/", "store");
            Route::delete("{order}", "destroy")->withTrashed();
            Route::put("{order}", "update")->withTrashed();
            Route::post("{order}/restore", "restore")->withTrashed();

            Route::get("{order}/shipping", "indexShippingMethod")->withTrashed();
            Route::post("{order}/shipping", "setShippingMethod")->withTrashed();
            Route::delete("{order}/shipping", "destroyShippingMethod")->withTrashed();

            Route::get("{order}/payment", "indexPaymentMethod")->withTrashed();
            Route::post("{order}/payment", "setPaymentMethod")->withTrashed();
            Route::delete("{order}/payment", "destroyPaymentMethod")->withTrashed();

            Route::get("{order}/invoice", "generateInvoicePDF")->withTrashed();
            Route::get("{order}/packingslip", "generatePackingSlipPDF")->withTrashed();

            Route::post("statistics/volume/date", "indexVolumeByDate")->withTrashed();
            Route::post("order_statuses_with_count", "indexOrderStatusesWithCount")->withTrashed();
            Route::get("count/filter", "indexOrderCount")->withTrashed();

            Route::post("{order}/send-email", "sendEmail");
            Route::post("{order}/email/missing_payment_invoice", "sendMissingPaymentInvoiceEmail")->withTrashed();
            Route::post("import", "importOrders");

            Route::post("invoice_numbers_sync", "syncInvoiceNumbers");

            Route::post("{order}/coupons/attach", "attachCoupon");
            Route::post("{order}/coupons/detach/{coupon}", "detachCoupon");
        });

        Route::controller(OrderItemController::class)->group(function () {
            Route::get("{order}/items", "index");
            Route::get("items/{order_item}", "show");
            Route::post("{order}/items", "store");
            Route::put("{order}/items/{order_item}", "update");
            Route::delete("{order}/items/{order_item}", "destroy");
        });
    });

    Route::prefix("statistics")->group(function () {
        Route::controller(StatisticsController::class)->group(function () {
            Route::get("orders", "orders");
            Route::get("products/popular", "indexPopularProducts");
        });
    });

    Route::prefix("shipping_methods")->group(function () {
        Route::controller(ShippingMethodController::class)->group(function () {
            Route::post("{shipping_method}/calculate", "calculateCost");
        });

        Route::controller(ShippingMethodPackingItemController::class)->group(function () {
            Route::get("{shipping_method}/packing_items", "index");
            Route::post('{shipping_method}/packing_items', "store");
            Route::get("{shipping_method}/packing_items/{packing_item}", "show");
            Route::put("{shipping_method}/packing_items/{packing_item}", "update");
            Route::delete("{shipping_method}/packing_items/{packing_item}", "destroy");
        });
    });

    Route::prefix("integrations")->group(function () {
        Route::controller(IntegrationController::class)->group(function () {
            Route::get("/", "index");
            Route::get("/{slug}", "show");
            Route::post("/{slug}", "setSettings");
        });
    });

    Route::prefix("emails")->group(function () {
        Route::controller(EmailController::class)->group(function () {
            Route::get("{email_slug}/template", "getTemplate");
        });
    });

    Route::prefix("quotes")->group(function () {
        Route::controller(QuoteController::class)->group(function () {
            Route::get("{quote}", "show");
            Route::post("/", "store");
        });
    });
});