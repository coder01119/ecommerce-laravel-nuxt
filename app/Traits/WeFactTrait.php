<?php

namespace App\Traits;

use App\Integrations\WeFactIntegration;
use App\Models\Customer;
use App\Models\Order;
use App\Models\WefactInvoice;
use Illuminate\Support\Facades\Log;

trait WeFactTrait
{
    public function syncInvoice(Order $order)
    {
        try {
            $wefactIntegration = new WeFactIntegration();

            $debtor = $wefactIntegration->showDebtor($order->billingCustomer);

            if (!$debtor) {
                $debtor = $wefactIntegration->addDebtor($order->billingCustomer);
                Log::info("WeFactTrait-Debtor added: " . json_encode($debtor));
            }

            $invoice = $wefactIntegration->showInvoice($order);

            if ($invoice) {
                $invoice = $wefactIntegration->creditInvoice($order);
                $order->wefact_invoice_number = null;
                $order->saveQuietly();

                WefactInvoice::create([
                    "order_id" => $order->id,
                    "invoice_code" => $invoice['InvoiceCode'],
                    "identifier" => $invoice['Identifier'],
                    "status" => $invoice['Status'],
                ]);
                Log::info("WeFactTrait-Invoice credited: " . json_encode($invoice));
            }

            $invoice = $wefactIntegration->addInvoice($order);
            Log::info("WeFactTrait-Invoice added: " . json_encode($invoice));

            if ($invoice) {
                $order->wefact_invoice_number = $invoice['InvoiceCode'];
                $order->saveQuietly();

                WefactInvoice::create([
                    "order_id" => $order->id,
                    "invoice_code" => $invoice['InvoiceCode'],
                    "identifier" => $invoice['Identifier'],
                    "status" => $invoice['Status'],
                ]);
            }

            return $invoice;
        } catch (\Throwable $th) {
            //throw $th;
            Log::error("WeFactTrait-SyncInvoice Error: " . $th->getMessage());
            return false;
        }
    }

    public function syncDebtor(Customer $customer)
    {
        try {
            $wefactIntegration = new WeFactIntegration();
            $debtor = $wefactIntegration->showDebtor($customer);

            if ($debtor) {
                $debtor = $wefactIntegration->editDebtor($customer);
                Log::info("WeFactTrait-Debtor edited: " . json_encode($debtor));
            } else {
                $debtor = $wefactIntegration->addDebtor($customer);
                Log::info("WeFactTrait-Debtor added: " . json_encode($debtor));
                $customer->wefact_debtor_code = $debtor['DebtorCode'];
                $customer->saveQuietly();
            }

            return $debtor;
        } catch (\Throwable $th) {
            //throw $th;
            Log::error("WeFactTrait-SyncDebtor Error: " . $th->getMessage());
            return false;
        }
    }

    function getDebtorParameters(Customer $customer)
    {
        $parameters = [
            "DebtorCode" => $customer->wefact_debtor_code ?? "",
            "CompanyName" => $customer->company_name,
            "Initials" => $customer->first_name,
            "SurName" => $customer->last_name,
            "Address" => $customer->address_1 . ' ' . $customer->address_2,
            "ZipCode" => $customer->zipcode,
            "City" => $customer->city,
            "Country" => $customer->country,
            "EmailAddress" => $customer->email,
            "PhoneNumber" => $customer->phone,
        ];

        return $parameters;
    }

    function getInvoiceParameters(Order $order)
    {
        $parameters = [
            "InvoiceCode" => $order->wefact_invoice_number ?? "",
            "DebtorCode" => $order->billingCustomer->wefact_debtor_code,
            "Date" => date('Y-m-d'),
            "AmountPaid" => 0,
            "Discount" => 0,
            "Status" => $order->paymentMethod->paid == 1 ? 4 : 2,
            "TransactionID" => $order->paymentMethod->transaction_id,
            "VatCalcMethod" => "excl",
        ];

        foreach ($order->items as $item) {
            if ($item->parent_id) {
                continue;
            }

            $output = '';
            $output .= $item->product->name;

            $subItems = $order->items
                ->where('product.parent_id', $item->product->id)
                ->where('quantity', '>', 0);

            if ($subItems->count() > 0) {
                $output .= ' (';
                $ind = 0;
                foreach ($subItems as $key => $subItem) {
                    $output .=
                        $subItem->quantity .
                        ' ' .
                        ($subItem->product->short_name ?? $subItem->product->name);
                    if ($ind !== $subItems->count() - 1) {
                        $output .= ', ';
                    }
                    $ind++;
                }
                $output .= ')';
            }

            $parameters['InvoiceLines'][] = [
                "Description" => $output,
                "PriceExcl" => $item->total,
                "Amount" => 1
            ];
        }

        if (isset($order->shippingMethod)) {
            $parameters['InvoiceLines'][] = [
                "Description" => $order->shippingMethod->method->name,
                "PriceExcl" => $order->shippingMethod->total,
                "Amount" => 1
            ];
        }

        if (isset($order->coupons) && $order->coupons->count() > 0) {
            $coupon_description = "Kortingscode: '";
            foreach ($order->coupons as $coupon) {
                $coupon_description .= $coupon->code;

                if ($coupon !== $order->coupons->last()) {
                    $coupon_description .= ', ';
                }
            }
            $coupon_description .= "'";

            $parameters['InvoiceLines'][] = [
                "Description" => $coupon_description,
                "PriceExcl" => - ($order->subtotal - $order->total),
                "Amount" => 1
            ];
        }

        function calculateDiffDate($date, $diff)
        {
            $updatedDate = strtotime("$date $diff days");

            if ($diff != 0) {
                while (date('w', $updatedDate) == 0) {
                    if ($diff > 0) {
                        $updatedDate = strtotime('+1 day', $updatedDate);
                    } elseif ($diff < 0) {
                        $updatedDate = strtotime('-1 day', $updatedDate);
                    }
                }
            }

            return date('d F Y', $updatedDate);
        }

        $parameters['InvoiceLines'][] = [
            "Description" => "Reserveringdatum: " . calculateDiffDate($order->date_start, -$order->shippingMethod->method->amount_days_before),
        ];

        return $parameters;
    }
}
