<?php

use InfoEsportes\Dupr\PartnerApi\Response;

test('identifies successful responses with SUCCESS status', function () {
  $response = new Response(['status' => 'SUCCESS'], 200);

  expect($response->isSuccess())->toBeTrue();
  expect($response->isFailed())->toBeFalse();
});

test('identifies failed responses with non-200 status code', function () {
  $response = new Response(['status' => 'SUCCESS'], 500);

  expect($response->isSuccess())->toBeFalse();
  expect($response->isFailed())->toBeTrue();
});

test('identifies failed responses with FAILURE status', function () {
  $response = new Response(['status' => 'FAILURE', 'message' => 'Error'], 403);

  expect($response->isSuccess())->toBeFalse();
  expect($response->isFailed())->toBeTrue();
});

test('identifies failed responses with 200 status but FAILURE status', function () {
  $response = new Response(['status' => 'FAILURE', 'message' => 'Error'], 200);

  expect($response->isSuccess())->toBeFalse();
  expect($response->isFailed())->toBeTrue();
});

test('retrieves data using get with dot notation', function () {
  $response = new Response([
    'result' => [
      'user' => [
        'id' => 123,
        'name' => 'John Doe',
        'profile' => [
          'email' => 'john@example.com',
          'age' => 30
        ]
      ]
    ]
  ]);

  expect($response->get('result.user.id'))->toBe(123);
  expect($response->get('result.user.name'))->toBe('John Doe');
  expect($response->get('result.user.profile.email'))->toBe('john@example.com');
  expect($response->get('result.user.profile.age'))->toBe(30);
});

test('retrieves status from response', function () {
  $response = new Response(['status' => 'SUCCESS'], 200);

  expect($response->getStatus())->toBe('SUCCESS');
});

test('retrieves message from response', function () {
  $response = new Response(['message' => 'Operation completed'], 200);

  expect($response->getMessage())->toBe('Operation completed');
});
