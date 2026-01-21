<?php

namespace InfoEsportes\Dupr\PartnerApi\Resources;

use InfoEsportes\Dupr\PartnerApi\Client;
use InfoEsportes\Dupr\PartnerApi\Response;

/**
 * Base resource class
 */
abstract class BaseResource
{
  protected Client $client;

  public function __construct(Client $client)
  {
    $this->client = $client;
  }

  /**
   * Build the full path with version
   *
   * @param string $path
   * @return string
   */
  protected function buildPath(string $path): string
  {
    return str_replace('{version}', $this->client->getVersion(), $path);
  }

  /**
   * Make a GET request
   *
   * @param string $path
   * @param array $query
   * @return Response
   */
  protected function get(string $path, array $query = []): Response
  {
    $options = [];
    if (!empty($query)) {
      $options['query'] = $query;
    }

    $callingMethod = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1]['function'] ?? 'unknown';
    return $this->client->request('GET', $this->buildPath($path), $options, static::class, $callingMethod);
  }

  /**
   * Make a POST request
   *
   * @param string $path
   * @param array $data
   * @return Response
   */
  protected function post(string $path, array $data = []): Response
  {
    $options = [];
    if (!empty($data)) {
      $options['json'] = $data;
    }

    $callingMethod = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1]['function'] ?? 'unknown';
    return $this->client->request('POST', $this->buildPath($path), $options, static::class, $callingMethod);
  }

  /**
   * Make a DELETE request
   *
   * @param string $path
   * @param array $data
   * @return Response
   */
  protected function delete(string $path, array $data = []): Response
  {
    $options = [];
    if (!empty($data)) {
      $options['json'] = $data;
    }

    $callingMethod = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1]['function'] ?? 'unknown';
    return $this->client->request('DELETE', $this->buildPath($path), $options, static::class, $callingMethod);
  }
}
