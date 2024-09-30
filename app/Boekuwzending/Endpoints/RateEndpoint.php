<?php

namespace App\Boekuwzending\Endpoints;

use App\Boekuwzending\Client;
use App\Boekuwzending\Exception\AuthorizationFailedException;
use App\Boekuwzending\Exception\RequestFailedException;
use App\Boekuwzending\Resource\Rate;
use App\Boekuwzending\Resource\Shipment;

/**
 * Class RateEndpoint
 */
class RateEndpoint extends AbstractEndpoint
{
    /**
     * @param Shipment $shipment
     *
     * @return Rate[]
     * @throws AuthorizationFailedException
     * @throws RequestFailedException
     */
    public function request(Shipment $shipment): array
    {
        $data = $this->client->request(
            '/rate-request',
            Client::METHOD_POST,
            $this->serializer->serialize($shipment)
        );

        $rates = [];

        foreach($data as $rate) {
            $rates[] = $this->serializer->deserialize($rate, Rate::class);
        }

        return $rates;
    }
}