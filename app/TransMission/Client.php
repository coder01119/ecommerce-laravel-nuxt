<?php

declare(strict_types=1);

namespace App\TransMission;

use GuzzleHttp\Client as GuzzleHttpClient;
use GuzzleHttp\Handler\CurlHandler;
use GuzzleHttp\HandlerStack;
use Illuminate\Support\Facades\Log;
use Psr\Http\Message\RequestInterface;

/**
 * Class Client.
 */
class Client
{
    private GuzzleHttpClient $client;
    private $accessToken;

    public function __construct($login, $password)
    {
        $handler = new CurlHandler();
        $stack = HandlerStack::create($handler);
        $stack->push($this->addBearerToken());

        $this->client = new GuzzleHttpClient([
            'handler' => $stack,
            'base_uri' => 'https://staging.trans-mission.nl/api/'
        ]);

        $this->login($login, $password);
    }

    public function login($login, $password){
        if(!empty($login) && !empty($password)){
            $response = $this->client->post("login", [
                "form_params" => [
                    "user" => $login,
                    "password" => $password   
                ]
            ])->getBody()->getContents();
            $response = json_decode($response);

            if(!empty($response->access_token)){
                $this->accessToken = $response->access_token;
            }
        }
    }

    public function createShipment($data){
        if(empty($this->accessToken))
            return false;
        
        $response = $this->client->post("shipments/shipment", [
            "json" => $data
        ]);

        if($response->getStatusCode() >= 200 && $response->getStatusCode() < 300 ){
            $body = json_decode($response->getBody()->getContents());

            Log::info(print_r($body, true));

            return $body->data;
        }else{
            return false;
        }
    }

    private function addBearerToken(){
        return function (callable $handler){
            return function (RequestInterface $request, array $options) use ($handler){
                if($this->getAccessToken()) {
                    $request = $request->withHeader('Authorization', 'Bearer ' . $this->getAccessToken());
                }
    
                return $handler($request, $options);
            };
        };
    }

    private function getAccessToken(){
        return $this->accessToken;
    }
}