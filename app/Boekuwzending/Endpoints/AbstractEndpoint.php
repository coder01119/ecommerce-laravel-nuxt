<?php

declare(strict_types=1);

namespace App\Boekuwzending\Endpoints;

use App\Boekuwzending\Client;
use App\Boekuwzending\Serializer\Serializer;

/**
 * Class AbstractEndpoint.
 */
abstract class AbstractEndpoint
{

    /**
     * @var Client
     */
    protected $client;

    /**
     * @var Serializer
     */
    protected $serializer;

    /**
     * AbstractEndpoint constructor.
     *
     * @param Client     $client
     * @param Serializer $serializer
     */
    public function __construct(Client $client, Serializer $serializer)
    {
        $this->client = $client;
        $this->serializer = $serializer;
    }
}
