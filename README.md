# Italian Address Client (PHP)

[![Latest Version on Packagist](https://img.shields.io/packagist/v/pallari/italian-address-client.svg?style=flat-square)](https://packagist.org/packages/pallari/italian-address-client)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE.md)

A professional, PSR-18 compliant PHP client for searching and validating certified Italian addresses using the [ANNCSU API](https://anncsu.dataws.it).

## Features

- **Certified Data**: Access official Italian address data (ANNCSU/ISTAT).
- **Framework Agnostic**: Works in Laravel, Symfony, or any Vanilla PHP project.
- **PSR-18 Compatible**: Use your favorite HTTP client (Guzzle, Symfony, etc.).
- **Type Safe**: Fully typed entities for Municipalities, Streets, and Addresses.

## Installation

```bash
composer require pallari/italian-address-client
```

You will also need a PSR-18 HTTP client and a PSR-17 request factory. If you don't have one, we recommend Guzzle:

```bash
composer require guzzlehttp/guzzle
```

## Usage

### Vanilla PHP

```php
use Pallari\ItalianAddress\Client;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\HttpFactory;

$httpClient = new GuzzleClient();
$httpFactory = new HttpFactory();

$client = new Client($httpClient, $httpFactory);

// 1. Search for a municipality
$municipalities = $client->searchMunicipalities('Milano');

// 2. Search for a street in Milano (ISTAT: 015146)
$streets = $client->searchStreets('Vittorio Emanuele', '015146');

// 3. Get civic numbers for a street (ID: 12345)
$addresses = $client->getAddresses(12345);
```

### Laravel Integration

The package supports **auto-discovery**. You can use the provided Facade or Dependency Injection.

**Configuration (Optional):**
Add your custom base URL to `.env`:
```env
ANNCSU_BASE_URL=https://anncsu-api.dataws.it/v1
```

**Using the Facade:**
```php
use Pallari\ItalianAddress\Bridges\Laravel\Facade\ItalianAddress;

$comuni = ItalianAddress::searchMunicipalities('Roma');
```

### Symfony Integration

Register the client as a service in `config/services.yaml`:

```yaml
services:
    Pallari\ItalianAddress\Client:
        arguments:
            $httpClient: '@http_client'
            $requestFactory: '@Psr\Http\Message\RequestFactoryInterface'
```

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
