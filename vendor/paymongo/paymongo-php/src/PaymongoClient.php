<?php
 
namespace Paymongo;

class PaymongoClient
{
    public $apiKey;
    public $apiBaseUrl = 'https://api.paymongo.com';
    public $apiVersion = 'v1';
    public $config;
    public $serviceFactory;

    public function __construct($apiKey = '')
    {
        $this->apiKey = $apiKey;
        $this->config = [
            'api_key' => $apiKey
        ];
    }

    public function __get($name)
    {
        if (!isset($this->serviceFactory)) {
            $this->serviceFactory = new \Paymongo\Services\ServiceFactory();
        }
        $service = $this->serviceFactory->get($name);

        if ($service) {
            return new $service($this);
        }

        return null;
    }
}
