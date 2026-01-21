<?php

use InfoEsportes\Dupr\PartnerApi\Client;

class DuprApiTestContext
{
  public string $clientKey;
  public string $clientSecret;
  public string $accountId;
  public Client $client;
}

/** @var Client $sharedClient */
$sharedClient = null;

beforeAll(function () use (&$sharedClient) {
  $clientKey = getenv('DUPR_CLIENT_KEY');
  $clientSecret = getenv('DUPR_CLIENT_SECRET');

  // Initialize ONCE
  $sharedClient = new Client(
    $clientKey,
    $clientSecret,
    Client::ENV_UAT,
    timeout: 15
  );
});

beforeEach(function () use (&$sharedClient) {
  /** @var DuprApiTestContext  $this */

  $this->clientKey = getenv('DUPR_CLIENT_KEY');
  $this->clientSecret = getenv('DUPR_CLIENT_SECRET');
  $this->accountId = getenv('DUPR_ACCOUNT_ID');

  $this->client = $sharedClient;
});

describe('DUPR Partner API Integration Tests', function () {
  test('generates a valid token', function () {
    /** @var DuprApiTestContext  $this */
    $response = $this->client->auth()->generateToken();

    expect($response->isSuccess())->toBeTrue('Token generation should be successful');
    expect($response->get('result.token'))->not->toBeEmpty('Token should not be empty');
    expect($this->client->getAccessToken())->toBe($response->get('result.token'), 'Client access token should be set automatically');
  });

  test('retrieves user info', function () {

    /** @var DuprApiTestContext  $this */
    expect($this->client->getAccessToken())->not->toBeEmpty('Access token should be set before making authenticated requests');

    $response = $this->client->users()->getUserInfo($this->accountId);

    expect($response->isSuccess())->toBeTrue();
  })->depends('generates a valid token');

  test('retrieves user details', function () {
    /** @var DuprApiTestContext  $this */
    expect($this->client->getAccessToken())->not->toBeEmpty('Access token should be set before making authenticated requests');

    $response = $this->client->users()->getUserDetails($this->accountId);

    expect($response->isSuccess())->toBeTrue();
  })->depends('generates a valid token');

  test('retrieves user clubs', function () {
    /** @var DuprApiTestContext  $this */
    expect($this->client->getAccessToken())->not->toBeEmpty('Access token should be set before making authenticated requests');

    $response = $this->client->users()->getUserClubs($this->accountId);

    expect($response->isSuccess())->toBeTrue();
  })->depends('generates a valid token');
});
