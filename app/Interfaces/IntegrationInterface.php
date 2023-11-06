<?php 

namespace App\Interfaces;

interface IntegrationInterface{
    public function initSettings();

    public function auth();

    public function sendRequest($path, $data, $post = true);

    public function saveSettings($data, $enabled);
}