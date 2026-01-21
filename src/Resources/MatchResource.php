<?php

namespace InfoEsportes\Dupr\PartnerApi\Resources;

use InfoEsportes\Dupr\PartnerApi\Response;

/**
 * Match Resource
 *
 * Resources to access DUPR match data
 */
class MatchResource extends BaseResource
{
  /**
   * Create a match
   *
   * This API allows creating a match. It returns a unique match ID in response.
   *
   * @param array $matchData Match data
   * @phpstan-param array{
   *     location?: string,
   *     matchDate: string,
   *     teamA: array{
   *         player1: string,
   *         player2?: string,
   *         game1: int,
   *         game2?: int,
   *         game3?: int,
   *         game4?: int,
   *         game5?: int
   *     },
   *     teamB: array{
   *         player1: string,
   *         player2?: string,
   *         game1: int,
   *         game2?: int,
   *         game3?: int,
   *         game4?: int,
   *         game5?: int
   *     },
   *     format: string,
   *     event: string,
   *     bracket?: string,
   *     matchType?: string,
   *     identifier: string,
   *     clubId?: int,
   *     extras?: array<string, string>,
   *     matchSource?: string
   * } $matchData
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function create(array $matchData): Response
  {
    return $this->post('/match/{version}/create', $matchData);
  }

  /**
   * Create matches in bulk
   *
   * This API allows creating matches in bulk. It returns unique match IDs
   * in response in the same order as they were sent.
   *
   * @param array $matches Array of match data
   * @phpstan-param array<array{
   *     location?: string,
   *     matchDate: string,
   *     teamA: array{
   *         player1: string,
   *         player2?: string,
   *         game1: int,
   *         game2?: int,
   *         game3?: int,
   *         game4?: int,
   *         game5?: int
   *     },
   *     teamB: array{
   *         player1: string,
   *         player2?: string,
   *         game1: int,
   *         game2?: int,
   *         game3?: int,
   *         game4?: int,
   *         game5?: int
   *     },
   *     format: string,
   *     event: string,
   *     bracket?: string,
   *     matchType?: string,
   *     identifier: string,
   *     clubId?: int,
   *     extras?: array<string, string>,
   *     matchSource?: string
   * }> $matches
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function createBatch(array $matches): Response
  {
    return $this->post('/match/{version}/batch', $matches);
  }

  /**
   * Update a match
   *
   * This API allows a client to update a match by its ID
   *
   * @param array $matchData Match update data
   * @phpstan-param array{
   *     matchId: int,
   *     location?: string,
   *     matchDate: string,
   *     teamA: array{
   *         player1: string,
   *         player2?: string,
   *         game1: int,
   *         game2?: int,
   *         game3?: int,
   *         game4?: int,
   *         game5?: int
   *     },
   *     teamB: array{
   *         player1: string,
   *         player2?: string,
   *         game1: int,
   *         game2?: int,
   *         game3?: int,
   *         game4?: int,
   *         game5?: int
   *     },
   *     format: string,
   *     event: string,
   *     bracket?: string,
   *     matchType?: string,
   *     identifier: string,
   *     clubId?: int,
   *     extras?: array<string, string>,
   *     matchSource?: string
   * } $matchData
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function update(array $matchData): Response
  {
    return $this->post('/match/{version}/update', $matchData);
  }

  /**
   * Delete a match
   *
   * This API allows deleting an existing match
   *
   * @param string $matchCode Unique match code returned at time of creation
   * @param string $identifier Unique identifier for the match
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function deleteMatch(string $matchCode, string $identifier): Response
  {
    return $this->delete('/match/{version}/delete', [
      'matchCode' => $matchCode,
      'identifier' => $identifier,
    ]);
  }

  /**
   * Get match by ID
   *
   * @param int $matchId Match ID
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function getMatch(int $matchId): Response
  {
    return $this->get('/match/{version}/' . $matchId);
  }

  /**
   * Search match history
   *
   * This API displays the match history for the specified player
   *
   * @param array $searchRequest Search request parameters
   * @phpstan-param array{
   *     duprId: string,
   *     offset: int,
   *     limit: int,
   *     eventFormat: string[],
   *     startDate: int,
   *     endDate: int
   * } $searchRequest
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function searchHistory(array $searchRequest): Response
  {
    return $this->post('/match/history/search', $searchRequest);
  }
}
