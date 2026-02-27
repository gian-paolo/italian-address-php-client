<?php

namespace Anncsu\Client;

use Anncsu\Client\Entity\Street;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\Serializer\SerializerInterface;

class AnncsuClient
{
    private const BASE_URL = 'https://anncsu-api.dataws.it/v1';

    public function __construct(
        private HttpClientInterface $httpClient,
        private SerializerInterface $serializer
    ) {
    }

    /**
     * Search for streets with optional filters.
     * 
     * @return Street[]
     */
    public function getStreets(array $filters = []): array
    {
        $response = $this->httpClient->request('GET', self::BASE_URL . '/streets', [
            'query' => $filters,
            'headers' => [
                'Accept' => 'application/json',
            ],
        ]);

        if ($response->getStatusCode() !== 200) {
            throw new \RuntimeException('ANNCSU API returned error: ' . $response->getContent(false));
        }

        return $this->serializer->deserialize(
            $response->getContent(),
            Street::class . '[]',
            'json'
        );
    }

    /**
     * Find streets by municipality ISTAT code.
     * 
     * @return Street[]
     */
    public function findStreetsByMunicipality(string $istatCode): array
    {
        return $this->getStreets(['istat_code' => 'eq.' . $istatCode]);
    }
}
