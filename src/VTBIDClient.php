<?php

namespace Tigusigalpa\VTBID;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Tigusigalpa\VTBID\Exceptions\VTBIDException;
use Tigusigalpa\VTBID\DTO\VTBIDUser;

class VTBIDClient
{
    protected Client $httpClient;
    protected string $clientId;
    protected string $clientSecret;
    protected string $redirectUri;
    protected string $baseUrl;
    protected string $userDataUrl;
    protected string $scope;
    protected string $responseType;

    public function __construct(array $config = [])
    {
        $this->clientId = $config['client_id'] ?? config('vtbid.client_id');
        $this->clientSecret = $config['client_secret'] ?? config('vtbid.client_secret');
        $this->redirectUri = $config['redirect_uri'] ?? config('vtbid.redirect_uri');
        $this->baseUrl = $config['base_url'] ?? config('vtbid.base_url', 'https://id.vtb.ru');
        $this->userDataUrl = $config['user_data_url'] ?? config('vtbid.user_data_url', 'https://gost-id.vtb.ru');
        $this->scope = $config['scope'] ?? config('vtbid.scope', 'openid name surname patronymic gender mainMobilePhone email');
        $this->responseType = $config['response_type'] ?? config('vtbid.response_type', 'code');

        $this->httpClient = new Client([
            'timeout' => 30,
            'verify' => true,
        ]);
    }

    public function getAuthorizationUrl(?string $state = null): string
    {
        if ($state === null) {
            $state = $this->generateState();
        }

        $params = [
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'response_type' => $this->responseType,
            'scope' => $this->scope,
            'state' => $state,
        ];

        return $this->baseUrl . '/?' . http_build_query($params);
    }

    public function generateState(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getAccessToken(string $code): array
    {
        try {
            $response = $this->httpClient->post($this->baseUrl . '/oauth2/token', [
                'form_params' => [
                    'grant_type' => 'authorization_code',
                    'code' => $code,
                    'redirect_uri' => $this->redirectUri,
                    'client_id' => $this->clientId,
                    'client_secret' => $this->clientSecret,
                ],
                'headers' => [
                    'Accept' => 'application/json',
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new VTBIDException('Invalid JSON response from token endpoint');
            }

            if (isset($data['error'])) {
                throw new VTBIDException(
                    $data['error_description'] ?? $data['error'],
                    $data['error_code'] ?? 0
                );
            }

            return $data;
        } catch (GuzzleException $e) {
            throw new VTBIDException('Failed to get access token: ' . $e->getMessage(), 0, $e);
        }
    }

    public function refreshAccessToken(string $refreshToken): array
    {
        try {
            $response = $this->httpClient->post($this->baseUrl . '/oauth2/token', [
                'form_params' => [
                    'grant_type' => 'refresh_token',
                    'refresh_token' => $refreshToken,
                    'client_id' => $this->clientId,
                    'client_secret' => $this->clientSecret,
                ],
                'headers' => [
                    'Accept' => 'application/json',
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new VTBIDException('Invalid JSON response from token endpoint');
            }

            if (isset($data['error'])) {
                throw new VTBIDException(
                    $data['error_description'] ?? $data['error'],
                    $data['error_code'] ?? 0
                );
            }

            return $data;
        } catch (GuzzleException $e) {
            throw new VTBIDException('Failed to refresh access token: ' . $e->getMessage(), 0, $e);
        }
    }

    public function getUserData(string $accessToken): VTBIDUser
    {
        try {
            $response = $this->httpClient->get($this->userDataUrl . '/oauth2/me', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Accept' => 'application/json',
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new VTBIDException('Invalid JSON response from user data endpoint');
            }

            if (isset($data['error'])) {
                throw new VTBIDException(
                    $data['error_description'] ?? $data['error'],
                    $data['error_code'] ?? 0
                );
            }

            return new VTBIDUser($data);
        } catch (GuzzleException $e) {
            throw new VTBIDException('Failed to get user data: ' . $e->getMessage(), 0, $e);
        }
    }

    public function revokeToken(string $token, string $tokenTypeHint = 'access_token'): bool
    {
        try {
            $response = $this->httpClient->post($this->baseUrl . '/oauth2/revoke', [
                'form_params' => [
                    'token' => $token,
                    'token_type_hint' => $tokenTypeHint,
                    'client_id' => $this->clientId,
                    'client_secret' => $this->clientSecret,
                ],
                'headers' => [
                    'Accept' => 'application/json',
                ],
            ]);

            return $response->getStatusCode() === 200;
        } catch (GuzzleException $e) {
            throw new VTBIDException('Failed to revoke token: ' . $e->getMessage(), 0, $e);
        }
    }
}
