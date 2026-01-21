<?php

namespace InfoEsportes\Dupr\PartnerApi\Resources;

use InfoEsportes\Dupr\PartnerApi\Response;

/**
 * Authentication Resource
 *
 * Handles authentication with the DUPR Partner API
 *
 * Note: Authentication is handled automatically by the client.
 * You typically don't need to use this resource directly.
 */
class AuthResource extends BaseResource
{
  /**
   * Manually generate an access token using client key and secret
   *
   * This method authenticates using the client credentials and returns
   * a short-lived access token. Note that the client automatically handles
   * token generation, so you typically don't need to call this method.
   *
   * @param bool $skipAutomaticAssociation This will skip automatic overwriting the bearer token in the client
   * @return Response Response containing the access token
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function generateToken($skipAutomaticAssociation = false): Response
  {
    $response = $this->client->request(
      'POST',
      $this->buildPath('/auth/{version}/token'),
      skipAuth: true
    );

    if (!$skipAutomaticAssociation && $response->isSuccess() && ($token = $response->get('result.token'))) {
      $this->client->setAccessToken($token);
      $this->client->setExpiresAt($response->get('result.expiry'));
    }

    return $response;
  }
}
