<?php

declare(strict_types=1);

namespace Openstatus\Sdk;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Log\LoggerInterface;

final class ClientOptions
{
    public function __construct(
        public readonly ?string $apiKey = null,
        public readonly ?string $baseUrl = null,
        public readonly float $timeout = 30.0,
        public readonly ?ClientInterface $httpClient = null,
        public readonly ?RequestFactoryInterface $requestFactory = null,
        public readonly ?StreamFactoryInterface $streamFactory = null,
        public readonly ?LoggerInterface $logger = null,
    ) {
    }
}
