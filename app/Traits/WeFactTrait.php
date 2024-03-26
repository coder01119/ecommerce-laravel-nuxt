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
            "DebtorCode" => $customer->id,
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
            "DebtorCode" => $order->billingCustomer->id,
            "Date" => date('Y-m-d'),
            "AmountPaid" => 0,
            "Discount" => 0,
            "Status" => 2,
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

        return $parameters;
    }
}
