<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\APIController;
use App\Http\Controllers\AttributeController;
use App\Http\Controllers\AttributeValueController;
use App\Http\Controllers\BundleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\IntegrationController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\Order\BundleController as OrderBundleController;
use App\Http\Controllers\Order\OrderController;
use App\Http\Controllers\Order\ItemController as OrderItemController;
use App\Http\Controllers\Order\NoteController as OrderNoteController;
use App\Http\Controllers\Order\StatusController as OrderStatusController;
use App\Http\Controllers\PackageItemController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PickupPointController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductPackingItemController;
use App\Http\Controllers\ProductPriceController;
use App\Http\Controllers\ProductReserveItemController;
use App\Http\Controllers\QuoteBundleController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\QuoteProductController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShippingMethodController;
use App\Http\Controllers\ShippingMethodPackingItemController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\UserController;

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

Route::post('/login', [APIController::class, 'login']);
Route::post('/login/token', [APIController::class, 'create_token']);
Route::post('/register', [APIController::class, 'register']);
Route::post('/forget-password', [APIController::class, 'forget_pass']);
Route::post('/reset-password', [APIController::class, 'reset_pass']);

Route::post('/create-quote', [QuoteController::class, 'createQuote']);

Route::webhooks('webhook/sjoeff', 'webhook/sjoeff');

