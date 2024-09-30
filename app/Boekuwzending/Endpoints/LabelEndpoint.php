<?php

declare(strict_types=1);

namespace App\Boekuwzending\Endpoints;

use App\Boekuwzending\Client;
use App\Boekuwzending\Exception\AuthorizationFailedException;
use App\Boekuwzending\Exception\RequestFailedException;
use App\Boekuwzending\Resource\Label;

/**
 * Class LabelEndpoint.
 */
class LabelEndpoint extends AbstractEndpoint
{
    /**
     * @param string $id
     *
     * @return mixed
     * @throws AuthorizationFailedException
     * @throws RequestFailedException
     */
    public function get(string $id): Label
    {
        $response = $this->client->request('/labels/' . $id, Client::METHOD_GET);

        return $this->serializer->deserialize($response, Label::class);
    }

    /**
     * @param array $shipmentIds
     * @return array|string
     * @throws AuthorizationFailedException
     * @throws RequestFailedException
     */
    public function download(array $shipmentIds)
    {
        return $this->client->request('/labels/download-shipments', Client::METHOD_GET, [], [
            'shipments' => $shipmentIds
        ]);
    }
}
