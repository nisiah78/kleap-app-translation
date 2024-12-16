<?php

declare(strict_types=1);

namespace App\Services\Google;

use Google\Service\Sheets;

class GoogleService
{
    private \Google_Client $googleClient;

    public function __construct(private readonly string $projectDir)
    {
        $this->init();
    }

    protected function init(): void
    {
        $this->googleClient = new \Google_Client();
        $this->googleClient->setApplicationName('Kleap Google API');
        $this->googleClient->setScopes([\Google_Service_Sheets::SPREADSHEETS]);
        $this->googleClient->setAccessType('offline');
        $config = json_decode(file_get_contents($this->projectDir . '/config/credentials_service_account.json'), true);

        $key = file_get_contents($this->projectDir . '/config/google.prv.pem');
        $config['private_key'] = $key;
        $this->googleClient->setAuthConfig($config);
    }

    public function readSpreadSheet(string $spreadSheetId, string $range): array
    {
        $googleSheetService = new Sheets($this->googleClient);

        return $googleSheetService->spreadsheets_values->get($spreadSheetId, $range)->getValues();
    }
}
