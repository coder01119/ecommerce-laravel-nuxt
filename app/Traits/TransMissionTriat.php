<?php

namespace App\Traits;

use App\Models\Customer;
use App\Models\Order;
use App\Boekuwzending\Resource\Shipment as BoekuwzendingShipment;
use App\Boekuwzending\Resource\Contact as BoekuwzendingContact;
use App\Boekuwzending\Resource\Address as BoekuwzendingAddress;
use App\Models\Label;
use Illuminate\Support\Facades\Log;

trait TransMissionTriat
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
            $pickupPoint = $order->shippingMethod->data->sjoeff_pickup_point;
            if ($pickupPoint != null) {
                $shipment->setPickupPoint($this->convertPickupPointBuz($pickupPoint));
            }
            
            $shipment->setService($order->shippingMethod->method->service_code);
        }
        
        return $shipment;
    }

    public function getShippingAddress(Customer $customer, $is_return){
        return [
            $this->getShippingConsignor($customer, $is_return),
            $this->getShippingLoading($customer, $is_return),
            $this->getShippingDelivery($customer, $is_return),
        ];
    }

    public function getShippingConsignor(Customer $customer, $is_return){
        if($is_return){
            $consignor = [
                "type" => "consignor",
                "name" => $customer->full_name,
                "address1" => $customer->address_1,
                "housenumber" => $customer->address_2,
                "postalcode" => $customer->zipcode,
                "city" => $customer->city,
                "country_code" => $customer->country,
                "contact" => [
                    "language" => "NL",
                    "name" => $customer->full_name,
                    "phonenumber" => $customer->phone,
                    "email_address" => $customer->email,
                ]
            ];
        }else{
            $consignor = [
                "type" => "consignor",
                "name" => "Daniek de Groot",
                "address1" => "Tjalk",
                "housenumber" => "6",
                "postalcode" => "2481CS",
                "city" => "Woubrugge",
                "country_code" => "NL",
                "contact" => [
                    "language" => "NL",
                    "name" => "Daniek de Groot",
                    "email_address" => "pakketten@huurbijdaniek.nl",
                ]
            ];
        }

        return $consignor;
    }

    public function getShippingLoading(Customer $customer, $is_return){
        if($is_return){
            $loading = [
                "type" => "loading",
                "name" => $customer->full_name,
                "address1" => $customer->address_1,
                "housenumber" => $customer->address_2,
                "postalcode" => $customer->zipcode,
                "city" => $customer->city,
                "country_code" => $customer->country,
                "contact" => [
                    "language" => "NL",
                    "name" => $customer->full_name,
                    "phonenumber" => $customer->phone,
                    "email_address" => $customer->email,
                ]
            ];
        }else{
            $loading = [
                "type" => "loading",
                "name" => "Daniek de Groot",
                "address1" => "Tjalk",
                "housenumber" => "6",
                "postalcode" => "2481CS",
                "city" => "Woubrugge",
                "country_code" => "NL",
                "contact" => [
                    "language" => "NL",
                    "name" => "Daniek de Groot",
                    "email_address" => "pakketten@huurbijdaniek.nl",
                ]
            ];
        }

        return $loading;
    }

    public function getShippingDelivery(Customer $customer, $is_return){
        if($is_return){
            $delivery = [
                "type" => "delivery",
                "name" => "Daniek de Groot",
                "address1" => "A de Graaflaan",
                "housenumber" => "5",
                "postalcode" => "2481KL",
                "city" => "Woubrugge",
                "country_code" => "NL",
                "contact" => [
                    "language" => "NL",
                    "name" => "Daniek de Groot",
                    "email_address" => "pakketten@huurbijdaniek.nl",
                ]
            ];
        }else{
            $delivery = [
                "type" => "delivery",
                "name" => $customer->full_name,
                "address1" => $customer->address_1,
                "housenumber" => $customer->address_2,
                "postalcode" => $customer->zipcode,
                "city" => $customer->city,
                "country_code" => $customer->country,
                "contact" => [
                    "language" => "NL",
                    "name" => $customer->full_name,
                    "phonenumber" => $customer->phone,
                    "email_address" => $customer->email,
                ]
            ];
        }

        return $delivery;
    }

    public function getItem($packageItem, ?int $unitNumber){
        $item = [
            "unit_number" => $unitNumber,
            "description" => "",
            "unit_type" => "EP",
            "measurements" => [
                "weight" => (isset($packageItem->weight) && $packageItem->weight > 0) ? $packageItem->weight : 20,
                "length" => (isset($packageItem->length) && $packageItem->length > 0) ? $packageItem->length : 20,
                "width" => (isset($packageItem->width) && $packageItem->width > 0) ? $packageItem->width : 20,
                "height" => (isset($packageItem->height) && $packageItem->height > 0) ? $packageItem->height : 20,
            ],
        ];

        return $item;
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