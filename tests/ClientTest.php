<?php

use InfoEsportes\Dupr\PartnerApi\Client;
use InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException;
use InfoEsportes\Dupr\PartnerApi\Resources\AuthResource;

test('creates client with valid configuration', function () {
  $client = new Client('test-key', 'test-secret', Client::ENV_UAT);

  expect($client)->toBeInstanceOf(Client::class);
  expect($client->getClientKey())->toBe('test-key');
  expect($client->getClientSecret())->toBe('test-secret');
  expect($client->getVersion())->toBe('v1');
});

test('creates client with custom version', function () {
  $client = new Client('test-key', 'test-secret', Client::ENV_UAT, 'v2');

  expect($client->getVersion())->toBe('v2');
});

test('throws exception for invalid environment', function () {
  expect(fn() => new Client('key', 'secret', 'invalid-env'))
    ->toThrow(DuprApiException::class);
});

test('defaults to UAT environment', function () {
  $client = new Client('test-key', 'test-secret');

  expect($client)->toBeInstanceOf(Client::class);
});

test('sets and gets access token', function () {
  $client = new Client('test-key', 'test-secret');
  $client->setAccessToken('test-token');

  expect($client->getAccessToken())->toBe('test-token');
});

test('accesses auth resource', function () {
  $client = new Client('test-key', 'test-secret');

  expect($client->auth())->toBeInstanceOf(AuthResource::class);
});
