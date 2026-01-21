<?php

namespace InfoEsportes\Dupr\PartnerApi\Resources;

use InfoEsportes\Dupr\PartnerApi\Response;

/**
 * Player Resource
 *
 * Resources to access DUPR Player data
 */
class PlayerResource extends BaseResource
{
  /**
   * Get players ratings
   *
   * This API provides ratings for specified players
   *
   * @param array $request Request parameters
   * @phpstan-param array{
   *     duprIds: string[],
   *     sortBy: string
   * } $request
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function getRatings(array $request): Response
  {
    return $this->post('/{version}/player', $request);
  }

  /**
   * Get DUPR ID by email
   *
   * Finds the Player's DUPR ID based on email address
   *
   * @param string $email Player's email address
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function getDuprIdByEmail(string $email): Response
  {
    return $this->post('/{version}/player/duprid-by-email', [
      'email' => $email,
    ]);
  }
}
