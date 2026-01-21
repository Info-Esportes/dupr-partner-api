<?php

namespace InfoEsportes\Dupr\PartnerApi;

/**
 * API Response wrapper
 *
 * Wraps API responses and provides convenient methods to check success/failure
 * and access response data.
 */
class Response
{
  private array $data;
  private int $httpStatus;

  public function __construct(array $data, int $httpStatus = 200)
  {
    $this->data = $data;
    $this->httpStatus = $httpStatus;
  }

  /**
   * Check if the request was successful
   *
   * @return bool
   */
  public function isSuccess(): bool
  {
    // Check HTTP status is 2xx
    if ($this->httpStatus < 200 || $this->httpStatus >= 300) {
      return false;
    }

    // Check API response status if present
    if (isset($this->data['status'])) {
      return strtoupper($this->data['status']) === 'SUCCESS';
    }

    // If no status field, assume success based on HTTP status
    return true;
  }

  /**
   * Check if the request failed
   *
   * @return bool
   */
  public function isFailed(): bool
  {
    return !$this->isSuccess();
  }

  /**
   * Get the response status string
   *
   * @return string|null
   */
  public function getStatus(): ?string
  {
    return $this->data['status'] ?? null;
  }

  /**
   * Get the error message if the request failed
   *
   * @return string|null
   */
  public function getMessage(): ?string
  {
    return $this->data['message'] ?? null;
  }

  /**
   * Get the HTTP status code
   *
   * @return int
   */
  public function getHttpStatus(): int
  {
    return $this->httpStatus;
  }

  /**
   * Get the entire response as an array
   *
   * @return array
   */
  public function toArray(): array
  {
    return $this->data;
  }

  /**
   * Get a value from the response using dot notation
   * Similar to Laravel's Arr::get()
   *
   * @param string|null $key Dot notation key (e.g., 'result.token')
   * @param mixed $default Default value if key doesn't exist
   * @return mixed
   */
  public function get(?string $key = null, $default = null)
  {
    // If no key provided, return all data
    if ($key === null) {
      return $this->data;
    }

    // If key exists directly, return it
    if (isset($this->data[$key])) {
      return $this->data[$key];
    }

    // Handle dot notation
    $segments = explode('.', $key);
    $current = $this->data;

    foreach ($segments as $segment) {
      if (!is_array($current) || !array_key_exists($segment, $current)) {
        return $default;
      }
      $current = $current[$segment];
    }

    return $current;
  }

  /**
   * Check if a key exists in the response using dot notation
   *
   * @param string $key Dot notation key
   * @return bool
   */
  public function has(string $key): bool
  {
    // Check if key exists directly
    if (array_key_exists($key, $this->data)) {
      return true;
    }

    // Handle dot notation
    $segments = explode('.', $key);
    $current = $this->data;

    foreach ($segments as $segment) {
      if (!is_array($current) || !array_key_exists($segment, $current)) {
        return false;
      }
      $current = $current[$segment];
    }

    return true;
  }

  /**
   * Get the result data (common response structure)
   * Handles both 'result' and 'results' keys
   *
   * @param mixed $default Default value if neither result nor results exists
   * @return mixed
   */
  public function result($default = null)
  {
    return $this->data['result'] ?? $this->data['results'] ?? $default;
  }

  /**
   * Allow array access to the response data
   *
   * @param string $key
   * @return mixed
   */
  public function __get(string $key)
  {
    return $this->data[$key] ?? null;
  }

  /**
   * Check if a key exists using isset()
   *
   * @param string $key
   * @return bool
   */
  public function __isset(string $key): bool
  {
    return isset($this->data[$key]);
  }
}
