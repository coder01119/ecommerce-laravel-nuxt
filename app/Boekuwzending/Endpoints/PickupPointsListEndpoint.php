<?php

declare(strict_types=1);

namespace App\Boekuwzending\Endpoints;

use App\Boekuwzending\Client;
use App\Boekuwzending\Client\Exception\AuthorizationFailedException;
use App\Boekuwzending\Client\Exception\RequestFailedException;
use App\Boekuwzending\Endpoints\AbstractEndpoint;

class PickupPointsListEndpoint extends AbstractEndpoint {

    /**
     * @param string $country Country ISO2 code
     * @param string $postcode
     * @param string $filter_distributor Available options: postnl, dpd
     * @return array of PickupPointList
     * @throws AuthorizationFailedException
     * @throws RequestFailedException
     */
    public function get(string $country, string $postcode, string $filter_distributor = ''): array {

        $query = [];
        if (!empty($filter_distributor)) {
            $query = ['distributor[]' => $filter_distributor];
        }
        $data = [];
        $url = "/pickup_points/$country/$postcode";
        $i = 0;
        while ($url) {
            $response = $this->client->request(
                $url,
                Client::METHOD_GET,
                [],
                $query
            );
            $data = array_merge($data, $response['data']);
            //paginator
            if ($i++ == config('boekuwzending.limit_page', 50)) {
                break;
            }
            $url = $response['links']['next'] ?? false;
        }
        $result = [];
        foreach ($data as $point) {
            $result[] = $point['attributes'];
        }
        return $result;
    }

}