# config/services.yaml (Symfony Example)
services:
    Anncsu\Client\AnncsuiClient:
        arguments:
            $httpClient: '@http_client'
            $serializer: '@serializer'

    # Example of a custom service using AnncsuClient
    App\Service\AddressNormalizationService:
        arguments:
            $anncsu: '@Anncsu\Client\AnncsuiClient'
