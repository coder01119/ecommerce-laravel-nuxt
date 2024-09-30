<?php

declare(strict_types=1);

namespace App\Boekuwzending\Serializer;

use App\Boekuwzending\Resource\Dimensions;
use App\Boekuwzending\Resource\PickupPoint;
use App\Boekuwzending\Resource\Rate;
use App\Boekuwzending\Resource\Service;
use App\Boekuwzending\Resource\RateService;
use LogicException;

/**
 * Class RateSerializer.
 */
class RateSerializer implements SerializerInterface
{
    /**
     * @param Rate $data
     * @return array
     */
    public function serialize($data): array
    {
        $serializer = new Serializer();

        return [
            'service' => $serializer->serialize($data->getService()),
            'price' => $data->getPrice(),
            'tax' => $data->getTax()
        ];
    }

    /**
     * @param array $data
     * @param string $dataType
     * @return Rate
     */
    public function deserialize(array $data, string $dataType): Rate
    {
        $serializer = new Serializer();

        $rate = new Rate();
        $rate->setService($serializer->deserialize($data['service'], RateService::class));
        $rate->setPrice($data['price']);
        $rate->setTax($data['tax']);

        return $rate;
    }
}
