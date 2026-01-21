<?php

namespace InfoEsportes\Dupr\PartnerApi\Resources;

use InfoEsportes\Dupr\PartnerApi\Response;

/**
 * API Registration Resource
 *
 * Resources for webhook registration and topics
 */
class ApiRegistrationResource extends BaseResource
{
  /**
   * Register a webhook
   *
   * @param array $request Webhook registration request
   * @phpstan-param array{
   *     clientId: string,
   *     webhookUrl: string,
   *     topics: string[]
   * } $request
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function registerWebhook(array $request): Response
  {
    return $this->post('/{version}/webhook', $request);
  }

  /**
   * Get all available topics
   *
   * @return Response
   * @throws \InfoEsportes\Dupr\PartnerApi\Exceptions\DuprApiException
   */
  public function getTopics(): Response
  {
    return $this->get('/{version}/topic');
  }
}
