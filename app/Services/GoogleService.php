<?php

namespace App\Services;

use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;

class GoogleService
{
    protected $client;
    protected $calendar;

    public function __construct()
    {
        $this->client = new Client();

        // Load Google credentials
        $this->client->setAuthConfig(storage_path('app/google/credentials.json'));

        // Calendar scope for Meet
        $this->client->addScope(Calendar::CALENDAR);

        // Needed to get refresh token
        $this->client->setAccessType('offline');
        $this->client->setPrompt('consent');

        // Must match redirect URI set in Google Console & routes/web.php
        $this->client->setRedirectUri(route('google.callback'));

        $this->calendar = new Calendar($this->client);
    }

    /**
     * Generate Google OAuth consent screen URL
     */
    public function getAuthUrl(): string
    {
        return $this->client->createAuthUrl();
    }

    /**
     * Exchange auth code for access token and save locally
     */
    public function fetchAndSaveToken(string $code): void
    {
        $token = $this->client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error'])) {
            throw new \Exception($token['error_description']);
        }

        // Save token to storage/app/google/token.json
        file_put_contents(storage_path('app/google/token.json'), json_encode($token));

        $this->client->setAccessToken($token);
    }

    /**
     * Create a Google Meet event
     */
    public function createMeetEvent(string $summary, int $durationMinutes): string
    {
        $tokenPath = storage_path('app/google/token.json');

        if (!file_exists($tokenPath)) {
            throw new \Exception("Google token missing. Please authorize first.");
        }

        $accessToken = json_decode(file_get_contents($tokenPath), true);
        $this->client->setAccessToken($accessToken);

        // 🔄 Refresh token if expired
        if ($this->client->isAccessTokenExpired()) {
            if ($this->client->getRefreshToken()) {
                $newToken = $this->client->fetchAccessTokenWithRefreshToken(
                    $this->client->getRefreshToken()
                );
                $accessToken = array_merge($accessToken, $newToken);
                file_put_contents($tokenPath, json_encode($accessToken));
                $this->client->setAccessToken($accessToken);
            } else {
                throw new \Exception("Google token expired. Please re-authorize.");
            }
        }

        // 📝 Create event with Google Meet link
        $event = new Event([
            'summary' => $summary,
            'start' => [
                'dateTime' => now()->toRfc3339String(),
                'timeZone' => 'Asia/Kolkata',
            ],
            'end' => [
                'dateTime' => now()->addMinutes($durationMinutes)->toRfc3339String(),
                'timeZone' => 'Asia/Kolkata',
            ],
            'conferenceData' => [
                'createRequest' => [
                    'requestId' => uniqid(),
                    'conferenceSolutionKey' => ['type' => 'hangoutsMeet'],
                ],
            ],
        ]);

        $event = $this->calendar->events->insert(
            'primary',
            $event,
            ['conferenceDataVersion' => 1]
        );

        return $event->hangoutLink;
    }
}
