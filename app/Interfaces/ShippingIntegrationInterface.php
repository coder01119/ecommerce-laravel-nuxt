<?php 

namespace App\Interfaces;

use App\Models\Label;
use App\Models\Order;

interface ShippingIntegrationInterface{

    /**
     * Create new shipment.
     * @param Package $package
     * @return Package
     */
    public function createShipment(Order $order): Order;

    /**
     * Create new return shipment.
     * @param Package $package
     * @return Package
     */
    public function createReturnShipment(Order $order): Order;

    /**
     * Delete package.
     * @param string $id
     */
    public function deleteShipment(string $id);

    public function setApiKey();

    public function downloadLabel(Label $label);

    public function handleLabelUpdate(Order $order, mixed $data);

    public function cancelLabel(Label $label);
}