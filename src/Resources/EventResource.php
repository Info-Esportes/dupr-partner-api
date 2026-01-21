<?php

namespace InfoEsportes\Dupr\PartnerApi\Resources;

use InfoEsportes\Dupr\PartnerApi\Response;

/**
 * Event Resource
 *
 * Resources to add external events
 */
class EventResource extends BaseResource
{
  /**
   * Create an event
   *
   * @param array $eventData Event data
   * @phpstan-param array{
   *     metadata: array{metadata: array<string, string>},
   *     data: array{
   *         name: string,
   *         address: string,
   *         registrationUrl: string,
   *         minRating: float,
   *         maxRating: float,
   *         minAge: int,
   *         maxAge: int
   *     },
   *     text: array{text: array<string, string>},
   *     date: array{
   *         startTime: string,
   *         endTime: string
   *     }
   * } $eventData
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function create(array $eventData): Response
  {
    return $this->post('/events/{version}/create', [
      'event' => $eventData,
    ]);
  }

  /**
   * Update an event
   *
   * @param array $events Events to update, keyed by event ID
   * @phpstan-param array<string, array{
   *     metadata: array{metadata: array<string, string>},
   *     data: array{
   *         name: string,
   *         address: string,
   *         registrationUrl: string,
   *         minRating: float,
   *         maxRating: float,
   *         minAge: int,
   *         maxAge: int
   *     },
   *     text: array{text: array<string, string>},
   *     date: array{
   *         startTime: string,
   *         endTime: string
   *     }
   * }> $events
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function update(array $events): Response
  {
    return $this->post('/events/{version}/update', [
      'events' => $events,
    ]);
  }

  /**
   * Delete events
   *
   * @param array $eventIds Array of event IDs to delete
   * @phpstan-param string[] $eventIds
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function deleteEvents(array $eventIds): Response
  {
    return $this->post('/events/{version}/delete', [
      'eventIds' => $eventIds,
    ]);
  }

  /**
   * Get events by IDs
   *
   * @param array $eventIds Array of event IDs to retrieve
   * @phpstan-param string[] $eventIds
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function getEvents(array $eventIds): Response
  {
    return $this->get('/events/{version}/get', [
      'eventIds' => $eventIds,
    ]);
  }
}
