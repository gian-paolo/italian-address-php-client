<?php

namespace Pallari\ItalianAddress;

use Pallari\ItalianAddress\Entity\Address;
use Pallari\ItalianAddress\Entity\Municipality;
use Pallari\ItalianAddress\Entity\Street;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

class Client
{
    private const BASE_URL = 'https://anncsu-api.dataws.it/v1';

    public function __construct(
        private readonly ClientInterface $httpClient,
        private readonly RequestFactoryInterface $requestFactory,
        private readonly string $baseUrl = self::BASE_URL
    ) {}

    /**
     * Search municipalities by name or partial name.
     * 
     * @return Municipality[]
     */
    public function searchMunicipalities(string $query, int $limit = 10): array
    {
        $data = $this->request('GET', '/municipalities', [
            'name' => 'ilike.*' . $query . '*',
            'limit' => $limit,
            'order' => 'name.asc'
        ]);

        return array_map(fn($item) => Municipality::fromArray($item), $data);
    }

    /**
     * Search streets in a specific municipality (by ISTAT code).
     * 
     * @return Street[]
     */
    public function searchStreets(string $query, string $istatCode, int $limit = 15): array
    {
        $data = $this->request('GET', '/streets', [
            'istat_code' => 'eq.' . $istatCode,
            'name' => 'ilike.*' . $query . '*',
            'limit' => $limit,
            'order' => 'name.asc'
        ]);

        return array_map(fn($item) => Street::fromArray($item), $data);
    }

    /**
     * Get addresses (civics) for a specific street.
     * 
     * @return Address[]
     */
    public function getAddresses(int $streetId, string $numberQuery = '', int $limit = 20): array
    {
        $params = [
            'street_id' => 'eq.' . $streetId,
            'limit' => $limit,
            'order' => 'number.asc'
        ];

        if ($numberQuery !== '') {
            $params['full_number'] = 'ilike.' . $numberQuery . '*';
        }

        $data = $this->request('GET', '/addresses', $params);

        return array_map(fn($item) => Address::fromArray($item), $data);
    }

    /**
     * Generic request helper.
     */
    private function request(string $method, string $path, array $query = []): array
    {
        $url = $this->baseUrl . $path;
        if (!empty($query)) {
            $url .= '?' . http_build_query($query);
        }

        $request = $this->requestFactory->createRequest($method, $url)
            ->withHeader('Accept', 'application/json');

        $response = $this->httpClient->sendRequest($request);

        if ($response->getStatusCode() >= 400) {
            throw new \RuntimeException('ANNCSU API Error: ' . $response->getBody()->getContents());
        }

        $body = (string) $response->getBody();
        return json_decode($body, true) ?? [];
    }
}
