<?php

declare(strict_types=1);

namespace App\Boekuwzending\Endpoints;

use App\Boekuwzending\Client;
use App\Boekuwzending\Exception\AuthorizationFailedException;
use App\Boekuwzending\Exception\RequestFailedException;
use App\Boekuwzending\Resource\Me;

/**
 * Class ShipmentsEndpoint.
 */
class MeEndpoint extends AbstractEndpoint
{
    /**
     * @return Me
     * @throws AuthorizationFailedException
     * @throws RequestFailedException
     */
    public function get(): Me
    {
        $response = $this->client->request('/me', Client::METHOD_GET);

        return $this->serializer->deserialize($response, Me::class);
    }
}
