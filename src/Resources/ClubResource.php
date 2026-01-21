<?php

namespace InfoEsportes\Dupr\PartnerApi\Resources;

use InfoEsportes\Dupr\PartnerApi\Response;

/**
 * Club Resource
 *
 * Resources to access DUPR Club data
 */
class ClubResource extends BaseResource
{
  /**
   * Get club members ratings
   *
   * This API provides ratings of all members of the club
   *
   * @param int $clubId DUPR Club ID
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function getMembersRatings(int $clubId): Response
  {
    return $this->post('/club/{version}/members', [
      'clubId' => $clubId,
    ]);
  }

  /**
   * Search club matches
   *
   * @param array $searchRequest Search request parameters
   * @phpstan-param array{
   *     clubId: int,
   *     offset: int,
   *     limit: int,
   *     eventFormat: string[],
   *     startDate: int,
   *     endDate: int
   * } $searchRequest
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function searchMatches(array $searchRequest): Response
  {
    return $this->post('/club/{version}/match/search', $searchRequest);
  }
}
