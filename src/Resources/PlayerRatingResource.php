<?php

namespace InfoEsportes\Dupr\PartnerApi\Resources;

use InfoEsportes\Dupr\PartnerApi\Response;

/**
 * Player Rating Resource
 *
 * Resources to access DUPR Player rating data
 */
class PlayerRatingResource extends BaseResource
{
  /**
   * Fetch players subscription by client
   *
   * Returns a list of players based on the client
   *
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function getSubscriptions(): Response
  {
    return $this->get('/{version}/subscribe/rating-changes');
  }

  /**
   * Subscribe to players rating changes
   *
   * This API receives a list of Player IDs and relates the Client and the Player.
   * After any rating change on the player, the client will receive a request
   * in the webhook endpoint.
   *
   * @param array $playerIds Array of player DUPR IDs
   * @phpstan-param string[] $playerIds
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function subscribe(array $playerIds): Response
  {
    return $this->post('/{version}/subscribe/rating-changes', $playerIds);
  }

  /**
   * Remove players rating subscription
   *
   * This API receives a list of Player IDs and removes the relationship
   * between them and the Client
   *
   * @param array $playerIds Array of player DUPR IDs
   * @phpstan-param string[] $playerIds
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function unsubscribe(array $playerIds): Response
  {
    return $this->delete('/{version}/subscribe/rating-changes', $playerIds);
  }

  /**
   * Get player rating history
   *
   * @param string $duprId Player DUPR ID
   * @param int $offset Starting offset for pagination
   * @param int $limit Number of results per page
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function getHistory(string $duprId, int $offset = 0, int $limit = 25): Response
  {
    return $this->get('/history', [
      'duprId' => $duprId,
      'offset' => $offset,
      'limit' => $limit,
    ]);
  }
}
