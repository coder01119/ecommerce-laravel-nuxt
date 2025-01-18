<?php

namespace App\Integrations;

use App\Models\Customer;
use App\Models\Order;
use App\Traits\WeFactTrait;
use Illuminate\Support\Facades\Log;

class WeFactIntegration
{
    use WeFactTrait;

    private $url;
    private $apiKey;

    public function __construct()
    {
        $this->url = env('WEFACT_API_URL');
        $this->apiKey = env('WEFACT_API_KEY');
    }

    public function sendRequest($controller, $action, $params)
    {

        if (is_array($params)) {
            $params['api_key']         = $this->apiKey;
            $params['controller']     = $controller;
            $params['action']         = $action;
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->url);

        // Never skip SSL verification for production mode.
        //curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, '10');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        $curlResp = curl_exec($ch);
        $curlError = curl_error($ch);

        if ($curlError != '') {
            $result = array(
                'controller' => 'invalid',
                'action' => 'invalid',
                'status' => 'error',
                'date' => date('c'),
                'errors' => array($curlError)
            );
        } elseif (curl_getinfo($ch, CURLINFO_HTTP_CODE) == 403) {
            $result = array(
                'controller' => 'invalid',
                'action' => 'invalid',
                'status' => 'error',
                'date' => date('c'),
                'errors' => array($curlResp)
            );
        } else {
            $result = json_decode($curlResp, true);
        }

        return $result;
    }

    // Debtor
    public function showDebtor(Customer $customer)
    {
        $parameters = [
            "DebtorCode" => $customer->wefact_debtor_code
        ];

        $response = $this->sendRequest('debtor', 'show', $parameters);

        if ($response['status'] == 'success' && isset($response['debtor'])) {
            return $response['debtor'];
        }

        return false;
    }

    public function addDebtor(Customer $customer)
    {
        $parameters = $this->getDebtorParameters($customer);

        $response = $this->sendRequest('debtor', 'add', $parameters);

        if ($response['status'] == 'success' && isset($response['debtor'])) {
            return $response['debtor'];
        }

        Log::info("parameters" . json_encode($parameters));
        Log::info("add debtor" . json_encode($response));

        return false;
    }

    public function editDebtor(Customer $customer)
    {
        $parameters = $this->getDebtorParameters($customer);

        $response = $this->sendRequest('debtor', 'edit', $parameters);

        if ($response['status'] == 'success' && isset($response['debtor'])) {
            return $response['debtor'];
        }

        return false;
    }

    public function deleteDebtor(Customer $customer)
    {
        $parameters = [
            "DebtorCode" => $customer->id
        ];

        $response = $this->sendRequest('debtor', 'delete', $parameters);

        return $response;
    }

    public function showInvoice(Order $order)
    {
        if (!$order->wefact_invoice_number) {
            return false;
        }

        $parameters = [
            "InvoiceCode" => $order->wefact_invoice_number
        ];

        $response = $this->sendRequest('invoice', 'show', $parameters);

        if ($response['status'] == 'success' && isset($response['invoice'])) {
            return $response['invoice'];
        }

        return false;
    }

    public function downloadInvoice(Order $order)
    {
        $parameters = [
            "InvoiceCode" => $order->wefact_invoice_number
        ];

        $response = $this->sendRequest('invoice', 'download', $parameters);

        if ($response['status'] == 'success' && isset($response['invoice'])) {
            return $response['invoice'];
        }

        return null;
    }

    // WeFact API Doc: https://www.wefact.nl/api/facturen/credit/
    public function creditInvoice(Order $order)
    {
        $parameters = [
            "InvoiceCode" => $order->wefact_invoice_number
        ];

        $response = $this->sendRequest('invoice', 'credit', $parameters);

        if ($response['status'] == 'success' && isset($response['invoice'])) {
            return $response['invoice'];
        }

        return false;
    }
    
    public function sendByEmail(Order $order)
    {
        $parameters = [
            "InvoiceCode" => $order->wefact_invoice_number,
        ];
        $response = $this->sendRequest('invoice', 'sendbyemail', $parameters);

        Log::info("send by email" . json_encode($response));
        if ($response['status'] == 'success') {
            return true;
        }

        return false;
    }

    public function addInvoice(Order $order)
    {
        $parameters = $this->getInvoiceParameters($order);

        $response = $this->sendRequest('invoice', 'add', $parameters);

        if ($response['status'] == 'success' && isset($response['invoice'])) {
            return $response['invoice'];
        }

        Log::info("parameters" . json_encode($parameters));
        Log::info("add invoice" . json_encode($response));

        return false;
    }

    public function editInvoice(Order $order)
    {
        $parameters = $this->getInvoiceParameters($order);

        $response = $this->sendRequest('invoice', 'edit', $parameters);

        if ($response['status'] == 'success' && isset($response['invoice'])) {
            return $response['invoice'];
        }

        return false;
    }

    

    public function markInvoiceAsUnpaid(Order $order)
    {
        $parameters = [
            "InvoiceCode" => $order->wefact_invoice_number
        ];

        $response = $this->sendRequest('invoice', 'markasunpaid', $parameters);

        Log::info("mark as unpaid" . json_encode($response));

        if ($response['status'] == 'success') {
            return true;
        }

        return false;
    }

    public function markInvoiceAsPaid(Order $order)
    {
        $parameters = [
            "InvoiceCode" => $order->wefact_invoice_number
        ];

        $response = $this->sendRequest('invoice', 'markaspaid', $parameters);

        Log::info("mark as paid" . json_encode($response));

        if ($response['status'] == 'success') {
            return true;
        }

        return false;
    }

    public function deleteInvoiceLine(Order $order)
    {
        $invoice = $this->showInvoice($order);
        if (!$invoice) {
            return false;
        }

        $parameters = [
            "InvoiceCode" => $order->wefact_invoice_number,
        ];

        foreach ($invoice['InvoiceLines'] as $key => $line) {
            $parameters['InvoiceLines'][$key]['Identifier'] = $line['Identifier'];
        }

        $response = $this->sendRequest('invoiceline', 'delete', $parameters);

        if ($response['status'] == 'success') {
            return true;
        }

        return false;
    }

    public function deleteInvoice(Order $order)
    {
        $parameters = [
            "InvoiceCode" => $order->invoice_number
        ];

        $response = $this->sendRequest('invoice', 'delete', $parameters);

        if ($response['status'] == 'success') {
            return true;
        }

        return false;
    }
}
