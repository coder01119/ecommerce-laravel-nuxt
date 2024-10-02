<?php 

namespace App\Integrations;

use App\Interfaces\ShippingIntegrationInterface;
use App\Models\Integration;
use App\Models\Label;
use App\Models\Order;
use App\Traits\BoekuwzendingTriat;
use App\Boekuwzending\Client as BoekuwzendingClient;
use App\Boekuwzending\ClientFactory as BoekuwzendingClientFactory;
use App\Boekuwzending\Exception\RequestFailedException;
use App\Boekuwzending\Serializer\Serializer;
use Exception;
use Illuminate\Support\Facades\Log;

class BoekuwzendingIntegration implements ShippingIntegrationInterface{
    use BoekuwzendingTriat;

    const SLUG = "boekuwzending";
    private BoekuwzendingClient $client;

    public function __construct()
    {
        $this->setApiKey();
    }

    /**
     * Create new package.
     * @param Package $package
     * @return Package
     */
    public function createShipment(Order $order): Order{
        Log::info('Boekuwzending Create Shipment');
        try {
            if (isset($order->shippingMethod->data)) {
                $order->shippingMethod->data = json_decode($order->shippingMethod->data);
            }

            $shipimentBuz = $this->convertOrderToBuz($order, false);

            // packing the items
            $customerReference = $shipimentBuz->getInvoiceReference();
            Log::info('Packing items');
            $orderItems = $order->items;
            Log::info('packedPackage ' . json_encode($orderItems));

            $filteredOrderItems = $orderItems->filter(function ($item, $key) {
                return count($item->children) == 0;
            });

            $shipimentBuz->setItems(array_map(function ($item) use ($customerReference) {
                return $this->convertOrderItemToItemBuz($item, $customerReference);
            }, $filteredOrderItems->toArray()));

            //Log::info((new Serializer())->serialize($shipimentBuz));

            // if (!$this->checkPackedBoxDimensions($buz->getItems(), $buz->getService())) {
            //     throw new Exception('Box dimensions exceed maximum allowed dimensions');
            // }

            $shipment = $this->client->shipment->create($shipimentBuz, true);
            Log::info('BoekuwzendingIntegration: ' . print_r($shipment, true));
            Log::info('BoekuwzendingIntegration: Label Created');
            // $package->statuses()->create(['code' => Status::TYPE_LABELS_CREATED]);

            //$i = 0;
            $labels = $shipment->getLabels();
            if ($labels !== null) {
                foreach ($labels as $label) {
                    $label = $order->labels()->create([
                        'waybill' => $label->getWaybill(),
                        'carrier_code' => $shipment->getService(),
                        'carrier_title' => 'deprecated',
                        'shipment_id' => $shipment->getId(),
                        'is_return' => false
                    ]);
                    // if (isset($packedPackage)) {
                    //     $clabel->properties()->save(LabelProperty::makePackedBoxProperty($packedPackage->jsonSerialize()[$i]));
                    // }
                    //$i++;
                }
            }

            $order->fill([
                "shipment_id" => $shipment->getId()
            ])->save();

            return $order->fresh();
        } catch (RequestFailedException $e) {
            Log::error('BoekuwzendingIntegration: ' . $e->getMessage());
        } catch (Exception $e) {
            Log::error('BoekuwzendingIntegration: ' . $e->getMessage());
        }

        //$package->statuses()->create(['code' => Status::TYPE_CREATED]);

        return $order;
    }

    public function createReturnShipment(Order $order): Order{
        Log::info('Boekuwzending Create Return Shipment');
        try {
            $shipimentBuz = $this->convertOrderToBuz($order, true);

            // packing the items
            $customerReference = $shipimentBuz->getInvoiceReference();
            Log::info('Packing items');
            $orderItems = $order->items;
            Log::info('packedPackage ' . json_encode($orderItems));

            $filteredOrderItems = $orderItems->filter(function ($item, $key) {
                return count($item->children) == 0;
            });

            $shipimentBuz->setItems(array_map(function ($item) use ($customerReference) {
                return $this->convertOrderItemToItemBuz($item, $customerReference);
            }, $filteredOrderItems->toArray()));

            // Log::info((new Serializer())->serialize($shipimentBuz));

            // if (!$this->checkPackedBoxDimensions($buz->getItems(), $buz->getService())) {
            //     throw new Exception('Box dimensions exceed maximum allowed dimensions');
            // }

            $shipment = $this->client->shipment->create($shipimentBuz, true);
            Log::info('BoekuwzendingIntegration: ' . print_r($shipment, true));
            Log::info('BoekuwzendingIntegration: Label Created');
            // $package->statuses()->create(['code' => Status::TYPE_LABELS_CREATED]);

            //$i = 0;
            $labels = $shipment->getLabels();
            
            if ($labels !== null) {
                foreach ($labels as $label) {
                    $label = $order->labels()->create([
                        'waybill' => $label->getWaybill(),
                        'carrier_code' => $shipment->getService(),
                        'carrier_title' => 'deprecated',
                        'shipment_id' => $shipment->getId(),
                        'is_return' => true
                    ]);
                    // if (isset($packedPackage)) {
                    //     $clabel->properties()->save(LabelProperty::makePackedBoxProperty($packedPackage->jsonSerialize()[$i]));
                    // }
                    //$i++;
                }
            }

            $order->fill([
                "shipment_return_id" => $shipment->getId()
            ])->save();

            return $order->fresh();
        } catch (RequestFailedException $e) {
            Log::error('BoekuwzendingIntegration: ' . $e->getMessage());
        } catch (Exception $e) {
            Log::error('BoekuwzendingIntegration: ' . $e->getMessage());
        }

        //$package->statuses()->create(['code' => Status::TYPE_CREATED]);

        return $order;
    }

    /**
     * Delete package.
     * @param string $id
     */
    public function deleteShipment(string $id){
    }

    public function setApiKey()
    {
        $client_id = env("BUZ_CLIENT_ID");
        $client_secret = env("BUZ_CLIENT_SECRET");

        if(!empty($client_id) && !empty($client_secret)){
            $this->client = BoekuwzendingClientFactory::build($client_id, $client_secret);
        }
    }

    public function downloadLabel($shipment_id){
        return $this->client->shipment->downloadLabels($shipment_id);
    }

    public function handleLabelUpdate(Order $order, mixed $data){

    }

    public function cancelLabel(Label $label){
        return true;
    }
}