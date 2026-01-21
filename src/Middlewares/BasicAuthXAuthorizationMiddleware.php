<?php

declare(strict_types=1);

namespace InfoEsportes\Dupr\PartnerApi\Middlewares;

use Psr\Http\Message\RequestInterface;

class BasicAuthXAuthorizationMiddleware
{
  private string $key;
  private string $secret;

  public function __construct(string $key, string $secret)
  {
    $this->key = $key;
    $this->secret = $secret;
  }

  private function getBase64EncodeHash(): string
  {
    return base64_encode(sprintf('%s:%s', $this->key, $this->secret));
  }

  public function __invoke(callable $handler): callable
  {
    $getBase64EncodeHash = $this->getBase64EncodeHash();

    return function (RequestInterface $request, array $options) use ($handler, $getBase64EncodeHash) {
      $request = $request->withHeader(
        'x-authorization',
        $getBase64EncodeHash
      );

      return $handler($request, $options);
    };
  }
}
