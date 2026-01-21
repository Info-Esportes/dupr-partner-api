<?php

use InfoEsportes\Dupr\PartnerApi\Client;

class DuprApiTestContext
{
  public string $clientKey;
  public string $clientSecret;
  public string $accountId;
  public Client $client;
}


beforeEach(function () {
  /** @var DuprApiTestContext  $this */

  $this->clientKey = getenv('DUPR_CLIENT_KEY');
  $this->clientSecret = getenv('DUPR_CLIENT_SECRET');
  $this->accountId = getenv('DUPR_ACCOUNT_ID');

  $this->client = new Client(
    $this->clientKey,
    $this->clientSecret,
    Client::ENV_UAT,
    timeout: 15
  );
});

describe('DUPR Partner API Integration Tests', function () {
  test('generates a valid token', function () {
    /** @var DuprApiTestContext  $this */
    $response = $this->client->auth()->generateToken();

    expect($response->isSuccess())->toBeTrue();
    expect($response->get('result.token'))->not->toBeEmpty();
  });

  test('retrieves user info', function () {
    /** @var DuprApiTestContext  $this */
    $response = $this->client->users()->getUserInfo($this->accountId);

    expect($response->isSuccess())->toBeTrue();
  })->depends('generates a valid token');

  test('retrieves user details', function () {
    /** @var DuprApiTestContext  $this */
    $response = $this->client->users()->getUserDetails($this->accountId);

    expect($response->isSuccess())->toBeTrue();
  })->depends('generates a valid token');

  test('retrieves user clubs', function () {
    /** @var DuprApiTestContext  $this */
    $response = $this->client->users()->getUserClubs($this->accountId);

    expect($response->isSuccess())->toBeTrue();
  })->depends('generates a valid token');
});
