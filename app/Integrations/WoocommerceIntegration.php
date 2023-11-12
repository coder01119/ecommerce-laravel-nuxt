<?php 

namespace App\Integrations;

use App\Interfaces\IntegrationInterface;
use App\Models\Integration;
use Automattic\WooCommerce\Client;

class WoocommerceIntegration implements IntegrationInterface{
    const SLUG = "woocommerce";

    private $store_url;
    private $key;
    private $secret;
    private $enabled;

    private Integration $integrationInstance;

    private $client;

    public function __construct()
    {
        $this->initSettings();
        $this->auth();
    }

    public function getStoreUrl(){
        return $this->store_url;
    }

    public function getKey(){
        return $this->key;
    }

    public function getSecret(){
        return $this->secret;
    }

    public function getEnabled(){
        return $this->enabled;
    }

    public function getIntegrationInstance(){
        return Integration::where("slug", self::SLUG)->first();
    }

    public function initSettings()
    {
        $integration = Integration::where("slug", self::SLUG)->first();

        if(!empty($integration)){
            $this->enabled = $integration->enabled;

            $settings = $integration->settings;

            $this->store_url = $settings->store_url;
            $this->key = $settings->key;
            $this->secret = $settings->secret;
        }else{
            $this->enabled = false;

            $this->store_url = "";
            $this->key = "";
            $this->secret = "";
        }
    }

    public function auth()
    {
        $client = new Client(
            $this->store_url,
            $this->key,
            $this->secret,
            array(
                'wp_api' => true,
                'version' => 'wc/v2',
            )
        );

        $this->client = $client;
    }

    public function sendRequest($path, $data, $type)
    {

        switch($type){
            case "get":
            case "GET":
                $response = $this->client->get($path, $data);
                break;
            
            case "post":
            case "POST":
                $response = $this->client->post($path, $data);
                break;
            
            case "put":
            case "PUT":
                $response = $this->client->put($path, $data);
                break;

            case "delete":
            case "DELETE":
                $response = $this->client->delete($path, $data);
                break;

            default:
                $response = "This request method is not found.";
                break;
        }

        return $response;
    }

    public function saveSettings($settings, $enabled)
    {
        Integration::updateOrCreate(
            ["slug" => self::SLUG],
            [
                "settings" => json_encode($settings),
                "enabled" => $enabled
            ]
        );

        $this->enabled = $enabled;

        $this->store_url = $settings['store_url'];
        $this->key = $settings['key'];
        $this->secret = $settings['secret'];
    }
}