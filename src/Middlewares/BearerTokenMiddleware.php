<?php

declare(strict_types=1);

namespace InfoEsportes\Dupr\PartnerApi\Middlewares;

use Psr\Http\Message\RequestInterface;

class BearerTokenMiddleware
{
  private string $token;

  public function __construct(string $token)
  {
    $this->token = $token;
  }

  public function __invoke(callable $handler): callable
  {
    $token = $this->token;

    return function (RequestInterface $request, array $options) use ($handler, $token) {
      $request = $request->withHeader(
        'Authorization',
        'Bearer ' . $token
      );

      return $handler($request, $options);
    };
  }
}
