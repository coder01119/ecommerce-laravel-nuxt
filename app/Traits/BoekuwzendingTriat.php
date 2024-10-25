<?php

namespace App\Traits;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Boekuwzending\Resource\Shipment as BoekuwzendingShipment;
use App\Boekuwzending\Resource\Contact as BoekuwzendingContact;
use App\Boekuwzending\Resource\Address as BoekuwzendingAddress;
use App\Boekuwzending\Resource\PickupPoint as BoekuwzendingPickupPoint;
use App\Boekuwzending\Resource\Item as BoekuwzendingItem;
use Illuminate\Support\Facades\Log;

trait BoekuwzendingTriat
{
    public function convertOrderToBuz(Order $order, bool $is_return)
    {
        $shipment = new BoekuwzendingShipment();

        if($is_return){
            $shipment->setShipFromContact($this->convertCustomerToContactBuz($order->billingCustomer));
            $shipment->setShipFromAddress($this->convertCustomerToAddressBuz($order->billingCustomer));

            $shipment->setInvoiceReference($order->order_number . "R");
        }else{
            $shipment->setShipToContact($this->convertCustomerToContactBuz($order->billingCustomer));
            $shipment->setShipToAddress($this->convertCustomerToAddressBuz($order->billingCustomer));

            $shipment->setInvoiceReference($order->order_number);
        }

        $this->setShopRecipientBuz($shipment, $is_return);

        $shipment->setTransportType('road_transport');

        $pickupPoint = $order->shippingMethod->data->sjoeff_pickup_point;
        if ($pickupPoint != null) {
            $shipment->setPickupPoint($this->convertPickupPointBuz($pickupPoint));
        }

        if (isset($order->shippingMethod->method->service_code)) {
            $shipment->setService($order->shippingMethod->method->service_code);
        }
        
        return $shipment;
    }

    public function convertCustomerToContactBuz(Customer $customer){
        $contact = new BoekuwzendingContact();

        $contact->setName($customer->full_name);
        $contact->setEmailAddress($customer->email);
        $contact->setPhoneNumber($customer->phone);
        $contact->setCompany($customer->company);

        return $contact;
    }

    public function convertCustomerToAddressBuz(Customer $customer){
        $address = new BoekuwzendingAddress();

        $address->setCountryCode("NL");
        $address->setPostcode($customer->zipcode);
        $address->setCity($customer->city);
        $address->setStreet($customer->address_1);
        $address->setNumber($customer->address_2);

        return $address;
    }

    public function convertPickupPointBuz($pickup_point){
        $pickupPoint = new BoekuwzendingPickupPoint();

        $pickupPoint->setIdentifier($pickup_point->identifier);
        $pickupPoint->setDistributorCode($pickup_point->distributor_code);
        $pickupPoint->setName($pickup_point->name);
        $pickupPoint->setCountry("NL");
        $pickupPoint->setPostcode($pickup_point->postal_code);
        $pickupPoint->setCity($pickup_point->city);
        $pickupPoint->setStreet($pickup_point->address);
        $pickupPoint->setNumber($pickup_point->house_number);

        return $pickupPoint;
    }

    public function convertOrderItemToItemBuz($orderItem, ?string $customerReference){
        $item = new BoekuwzendingItem();

        $item->setWeight((isset($orderItem["product"]["weight"]) && $orderItem["product"]["weight"] > 0) ? $orderItem["product"]["weight"] * $orderItem["quantity"] : 20);
        $item->setLength((isset($orderItem["product"]["length"]) && $orderItem["product"]["length"] > 0) ? $orderItem["product"]["length"] * $orderItem["quantity"] : 20);
        $item->setWidth((isset($orderItem["product"]["width"]) && $orderItem["product"]["width"] > 0) ? $orderItem["product"]["width"] * $orderItem["quantity"] : 20);
        $item->setHeight((isset($orderItem["product"]["height"]) && $orderItem["product"]["height"] > 0) ? $orderItem["product"]["height"] * $orderItem["quantity"] : 20);
        $item->setQuantity(1);
        $item->setType('package');
        $item->setCustomerReference($customerReference);


        return $item;
    }

    public function setShopRecipientBuz(BoekuwzendingShipment $shipment, bool $is_return){
        // CREATES SHOP CONTACT 
        $contact = new BoekuwzendingContact();

        $contact->setName("Daniek de Groot");
        $contact->setEmailAddress("pakketten@huurbijdaniek.nl");
        $contact->setPhoneNumber("085-5055123");
        $contact->setCompany('Huurnu.nl');

        if($is_return){
            $shipment->setShipToContact($contact);
        }else{
            $shipment->setShipFromContact($contact);
        }

        // CREATES SHOP ADDRESS 
        $address = new BoekuwzendingAddress();

        $address->setCountryCode("NL");
        $address->setPostcode("2481CS");
        $address->setCity("Woubrugge");
        $address->setStreet("Tjalk");
        $address->setNumber("16");

        if($is_return){
            $shipment->setShipToAddress($address);
        }else{
            $shipment->setShipFromAddress($address);
        }
    }
}