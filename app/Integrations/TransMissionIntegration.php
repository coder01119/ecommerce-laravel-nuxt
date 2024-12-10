<?php 

namespace App\Integrations;

use App\Interfaces\ShippingIntegrationInterface;
use App\Models\Label;
use App\Models\Order;
use App\Traits\BoekuwzendingTriat;
use App\Boekuwzending\Exception\RequestFailedException;
use App\Boekuwzending\Resource\Shipment;
use App\Models\Shipment as ModelsShipment;
use Exception;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class TransMissionIntegration implements ShippingIntegrationInterface{
    use BoekuwzendingTriat;

    const SLUG = "transmission";
    private Client $client;
    private $accessToken;

    public function __construct()
    {
        $this->setApiKey();
    }

    /**
     * Create new package.
     * @param Package $package
     * @return Package
     */
    public function createShipment(Order $order, int $count_labels): Shipment{
        Log::info('Boekuwzending Create Shipment');
        try {
            if (isset($order->shippingMethod->data)) {
                $order->shippingMethod->data = json_decode($order->shippingMethod->data);
            }

            $shipimentBuz = $this->convertOrderToBuz($order, false);

            // packing the items
            $customerReference = $shipimentBuz->getInvoiceReference();

            $packageItem = $order->shippingMethod->method;
            $packageItem->quantity = $count_labels;

            $shipimentBuz->setItems([
                $this->creteBuzItem($packageItem, $customerReference)
            ]);

            $shipment = $this->client->shipment->create($shipimentBuz, true);
            Log::info('BoekuwzendingIntegration: ' . print_r($shipment, true));
            Log::info('BoekuwzendingIntegration: Label Created');
            
            $order_shipment = $order->shipments()->create([
                'shipment_number' => $shipment->getId(),
                'is_return' => false
            ]);

            $labels = $shipment->getLabels();
            if ($labels !== null) {
                foreach ($labels as $label) {
                    $label = $order->labels()->create([
                        'waybill' => $label->getWaybill(),
                        'carrier_code' => $shipment->getService(),
                        'carrier_title' => 'deprecated',
                        'shipment_id' => $order_shipment->id,
                    ]);

                    $label->statuses()->create([
                        'status_id' => 2
                    ]);
                }
            }

            return $shipment;
        } catch (RequestFailedException $e) {
            Log::error('BoekuwzendingIntegration: ' . $e->getMessage());
        } catch (Exception $e) {
            Log::error('BoekuwzendingIntegration: ' . $e->getMessage());
        }

        return $shipment;
    }

    public function createReturnShipment(Order $order, int $count_labels): Shipment{
        Log::info('Boekuwzending Create Return Shipment');
        try {
            if (isset($order->shippingMethod->data)) {
                $order->shippingMethod->data = json_decode($order->shippingMethod->data);
            }

            $shipimentBuz = $this->convertOrderToBuz($order, true);

            // packing the items
            $customerReference = $shipimentBuz->getInvoiceReference();

            $packageItem = $order->shippingMethod->method;
            $packageItem->quantity = $count_labels;

            $shipimentBuz->setItems([
                $this->creteBuzItem($packageItem, $customerReference)
            ]);

            $shipment = $this->client->shipment->create($shipimentBuz, true);
            Log::info('BoekuwzendingIntegration: ' . print_r($shipment, true));
            Log::info('BoekuwzendingIntegration: Label Created');
            // $package->statuses()->create(['code' => Status::TYPE_LABELS_CREATED]);

            $order_shipment = $order->shipments()->create([
                'shipment_number' => $shipment->getId(),
                'is_return' => true
            ]);

            $labels = $shipment->getLabels();
            
            if ($labels !== null) {
                foreach ($labels as $label) {
                    $label = $order->labels()->create([
                        'waybill' => $label->getWaybill(),
                        'carrier_code' => $shipment->getService(),
                        'carrier_title' => 'deprecated',
                        'shipment_id' => $order_shipment->id,
                    ]);

                    $label->statuses()->create([
                        'status_id' => 2
                    ]);
                }
            }

            return $shipment;
        } catch (RequestFailedException $e) {
            Log::error('BoekuwzendingIntegration: ' . $e->getMessage());
        } catch (Exception $e) {
            Log::error('BoekuwzendingIntegration: ' . $e->getMessage());
        }

        return $shipment;
    }

    /**
     * Delete package.
     * @param string $id
     */
    public function deleteShipment(string $id){
    }

    public function setApiKey()
    {
        $client_login = env("TRANSMISSION_CLIENT_LOGIN");
        $client_password = env("TRANSMISSION_CLIENT_PASSWORD");

        if(!empty($client_login) && !empty($client_password)){
            $this->client = new Client([
                'base_uri' => 'https://staging.trans-mission.nl/api/'
            ]);

            $response = $this->client->post("login", [
                "user" => $client_login,
                "password" => $client_password
            ]);
        }
    }

    public function downloadLabel($shipment_id){
        return $this->client->shipment->downloadLabels($shipment_id);
    }

    public function handleLabelUpdate(ModelsShipment $shipment, mixed $data){
        $buz_shipment = $this->client->shipment->get($shipment->shipment_number);

        foreach($buz_shipment->getLabels() as $label) {
            $lbl = $shipment->labels()->where('waybill', $label->getWaybill())->get()->first();

            Log::info("BUZ shipment labels: " . json_encode($label->getWaybill()));

            if ($lbl && $lbl->status != Label::BUZ_STATUSES[$label->getStatus()]) {
                Log::info("Update label status by BUZ webhook lable: " . json_encode($lbl));

                $lbl->statuses()->create([
                    'status_id' => $this->decodeStatus($label->getStatus())
                ]);
                $lbl->status = Label::BUZ_STATUSES[$label->getStatus()];
                
                $lbl->save();
            } else {
                // Handle the case when $lbl does not exist
                // For example, you can log an error or take other appropriate actions
                Log::error("Label with waybill {$label->getWaybill()} does not exist.");
            }
        }
    }

    /**
     * @param string $country Country ISO2 code
     * @param string $postcode
     * @param string $filter_distributor Available options: postnl, dpd
     * @return PickupPoint[]
     * @throws AuthorizationFailedException
     * @throws RequestFailedException
     */
    public function getPickupPointList(string $country, string $postcode, string $filter_distributor): array
    {
        return $this->client->pickupPointList->get($country, $postcode, $filter_distributor);
    }
}