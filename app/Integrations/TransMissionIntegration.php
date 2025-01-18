<?php 

namespace App\Integrations;

use App\Interfaces\ShippingIntegrationInterface;
use App\Models\Order;
use App\Models\Shipment as ModelsShipment;
use App\Traits\TransMissionTriat;
use App\TransMission\Client;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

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
            $shippingData = json_decode($order->shippingMethod->data);

            $data = [
                "type" => "T",
                "depot_number" => "2700",
                'date' => $shippingData->loading_date,
                "customer_number" => 2523,
                "labels" => "PDF",
                "addresses" => [],
                "shipment_units" => [],
                "references" => [
                    [
                        "type" => "NRORDER",
                        "reference" => $order->order_number
                    ]
                ]
            ];
    
            $data["addresses"] = $this->getShippingAddress($order, false);
    
            $packageItem = $order->shippingMethod->method;
            for($i = 1; $i <= $count_labels; $i++){
                $data["shipment_units"][] = $this->getItem($packageItem, $i);
            }

            $shipment = $this->client->createShipment($data);

            if(!empty($shipment->transport_number)){
                if(!ModelsShipment::where('shipment_number', $shipment->transport_number)->exists()){
                    $order_shipment = $order->shipments()->create([
                        'shipment_number' => $shipment->transport_number,
                        'is_return' => false
                    ]);
                }else{
                    $order_shipment = ModelsShipment::where('shipment_number', $shipment->transport_number)->first();
                }

                $currentCountLabels = $order_shipment->labels()->count();

                for ($index = $currentCountLabels + 1; $index <= $count_labels + $currentCountLabels; $index++) {
                    $labelWaybill = $shipment->transport_number;

                    if($index < 10){
                        $labelWaybill .= "00" . $index;
                    }else if($index >= 10 && $index < 100){
                        $labelWaybill .= "0" . $index;
                    }else{
                        $labelWaybill .= $index;
                    }

                    $label = $order->labels()->create([
                        'waybill' => $labelWaybill,
                        'carrier_code' => "transmission",
                        'carrier_title' => 'deprecated',
                        'shipment_id' => $order_shipment->id,
                    ]);
    
                    $label->statuses()->create([
                        'status_id' => 2
                    ]);
                }

                Storage::disk('public')->put('labels/transmission/' . $shipment->transport_number . '.pdf', base64_decode($shipment->labels->label_content));
            }

        }catch (Exception $e){
            Log::error("TransMissionIntegration: " . print_r($e->getMessage(), true));
        }

        return $shipment;
    }

    public function createReturnShipment(Order $order, int $count_labels){
        Log::info('TransMission Create Shipment');

        try{
            $shippingData = json_decode($order->shippingMethod->data);

            $data = [
                "type" => "A",
                "depot_number" => "2700",
                "customer_number" => 2523,
                "labels" => "PDF",
                'date' => $shippingData->pickup_date,
                "addresses" => [],
                "shipment_units" => [],
                "references" => [
                    [
                        "type" => "NRORDER",
                        "reference" => $order->order_number
                    ]
                ]
            ];
    
            $data["addresses"] = $this->getShippingAddress($order, true);
    
            $packageItem = $order->shippingMethod->method;
            for($i = 1; $i <= $count_labels; $i++){
                $data["shipment_units"][] = $this->getItem($packageItem, $i);
            }

            Log::info("Transmission return label data: " . print_r($data, true));

            $shipment = $this->client->createShipment($data);

            if(!empty($shipment->transport_number)){
                if(!ModelsShipment::where('shipment_number', $shipment->transport_number)->exists()){
                    $order_shipment = $order->shipments()->create([
                        'shipment_number' => $shipment->transport_number,
                        'is_return' => true
                    ]);
                }else{
                    $order_shipment = ModelsShipment::where('shipment_number', $shipment->transport_number)->first();
                }

                $currentCountLabels = $order_shipment->labels()->count();

                for ($index = $currentCountLabels + 1; $index <= $count_labels + $currentCountLabels; $index++) {
                    $labelWaybill = $shipment->transport_number;

                    if($index < 10){
                        $labelWaybill .= "00" . $index;
                    }else if($index >= 10 && $index < 100){
                        $labelWaybill .= "0" . $index;
                    }else{
                        $labelWaybill .= $index;
                    }

                    $label = $order->labels()->create([
                        'waybill' => $labelWaybill,
                        'carrier_code' => "transmission",
                        'carrier_title' => 'deprecated',
                        'shipment_id' => $order_shipment->id,
                    ]);
    
                    $label->statuses()->create([
                        'status_id' => 2
                    ]);
                }

                Storage::disk('public')->put('labels/transmission/' . $shipment->transport_number . '.pdf', base64_decode($shipment->labels->label_content));
            }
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
        return Storage::disk('public')->get('labels/transmission/' . $shipment_id . '.pdf');
    }

    public function handleLabelUpdate(ModelsShipment $shipment, mixed $data){
        
    }
}