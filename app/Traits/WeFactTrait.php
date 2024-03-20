<?php

namespace App\Traits;

use App\Integrations\WeFactIntegration;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

trait WeFactTrait
{
    public function syncInvoice(Order $order)
    {
        try {
            $wefactIntegration = new WeFactIntegration();

            // Get a debtor data
            $debtor = $wefactIntegration->showDebtor($order->billingCustomer);

            if (!$debtor) {
                Log::info("OrderObserver-Debtor Not Found");
                $debtor = $wefactIntegration->addDebtor($order->billingCustomer);
                Log::info("OrderObserver-Debtor added: " . json_encode($debtor));
            }

            $invoice = $wefactIntegration->showInvoice($order);
            if ($invoice) {
                $invoice = $wefactIntegration->editInvoice($order);
                Log::info("OrderObserver-Invoice edited: " . json_encode($invoice));
            } else {
                $invoice = $wefactIntegration->addInvoice($order);
                Log::info("OrderObserver-Invoice added: " . json_encode($invoice));
            }
        } catch (\Throwable $th) {
            //throw $th;
            Log::error("OrderObserver-SyncInvoice Error: " . $th->getMessage());
        }
    }

    function getInvoiceParameters(Order $order)
    {
        $parameters = [
            "InvoiceCode" => $order->invoice_number,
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
