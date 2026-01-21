<?php

namespace InfoEsportes\Dupr\PartnerApi\Resources;

use InfoEsportes\Dupr\PartnerApi\Response;

/**
 * User Resource
 *
 * Resources to access DUPR user's data
 */
class UserResource extends BaseResource
{
  /**
   * Get user information
   *
   * This API provides details like full name, singles and doubles ratings
   * with provisional ratings flags. Requires DUPR ID as input.
   *
   * @param string $duprId User's DUPR ID
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function getUserInfo(string $duprId): Response
  {
    return $this->get('/user/{version}/' . $duprId);
  }

  /**
   * Get extended user details
   *
   * @param string $duprId User's DUPR ID
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function getUserDetails(string $duprId): Response
  {
    return $this->get('/user/{version}/' . $duprId . '/details');
  }

  /**
   * Get user's club memberships
   *
   * Retrieve the club membership for a user by DUPR ID
   *
   * @param string $duprId User's DUPR ID
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function getUserClubs(string $duprId): Response
  {
    return $this->get('/user/{version}/' . $duprId . '/clubs');
  }

  /**
   * Search for users
   *
   * This API does full-text search on user names and returns
   * user full names and respective DUPR IDs
   *
   * @param array $searchRequest Search request parameters
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function search(array $searchRequest): Response
  {
    return $this->post('/user/{version}/search', $searchRequest);
  }

  /**
   * Grant a subscription for an external user
   *
   * @param array $request Grant subscription request
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function grantSubscription(array $request): Response
  {
    return $this->post('/user/{version}/subscription/grants', $request);
  }

  /**
   * Subscribe to user webhook events
   *
   * @param array $request Webhook subscription request
   * @phpstan-param array{
   *     duprIds: string[],
   *     topic: string
   * } $request
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function subscribeWebhook(array $request): Response
  {
    return $this->post('/user/{version}/subscribe/webhook-event', $request);
  }

  /**
   * Unsubscribe from user webhook events
   *
   * @param array $request Webhook unsubscription request
   * @phpstan-param array{
   *     duprIds: string[],
   *     topic: string
   * } $request
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function unsubscribeWebhook(array $request): Response
  {
    return $this->delete('/user/{version}/subscribe/webhook-event', $request);
  }

  /**
   * Get provisional rating for a player
   *
   * @param string $duprId Player's DUPR ID
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function getProvisionalRating(string $duprId): Response
  {
    return $this->post('/user/{version}/provisional_rating', [
      'duprId' => $duprId,
    ]);
  }

  /**
   * Create provisional rating for a player
   *
   * @param array $request Provisional rating request
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function createProvisionalRating(array $request): Response
  {
    return $this->post('/user/{version}/provisional_rating/create', $request);
  }

  /**
   * Update provisional rating for a player
   *
   * @param array $request Provisional rating update request
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function updateProvisionalRating(array $request): Response
  {
    return $this->post('/user/{version}/provisional_rating/update', $request);
  }

  /**
   * Delete provisional rating for a player
   *
   * @param string $duprId Player's DUPR ID
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function deleteProvisionalRating(string $duprId): Response
  {
    return $this->delete('/user/{version}/provisional_rating/delete', [
      'duprId' => $duprId,
    ]);
  }

  /**
   * Pre-generate a DUPR ID and invite a user to join
   *
   * @param array $request Invite request
   * @phpstan-param array{
   *     fullName: string,
   *     email: string,
   *     isoCode?: string,
   *     phone?: string,
   *     identifier?: string
   * } $request
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function invite(array $request): Response
  {
    return $this->post('/user/{version}/invite', $request);
  }
}
