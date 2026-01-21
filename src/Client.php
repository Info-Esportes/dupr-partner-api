<?php

namespace InfoEsportes\Dupr\PartnerApi;

use InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException;
use InfoEsportes\Dupr\PartnerApi\Resources\AuthResource;
use InfoEsportes\Dupr\PartnerApi\Resources\EventResource;
use InfoEsportes\Dupr\PartnerApi\Resources\PlayerResource;
use InfoEsportes\Dupr\PartnerApi\Resources\PlayerRatingResource;
use InfoEsportes\Dupr\PartnerApi\Resources\UserResource;
use InfoEsportes\Dupr\PartnerApi\Resources\MatchResource;
use InfoEsportes\Dupr\PartnerApi\Resources\ClubResource;
use InfoEsportes\Dupr\PartnerApi\Resources\ApiRegistrationResource;
use InfoEsportes\Dupr\PartnerApi\Middlewares\BasicAuthXAuthorizationMiddleware;
use InfoEsportes\Dupr\PartnerApi\Middlewares\BearerTokenMiddleware;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\HandlerStack;

/**
 * DUPR Partner API Client
 *
 * Main client class for interacting with the DUPR Partner API.
 */
class Client
{
  public const ENV_UAT = 'uat';
  public const ENV_PRODUCTION = 'production';

  private const ENVIRONMENT_URLS = [
    self::ENV_UAT => 'https://uat.mydupr.com/api',
    self::ENV_PRODUCTION => 'https://api.dupr.com/api',
  ];

  private string $baseUrl;
  private string $clientKey;
  private string $clientSecret;
  private ?string $accessToken = null;
  private ?int $tokenExpiresAt = null;
  private string $version;
  private GuzzleClient $httpClient;

  // Resource instances
  private ?AuthResource $auth = null;
  private ?EventResource $events = null;
  private ?PlayerResource $players = null;
  private ?PlayerRatingResource $playerRatings = null;
  private ?UserResource $users = null;
  private ?MatchResource $matches = null;
  private ?ClubResource $clubs = null;
  private ?ApiRegistrationResource $apiRegistration = null;

  /**
   * Create a new DUPR Partner API Client instance
   *
   * @param string $clientKey API client key
   * @param string $clientSecret API client secret
   * @param string $environment Environment to use (uat or production, default: uat)
   * @param string $version API version (default: v1)
   */
  public function __construct(
    string $clientKey,
    string $clientSecret,
    string $environment = self::ENV_UAT,
    string $version = 'v1'
  ) {
    $this->clientKey = $clientKey;
    $this->clientSecret = $clientSecret;
    $this->version = $version;

    // Validate and set environment
    if (!isset(self::ENVIRONMENT_URLS[$environment])) {
      throw new DuprApiException(
        "Invalid environment '{$environment}'. Valid options are: " .
          implode(', ', array_keys(self::ENVIRONMENT_URLS))
      );
    }

    $this->baseUrl = self::ENVIRONMENT_URLS[$environment];

    // Create HTTP client without authentication initially
    // Authentication will be added on first request
    $this->httpClient = $this->createGuzzleClient();
  }

  /**
   * Create a Guzzle client with middlewares
   *
   * @param array $middlewares Associative array of middleware name => middleware instance
   * @return GuzzleClient
   */
  private function createGuzzleClient(array $middlewares = []): GuzzleClient
  {
    $stack = HandlerStack::create();

    foreach ($middlewares as $alias => $middleware) {
      $stack->push($middleware, $alias);
    }

    return new GuzzleClient([
      'handler' => $stack,
      'base_uri' => $this->baseUrl . '/',
      'timeout' => 30,
      'headers' => [
        'Content-Type' => 'application/json',
        'Accept' => 'application/json',
      ],
    ]);
  }

  /**
   * Authenticate and get access token
   *
   * @return array
   * @throws DuprApiException
   */
  private function authenticate(): array
  {
    // Create a temporary client with basic auth middleware for authentication
    $authClient = $this->createGuzzleClient([
      'basic_auth' => new BasicAuthXAuthorizationMiddleware(
        $this->clientKey,
        $this->clientSecret
      ),
    ]);

    $endpoint = ltrim(str_replace('{version}', $this->version, 'auth/{version}/token'), '/');

    try {
      $response = $authClient->request('POST', $endpoint);

      $statusCode = $response->getStatusCode();
      $body = (string) $response->getBody();
      $data = json_decode($body, true) ?? [];

      if ($statusCode !== 200) {
        $exception = new DuprApiException(
          "Token request returned status {$statusCode}. Response: {$body}"
        );
        $exception->setContext('Client', 'authenticate', $endpoint);
        throw $exception;
      }

      return $data;
    } catch (GuzzleException $e) {
      $errorMessage = 'Failed to fetch access token: ' . $e->getMessage();

      if ($e instanceof RequestException && $e->getResponse() !== null) {
        $responseBody = (string) $e->getResponse()->getBody();
        $errorMessage .= "\nResponse body: " . $responseBody;
      }

      $exception = new DuprApiException(
        $errorMessage,
        $e->getCode(),
        $e
      );
      $exception->setContext('Client', 'authenticate', $endpoint);
      throw $exception;
    }
  }

