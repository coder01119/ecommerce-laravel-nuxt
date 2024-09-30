<?php

namespace App\Boekuwzending\Endpoints;

use App\Boekuwzending\Client;
use App\Boekuwzending\Exception\AuthorizationFailedException;
use App\Boekuwzending\Exception\RequestFailedException;
use App\Boekuwzending\Resource\Shipment;

/**
 * Class ServiceEndpoint
 */
class ServiceEndpoint extends AbstractEndpoint
{
    /**
     * @param Shipment $shipment
     *
     * @return Shipment
     * @throws AuthorizationFailedException
     * @throws RequestFailedException
     */
    public function create(Shipment $shipment): Shipment
    {
        $data = $this->client->request(
            '/services',
            Client::METHOD_POST,
            $this->serializer->serialize($shipment)
        );

        var_dump($data);
        exit;

        return $this->serializer->deserialize($data, Shipment::class);
    }
}