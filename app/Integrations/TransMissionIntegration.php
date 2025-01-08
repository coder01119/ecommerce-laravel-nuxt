<?php 

namespace App\Integrations;

use App\Interfaces\ShippingIntegrationInterface;
use App\Models\Order;
use App\Models\Shipment as ModelsShipment;
use App\Traits\TransMissionTriat;
use App\TransMission\Client;
use Exception;
use Illuminate\Support\Facades\Log;

class TransMissionIntegration implements ShippingIntegrationInterface{
    use TransMissionTriat;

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
    public function createShipment(Order $order, int $count_labels){
        Log::info('TransMission Create Shipment');

        try{
            $data = [
                "type" => "T",
                "depot_number" => "2700",
                "customer_number" => 2523,
                "labels" => "PDF",
                "addresses" => [],
                "shipment_units" => []
            ];
    
            $data["addresses"] = $this->getShippingAddress($order->shippingCustomer, false);
    
            $packageItem = $order->shippingMethod->method;
            for($i = 1; $i <= $count_labels; $i++){
                $data["shipment_units"][] = $this->getItem($packageItem, $i);
            }

            $shipment = $this->client->createShipment($data);

            if(!empty($shipment->transport_number)){
                // $order_shipment = $order->shipments()->create([
                //     'shipment_number' => $shipment->transport_number,
                //     'is_return' => false
                // ]);


    
                // $labels = $shipment->getLabels();
                // if ($labels !== null) {
                //     foreach ($labels as $label) {
                //         $label = $order->labels()->create([
                //             'waybill' => $label->getWaybill(),
                //             'carrier_code' => $shipment->getService(),
                //             'carrier_title' => 'deprecated',
                //             'shipment_id' => $order_shipment->id,
                //         ]);
    
                //         $label->statuses()->create([
                //             'status_id' => 2
                //         ]);
                //     }
                // }
            }
        }catch (Exception $e){
            Log::error("TransMissionIntegration: " . print_r($e->getMessage(), true));
        }

        return $shipment;
    }

    public function createReturnShipment(Order $order, int $count_labels){
        Log::info('TransMission Create Shipment');

        try{
            $data = [
                "type" => "T",
                "depot_number" => "2700",
                "customer_number" => 2523,
                "labels" => "PDF",
                "addresses" => [],
                "shipment_units" => []
            ];
    
            $data["addresses"] = $this->getShippingAddress($order->shippingCustomer, false);
    
            $packageItem = $order->shippingMethod->method;
            for($i = 1; $i <= $count_labels; $i++){
                $data["shipment_units"][] = $this->getItem($packageItem, $i);
            }

            $shipment = $this->client->createShipment($data);
        }catch (Exception $e){
            Log::error("TransMissionIntegration: " . print_r($e->getMessage(), true));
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
            $this->client = new Client($client_login, $client_password);
        }
    }

    public function downloadLabel($shipment_id){
        
    }

    public function handleLabelUpdate(ModelsShipment $shipment, mixed $data){
        
    }
}