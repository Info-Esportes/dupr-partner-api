<?php

namespace InfoEsportes\Dupr\PartnerApi\Exceptions;

use Exception;
use Throwable;

/**
 * Base exception for DUPR API errors
 */
class DuprApiException extends Exception
{
  private ?string $resource = null;
  private ?string $method = null;
  private ?string $endpoint = null;

  /**
   * Set the resource context
   *
   * @param string $resource
   * @return self
   */
  public function setResource(string $resource): self
  {
    $this->resource = $resource;
    return $this;
  }

  /**
   * Set the method context
   *
   * @param string $method
   * @return self
   */
  public function setMethod(string $method): self
  {
    $this->method = $method;
    return $this;
  }

  /**
   * Set the endpoint context
   *
   * @param string $endpoint
   * @return self
   */
  public function setEndpoint(string $endpoint): self
  {
    $this->endpoint = $endpoint;
    return $this;
  }

  /**
   * Set all context at once
   *
   * @param string $resource
   * @param string $method
   * @param string $endpoint
   * @return self
   */
  public function setContext(string $resource, string $method, string $endpoint): self
  {
    $this->resource = $resource;
    $this->method = $method;
    $this->endpoint = $endpoint;
    return $this;
  }

  /**
   * Get the resource context
   *
   * @return string|null
   */
  public function getResource(): ?string
  {
    return $this->resource;
  }

  /**
   * Get the method context
   *
   * @return string|null
   */
  public function getMethod(): ?string
  {
    return $this->method;
  }

  /**
   * Get the endpoint context
   *
   * @return string|null
   */
  public function getEndpoint(): ?string
  {
    return $this->endpoint;
  }

  /**
   * Get formatted context string
   *
   * @return string
   */
  public function getContext(): string
  {
    $parts = [];

    if ($this->resource !== null) {
      $parts[] = "Resource: {$this->resource}";
    }

    if ($this->method !== null) {
      $parts[] = "Method: {$this->method}";
    }

    if ($this->endpoint !== null) {
      $parts[] = "Endpoint: {$this->endpoint}";
    }

    return !empty($parts) ? implode(' | ', $parts) : 'No context available';
  }

  /**
   * Get message with context included
   *
   * @return string
   */
  public function getFormattedMessage(): string
  {
    $message = parent::getMessage();
    $context = $this->getContext();

    if ($context !== 'No context available') {
      return "[{$context}] {$message}";
    }

    return $message;
  }
}
