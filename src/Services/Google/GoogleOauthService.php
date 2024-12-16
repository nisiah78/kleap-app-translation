<?php

declare(strict_types=1);

namespace App\Services\Google;

use Google\AccessToken\Verify;
use GuzzleHttp\Client;

class GoogleOauthService
{
    private \Google_Client $googleClient;

    public function __construct(
        private readonly string $projectDir
    ) {
    }

    protected function init(): void
    {
        $this->googleClient = new \Google_Client();
        $this->googleClient->setAccessType('offline');
        $config = json_decode(file_get_contents($this->projectDir . '/config/credentials_service_account.json'), true);

        $key = file_get_contents($this->projectDir . '/config/google.prv.pem');
        $config['private_key'] = $key;
        $this->googleClient->setAuthConfig($config);
    }

    public function getUserFromConnection(string $idToken): array|false
    {
        return (new Verify(new Client()))->verifyIdToken($idToken);
    }

    public function refreshGoogleToken(string $refreshToken): array
    {
        return $this->googleClient->refreshToken($refreshToken);
    }
}