Route::middleware('auth:sanctum')->group(function () {

    Route::middleware('admin-access')->group(function() {
        Route::apiResources([
            'users' => UserController::class
        ]);
    });

    Route::apiResources([
        "customers" => CustomerController::class,
        "categories" => CategoryController::class,
        "products" => ProductController::class,
        "attributes" => AttributeController::class,
        "order_statuses" => OrderStatusController::class,
        "orders" => OrderController::class,
        "shipping_methods" => ShippingMethodController::class,
        "payment_methods" => PaymentMethodController::class,
        "coupons" => CouponController::class,
        "bundles" => BundleController::class
    ]);

    Route::prefix("shipping_methods")->group(function () {
        Route::controller(ShippingMethodController::class)->group(function () {
            Route::get("post-nl/pickup-points", "getPickupPoints");
        });
    });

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

            Route::post("{product}/month_stock", "indexMonthStock");
            Route::post("{product}/check_availability", "checkProductAvailability");

            // Upsells
            Route::get("{product}/upsells", "getUpsellProducts");
            Route::post("{product}/upsells", "addUpsellProduct");
            Route::delete("{product}/upsells/{upsell}", "destroyUpsellProduct");

            // Children
            Route::get("{product}/children", "getChildrenProducts");
            Route::post("{product}/children", "addChildrenProduct");
            Route::delete("{product}/children/{children}", "destroyChildrenProduct");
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

    Route::prefix("bundles")->group(function () {
        Route::controller(BundleController::class)->group(function () {
            // Bundles
            Route::get("{bundle}/products", "getBundleProducts");
            Route::post("{bundle}/products", "addBundleProduct");
            Route::delete("{bundle}/products/{product}", "destroyBundleProduct");

            Route::get("{bundle}/upsells", "getUpsellProducts");
            Route::post("{bundle}/upsells", "addUpsellProduct");
            Route::delete("{bundle}/upsells/{upsell}", "destroyUpsellProduct");
        });
    });

    Route::prefix("coupons")->group(function () {
        Route::controller(CouponController::class)->group(function () {
            Route::get("{coupon:code}", "getCouponByCode");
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
            Route::get("{order}", "show")->withTrashed()->name("orders.show");
            Route::post("/", "store");
            Route::delete("{order}", "destroy")->withTrashed();
            Route::put("{order}", "update")->withTrashed();
            Route::post("{order}/restore", "restore")->withTrashed();

            Route::get("{order}/shipping", "indexShippingMethod");
            Route::post("{order}/shipping", "setShippingMethod");
            Route::post("{order}/shipping/data", "setShippingData");
            Route::put("{order}/pickup-point", "setPickupPoint");
            Route::delete("{order}/shipping", "destroyShippingMethod");
            Route::post("{order}/shipping/{shipping_method}/calculate", "calculateShippingCost");

            Route::get("{order}/payment", "indexPaymentMethod")->withTrashed();
            Route::post("{order}/payment", "setPaymentMethod")->withTrashed();
            Route::delete("{order}/payment", "destroyPaymentMethod")->withTrashed();

            Route::get("{order}/invoice", "generateInvoicePDF")->withTrashed();
            Route::get("{order}/wefact_invoice", "showWeFactInvoice")->withTrashed();
            Route::post("{order}/wefact_invoice", "updateWeFactInvoice")->withTrashed();
            Route::get("{order}/packingslip", "generatePackingSlipPDF")->withTrashed();

            Route::get("{order}/print-shipment", "printShipmentLabels");
            Route::post("{order}/create-package-items", "createPackageItems");
            Route::get("{order}/labels", "getLabels");
            Route::get("{order}/package-items", "getPackageItems");

            Route::post("statistics/volume/date", "indexVolumeByDate")->withTrashed();
            Route::post("order_statuses_with_count", "indexOrderStatusesWithCount")->withTrashed();
            Route::get("count/filter", "indexOrderCount")->withTrashed();

            Route::post("{order}/email/{template}/send", "sendOrderEmail");
            Route::post("{order}/miss-items", "missPackageItems");

            Route::post("import", "importOrders");

            Route::post("invoice_numbers_sync", "syncInvoiceNumbers");

            Route::post("{order}/coupons/attach", "attachCoupon");
            Route::post("{order}/coupons/detach/{coupon}", "detachCoupon");

            Route::post("/recalculate_subtotal", "recalculateSubtotalOrders");
            Route::post("/recalculate_total", "recalculateTotalOrders");

            Route::post("{order}/publish", "publish");
            Route::post("{order}/publish/sjoeff", "publishToSjoeff");

            Route::post("/create-order", "createOrder");
        });

        Route::controller(OrderItemController::class)->group(function () {
            Route::get("{order}/items", "index");
            Route::get("items/{order_item}", "show");
            Route::post("{order}/items", "store");
            Route::put("{order}/items/{order_item}", "update");
            Route::delete("{order}/items/{order_item}", "destroy");

            Route::post("items/{order_item}/attributes/attach", "attachAttributeValue");
            Route::post("items/{order_item}/attributes/{attribute_value}/detach", "detachAttributeValue");
        });

        Route::controller(OrderBundleController::class)->group(function () {
            Route::get("{order}/bundles", "index");
            Route::get("bundles/{order_bundle}", "show");
            Route::post("{order}/bundles", "store");
            Route::put("{order}/bundles/{order_bundle}", "update");
            Route::delete("{order}/bundles/{order_bundle}", "destroy");
        });

        Route::controller(OrderNoteController::class)->group(function (){
            Route::get("{order}/notes", "index");
            Route::post("{order}/notes", "store");
            Route::delete("notes/{order_note}", "destroy");
        });
    });

    Route::prefix("package-items")->group(function () {
        Route::controller(PackageItemController::class)->group(function () {
            Route::post("{packageItem}/scan", "scanPackageItem");
        });
    });

    Route::prefix("shipments")->group(function () {
        Route::controller(ShipmentController::class)->group(function () {
            Route::get("{shipment}/download-labels", "downloadLabels");
        });
    });

    Route::prefix("package-items")->group(function () {
        Route::controller(PackageItemController::class)->group(function () {
            Route::put("/{package_item}", "update");
        });
    });

    Route::prefix("contacts")->group(function () {
        Route::controller(ContactController::class)->group(function () {
            Route::post("/", "store");
        });
    });

    Route::prefix("requests")->group(function () {
        Route::controller(RequestController::class)->group(function () {
            Route::get("/", "index");
            Route::post("/", "store");
        });
    });

    Route::prefix("quotes")->group(function () {
        Route::controller(QuoteController::class)->group(function () {
            Route::get("/", "index");
            Route::post("/", "store");
            Route::get("/{quote}", "show")->middleware(['quote-token-verify']);
            Route::put("/{quote}", "update");
            Route::delete("/{quote}", "destroy");
            Route::post("{quote}/publish", "publish");
            Route::post("{quote}/send-email", "sendEmail");

            Route::post("{quote}/coupons/attach", "attachCoupon");
            Route::post("{quote}/coupons/detach/{coupon}", "detachCoupon");
        });

        Route::controller(QuoteProductController::class)->group(function () {
            Route::post("/{quote}/items/", "store");
            Route::put("/{quote}/items/{quote_product_item}", "update");
            Route::delete("/{quote}/items/{quote_product_item}", "destroy");
        });

        Route::controller(QuoteBundleController::class)->group(function () {
            Route::get("{quote}/bundles", "index");
            Route::get("bundles/{quote_bundle}", "show");
            Route::post("{quote}/bundles", "store");
            Route::put("{quote}/bundles/{quote_bundle}", "update");
            Route::delete("{quote}/bundles/{quote_bundle}", "destroy");
        });
    });

    Route::prefix("labels")->group(function () {
        Route::controller(LabelController::class)->group(function () {
            Route::post("/{label}/download", "download");
        });
    });

    Route::prefix("statistics")->group(function () {
        Route::controller(StatisticsController::class)->group(function () {
            Route::get("orders", "orders");
            Route::post("products/volume", "indexProductVolume");
            Route::get("products/popular", "indexPopularProducts");
        });
    });

    Route::prefix("pickup_points")->group(function () {
        Route::controller(PickupPointController::class)->group(function () {
            Route::get("/", "index");
        });
    });

    Route::prefix("shipping_methods")->group(function () {

        Route::controller(ShippingMethodController::class)->group(function () {
            Route::post('{shipping_method}/calculate', "calculateShippingCost");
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

    Route::prefix("guides")->group(function () {
        Route::controller(GuideController::class)->group(function () {
            Route::get("/", "index");
            Route::post("/", "store");
            Route::delete("/", "destroy");
        });
    });
});

Route::webhooks('webhook-label-update', 'webhook-label-update');