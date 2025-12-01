<?php

namespace App\Services\OpenFinance;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use RuntimeException;

class PluggyService
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://api.pluggy.ai',
            'headers'  => [
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ],
        ]);
    }

    /**
     * Cria um API Key usando CLIENT_ID e CLIENT_SECRET
     */
    protected function createApiKey(): string
    {
        $clientId     = env('PLUGGY_CLIENT_ID');
        $clientSecret = env('PLUGGY_CLIENT_SECRET');

        if (!$clientId || !$clientSecret) {
            throw new RuntimeException('PLUGGY_CLIENT_ID ou PLUGGY_CLIENT_SECRET não configurados no .env');
        }

        try {
            $response = $this->client->post('/auth', [
                'json' => [
                    'clientId'     => $clientId,
                    'clientSecret' => $clientSecret,
                ],
            ]);
        } catch (GuzzleException $e) {
            throw new RuntimeException('Erro ao autenticar na Pluggy: '.$e->getMessage(), 0, $e);
        }

        $data = json_decode($response->getBody()->getContents(), true);

        if (!isset($data['apiKey'])) {
            throw new RuntimeException('Resposta da Pluggy /auth não contém apiKey');
        }

        return $data['apiKey'];
    }

    /**
     * Cria o connect token para o widget
     */
    public function createConnectToken(string $clientUserId): array
    {
        $apiKey = $this->createApiKey();

        try {
            $response = $this->client->post('/connect_token', [
                'headers' => [
                    'X-API-KEY' => $apiKey,
                ],
                'json' => [
                    'options' => [
                        'clientUserId' => $clientUserId,
                    ],
                ],
            ]);
        } catch (GuzzleException $e) {
            throw new RuntimeException('Erro ao criar connect token na Pluggy: '.$e->getMessage(), 0, $e);
        }

        $data = json_decode($response->getBody()->getContents(), true);

        if (!isset($data['accessToken'])) {
            throw new RuntimeException('Resposta da Pluggy /connect_token não contém accessToken');
        }

        return $data; // tem accessToken, expiresAt etc.
    }
}
