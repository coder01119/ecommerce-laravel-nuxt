<?php

declare(strict_types=1);

namespace App\Boekuwzending\Serializer;

use App\Boekuwzending\Exception\SerializerNotFoundException;
use App\Boekuwzending\Resource\Address;
use App\Boekuwzending\Resource\ClientCredentials;
use App\Boekuwzending\Resource\Contact;
use App\Boekuwzending\Resource\DeliveryInstruction;
use App\Boekuwzending\Resource\Dimensions;
use App\Boekuwzending\Resource\DispatchInstruction;
use App\Boekuwzending\Resource\Distributor;
use App\Boekuwzending\Resource\Item;
use App\Boekuwzending\Resource\Label;
use App\Boekuwzending\Resource\Matrix;
use App\Boekuwzending\Resource\MatrixRate;
use App\Boekuwzending\Resource\Me;
use App\Boekuwzending\Resource\Order;
use App\Boekuwzending\Resource\OrderContact;
use App\Boekuwzending\Resource\OrderLine;
use App\Boekuwzending\Resource\OrderOverview;
use App\Boekuwzending\Resource\PickupPoint;
use App\Boekuwzending\Resource\Rate;
use App\Boekuwzending\Resource\RateService;
use App\Boekuwzending\Resource\Relation;
use App\Boekuwzending\Resource\Service;
use App\Boekuwzending\Resource\Shipment;
use App\Boekuwzending\Resource\ShopifyIntegration;
use App\Boekuwzending\Resource\TrackAndTrace;
use App\Boekuwzending\Resource\TrackingDetail;

/**
 * Class Serializer.
 */
class Serializer implements SerializerInterface
{
    /**
     * @var SerializerInterface[]
     */
    private $serializers;

    /**
     * Serializer constructor.
     */
    public function __construct()
    {
        $this->serializers = [
            Shipment::class => new ShipmentSerializer(),
            Contact::class => new ContactSerializer(),
            Address::class => new AddressSerializer(),
            ClientCredentials::class => new ClientSerializer(),
            DispatchInstruction::class => new InstructionSerializer(),
            DeliveryInstruction::class => new InstructionSerializer(),
            Item::class => new ItemSerializer(),
            Me::class => new MeSerializer(),
            Label::class => new LabelSerializer(),
            Dimensions::class => new DimensionsSerializer(),
            MatrixRate::class => new MatrixRateSerializer(),
            Matrix::class => new MatrixSerializer(),
            Service::class => new ServiceSerializer(),
            TrackAndTrace::class => new TrackAndTraceSerializer(),
            TrackingDetail::class => new TrackingDetailSerializer(),
            Distributor::class => new DistributorSerializer(),
            PickupPoint::class => new PickupPointSerializer(),
            Rate::class => new RateSerializer(),
            RateService::class => new RateServiceSerializer(),
            Relation::class => new RelationSerializer(),
            ShopifyIntegration::class => new IntegrationSerializer(),
            OrderContact::class => new OrderContactSerializer(),
            OrderLine::class => new OrderLineSerializer(),
            Order::class => new OrderSerializer(),
            OrderOverview::class => new OrderOverviewSerializer(),
        ];
    }

    /**
     * @param $data
     *
     * @return array
     */
    public function serialize($data): array
    {
        $serializer = $this->getSerializer(get_class($data));

        return $serializer->serialize($data);
    }

    /**
     * @param array  $data
     * @param string $dataType
     *
     * @return mixed
     */
    public function deserialize(array $data, string $dataType)
    {
        $serializer = $this->getSerializer($dataType);

        return $serializer->deserialize($data, $dataType);
    }

    /**
     * @param string $dataType
     *
     * @return SerializerInterface
     */
    private function getSerializer(string $dataType): SerializerInterface
    {
        foreach ($this->serializers as $type => $serializer) {
            if ($type === $dataType) {
                return $serializer;
            }
        }

        throw new SerializerNotFoundException(
            sprintf('No serializer available for type %s', $dataType)
        );
    }
}
