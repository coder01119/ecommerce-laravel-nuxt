<?php

namespace App\Boekuwzending\Endpoints;

use App\Boekuwzending\Client;
use App\Boekuwzending\Exception\AuthorizationFailedException;
use App\Boekuwzending\Exception\RequestFailedException;
use App\Boekuwzending\Resource\TrackAndTrace;

/**
 * Class TrackAndTraceEndpoint
 */
class TrackAndTraceEndpoint extends AbstractEndpoint
{
    /**
     * @param string $id
     * @return array
     * @throws AuthorizationFailedException
     * @throws RequestFailedException
     */
    public function get(string $id)
    {
        $response = $this->client->request(sprintf('/track-and-trace/%s', $id), Client::METHOD_GET);

        if (isset($response['error'])) {
            return $response;
        }

        return $this->serializer->deserialize($response, TrackAndTrace::class);
    }
}