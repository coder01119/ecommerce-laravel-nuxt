<?php

namespace App\Traits;

use App\Models\Customer;
use App\Models\Order;
use App\Boekuwzending\Resource\Shipment as BoekuwzendingShipment;
use App\Boekuwzending\Resource\Contact as BoekuwzendingContact;
use App\Boekuwzending\Resource\Address as BoekuwzendingAddress;
use App\Boekuwzending\Resource\PickupPoint as BoekuwzendingPickupPoint;
use App\Boekuwzending\Resource\Item as BoekuwzendingItem;
use App\Models\Label;
use Illuminate\Support\Facades\Log;

trait BoekuwzendingTriat
{
    public function convertOrderToBuz(Order $order, bool $is_return)
    {
        $shipment = new BoekuwzendingShipment();

        if($is_return){
            $contact = new BoekuwzendingContact();
            $address = new BoekuwzendingAddress();

            // CREATES SHOP CONTACT 
            $contact->setName("Daniek de Groot");
            $contact->setEmailAddress("pakketten@huurbijdaniek.nl");
            $contact->setPhoneNumber("085-0600996");
            $contact->setCompany('Huurnu.nl');

            $shipment->setShipToContact($contact);

            // CREATES SHOP ADDRESS 
            $address->setCountryCode("NL");
            $address->setPostcode("2481KL");
            $address->setCity("Woubrugge");
            $address->setStreet("A de Graaflaan");
            $address->setNumber("5-" . str_replace('H', '', $order->order_number));

            $shipment->setShipToAddress($address);
            $shipment->setInvoiceReference($order->order_number . "R");
        }else{
            $shipment->setShipToContact($this->convertCustomerToContactBuz($order->shippingCustomer));
            $shipment->setShipToAddress($this->convertCustomerToAddressBuz($order->shippingCustomer));

            $shipment->setInvoiceReference($order->order_number);
        }

        $this->setShopRecipientBuz($shipment);

        $shipment->setTransportType('road_transport');

        if($is_return){
            $shipment->setService("postnl-3085");
        }else if (isset($order->shippingMethod->method->service_code)) {
            if(!empty($order->shippingMethod->data) && !empty($order->shippingMethod->data->sjoeff_pickup_point)){
                $pickupPoint = $order->shippingMethod->data->sjoeff_pickup_point;
                    $shipment->setPickupPoint($this->convertPickupPointBuz($pickupPoint));
            }
            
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

    public function creteBuzItem($packageItem, ?string $customerReference){
        $item = new BoekuwzendingItem();

        $item->setWeight((isset($packageItem->weight) && $packageItem->weight > 0) ? $packageItem->weight : 20);
        $item->setLength((isset($packageItem->length) && $packageItem->length > 0) ? $packageItem->length : 20);
        $item->setWidth((isset($packageItem->width) && $packageItem->width > 0) ? $packageItem->width : 20);
        $item->setHeight((isset($packageItem->height) && $packageItem->height > 0) ? $packageItem->height : 20);
        $item->setQuantity($packageItem->quantity);
        $item->setType('package');
        $item->setCustomerReference($customerReference);


        return $item;
    }

    public function setShopRecipientBuz(BoekuwzendingShipment $shipment){
        $contact = new BoekuwzendingContact();
        $address = new BoekuwzendingAddress();

        // CREATES SHOP CONTACT 
        $contact->setName("Daniek de Groot");
        $contact->setEmailAddress("pakketten@huurbijdaniek.nl");
        $contact->setCompany('Huurnu.nl');

        $shipment->setShipFromContact($contact);

        // CREATES SHOP ADDRESS 
        $address->setCountryCode("NL");
        $address->setPostcode("2481CS");
        $address->setCity("Woubrugge");
        $address->setStreet("Tjalk");
        $address->setNumber("16");

        $shipment->setShipFromAddress($address);
    }

    public function decodeStatus(mixed $status): int
    {
        switch ($status) {
            case 'created':
                return Label::TYPE_CREATED;
            case 'scanned':
                return Label::TYPE_LABEL_SCANNED;
            case 'in_transit':
                return Label::TYPE_PACKAGE_IN_TRANSIT;
            case 'delivered':
                return Label::TYPE_PACKAGE_DELIVERED;
            case 'canceled':
                return Label::TYPE_CANCELLED;
            case 'at_customs':
                return Label::TYPE_PACKAGE_SORTING;
            case 'at_pickup_point':
                return Label::TYPE_AT_PICKUP_POINT;
            case 'picked_up':
                return Label::TYPE_LABEL_PICKED_UP;
            case 'rejected':
                return Label::TYPE_LABEL_REJECTED;
            case 'return_in_transit':
                return Label::TYPE_LABEL_RETURN_IN_TRANSIT;
            case 'return_delivered':
                return Label::TYPE_LABEL_RETURN_DELIVERED;
            case 'missing':
                Log::info('Status not yet implemented: ' . $status);
                break;
        }
        return Label::TYPE_NULL;
    }
}