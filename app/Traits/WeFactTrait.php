<?php

namespace App\Traits;

use App\Integrations\WeFactIntegration;
use App\Models\Bundle;
use App\Models\Customer;
use App\Models\Order;
use App\Models\WefactInvoice;
use Illuminate\Support\Facades\Log;

trait WeFactTrait
{
    public function downloadInvoice(Order $order)
    {
        try {
            $wefactIntegration = new WeFactIntegration();
            $invoice = $wefactIntegration->downloadInvoice($order);

            if (!$invoice) {
                $debtor = $wefactIntegration->showDebtor($order->billingCustomer);
                if (!$debtor) {
                    $debtor = $wefactIntegration->addDebtor($order->billingCustomer);

                    if ($debtor) {
                        $order->billingCustomer->wefact_debtor_code = $debtor['DebtorCode'];
                        $order->billingCustomer->saveQuietly();
                    }
                }

                if (!$debtor) {
                    Log::error("WeFactTrait-DownloadInvoice Error: Debtor not found");
                    return null;
                }

                $invoice = $wefactIntegration->addInvoice($order);

                if ($invoice) {
                    $order->wefact_invoice_number = $invoice['InvoiceCode'];
                    $order->saveQuietly();

                    WefactInvoice::create([
                        "order_id" => $order->id,
                        "invoice_code" => $invoice['InvoiceCode'],
                        "identifier" => $invoice['Identifier'],
                        "status" => $invoice['Status'],
                    ]);

                    $invoice = $wefactIntegration->downloadInvoice($order);
                } else {
                    Log::error("WeFactTrait-DownloadInvoice Error: Invoice not found");
                    return null;
                }
            }

            Log::info("WeFactTrait-Invoice downloaded: " . json_encode($invoice['Filename']));

            return $invoice;
        } catch (\Throwable $th) {
            //throw $th;
            Log::error("WeFactTrait-DownloadInvoice Error: " . $th->getMessage());
            return false;
        }
    }

    public function syncInvoice(Order $order)
    {
        try {
            $wefactIntegration = new WeFactIntegration();

            $debtor = $wefactIntegration->showDebtor($order->billingCustomer);

            if (!$debtor) {
                $debtor = $wefactIntegration->addDebtor($order->billingCustomer);
                Log::info("WeFactTrait-Debtor added: " . json_encode($debtor));

                if ($debtor) {
                    $order->billingCustomer->wefact_debtor_code = $debtor['DebtorCode'];
                    $order->billingCustomer->saveQuietly();
                }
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

    public function markInvoiceAsUnpaid(Order $order)
    {
        try {
            $wefactIntegration = new WeFactIntegration();
            $invoice = $wefactIntegration->showInvoice($order);

            if ($invoice) {
                $invoice = $wefactIntegration->markInvoiceAsUnpaid($order);
                Log::info("WeFactTrait-Invoice marked as unpaid: " . json_encode($invoice));
            }

            return $invoice;
        } catch (\Throwable $th) {
            //throw $th;
            Log::error("WeFactTrait-MarkInvoiceAsUnpaid Error: " . $th->getMessage());
            return false;
        }
    }

    public function markInvoiceAsPaid(Order $order)
    {
        try {
            $wefactIntegration = new WeFactIntegration();
            $invoice = $wefactIntegration->showInvoice($order);

            if ($invoice) {
                $invoice = $wefactIntegration->markInvoiceAsPaid($order);
                Log::info("WeFactTrait-Invoice marked as paid: " . json_encode($invoice));
            }

            return $invoice;
        } catch (\Throwable $th) {
            //throw $th;
            Log::error("WeFactTrait-MarkInvoiceAsPaid Error: " . $th->getMessage());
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

        $first_name = $customer->first_name;
        if (strlen($first_name) > 25) {
            $first_name = substr($first_name, 0, 25);
        }

        $parameters = [
            "DebtorCode" => $customer->wefact_debtor_code ?? "",
            "CompanyName" => $customer->company,
            "Initials" => $first_name,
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
            "Status" => isset($order->paymentMethod->paid) && $order->paymentMethod->paid == 1 ? 4 : 2,
            "VatCalcMethod" => "incl",
            "Sent" => 1,
        ];

        if (isset($order->paymentMethod->paid) && $order->paymentMethod->paid == 1) {
            $parameters['PaymentMethod'] = "other";
            $parameters['TransactionID'] = $order->paymentMethod->transaction_id;
        }

        // Only child products
        foreach ($order->items as $item) {
            if ($item->parent_id || $item->bundle_id) {
                continue;
            }

            $output = '';
            $output .= $item->product->name;

            $subItems = $order->items
                ->where('parent_id', $item->id)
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
                "PriceExcl" => $item->subtotal / ($item->quantity * 1.21),
                "Number" => $item->quantity
            ];
        }

        // Only bundles
        $unique_bundles_ids = $order->items
            ->where('bundle_id', '>', 0)
            ->where('quantity', '>', 0)
            ->unique('bundle_id')
            ->pluck('bundle_id');

        foreach ($unique_bundles_ids as $bundle_id) {
            $bundle = Bundle::find($bundle_id);

            $output = '';
            $output .= $bundle->full_name;

            $item = $order->items
                ->where('bundle_id', $bundle_id)
                ->where('quantity', '>', 0)
                ->first();

            $bundle_item = $bundle->products
                ->where('id', $item->product_id)
                ->first();

            $quantity = $item->quantity / $bundle_item->pivot->quantity;

            $total_price = $order->items
                ->where('bundle_id', $bundle_id)
                ->where('quantity', '>', 0)
                ->sum('subtotal');

            $parameters['InvoiceLines'][] = [
                "Description" => $output,
                "PriceExcl" => $total_price / ($quantity * 1.21),
                "Number" => $quantity
            ];
        }



        if (isset($order->shippingMethod)) {
            $parameters['InvoiceLines'][] = [
                "Description" => $order->shippingMethod->method->name,
                "PriceExcl" => $order->shippingMethod->total / 1.21,
                "Number" => 1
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
                "PriceExcl" => - (($order->subtotal - $order->total) / 1.21),
                "Number" => 1
            ];
        }

        $parameters['InvoiceLines'][] = [
            "Description" => "Reserveringdatum: " . date('d-m-Y', strtotime($order->date_start)) . ($order->date_start !== $order->date_end ? ' ~ ' . date('d-m-Y', strtotime($order->date_end)) : ''),
        ];

        if (isset($order->order_note) && $order->order_note != '') {
            $parameters['InvoiceLines'][] = [
                "Description" => "Opmerking: " . $order->order_note,
            ];
        }



        return $parameters;
    }
}