  /**
   * Get authentication token (with automatic caching)
   *
   * @return string
   * @throws DuprApiException
   */
  private function getToken(): string
  {
    // If we have a valid token, return it
    if ($this->accessToken !== null && !$this->isTokenExpired()) {
      return $this->accessToken;
    }

    // Otherwise, authenticate and get a new token
    $response = $this->authenticate();

    // Check for success status and token in result
    if (isset($response['status']) && $response['status'] === 'SUCCESS' && isset($response['result']['token'])) {
      $this->accessToken = $response['result']['token'];

      // Parse expiry time if provided
      if (isset($response['result']['expiry'])) {
        $expiryTime = strtotime($response['result']['expiry']);
        if ($expiryTime !== false) {
          $this->tokenExpiresAt = $expiryTime;
        } else {
          $this->tokenExpiresAt = time() + 3600; // Default 1 hour if parsing fails
        }
      } else {
        $this->tokenExpiresAt = time() + 3600; // Default 1 hour
      }

      return $this->accessToken;
    }

    $exception = new DuprApiException(
      'Failed to retrieve access token from response. Response structure: ' . json_encode($response)
    );
    $exception->setContext('Client', 'getToken', 'auth/{version}/token');
    throw $exception;
  }

  /**
   * Check if the current token is expired
   *
   * @return bool
   */
  private function isTokenExpired(): bool
  {
    if ($this->tokenExpiresAt === null) {
      return true;
    }

    // Consider token expired 60 seconds before actual expiry
    return time() >= ($this->tokenExpiresAt - 60);
  }

  /**
   * Get the authentication resource
   *
   * @return AuthResource
   */
  public function auth(): AuthResource
  {
    if ($this->auth === null) {
      $this->auth = new AuthResource($this);
    }
    return $this->auth;
  }

  /**
   * Get the events resource
   *
   * @return EventResource
   */
  public function events(): EventResource
  {
    if ($this->events === null) {
      $this->events = new EventResource($this);
    }
    return $this->events;
  }

  /**
   * Get the players resource
   *
   * @return PlayerResource
   */
  public function players(): PlayerResource
  {
    if ($this->players === null) {
      $this->players = new PlayerResource($this);
    }
    return $this->players;
  }

  /**
   * Get the player ratings resource
   *
   * @return PlayerRatingResource
   */
  public function playerRatings(): PlayerRatingResource
  {
    if ($this->playerRatings === null) {
      $this->playerRatings = new PlayerRatingResource($this);
    }
    return $this->playerRatings;
  }

  /**
   * Get the users resource
   *
   * @return UserResource
   */
  public function users(): UserResource
  {
    if ($this->users === null) {
      $this->users = new UserResource($this);
    }
    return $this->users;
  }

  /**
   * Get the matches resource
   *
   * @return MatchResource
   */
  public function matches(): MatchResource
  {
    if ($this->matches === null) {
      $this->matches = new MatchResource($this);
    }
    return $this->matches;
  }

  /**
   * Get the clubs resource
   *
   * @return ClubResource
   */
  public function clubs(): ClubResource
  {
    if ($this->clubs === null) {
      $this->clubs = new ClubResource($this);
    }
    return $this->clubs;
  }

  /**
   * Get the API registration resource
   *
   * @return ApiRegistrationResource
   */
  public function apiRegistration(): ApiRegistrationResource
  {
    if ($this->apiRegistration === null) {
      $this->apiRegistration = new ApiRegistrationResource($this);
    }
    return $this->apiRegistration;
  }

  /**
   * Set the access token manually
   *
   * @param string $token
   * @return self
   */
  public function setAccessToken(string $token): self
  {
    $this->accessToken = $token;
    return $this;
  }

  /**
   * Get the current access token
   *
   * @return string|null
   */
  public function getAccessToken(): ?string
  {
    return $this->accessToken;
  }

  /**
   * Get the API version
   *
   * @return string
   */
  public function getVersion(): string
  {
    return $this->version;
  }

  /**
   * Get the client key
   *
   * @return string
   */
  public function getClientKey(): string
  {
    return $this->clientKey;
  }

  /**
   * Get the client secret
   *
   * @return string
   */
  public function getClientSecret(): string
  {
    return $this->clientSecret;
  }

  /**
   * Make a request to the API
   *
   * @param string $method HTTP method
   * @param string $path API endpoint path
   * @param array $options Request options
   * @param string|null $resource Resource class name for context
   * @param string|null $resourceMethod Resource method name for context
   * @return Response Response object
   * @throws DuprApiException
   */
  public function request(
    string $method,
    string $path,
    array $options = [],
    ?string $resource = null,
    ?string $resourceMethod = null
  ): Response {
    try {
      // Remove leading slash if present to work with base_uri correctly
      $path = ltrim($path, '/');

      // Check if token is expired or not yet obtained
      if ($this->accessToken === null || $this->isTokenExpired()) {
        $token = $this->getToken();
        // Recreate client with valid token
        $this->httpClient = $this->createGuzzleClient([
          'api_token' => new BearerTokenMiddleware($token),
        ]);
      }

      $response = $this->httpClient->request($method, $path, $options);
      $httpStatus = $response->getStatusCode();
      $body = (string) $response->getBody();
      $data = json_decode($body, true) ?? [];

      return new Response($data, $httpStatus);
    } catch (GuzzleException $e) {
      $exception = new DuprApiException(
        $e->getMessage(),
        $e->getCode(),
        $e
      );

      // Add context information if provided
      if ($resource !== null || $resourceMethod !== null) {
        $resourceName = $resource !== null ? basename(str_replace('\\', '/', $resource)) : 'Unknown';
        $exception->setContext(
          $resourceName,
          $resourceMethod ?? 'unknown',
          $path
        );
      }

      throw $exception;
    }
  }
}
